<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IndHasil;

class IndHasilController extends Controller
{
    public function index()
    {
        return view('indofarm.hasil.index');
    }

    public function data()
    {
        $indhasil = IndHasil::orderBy('created_at', 'desc')->get();

        return datatables()
            ->of($indhasil)
            ->addIndexColumn()
            ->addColumn('aksi', function ($indhasil) {
                return '
                <div class="btn-group">
                    <button type="button" onclick="editForm(`' . route('indhasil.update', $indhasil->id) . '`)" class="btn btn-sm btn-info btn-flat"><i class="fa fa-pen"></i></button>
                    <button type="button" onclick="deleteData(`' . route('indhasil.destroy', $indhasil->id) . '`)" class="btn btn-sm btn-danger btn-flat"><i class="fa fa-trash"></i></button>
                </div>
                ';
            })
            ->rawColumns(['aksi', 'tanggal'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $indhasil = new IndHasil();
        $indhasil->nama_hasil = $request->nama;
        $indhasil->kode = $request->kode;
        $indhasil->save();

        return response()->json('Data berhasil disimpan', 200);
    }

    public function show($id)
    {
        $indhasil = IndHasil::find($id);

        return response()->json($indhasil);
    }

    public function update(Request $request, $id)
    {
        $indhasil = IndHasil::find($id);
        $indhasil->nama_hasil = $request->nama;
        $indhasil->kode = $request->kode;
        $indhasil->update();

        return response()->json('Data berhasil diubah', 200);
    }

    public function destroy($id)
    {
        $indhasil = IndHasil::find($id);
        $indhasil->delete();

        return response()->json('Data berhasil dihapus', 200);
    }
}
