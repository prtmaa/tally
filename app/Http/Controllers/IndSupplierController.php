<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IndSupplier;

class IndSupplierController extends Controller
{
    public function index()
    {
        return view('indofarm.supplier.index');
    }

    public function data()
    {
        $indsupplier = IndSupplier::orderBy('created_at', 'desc')->get();

        return datatables()
            ->of($indsupplier)
            ->addIndexColumn()
            ->addColumn('aksi', function ($indsupplier) {
                return '
                <div class="btn-group">
                    <button type="button" onclick="editForm(`' . route('indsupplier.update', $indsupplier->id) . '`)" class="btn btn-sm btn-info btn-flat"><i class="fa fa-pen"></i></button>
                    <button type="button" onclick="deleteData(`' . route('indsupplier.destroy', $indsupplier->id) . '`)" class="btn btn-sm btn-danger btn-flat"><i class="fa fa-trash"></i></button>
                </div>
                ';
            })
            ->rawColumns(['aksi', 'tanggal'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $indsupplier = new IndSupplier();
        $indsupplier->nama_supplier = $request->nama;
        $indsupplier->keterangan = $request->keterangan;
        $indsupplier->save();

        return response()->json('Data berhasil disimpan', 200);
    }

    public function show($id)
    {
        $indsupplier = IndSupplier::find($id);

        return response()->json($indsupplier);
    }

    public function update(Request $request, $id)
    {
        $indsupplier = IndSupplier::find($id);
        $indsupplier->nama_supplier = $request->nama;
        $indsupplier->keterangan = $request->keterangan;
        $indsupplier->update();

        return response()->json('Data berhasil diubah', 200);
    }

    public function destroy($id)
    {
        $indsupplier = IndSupplier::find($id);
        $indsupplier->delete();

        return response()->json('Data berhasil dihapus', 200);
    }
}
