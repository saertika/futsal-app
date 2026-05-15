<?php

namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BookingExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        // 1. Ambil semua data booking
        $data = Booking::select('nama_pemesan', 'lapangan', 'jam_mulai', 'durasi', 'total_bayar')->get();

        // 2. Hitung total bayar (Omzet)
        $totalOmzet = $data->sum('total_bayar');

        // 3. Tambahkan baris total di paling bawah koleksi
        $data->push([
            'nama_pemesan' => '',
            'lapangan'     => '',
            'jam_mulai'    => '',
            'durasi'       => 'TOTAL PENDAPATAN :',
            'total_bayar'  => $totalOmzet,
        ]);

        return $data;
    }

    public function headings(): array
    {
        return [
            'NAMA PEMESAN',
            'JENIS LAPANGAN',
            'WAKTU MULAI',
            'DURASI (JAM)',
            'TOTAL BAYAR'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $highestRow = $sheet->getHighestRow();

        return [
            // Style Header
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '1E3A8A']
                ],
                'alignment' => ['horizontal' => 'center']
            ],

            // Style Baris Total (Baris terakhir)
            $highestRow => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'F2F2F2'] // Abu-abu muda biar beda
                ],
            ],

            // Border untuk seluruh area
            'A1:E' . $highestRow => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
            ],
        ];
    }
}