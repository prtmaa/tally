@extends('layouts.master')

@section('tittle')
    Parting : {{ $parting->nama }}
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
    <li class="breadcrumb-item active">Timbang</li>
@endsection

@section('content')
    <style>
        /* base */
        .container-fluid,
        .produk-panel {
            font-size: 0.8rem;
            font-weight: 400;
        }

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

        .produk-panel input:focus {
            box-shadow: none;
            border-color: #007bff;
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
            font-weight: 400;
            border-radius: 4px;
        }

        .form-inline-box .btn {
            height: 28px;
            padding: 2px 10px;
            font-size: 12px;
            font-weight: 400;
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
            table-layout: auto;
            font-size: 11px;
        }

        .produk-panel table th {
            background: #f8f9fa;
            font-size: 11px;
            font-weight: 500;
            padding: 4px 6px;
            text-align: center;
            white-space: nowrap;
            line-height: 1.2;
        }

        .produk-panel table td {
            font-size: 11px;
            font-weight: 400;
            padding: 3px 6px;
            text-align: center;
            vertical-align: middle;
            white-space: nowrap;
            line-height: 1.2;
        }

        .produk-panel table th:first-child,
        .produk-panel table td:first-child {
            min-width: 40px;
            width: 40px;
            max-width: 40px;
            font-size: 11px;
            font-weight: 400;
            padding: 3px 4px;
        }

        .produk-panel table th:last-child,
        .produk-panel table td:last-child {
            width: 70px;
            min-width: 70px;
            max-width: 70px;
            padding: 2px 4px;
            text-align: center;
            white-space: nowrap;
        }

        .produk-panel td:last-child a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none !important;
            margin: 0;
            padding: 0;
            line-height: 1;
        }

        .produk-panel td:last-child a i {
            color: #17a2b8 !important;
            font-size: 12px;
        }

        .produk-panel td:last-child a.text-danger i {
            color: #dc3545 !important;
        }

        .produk-panel td.pcs,
        .produk-panel td.berat {
            font-weight: 500;
        }

        .produk-panel .card-body {
            padding: 8px;
        }

        .produk-panel .form-control {
            height: 30px;
            font-size: 11px;
        }

        .produk-panel .btn-sm {
            padding: 2px 8px;
            font-size: 11px;
        }

        /* ===== SWITCH KLORIN ===== */
        .klorin-wrap {
            position: relative;
        }

        .klorin-switch {
            position: absolute;
            top: 0;
            right: 0;
            z-index: 2;
            height: 31px;
            display: flex;
            align-items: center;
        }

        .switch-klorin {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin: 0;
            cursor: pointer;
            user-select: none;
        }

        .switch-klorin input {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .switch-klorin .slider {
            position: relative;
            flex-shrink: 0;
            width: 64px;
            height: 30px;
            background: #adb5bd;
            border-radius: 30px;
            transition: background 0.25s ease, box-shadow 0.25s ease;
        }

        /* bulatan geser */
        .switch-klorin .slider::before {
            content: '';
            position: absolute;
            top: 3px;
            left: 3px;
            width: 24px;
            height: 24px;
            background: #fff;
            border-radius: 50%;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.3);
            transition: transform 0.25s ease;
        }

        /* teks status di dalam track */
        .switch-klorin .slider::after {
            position: absolute;
            top: 50%;
            right: 8px;
            transform: translateY(-50%);
            font-size: 10px;
            font-weight: 600;
            color: #fff;
        }

        /* kondisi ON */
        .switch-klorin input:checked+.slider {
            background: #28a745;
        }

        .switch-klorin input:checked+.slider::before {
            transform: translateX(34px);
        }

        .switch-klorin input:checked+.slider::after {
            right: auto;
            left: 12px;
        }

        /* fokus keyboard */
        .switch-klorin input:focus-visible+.slider {
            box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.35);
        }

        /* nonaktif (bukan owner / sedang menyimpan) */
        .switch-klorin input:disabled+.slider {
            opacity: 0.55;
            cursor: not-allowed;
        }

        .switch-klorin .switch-label {
            font-size: 13px;
            font-weight: 500;
            color: #2c2c2c;
        }

        /* ===== PILIH WARNA ===== */
        .warna-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            max-width: 240px;
            margin: 10px auto;
        }

        .tr-merah {
            background-color: #f5c2c7;
        }

        .tr-hijau {
            background-color: #badbcc;
        }

        .tr-kuning {
            background-color: #ffe69c;
        }

        .tr-biru {
            background-color: #b6effb;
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
                                        <a class="nav-link active" data-toggle="tab" href="#tabBahan">
                                            <i class="fa fa-boxes"></i> Parting Bahan
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#tabHasil">
                                            <i class="fa fa-industry"></i> Parting Hasil
                                        </a>
                                    </li>
                                </ul>

                                {{-- Tombol kanan (menyatu) --}}
                                <div class="btn-group btn-group-sm mr-3" role="group">
                                    <a href="{{ route('marinasi.index', $parting->id) }}" class="btn btn-primary"
                                        title="Marinasi">
                                        <i class="fa fa-flask"></i> Marinasi
                                    </a>
                                    <a href="{{ route('indparting.export', $parting->id) }}" class="btn btn-success btn-sm">
                                        <i class="fa fa-file-excel"></i> Excel
                                    </a>
                                    <button type="button" class="btn btn-info" id="btnRekap">
                                        <i class="fa fa-clipboard-list"></i> Rekap
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="klorin-wrap">

                            <div class="klorin-switch">
                                <label class="switch-klorin">
                                    <input type="checkbox" id="chkKlorin" {{ $parting->klorin ? 'checked' : '' }}
                                        {{ $parting->isOwner() ? '' : 'disabled' }}>
                                    <span class="slider"></span>
                                    <span class="switch-label">Klorin</span>
                                </label>
                            </div>

                            <div class="tab-content">

                                {{-- TAB BAHAN --}}
                                <div class="tab-pane fade show active" id="tabBahan">
                                    <div class="btn-group mb-2">
                                        @if ($parting->isOwner())
                                            <button class="btn btn-primary btn-sm" id="tambahBahan">
                                                <i class="fa fa-plus-circle"></i> Tambah Bahan
                                            </button>
                                        @endif
                                    </div>

                                    <div id="containerBahan" class="produk-scroll"></div>
                                </div>

                                {{-- TAB HASIL --}}
                                <div class="tab-pane fade" id="tabHasil">
                                    <div class="btn-group mb-2">
                                        @if ($parting->isOwner())
                                            <button class="btn btn-primary btn-sm" id="tambahHasil">
                                                <i class="fa fa-plus-circle"></i> Tambah Hasil
                                            </button>
                                        @endif
                                    </div>

                                    <div id="containerHasil" class="produk-scroll"></div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </section>
        </div>

    </div>

    {{-- MODAL REKAP --}}
    <div class="modal fade" id="modalRekap" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content rounded-3 shadow">
                <div class="modal-header">
                    <h6 class="modal-title">Rekap Parting</h6>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <h6>Bahan</h6>
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Bahan</th>
                                <th>Keterangan</th>
                                <th>PCS</th>
                                <th>Berat</th>
                            </tr>
                        </thead>
                        <tbody id="tableRekapBahan"></tbody>
                    </table>

                    <h6 class="mt-3">Hasil</h6>
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Hasil</th>
                                <th>PCS</th>
                                <th>Berat</th>
                            </tr>
                        </thead>
                        <tbody id="tableRekapHasil"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        let parting_id = {{ $parting->id }};
        let bahanList = @json($bahanList);
        let hasilList = @json($hasilList);

        function esc(s) {
            return $('<div>').text(s ?? '').html();
        }

        // Konfigurasi per tipe supaya logic load/simpan/edit/hapus bisa dipakai bersama
        // untuk 'bahan' maupun 'hasil', tanpa menulis 2x semuanya dari nol.
        let config = {
            bahan: {
                containerSelector: '#containerBahan',
                endpointLoad: '/parting-bahan/load/',
                endpointAddItem: '/parting-bahan',
                endpointItemBase: '/parting-bahan/',
                endpointTimbangan: '/timbangan-parting-bahan',
                endpointTimbanganBase: '/timbangan-parting-bahan/',
                extraFields: [],
                labels: {},
                pakaiWarna: false,
                nama: function(item) {
                    return item.keterangan ?
                        esc(item.bahan.nama_bahan) + ' - ' + esc(item.keterangan) :
                        esc(item.bahan.nama_bahan);
                }
            },
            hasil: {
                containerSelector: '#containerHasil',
                endpointLoad: '/parting-hasil/load/',
                endpointAddItem: '/parting-hasil',
                endpointItemBase: '/parting-hasil/',
                endpointTimbangan: '/timbangan-parting-hasil',
                endpointTimbanganBase: '/timbangan-parting-hasil/',
                extraFields: [],
                labels: {},
                pakaiWarna: true,
                endpointWarna: '/timbangan-parting-hasil/update-warna/',
                nama: function(item) {
                    return item.hasil.nama_hasil +
                        (item.is_reject ? ' <span class="badge bg-danger">Reject</span>' : '');
                }
            }
        };

        function loadData(tipe) {
            let cfg = config[tipe];

            $.get(cfg.endpointLoad + parting_id, function(res) {
                $(cfg.containerSelector).html('');

                res.forEach(function(item) {
                    let html = buatPanel(tipe, item);
                    $(cfg.containerSelector).append(html);

                    item.timbangans.forEach(function(t) {
                        tambahRow(tipe, item.id, t);
                    });
                });
            });
        }

        function buatPanel(tipe, data) {
            let cfg = config[tipe];
            let namaLabel = cfg.nama(data);

            let extraInputs = '';
            cfg.extraFields.forEach(function(f) {
                extraInputs +=
                    `<input type="number" step="0.01" class="form-control ${f}" placeholder="${cfg.labels[f]}" min="0">`;
            });

            let totalBadges = `
                <span class="badge bg-info">PCS : <span class="total-pcs">0</span></span>
                <span class="badge bg-info">KG : <span class="total-berat">0</span></span>
            `;
            cfg.extraFields.forEach(function(f) {
                totalBadges +=
                    `<span class="badge bg-secondary">${cfg.labels[f]} : <span class="total-${f}">0</span></span>`;
            });

            return `
            <div class="produk-panel" data-id="${data.id}" data-tipe="${tipe}"
            data-reject="${data.is_reject ? 1 : 0}" data-hasil="${data.ind_hasil_id ?? ''}"
            data-bahan="${data.ind_bahan_id ?? ''}" data-keterangan="${esc(data.keterangan)}">
                <div class="card card-outline card-primary">
                    <div class="card-body">

                        <div class="d-flex justify-content-between mb-2">
                            <h6>${namaLabel}</h6>
                            <div>
                                @if ($parting->isOwner())
                                <a class="editItem me-2 text-info" title="Edit">
                                    <i class="fa fa-pen"></i>
                                </a>
                                <a class="hapusItem text-danger" title="Hapus">
                                    <i class="fa fa-trash"></i>
                                </a>
                                @endif
                            </div>
                        </div>

                        <div class="form-inline-box">
                            <input type="number" class="form-control pcs" placeholder="PCS" min="0">
                            <input type="number" step="0.01" class="form-control berat" placeholder="Berat" min="0">
                            ${extraInputs}

                            @if ($parting->isOwner())
                            <button class="btn btn-primary btn-sm simpan">
                                <i class="fa fa-save"></i> Simpan
                            </button>
                            @endif

                            <div class="total-inline">
                                ${totalBadges}
                            </div>
                        </div>

                        <div class="table-wrapper"></div>

                    </div>
                </div>
            </div>
            `;
        }

        function tambahRow(tipe, panel_id, data) {
            let cfg = config[tipe];
            let panel = $(`.produk-panel[data-id=${panel_id}][data-tipe=${tipe}]`);
            let wrapper = panel.find('.table-wrapper');

            let warnaClass = (cfg.pakaiWarna && data.warna) ? `tr-${data.warna}` : '';

            let totalRows = wrapper.find('tr.data-row').length;

            if (totalRows % 10 === 0) {
                let extraHeaders = '';
                cfg.extraFields.forEach(function(f) {
                    extraHeaders += `<th>${cfg.labels[f]}</th>`;
                });

                let table = `
        <div class="mini-table">
            <table class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>PCS</th>
                        <th>Berat</th>
                        ${extraHeaders}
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

            let extraCells = '';
            cfg.extraFields.forEach(function(f) {
                extraCells += `<td class="${f}">${data[f] ?? ''}</td>`;
            });

            let dataAttrs = `data-id="${data.id}" data-pcs="${data.pcs}" data-berat="${data.berat}"`;
            cfg.extraFields.forEach(function(f) {
                dataAttrs += ` data-${f}="${data[f] ?? ''}"`;
            });

            let tombolWarna = cfg.pakaiWarna ? `
        <a class="pilihWarnaBtn text-info ms-1">
            <i class="fa fa-palette"></i>
        </a>` : '';

            let row = `
    <tr class="data-row ${warnaClass}" ${dataAttrs}>
        <td>${data.urutan}</td>
        <td class="pcs">${data.pcs ?? ''}</td>
        <td class="berat">${data.berat ?? ''}</td>
        ${extraCells}
        <td>
            @if ($parting->isOwner())
                <a class="updateTimbangan text-info">
                    <i class="fa fa-pen"></i>
                </a>
                <a class="hapusTimbangan text-danger ms-1">
                    <i class="fa fa-trash"></i>
                </a>
                ${tombolWarna}
            @endif
        </td>
    </tr>
    `;

            lastTable.find('tbody').append(row);
            hitungTotal(panel, tipe);
        }

        function rapikanTable(panel, tipe) {
            let semuaData = [];

            panel.find('tr.data-row').each(function() {
                let row = $(this);
                let item = {
                    id: row.data('id'),
                    pcs: row.data('pcs'),
                    berat: row.data('berat'),
                    warna: getWarnaClass(row)
                };

                config[tipe].extraFields.forEach(function(f) {
                    item[f] = row.data(f);
                });

                semuaData.push(item);
            });

            panel.find('.table-wrapper').html('');

            semuaData.forEach(function(item, index) {
                item.urutan = index + 1;
                tambahRow(tipe, panel.data('id'), item);
            });
        }

        function hitungTotal(panel, tipe) {
            let cfg = config[tipe];

            let totalPcs = 0;
            let totalBerat = 0;
            let totalExtra = {};
            cfg.extraFields.forEach(f => totalExtra[f] = 0);

            panel.find('tbody tr').each(function() {
                totalPcs += parseInt($(this).find('.pcs').text()) || 0;
                totalBerat += parseFloat($(this).find('.berat').text()) || 0;

                cfg.extraFields.forEach(function(f) {
                    totalExtra[f] += parseFloat($(this).find('.' + f).text()) || 0;
                });
            });

            panel.find('.total-pcs').text(totalPcs);
            panel.find('.total-berat').text(totalBerat.toFixed(2));

            cfg.extraFields.forEach(function(f) {
                panel.find('.total-' + f).text(totalExtra[f].toFixed(2));
            });
        }

        function initSelect2() {
            $('.select2').select2({
                width: '100%'
            });
        }

        $(document).ready(function() {
            initSelect2();
            loadData('bahan');
            loadData('hasil');
        });

        // ===== TAMBAH ITEM (panel baru) =====

        $('#tambahBahan').click(function() {
            let optionBahan = '';
            bahanList.forEach(b => optionBahan += `<option value="${b.id}">${b.nama_bahan}</option>`);

            let html = `
            <div class="produk-panel" data-tipe="bahan">
                <div class="card card-outline card-primary">
                    <div class="card-body">
                        <div class="mb-2">
                            <select class="form-control pilihBahan select2">
                                <option value="">Pilih Bahan</option>
                                ${optionBahan}
                            </select>
                        </div>
                        <div class="mb-2">
                            <input type="text" class="form-control keterangan" placeholder="Keterangan (opsional)" maxlength="255" style="width:100%!important">
                        </div>
                        <button class="btn btn-primary btn-sm simpanItem">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
            `;

            $('#containerBahan').append(html);
            initSelect2();
        });

        $('#tambahHasil').click(function() {
            let optionHasil = '';
            hasilList.forEach(h => optionHasil += `<option value="${h.id}">${h.nama_hasil}</option>`);

            let html = `
                <div class="produk-panel" data-tipe="hasil">
                    <div class="card card-outline card-primary">
                        <div class="card-body">
                            <div class="mb-2">
                                <select class="form-control pilihHasil select2">
                                    <option value="">Pilih Hasil</option>
                                    ${optionHasil}
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="mb-0">
                                    <input type="checkbox" class="isReject"> Reject
                                </label>
                            </div>
                            <button class="btn btn-primary btn-sm simpanItem">
                                <i class="fa fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
                `;

            $('#containerHasil').append(html);
            initSelect2();
        });

        $(document).on('click', '.simpanItem', function() {
            let btn = $(this);
            if (btn.data('loading')) return;
            btn.data('loading', true);

            let panel = btn.closest('.produk-panel');
            let tipe = panel.data('tipe');
            let cfg = config[tipe];

            let payload = {
                _token: "{{ csrf_token() }}",
                parting_id: parting_id
            };

            if (tipe === 'bahan') {
                payload.ind_bahan_id = panel.find('.pilihBahan').val();
                payload.keterangan = panel.find('.keterangan').val();
            } else {
                payload.ind_hasil_id = panel.find('.pilihHasil').val();
                payload.is_reject = panel.find('.isReject').is(':checked') ? 1 : 0;
            }
            btn.prop('disabled', true).text('Loading...');

            $.post(cfg.endpointAddItem, payload)
                .done(function() {
                    loadData(tipe);
                })
                .always(function() {
                    btn.prop('disabled', false).html('<i class="fa fa-plus"></i>');
                    btn.data('loading', false);
                });
        });

        // ===== SIMPAN TIMBANGAN =====

        $(document).on('click', '.simpan', function() {
            let btn = $(this);
            if (btn.data('loading')) return;
            btn.data('loading', true);

            let panel = btn.closest('.produk-panel');
            let tipe = panel.data('tipe');
            let cfg = config[tipe];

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

            let payload = {
                _token: "{{ csrf_token() }}",
                pcs: pcs,
                berat: berat,
            };

            if (tipe === 'bahan') {
                payload.parting_bahan_id = itemId;
            } else {
                payload.parting_hasil_id = itemId;
            }

            btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

            $.ajax({
                url: cfg.endpointTimbangan,
                method: 'POST',
                data: payload,

                success: function(res) {
                    tambahRow(tipe, itemId, res.data);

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
                let btn = panel.find('.simpan');

                if (btn.data('loading')) return;
                btn.click();
            }
        });

        // ===== EDIT / HAPUS ITEM =====

        $(document).on('click', '.editItem', function() {
            let panel = $(this).closest('.produk-panel');
            let tipe = panel.data('tipe');
            let cfg = config[tipe];
            let id = panel.data('id');

            let html = '';

            if (tipe === 'bahan') {
                let optionBahan = '';
                bahanList.forEach(b => optionBahan += `<option value="${b.id}">${b.nama_bahan}</option>`);

                html = `
                <div class="mb-2">
                    <select id="edit_bahan" class="form-control">${optionBahan}</select>
                </div>
                <div class="mb-2">
                    <input type="text" id="edit_keterangan" class="form-control" placeholder="Keterangan (opsional)" maxlength="255">
                </div>
                `;
            } else {
                let optionHasil = '';
                hasilList.forEach(h => optionHasil += `<option value="${h.id}">${h.nama_hasil}</option>`);

                html = `
                    <div class="mb-2">
                        <select id="edit_hasil" class="form-control">${optionHasil}</select>
                    </div>
                    <div class="mb-2">
                        <label class="mb-0">
                            <input type="checkbox" id="edit_reject" ${panel.data('reject') == 1 ? 'checked' : ''}> Reject
                        </label>
                    </div>
                    `;
            }

            Swal.fire({
                title: 'Edit Item',
                html: html,
                showCancelButton: true,
                confirmButtonText: 'Update',
                icon: 'warning',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                cancelButtonText: 'Batal',

                didOpen: () => {
                    if (tipe === 'hasil') {
                        $('#edit_hasil').val(panel.data('hasil'));
                    } else {
                        $('#edit_bahan').val(panel.data('bahan'));
                        $('#edit_keterangan').val(panel.attr('data-keterangan'));
                    }
                },

                preConfirm: () => {
                    if (tipe === 'bahan') {
                        return {
                            ind_bahan_id: $('#edit_bahan').val(),
                            keterangan: $('#edit_keterangan').val()
                        };
                    }
                    return {
                        ind_hasil_id: $('#edit_hasil').val(),
                        is_reject: $('#edit_reject').is(':checked') ? 1 : 0
                    };
                }

            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: cfg.endpointItemBase + id,
                        type: 'PUT',
                        data: Object.assign({
                            _token: "{{ csrf_token() }}"
                        }, result.value),
                        success: function() {
                            loadData(tipe);
                        }
                    });
                }
            });
        });

        $(document).on('click', '.hapusItem', function() {
            let panel = $(this).closest('.produk-panel');
            let tipe = panel.data('tipe');
            let cfg = config[tipe];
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
                        url: cfg.endpointItemBase + id,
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

        // ===== EDIT / HAPUS TIMBANGAN =====

        $(document).on('click', '.updateTimbangan', function() {
            let tr = $(this).closest('tr');
            let panel = tr.closest('.produk-panel');
            let tipe = panel.data('tipe');
            let cfg = config[tipe];

            let id = tr.data('id');
            let pcs = tr.data('pcs');
            let berat = tr.data('berat');

            let extraInputsHtml = '';
            cfg.extraFields.forEach(function(f) {
                extraInputsHtml +=
                    `<input id="edit_${f}" class="swal2-input" type="number" step="0.01" min="0" value="${tr.data(f) ?? ''}" placeholder="${cfg.labels[f]}">`;
            });

            Swal.fire({
                title: 'Edit Timbangan',
                html: `
                <input id="edit_pcs" class="swal2-input" type="number" min="0" value="${pcs}" placeholder="PCS">
                <input id="edit_berat" class="swal2-input" type="number" step="0.01" min="0" value="${berat}" placeholder="Berat">
                ${extraInputsHtml}
                `,
                showCancelButton: true,
                confirmButtonText: 'Update',
                icon: 'warning',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
            }).then((result) => {
                if (result.isConfirmed) {
                    let payload = {
                        _token: "{{ csrf_token() }}",
                        pcs: $('#edit_pcs').val(),
                        berat: $('#edit_berat').val(),
                    };

                    cfg.extraFields.forEach(function(f) {
                        payload[f] = $('#edit_' + f).val();
                    });

                    $.ajax({
                        url: cfg.endpointTimbanganBase + id,
                        type: 'PUT',
                        data: payload,

                        success: function() {
                            tr.find('.pcs').text(payload.pcs);
                            tr.find('.berat').text(payload.berat);
                            tr.attr('data-pcs', payload.pcs);
                            tr.attr('data-berat', payload.berat);

                            cfg.extraFields.forEach(function(f) {
                                tr.find('.' + f).text(payload[f]);
                                tr.attr('data-' + f, payload[f]);
                            });

                            hitungTotal(panel, tipe);
                        }
                    });
                }
            });
        });

        $(document).on('click', '.hapusTimbangan', function() {
            let tr = $(this).closest('tr');
            let panel = tr.closest('.produk-panel');
            let tipe = panel.data('tipe');
            let cfg = config[tipe];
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
                        url: cfg.endpointTimbanganBase + id,
                        type: 'DELETE',
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function() {
                            tr.remove();
                            rapikanTable(panel, tipe);
                            hitungTotal(panel, tipe);
                        }
                    });
                }
            });
        });

        // ===== PILIH WARNA =====
        const WARNA_LIST = ['merah', 'hijau', 'kuning', 'biru', 'ungu', 'abu', 'orange', 'coklat'];
        const WARNA_CLASSES = WARNA_LIST.map(w => 'tr-' + w).join(' ');

        function getWarnaClass(row) {
            for (let warna of WARNA_LIST) {
                if (row.hasClass('tr-' + warna)) {
                    return warna;
                }
            }
            return '';
        }

        function simpanWarna(tipe, id, warna) {
            $.ajax({
                url: config[tipe].endpointWarna + id,
                method: 'POST',
                data: {
                    warna: warna, // '' untuk reset
                    _token: "{{ csrf_token() }}"
                },
                error: function() {
                    Swal.fire('Error', 'Gagal menyimpan warna', 'warning');
                }
            });
        }

        $(document).on('click', '.pilihWarnaBtn', function() {
            let row = $(this).closest('tr');
            let panel = row.closest('.produk-panel');
            let tipe = panel.data('tipe');
            let id = row.data('id');

            Swal.fire({
                title: 'Pilih Warna',
                icon: 'info',
                html: `
            <div class="warna-container">
                <button class="btn-warna" data-warna="merah"  style="background:#dc3545;width:50px;height:50px;border:none;"></button>
                <button class="btn-warna" data-warna="hijau"  style="background:#28a745;width:50px;height:50px;border:none;"></button>
                <button class="btn-warna" data-warna="kuning" style="background:#ffc107;width:50px;height:50px;border:none;"></button>
                <button class="btn-warna" data-warna="biru"   style="background:#17a2b8;width:50px;height:50px;border:none;"></button>
                
            </div>
            <button id="resetWarna" class="btn btn-secondary btn-sm mt-3">Reset</button>
        `,
                showConfirmButton: false,
                didOpen: () => {
                    $('.btn-warna').on('click', function() {
                        let warna = $(this).data('warna');

                        row.removeClass(WARNA_CLASSES).addClass(`tr-${warna}`);
                        simpanWarna(tipe, id, warna);

                        Swal.close();
                    });

                    $('#resetWarna').on('click', function() {
                        row.removeClass(WARNA_CLASSES);
                        simpanWarna(tipe, id, '');

                        Swal.close();
                    });
                }
            });
        });

        // ===== REKAP =====

        $('#btnRekap').click(function() {
            $.get('/parting/rekap/' + parting_id, function(res) {

                // ===== BAHAN =====
                let htmlBahan = '';
                res.bahan.forEach(function(item, i) {
                    htmlBahan += `
            <tr>
                <td width="20">${i + 1}</td>
                <td>${item.nama_bahan}</td>
                <td>${esc(item.keterangan) || '-'}</td>
                <td>${item.total_pcs ?? 0}</td>
                <td>${parseFloat(item.total_berat ?? 0).toFixed(2)}</td>
            </tr>
            `;
                });

                htmlBahan += `
                <tr class="font-weight-bold bg-light">
                    <td colspan="3" class="text-right">TOTAL</td>
                    <td>${res.total_bahan.pcs}</td>
                    <td>${parseFloat(res.total_bahan.berat).toFixed(2)}</td>
                </tr>
                `;
                $('#tableRekapBahan').html(htmlBahan);

                // ===== HASIL =====
                let htmlHasil = '';
                res.hasil.forEach(function(item, i) {
                    htmlHasil += `
            <tr>
                <td width="20">${i + 1}</td>
                <td>${item.nama_hasil}</td>
                <td>${item.total_pcs ?? 0}</td>
                <td>${parseFloat(item.total_berat ?? 0).toFixed(2)}</td>
            </tr>
            `;
                });

                htmlHasil += `
        <tr class="font-weight-bold bg-light">
            <td colspan="2" class="text-right">TOTAL</td>
            <td>${res.total_hasil.pcs}</td>
            <td>${parseFloat(res.total_hasil.berat).toFixed(2)}</td>
        </tr>
        `;
                $('#tableRekapHasil').html(htmlHasil);

                $('#modalRekap').modal('show');
            }).fail(function(xhr) {
                console.error(xhr.status, xhr.responseText);
                Swal.fire('Error', 'Gagal memuat rekap (' + xhr.status + ')', 'warning');
            });
        });

        // ===== KLORIN =====
        $('#chkKlorin').on('change', function() {
            let chk = $(this);
            let nilai = chk.is(':checked') ? 1 : 0;

            chk.prop('disabled', true);

            $.ajax({
                url: '/parting/' + parting_id + '/klorin',
                type: 'PUT',
                data: {
                    _token: "{{ csrf_token() }}",
                    klorin: nilai
                },
                success: function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Klorin: ' + (nilai ? 'Ya' : 'Tidak'),
                        showConfirmButton: false,
                        timer: 800
                    });
                },
                error: function() {
                    chk.prop('checked', !nilai); // kembalikan kalau gagal
                    Swal.fire('Error', 'Gagal menyimpan klorin', 'warning');
                },
                complete: function() {
                    chk.prop('disabled', false);
                }
            });
        });
    </script>
@endpush
