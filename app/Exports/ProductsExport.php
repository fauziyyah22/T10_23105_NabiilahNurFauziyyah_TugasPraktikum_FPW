<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ProductsExport implements FromCollection, WithHeadings, WithEvents, WithMapping, WithColumnWidths, WithStyles
{
    protected $rowNumber = 0;

    public function collection()
    {
        return Product::all();
    }

    public function map($product): array
    {
        $this->rowNumber++;
        return [
            $this->rowNumber,
            $product->id,
            $product->product_name,
            $product->unit,
            $product->type,
            $product->information,
            $product->qty,
            $product->producer,
        ];
    }

    public function headings(): array
    {
        return ['No', 'ID', 'Name', 'Unit', 'Category', 'Description', 'Stock', 'Supplier'];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 8,
            'C' => 22,
            'D' => 10,
            'E' => 18,
            'F' => 25,
            'G' => 10,
            'H' => 22,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [5 => ['font' => ['bold' => true]]];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // === Sisipkan ruang header ===
                $sheet->insertNewRowBefore(1, 5);

                // === Logo di kiri atas ===
                $drawing = new Drawing();
                $drawing->setPath(public_path('images/logo.jpg')); // Ganti path logo kamu
                $drawing->setHeight(70);
                $drawing->setCoordinates('A1');
                $drawing->setOffsetX(10);
                $drawing->setOffsetY(5);
                $drawing->setWorksheet($sheet);

                // === Judul Tengah ===
                $sheet->mergeCells('A1:H1');
                $sheet->setCellValue('A1', 'Warung Sembako');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->mergeCells('A2:H2');
                $sheet->setCellValue('A2', 'Rekap Stock Produk Gudang');
                $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(13)->getColor()->setRGB('B22222');
                $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->mergeCells('A3:H3');
                $sheet->setCellValue('A3', 'Periode : ' . date('d/m/Y') . ' s/d ' . date('d/m/Y'));
                $sheet->getStyle('A3')->getFont()->setItalic(true);
                $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // === Header tabel ===
                $sheet->getStyle('A5:H5')->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '4A5568']
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                    ],
                ]);

                // === Border semua data ===
                $highestRow = $sheet->getHighestRow();
                $sheet->getStyle("A5:H{$highestRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                    ],
                ]);

                // === Zebra striping ===
                for ($row = 6; $row <= $highestRow; $row++) {
                    if ($row % 2 == 0) {
                        $sheet->getStyle("A{$row}:H{$row}")->applyFromArray([
                            'fill' => [
                                'fillType' => Fill::FILL_SOLID,
                                'startColor' => ['rgb' => 'F7FAFC']
                            ],
                        ]);
                    }
                }

                // === Rata tengah kolom No dan Stock ===
                $sheet->getStyle("A6:A{$highestRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("G6:G{$highestRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // === Tambah catatan di luar tabel ===
                $footerRow = $highestRow + 2;
                $sheet->mergeCells("A{$footerRow}:H{$footerRow}");
                $sheet->setCellValue("A{$footerRow}", '*) Termasuk di dalamnya transaksi stock masuk, stock keluar, dan saldo awal stock');
                $sheet->getStyle("A{$footerRow}")->getFont()->setItalic(true)->setSize(10);
                $sheet->getStyle("A{$footerRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                // === Tambah ruang kosong sebelum tanda tangan ===
                $signStart = $footerRow + 3;

                // === Baris tanda tangan ===
                $sheet->setCellValue("B{$signStart}", 'Dilaksanakan Oleh,');
                $sheet->setCellValue("D{$signStart}", 'Diketahui Oleh,');
                $sheet->setCellValue("F{$signStart}", 'Disetujui Oleh,');

                // === Baris nama jabatan ===
                $sheet->setCellValue("B" . ($signStart + 4), 'Logistik');
                $sheet->setCellValue("D" . ($signStart + 4), 'Kepala Depo');
                $sheet->setCellValue("F" . ($signStart + 4), 'Fin & ACC');

                // === Baris tanda tangan (garis bawah) ===
                $sheet->setCellValue("B" . ($signStart + 5), '(.....................)');
                $sheet->setCellValue("D" . ($signStart + 5), '(.....................)');
                $sheet->setCellValue("F" . ($signStart + 5), '(.....................)');

                // === Rata tengah area tanda tangan ===
                $sheet->getStyle("B{$signStart}:H" . ($signStart + 5))
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // === Spasi antar bagian rapi ===
                $sheet->getRowDimension($footerRow)->setRowHeight(20);
                $sheet->getRowDimension($signStart)->setRowHeight(25);
            },
        ];
    }
}
