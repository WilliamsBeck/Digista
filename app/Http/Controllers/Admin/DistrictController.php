<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Province;
use App\Models\Regency;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DistrictController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $provinceId = $request->get('province_id');
        $regencyId  = $request->get('regency_id');

        $districts = District::with('regency.province')
            ->withCount('schools')
            ->when($q !== '', fn($query) => $query->where('name', 'like', "%$q%"))
            ->when($regencyId, fn($query) => $query->where('regency_id', $regencyId))
            ->when($provinceId && !$regencyId, fn($query) => $query->whereHas('regency', fn($qq) => $qq->where('province_id', $provinceId)))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.regions.districts', [
            'districts'  => $districts,
            'q'          => $q,
            'provinceId' => $provinceId,
            'regencyId'  => $regencyId,
            'provinces'  => Province::orderBy('name')->get(),
            'regencies'  => $provinceId ? Regency::where('province_id', $provinceId)->orderBy('name')->get() : collect(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        District::create($data);
        return back()->with('status', ['message' => 'Kecamatan ditambahkan.']);
    }

    public function update(Request $request, District $district)
    {
        $data = $this->validateData($request, $district->id);
        $district->update($data);
        return back()->with('status', ['message' => 'Kecamatan diperbarui.']);
    }

    public function destroy(District $district)
    {
        // Cegah hapus bila ada siswa terdaftar di sekolah dalam kecamatan ini
        $studentCount = \App\Models\User::whereHas('schoolRecord', fn($q) => $q->where('district_id', $district->id))->count();
        if ($studentCount > 0) {
            return back()->with('error', "Kecamatan tidak bisa dihapus — {$studentCount} siswa terdaftar di sekolah dalam {$district->name}.");
        }

        $district->delete();
        return back()->with('status', ['message' => 'Kecamatan dihapus (beserta sekolah di dalamnya).']);
    }

    private function validateData(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'regency_id' => ['required', Rule::exists('regencies', 'id')],
            'name'       => [
                'required', 'string', 'max:255',
                Rule::unique('districts')->where(fn($q) => $q->where('regency_id', $request->regency_id))->ignore($ignoreId),
            ],
        ]);
    }
}
