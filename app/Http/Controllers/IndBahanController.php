<?php

namespace App\Http\Controllers;

use App\Models\IndBahan;
use Illuminate\Http\Request;

class IndBahanController extends Controller
{
    public function index()
    {
        return view('indofarm.bahan.index');
    }

    public function data()
    {
        $indbahan = IndBahan::orderBy('created_at', 'desc')->get();

        return datatables()
            ->of($indbahan)
            ->addIndexColumn()
            ->addColumn('aksi', function ($indbahan) {
                return '
                <div class="btn-group">
                    <button type="button" onclick="editForm(`' . route('indbahan.update', $indbahan->id) . '`)" class="btn btn-sm btn-info btn-flat"><i class="fa fa-pen"></i></button>
                    <button type="button" onclick="deleteData(`' . route('indbahan.destroy', $indbahan->id) . '`)" class="btn btn-sm btn-danger btn-flat"><i class="fa fa-trash"></i></button>
                </div>
                ';
            })
            ->rawColumns(['aksi', 'tanggal'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $indbahan = new IndBahan();
        $indbahan->nama_bahan = $request->nama;
        $indbahan->kode = $request->kode;
        $indbahan->save();

        return response()->json('Data berhasil disimpan', 200);
    }

    public function show($id)
    {
        $indbahan = IndBahan::find($id);

        return response()->json($indbahan);
    }

    public function update(Request $request, $id)
    {
        $indbahan = IndBahan::find($id);
        $indbahan->nama_bahan = $request->nama;
        $indbahan->kode = $request->kode;
        $indbahan->update();

        return response()->json('Data berhasil diubah', 200);
    }

    public function destroy($id)
    {
        $indbahan = IndBahan::find($id);
        $indbahan->delete();

        return response()->json('Data berhasil dihapus', 200);
    }
}
