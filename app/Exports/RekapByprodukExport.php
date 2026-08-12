<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Border;

class RekapByprodukExport implements FromCollection, WithEvents
{
    protected $rit_id;

    public function __construct($id)
    {
        $this->rit_id = $id;
    }

    public function collection()
    {
        return collect([]);
    }

    public function registerEvents(): array
    {
        return [

            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                $MAX_ROW = 10;

                /*
                =============================
                1 BLOCK = 3 KOLOM
                NO | PCS | KG
                =============================
                */

                $MAX_BLOCK_PER_ROW = 6;

                $rit = DB::table('rits')
                    ->where('id', $this->rit_id)
                    ->first();

                $produk = DB::table('rit_byproduks')
                    ->join('byproduks', 'byproduks.id', '=', 'rit_byproduks.byproduk_id')
                    ->where('rit_byproduks.rit_id', $this->rit_id)
                    ->select(
                        'rit_byproduks.id',
                        'byproduks.nama'
                    )
                    ->orderBy('byproduks.nama')
                    ->get();

                /*
                =============================
                HEADER
                =============================
                */

                $sheet->setCellValue('B1', 'PT Widodo Makmur Unggas Tbk.');
                $sheet->getStyle('B1')->getFont()->setBold(true)->setSize(10);

                $sheet->mergeCells('A4:S4');
                $sheet->setCellValue('A4', 'TALLY BY PRODUK');

                $sheet->getStyle('A4')->getFont()->setBold(true)->setSize(14);

                $sheet->getStyle('A4')
                    ->getAlignment()
                    ->setHorizontal('center');

                $sheet->setCellValue('A5', 'Tanggal');
                $sheet->setCellValue(
                    'C5',
                    ': ' . formatTanggalIndo($rit->created_at ?? now())
                );

                $sheet->setCellValue('P5', 'RIT');
                $sheet->setCellValue('Q5', ': ' . ($rit->nomor_rit ?? '-'));

                /*
                =============================
                FORM
                =============================
                */

                $sheet->mergeCells('P1:Q1');
                $sheet->mergeCells('P2:Q2');
                $sheet->mergeCells('P3:Q3');

                $sheet->mergeCells('R1:S1');
                $sheet->mergeCells('R2:S2');
                $sheet->mergeCells('R3:S3');

                $sheet->setCellValue('P1', 'Kode Doc. :');
                $sheet->setCellValue('P2', 'Rev. :');

                $sheet->setCellValue('R1', 'PRD/SOP-01/FRM-03');
                $sheet->setCellValue('R2', '01');

                $sheet->getStyle("P1:S2")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                /*
                =============================
                TABEL TIMBANGAN
                =============================
                */

                $startRow = 7;

                $blockIndex = 0;
                $maxRowGroup = 0;

                foreach ($produk as $p) {

                    $timbang = DB::table('timbangan_byproduks')
                        ->where('rit_byproduk_id', $p->id)
                        ->orderBy('urutan')
                        ->get();

                    $chunks = $timbang->chunk($MAX_ROW);

                    /*
                    jika kosong tetap buat tabel
                    */

                    if ($chunks->count() == 0) {
                        $chunks = collect([collect([])]);
                    }

                    foreach ($chunks as $chunk) {

                        $rowGroup = floor($blockIndex / $MAX_BLOCK_PER_ROW);

                        if ($rowGroup > $maxRowGroup) {
                            $maxRowGroup = $rowGroup;
                        }

                        /*
                        =============================
                        POSISI KOLOM
                        =============================
                        */

                        $colStart = 2 + ($blockIndex % $MAX_BLOCK_PER_ROW) * 3;

                        $rowStart = $startRow + ($rowGroup * 15);

                        $colNo = $colStart - 1;
                        $colPcs = $colStart;
                        $colKg = $colStart + 1;

                        /*
                        =============================
                        WIDTH
                        =============================
                        */

                        $sheet->getColumnDimension(
                            Coordinate::stringFromColumnIndex($colNo)
                        )->setWidth(4);

                        $sheet->getColumnDimension(
                            Coordinate::stringFromColumnIndex($colPcs)
                        )->setWidth(7);

                        $sheet->getColumnDimension(
                            Coordinate::stringFromColumnIndex($colKg)
                        )->setWidth(9);

                        /*
                        =============================
                        JUDUL ITEM
                        =============================
                        */

                        $sheet->mergeCellsByColumnAndRow(
                            $colPcs,
                            $rowStart,
                            $colKg,
                            $rowStart
                        );

                        $sheet->setCellValueByColumnAndRow(
                            $colPcs,
                            $rowStart,
                            $p->nama
                        );

                        $sheet->getStyleByColumnAndRow(
                            $colPcs,
                            $rowStart,
                            $colKg,
                            $rowStart
                        )->getFont()->setBold(true);

                        $sheet->getStyleByColumnAndRow(
                            $colPcs,
                            $rowStart,
                            $colKg,
                            $rowStart
                        )->getAlignment()
                            ->setHorizontal(
                                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER
                            )
                            ->setVertical(
                                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
                            );

                        /*
                        =============================
                        HEADER
                        =============================
                        */

                        $sheet->mergeCellsByColumnAndRow(
                            $colNo,
                            $rowStart,
                            $colNo,
                            $rowStart + 2
                        );

                        $sheet->setCellValueByColumnAndRow(
                            $colNo,
                            $rowStart,
                            'NO'
                        );

                        $sheet->setCellValueByColumnAndRow(
                            $colPcs,
                            $rowStart + 2,
                            'PCS'
                        );

                        $sheet->setCellValueByColumnAndRow(
                            $colKg,
                            $rowStart + 2,
                            'KG'
                        );

                        /*
                        =============================
                        DATA
                        =============================
                        */

                        $row = $rowStart + 3;
                        $no = 1;

                        foreach ($chunk as $t) {

                            $sheet->setCellValueByColumnAndRow(
                                $colNo,
                                $row,
                                $no
                            );

                            $sheet->setCellValueByColumnAndRow(
                                $colPcs,
                                $row,
                                $t->pcs
                            );

                            $sheet->setCellValueByColumnAndRow(
                                $colKg,
                                $row,
                                $t->berat
                            );

                            $row++;
                            $no++;
                        }

                        /*
                        =============================
                        TOTAL
                        =============================
                        */

                        $sheet->setCellValueByColumnAndRow(
                            $colNo,
                            $rowStart + 13,
                            'TOTAL'
                        );

                        $sheet->setCellValueByColumnAndRow(
                            $colPcs,
                            $rowStart + 13,
                            "=SUM(" .
                                Coordinate::stringFromColumnIndex($colPcs) .
                                ($rowStart + 3) . ":" .
                                Coordinate::stringFromColumnIndex($colPcs) .
                                ($rowStart + 12) . ")"
                        );

                        $sheet->setCellValueByColumnAndRow(
                            $colKg,
                            $rowStart + 13,
                            "=SUM(" .
                                Coordinate::stringFromColumnIndex($colKg) .
                                ($rowStart + 3) . ":" .
                                Coordinate::stringFromColumnIndex($colKg) .
                                ($rowStart + 12) . ")"
                        );

                        /*
                        =============================
                        BORDER
                        =============================
                        */

                        $sheet->getStyleByColumnAndRow(
                            $colNo,
                            $rowStart,
                            $colKg,
                            $rowStart + 13
                        )->getBorders()
                            ->getAllBorders()
                            ->setBorderStyle(Border::BORDER_THIN);

                        /*
                        =============================
                        ALIGN
                        =============================
                        */

                        $sheet->getStyleByColumnAndRow(
                            $colNo,
                            $rowStart,
                            $colKg,
                            $rowStart + 13
                        )->getAlignment()
                            ->setHorizontal(
                                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER
                            )
                            ->setVertical(
                                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
                            );

                        /*
                        =============================
                        FORMAT KG
                        =============================
                        */

                        $sheet->getStyleByColumnAndRow(
                            $colKg,
                            $rowStart + 3,
                            $colKg,
                            $rowStart + 13
                        )->getNumberFormat()
                            ->setFormatCode('0.00');

                        $blockIndex++;
                    }
                }

                /*
                =============================
                REKAP
                =============================
                */

                $usedHeight = ($maxRowGroup + 1) * 15;

                $rekapStart = $startRow + $usedHeight + 1;

                /*
                =============================
                HEADER REKAP
                =============================
                */

                $sheet->mergeCells("A$rekapStart:B$rekapStart");
                $sheet->setCellValue("A$rekapStart", 'ITEM');

                $sheet->setCellValue("C$rekapStart", 'PCS');

                $sheet->mergeCells("D$rekapStart:E$rekapStart");
                $sheet->setCellValue("D$rekapStart", 'KG');

                $sheet->setCellValue("F$rekapStart", '%');

                $sheet->getStyle("A$rekapStart:F$rekapStart")
                    ->getFont()
                    ->setBold(true);

                $sheet->getStyle("A$rekapStart:F$rekapStart")
                    ->getAlignment()
                    ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
                    ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

                /*
                =============================
                DATA REKAP
                =============================
                */

                $rekap = DB::table('byproduks')

                    ->leftJoin('rit_byproduks', function ($join) {
                        $join->on('rit_byproduks.byproduk_id', '=', 'byproduks.id')
                            ->where('rit_byproduks.rit_id', '=', $this->rit_id);
                    })

                    ->leftJoin(
                        'timbangan_byproduks',
                        'timbangan_byproduks.rit_byproduk_id',
                        '=',
                        'rit_byproduks.id'
                    )

                    ->select(
                        'byproduks.nama',
                        DB::raw('COALESCE(SUM(timbangan_byproduks.pcs),0) as pcs'),
                        DB::raw('COALESCE(SUM(timbangan_byproduks.berat),0) as berat')
                    )

                    ->groupBy('byproduks.id', 'byproduks.nama')

                    ->orderBy('byproduks.nama')

                    ->get();

                /*
                =============================
                TOTAL BERAT
                =============================
                */

                $totalBeratKeseluruhan = $rekap->sum('berat');

                /*
                =============================
                LOOP REKAP
                =============================
                */

                $row = $rekapStart + 1;

                foreach ($rekap as $r) {

                    $persen = 0;

                    if ($totalBeratKeseluruhan > 0) {

                        $persen = ($r->berat / $totalBeratKeseluruhan) * 100;
                    }

                    /*
                    ITEM
                    */

                    $sheet->mergeCells("A$row:B$row");

                    $sheet->setCellValue("A$row", $r->nama);

                    /*
                    PCS
                    */

                    $sheet->setCellValue("C$row", $r->pcs);

                    /*
                    KG
                    */

                    $sheet->mergeCells("D$row:E$row");

                    $sheet->setCellValue("D$row", $r->berat);

                    /*
                    PERSEN
                    */

                    $sheet->setCellValue("F$row", $persen / 100);

                    /*
                    FORMAT KG
                    */

                    $sheet->getStyle("D$row:E$row")
                        ->getNumberFormat()
                        ->setFormatCode('#,##0.00');

                    /*
                    FORMAT %
                    */

                    $sheet->getStyle("F$row")
                        ->getNumberFormat()
                        ->setFormatCode('0.00%');

                    /*
                    ALIGN
                    */

                    $sheet->getStyle("C$row:F$row")
                        ->getAlignment()
                        ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                    $row++;
                }

                /*
                =============================
                TOTAL ROW
                =============================
                */

                $sheet->mergeCells("A$row:B$row");
                $sheet->setCellValue("A$row", 'TOTAL');

                $sheet->setCellValue("C$row", $rekap->sum('pcs'));

                $sheet->mergeCells("D$row:E$row");
                $sheet->setCellValue("D$row", $rekap->sum('berat'));

                $sheet->setCellValue("F$row", 1);

                /*
                FORMAT
                */

                $sheet->getStyle("A$row:F$row")
                    ->getFont()
                    ->setBold(true);

                $sheet->getStyle("D$row:E$row")
                    ->getNumberFormat()
                    ->setFormatCode('#,##0.00');

                $sheet->getStyle("F$row")
                    ->getNumberFormat()
                    ->setFormatCode('0.00%');

                /*
                ALIGN
                */

                $sheet->getStyle("C$row:F$row")
                    ->getAlignment()
                    ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                /*
                =============================
                BORDER REKAP
                =============================
                */

                $sheet->getStyle("A$rekapStart:F$row")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                /*
                =============================
                BORDER REKAP
                =============================
                */

                $sheet->getStyle("A$rekapStart:F" . ($row - 1))
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                /*
                =============================
                TTD
                =============================
                */

                $sheet->mergeCells("L$rekapStart:M$rekapStart");
                $sheet->mergeCells("N$rekapStart:O$rekapStart");
                $sheet->mergeCells("P$rekapStart:S$rekapStart");

                $sheet->setCellValue("L$rekapStart", 'Dibuat,');
                $sheet->setCellValue("N$rekapStart", 'Diterima,');
                $sheet->setCellValue("P$rekapStart", 'Mengetahui,');

                $sheet->mergeCells('L' . ($rekapStart + 4) . ':M' . ($rekapStart + 4));

                $sheet->setCellValue(
                    'L' . ($rekapStart + 4),
                    auth()->user()->name
                );

                $sheet->mergeCells('L' . ($rekapStart + 5) . ':M' . ($rekapStart + 5));
                $sheet->mergeCells('N' . ($rekapStart + 5) . ':O' . ($rekapStart + 5));
                $sheet->mergeCells('P' . ($rekapStart + 5) . ':Q' . ($rekapStart + 5));
                $sheet->mergeCells('R' . ($rekapStart + 5) . ':S' . ($rekapStart + 5));

                $sheet->setCellValue(
                    'L' . ($rekapStart + 5),
                    '(Tallyman)'
                );

                $sheet->setCellValue(
                    'N' . ($rekapStart + 5),
                    '(Admin Produksi)'
                );

                $sheet->setCellValue(
                    'P' . ($rekapStart + 5),
                    '(Leader Area)'
                );

                $sheet->setCellValue(
                    'R' . ($rekapStart + 5),
                    '(SPV Produksi)'
                );

                /*
                =============================
                ALIGN TTD
                =============================
                */

                $sheet->getStyle("L$rekapStart:S" . ($rekapStart + 5))
                    ->getAlignment()
                    ->setHorizontal(
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER
                    )
                    ->setVertical(
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
                    );

                /*
                =============================
                PRINT
                =============================
                */

                $sheet->getPageSetup()->setOrientation(
                    \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE
                );

                $sheet->getPageMargins()->setTop(0);
                $sheet->getPageMargins()->setRight(0);
                $sheet->getPageMargins()->setLeft(0.2);
                $sheet->getPageMargins()->setBottom(0);

                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(false);
            }
        ];
    }
}
