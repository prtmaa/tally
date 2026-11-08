<?php

namespace App\Http\Controllers;

use App\Models\IndHasil;
use App\Models\IndMarinasiHasil;
use App\Models\IndParting;
use App\Models\IndPartingHasil;
use App\Models\IndTimbanganMarinasiHasil;
use App\Models\IndTimbanganPartingHasil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\RekapMarinasiExport;
use Maatwebsite\Excel\Facades\Excel;

class IndMarinasiHasilController extends Controller
{
    public function index($id)
    {
        $parting   = IndParting::findOrFail($id);
        $hasilList = IndHasil::all();

        return view('indofarm.marinasi.index', compact('parting', 'hasilList'));
    }

    /*
    |--------------------------------------------------------------------
    | TAHAP 3: BAHAN MARINASI
    | Tidak ada tabel/timbangan baru — cuma isi bumbu & air
    | pada baris ind_timbangan_parting_hasil yang sudah ada.
    |--------------------------------------------------------------------
    */

    public function loadBahanMarinasi($partingId)
    {
        $data = IndPartingHasil::with(['hasil', 'timbangans'])
            ->where('ind_parting_id', $partingId)
            ->nonReject()
            ->get();

        return response()->json($data);
    }

    public function updateBumbuAir(Request $request, $id)
    {
        $data = IndTimbanganPartingHasil::findOrFail($id);

        // pcs & berat sengaja TIDAK disentuh di sini, cuma bumbu & air
        $data->update([
            'bumbu' => $request->bumbu,
            'air'   => $request->air,
        ]);

        return response()->json(['status' => 'success']);
    }

    /*
    |--------------------------------------------------------------------
    | TAHAP 4: HASIL MARINASI
    | Item + timbangan baru, polanya sama seperti Parting Hasil.
    |--------------------------------------------------------------------
    */

    public function loadHasilMarinasi($partingId)
    {
        $data = IndMarinasiHasil::with(['hasil', 'timbangans'])
            ->where('ind_parting_id', $partingId)
            ->get();

        return response()->json($data);
    }

    public function storeHasilMarinasi(Request $request)
    {
        $data = IndMarinasiHasil::create([
            'ind_parting_id' => $request->parting_id,
            'ind_hasil_id'   => $request->ind_hasil_id,
        ]);

        return response()->json([
            'status' => 'success',
            'data'   => $data->load('hasil'),
        ]);
    }

    public function updateHasilMarinasi(Request $request, $id)
    {
        $data = IndMarinasiHasil::findOrFail($id);

        $data->update([
            'ind_hasil_id' => $request->ind_hasil_id,
        ]);

        return response()->json(['status' => 'success']);
    }

    public function destroyHasilMarinasi($id)
    {
        $data = IndMarinasiHasil::findOrFail($id);

        $data->timbangans()->delete();
        $data->delete();

        return response()->json(['status' => 'success']);
    }

    public function storeTimbanganHasilMarinasi(Request $request)
    {
        $urutan = IndTimbanganMarinasiHasil::where('marinasi_hasil_id', $request->marinasi_hasil_id)
            ->max('urutan');

        $urutan = $urutan ? $urutan + 1 : 1;

        $data = IndTimbanganMarinasiHasil::create([
            'marinasi_hasil_id' => $request->marinasi_hasil_id,
            'pcs'               => $request->pcs,
            'berat'             => $request->berat,
            'urutan'            => $urutan,
        ]);

        return response()->json(['data' => $data]);
    }

    public function updateTimbanganHasilMarinasi(Request $request, $id)
    {
        $data = IndTimbanganMarinasiHasil::findOrFail($id);

        $data->update([
            'pcs'   => $request->pcs,
            'berat' => $request->berat,
        ]);

        return response()->json(['status' => 'success']);
    }

    public function destroyTimbanganHasilMarinasi($id)
    {
        IndTimbanganMarinasiHasil::findOrFail($id)->delete();

        return response()->json(['status' => 'success']);
    }

    public function rekap($id)
    {
        // Bahan Marinasi: ambil dari ind_timbangan_parting_hasil (data sudah ada
        // dari halaman Parting Hasil), sekarang termasuk bumbu & air.
        $bahanMarinasi = DB::table('ind_parting_hasil')
            ->join('ind_hasil', 'ind_hasil.id', '=', 'ind_parting_hasil.ind_hasil_id')
            ->leftJoin('ind_timbangan_parting_hasil', 'ind_timbangan_parting_hasil.parting_hasil_id', '=', 'ind_parting_hasil.id')
            ->where('ind_parting_hasil.ind_parting_id', $id)
            ->where('ind_parting_hasil.is_reject', false)   // <-- tambah ini
            ->select(
                'ind_hasil.nama_hasil',
                DB::raw('SUM(ind_timbangan_parting_hasil.pcs) as total_pcs'),
                DB::raw('SUM(ind_timbangan_parting_hasil.berat) as total_berat'),
                DB::raw('SUM(ind_timbangan_parting_hasil.bumbu) as total_bumbu'),
                DB::raw('SUM(ind_timbangan_parting_hasil.air) as total_air')
            )
            ->groupBy('ind_hasil.nama_hasil')
            ->orderBy('ind_hasil.nama_hasil')
            ->get();

        // Hasil Marinasi: timbangan baru di ind_marinasi_hasil
        $hasilMarinasi = DB::table('ind_marinasi_hasil')
            ->join('ind_hasil', 'ind_hasil.id', '=', 'ind_marinasi_hasil.ind_hasil_id')
            ->leftJoin('ind_timbangan_marinasi_hasil', 'ind_timbangan_marinasi_hasil.marinasi_hasil_id', '=', 'ind_marinasi_hasil.id')
            ->where('ind_marinasi_hasil.ind_parting_id', $id)
            ->select(
                'ind_hasil.nama_hasil',
                DB::raw('SUM(ind_timbangan_marinasi_hasil.pcs) as total_pcs'),
                DB::raw('SUM(ind_timbangan_marinasi_hasil.berat) as total_berat')
            )
            ->groupBy('ind_hasil.nama_hasil')
            ->orderBy('ind_hasil.nama_hasil')
            ->get();

        return response()->json([
            'bahan_marinasi' => $bahanMarinasi,
            'hasil_marinasi' => $hasilMarinasi,
        ]);
    }

    public function export($id)
    {
        $parting = IndParting::findOrFail($id);

        return Excel::download(
            new RekapMarinasiExport($parting->id),
            'MARINASI_' . $parting->id . '_' . date('Ymd') . '.xlsx'
        );
    }
}
