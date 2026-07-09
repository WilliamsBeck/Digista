<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class QuestionsTemplateExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return collect([
            [
                '1', // Urutan Soal
                'Ini adalah contoh teks pertanyaan pertama?', // Teks Pertanyaan
                'none', // Tipe Media Soal (none/image/video)
                '', // URL Media Soal
                '', // Durasi Media Soal (detik)
                'Ini adalah contoh pilihan jawaban A', // Teks Pilihan A
                'LD:1, CT:0.5', // Kompetensi & Bobot A
                'none', // Tipe Media Pilihan A
                '', // URL Media Pilihan A
                'Ini adalah contoh pilihan jawaban B', // Teks Pilihan B
                'LK:1', // Kompetensi & Bobot B
                'none', // Tipe Media Pilihan B
                '', // URL Media Pilihan B
                'Ini adalah contoh pilihan jawaban C', // Teks Pilihan C
                'CT:0.5', // Kompetensi & Bobot C
                'none', // Tipe Media Pilihan C
                '', // URL Media Pilihan C
                'Ini adalah contoh pilihan jawaban D', // Teks Pilihan D
                'DPS:1', // Kompetensi & Bobot D
                'none', // Tipe Media Pilihan D
                '', // URL Media Pilihan D
            ]
        ]);
    }

    public function headings(): array
    {
        return [
            'Urutan Soal',
            'Teks Pertanyaan',
            'Tipe Media Soal (none/image/video)',
            'URL Media Soal',
            'Durasi Media Soal (detik)',
            'Teks Pilihan A',
            'Kompetensi Bobot A',
            'Tipe Media Pilihan A',
            'URL Media Pilihan A',
            'Teks Pilihan B',
            'Kompetensi Bobot B',
            'Tipe Media Pilihan B',
            'URL Media Pilihan B',
            'Teks Pilihan C',
            'Kompetensi Bobot C',
            'Tipe Media Pilihan C',
            'URL Media Pilihan C',
            'Teks Pilihan D',
            'Kompetensi Bobot D',
            'Tipe Media Pilihan D',
            'URL Media Pilihan D',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
