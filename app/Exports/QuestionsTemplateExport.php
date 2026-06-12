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
                'LD', // Kode Kompetensi A
                '1.0', // Bobot A
                'none', // Tipe Media Pilihan A
                '', // URL Media Pilihan A
                'Ini adalah contoh pilihan jawaban B', // Teks Pilihan B
                'LK', // Kode Kompetensi B
                '0.5', // Bobot B
                'none', // Tipe Media Pilihan B
                '', // URL Media Pilihan B
                'Ini adalah contoh pilihan jawaban C', // Teks Pilihan C
                'CT', // Kode Kompetensi C
                '0', // Bobot C
                'none', // Tipe Media Pilihan C
                '', // URL Media Pilihan C
                'Ini adalah contoh pilihan jawaban D', // Teks Pilihan D
                'DPS', // Kode Kompetensi D
                '0', // Bobot D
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
            'Kode Kompetensi A',
            'Bobot A (0-1)',
            'Tipe Media Pilihan A (none/image/video)',
            'URL Media Pilihan A',
            'Teks Pilihan B',
            'Kode Kompetensi B',
            'Bobot B (0-1)',
            'Tipe Media Pilihan B (none/image/video)',
            'URL Media Pilihan B',
            'Teks Pilihan C',
            'Kode Kompetensi C',
            'Bobot C (0-1)',
            'Tipe Media Pilihan C (none/image/video)',
            'URL Media Pilihan C',
            'Teks Pilihan D',
            'Kode Kompetensi D',
            'Bobot D (0-1)',
            'Tipe Media Pilihan D (none/image/video)',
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
