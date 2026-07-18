<?php

namespace App\Http\Controllers\Admin;

use App\Exports\SchoolTemplateExport;
use App\Http\Controllers\Controller;
use App\Imports\SchoolImport;
use App\Models\District;
use App\Models\Province;
use App\Models\Regency;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class SchoolController extends Controller
{
    public function index(Request $request)
    {
        $q      = trim((string) $request->get('q', ''));
        $filter = $request->get('filter', 'all'); // 'all' | 'active' | 'inactive' | 'trashed'

        $query = School::with('district.regency.province');

        // Filter tab
        if ($filter === 'active') {
            $query->where('is_active', true);
        } elseif ($filter === 'inactive') {
            $query->where('is_active', false);
        } elseif ($filter === 'trashed') {
            $query->onlyTrashed();
        }

        // Search
        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%$q%")
                    ->orWhere('address', 'like', "%$q%");
            });
        }

        $schools = $query->orderBy('name')->paginate(15)->withQueryString();

        // Hitung masing-masing tab (mengabaikan filter aktif, termasuk trashed)
        $countAll      = School::count();
        $countActive   = School::where('is_active', true)->count();
        $countInactive = School::where('is_active', false)->count();
        $countTrashed  = School::onlyTrashed()->count();

        return view('admin.schools.index', compact(
            'schools', 'q', 'filter',
            'countAll', 'countActive', 'countInactive', 'countTrashed'
        ));
    }

    public function create()
    {
        return view('admin.schools.form', [
            'school'    => new School(),
            'provinces' => Province::orderBy('name')->get(),
            'regencies' => collect(),
            'districts' => collect(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        School::create([
            'district_id' => $data['district_id'],
            'name'        => $data['name'],
            'address'     => $data['address'] ?? null,
            'is_active'   => true,
        ]);
        return redirect()->route('admin.schools.index')->with('status', ['message' => 'Sekolah berhasil ditambahkan.']);
    }

    public function edit(School $school)
    {
        $school->load('district.regency.province');
        $regencies = $school->district
            ? Regency::where('province_id', $school->district->regency->province_id)->orderBy('name')->get()
            : collect();
        $districts = $school->district
            ? District::where('regency_id', $school->district->regency_id)->orderBy('name')->get()
            : collect();

        return view('admin.schools.form', [
            'school'        => $school,
            'provinces'     => Province::orderBy('name')->get(),
            'regencies'     => $regencies,
            'districts'     => $districts,
            'bonusHistory'  => $school->attemptBonuses()->with('admin:id,name')->limit(20)->get(),
        ]);
    }

    public function update(Request $request, School $school)
    {
        $data = $this->validateData($request);
        $school->update([
            'district_id' => $data['district_id'],
            'name'        => $data['name'],
            'address'     => $data['address'] ?? null,
        ]);
        return redirect()->route('admin.schools.index')->with('status', ['message' => 'Sekolah berhasil diperbarui.']);
    }

    /**
     * Toggle status aktif/nonaktif sekolah (dipanggil via PATCH/fetch).
     */
    public function toggleActive(School $school)
    {
        $school->update(['is_active' => ! $school->is_active]);

        $status = $school->is_active ? 'diaktifkan' : 'dinonaktifkan';

        // Hapus cache pencarian agar siswa tidak melihat sekolah nonaktif
        cache()->forget('schools.search.all');

        if (request()->expectsJson()) {
            return response()->json([
                'is_active' => $school->is_active,
                'message'   => "Sekolah berhasil {$status}.",
            ]);
        }

        return back()->with('status', ['message' => "Sekolah berhasil {$status}."]);
    }

    /**
     * Soft delete sekolah.
     * Sekolah dengan siswa terdaftar tidak bisa dihapus.
     */
    public function destroy(School $school)
    {
        $studentCount = \App\Models\User::where('school_id', $school->id)->count();
        if ($studentCount > 0) {
            return back()->with('error', "Sekolah tidak bisa dihapus — {$studentCount} siswa terdaftar di {$school->name}.");
        }

        $school->delete(); // soft delete
        cache()->forget('schools.search.all');

        return redirect()->route('admin.schools.index')->with('status', ['message' => "Sekolah \"{$school->name}\" dipindahkan ke arsip."]);
    }

    /**
     * Pulihkan sekolah yang di-soft delete.
     */
    public function restore(int $id)
    {
        $school = School::onlyTrashed()->findOrFail($id);
        $school->restore();
        cache()->forget('schools.search.all');

        return redirect()->route('admin.schools.index', ['filter' => 'trashed'])
            ->with('status', ['message' => "Sekolah \"{$school->name}\" berhasil dipulihkan."]);
    }

    /**
     * Hapus permanen sekolah dari arsip (hanya bisa jika sudah di-soft delete).
     */
    public function forceDelete(int $id)
    {
        $school = School::onlyTrashed()->findOrFail($id);
        $studentCount = \App\Models\User::where('school_id', $school->id)->count();
        if ($studentCount > 0) {
            return back()->with('error', "Sekolah tidak bisa dihapus permanen — {$studentCount} siswa terdaftar.");
        }

        $school->forceDelete();
        return redirect()->route('admin.schools.index', ['filter' => 'trashed'])
            ->with('status', ['message' => "Sekolah \"{$school->name}\" dihapus permanen."]);
    }

    /**
     * Set bonus percobaan tes untuk satu sekolah (event kunjungan sekolah).
     * Batas efektif siswa = max_attempts global + bonus ini.
     * Jika tanggal "berlaku sampai" diisi, bonus mati otomatis setelahnya —
     * admin tidak perlu ingat mereset usai event.
     */
    public function updateExtraAttempts(Request $request, School $school)
    {
        $data = $request->validate([
            'extra_attempts' => ['required', 'integer', 'min:0', 'max:50'],
            'valid_until'    => ['nullable', 'date'],
        ]);

        $until = null;
        if ($data['extra_attempts'] > 0 && !empty($data['valid_until'])) {
            // Berlaku sampai akhir hari yang dipilih
            $until = \Carbon\Carbon::parse($data['valid_until'])->endOfDay();
        }

        $school->update([
            'extra_attempts'       => $data['extra_attempts'],
            'extra_attempts_until' => $until,
        ]);

        // Audit trail: catat siapa memberi bonus berapa, kapan, sampai kapan
        \App\Models\SchoolAttemptBonus::create([
            'school_id'      => $school->id,
            'extra_attempts' => $data['extra_attempts'],
            'valid_until'    => $until,
            'admin_id'       => auth()->id(),
        ]);

        if ($data['extra_attempts'] <= 0) {
            $msg = "Tambahan percobaan {$school->name} dicabut — kembali mengikuti batas global.";
        } elseif ($until) {
            $msg = "Tambahan {$data['extra_attempts']} percobaan aktif untuk {$school->name} sampai {$until->translatedFormat('d M Y')} (berakhir otomatis).";
        } else {
            $msg = "Tambahan {$data['extra_attempts']} percobaan aktif untuk {$school->name} tanpa batas waktu — jangan lupa cabut setelah event.";
        }

        return back()->with('status', ['message' => $msg]);
    }

    public function template()
    {
        return Excel::download(new SchoolTemplateExport(), 'template-import-sekolah.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:51200'],
        ]);

        // Catatan: memory limit dan timeout sebaiknya diatur via php.ini atau queue system
        // untuk mencegah eksploitasi DoS jika file terlalu besar.
        $import = new SchoolImport();
        Excel::import($import, $request->file('file'));

        $msg = "Import selesai: {$import->created} sekolah baru, {$import->skipped} dilewati."
            . " Wilayah baru — {$import->newProvinces} provinsi, {$import->newRegencies} kab/kota, {$import->newDistricts} kecamatan.";

        return redirect()->route('admin.schools.index')->with('status', [
            'message' => $msg,
            'errors'  => $import->errors,
        ]);
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'address'     => ['nullable', 'string', 'max:500'],
            'district_id' => ['required', Rule::exists('districts', 'id')],
        ]);
    }
}
