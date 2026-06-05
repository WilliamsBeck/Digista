<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\RegionImport;
use App\Models\District;
use App\Models\Province;
use App\Models\Regency;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class RegionController extends Controller
{
    public function index()
    {
        return view('admin.regions.index', [
            'provinceCount' => Province::count(),
            'regencyCount'  => Regency::count(),
            'districtCount' => District::count(),
        ]);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
        ]);

        $import = new RegionImport();
        Excel::import($import, $request->file('file'));

        return redirect()->route('admin.regions.index')->with('status', [
            'message' => "Import selesai: {$import->provinces} provinsi, {$import->regencies} kab/kota, {$import->districts} kecamatan baru.",
            'errors'  => $import->errors,
        ]);
    }

    public function regencies(Province $province)
    {
        return $province->regencies()->orderBy('name')->get(['id', 'name']);
    }

    public function districts(Regency $regency)
    {
        return $regency->districts()->orderBy('name')->get(['id', 'name']);
    }
}
