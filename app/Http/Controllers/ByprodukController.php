<?php

namespace App\Http\Controllers;

use App\Models\Byproduk;
use Illuminate\Http\Request;

class ByprodukController extends Controller
{
    public function index()
    {
        return view('byproduk.index');
    }

    public function data()
    {
        $byproduk = Byproduk::orderBy('created_at', 'desc')->get();

        return datatables()
            ->of($byproduk)
            ->addIndexColumn()
            ->addColumn('aksi', function ($byproduk) {
                return '
                <div class="btn-group">
                    <button type="button" onclick="editForm(`' . route('byproduk.update', $byproduk->id) . '`)" class="btn btn-sm btn-info btn-flat"><i class="fa fa-pen"></i></button>
                    <button type="button" onclick="deleteData(`' . route('byproduk.destroy', $byproduk->id) . '`)" class="btn btn-sm btn-danger btn-flat"><i class="fa fa-trash"></i></button>
                </div>
                ';
            })
            ->rawColumns(['aksi', 'tanggal'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $byproduk = new Byproduk();
        $byproduk->nama = $request->nama;
        $byproduk->save();

        return response()->json('Data berhasil disimpan', 200);
    }

    public function show($id)
    {
        $byproduk = Byproduk::find($id);

        return response()->json($byproduk);
    }

    public function update(Request $request, $id)
    {
        $byproduk = Byproduk::find($id);
        $byproduk->nama = $request->nama;
        $byproduk->update();

        return response()->json('Data berhasil diubah', 200);
    }

    public function destroy($id)
    {
        $byproduk = Byproduk::find($id);
        $byproduk->delete();

        return response()->json('Data berhasil dihapus', 200);
    }
}
