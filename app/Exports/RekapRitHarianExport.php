<?php

namespace App\Exports;

use App\Models\Byproduk;
use App\Models\Rit;
use App\Models\TanggalByproduk;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class RekapRitHarianExport implements FromCollection, WithEvents
{
    protected $tanggal_id;

    public function __construct($id)
    {
        $this->tanggal_id = $id;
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

                $tanggal = TanggalByproduk::findOrFail($this->tanggal_id);

                $rits = Rit::where('tanggal_byproduk_id', $tanggal->id)
                    ->orderByRaw('CAST(nomor_rit AS UNSIGNED)')
                    ->get();

                $byproduks = Byproduk::orderBy('id')->get();

                /*
            =========================
            HEADER
            =========================
            */

                $sheet->setCellValue(
                    'A1',
                    formatTanggalIndo($tanggal->tanggal)
                );

                $sheet->getStyle('A1')
                    ->getFont()
                    ->setBold(true);

                /*
            =========================
            HEADER PRODUK
            =========================
            */

                $col = 2;

                foreach ($byproduks as $bp) {

                    $pcsCol = Coordinate::stringFromColumnIndex($col);
                    $kgCol  = Coordinate::stringFromColumnIndex($col + 1);

                    $sheet->mergeCells(
                        $pcsCol . '3:' . $kgCol . '3'
                    );

                    $sheet->setCellValue(
                        $pcsCol . '3',
                        $bp->nama
                    );

                    $sheet->setCellValue(
                        $pcsCol . '4',
                        'Pcs'
                    );

                    $sheet->setCellValue(
                        $kgCol . '4',
                        'Kg'
                    );

                    $col += 2;
                }

                /*
            =========================
            TOTAL COLUMN
            =========================
            */

                $totalPcsCol = Coordinate::stringFromColumnIndex($col);
                $totalKgCol  = Coordinate::stringFromColumnIndex($col + 1);

                $sheet->mergeCells(
                    $totalPcsCol . '3:' .
                        $totalKgCol . '3'
                );

                $sheet->setCellValue(
                    $totalPcsCol . '3',
                    'TOTAL'
                );

                $sheet->setCellValue(
                    $totalPcsCol . '4',
                    'Pcs'
                );

                $sheet->setCellValue(
                    $totalKgCol . '4',
                    'Kg'
                );

                /*
            =========================
            HEADER RIT
            =========================
            */

                $sheet->mergeCells('A3:A4');
                $sheet->setCellValue('A3', 'RIT');

                $sheet->freezePane('B5');

                /*
            =========================
            DATA RIT
            =========================
            */

                $rowExcel = 5;

                foreach ($rits as $rit) {

                    $sheet->setCellValue(
                        'A' . $rowExcel,
                        $rit->nomor_rit
                    );

                    $col = 2;

                    $totalPcs = 0;
                    $totalKg = 0;

                    foreach ($byproduks as $bp) {

                        $hasil = DB::table('rit_byproduks')
                            ->leftJoin(
                                'timbangan_byproduks',
                                'timbangan_byproduks.rit_byproduk_id',
                                '=',
                                'rit_byproduks.id'
                            )
                            ->where('rit_byproduks.rit_id', $rit->id)
                            ->where('rit_byproduks.byproduk_id', $bp->id)
                            ->selectRaw('
                            COALESCE(SUM(timbangan_byproduks.pcs),0) pcs,
                            COALESCE(SUM(timbangan_byproduks.berat),0) berat
                        ')
                            ->first();

                        $sheet->setCellValueByColumnAndRow(
                            $col,
                            $rowExcel,
                            $hasil->pcs
                        );

                        $sheet->setCellValueByColumnAndRow(
                            $col + 1,
                            $rowExcel,
                            $hasil->berat
                        );

                        $totalPcs += $hasil->pcs;
                        $totalKg += $hasil->berat;

                        $col += 2;
                    }

                    $sheet->setCellValueByColumnAndRow(
                        $col,
                        $rowExcel,
                        $totalPcs
                    );

                    $sheet->setCellValueByColumnAndRow(
                        $col + 1,
                        $rowExcel,
                        $totalKg
                    );

                    $rowExcel++;
                }

                $sheet->getStyle(
                    $totalPcsCol . '3:' .
                        $totalKgCol . $rowExcel
                )->getFont()->setBold(true);
                /*
            =========================
            TOTAL BAWAH
            =========================
            */

                $sheet->setCellValue(
                    'A' . $rowExcel,
                    'TOTAL'
                );

                $col = 2;

                $grandPcs = 0;
                $grandKg = 0;

                foreach ($byproduks as $bp) {

                    $total = DB::table('rit_byproduks')
                        ->leftJoin(
                            'timbangan_byproduks',
                            'timbangan_byproduks.rit_byproduk_id',
                            '=',
                            'rit_byproduks.id'
                        )
                        ->join(
                            'rits',
                            'rits.id',
                            '=',
                            'rit_byproduks.rit_id'
                        )
                        ->where(
                            'rits.tanggal_byproduk_id',
                            $tanggal->id
                        )
                        ->where(
                            'rit_byproduks.byproduk_id',
                            $bp->id
                        )
                        ->selectRaw('
                        COALESCE(SUM(timbangan_byproduks.pcs),0) pcs,
                        COALESCE(SUM(timbangan_byproduks.berat),0) berat
                    ')
                        ->first();

                    $sheet->setCellValueByColumnAndRow(
                        $col,
                        $rowExcel,
                        $total->pcs
                    );

                    $sheet->setCellValueByColumnAndRow(
                        $col + 1,
                        $rowExcel,
                        $total->berat
                    );

                    $grandPcs += $total->pcs;
                    $grandKg += $total->berat;

                    $col += 2;
                }

                $sheet->setCellValueByColumnAndRow(
                    $col,
                    $rowExcel,
                    $grandPcs
                );

                $sheet->setCellValueByColumnAndRow(
                    $col + 1,
                    $rowExcel,
                    $grandKg
                );

                /*
            =========================
            STYLE
            =========================
            */

                $lastColumn = Coordinate::stringFromColumnIndex($col + 1);

                $sheet->getStyle(
                    'A3:' . $lastColumn . $rowExcel
                )
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                $sheet->getStyle(
                    'A3:' . $lastColumn . $rowExcel
                )
                    ->getAlignment()
                    ->setHorizontal(
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER
                    )
                    ->setVertical(
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
                    );

                $sheet->getStyle(
                    'A3:' . $lastColumn . '4'
                )->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => [
                            'rgb' => 'DDEBF7'
                        ]
                    ]
                ]);

                $sheet->getStyle(
                    'A' . $rowExcel . ':' . $lastColumn . $rowExcel
                )->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => [
                            'rgb' => 'DDEBF7'
                        ]
                    ]
                ]);
                /*
            =========================
            WIDTH
            =========================
            */

                for ($i = 1; $i <= ($col + 1); $i++) {

                    $sheet->getColumnDimension(
                        Coordinate::stringFromColumnIndex($i)
                    )->setWidth(10);
                }

                /*
            =========================
            PRINT
            =========================
            */

                $sheet->getPageSetup()->setOrientation(
                    \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE
                );

                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(false);
            }
        ];
    }
}
