@extends('layouts.master')

@section('tittle')
    Dashboard
@endsection

@section('content')
    <style>
        .card-header h6 {
            margin: 0;
            font-weight: 600;
        }

        .table th,
        .table td {
            vertical-align: middle !important;
        }

        .table thead th {
            text-align: center;
        }

        .card {
            border-radius: 8px;
        }

        .card-header {
            padding: .75rem 1rem;
        }

        #yield_hasil,
        #susut_persen {
            font-size: 13px;
            font-weight: bold;
        }
    </style>

    <div class="container-fluid">

        <!-- FILTER -->
        <div class="card shadow-sm">
            <div class="card-body py-3">
                <div class="d-flex justify-content-between align-items-end mb-3">

                    <div style="width:250px">
                        <label class="mb-1">Tanggal Produksi</label>
                        <input type="date" id="tanggal" class="form-control form-control-sm tanggal">
                    </div>

                    <button id="btnExport" class="btn btn-success btn-sm">
                        <i class="fa fa-file-excel"></i>
                        Export
                    </button>

                </div>
            </div>
        </div>

        <!-- BAHAN -->
        <div class="card card-outline card-primary shadow-sm">
            <div class="card-header">
                <h6 class="mb-0">
                    Bahan
                </h6>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table id="tabel-bahan" class="table table-bordered table-hover">
                        <thead class="text-center">
                            <tr>
                                <th width="5%">No</th>
                                <th>Bahan</th>
                                <th>Total PCS</th>
                                <th>Total Berat</th>
                            </tr>
                        </thead>

                        <tfoot class="font-weight-bold text-center">
                            <tr>
                                <th colspan="2">TOTAL</th>
                                <th id="total_pcs_bahan"></th>
                                <th id="total_berat_bahan"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- FRESH & FROZEN -->
        <div class="row">

            <div class="col-md-6">
                <div class="card card-outline card-primary shadow-sm h-100">
                    <div class="card-header">
                        <h6 class="mb-0">
                            Frozen
                        </h6>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tabel-frozen" class="table table-bordered table-hover">
                                <thead class="text-center">
                                    <tr>
                                        <th>No</th>
                                        <th>Produk</th>
                                        <th>Total PCS</th>
                                        <th>Total Berat</th>
                                    </tr>
                                </thead>

                                <tfoot class="font-weight-bold text-center">
                                    <tr>
                                        <th colspan="2">TOTAL</th>
                                        <th id="total_pcs_frozen"></th>
                                        <th id="total_berat_frozen"></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-outline card-primary shadow-sm h-100">
                    <div class="card-header">
                        <h6 class="mb-0">
                            Fresh
                        </h6>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tabel-fresh" class="table table-bordered table-hover">
                                <thead class="text-center">
                                    <tr>
                                        <th>No</th>
                                        <th>Produk</th>
                                        <th>Total PCS</th>
                                        <th>Total Berat</th>
                                    </tr>
                                </thead>

                                <tfoot class="font-weight-bold text-center">
                                    <tr>
                                        <th colspan="2">TOTAL</th>
                                        <th id="total_pcs_fresh"></th>
                                        <th id="total_berat_fresh"></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- SUSUT & YIELD -->
        <div class="row">

            <div class="col-md-6">

                <div class="card card-outline card-primary shadow-sm h-100">

                    <div class="card-header">
                        <h6 class="mb-0">
                            Susut
                        </h6>
                    </div>

                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <button id="btnFoto" class="btn btn-primary btn-sm">
                                <i class="fas fa-camera"></i> Susut
                            </button>
                        </div>

                        <div class="table-responsive susut">
                            <table id="tabel-susut" class="table table-bordered table-hover text-center mb-0">

                                <thead>
                                    <tr>
                                        <th>Total Bahan</th>
                                        <th>Total Fresh</th>
                                        <th>Total Frozen</th>
                                        <th>Total Susut</th>
                                        <th>% Susut</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td id="susut_bahan">0</td>
                                        <td id="susut_fresh">0</td>
                                        <td id="susut_frozen">0</td>
                                        <td id="susut_total">0</td>
                                        <td id="susut_persen" class="font-weight-bold">
                                            0%
                                        </td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>

                    </div>

                </div>

            </div>

            <div class="col-md-6">

                <div class="card card-outline card-primary shadow-sm h-100">

                    <div class="card-header">
                        <h6 class="mb-0">
                            Yield
                        </h6>
                    </div>

                    <div class="card-body">

                        <div class="row mb-3">

                            <div class="col-md-8">
                                <label>Tonase</label>
                                <input type="number" min="0" id="tonase" class="form-control">
                            </div>

                            <div class="col-md-4">
                                <label>&nbsp;</label>
                                <button id="btnSimpanYield" class="btn btn-primary btn-block">
                                    Simpan
                                </button>
                            </div>

                        </div>

                        <table class="table table-bordered text-center">

                            <thead>
                                <tr>
                                    <th>Tonase</th>
                                    <th>Total Bahan</th>
                                    <th>Yield</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td id="yield_tonase">0</td>
                                    <td id="yield_bahan">0</td>
                                    <td id="yield_hasil">0%</td>
                                </tr>
                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
