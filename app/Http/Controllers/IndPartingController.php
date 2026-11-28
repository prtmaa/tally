<?php

namespace App\Http\Controllers;

use App\Models\IndParting;
use App\Models\IndTanggalParting;
use Illuminate\Http\Request;

class IndPartingController extends Controller
{
    public function index($id)
    {
        $tanggal = IndTanggalParting::findOrFail($id);

        return view('indofarm.parting.index', compact('id', 'tanggal'));
    }

    public function data($id)
    {
        $parting = IndParting::where('tanggal_parting_id', $id)->get();

        return datatables()
            ->of($parting)
            ->addIndexColumn()
            ->addColumn('team_jam', function ($parting) {
                    $jam = '';

                    if ($parting->mulai) {
                        $mulai   = \Carbon\Carbon::parse($parting->mulai)->format('H:i');
                        $selesai = $parting->selesai
                            ? \Carbon\Carbon::parse($parting->selesai)->format('H:i')
                            : '...';

                        $jam = '<br><small class="text-muted">' . $mulai . ' - ' . $selesai . '</small>';
                    }

                    return e($parting->team) . $jam;
                })
            ->addColumn('aksi', function ($parting) {

                            $viewTimbang = '<a href="' . route('timbanganparting.index', $parting->id) . '"
                        class="btn btn-sm btn-success" title="Timbang Bahan & Hasil">
                        <i class="fa fa-weight-hanging"></i>
                        </a>';

                            $viewMarinasi = '<a href="' . route('marinasi.index', $parting->id) . '"
                        class="btn btn-sm btn-warning" title="Marinasi">
                        <i class="fa fa-flask"></i>
                        </a>';

                            $edit = '';
                            $delete = '';

                            // MASTER
                            if (auth()->user()->role == 'Master') {

                                $edit = '<button type="button"
                            onclick="editForm(`' . route('parting.update', $parting->id) . '`)"
                            class="btn btn-sm btn-info btn-flat">
                            <i class="fa fa-pen"></i>
                            </button>';

                                $delete = '<button type="button"
                            onclick="deleteData(`' . route('parting.destroy', $parting->id) . '`)"
                            class="btn btn-sm btn-danger btn-flat">
                            <i class="fa fa-trash"></i>
                            </button>';
                            }

                            // USER hanya bisa edit miliknya sendiri
                            elseif (
                                auth()->user()->role == 'User' &&
                                $parting->isOwner()
                            ) {

                                $edit = '<button type="button"
                            onclick="editForm(`' . route('parting.update', $parting->id) . '`)"
                            class="btn btn-sm btn-info btn-flat">
                            <i class="fa fa-pen"></i>
                            </button>';
                            }

                            return '
                    <div class="btn-group">
                        ' . $viewTimbang . '
                        ' . $viewMarinasi . '
                        ' . $edit . '
                        ' . $delete . '
                    </div>
                ';
            })

            ->rawColumns(['aksi', 'team_jam'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $parting = new IndParting();
        $parting->nama = $request->nama;
        $parting->marinasi = $request->marinasi;
        $parting->prod_date = $request->prod_date;
        $parting->tanggal_parting_id = $request->tanggal_parting_id;
        $parting->team = $request->team;
        $parting->mulai = $request->mulai;
        $parting->selesai = $request->selesai;
        $parting->save();

        return response()->json('Data berhasil disimpan', 200);
    }

    public function show($id)
    {
        $parting = IndParting::find($id);

        return response()->json($parting);
    }

    public function update(Request $request, $id)
    {
        $parting = IndParting::find($id);
        $parting->nama = $request->nama;
        $parting->marinasi = $request->marinasi;
        $parting->prod_date = $request->prod_date;
        $parting->tanggal_parting_id = $request->tanggal_parting_id;
        $parting->team = $request->team;
        $parting->mulai = $request->mulai;
        $parting->selesai = $request->selesai;
        $parting->update();

        return response()->json('Data berhasil diubah', 200);
    }

    public function destroy($id)
    {
        $parting = IndParting::find($id);
        $parting->delete();

        return response()->json('Data berhasil dihapus', 200);
    }
}
