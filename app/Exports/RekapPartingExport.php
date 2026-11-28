<?php

namespace App\Exports;

use App\Models\IndParting;
use App\Models\IndPartingBahan;
use App\Models\IndPartingHasil;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

class RekapPartingExport implements FromCollection, WithEvents
{
    protected $partingId;

    const MAX_ROW   = 10;
    const MAX_BLOCK = 9; 
    const BLOCK_H   = 15; 

    public function __construct($id)
    {
        $this->partingId = $id;
    }

    public function collection()
    {
        return collect([]);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet   = $event->sheet->getDelegate();
                $parting = IndParting::findOrFail($this->partingId);

                /*
                =============================
                DATA
                =============================
                */

                $bahanItems = IndPartingBahan::with(['bahan', 'timbangans'])
                    ->where('ind_parting_id', $this->partingId)
                    ->get()
                    ->map(fn($b) => (object) [
                        'nama'      => $b->bahan->nama_bahan ?? '-',
                        'sub'       => $b->keterangan ?? '',
                        'timbangan' => $b->timbangans->sortBy('urutan')->values(),
                    ]);

                $hasilItems = IndPartingHasil::with(['hasil', 'timbangans'])
                    ->where('ind_parting_id', $this->partingId)
                    ->get()
                    ->map(fn($h) => (object) [
                        'nama'      => $h->hasil->nama_hasil ?? '-',
                        'sub'       => $h->is_reject ? 'REJECT' : '',
                        'timbangan' => $h->timbangans->sortBy('urutan')->values(),
                    ]);

                /*
                =============================
                HEADER
                =============================
                */

                $sheet->setCellValue('B1', 'PT Widodo Makmur Unggas Tbk.');
                $sheet->getStyle('B1')->getFont()->setBold(true)->setSize(10);

                $sheet->mergeCells('I3:L3');
                $sheet->setCellValue('I3', ($parting->nama ?? ''));
                $sheet->getStyle('I3')->getFont()->setBold(true);
                $sheet->getStyle('I3')->getAlignment()->setHorizontal('center');

                if ($parting->klorin) {
                    $sheet->mergeCells('A3:E3');
                    $sheet->setCellValue('A3', 'Treatment Klorin');
                    $sheet->getStyle('A3:E3')->getFont()->setBold(true)->setSize(11);
                    $sheet->getStyle('A3:E3')->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_LEFT)
                        ->setVertical(Alignment::VERTICAL_CENTER);
                }

                $sheet->mergeCells('A4:S4');
                $sheet->setCellValue('A4', 'TALLY PARTING');
                $sheet->getStyle('A4')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A4')->getAlignment()->setHorizontal('center');

                $sheet->setCellValue('A5', 'Tanggal');
                $sheet->setCellValue('C5', ': ' . (formatTanggalIndo($parting->created_at) ?? ''));

                $sheet->setCellValue('A6', 'Prod. Date');
                $sheet->setCellValue('C6', ': ' . ($parting->prod_date ?? ''));

                $sheet->getColumnDimension('A')->setWidth(5.5);

                foreach (['P1:Q1', 'P2:Q2', 'P3:Q3', 'R1:S1', 'R2:S2', 'R3:S3'] as $m) {
                    $sheet->mergeCells($m);
                }

                $sheet->setCellValue('P1', 'Kode Doc. :');
                $sheet->setCellValue('P2', 'Rev. :');
                $sheet->setCellValue('P3', 'Tgl Efektif :');
                $sheet->setCellValue('R1', 'PRD/SOP-02/FRM-03');
                $sheet->setCellValue('R2', '02');
                $sheet->setCellValue('R3', '14 Desember 2022');

                $sheet->getStyle('P1:S3')->getBorders()->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                /*
                =============================
                TABEL TIMBANGAN (BAHAN atas, HASIL bawah)
                =============================
                */

                $row = 8;
                $row = $this->renderSection($sheet, $row, 'BAHAN', $bahanItems);
                $row = $this->renderSection($sheet, $row, 'HASIL', $hasilItems);

