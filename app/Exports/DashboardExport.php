<?php

namespace App\Exports;

use App\Models\YieldTonase;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Carbon\Carbon;

class DashboardExport implements FromCollection, WithEvents
{
    protected $tanggal;

    public function __construct($tanggal)
    {
        $this->tanggal = $tanggal;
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
                $tanggal = $this->tanggal;

                /*
                =====================
                QUERY BAHAN
                =====================
                */

                $bahan = DB::table('timbangan_bahans')
                    ->join('bahans', 'timbangan_bahans.bahan_id', '=', 'bahans.id')
                    ->join('tanggal_bahans', 'timbangan_bahans.tanggal_bahan_id', '=', 'tanggal_bahans.id')
                    ->select(
                        'bahans.nama',
                        DB::raw('SUM(timbangan_bahans.pcs) as total_pcs'),
                        DB::raw('SUM(timbangan_bahans.berat) as total_berat')
                    )
                    ->whereDate('tanggal_bahans.tanggal', $tanggal)
                    ->groupBy('bahans.id', 'bahans.nama')
                    ->get();

                /*
                =====================
                QUERY FRESH
                =====================
                */

                $fresh = DB::table('timbangans')
                    ->join('tujuan_produks', 'timbangans.tujuan_produk_id', '=', 'tujuan_produks.id')
                    ->join('produks', 'tujuan_produks.produk_id', '=', 'produks.id')
                    ->join('tujuans', 'tujuan_produks.tujuan_id', '=', 'tujuans.id')
                    ->join('tanggal_kirimans', 'tujuans.tanggal_kiriman_id', '=', 'tanggal_kirimans.id')
                    ->select(
                        'produks.nama_produk',
                        DB::raw('SUM(timbangans.pcs) as total_pcs'),
                        DB::raw('SUM(timbangans.berat) as total_berat')
                    )
                    ->where('tanggal_kirimans.tipe', 'fresh')
                    ->whereDate('tanggal_kirimans.tanggal', $tanggal)
                    ->groupBy('produks.id', 'produks.nama_produk')
                    ->get()
                    ->values();

                /*
                =====================
                QUERY FROZEN
                =====================
                */

                $frozen = DB::table('timbangans')
                    ->join('tujuan_produks', 'timbangans.tujuan_produk_id', '=', 'tujuan_produks.id')
                    ->join('produks', 'tujuan_produks.produk_id', '=', 'produks.id')
                    ->join('tujuans', 'tujuan_produks.tujuan_id', '=', 'tujuans.id')
                    ->join('tanggal_kirimans', 'tujuans.tanggal_kiriman_id', '=', 'tanggal_kirimans.id')
                    ->select(
                        'produks.nama_produk',
                        DB::raw('SUM(timbangans.pcs) as total_pcs'),
                        DB::raw('SUM(timbangans.berat) as total_berat')
                    )
                    ->where('tanggal_kirimans.tipe', 'frozen')
                    ->whereDate('tanggal_kirimans.tanggal', $tanggal)
                    ->groupBy('produks.id', 'produks.nama_produk')
                    ->get()
                    ->values();

                /*
                =====================
                TOTAL
                =====================
                */

                $bahanTotal = $bahan->sum('total_berat');
                $freshTotal = $fresh->sum('total_berat');
                $frozenTotal = $frozen->sum('total_berat');

                $susut = $bahanTotal - ($freshTotal + $frozenTotal);

                $persenSusut = $bahanTotal > 0
                    ? ($susut / $bahanTotal) * 100
                    : 0;

                $tonase = YieldTonase::where('tanggal', $tanggal)
                    ->value('tonase') ?? 0;

                $yield = $bahanTotal > 0
                    ? ($tonase / $bahanTotal) * 100
                    : 0;

                /*
                =====================
                HEADER
                =====================
                */

                $sheet->getColumnDimension('A')->setWidth(6);
                $sheet->getColumnDimension('B')->setWidth(20);
                $sheet->getColumnDimension('C')->setWidth(9);
                $sheet->getColumnDimension('D')->setWidth(10);

                $sheet->getColumnDimension('E')->setWidth(4);

                $sheet->getColumnDimension('F')->setWidth(6);
                $sheet->getColumnDimension('G')->setWidth(20);
                $sheet->getColumnDimension('H')->setWidth(9);
                $sheet->getColumnDimension('I')->setWidth(10);

                $sheet->mergeCells('A1:I1');
                $sheet->setCellValue('A1', 'LAPORAN PRODUKSI');

                $sheet->getStyle('A1')->getFont()
                    ->setBold(true)
                    ->setSize(16);

                $sheet->getStyle('A1')->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $tanggalIndo = Carbon::parse($tanggal)
                    ->locale('id')
                    ->translatedFormat('d F Y');

                $sheet->mergeCells('A2:I2');
                $sheet->setCellValue('A2', 'Tanggal : ' . $tanggalIndo);


                // $sheet->getStyle('C2:D2')
                //     ->getAlignment()
                //     ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                /*
                =====================
                BAHAN
                =====================
                */

                $row = 4;

                $sheet->getStyle("A5:D5")->applyFromArray([
                    'font' => [
                        'bold' => true
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER
                    ]
                ]);

                $sheet->mergeCells("A$row:D$row");
                $sheet->setCellValue("A$row", "BAHAN");

                $sheet->getStyle("A$row")->getFont()->setBold(true);

                $row++;

                $sheet->setCellValue("A$row", "No");
                $sheet->setCellValue("B$row", "Nama");
                $sheet->setCellValue("C$row", "PCS");
                $sheet->setCellValue("D$row", "Berat");

                $sheet->getStyle("A$row:D$row")->getFont()->setBold(true);

                $startBahan = $row;

                foreach ($bahan as $i => $item) {

                    $row++;

                    $sheet->setCellValue("A$row", $i + 1);
                    $sheet->setCellValue("B$row", $item->nama);
                    $sheet->setCellValue("C$row", $item->total_pcs);
                    $sheet->setCellValue("D$row", $item->total_berat);
                }

                $sheet->getStyle("A$startBahan:D$row")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                /*
                =====================
                FRESH & FROZEN
                =====================
                */

                $row += 3;

                $sheet->mergeCells("A$row:D$row");
                $sheet->setCellValue("A$row", "FRESH");

                $sheet->mergeCells("F$row:I$row");
                $sheet->setCellValue("F$row", "FROZEN");

                $sheet->getStyle("A$row:I$row")->getFont()->setBold(true);

                $row++;

                $headerRow = $row;

                $sheet->getStyle("A{$headerRow}:I{$headerRow}")
                    ->applyFromArray([
                        'font' => [
                            'bold' => true
                        ],
                        'alignment' => [
                            'horizontal' => Alignment::HORIZONTAL_CENTER,
                            'vertical' => Alignment::VERTICAL_CENTER
                        ]
                    ]);

                foreach (['A', 'F'] as $col) {
                    $sheet->setCellValue($col . $row, 'No');
                    $sheet->setCellValue(chr(ord($col) + 1) . $row, 'Produk');
                    $sheet->setCellValue(chr(ord($col) + 2) . $row, 'PCS');
                    $sheet->setCellValue(chr(ord($col) + 3) . $row, 'Berat');
                }

                $sheet->getStyle("A$row:I$row")->getFont()->setBold(true);

                $max = max($fresh->count(), $frozen->count());

                for ($i = 0; $i < $max; $i++) {

                    $r = $row + 1 + $i;

                    if (isset($fresh[$i])) {
                        $sheet->setCellValue("A$r", $i + 1);
                        $sheet->setCellValue("B$r", $fresh[$i]->nama_produk);
                        $sheet->setCellValue("C$r", $fresh[$i]->total_pcs);
                        $sheet->setCellValue("D$r", $fresh[$i]->total_berat);
                    }

                    if (isset($frozen[$i])) {
                        $sheet->setCellValue("F$r", $i + 1);
                        $sheet->setCellValue("G$r", $frozen[$i]->nama_produk);
                        $sheet->setCellValue("H$r", $frozen[$i]->total_pcs);
                        $sheet->setCellValue("I$r", $frozen[$i]->total_berat);
                    }
                }

                $lastFreshFrozen = $row + $max;

                $sheet->getStyle("A$headerRow:D$lastFreshFrozen")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                $sheet->getStyle("F$headerRow:I$lastFreshFrozen")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                $sheet->getStyle("A1:I200")
                    ->getAlignment()
                    ->setVertical(Alignment::VERTICAL_CENTER);

                $sheet->getStyle("A1:A200")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle("C1:D200")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle("H1:I200")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);


