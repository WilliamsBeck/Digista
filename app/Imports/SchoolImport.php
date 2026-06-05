<?php

namespace App\Imports;

use App\Models\District;
use App\Models\Province;
use App\Models\Regency;
use App\Models\School;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class SchoolImport implements ToCollection, WithChunkReading
{
    public int $created = 0;
    public int $skipped = 0;
    public int $newProvinces = 0;
    public int $newRegencies = 0;
    public int $newDistricts = 0;
    public array $errors = [];

    private array $provCache   = [];
    private array $regCache    = [];
    private array $disCache    = [];
    private array $schoolCache = [];
    private bool $cacheLoaded  = false;
    private int $rowOffset     = 0;

    public function chunkSize(): int
    {
        return 1000;
    }

    public function collection(Collection $rows): void
    {
        $this->loadCache();

        $chunkStart = $this->rowOffset;
        $this->rowOffset += $rows->count();

        DB::transaction(function () use ($rows, $chunkStart) {
            $batch = [];
            $now = now();

            foreach ($rows as $i => $row) {
                $line = $chunkStart + $i + 1;

                $provN   = $this->clean($row[0] ?? null);
                $regN    = $this->clean($row[1] ?? null);
                $disN    = $this->clean($row[2] ?? null);
                $name    = $this->clean($row[3] ?? null);
                $address = $this->clean($row[4] ?? null);

                if (!$provN && !$regN && !$disN && !$name) continue;
                if ($line === 1 && $this->looksLikeHeader($provN, $regN, $disN, $name)) continue;

                if (!$name || !$provN || !$regN || !$disN) {
                    if (count($this->errors) < 50) {
                        $this->errors[] = "Baris $line: kolom wajib kosong.";
                    }
                    $this->skipped++;
                    continue;
                }

                $provId = $this->getProvince($provN);
                $regId  = $this->getRegency($provId, $regN);
                $disId  = $this->getDistrict($regId, $disN);

                $schoolKey = $disId.'|'.Str::lower($name);
                if (isset($this->schoolCache[$schoolKey])) {
                    $this->skipped++;
                    continue;
                }

                $batch[] = [
                    'district_id' => $disId,
                    'name'        => $name,
                    'address'     => $address,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ];
                $this->schoolCache[$schoolKey] = true;
                $this->created++;
            }

            if (!empty($batch)) {
                foreach (array_chunk($batch, 500) as $part) {
                    DB::table('schools')->insert($part);
                }
            }
        });
    }

    private function loadCache(): void
    {
        if ($this->cacheLoaded) return;

        foreach (Province::all(['id', 'name']) as $p) {
            $this->provCache[Str::lower($p->name)] = $p->id;
        }
        foreach (Regency::all(['id', 'province_id', 'name']) as $r) {
            $this->regCache[$r->province_id.'|'.Str::lower($r->name)] = $r->id;
        }
        foreach (District::all(['id', 'regency_id', 'name']) as $d) {
            $this->disCache[$d->regency_id.'|'.Str::lower($d->name)] = $d->id;
        }
        foreach (School::all(['district_id', 'name']) as $s) {
            $this->schoolCache[$s->district_id.'|'.Str::lower($s->name)] = true;
        }
        $this->cacheLoaded = true;
    }

    private function looksLikeHeader(?string $a, ?string $b, ?string $c, ?string $d): bool
    {
        $joined = Str::lower(implode(' ', array_filter([$a, $b, $c, $d])));
        return Str::contains($joined, ['propinsi', 'provinsi', 'kabupaten', 'kecamatan', 'nama sekolah']);
    }

    private function getProvince(string $name): int
    {
        $key = Str::lower($name);
        if (isset($this->provCache[$key])) return $this->provCache[$key];

        $id = DB::table('provinces')->insertGetId([
            'name' => $name, 'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->newProvinces++;
        return $this->provCache[$key] = $id;
    }

    private function getRegency(int $provinceId, string $name): int
    {
        $key = $provinceId.'|'.Str::lower($name);
        if (isset($this->regCache[$key])) return $this->regCache[$key];

        $id = DB::table('regencies')->insertGetId([
            'province_id' => $provinceId, 'name' => $name,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->newRegencies++;
        return $this->regCache[$key] = $id;
    }

    private function getDistrict(int $regencyId, string $name): int
    {
        $key = $regencyId.'|'.Str::lower($name);
        if (isset($this->disCache[$key])) return $this->disCache[$key];

        $id = DB::table('districts')->insertGetId([
            'regency_id' => $regencyId, 'name' => $name,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->newDistricts++;
        return $this->disCache[$key] = $id;
    }

    private function clean($value): ?string
    {
        if ($value === null) return null;
        $v = trim((string) $value);
        return $v === '' ? null : $v;
    }
}
