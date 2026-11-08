{{-- MODAL REKAP MARINASI --}}
<div class="modal fade" id="modalRekapMarinasi" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content rounded-3 shadow">
            <div class="modal-header">
                <h6 class="modal-title">Rekap Marinasi</h6>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <h6>Bahan Marinasi</h6>
                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Bahan</th>
                            <th>PCS</th>
                            <th>Berat</th>
                            <th>Bumbu</th>
                            <th>Air</th>
                        </tr>
                    </thead>
                    <tbody id="tableRekapBahanMarinasi"></tbody>
                </table>

                <h6 class="mt-3">Hasil Marinasi</h6>
                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Hasil</th>
                            <th>PCS</th>
                            <th>Berat</th>
                        </tr>
                    </thead>
                    <tbody id="tableRekapHasilMarinasi"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
