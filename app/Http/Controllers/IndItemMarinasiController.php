<?php

namespace App\Http\Controllers;

use App\Models\IndItemMarinasi;
use Illuminate\Http\Request;

class IndItemMarinasiController extends Controller
{
     public function index()
    {
        return view('indofarm.itemmarinasi.index');
    }

    public function data()
    {
        $itemmarinasi = IndItemMarinasi::orderBy('created_at', 'desc')->get();

        return datatables()
            ->of($itemmarinasi)
            ->addIndexColumn()
            ->addColumn('aksi', function ($itemmarinasi) {
                return '
                <div class="btn-group">
                    <button type="button" onclick="editForm(`' . route('inditemmarinasi.update', $itemmarinasi->id) . '`)" class="btn btn-sm btn-info btn-flat"><i class="fa fa-pen"></i></button>
                    <button type="button" onclick="deleteData(`' . route('inditemmarinasi.destroy', $itemmarinasi->id) . '`)" class="btn btn-sm btn-danger btn-flat"><i class="fa fa-trash"></i></button>
                </div>
                ';
            })
            ->rawColumns(['aksi', 'tanggal'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $itemmarinasi = new IndItemMarinasi();
        $itemmarinasi->nama_hasil = $request->nama;
        $itemmarinasi->kode = $request->kode;
        $itemmarinasi->save();

        return response()->json('Data berhasil disimpan', 200);
    }

    public function show($id)
    {
        $itemmarinasi = IndItemMarinasi::find($id);

        return response()->json($itemmarinasi);
    }

    public function update(Request $request, $id)
    {
        $itemmarinasi = IndItemMarinasi::find($id);
        $itemmarinasi->nama_hasil = $request->nama;
        $itemmarinasi->kode = $request->kode;
        $itemmarinasi->update();

        return response()->json('Data berhasil diubah', 200);
    }

    public function destroy($id)
    {
        $itemmarinasi = IndItemMarinasi::find($id);
        $itemmarinasi->delete();

        return response()->json('Data berhasil dihapus', 200);
    }
}
