<?php

namespace App\Http\Controllers;

use App\Models\IndBahan;
use App\Models\IndHasil;
use App\Models\IndParting;
use App\Models\IndPartingBahan;
use App\Models\IndPartingHasil;
use App\Models\IndSupplier;
use App\Models\IndTimbanganPartingBahan;
use App\Models\IndTimbanganPartingHasil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\RekapPartingExport;
use Maatwebsite\Excel\Facades\Excel;

class IndTimbanganPartingController extends Controller
{
    public function index($id)
    {
        $parting = IndParting::findOrFail($id);

        $bahanList    = IndBahan::all();
        $hasilList    = IndHasil::all();

        return view('indofarm.timbanganparting.index', compact('parting', 'bahanList', 'hasilList'));
    }

    /*
    |--------------------------------------------------------------------
    | BAHAN
    |--------------------------------------------------------------------
    */

    public function loadBahan(IndParting $parting)
    {
        $data = IndPartingBahan::with(['bahan', 'timbangans'])
            ->where('ind_parting_id', $parting->id)
            ->get();

        return response()->json($data);
    }

    public function storeBahan(Request $request)
    {
        $data = IndPartingBahan::create([
            'ind_parting_id'  => $request->parting_id,
            'ind_bahan_id'    => $request->ind_bahan_id,
            'keterangan'     => $request->keterangan ?: null,
        ]);

        return response()->json([
            'status' => 'success',
            'data'   => $data->load(['bahan']),
        ]);
    }

    public function updateBahan(Request $request, $id)
    {
        $data = IndPartingBahan::findOrFail($id);

        $data->update([
            'ind_bahan_id'    => $request->ind_bahan_id,
            'keterangan'     => $request->keterangan ?: null,
        ]);

        return response()->json(['status' => 'success']);
    }

    public function destroyBahan($id)
    {
        $data = IndPartingBahan::findOrFail($id);

        $data->timbangans()->delete();
        $data->delete();

        return response()->json(['status' => 'success']);
    }

    public function storeTimbanganBahan(Request $request)
    {
        $urutan = IndTimbanganPartingBahan::where('parting_bahan_id', $request->parting_bahan_id)
            ->max('urutan');

        $urutan = $urutan ? $urutan + 1 : 1;

        $data = IndTimbanganPartingBahan::create([
            'parting_bahan_id' => $request->parting_bahan_id,
            'pcs'              => $request->pcs,
            'berat'            => $request->berat,
            'urutan'           => $urutan,
        ]);

        return response()->json(['data' => $data]);
    }

    public function updateTimbanganBahan(Request $request, $id)
    {
        $data = IndTimbanganPartingBahan::findOrFail($id);

        $data->update([
            'pcs'   => $request->pcs,
            'berat' => $request->berat,
        ]);

        return response()->json(['status' => 'success']);
    }

    public function destroyTimbanganBahan($id)
    {
        IndTimbanganPartingBahan::findOrFail($id)->delete();

        return response()->json(['status' => 'success']);
    }

    /*
    |--------------------------------------------------------------------
    | HASIL
    |--------------------------------------------------------------------
    */

    public function loadHasil(IndParting $parting)
    {
        $data = IndPartingHasil::with(['hasil', 'timbangans'])
            ->where('ind_parting_id', $parting->id)
            ->get();

        return response()->json($data);
    }

    public function storeHasil(Request $request)
    {
        $data = IndPartingHasil::create([
            'ind_parting_id' => $request->parting_id,
            'ind_hasil_id'   => $request->ind_hasil_id,
            'is_reject'      => $request->boolean('is_reject'),
        ]);

        return response()->json([
            'status' => 'success',
            'data'   => $data->load('hasil'),
        ]);
    }

    public function updateHasil(Request $request, $id)
    {
        $data = IndPartingHasil::findOrFail($id);

        $data->update([
            'ind_hasil_id' => $request->ind_hasil_id,
            'is_reject'    => $request->boolean('is_reject'),
        ]);

        return response()->json(['status' => 'success']);
    }

    public function destroyHasil($id)
    {
        $data = IndPartingHasil::findOrFail($id);

        $data->timbangans()->delete();
        $data->delete();

        return response()->json(['status' => 'success']);
    }

