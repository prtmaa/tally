@extends('layouts.master')

@section('tittle')
    Tally Bahan
@endsection

@section('info')
    <div class="mt-2">
        Tanggal : {{ formatTanggalIndo($tanggalBahan->tanggal) }}
        {{-- </br>{{ $tanggalBahan->note }} --}}
    </div>
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('tanggalbahan.index') }}">Tanggal Bahan</a></li>
    <li class="breadcrumb-item active">Tally Bahan</li>
@endsection

@section('content')
    <style>
        .container-fluid,
        .produk-panel {
            font-size: 0.8rem;
            font-weight: 400;
        }

        /* judul produk */
        .produk-panel h6 {
            font-size: 14px;
            font-weight: 500;
            line-height: 1.3;
        }

        /* icon */
        .produk-panel .fa {
            font-size: 11px;
        }

        /* input */
        .produk-panel input {
            font-size: 12px;
            height: 28px;
        }

        /* tombol */
        .produk-panel .btn {
            font-size: 12px;
            height: 28px;
        }

        /* badge total */
        .badge {
            font-size: 11px;
            font-weight: 500;
            padding: 5px 8px;
        }

        /* tabel */
        .produk-panel table {
            font-size: 11px;
            margin-bottom: 0;
        }

        .produk-panel table th {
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

        /* kolom no */
        .produk-panel table th:first-child,
        .produk-panel table td:first-child {
            width: 40px;
            min-width: 40px;
            max-width: 40px;
            font-size: 11px;
            padding: 3px 4px;
        }

        /* kolom opsi */
        .produk-panel table th:last-child,
        .produk-panel table td:last-child {
            width: 70px;
            min-width: 70px;
            max-width: 70px;
            font-size: 11px;
            padding: 2px 4px;
        }

        /* angka */
        .produk-panel td.pcs,
        .produk-panel td.berat {
            font-weight: 500;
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

        /* warna icon opsi */
        .produk-panel td:last-child a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none !important;
            margin: 0;
            padding: 0;
            line-height: 1;
        }

        /* icon normal */
        .produk-panel td:last-child a i {
            color: #17a2b8 !important;
            font-size: 12px;
        }

        /* icon hapus */
        .produk-panel td:last-child a.text-danger i {
            color: #dc3545 !important;
        }

        /* warna row */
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

        .tr-ungu {
            background-color: #d6c2f0;
        }

        .tr-abu {
            background-color: #d3d6d8;
        }

        .tr-orange {
            background-color: #ffd8a8;
        }

        .tr-coklat {
            background-color: #d2b48c;
        }

        .swal2-popup .form-control {
            width: 100% !important;
            max-width: 300px;
            /* atur sesuai selera */
            margin: 0 auto 10px auto;
            /* biar center */
            display: block;
        }

        .simbol-bahan2 {
            font-weight: 700;
            color: #dc3545;
            margin-left: 2px;
        }
    </style>

    <div class="container-fluid">

        <div class="card">
            <div class="card-header">
                <div class="row">

                    <div class="col-md-1">
                        <input type="number" class="form-control pcs" min="0" placeholder="PCS">
                    </div>

                    <div class="col-md-1">
                        <input type="number" step="0.01" min="0" class="form-control berat" placeholder="Berat">
                    </div>

                    <div class="col-md-2">
                        <select class="form-control bahanid">
                            @foreach ($bahans as $bahan)
                                <option value="{{ $bahan->id }}">{{ $bahan->nama }} - {{ $bahan->kode }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <select class="form-control bahan2id">
                            @foreach ($bahan2s as $b2)
                                <option value="{{ $b2->id }}">{{ $b2->nama }} - {{ $b2->kode }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <div class="btn-group">
                            <button class="btn btn-primary btn-sm simpan">
                                <i class="fa fa-save"></i> Simpan
                            </button>

                            <button class="btn btn-info btn-sm" id="btnRekap" data-id="{{ $tanggalBahan->id }}">
                                <i class="fa fa-clipboard-list"></i> Rekap
                            </button>

                            <a href="{{ route('timbanganbahan.export', $tanggalBahan->id) }}"
                                class="btn btn-success btn-sm">
                                <i class="fa fa-file-excel"></i> Excel
                            </a>
                        </div>
                    </div>

                    <div class="col-md-3 text-end">
                        <span class="badge bg-info">
                            Total Pcs : <span class="total-pcs">0</span>
                        </span>

                        <span class="badge bg-info">
                            Total Kg : <span class="total-berat">0.00</span>
                        </span>
                    </div>

                </div>
            </div>

            <div class="card-body">
                <div id="containerTable" class="d-flex flex-wrap gap-3"></div>
            </div>
        </div>

    </div>
    @include('timbanganbahan.rekap')
@endsection

@push('js')
    <script>
        let tanggal_bahan_id = {{ $tanggalBahan->id }};

        function loadData() {
            $.get('/timbangan-bahan/load/' + tanggal_bahan_id, function(res) {

                let html = '';
                let totalPcs = 0;
                let totalBerat = 0;
                let chunkSize = 10;

                for (let i = 0; i < res.length; i += chunkSize) {
                    let chunk = res.slice(i, i + chunkSize);
                    let rows = '';

                    chunk.forEach(function(item) {

                        totalPcs += parseInt(item.pcs) || 0;
                        totalBerat += parseFloat(item.berat) || 0;

                        let warnaClass = item.bahan && item.bahan.kode ?
                            `tr-${item.bahan.kode}` :
                            '';

                        // simbol teks dari bahan2 (misal * atau #)
                        let simbol2 = (item.bahan2 && item.bahan2.kode) ?
                            `<span class="simbol-bahan2" title="${item.bahan2.nama}">${item.bahan2.kode}</span>` :
                            '';

                        rows += `
                            <tr
                                class="${warnaClass}"
                                data-id="${item.id}"
                                data-bahan-id="${item.bahan_id}"
                                data-bahan2-id="${item.bahan2_id ?? ''}"
                            >
                                <td>${item.urutan}${simbol2}</td>
                                <td class="pcs">${item.pcs ?? 0}</td>
                                <td class="berat">${parseFloat(item.berat ?? 0).toFixed(2)}</td>
                                <td>
                                    <a href="javascript:void(0)" class="edit text-info">
                                        <i class="fa fa-pen"></i>
                                    </a>
                                    <a href="javascript:void(0)" class="hapus text-danger">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        `;
                    });

                    html += `
                <div class="produk-panel">

                    <div class="card">
                        <div class="card-body">

                            <table class="table table-sm table-bordered mt-1">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>PCS</th>
                                        <th>Berat</th>
                                        <th>Opsi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    ${rows}
                                </tbody>
                            </table>

                        </div>
                    </div>

                </div>
            `;
                }

                $('#containerTable').html(html);
                $('.total-pcs').text(totalPcs);
                $('.total-berat').text(totalBerat.toFixed(2));

            });
        }


        $(document).on('click', '.simpan', function() {

            let btn = $(this);
            if (btn.data('loading')) return;
            btn.data('loading', true);

            let pcs = $('.pcs').val();
            let berat = $('.berat').val();
            let bahan_id = $('.bahanid').val();
            let bahan2_id = $('.bahan2id').val(); // boleh kosong

            if (pcs === '' || berat === '' || bahan_id === '') {
                Swal.fire({
                    icon: 'info',
                    title: 'Error',
                    text: 'PCS, Berat, dan Bahan wajib diisi',
                    confirmButtonColor: '#3085d6',
                });
                btn.data('loading', false);
                return;
            }

            btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');

            $.ajax({
                url: '/timbangan-bahan',
                method: 'POST',
                timeout: 30000,
                data: {
                    _token: "{{ csrf_token() }}",
                    tanggal_bahan_id: tanggal_bahan_id,
                    pcs: pcs,
                    berat: berat,
                    bahan_id: bahan_id,
                    bahan2_id: bahan2_id
                },
                success: function() {
                    $('.berat').val('').focus();
                    loadData();
                },
                error: function(xhr, status) {
                    if (status === 'timeout') {
                        Swal.fire('Timeout', 'Koneksi lambat, coba lagi', 'warning');
                    } else {
                        Swal.fire('Error', 'Gagal simpan data', 'warning');
                    }
                },
                complete: function() {
                    btn.prop('disabled', false).html('<i class="fa fa-save"></i> Simpan');
                    btn.data('loading', false);
                }
            });
        });

        let bahanList = @json($bahans);
        let bahan2List = @json($bahan2s);

        $(document).on('click', '.edit', function() {

            let tr = $(this).closest('tr');
            let id = tr.data('id');
            let bahan_id = tr.data('bahan-id');
            let bahan2_id = tr.data('bahan2-id');

            let pcs = tr.find('.pcs').text().trim();
            let berat = tr.find('.berat').text().trim();

            let bahanOption = '';
            bahanList.forEach(function(b) {
                let selected = b.id == bahan_id ? 'selected' : '';
                bahanOption += `<option value="${b.id}" ${selected}>${b.nama} - ${b.kode}</option>`;
            });

            let bahan2Option = '';
            bahan2List.forEach(function(b) {
                let selected2 = b.id == bahan2_id ? 'selected' : '';
                bahan2Option += `<option value="${b.id}" ${selected2}>${b.nama} - ${b.kode}</option>`;
            });

            Swal.fire({
                title: 'Edit Timbangan Bahan',
                icon: 'info',
                html: `
            <div style="width:100%; padding:0 1em; box-sizing:border-box;">
                <select id="edit_bahan" class="form-control mt-2 mb-2">${bahanOption}</select>
                <select id="edit_bahan2" class="form-control mb-2">${bahan2Option}</select>

                <input id="edit_pcs" class="form-control" type="number" value="${pcs}" placeholder="PCS">
                <input id="edit_berat" class="form-control" type="number" step="0.01" value="${berat}" placeholder="Berat">
            </div>
        `,
                showCancelButton: true,
                confirmButtonText: 'Update',
                confirmButtonColor: '#3085d6'
            }).then((result) => {

                if (result.isConfirmed) {

                    $.ajax({
                        url: '/timbangan-bahan/' + id,
                        type: 'PUT',
                        data: {
                            _token: "{{ csrf_token() }}",
                            bahan_id: $('#edit_bahan').val(),
                            bahan2_id: $('#edit_bahan2').val(),
                            pcs: $('#edit_pcs').val(),
                            berat: $('#edit_berat').val()
                        },
                        success: function(res) {

                            tr.attr('data-bahan-id', res.data.bahan_id);
                            tr.attr('data-bahan2-id', res.data.bahan2_id ?? '');

                            tr.removeClass(
                                'tr-merah tr-hijau tr-kuning tr-biru tr-ungu tr-abu tr-orange tr-coklat tr-putih'
                            );
                            let warnaBaru = res.kode ? res.kode.toLowerCase() : 'putih';
                            tr.addClass('tr-' + warnaBaru);

                            loadData(); // simbol bahan2 ikut ter-refresh dari sini

                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: 'Data berhasil diupdate',
                                timer: 1500,
                                showConfirmButton: false
                            });
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Error',
                                text: 'Gagal update data'
                            });
                        }
                    });
                }
            });
        });

        $(document).on('click', '.hapus', function() {

            let tr = $(this).closest('tr');
            let id = tr.data('id');

            Swal.fire({
                title: 'Hapus data?',
                icon: 'info',
                showCancelButton: true,
                confirmButtonText: 'Hapus',
                confirmButtonColor: 'red',
            }).then((result) => {

                if (result.isConfirmed) {

                    $.ajax({
                        url: '/timbangan-bahan/' + id,
                        type: 'DELETE',
                        data: {
                            _token: "{{ csrf_token() }}"
                        },

                        success: function() {
                            loadData();
                        }
                    });

                }
            });
        });

        $(document).on('keypress', '.pcs, .berat', function(e) {
            if (e.which == 13) {
                e.preventDefault();
                $('.simpan').click();
            }
        });

        $(document).ready(function() {
            loadData();
        });

        $('#btnRekap').click(function() {

            let id = $(this).data('id');

            $.get('/timbanganbahan/rekap/' + id, function(res) {

                // fungsi bantu supaya tidak duplikat kode untuk 2 tabel
                function renderRekap(data, tbodySelector, totalPcsSelector, totalBeratSelector) {

                    let html = '';
                    let totalPcs = 0;
                    let totalBerat = 0;

                    data.forEach(function(item, i) {

                        let pcs = item.total_pcs ?? 0;
                        let berat = item.total_berat ?? 0;

                        totalPcs += parseInt(pcs);
                        totalBerat += parseFloat(berat);

                        html += `
                    <tr>
                        <td>${i + 1}</td>
                        <td>${item.nama}</td>
                        <td>${pcs}</td>
                        <td>${parseFloat(berat).toFixed(2)}</td>
                    </tr>
                `;
                    });

                    if (data.length === 0) {
                        html = `<tr><td colspan="4" class="text-center">Tidak ada data</td></tr>`;
                    }

                    $(tbodySelector).html(html);
                    $(totalPcsSelector).text(totalPcs);
                    $(totalBeratSelector).text(totalBerat.toFixed(2));
                }

                renderRekap(res.dada, '#tableRekapDada', '#rekapTotalPcsDada', '#rekapTotalBeratDada');
                renderRekap(res.paha, '#tableRekapPaha', '#rekapTotalPcsPaha', '#rekapTotalBeratPaha');

                $('#modalRekap').modal('show');

            });

        });
    </script>
@endpush
