@extends('layouts.master')

@section('tittle')
    Marinasi : {{ $parting->nama }}
@endsection
@section('info')
    <div class="mt-2">
        Tanggal : {{ formatTanggalIndo($parting->tanggalParting?->tanggal) }}<br>
        Prod Date : {{ $parting->prod_date }}<br>
    </div>
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"> <a href="{{ url('/') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/tanggalparting') }}">Data</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/parting/tanggal/' . $parting->tanggal_parting_id) }}">
            Parting
        </a></li>
    <li class="breadcrumb-item active">Marinasi</li>
@endsection

@section('content')
    <style>
        .produk-scroll {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 4px 2px 10px;
        }

        .produk-panel {
            width: 100%;
            max-width: 100%;
        }

        .produk-panel .card {
            border-radius: 8px;
            border: 1px solid #e9ecef;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
        }

        .produk-panel .card-body {
            padding: 6px;
        }

        .produk-panel h6 {
            font-size: 14px;
            font-weight: 500;
            margin: 0;
            line-height: 1.3;
            color: #2c2c2c;
        }

        .produk-panel .fa {
            font-size: 11px;
            cursor: pointer;
            opacity: 0.8;
            transition: 0.15s;
        }

        .produk-panel .fa:hover {
            opacity: 1;
            transform: scale(1.03);
        }

        .form-inline-box {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
            margin-bottom: 8px;
        }

        .form-inline-box input {
            width: 100px !important;
            height: 28px;
            padding: 2px 6px;
            font-size: 12px;
            border-radius: 4px;
        }

        .form-inline-box .btn {
            height: 28px;
            padding: 2px 10px;
            font-size: 12px;
            border-radius: 4px;
            white-space: nowrap;
        }

        .total-inline {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .total-inline .badge {
            font-size: 11px;
            font-weight: 500;
            padding: 5px 8px;
        }

        .table-wrapper {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            gap: 8px;
            margin-top: 8px;
        }

        .table-wrapper::-webkit-scrollbar {
            height: 5px;
        }

        .table-wrapper::-webkit-scrollbar-thumb {
            background: #d0d0d0;
            border-radius: 10px;
        }

        .table-wrapper .mini-table {
            flex: 0 0 auto;
            width: auto;
        }

        .produk-panel table {
            width: auto;
            border-collapse: collapse;
            margin-bottom: 0;
            font-size: 11px;
        }

        .produk-panel table th {
            background: #f8f9fa;
            font-size: 11px;
            font-weight: 500;
            padding: 4px 6px;
            text-align: center;
            white-space: nowrap;
        }

        .produk-panel table td {
            font-size: 11px;
            padding: 3px 6px;
            text-align: center;
            vertical-align: middle;
            white-space: nowrap;
        }

        .bahan-marinasi-table input {
            width: 80px;
            height: 26px;
            font-size: 11px;
            padding: 2px 4px;
        }

        .bahan-marinasi-table input.form-control {
            width: 80px !important;
            height: 26px !important;
            font-size: 11px !important;
            padding: 2px 4px !important;
            line-height: 1.2 !important;
        }

        .salin-bawah {
            color: #6c757d;
        }

        .salin-bawah:hover {
            color: #007bff;
        }
    </style>

    <div class="container-fluid">
        <div class="row">
            <section class="col-lg-12 connectedSortable">

                <div class="card">
                    <div class="card" style="position: relative;">
                        <div class="card-header p-0 border-0">
                            <div class="d-flex justify-content-between align-items-center">

                                {{-- Tab kiri --}}
                                <ul class="nav nav-tabs border-bottom-0" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-toggle="tab" href="#tabBahanMarinasi">
                                            <i class="fa fa-mortar-pestle"></i> Bahan Marinasi
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#tabHasilMarinasi">
                                            <i class="fa fa-flask"></i> Hasil Marinasi
                                        </a>
                                    </li>
                                </ul>

                                {{-- Tombol kanan (menyatu) --}}
                                <div class="btn-group btn-group-sm mr-3" role="group">
                                    <a href="{{ route('timbanganparting.index', $parting->id) }}" class="btn btn-primary"
                                        title="Timbang Bahan & Hasil">
                                        <i class="fa fa-weight-hanging"></i> Parting
                                    </a>
                                    <a href="{{ route('indmarinasi.export', $parting->id) }}"
                                        class="btn btn-success btn-sm">
                                        <i class="fa fa-file-excel"></i> Excel
                                    </a>
                                    <button type="button" class="btn btn-info" id="btnRekapMarinasi">
                                        <i class="fa fa-clipboard-list"></i> Rekap
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="tab-content">

                            {{-- TAB BAHAN MARINASI (edit bumbu & air dari data Parting Hasil) --}}
                            <div class="tab-pane fade show active" id="tabBahanMarinasi">
                                <p class="text-muted small mb-2">
                                    PCS & Berat diambil dari hasil timbangan Parting Hasil. Isi Bumbu dan Air lalu klik
                                    simpan per baris.
                                </p>
                                <div id="containerBahanMarinasi"></div>
                            </div>

                            {{-- TAB HASIL MARINASI (timbangan baru) --}}
                            <div class="tab-pane fade" id="tabHasilMarinasi">
                                <div class="btn-group mb-2">
                                    <button class="btn btn-primary btn-sm" id="tambahHasilMarinasi">
                                        <i class="fa fa-plus-circle"></i> Tambah Hasil Marinasi
                                    </button>
                                </div>

                                <div id="containerHasilMarinasi" class="produk-scroll"></div>
                            </div>

                        </div>
                    </div>
                </div>

            </section>
        </div>
    </div>

    @include('indofarm.marinasi.rekap')
@endsection

@push('js')
    <script>
        let parting_id = {{ $parting->id }};
        let hasilList = @json($hasilList);

        function initSelect2() {
            $('.select2').select2({
                width: '100%'
            });
        }

        $(document).ready(function() {
            initSelect2();
            loadBahanMarinasi();
            loadHasilMarinasi();
        });

        /* =========================================================
         * TAB 1: BAHAN MARINASI — edit bumbu & air (data sudah ada)
         * ========================================================= */

        function loadBahanMarinasi() {
            $.get('/marinasi-bahan/load/' + parting_id, function(res) {
                $('#containerBahanMarinasi').html('');

                res.forEach(function(item) {
                    let miniTables = '';

                    item.timbangans.forEach(function(t, idx) {

                        // setiap 10 baris -> tutup tabel sebelumnya, buka tabel baru
                        if (idx % 10 === 0) {
                            if (idx !== 0) {
                                miniTables += `</tbody></table></div>`;
                            }

                            miniTables += `
                            <div class="mini-table">
                                <table class="table table-sm table-bordered bahan-marinasi-table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>PCS</th>
                                            <th>Berat</th>
                                            <th>Bumbu</th>
                                            <th>Air</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                            `;
                        }

                        miniTables += `
                        <tr data-id="${t.id}">
                            <td>${t.urutan}</td>
                            <td>${t.pcs ?? ''}</td>
                            <td>${t.berat ?? ''}</td>
                            <td>
                                <input type="number" step="0.01" min="0"
                                    class="form-control bumbu" value="${t.bumbu ?? ''}">
                            </td>
                            <td>
                                <input type="number" step="0.01" min="0"
                                    class="form-control air" value="${t.air ?? ''}">
                            </td>
                            <td>
                                <button class="btn btn-primary btn-sm simpanBumbuAir">
                                    <i class="fa fa-save"></i>
                                </button>
                                <a class="salin-bawah ms-1" title="Salin ke baris bawah">
                                    <i class="fa fa-arrow-down"></i>
                                </a>
                            </td>
                        </tr>
                        `;
                    });

                    // tutup tabel terakhir
                    if (item.timbangans.length > 0) {
                        miniTables += `</tbody></table></div>`;
                    }

                    let html = `
                    <div class="produk-panel">
                        <div class="card card-outline card-primary mb-2">
                            <div class="card-body">
                                <h6 class="mb-2">${item.hasil.nama_hasil}</h6>
                                <div class="table-wrapper">${miniTables}</div>
                            </div>
                        </div>
                    </div>
                    `;

                    $('#containerBahanMarinasi').append(html);
                });
            });
        }

        // ====== SIMPAN PER BARIS (tombol manual) ======
        $(document).on('click', '.simpanBumbuAir', function() {
            let btn = $(this);
            if (btn.data('loading')) return;
            btn.data('loading', true);

            let tr = btn.closest('tr');

            btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');

            simpanBarisBumbuAir(tr, function() {
                btn.prop('disabled', false).html('<i class="fa fa-save"></i>');
                btn.data('loading', false);
            });
        });

        function simpanBarisBumbuAir(tr, callback) {
            let id = tr.data('id');
            let bumbu = tr.find('.bumbu').val();
            let air = tr.find('.air').val();

            if (!id) {
                if (callback) callback();
                return;
            }

            $.ajax({
                url: '/marinasi-bahan/timbangan/' + id,
                type: 'PUT',
                data: {
                    _token: "{{ csrf_token() }}",
                    bumbu: bumbu,
                    air: air
                },
                success: function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Tersimpan',
                        showConfirmButton: false,
                        timer: 1000
                    });
                },
                error: function() {
                    Swal.fire('Error', 'Gagal simpan data', 'warning');
                },
                complete: function() {
                    if (callback) callback();
                }
            });
        }

        // ====== SALIN KE BAWAH (lintas tabel, langsung ikut simpan baris tujuan) ======
        $(document).on('click', '.salin-bawah', function() {
            let tr = $(this).closest('tr');
            let panel = tr.closest('.produk-panel');

            // ambil SEMUA baris dalam panel ini, lintas mini-table sekalipun,
            // urut sesuai urutan tampil di halaman
            let allRows = panel.find('tr[data-id]');
            let currentIndex = allRows.index(tr);

            if (currentIndex === -1 || currentIndex + 1 >= allRows.length) {
                return; // sudah baris paling akhir di panel ini
            }

            let nextTr = allRows.eq(currentIndex + 1);

            let bumbu = tr.find('.bumbu').val();
            let air = tr.find('.air').val();

            nextTr.find('.bumbu').val(bumbu);
            nextTr.find('.air').val(air);

            let nextBtn = nextTr.find('.simpanBumbuAir');
            if (nextBtn.data('loading')) return;
            nextBtn.data('loading', true);
            nextBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');

            simpanBarisBumbuAir(nextTr, function() {
                nextBtn.prop('disabled', false).html('<i class="fa fa-save"></i>');
                nextBtn.data('loading', false);
            });
        });

        // ====== KEYBOARD: Enter = simpan baris, Arrow Down = salin ke bawah ======
        $(document).on('keydown', '.bumbu, .air', function(e) {
            let tr = $(this).closest('tr');

            // Enter -> simpan baris ini
            if (e.which === 13) {
                e.preventDefault();
                tr.find('.simpanBumbuAir').click();
            }
        });

        /* =========================================================
         * TAB 2: HASIL MARINASI — timbangan baru (pola sama Hasil Parting)
         * ========================================================= */

        function loadHasilMarinasi() {
            $.get('/marinasi-hasil/load/' + parting_id, function(res) {
                $('#containerHasilMarinasi').html('');

                res.forEach(function(item) {
                    let html = buatPanelMarinasi(item);
                    $('#containerHasilMarinasi').append(html);

                    item.timbangans.forEach(function(t) {
                        tambahRowMarinasi(item.id, t);
                    });
                });
            });
        }

        function buatPanelMarinasi(data) {
            return `
            <div class="produk-panel" data-id="${data.id}">
                <div class="card card-outline card-primary">
                    <div class="card-body">

                        <div class="d-flex justify-content-between mb-2">
                            <h6>${data.hasil.nama_hasil}</h6>
                            <div>
                                <a class="editHasilMarinasi me-2 text-info" title="Edit">
                                    <i class="fa fa-pen"></i>
                                </a>
                                <a class="hapusHasilMarinasi text-danger" title="Hapus">
                                    <i class="fa fa-trash"></i>
                                </a>
                            </div>
                        </div>

                        <div class="form-inline-box">
                            <input type="number" class="form-control pcs" placeholder="PCS" min="0">
                            <input type="number" step="0.01" class="form-control berat" placeholder="Berat" min="0">

                            <button class="btn btn-primary btn-sm simpanMarinasi">
                                <i class="fa fa-save"></i> Simpan
                            </button>

                            <div class="total-inline">
                                <span class="badge bg-info">PCS : <span class="total-pcs">0</span></span>
                                <span class="badge bg-info">KG : <span class="total-berat">0</span></span>
                            </div>
                        </div>

                        <div class="table-wrapper"></div>

                    </div>
                </div>
            </div>
            `;
        }

        function tambahRowMarinasi(panel_id, data) {
            let panel = $(`.produk-panel[data-id=${panel_id}]`);
            let wrapper = panel.find('.table-wrapper');

            let totalRows = wrapper.find('tr.data-row').length;

            if (totalRows % 10 === 0) {
                let table = `
                <div class="mini-table">
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>PCS</th>
                                <th>Berat</th>
                                <th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                `;
                wrapper.append(table);
            }

            let lastTable = wrapper.find('table').last();

            let row = `
            <tr class="data-row" data-id="${data.id}" data-pcs="${data.pcs}" data-berat="${data.berat}">
                <td>${data.urutan}</td>
                <td class="pcs">${data.pcs ?? ''}</td>
                <td class="berat">${data.berat ?? ''}</td>
                <td>
                    <a class="updateTimbanganMarinasi text-info">
                        <i class="fa fa-pen"></i>
                    </a>
                    <a class="hapusTimbanganMarinasi text-danger ms-1">
                        <i class="fa fa-trash"></i>
                    </a>
                </td>
            </tr>
            `;

            lastTable.find('tbody').append(row);
            hitungTotalMarinasi(panel);
        }

        function rapikanTableMarinasi(panel) {
            let semuaData = [];

            panel.find('tr.data-row').each(function() {
                let row = $(this);
                semuaData.push({
                    id: row.data('id'),
                    pcs: row.data('pcs'),
                    berat: row.data('berat'),
                });
            });

            panel.find('.table-wrapper').html('');

            semuaData.forEach(function(item, index) {
                item.urutan = index + 1;
                tambahRowMarinasi(panel.data('id'), item);
            });
        }

        function hitungTotalMarinasi(panel) {
            let totalPcs = 0;
            let totalBerat = 0;

            panel.find('tbody tr').each(function() {
                totalPcs += parseInt($(this).find('.pcs').text()) || 0;
                totalBerat += parseFloat($(this).find('.berat').text()) || 0;
            });

            panel.find('.total-pcs').text(totalPcs);
            panel.find('.total-berat').text(totalBerat.toFixed(2));
        }

        $('#tambahHasilMarinasi').click(function() {
            let optionHasil = '';
            hasilList.forEach(h => optionHasil += `<option value="${h.id}">${h.nama_hasil}</option>`);

            let html = `
            <div class="produk-panel">
                <div class="card card-outline card-primary">
                    <div class="card-body">
                        <div class="mb-2">
                            <select class="form-control pilihHasilMarinasi select2">
                                <option value="">Pilih Hasil</option>
                                ${optionHasil}
                            </select>
                        </div>
                        <button class="btn btn-primary btn-sm simpanItemMarinasi">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
            `;

            $('#containerHasilMarinasi').append(html);
            initSelect2();
        });

        $(document).on('click', '.simpanItemMarinasi', function() {
            let btn = $(this);
            if (btn.data('loading')) return;
            btn.data('loading', true);

            let panel = btn.closest('.produk-panel');
            let ind_hasil_id = panel.find('.pilihHasilMarinasi').val();

            btn.prop('disabled', true).text('Loading...');

            $.post('/marinasi-hasil', {
                    _token: "{{ csrf_token() }}",
                    parting_id: parting_id,
                    ind_hasil_id: ind_hasil_id
                })
                .done(function() {
                    loadHasilMarinasi();
                })
                .always(function() {
                    btn.prop('disabled', false).html('<i class="fa fa-plus"></i>');
                    btn.data('loading', false);
                });
        });

        $(document).on('click', '.simpanMarinasi', function() {
            let btn = $(this);
            if (btn.data('loading')) return;
            btn.data('loading', true);

            let panel = btn.closest('.produk-panel');
            let itemId = panel.data('id');
            let pcs = panel.find('.pcs').val();
            let berat = panel.find('.berat').val();

            if (pcs == '' || berat == '') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Error',
                    text: 'Tidak boleh ada field yang kosong',
                    confirmButtonColor: '#3085d6',
                });
                btn.data('loading', false);
                return;
            }

            btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

            $.ajax({
                url: '/timbangan-marinasi-hasil',
                method: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    marinasi_hasil_id: itemId,
                    pcs: pcs,
                    berat: berat
                },
                success: function(res) {
                    tambahRowMarinasi(itemId, res.data);
                    panel.find('.berat').val('').focus();
                },
                error: function() {
                    Swal.fire('Error', 'Gagal simpan data', 'warning');
                },
                complete: function() {
                    btn.prop('disabled', false).html('<i class="fa fa-save"></i> Simpan');
                    btn.data('loading', false);
                }
            });

            setTimeout(() => {
                if (btn.data('loading')) {
                    btn.prop('disabled', false).html('<i class="fa fa-save"></i> Simpan');
                    btn.data('loading', false);
                }
            }, 15000);
        });

        $(document).on('keypress', '.pcs, .berat', function(e) {
            if (e.which == 13) {
                e.preventDefault();
                let panel = $(this).closest('.produk-panel');
                let btn = panel.find('.simpanMarinasi');
                if (btn.data('loading')) return;
                btn.click();
            }
        });

        $(document).on('click', '.editHasilMarinasi', function() {
            let panel = $(this).closest('.produk-panel');
            let id = panel.data('id');

            let optionHasil = '';
            hasilList.forEach(h => optionHasil += `<option value="${h.id}">${h.nama_hasil}</option>`);

            Swal.fire({
                title: 'Edit Hasil Marinasi',
                html: `<select id="edit_hasil_marinasi" class="form-control">${optionHasil}</select>`,
                showCancelButton: true,
                confirmButtonText: 'Update',
                icon: 'warning',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                cancelButtonText: 'Batal',
                preConfirm: () => ({
                    ind_hasil_id: $('#edit_hasil_marinasi').val()
                })
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/marinasi-hasil/' + id,
                        type: 'PUT',
                        data: {
                            _token: "{{ csrf_token() }}",
                            ind_hasil_id: result.value.ind_hasil_id
                        },
                        success: function() {
                            loadHasilMarinasi();
                        }
                    });
                }
            });
        });

        $(document).on('click', '.hapusHasilMarinasi', function() {
            let panel = $(this).closest('.produk-panel');
            let id = panel.data('id');

            Swal.fire({
                title: 'Hapus Item?',
                text: 'Semua data timbangan akan ikut terhapus',
                icon: 'warning',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                showCancelButton: true,
                confirmButtonText: 'Hapus'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/marinasi-hasil/' + id,
                        type: 'DELETE',
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function() {
                            panel.remove();
                        }
                    });
                }
            });
        });

        $(document).on('click', '.updateTimbanganMarinasi', function() {
            let tr = $(this).closest('tr');
            let panel = tr.closest('.produk-panel');

            let id = tr.data('id');
            let pcs = tr.data('pcs');
            let berat = tr.data('berat');

            Swal.fire({
                title: 'Edit Timbangan',
                html: `
                <input id="edit_pcs" class="swal2-input" type="number" min="0" value="${pcs}" placeholder="PCS">
                <input id="edit_berat" class="swal2-input" type="number" step="0.01" min="0" value="${berat}" placeholder="Berat">
                `,
                showCancelButton: true,
                confirmButtonText: 'Update',
                icon: 'warning',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
            }).then((result) => {
                if (result.isConfirmed) {
                    let pcs_baru = $('#edit_pcs').val();
                    let berat_baru = $('#edit_berat').val();

                    $.ajax({
                        url: '/timbangan-marinasi-hasil/' + id,
                        type: 'PUT',
                        data: {
                            _token: "{{ csrf_token() }}",
                            pcs: pcs_baru,
                            berat: berat_baru
                        },
                        success: function() {
                            tr.find('.pcs').text(pcs_baru);
                            tr.find('.berat').text(berat_baru);
                            tr.attr('data-pcs', pcs_baru);
                            tr.attr('data-berat', berat_baru);
                            hitungTotalMarinasi(panel);
                        }
                    });
                }
            });
        });

        $(document).on('click', '.hapusTimbanganMarinasi', function() {
            let tr = $(this).closest('tr');
            let panel = tr.closest('.produk-panel');
            let id = tr.data('id');

            Swal.fire({
                title: 'Hapus data?',
                icon: 'warning',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                showCancelButton: true,
                confirmButtonText: 'Hapus'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/timbangan-marinasi-hasil/' + id,
                        type: 'DELETE',
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function() {
                            tr.remove();
                            rapikanTableMarinasi(panel);
                            hitungTotalMarinasi(panel);
                        }
                    });
                }
            });
        });

        // ===== REKAP MARINASI =====
        $('#btnRekapMarinasi').click(function() {
            $.get('/marinasi/rekap/' + parting_id, function(res) {

                let htmlBahan = '';
                res.bahan_marinasi.forEach(function(item, i) {
                    htmlBahan += `
                    <tr>
                        <td>${i + 1}</td>
                        <td>${item.nama_hasil}</td>
                        <td>${item.total_pcs ?? 0}</td>
                        <td>${parseFloat(item.total_berat ?? 0).toFixed(2)}</td>
                        <td>${parseFloat(item.total_bumbu ?? 0).toFixed(2)}</td>
                        <td>${parseFloat(item.total_air ?? 0).toFixed(2)}</td>
                    </tr>
                    `;
                });
                $('#tableRekapBahanMarinasi').html(htmlBahan);

                let htmlHasil = '';
                res.hasil_marinasi.forEach(function(item, i) {
                    htmlHasil += `
                    <tr>
                        <td>${i + 1}</td>
                        <td>${item.nama_hasil}</td>
                        <td>${item.total_pcs ?? 0}</td>
                        <td>${parseFloat(item.total_berat ?? 0).toFixed(2)}</td>
                    </tr>
                    `;
                });
                $('#tableRekapHasilMarinasi').html(htmlHasil);

                $('#modalRekapMarinasi').modal('show');
            });
        });
    </script>
@endpush