             /*
                =============================
                REKAP TOTAL (Bahan Baku, Hasil, Susut)
                =============================
                */

                $s = $row; // baris awal bagian bawah

                $bahanPcs   = $bahanItems->sum(fn($i) => $i->timbangan->sum('pcs'));
                $bahanBerat = $bahanItems->sum(fn($i) => $i->timbangan->sum('berat'));
                $hasilPcs   = $hasilItems->sum(fn($i) => $i->timbangan->sum('pcs'));
                $hasilBerat = $hasilItems->sum(fn($i) => $i->timbangan->sum('berat'));

                $center = Alignment::HORIZONTAL_CENTER;
                $middle = Alignment::VERTICAL_CENTER;

                $h = $s + 1;
                // HEADER (2 baris di-merge)
                $sheet->mergeCells("A{$s}:B" . ($s + 1));
                $sheet->mergeCells("C{$s}:C" . ($s + 1));
                $sheet->mergeCells("D{$s}:E" . ($s + 1));
                $sheet->mergeCells("F{$s}:F" . ($s + 1));
                $sheet->setCellValue("A{$s}", 'Item');
                $sheet->setCellValue("C{$s}", 'Ekor/ Pack');
                $sheet->setCellValue("D{$s}", 'KG');
                $sheet->setCellValue("F{$s}", '%');

                $sheet->getStyle("A{$s}:F" . ($s + 1))->getFont()->setBold(true);
                $sheet->getStyle("A{$s}:F" . ($s + 1))->getAlignment()
                    ->setHorizontal($center)->setVertical($middle)->setWrapText(true);

                // DATA
                $rBahan  = $s + 2;
                $rHasil  = $s + 3;
                $rSusut  = $s + 4;

                foreach ([$rBahan, $rHasil, $rSusut] as $r) {
                    $sheet->mergeCells("A{$r}:B{$r}");
                    $sheet->mergeCells("D{$r}:E{$r}");
                }

                $sheet->setCellValue("A{$rBahan}", 'Bahan Baku');
                $sheet->setCellValue("C{$rBahan}", $bahanPcs);
                $sheet->setCellValue("D{$rBahan}", $bahanBerat);

                $sheet->setCellValue("A{$rHasil}", 'Hasil');
                $sheet->setCellValue("C{$rHasil}", $hasilPcs);
                $sheet->setCellValue("D{$rHasil}", $hasilBerat);

                // SUSUT = total hasil - total bahan
                $sheet->setCellValue("A{$rSusut}", 'Susut');
                $sheet->setCellValue("C{$rSusut}", "=C{$rHasil}-C{$rBahan}");
                $sheet->setCellValue("D{$rSusut}", "=D{$rHasil}-D{$rBahan}");

                // % terhadap bahan baku
                foreach ([$rBahan, $rHasil, $rSusut] as $r) {
                    $sheet->setCellValue("F{$r}", "=IF(\$D{$rBahan}=0,0,D{$r}/\$D{$rBahan})");
                }

                $sheet->getStyle("A{$rBahan}:A{$rSusut}")->getFont()->setBold(true);
                $sheet->getStyle("A{$rBahan}:F{$rSusut}")->getAlignment()
                    ->setHorizontal($center)->setVertical($middle);
                $sheet->getStyle("D{$rBahan}:E{$rSusut}")->getNumberFormat()->setFormatCode('#,##0.00');
                $sheet->getStyle("F{$rBahan}")->getNumberFormat()->setFormatCode('0%');
                $sheet->getStyle("F{$rHasil}:F{$rSusut}")->getNumberFormat()->setFormatCode('0.00%');

                $sheet->getStyle("A{$s}:F{$rSusut}")->getBorders()->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

              
               /*
                =============================
                TABEL TEAM (H:K)
                =============================
                */

                $sheet->mergeCells("H{$s}:I{$h}");
                $sheet->setCellValue("H{$s}", 'Team');

