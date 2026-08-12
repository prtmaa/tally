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
    </style>

    <div class="modal fade" id="modalRekap">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h6 class="modal-title">Rekap tes</h6>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body">

                    <table class="table table-bordered">

                        <thead>
                            <tr>
                                <th width="50">No</th>
                                <th>Produk</th>
                                <th>Total PCS</th>
                                <th>Total Berat</th>
                            </tr>
                        </thead>

                        <tbody id="tableRekap"></tbody>

                        <tfoot>
                            <tr>
                                <th colspan="2">TOTAL</th>
                                <th id="rekapTotalPcs"></th>
                                <th id="rekapTotalBerat"></th>
                            </tr>
                        </tfoot>

                    </table>


                </div>

            </div>
        </div>
    </div>
