<?php

namespace App\Imports;

use App\Models\District;
use App\Models\Province;
use App\Models\Regency;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;

class RegionImport implements ToCollection
{
    public int $provinces = 0;
    public int $regencies = 0;
    public int $districts = 0;
    public array $errors = [];

    public function collection(Collection $rows): void
    {
        $provinceCache = [];
        $regencyCache = [];

        foreach ($rows as $i => $row) {
            $provName = $this->clean($row[0] ?? null);
            $regName  = $this->clean($row[1] ?? null);
            $disName  = $this->clean($row[2] ?? null);

            if (!$provName && !$regName && !$disName) continue;

            if ($i === 0 && $this->looksLikeHeader($provName, $regName, $disName)) continue;

            if (!$provName || !$regName || !$disName) {
                if (count($this->errors) < 50) {
                    $this->errors[] = 'Baris '.($i + 1).': data tidak lengkap.';
                }
                continue;
            }

            $provKey = Str::lower($provName);
            if (!isset($provinceCache[$provKey])) {
                $prov = Province::firstOrCreate(['name' => $provName]);
                if ($prov->wasRecentlyCreated) $this->provinces++;
                $provinceCache[$provKey] = $prov->id;
            }
            $provId = $provinceCache[$provKey];

            $regKey = $provId.'|'.Str::lower($regName);
            if (!isset($regencyCache[$regKey])) {
                $reg = Regency::firstOrCreate(['province_id' => $provId, 'name' => $regName]);
                if ($reg->wasRecentlyCreated) $this->regencies++;
                $regencyCache[$regKey] = $reg->id;
            }
            $regId = $regencyCache[$regKey];

            $dis = District::firstOrCreate(['regency_id' => $regId, 'name' => $disName]);
            if ($dis->wasRecentlyCreated) $this->districts++;
        }
    }

    private function looksLikeHeader(?string $a, ?string $b, ?string $c): bool
    {
        $joined = Str::lower(implode(' ', array_filter([$a, $b, $c])));
        return Str::contains($joined, ['propinsi', 'provinsi', 'kabupaten', 'kecamatan']);
    }

    private function clean($value): ?string
    {
        if ($value === null) return null;
        $v = trim((string) $value);
        return $v === '' ? null : $v;
    }
}
