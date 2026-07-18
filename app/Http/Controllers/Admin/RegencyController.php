<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Province;
use App\Models\Regency;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RegencyController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $provinceId = $request->get('province_id');

        $regencies = Regency::with('province')
            ->withCount('districts')
            ->when($q !== '', fn($query) => $query->where('name', 'like', "%$q%"))
            ->when($provinceId, fn($query) => $query->where('province_id', $provinceId))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.regions.regencies', [
            'regencies'   => $regencies,
            'q'           => $q,
            'provinceId'  => $provinceId,
            'provinces'   => Province::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        Regency::create($data);
        return back()->with('status', ['message' => 'Kabupaten/Kota ditambahkan.']);
    }

    public function update(Request $request, Regency $regency)
    {
        $data = $this->validateData($request, $regency->id);
        $regency->update($data);
        return back()->with('status', ['message' => 'Kabupaten/Kota diperbarui.']);
    }

    public function destroy(Regency $regency)
    {
        // Cegah hapus bila ada siswa terdaftar di sekolah dalam kab/kota ini
        $studentCount = \App\Models\User::whereHas('schoolRecord.district', fn($q) => $q->where('regency_id', $regency->id))->count();
        if ($studentCount > 0) {
            return back()->with('error', "Kabupaten/Kota tidak bisa dihapus — {$studentCount} siswa terdaftar di sekolah dalam {$regency->name}.");
        }

        $regency->delete();
        return back()->with('status', ['message' => 'Kabupaten/Kota dihapus (beserta kecamatan & sekolah di dalamnya).']);
    }

    private function validateData(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'province_id' => ['required', Rule::exists('provinces', 'id')],
            'name'        => [
                'required', 'string', 'max:255',
                Rule::unique('regencies')->where(fn($q) => $q->where('province_id', $request->province_id))->ignore($ignoreId),
            ],
        ]);
    }
}
