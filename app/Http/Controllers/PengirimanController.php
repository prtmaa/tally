<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\TujuanProduk;

class PengirimanController extends Controller
{
 public function index(Request $request)
    {
        $tanggal = $request->tanggal
            ? Carbon::parse($request->tanggal)
            : Carbon::today();

        $data = TujuanProduk::with([
            'tujuan.tanggal',
            'produk'
        ])
            ->whereHas('tujuan.tanggal', function ($q) use ($tanggal) {
                $q->whereDate('tanggal', $tanggal)
                    ->whereIn('tipe', ['fresh']);
            })
            ->withSum('timbangans', 'berat')
            ->withSum('timbangans', 'pcs')
            ->get()
            ->map(function ($item) {

                $realisasi = $item->timbangans_sum_berat ?? 0;
                $pcs = $item->timbangans_sum_pcs ?? 0;

                $item->realisasi = $realisasi;
                $item->pcs = $pcs;
                $item->kekurangan = max(0, $item->plan - $realisasi);

                return $item;
            })
            ->groupBy('tujuan.nama_tujuan');

        return view('pengiriman.index', compact('data', 'tanggal'));
    }
}
