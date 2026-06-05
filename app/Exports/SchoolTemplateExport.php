<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class SchoolTemplateExport implements FromArray, WithHeadings, WithTitle
{
    public function headings(): array
    {
        return ['Propinsi', 'Kabupaten/Kota', 'Kecamatan', 'Nama Sekolah', 'Alamat'];
    }

    public function array(): array
    {
        return [
            ['Prov. Jawa Tengah', 'Kab. Pati', 'Kec. Kayen', 'SMA JOYO KUSUMO KAYEN', 'JL. DESA PASURUHAN KAYEN'],
            ['Prov. Jawa Tengah', 'Kota Semarang', 'Kec. Semarang Timur', 'SMA PANCASILA', 'JL. BRIGJEND KATAMSO NO. 24'],
        ];
    }

    public function title(): string
    {
        return 'sekolah';
    }
}
