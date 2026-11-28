<div class="modal fade" id="modal-form" tabindex="-1" role="dialog" aria-labelledby="modal-form" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <form action="" method="post" data-toggle="validator" role="form">
                @csrf
                <input type="hidden" name="_method" value="post">
                <input type="hidden" name="tanggal_parting_id" value="{{ $id }}">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label>Nama Parting</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Nama Marinasi</label>
                        <input type="text" name="marinasi" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Prod Date</label>
                        <input type="text" name="prod_date" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Team</label>
                        <input type="text" name="team" class="form-control" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-6">
                            <label>Jam Mulai</label>
                            <input type="text" name="mulai" id="mulai" class="form-control time-picker"
                                placeholder="--:--" required>
                        </div>
                        <div class="form-group col-6">
                            <label>Jam Selesai</label>
                            <input type="text" name="selesai" id="selesai" class="form-control time-picker"
                                placeholder="--:--">
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>

            </form>

        </div>
    </div>
</div>
