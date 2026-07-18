<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Province;
use Illuminate\Http\Request;

class ProvinceController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $provinces = Province::withCount(['regencies'])
            ->when($q !== '', fn($query) => $query->where('name', 'like', "%$q%"))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.regions.provinces', compact('provinces', 'q'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:provinces,name'],
        ]);
        Province::create($data);
        return back()->with('status', ['message' => 'Provinsi ditambahkan.']);
    }

    public function update(Request $request, Province $province)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:provinces,name,'.$province->id],
        ]);
        $province->update($data);
        return back()->with('status', ['message' => 'Provinsi diperbarui.']);
    }

    public function destroy(Province $province)
    {
        // Cegah hapus bila ada siswa terdaftar di sekolah dalam provinsi ini
        $studentCount = \App\Models\User::whereHas('schoolRecord.district.regency', fn($q) => $q->where('province_id', $province->id))->count();
        if ($studentCount > 0) {
            return back()->with('error', "Provinsi tidak bisa dihapus — {$studentCount} siswa terdaftar di sekolah dalam {$province->name}.");
        }

        $province->delete();
        return back()->with('status', ['message' => 'Provinsi dihapus (beserta kab/kota, kecamatan, dan sekolah di dalamnya).']);
    }
}