@push('js')
    <script>
        function formatAngka(angka) {
            return Number(angka).toLocaleString('id-ID', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        let tableFrozen = $('#tabel-frozen').DataTable({
            processing: false,
            serverSide: true,
            searching: false,
            paging: false,
            info: false,
            ajax: {
                url: "{{ route('rekap.frozen') }}",
                data: function(d) {
                    d.tanggal = $('#tanggal').val();
                }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    orderable: false, // 🔥 penting
                    searchable: false
                },
                {
                    data: 'nama_produk'
                },
                {
                    data: 'total_pcs'
                },
                {
                    data: 'total_berat',
                    render: function(data) {
                        return formatAngka(data);
                    }
                }

            ],
            columnDefs: [{
                targets: '_all',
                className: 'text-center'
            }],

            footerCallback: function(row, data) {
                let totalPcs = 0;
                let totalBerat = 0;

                data.forEach(function(item) {
                    totalPcs += parseFloat(item.total_pcs) || 0;
                    totalBerat += parseFloat(item.total_berat) || 0;
                });

                $('#total_pcs_frozen').html(totalPcs);
                $('#total_berat_frozen').html(formatAngka(totalBerat));
            }
        });



        let tableFresh = $('#tabel-fresh').DataTable({
            processing: false,
            serverSide: true,
            searching: false,
            paging: false,
            info: false,
            ajax: {
                url: "{{ route('rekap.fresh') }}",
                data: function(d) {
                    d.tanggal = $('#tanggal').val();
                }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    orderable: false, // 🔥 penting
                    searchable: false
                },
                {
                    data: 'nama_produk'
                },
                {
                    data: 'total_pcs'
                },
                {
                    data: 'total_berat',
                    render: function(data) {
                        return formatAngka(data);
                    }
                }

            ],
            columnDefs: [{
                targets: '_all',
                className: 'text-center'
            }],
            footerCallback: function(row, data) {
                let totalPcs = 0;
                let totalBerat = 0;

                data.forEach(function(item) {
                    totalPcs += parseFloat(item.total_pcs) || 0;
                    totalBerat += parseFloat(item.total_berat) || 0;
                });

                $('#total_pcs_fresh').html(totalPcs);
                $('#total_berat_fresh').html(formatAngka(totalBerat));
            }

        });

        let tableBahan = $('#tabel-bahan').DataTable({
            processing: false,
            serverSide: true,
            searching: false,
            paging: false,
            info: false,

            ajax: {
                url: "{{ route('rekap.bahan') }}",
                data: function(d) {
                    d.tanggal = $('#tanggal').val();
                }
            },

            columns: [{
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'nama'
                },
                {
                    data: 'total_pcs'
                },
                {
                    data: 'total_berat',
                    render: function(data) {
                        return formatAngka(data);
                    }
                }
            ],

            columnDefs: [{
                targets: '_all',
                className: 'text-center'
            }],

            footerCallback: function(row, data) {

                let totalPcs = 0;
                let totalBerat = 0;

                data.forEach(function(item) {
                    totalPcs += parseFloat(item.total_pcs) || 0;
                    totalBerat += parseFloat(item.total_berat) || 0;
                });

                $('#total_pcs_bahan').html(totalPcs);
                $('#total_berat_bahan').html(formatAngka(totalBerat));
            }
        });

        flatpickr(".tanggal", {
            dateFormat: "Y-m-d",
            defaultDate: "today",
            locale: "id",
            onReady: function(selectedDates, dateStr, instance) {
                instance.input.style.backgroundColor = "#fff";
                instance.input.style.color = "#000";
                instance.input.style.border = "1px solid #ced4da";
            }
        });

        function loadSusut() {

            $.get("{{ route('rekap.susut') }}", {
                tanggal: $('#tanggal').val()
            }, function(res) {

                $('#susut_bahan').html(formatAngka(res.bahan));
                $('#susut_fresh').html(formatAngka(res.fresh));
                $('#susut_frozen').html(formatAngka(res.frozen));
                $('#susut_total').html(formatAngka(res.susut));
                $('#susut_persen').html(formatAngka(res.persen) + '%');

            });
        }

        loadSusut();


        let pollInterval = null;

        function startPolling() {
            if (pollInterval) return;

            pollInterval = setInterval(function() {
                tableBahan.ajax.reload(null, false);
                tableFrozen.ajax.reload(null, false);
                tableFresh.ajax.reload(null, false);
                loadSusut();
                loadYield();
            }, 1000); // 5 detik, bukan 1 detik
        }

        function stopPolling() {
            clearInterval(pollInterval);
            pollInterval = null;
        }

        // pause polling kalau tab sedang tidak dilihat (hemat resource browser & server)
        document.addEventListener('visibilitychange', function() {
            if (document.hidden) {
                stopPolling();
            } else {
                startPolling();
            }
        });

        startPolling();

        function loadYield() {

            $.get(
                "{{ route('rekap.yield') }}", {
                    tanggal: $('#tanggal').val()
                },
                function(res) {

                    if (!$('#tonase').is(':focus')) {
                        $('#tonase').val(res.tonase);
                    }

                    $('#yield_tonase')
                        .html(
                            formatAngka(
                                res.tonase
                            ));

                    $('#yield_bahan')
                        .html(
                            formatAngka(
                                res.bahan
                            ));

                    $('#yield_hasil')
                        .html(
                            formatAngka(
                                res.yield
                            ) + '%');

                });

        }

        $('#btnSimpanYield').click(function() {

            if (!$('#tanggal').val()) {
                alert('Pilih tanggal dulu');
                return;
            }

            $.post(
                "{{ route('yield.simpan') }}", {
                    _token: '{{ csrf_token() }}',
                    tanggal: $('#tanggal').val(),
                    tonase: $('#tonase').val()
                },
                function() {

                    loadYield();

                }
            );

        });

        loadYield();

        $('#tanggal').change(function() {
            loadSusut();
            loadYield();
        });
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        $('#btnFoto').click(function() {

            html2canvas(document.querySelector('.susut'), {
                scale: 2
            }).then(canvas => {

                let link = document.createElement('a');
                link.download = 'susut.jpg';
                link.href = canvas.toDataURL('image/jpeg', 1.0);
                link.click();

            });

        });

        $('#btnExport').click(function() {

            let tanggal = $('#tanggal').val();

            window.location =
                "{{ route('dashboard.export') }}" +
                "?tanggal=" + tanggal;

        });
    </script>
@endpush
