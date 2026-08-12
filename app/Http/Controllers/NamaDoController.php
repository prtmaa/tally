<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NamaDo;

class NamaDoController extends Controller
{
    public function index()
    {
        return view('do.index');
    }

    public function data()
    {
        $do = NamaDo::orderBy('created_at', 'desc')->get();

        return datatables()
            ->of($do)
            ->addIndexColumn()
            ->addColumn('aksi', function ($do) {
                return '
                <div class="btn-group">
                    <button type="button" onclick="editForm(`' . route('do.update', $do->id) . '`)" class="btn btn-sm btn-info btn-flat"><i class="fa fa-pen"></i></button>
                    <button type="button" onclick="deleteData(`' . route('do.destroy', $do->id) . '`)" class="btn btn-sm btn-danger btn-flat"><i class="fa fa-trash"></i></button>
                </div>
                ';
            })
            ->rawColumns(['aksi', 'tanggal'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $do = new NamaDo();
        $do->nama_do = $request->nama_do;
        $do->save();

        return response()->json('Data berhasil disimpan', 200);
    }

    public function show($id)
    {
        $do = NamaDo::find($id);

        return response()->json($do);
    }

    public function update(Request $request, $id)
    {
        $do = NamaDo::find($id);
        $do->nama_do = $request->nama_do;
        $do->update();

        return response()->json('Data berhasil diubah', 200);
    }

    public function destroy($id)
    {
        $do = NamaDo::find($id);
        $do->delete();

        return response()->json('Data berhasil dihapus', 200);
    }
}
