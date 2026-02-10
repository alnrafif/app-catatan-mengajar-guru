<?php

namespace App\Exports;

use App\Models\Guru;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Maatwebsite\Excel\Facades\Excel;

class GuruExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    
    public function collection()
    {
        return Guru::orderBy('nama')->get();
    }

    public function headings(): array
    {
        return [
            'NIP',
            'Nama',
            'Jenis Kelamin',
            'Tanggal Lahir',
            'Alamat',
            'Telepon',
            'Email',
            'Gelar',
            'Bidang Studi',
            'Status',
            'Tanggal Bergabung',
            'Foto',
            'Dibuat Pada',
            'Diperbarui Pada'
        ];
    }

    public function map($guru): array
    {
        return [
            $guru->nip,
            $guru->nama,
            $guru->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan',
            $guru->tanggal_lahir,
            $guru->alamat,
            $guru->telepon,
            $guru->email,
            $guru->gelar ?? '-',
            $guru->bidang_studi,
            $this->formatStatus($guru->status),
            $guru->tanggal_bergabung,
            $guru->foto ?? '-',
            $guru->created_at->format('d/m/Y H:i'),
            $guru->updated_at->format('d/m/Y H:i')
        ];
    }

    private function formatStatus($status): string
    {
        $statuses = [
            'aktif' => 'Aktif',
            'non-aktif' => 'Non-Aktif',
            'cuti' => 'Cuti'
        ];
        
        return $statuses[$status] ?? $status;
    }

    public function styles(Worksheet $sheet)
    {

        $sheet->getStyle('A1:N1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4F46E5']
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ]
        ]);

        $sheet->getStyle('A1:N' . ($sheet->getHighestRow()))
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        $sheet->getStyle('E2:E' . $sheet->getHighestRow())
            ->getAlignment()
            ->setWrapText(true);

        return [

            1 => ['font' => ['bold' => true]],
        ];
    }

    public function export()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new GuruExport(), 'data-guru.xlsx');
    }
}