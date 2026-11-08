    <!-- Modal -->
    <div class="modal fade bd-example-modal-lg" id="modal-form" style="overflow:hidden;" role="dialog"
        aria-labelledby="modal-form" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">

            <form action="" method="post" enctype="multipart/form-data" data-toggle="validator"
                class="form-horizontal">
                @csrf
                @method('post')

                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <input type="text" value="{{ $tanggal->id }}" id="tanggal_kiriman_id"
                            name="tanggal_kiriman_id" hidden>

                        <div class="form-group row">
                            <label for="nama_tujuan" class="col-md-2 col-md-offset-1 control-label">
                                @if ($tanggal->tipe == 'Frozen')
                                    Frozen
                                @else
                                    DO
                                @endif
                            </label>
                            <div class="col-md 6">
                                @if ($tanggal->tipe == 'Frozen')
                                    <input type="text" name="nama_tujuan" id="nama_tujuan" class="form-control">
                                @else
                                    <select name="nama_tujuan" id="nama_tujuan" class="form-control select2">
                                        <option value="" disabled selected>Pilih tujuan...</option>
                                        @foreach ($do as $do)
                                            <option value="{{ $do->nama_do }}">{{ $do->nama_do }}</option>
                                        @endforeach
                                    </select>
                                @endif
                                <span class="help-block with-errors"></span>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="prod_date_1" class="col-md-2 col-md-offset-1 control-label">Prod. Date 1</label>
                            <div class="col-md 6">
                                <input type="text" name="prod_date_1" id="prod_date_1" class="form-control">
                                <span class="help-block with-errors"></span>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="prod_date_2" class="col-md-2 col-md-offset-1 control-label">Prod. Date 2</label>
                            <div class="col-md 6">
                                <input type="text" name="prod_date_2" id="prod_date_2" class="form-control">
                                <span class="help-block with-errors"></span>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="prod_date_3" class="col-md-2 col-md-offset-1 control-label">Prod. Date 3</label>
                            <div class="col-md 6">
                                <input type="text" name="prod_date_3" id="prod_date_3" class="form-control">
                                <span class="help-block with-errors"></span>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="prod_date_4" class="col-md-2 col-md-offset-1 control-label">Prod. Date 4</label>
                            <div class="col-md 6">
                                <input type="text" name="prod_date_4" id="prod_date_4" class="form-control">
                                <span class="help-block with-errors"></span>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal"><i
                                class="fa fa-xmark"></i> Batal</button>
                        <button class="btn btn-sm btn-primary"><i class="fa fa-save"></i> Simpan</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