                foreach (['J' => 'Jam Mulai', 'K' => 'Jam Selesai'] as $col => $title) {
                    $sheet->mergeCells("{$col}{$s}:{$col}{$h}");
                    $sheet->setCellValue("{$col}{$s}", $title);
                }

                $sheet->getStyle("H{$s}:K{$h}")->getFont()->setBold(true);
                $sheet->getStyle("H{$s}:K{$h}")->getAlignment()
                    ->setHorizontal($center)->setVertical($middle)->setWrapText(true);

                for ($r = $s + 2; $r <= $s + 6; $r++) {
                    $sheet->mergeCells("H{$r}:I{$r}");
                }

                // ISI DATA TEAM (baris pertama setelah header)
                $rTeam = $s + 2;

                $jamMulai = $parting->mulai
                    ? \Carbon\Carbon::parse($parting->mulai)->format('H:i')
                    : '';
                $jamSelesai = $parting->selesai
                    ? \Carbon\Carbon::parse($parting->selesai)->format('H:i')
                    : '';

                $sheet->setCellValueExplicit("H{$rTeam}", (string) ($parting->team ?? ''), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValueExplicit("J{$rTeam}", $jamMulai, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValueExplicit("K{$rTeam}", $jamSelesai, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);

                $sheet->getStyle("H" . ($s + 2) . ":K" . ($s + 6))->getAlignment()
                    ->setHorizontal($center)->setVertical($middle);

                $sheet->getStyle("H{$s}:K" . ($s + 6))->getBorders()->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                /*
                =============================
                TTD (L:S)
                =============================
                */

                $ttdRow = $s;

                $sheet->mergeCells("L{$ttdRow}:M{$ttdRow}");
                $sheet->mergeCells("N{$ttdRow}:O{$ttdRow}");
                $sheet->mergeCells("P{$ttdRow}:S{$ttdRow}");

                $sheet->setCellValue("L{$ttdRow}", 'Dibuat,');
                $sheet->setCellValue("N{$ttdRow}", 'Diterima,');
                $sheet->setCellValue("P{$ttdRow}", 'Mengetahui,');

                $sheet->mergeCells('L' . ($ttdRow + 4) . ':M' . ($ttdRow + 4));
                $sheet->setCellValue('L' . ($ttdRow + 4), auth()->user()->name);

                $sheet->mergeCells('L' . ($ttdRow + 5) . ':M' . ($ttdRow + 5));
                $sheet->mergeCells('N' . ($ttdRow + 5) . ':O' . ($ttdRow + 5));
                $sheet->mergeCells('P' . ($ttdRow + 5) . ':Q' . ($ttdRow + 5));
                $sheet->mergeCells('R' . ($ttdRow + 5) . ':S' . ($ttdRow + 5));

                $sheet->setCellValue('L' . ($ttdRow + 5), '(Tallyman)');
                $sheet->setCellValue('N' . ($ttdRow + 5), '(Admin Produksi)');
                $sheet->setCellValue('P' . ($ttdRow + 5), '(Leader Area)');
                $sheet->setCellValue('R' . ($ttdRow + 5), '(SPV Produksi)');

                $sheet->getStyle("L{$ttdRow}:S" . ($ttdRow + 5))
                    ->getAlignment()
                    ->setHorizontal($center)
                    ->setVertical($middle);

                for ($r = $s; $r <= $s + 6; $r++) {
                    $sheet->getRowDimension($r)->setRowHeight(15);
                }
                /*
                =============================
                PRINT SETTING
                =============================
                */

                $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
                $sheet->getPageMargins()->setTop(0);
                $sheet->getPageMargins()->setRight(0);
                $sheet->getPageMargins()->setLeft(0.2);
                $sheet->getPageMargins()->setBottom(0);
                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(false);
            },
        ];
    }

    /**
     * Gambar 1 section (BAHAN / HASIL) berisi blok-blok timbangan.
     * Return: baris berikutnya yang kosong setelah section.
     */
    private function renderSection($sheet, int $startRow, string $label, $items): int
    {
        $labelRow = $startRow - 1;
        $sheet->mergeCells("A{$labelRow}:B{$labelRow}");
        $sheet->setCellValue("A{$labelRow}", $label === 'BAHAN' ? 'Bahan Baku' : 'Hasil');
        $sheet->getStyle("A{$labelRow}:B{$labelRow}")->getFont()->setBold(true);

        $baseRow    = $startRow;
        $blockIndex = 0;

        foreach ($items as $item) {

            $chunks = $item->timbangan->isEmpty()
                ? collect([collect()])
                : $item->timbangan->chunk(self::MAX_ROW);

            foreach ($chunks as $chunk) {

                $rowGroup = (int) floor($blockIndex / self::MAX_BLOCK);
                $colStart = 2 + ($blockIndex % self::MAX_BLOCK) * 2;
                $rowStart = $baseRow + ($rowGroup * self::BLOCK_H);

                $colNo  = 1;
                $colPcs = $colStart;
                $colKg  = $colStart + 1;

                $L = fn($col) => Coordinate::stringFromColumnIndex($col);

                $sheet->getColumnDimension($L($colPcs))->setWidth(7);
                $sheet->getColumnDimension($L($colKg))->setWidth(9);

                // ITEM
                $sheet->mergeCells($L($colPcs) . $rowStart . ':' . $L($colKg) . $rowStart);
                $sheet->setCellValue($L($colPcs) . $rowStart, $item->nama);
                $sheet->getStyle($L($colPcs) . $rowStart . ':' . $L($colKg) . $rowStart)
                    ->getFont()->setBold(true);

                // SUB (supplier / reject)
                $r1 = $rowStart + 1;
                $sheet->mergeCells($L($colPcs) . $r1 . ':' . $L($colKg) . $r1);
                $sheet->setCellValue($L($colPcs) . $r1, $item->sub);
                $sheet->getStyle($L($colPcs) . $r1 . ':' . $L($colKg) . $r1)
                    ->getFont()->setBold(true);

                $sheet->getStyle($L($colPcs) . $rowStart . ':' . $L($colKg) . $r1)
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                    ->setVertical(Alignment::VERTICAL_CENTER);

                // HEADER NO
                $sheet->mergeCells("A{$rowStart}:A" . ($rowStart + 2));
                $sheet->setCellValue("A{$rowStart}", 'NO');
                $sheet->getStyle("A{$rowStart}:A" . ($rowStart + 2))->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                    ->setVertical(Alignment::VERTICAL_CENTER);

                $sheet->setCellValue($L($colPcs) . ($rowStart + 2), 'EKOR');
                $sheet->setCellValue($L($colKg) . ($rowStart + 2), 'KG');

                // DATA
                $r  = $rowStart + 3;
                $no = 1;
                foreach ($chunk as $t) {
                    $sheet->setCellValue("A{$r}", $no);
                    $sheet->setCellValue($L($colPcs) . $r, $t->pcs);
                    $sheet->setCellValue($L($colKg) . $r, $t->berat);
                    $r++;
                    $no++;
                }

                // TOTAL
                $totRow = $rowStart + 13;
                $sheet->setCellValue("A{$totRow}", 'TOTAL');
                foreach ([$colPcs, $colKg] as $c) {
                    $sheet->setCellValue(
                        $L($c) . $totRow,
                        '=SUM(' . $L($c) . ($rowStart + 3) . ':' . $L($c) . ($rowStart + 12) . ')'
                    );
                }

                // BORDER
                $sheet->getStyle("A{$rowStart}:" . $L($colKg) . $totRow)
                    ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

                // ALIGN CENTER
                $sheet->getStyle('A' . ($rowStart + 2) . ':' . $L($colKg) . $totRow)
                    ->getAlignment()->setHorizontal('center');

                $sheet->getStyle($L($colKg) . ($rowStart + 3) . ':' . $L($colKg) . $totRow)
                    ->getNumberFormat()->setFormatCode('0.00');

                $blockIndex++;
            }
        }

        $usedGroups = (int) ceil($blockIndex / self::MAX_BLOCK);

        return $baseRow + ($usedGroups * self::BLOCK_H);
    }

}