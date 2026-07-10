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
        $q = trim((string) $request->get('q', ''));

        $schools = School::with('district.regency.province')
            ->when($q !== '', function ($query) use ($q) {
                $query->where('name', 'like', "%$q%")
                    ->orWhere('address', 'like', "%$q%");
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.schools.index', compact('schools', 'q'));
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
            'school'    => $school,
            'provinces' => Province::orderBy('name')->get(),
            'regencies' => $regencies,
            'districts' => $districts,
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

    public function destroy(School $school)
    {
        $school->delete();
        return redirect()->route('admin.schools.index')->with('status', ['message' => 'Sekolah dihapus.']);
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
