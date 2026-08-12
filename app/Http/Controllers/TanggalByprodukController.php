<?php

namespace App\Http\Controllers;

use App\Models\TanggalByproduk;
use Illuminate\Http\Request;

class TanggalByprodukController extends Controller
{
    public function index()
    {
        return view('tanggalbyproduk.index');
    }

    public function data()
    {
        $tanggalbyproduk = TanggalByproduk::with('user')->orderBy('created_at', 'desc')->get();

        return datatables()
            ->of($tanggalbyproduk)
            ->addIndexColumn()
            ->addColumn('tanggal', function ($tanggalbyproduk) {
                return formatTanggalIndo($tanggalbyproduk->tanggal);
            })
            ->addColumn('user', function ($tanggalbyproduk) {
                return $tanggalbyproduk->user->name;
            })
            ->addColumn('aksi', function ($tanggalbyproduk) {

                $view = '<a href="' . route('rit.index', $tanggalbyproduk->id) . '" 
                        class="btn btn-sm btn-success">
                        <i class="fa fa-eye"></i>
                        </a>';

                $edit = '';
                $delete = '';

                if (auth()->user()->role == 'Master') {

                    $edit = '<button type="button"
                            onclick="editForm(`' . route('tanggalbyproduk.update', $tanggalbyproduk->id) . '`)"
                            class="btn btn-sm btn-info btn-flat">
                            <i class="fa fa-pen"></i>
                            </button>';

                    $delete = '<button type="button"
                            onclick="deleteData(`' . route('tanggalbyproduk.destroy', $tanggalbyproduk->id) . '`)"
                            class="btn btn-sm btn-danger btn-flat">
                            <i class="fa fa-trash"></i>
                            </button>';
                }

                // USER hanya bisa edit miliknya sendiri
                elseif (
                    auth()->user()->role == 'User' &&
                    $tanggalbyproduk->isOwner()
                ) {

                    $edit = '<button type="button"
                            onclick="editForm(`' . route('tanggalbyproduk.update', $tanggalbyproduk->id) . '`)"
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
        $tanggalbyproduk = new TanggalByproduk();
        $tanggalbyproduk->tanggal = $request->tanggal;
        $tanggalbyproduk->user_id = auth()->id();
        $tanggalbyproduk->save();

        return response()->json('Data berhasil disimpan', 200);
    }

    public function show($id)
    {
        $tanggalbyproduk = TanggalByproduk::find($id);

        return response()->json($tanggalbyproduk);
    }

    public function update(Request $request, $id)
    {
        $tanggalbyproduk = TanggalByproduk::find($id);
        $tanggalbyproduk->tanggal = $request->tanggal;
        $tanggalbyproduk->update();

        return response()->json('Data berhasil diubah', 200);
    }

    public function destroy($id)
    {
        $tanggalbyproduk = TanggalByproduk::find($id);
        $tanggalbyproduk->delete();

        return response()->json('Data berhasil dihapus', 200);
    }
}
