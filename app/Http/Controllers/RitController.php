<?php

namespace App\Http\Controllers;

use App\Models\Rit;
use App\Models\TanggalByproduk;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RekapRitHarianExport;

class RitController extends Controller
{
    public function index($id)
    {
        $tanggal = TanggalByproduk::findOrFail($id);

        return view('rit.index', compact('id', 'tanggal'));
    }

    public function data($id)
    {
        $rit = Rit::where('tanggal_byproduk_id', $id)->get();

        return datatables()
            ->of($rit)
            ->addIndexColumn()
            ->addColumn('aksi', function ($rit) {

                $view = '<a href="' . route('timbanganbyproduk.index', $rit->id) . '" 
            class="btn btn-sm btn-success">
            <i class="fa fa-eye"></i>
            </a>';

                $edit = '';
                $delete = '';

                // MASTER
                if (auth()->user()->role == 'Master') {

                    $edit = '<button type="button"
                onclick="editForm(`' . route('rit.update', $rit->id) . '`)"
                class="btn btn-sm btn-info btn-flat">
                <i class="fa fa-pen"></i>
                </button>';

                    $delete = '<button type="button"
                onclick="deleteData(`' . route('rit.destroy', $rit->id) . '`)"
                class="btn btn-sm btn-danger btn-flat">
                <i class="fa fa-trash"></i>
                </button>';
                }

                // USER hanya bisa edit miliknya sendiri
                elseif (
                    auth()->user()->role == 'User' &&
                    $rit->isOwner()
                ) {

                    $edit = '<button type="button"
                onclick="editForm(`' . route('rit.update', $rit->id) . '`)"
                class="btn btn-sm btn-info btn-flat">
                <i class="fa fa-pen"></i>
                </button>';
                }

                return '
        <div class="btn-group">
            ' . $view . '
            ' . $edit . '
            ' . $delete . '
        </div>
    ';
            })

            ->rawColumns(['aksi'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $rit = new Rit();
        $rit->nomor_rit = $request->nomor_rit;
        $rit->tanggal_byproduk_id = $request->tanggal_byproduk_id;
        $rit->save();

        return response()->json('Data berhasil disimpan', 200);
    }

    public function show($id)
    {
        $rit = Rit::find($id);

        return response()->json($rit);
    }

    public function update(Request $request, $id)
    {
        $rit = Rit::find($id);
        $rit->nomor_rit = $request->nomor_rit;
        $rit->tanggal_byproduk_id = $request->tanggal_byproduk_id;
        $rit->update();

        return response()->json('Data berhasil diubah', 200);
    }

    public function destroy($id)
    {
        $rit = Rit::find($id);
        $rit->delete();

        return response()->json('Data berhasil dihapus', 200);
    }

    public function exportRekapHarian($id)
    {
        return Excel::download(
            new RekapRitHarianExport($id),
            'Rekap_Rit_Harian.xlsx'
        );
    }
}