    public function storeTimbanganHasil(Request $request)
    {
        $urutan = IndTimbanganPartingHasil::where('parting_hasil_id', $request->parting_hasil_id)
            ->max('urutan');

        $urutan = $urutan ? $urutan + 1 : 1;

        $data = IndTimbanganPartingHasil::create([
            'parting_hasil_id' => $request->parting_hasil_id,
            'pcs'              => $request->pcs,
            'berat'            => $request->berat,
            'urutan'           => $urutan,
            // bumbu & air sengaja tidak diisi di sini, diisi di tahap berikutnya
        ]);

        return response()->json(['data' => $data]);
    }

    public function updateTimbanganHasil(Request $request, $id)
    {
        $data = IndTimbanganPartingHasil::findOrFail($id);

        $data->update([
            'pcs'   => $request->pcs,
            'berat' => $request->berat,
        ]);

        return response()->json(['status' => 'success']);
    }

    public function destroyTimbanganHasil($id)
    {
        IndTimbanganPartingHasil::findOrFail($id)->delete();

        return response()->json(['status' => 'success']);
    }

    /*
    |--------------------------------------------------------------------
    | REKAP
    |--------------------------------------------------------------------
    */

    public function rekap($id)
    {
       $bahan = DB::table('ind_parting_bahan')
            ->join('ind_bahan', 'ind_bahan.id', '=', 'ind_parting_bahan.ind_bahan_id')
            ->leftJoin('ind_timbangan_parting_bahan', 'ind_timbangan_parting_bahan.parting_bahan_id', '=', 'ind_parting_bahan.id')
            ->where('ind_parting_bahan.ind_parting_id', $id)
            ->select(
                'ind_bahan.nama_bahan',
                'ind_parting_bahan.keterangan',
                DB::raw('SUM(ind_timbangan_parting_bahan.pcs) as total_pcs'),
                DB::raw('SUM(ind_timbangan_parting_bahan.berat) as total_berat')
            )
            ->groupBy('ind_bahan.nama_bahan', 'ind_parting_bahan.keterangan')
            ->orderBy('ind_bahan.nama_bahan')
            ->get();

        $hasil = DB::table('ind_parting_hasil')
            ->join('ind_hasil', 'ind_hasil.id', '=', 'ind_parting_hasil.ind_hasil_id')
            ->leftJoin('ind_timbangan_parting_hasil', 'ind_timbangan_parting_hasil.parting_hasil_id', '=', 'ind_parting_hasil.id')
            ->where('ind_parting_hasil.ind_parting_id', $id)
            ->select(
                'ind_hasil.nama_hasil',
                DB::raw('SUM(ind_timbangan_parting_hasil.pcs) as total_pcs'),
                DB::raw('SUM(ind_timbangan_parting_hasil.berat) as total_berat')
            )
            ->groupBy('ind_hasil.nama_hasil')
            ->orderBy('ind_hasil.nama_hasil')
            ->get();

       $totalBahan = [
            'pcs'   => (int) $bahan->sum('total_pcs'),
            'berat' => (float) $bahan->sum('total_berat'),
        ];

        $totalHasil = [
            'pcs'   => (int) $hasil->sum('total_pcs'),
            'berat' => (float) $hasil->sum('total_berat'),
        ];

        return response()->json([
            'bahan'       => $bahan,
            'hasil'       => $hasil,
            'total_bahan' => $totalBahan,
            'total_hasil' => $totalHasil,
        ]);
    }

    public function export($id)
{
    $parting = IndParting::findOrFail($id);

    return Excel::download(
        new RekapPartingExport($parting->id),
        'PARTING_' . $parting->id . '_' . date('Ymd') . '.xlsx'
    );
}

public function updateKlorin(Request $request, $id)
{
    $parting = IndParting::findOrFail($id);

    $parting->update([
        'klorin' => $request->boolean('klorin'),
    ]);

    return response()->json(['status' => 'success']);
}

public function updateWarna(Request $request, $id)
{
    $request->validate([
        'warna' => 'nullable|in:merah,hijau,kuning,biru,ungu,abu,orange,coklat',
    ]);

    $timbangan = IndTimbanganPartingHasil::findOrFail($id);

    // tambahkan cek owner seperti di method update/destroy kamu
    $timbangan->update(['warna' => $request->warna]);

    return response()->json(['success' => true]);
}
}
