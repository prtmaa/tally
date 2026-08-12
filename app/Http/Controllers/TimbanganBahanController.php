<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\TanggalBahan;
use App\Models\TimbanganBahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\RekapBahanExport;
use App\Models\Bahan2;
use Maatwebsite\Excel\Facades\Excel;

class TimbanganBahanController extends Controller
{
    public function index($id)
    {
        $tanggalBahan = TanggalBahan::findOrFail($id);

        $bahans = Bahan::all();

        $bahan2s = Bahan2::all();

        return view('timbanganbahan.index', compact(
            'tanggalBahan',
            'bahans',
            'bahan2s'
        ));
    }


    public function load($id)
    {
        $data = TimbanganBahan::with(['bahan', 'bahan2'])
            ->where('tanggal_bahan_id', $id)
            ->orderBy('id')
            ->get();

        return response()->json($data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_bahan_id' => 'required|exists:tanggal_bahans,id',
            'bahan_id'         => 'required|exists:bahans,id',
            'bahan2_id'        => 'nullable|exists:bahan2s,id',
            'pcs'              => 'nullable|integer|min:0',
            'berat'            => 'nullable|numeric|min:0',
        ]);

        $lastUrutan = TimbanganBahan::where('tanggal_bahan_id', $request->tanggal_bahan_id)
            ->max('urutan');

        $data = TimbanganBahan::create([
            'tanggal_bahan_id' => $request->tanggal_bahan_id,
            'bahan_id'         => $request->bahan_id,
            'bahan2_id'        => $request->bahan2_id ?: null,
            'pcs'              => $request->pcs ?? 0,
            'berat'            => $request->berat ?? 0,
            'urutan'           => ($lastUrutan ?? 0) + 1,
        ]);

        $data->load(['bahan', 'bahan2']);

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil disimpan',
            'data'    => $data
        ]);
    }

    public function update(Request $request, $id)
    {
        $data = TimbanganBahan::findOrFail($id);

        $data->update([
            'bahan_id'  => $request->bahan_id,
            'bahan2_id' => $request->bahan2_id ?: null,
            'pcs'       => $request->pcs,
            'berat'     => $request->berat,
        ]);

        $data->load(['bahan', 'bahan2']);

        return response()->json([
            'success' => true,
            'data'    => $data,
            'kode'    => $data->bahan->kode ?? 'putih',       // warna baris
            'kode2'   => $data->bahan2->kode ?? null,          // simbol teks
        ]);
    }

    public function destroy($id)
    {
        $tanggalBahan = TimbanganBahan::find($id);
        $tanggalBahan->delete();

        return response()->json('Data berhasil dihapus', 200);
    }

    public function export($id)
    {
        return Excel::download(
            new RekapBahanExport($id),
            'Tally_Bahan_' . date('Ymd') . '.xlsx'
        );
    }

    public function rekap($id)
    {
        $dada = DB::table('timbangan_bahans')
            ->join('bahans', 'bahans.id', '=', 'timbangan_bahans.bahan_id')
            ->where('timbangan_bahans.tanggal_bahan_id', $id)
            ->select(
                'bahans.nama',
                DB::raw('SUM(timbangan_bahans.pcs) as total_pcs'),
                DB::raw('SUM(timbangan_bahans.berat) as total_berat')
            )
            ->groupBy('bahans.nama')
            ->orderBy('bahans.nama')
            ->get();

        $paha = DB::table('timbangan_bahans')
            ->join('bahan2s', 'bahan2s.id', '=', 'timbangan_bahans.bahan2_id')
            ->where('timbangan_bahans.tanggal_bahan_id', $id)
            ->select(
                'bahan2s.nama',
                DB::raw('SUM(timbangan_bahans.pcs) as total_pcs'),
                DB::raw('SUM(timbangan_bahans.berat) as total_berat')
            )
            ->groupBy('bahan2s.nama')
            ->orderBy('bahan2s.nama')
            ->get();

        return response()->json([
            'dada' => $dada,
            'paha' => $paha,
        ]);
    }
}
