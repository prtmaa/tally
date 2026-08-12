<style>
    #modalRekap table {
        font-size: 12px !important;
    }

    #modalRekap table th,
    #modalRekap table td {
        font-size: 12px !important;
        padding: 4px 6px !important;
        vertical-align: middle;
    }

    #modalRekap h6.rekap-title {
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 6px;
    }
</style>

<div class="modal fade" id="modalRekap">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h6 class="modal-title">Rekap</h6>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">

                <h6 class="rekap-title">Bahan Dada</h6>
                <table class="table table-bordered mb-4">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Produk</th>
                            <th>Total PCS</th>
                            <th>Total Berat</th>
                        </tr>
                    </thead>

                    <tbody id="tableRekapDada"></tbody>

                    <tfoot>
                        <tr>
                            <th colspan="2">TOTAL</th>
                            <th id="rekapTotalPcsDada"></th>
                            <th id="rekapTotalBeratDada"></th>
                        </tr>
                    </tfoot>
                </table>

                <h6 class="rekap-title">Bahan Paha</h6>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Produk</th>
                            <th>Total PCS</th>
                            <th>Total Berat</th>
                        </tr>
                    </thead>

                    <tbody id="tableRekapPaha"></tbody>

                    <tfoot>
                        <tr>
                            <th colspan="2">TOTAL</th>
                            <th id="rekapTotalPcsPaha"></th>
                            <th id="rekapTotalBeratPaha"></th>
                        </tr>
                    </tfoot>
                </table>

            </div>

        </div>
    </div>
</div>
