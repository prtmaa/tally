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

      #tblRekap {
          font-size: 11px;
          white-space: nowrap;
      }

      #tblRekap th {
          background: #ddebf7;
          text-align: center;
          vertical-align: middle;
          font-weight: 600;
      }

      #tblRekap td {
          text-align: center;
          vertical-align: middle;
      }

      #tblRekap tfoot td {
          background: #ddebf7;
          font-weight: bold;
      }
  </style>

  <div class="modal fade" id="modalRekap">
      <div class="modal-dialog modal-xl">
          <div class="modal-content">

              <div class="modal-header">
                  <h5>Rekap Harian</h5>
              </div>

              <div class="modal-body">

                  <div class="table-responsive">
                      <table class="table table-bordered" id="tblRekap">

                          <thead id="theadRekap"></thead>

                          <tbody id="tbodyRekap"></tbody>

                          <tfoot id="tfootRekap"></tfoot>

                      </table>
                  </div>

              </div>

          </div>
      </div>
  </div>