                $rekapRow = $lastFreshFrozen + 3;

                /*
|--------------------------------------------------------------------------
| REKAP SUSUT
|--------------------------------------------------------------------------
*/

                $sheet->mergeCells("A{$rekapRow}:D{$rekapRow}");
                $sheet->setCellValue("A{$rekapRow}", "REKAP SUSUT");

                $sheet->getStyle("A$rekapRow:I$rekapRow")->getFont()->setBold(true);

                $susutHeader = $rekapRow + 1;

                $sheet->mergeCells("A{$susutHeader}:B{$susutHeader}");
                $sheet->setCellValue("A{$susutHeader}", "Keterangan");

                $sheet->setCellValue("C{$susutHeader}", "Nilai");

                $dataRow = $susutHeader + 1;

                $sheet->getStyle("A{$susutHeader}:D{$susutHeader}")->applyFromArray([
                    'font' => [
                        'bold' => true
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER
                    ]
                ]);

                $sheet->mergeCells("A{$dataRow}:B{$dataRow}");
                $sheet->setCellValue("A{$dataRow}", "Total Bahan");
                $sheet->setCellValue("C{$dataRow}", $bahanTotal);

                $dataRow++;

                $sheet->mergeCells("A{$dataRow}:B{$dataRow}");
                $sheet->setCellValue("A{$dataRow}", "Total Fresh");
                $sheet->setCellValue("C{$dataRow}", $freshTotal);

