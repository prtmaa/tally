<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\YieldTonase;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DashboardExport;

class DashboardController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function dataFrozen(Request $request)
    {
        $rekap = DB::table('timbangans')
            ->join('tujuan_produks', 'timbangans.tujuan_produk_id', '=', 'tujuan_produks.id')
            ->join('produks', 'tujuan_produks.produk_id', '=', 'produks.id')
            ->join('tujuans', 'tujuan_produks.tujuan_id', '=', 'tujuans.id')
            ->join('tanggal_kirimans', 'tujuans.tanggal_kiriman_id', '=', 'tanggal_kirimans.id')
            ->select(
                'tanggal_kirimans.tanggal',
                'produks.nama_produk',
                DB::raw('SUM(timbangans.pcs) as total_pcs'),
                DB::raw('SUM(timbangans.berat) as total_berat')
            )

            // 🔥 DEFAULT 2 JENIS
            ->whereIn('tanggal_kirimans.tipe', ['frozen']);

        // 🔥 FILTER TANGGAL
        if ($request->tanggal) {
            $rekap->whereDate('tanggal_kirimans.tanggal', $request->tanggal);
        }

        $rekap->groupBy('tanggal_kirimans.tanggal', 'produks.id', 'produks.nama_produk')
            ->orderBy('tanggal_kirimans.tanggal', 'desc');

        return datatables()
            ->of($rekap)
            ->addIndexColumn()
            ->make(true);
    }

    public function dataFresh(Request $request)
    {
        $rekap = DB::table('timbangans')
            ->join('tujuan_produks', 'timbangans.tujuan_produk_id', '=', 'tujuan_produks.id')
            ->join('produks', 'tujuan_produks.produk_id', '=', 'produks.id')
            ->join('tujuans', 'tujuan_produks.tujuan_id', '=', 'tujuans.id')
            ->join('tanggal_kirimans', 'tujuans.tanggal_kiriman_id', '=', 'tanggal_kirimans.id')
            ->select(
                'tanggal_kirimans.tanggal',
                'produks.nama_produk',
                DB::raw('SUM(timbangans.pcs) as total_pcs'),
                DB::raw('SUM(timbangans.berat) as total_berat')
            )
            ->whereIn('tanggal_kirimans.tipe', ['fresh']);

        if ($request->tanggal) {
            $rekap->whereDate('tanggal_kirimans.tanggal', $request->tanggal);
        }

        $rekap->groupBy('tanggal_kirimans.tanggal', 'produks.id', 'produks.nama_produk')
            ->orderBy('tanggal_kirimans.tanggal', 'desc');

        return datatables()
            ->of($rekap)
            ->addIndexColumn()
            ->make(true);
    }

    public function dataBahan(Request $request)
    {
        $rekap = DB::table('timbangan_bahans')
            ->join('bahans', 'timbangan_bahans.bahan_id', '=', 'bahans.id')
            ->join('tanggal_bahans', 'timbangan_bahans.tanggal_bahan_id', '=', 'tanggal_bahans.id')
            ->select(
                'tanggal_bahans.tanggal',
                'bahans.nama',
                DB::raw('SUM(timbangan_bahans.pcs) as total_pcs'),
                DB::raw('SUM(timbangan_bahans.berat) as total_berat')
            );

        if ($request->tanggal) {
            $rekap->whereDate('tanggal_bahans.tanggal', $request->tanggal);
        }

        $rekap->groupBy(
            'tanggal_bahans.tanggal',
            'bahans.id',
            'bahans.nama'
        )
            ->orderBy('tanggal_bahans.tanggal', 'desc');

        return datatables()
            ->of($rekap)
            ->addIndexColumn()
            ->make(true);
    }

    public function rekapSusut(Request $request)
    {
        $tanggal = $request->tanggal;

        $bahan = DB::table('timbangan_bahans')
            ->join('tanggal_bahans', 'timbangan_bahans.tanggal_bahan_id', '=', 'tanggal_bahans.id')
            ->when($tanggal, fn($q) => $q->whereDate('tanggal_bahans.tanggal', $tanggal))
            ->sum('timbangan_bahans.berat');

        $fresh = DB::table('timbangans')
            ->join('tujuan_produks', 'timbangans.tujuan_produk_id', '=', 'tujuan_produks.id')
            ->join('tujuans', 'tujuan_produks.tujuan_id', '=', 'tujuans.id')
            ->join('tanggal_kirimans', 'tujuans.tanggal_kiriman_id', '=', 'tanggal_kirimans.id')
            ->whereIn('tanggal_kirimans.tipe', ['fresh'])
            ->when($tanggal, fn($q) => $q->whereDate('tanggal_kirimans.tanggal', $tanggal))
            ->sum('timbangans.berat');

        $frozen = DB::table('timbangans')
            ->join('tujuan_produks', 'timbangans.tujuan_produk_id', '=', 'tujuan_produks.id')
            ->join('tujuans', 'tujuan_produks.tujuan_id', '=', 'tujuans.id')
            ->join('tanggal_kirimans', 'tujuans.tanggal_kiriman_id', '=', 'tanggal_kirimans.id')
            ->whereIn('tanggal_kirimans.tipe', [
                'frozen'
            ])
            ->when($tanggal, fn($q) => $q->whereDate('tanggal_kirimans.tanggal', $tanggal))
            ->sum('timbangans.berat');

        $susut = $bahan - ($fresh + $frozen);

        $persen = $bahan > 0
            ? ($susut / $bahan) * 100
            : 0;

        return response()->json([
            'bahan' => round($bahan, 2),
            'fresh' => round($fresh, 2),
            'frozen' => round($frozen, 2),
            'susut' => round($susut, 2),
            'persen' => round($persen, 2),
        ]);
    }

    public function simpanYield(Request $request)
    {
        $request->validate([
            'tanggal' => 'required',
            'tonase' => 'required|numeric|min:0'
        ]);

        YieldTonase::updateOrCreate(
            [
                'tanggal' => $request->tanggal
            ],
            [
                'tonase' => $request->tonase
            ]
        );

        return response()->json([
            'success' => true
        ]);
    }

    public function rekapYield(Request $request)
    {
        $tanggal = $request->tanggal;

        $tonase = YieldTonase::where(
            'tanggal',
            $tanggal
        )->value('tonase') ?? 0;

        $bahan = DB::table('timbangan_bahans')
            ->join(
                'tanggal_bahans',
                'timbangan_bahans.tanggal_bahan_id',
                '=',
                'tanggal_bahans.id'
            )
            ->when(
                $tanggal,
                fn($q) =>
                $q->whereDate(
                    'tanggal_bahans.tanggal',
                    $tanggal
                )
            )
            ->sum('timbangan_bahans.berat');

         $yield = $tonase > 0
            ? ($bahan / $tonase) * 100
            : 0;

        return response()->json([
            'tonase' => $tonase,
            'bahan' => $bahan,
            'yield' => $yield
        ]);
    }
    
        public function export(Request $request)
    {
        return Excel::download(
            new DashboardExport($request->tanggal),
            'Dashboard-' . $request->tanggal . '.xlsx'
        );
    }
}
