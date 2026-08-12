@extends('layouts.master')

@section('tittle')
    {{ formatTanggalIndo($tanggal->tanggal) }}
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ url('/') }}">Dashboard</a>
    </li>
    <li class="breadcrumb-item"><a href="{{ url('/tally') }}">Data</a></li>
    <li class="breadcrumb-item active">
        Rit
    </li>
@endsection

@section('content')
    <div class="container-fluid">

        <div class="row">

            <section class="col-lg-12 connectedSortable">

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="btn-group">
                                    <button onclick="addForm('{{ route('rit.store') }}')" class="btn btn-primary btn-sm">
                                        <i class="fa fa-plus-circle"></i> Tambah Data
                                    </button>

                                    <button class="btn btn-info btn-sm btnRekap" data-id="{{ $tanggal->id }}">
                                        <i class="fa fa-clipboard-list"></i> Rekap
                                    </button>

                                    <a href="{{ route('rit.exportRekapHarian', $tanggal->id) }}"
                                        class="btn btn-success btn-sm">
                                        <i class="fa fa-file-excel"></i> Excel
                                    </a>
                                </div>
                            </div>


                            <div class="card-body table-responsive">
                                <form action="" class="form-produk" method="post">
                                    @csrf
                                    <table class="table text-center table-bordered" id="tblrit">
                                        <thead>
                                            <tr>
                                                <th class="text-center" style="width:5%">No</th>
                                                <th class="text-center" style="width:80%">
                                                    Nomor Rit
                                                </th>
                                                <th class="text-center" style="width:15%">Aksi</th>
                                            </tr>

                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </form>
                            </div>

                        </div>

                    </div>

                </div>

            </section>
        </div>

        @include('rit.form')
        @include('rit.rekap')
    @endsection

    @push('js')
        <script>
            let table;
            $(function() {
                table = $('#tblrit').DataTable({
                    processing: true,
                    serverSide: true,
                    deferRender: true,
                    autoWidth: false,
                    responsive: true,
                    "language": {
                        "sProcessing": "Sedang memproses...",
                        "sLengthMenu": "Tampilkan _MENU_ entri",
                        "sZeroRecords": "Tidak ditemukan data yang sesuai",
                        "sInfo": "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                        "sInfoFiltered": "(disaring dari _MAX_ entri keseluruhan)",
                        "sInfoEmpty": "Menampilkan 0 sampai 0 dari 0 entri",
                        "sSearch": "Pencarian:",
                        "oPaginate": {
                            "sFirst": "Pertama",
                            "sPrevious": "Sebelumnya",
                            "sNext": "Selanjutnya",
                            "sLast": "Terakhir"
                        },
                    },
                    ajax: {
                        url: "{{ route('rit.data', $id) }}"
                    },

                    columns: [{
                            data: 'DT_RowIndex',
                            searchable: false
                        },
                        {
                            data: 'nomor_rit'
                        },
                        {
                            data: 'aksi',
                            "searchable": false,
                            "orderable": false
                        },
                    ]
                });



                $('#modal-form').validator().on('submit', function(e) {
                    if (!e.preventDefault()) {
                        $.ajax({
                                enctype: 'multipart/form-data',
                                url: $('#modal-form form').attr('action'),
                                type: $('#modal-form form').attr('method'),
                                data: new FormData($('#modal-form form')[0]),
                                async: false,
                                processData: false,
                                contentType: false
                            })
                            .done((response) => {
                                $('#modal-form').modal('hide');
                                table.ajax.reload();

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Data berhasil disimpan',
                                    showConfirmButton: false,
                                    timer: 1500
                                })
                            })
                            .fail((errors) => {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Oops...',
                                    text: 'Data gagal disimpan',
                                })
                            });
                    }
                })

            });

            function addForm(url) {
                $('#modal-form').modal({
                    backdrop: 'static',
                    keyboard: false
                }).modal('show');
                $('#modal-form .modal-title').text('Tambah Data');

                $('#modal-form form')[0].reset();
                $('#modal-form form').attr('action', url);
                $('#modal-form [name=_method]').val('post');
                $('#modal-form [name=nama]').focus();
            }

            function editForm(url) {
                $('#modal-form').modal({
                    backdrop: 'static',
                    keyboard: false
                }).modal('show');
                $('#modal-form .modal-title').text('Edit Data');
                $('#modal-form form')[0].reset();
                $('#modal-form form').attr('action', url);
                $('#modal-form [name=_method]').val('put');
                $('#modal-form [name=nomor_rit]').focus();

                $.get(url)
                    .done((response) => {
                        $('#modal-form [name=nomor_rit]').val(response.nomor_rit);
                    })
                    .fail((errors) => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Data gagal ditampilkan',
                        })
                    });
            }

            function deleteData(url) {
                Swal.fire({
                    title: 'Yakin?',
                    text: "Data akan dihapus",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    cancelButtonText: 'Batal',
                    confirmButtonText: 'Ya'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.post(url, {
                                '_token': $('[name=csrf-token]').attr('content'),
                                '_method': 'delete'
                            })
                            .done((response) => {
                                table.ajax.reload();
                                $('.alertdelete').fadeIn();

                                setTimeout(() => {
                                    $('.alertdelete').fadeOut();
                                }, 3000);
                            })
                            .fail((errors) => {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Oops...',
                                    text: 'Data gagal dihapus',
                                })
                            });
                    }
                })
            }

            $('.btnRekap').click(function() {

                let tanggal_id = $(this).data('id');

                $.get('/rekap-harian/' + tanggal_id, function(res) {

                    let thead = `
                                    <tr>
                                        <th rowspan="2">RIT</th>
                                `;

                    res.produk.forEach(function(p) {
                        thead += `
                                    <th colspan="2">${p.nama}</th>
                                `;
                    });

                    thead += `
                                <th colspan="2">TOTAL</th>
                                </tr>

                                <tr>
                            `;

                    res.produk.forEach(function() {
                        thead += `
                                    <th>Pcs</th>
                                    <th>Kg</th>
                                `;
                    });

                    thead += `
                                <th>Pcs</th>
                                <th>Kg</th>
                                </tr>
                            `;

                    $('#theadRekap').html(thead);

                    let tbody = '';

                    let grandPcs = [];
                    let grandKg = [];

                    res.produk.forEach(function() {
                        grandPcs.push(0);
                        grandKg.push(0);
                    });

                    let totalSemuaPcs = 0;
                    let totalSemuaKg = 0;

                    res.data.forEach(function(row) {

                        tbody += `
                                    <tr>
                                        <td>${row.rit}</td>
                                `;

                        row.items.forEach(function(item, index) {

                            grandPcs[index] += parseInt(item.pcs);
                            grandKg[index] += parseFloat(item.kg);

                            tbody += `
                                <td>${item.pcs}</td>
                                <td>${parseFloat(item.kg).toFixed(2)}</td>
                            `;
                        });

                        tbody += `
                                    <td>${row.total_pcs}</td>
                                    <td>${parseFloat(row.total_kg).toFixed(2)}</td>
                                </tr>
                                `;

                        totalSemuaPcs += row.total_pcs;
                        totalSemuaKg += parseFloat(row.total_kg);
                    });

                    $('#tbodyRekap').html(tbody);

                    let footer = `
                                <tr class="font-weight-bold bg-light">
                                    <th>TOTAL</th>
                                `;

                    res.produk.forEach(function(p, index) {

                        footer += `
                                    <th>${grandPcs[index]}</th>
                                    <th>${grandKg[index].toFixed(2)}</th>
                                `;

                    });

                    footer += `
                                <th>${totalSemuaPcs}</th>
                                <th>${totalSemuaKg.toFixed(2)}</th>
                            </tr>
                            `;

                    $('#tfootRekap').html(footer);

                    $('#modalRekap').modal('show');

                });

            });
        </script>
    @endpush