                $dataRow++;

                $sheet->mergeCells("A{$dataRow}:B{$dataRow}");
                $sheet->setCellValue("A{$dataRow}", "Total Frozen");
                $sheet->setCellValue("C{$dataRow}", $frozenTotal);

                $dataRow++;

                $sheet->mergeCells("A{$dataRow}:B{$dataRow}");
                $sheet->setCellValue("A{$dataRow}", "Susut");
                $sheet->setCellValue("C{$dataRow}", $susut);

                $dataRow++;

                $sheet->mergeCells("A{$dataRow}:B{$dataRow}");
                $sheet->setCellValue("A{$dataRow}", "% Susut");
                $sheet->setCellValue("C{$dataRow}", round($persenSusut, 2) . '%');

                $sheet->getStyle("A{$susutHeader}:C{$dataRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                /*
|--------------------------------------------------------------------------
| REKAP YIELD
|--------------------------------------------------------------------------
*/
                $yieldRow = 4;

                $sheet->mergeCells("F{$yieldRow}:H{$yieldRow}");
                $sheet->setCellValue("F{$yieldRow}", "REKAP YIELD");

                $sheet->getStyle("F$yieldRow:H$yieldRow")->getFont()->setBold(true);

                $yieldHeader = $yieldRow + 1;

                $sheet->mergeCells("F{$yieldHeader}:G{$yieldHeader}");
                $sheet->setCellValue("F{$yieldHeader}", "Keterangan");

                $sheet->setCellValue("H{$yieldHeader}", "Nilai");

                $sheet->getStyle("F{$yieldHeader}:H{$yieldHeader}")->applyFromArray([
                    'font' => [
                        'bold' => true
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER
                    ]
                ]);

                $yieldRow = $yieldHeader + 1;

                $sheet->mergeCells("F{$yieldRow}:G{$yieldRow}");
                $sheet->setCellValue("F{$yieldRow}", "Total Bahan");
                $sheet->setCellValue("H{$yieldRow}", $bahanTotal);

                $yieldRow++;

                $sheet->mergeCells("F{$yieldRow}:G{$yieldRow}");
                $sheet->setCellValue("F{$yieldRow}", "Tonase");
                $sheet->setCellValue("H{$yieldRow}", $tonase);

                $yieldRow++;

                $sheet->mergeCells("F{$yieldRow}:G{$yieldRow}");
                $sheet->setCellValue("F{$yieldRow}", "Yield");
                $sheet->setCellValue("H{$yieldRow}", round($yield, 2) . '%');

                $sheet->getStyle("F{$yieldHeader}:H{$yieldRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);


                $sheet->getStyle("A1:I" . $sheet->getHighestRow())
                    ->getAlignment()
                    ->setVertical(Alignment::VERTICAL_CENTER);

                $sheet->getStyle("A:I")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle("B:B")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT);

                $sheet->getStyle("G:G")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT);
            }
        ];
    }
}
