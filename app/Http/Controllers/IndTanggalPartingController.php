<?php

namespace App\Http\Controllers;

use App\Models\IndTanggalParting;
use Illuminate\Http\Request;

class IndTanggalPartingController extends Controller
{
    public function index()
    {
        return view('indofarm.tanggalparting.index');
    }

    public function data()
    {
        $tanggalparting = IndTanggalParting::with('user')->orderBy('created_at', 'asc')->get();

        return datatables()
            ->of($tanggalparting)
            ->addIndexColumn()
            ->addColumn('tanggal', function ($tanggalparting) {
                return formatTanggalIndo($tanggalparting->tanggal);
            })
            ->addColumn('user', function ($tanggalparting) {
                return $tanggalparting->user->name;
            })
            ->addColumn('aksi', function ($tanggalparting) {

                $view = '<a href="' . route('parting.index', $tanggalparting->id) . '" 
                        class="btn btn-sm btn-success">
                        <i class="fa fa-eye"></i>
                        </a>';

                $edit = '';
                $delete = '';

                if (auth()->user()->role == 'Master') {

                    $edit = '<button type="button"
                            onclick="editForm(`' . route('tanggalparting.update', $tanggalparting->id) . '`)"
                            class="btn btn-sm btn-info btn-flat">
                            <i class="fa fa-pen"></i>
                            </button>';

                    $delete = '<button type="button"
                            onclick="deleteData(`' . route('tanggalparting.destroy', $tanggalparting->id) . '`)"
                            class="btn btn-sm btn-danger btn-flat">
                            <i class="fa fa-trash"></i>
                            </button>';
                }

                // USER hanya bisa edit miliknya sendiri
                elseif (
                    auth()->user()->role == 'User' &&
                    $tanggalparting->isOwner()
                ) {
                    $edit = '<button type="button"
                            onclick="editForm(`' . route('tanggalparting.update', $tanggalparting->id) . '`)"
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

            ->rawColumns(['aksi', 'tanggal'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $tanggalparting = new IndTanggalParting();
        $tanggalparting->tanggal = $request->tanggal;
        $tanggalparting->note = $request->note;
        $tanggalparting->user_id = auth()->id();
        $tanggalparting->save();

        return response()->json('Data berhasil disimpan', 200);
    }

    public function show($id)
    {
        $tanggalparting = IndTanggalParting::find($id);

        return response()->json($tanggalparting);
    }

    public function update(Request $request, $id)
    {
        $tanggalparting = IndTanggalParting::findOrFail($id);

        if (auth()->user()->role != 'Master' && ! $tanggalparting->isOwner()) {
            abort(403);
        }

        $tanggalparting->tanggal = $request->tanggal;
        $tanggalparting->note = $request->note;
        $tanggalparting->save();

        return response()->json('Data berhasil diubah', 200);
    }

    public function destroy($id)
    {
        $tanggalparting = IndTanggalParting::find($id);
        $tanggalparting->delete();

        return response()->json('Data berhasil dihapus', 200);
    }
}
