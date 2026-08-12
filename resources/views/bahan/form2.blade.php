<!-- Modal Bahan Paha -->
<div class="modal fade" id="modal-form2" style="overflow:hidden;" role="dialog" aria-labelledby="modal-form2"
    aria-hidden="true">
    <div class="modal-dialog" role="document">

        <form action="" method="post" enctype="multipart/form-data" data-toggle="validator" class="form-horizontal">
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

                    <div class="form-group row">
                        <label for="nama" class="col-md-2 col-md-offset-1 control-label">Bahan</label>
                        <div class="col-md-10">
                            <input type="text" name="nama" id="nama" class="form-control" required
                                oninvalid="this.setCustomValidity('Nama item harus diisi')"
                                oninput="this.setCustomValidity('')" autofocus>
                            <span class="help-block with-errors"></span>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="kode" class="col-md-2 col-md-offset-1 control-label">Tanda</label>
                        <div class="col-md-10">
                            <input type="text" name="kode" id="kode" class="form-control" maxlength="5"
                                placeholder="contoh: * atau #" oninput="this.setCustomValidity('')">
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
