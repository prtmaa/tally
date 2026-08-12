<?php

namespace App\Http\Controllers;

use App\Models\Bahan2;
use Illuminate\Http\Request;

class Bahan2Controller extends Controller
{

    public function data()
    {
        $bahan2 = Bahan2::orderBy('created_at', 'desc')->get();

        return datatables()
            ->of($bahan2)
            ->addIndexColumn()
            ->addColumn('aksi', function ($bahan2) {
                return '
            <div class="btn-group">
                <button type="button" onclick="editForm2(`' . route('bahan2.update', $bahan2->id) . '`)" class="btn btn-sm btn-info btn-flat"><i class="fa fa-pen"></i></button>
                <button type="button" onclick="deleteData2(`' . route('bahan2.destroy', $bahan2->id) . '`)" class="btn btn-sm btn-danger btn-flat"><i class="fa fa-trash"></i></button>
            </div>
            ';
            })
            ->rawColumns(['aksi'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kode' => 'string|max:1',
        ]);

        $bahan2 = new Bahan2();
        $bahan2->nama = $request->nama;
        $bahan2->kode = $request->kode;
        $bahan2->save();

        return response()->json('Data berhasil disimpan', 200);
    }

    public function show($id)
    {
        $bahan2 = Bahan2::find($id);

        return response()->json($bahan2);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kode' => 'string|max:5',
        ]);

        $bahan2 = Bahan2::find($id);
        $bahan2->nama = $request->nama;
        $bahan2->kode = $request->kode;
        $bahan2->update();

        return response()->json('Data berhasil diubah', 200);
    }

    public function destroy($id)
    {
        $bahan2 = Bahan2::find($id);
        $bahan2->delete();

        return response()->json('Data berhasil dihapus', 200);
    }
}
