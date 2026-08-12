<?php

namespace App\Http\Controllers;

use App\Exports\RekapByprodukExport;
use App\Models\Byproduk;
use App\Models\Rit;
use App\Models\RitByproduk;
use App\Models\TimbanganByproduk;
use App\Models\TanggalByproduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class TimbanganByprodukController extends Controller
{
    public function index($id)
    {
        $rit = Rit::findOrFail($id);

        $produk = Byproduk::all();

        return view('timbanganbyproduk.index', compact('rit', 'produk'));
    }

    public function load(Rit $rit)
    {
        $data = RitByproduk::with([
            'byproduk',
            'timbangans'
        ])
            ->where('rit_id', $rit->id)
            ->get();

        return response()->json($data);
    }

    public function storeProduk(Request $request)
    {
        $tp = RitByproduk::create([
            'rit_id' => $request->rit_id,
            'byproduk_id' => $request->byproduk_id,
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $tp->load('byproduk')
        ]);
    }

    public function updateProduk(Request $request, $id)
    {
        $data = RitByproduk::findOrFail($id);

        $data->update([
            'byproduk_id' => $request->byproduk_id,
        ]);

        return response()->json([
            'status' => 'success'
        ]);
    }

    public function destroyProduk($id)
    {
        $data = RitByproduk::findOrFail($id);

        $data->timbangans()->delete();

        $data->delete();

        return response()->json(['status' => 'success']);
    }

    public function store(Request $request)
    {
        $urutan = TimbanganByproduk::where('rit_byproduk_id', $request->rit_byproduk_id)
            ->max('urutan');

        $urutan = $urutan ? $urutan + 1 : 1;

        $data = TimbanganByproduk::create([
            'rit_byproduk_id' => $request->rit_byproduk_id,
            'pcs' => $request->pcs,
            'berat' => $request->berat,
            'urutan' => $urutan,
        ]);

        return response()->json([
            'data' => $data
        ]);
    }

    public function update(Request $request, $id)
    {
        $data = TimbanganByproduk::findOrFail($id);

        $data->update([
            'pcs' => $request->pcs,
            'berat' => $request->berat,
        ]);

        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        TimbanganByproduk::findOrFail($id)->delete();

        return response()->json(['status' => 'success']);
    }

    public function rekap($id)
    {
        $data = DB::table('rit_byproduks')
            ->join('byproduks', 'byproduks.id', '=', 'rit_byproduks.byproduk_id')
            ->leftJoin('timbangan_byproduks', 'timbangan_byproduks.rit_byproduk_id', '=', 'rit_byproduks.id')
            ->where('rit_byproduks.rit_id', $id)
            ->select(
                'byproduks.nama',
                DB::raw('SUM(timbangan_byproduks.pcs) as total_pcs'),
                DB::raw('SUM(timbangan_byproduks.berat) as total_berat')
            )
            ->groupBy('byproduks.nama')
            ->orderBy('byproduks.nama')
            ->get();

        return response()->json($data);
    }

    public function export($id)
    {
        return Excel::download(
            new RekapByprodukExport($id),
            'Tally_ByProduk_' . date('Ymd') . '.xlsx'
        );
    }

    public function rekapHarian($tanggal_id)
    {
        $tanggal = TanggalByproduk::findOrFail($tanggal_id);

        $rits = Rit::where('tanggal_byproduk_id', $tanggal->id)
            ->orderByRaw('CAST(nomor_rit AS UNSIGNED)')
            ->get();

        $byproduks = Byproduk::orderBy('id')->get();

        $data = [];

        foreach ($rits as $rit) {

            $row = [
                'rit' => $rit->nomor_rit,
                'items' => [],
                'total_pcs' => 0,
                'total_kg' => 0
            ];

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

                $row['items'][] = [
                    'produk' => $bp->nama,
                    'pcs' => $hasil->pcs,
                    'kg' => $hasil->berat
                ];

                $row['total_pcs'] += $hasil->pcs;
                $row['total_kg'] += $hasil->berat;
            }

            $data[] = $row;
        }

        return response()->json([
            'produk' => $byproduks,
            'data' => $data
        ]);
    }
}
