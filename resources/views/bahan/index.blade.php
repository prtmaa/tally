@extends('layouts.master')

@section('tittle')
    Data Item
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"> <a href="{{ url('/') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Data</li>
    <li class="breadcrumb-item active">Bahan</li>
@endsection

@section('content')
    <div class="container-fluid">

        <div class="row">

            <section class="col-lg-12 connectedSortable">

                <!-- ============================= -->
                <!-- TABEL BAHAN DADA -->
                <!-- ============================= -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex justify-content-between align-items-end">
                                    <h6 class="card-title">Bahan Dada</h6>
                                    <div class="btn-group float-end">
                                        <button onclick="addForm('{{ route('bahan.store') }}')"
                                            class="btn btn-primary btn-sm">
                                            <i class="fa fa-plus-circle"></i> Tambah Data
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body table-responsive">
                                <form action="" class="form-produk" method="post">
                                    @csrf
                                    <table class="table text-center table-bordered" id="table-bahan">
                                        <thead>
                                            <th style="width: 20px;">No</th>
                                            <th>Bahan</th>
                                            <th>Warna</th>
                                            <th style="width: 220px;">Aksi</th>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============================= -->
                <!-- TABEL BAHAN PAHA -->
                <!-- ============================= -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex justify-content-between align-items-end">
                                    <h6 class="card-title">Bahan Paha</h6>
                                    <div class="btn-group float-end">
                                        <button onclick="addForm2('{{ route('bahan2.store') }}')"
                                            class="btn btn-primary btn-sm">
                                            <i class="fa fa-plus-circle"></i> Tambah Data
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body table-responsive">
                                <form action="" class="form-produk" method="post">
                                    @csrf
                                    <table class="table text-center table-bordered" id="table-bahan2">
                                        <thead>
                                            <th style="width: 20px;">No</th>
                                            <th>Bahan</th>
                                            <th>Simbol</th>
                                            <th style="width: 220px;">Aksi</th>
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

        @include('bahan.form')
        @include('bahan.form2')
    @endsection

    @push('js')
        <script>
            let table, table2;

            $(function() {

                let dtLang = {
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
                };

                // ============================
                // DATATABLE BAHAN DADA
                // ============================
                table = $('#table-bahan').DataTable({
                    processing: true,
                    serverSide: true,
                    deferRender: true,
                    autoWidth: false,
                    responsive: true,
                    language: dtLang,
                    ajax: {
                        url: '{{ route('bahan.data') }}',
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            searchable: false
                        },
                        {
                            data: 'nama'
                        },
                        {
                            data: 'kode'
                        },
                        {
                            data: 'aksi',
                            searchable: false,
                            orderable: false
                        },
                    ]
                });

                // ============================
                // DATATABLE BAHAN PAHA
                // ============================
                table2 = $('#table-bahan2').DataTable({
                    processing: true,
                    serverSide: true,
                    deferRender: true,
                    autoWidth: false,
                    responsive: true,
                    language: dtLang,
                    ajax: {
                        url: '{{ route('bahan2.data') }}',
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            searchable: false
                        },
                        {
                            data: 'nama'
                        },
                        {
                            data: 'kode'
                        },
                        {
                            data: 'aksi',
                            searchable: false,
                            orderable: false
                        },
                    ]
                });

                // ============================
                // SUBMIT FORM BAHAN DADA
                // ============================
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
                                    icon: 'warning',
                                    title: 'Oops...',
                                    text: 'Data gagal disimpan',
                                    showConfirmButton: false,
                                    timer: 1500
                                })
                            });
                    }
                })

                // ============================
                // SUBMIT FORM BAHAN PAHA
                // ============================
                $('#modal-form2').validator().on('submit', function(e) {
                    if (!e.preventDefault()) {
                        $.ajax({
                                enctype: 'multipart/form-data',
                                url: $('#modal-form2 form').attr('action'),
                                type: $('#modal-form2 form').attr('method'),
                                data: new FormData($('#modal-form2 form')[0]),
                                async: false,
                                processData: false,
                                contentType: false
                            })
                            .done((response) => {
                                $('#modal-form2').modal('hide');
                                table2.ajax.reload();

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Data berhasil disimpan',
                                    showConfirmButton: false,
                                    timer: 1500
                                })
                            })
                            .fail((errors) => {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Oops...',
                                    text: 'Data gagal disimpan',
                                    showConfirmButton: false,
                                    timer: 1500
                                })
                            });
                    }
                })

            });

            // ================================================
            // FUNGSI UNTUK BAHAN DADA
            // ================================================
            function addForm(url) {
                $('#modal-form').modal({
                    backdrop: 'static',
                    keyboard: false
                }).modal('show');
                $('#modal-form .modal-title').text('Tambah Data Bahan Dada');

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
                $('#modal-form .modal-title').text('Edit Data Bahan Dada');
                $('#modal-form form')[0].reset();
                $('#modal-form form').attr('action', url);
                $('#modal-form [name=_method]').val('put');
                $('#modal-form [name=nama]').focus();

                $.get(url)
                    .done((response) => {
                        $('#modal-form [name=nama]').val(response.nama);
                        $('#modal-form [name=kode]').val(response.kode);
                    })
                    .fail((errors) => {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Oops...',
                            text: 'Data gagal ditampilkan',
                            showConfirmButton: false,
                            timer: 1500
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
                                    icon: 'warning',
                                    title: 'Oops...',
                                    text: 'Data gagal dihapus',
                                })
                            });
                    }
                })
            }

            // ================================================
            // FUNGSI UNTUK BAHAN PAHA
            // ================================================
            function addForm2(url) {
                $('#modal-form2').modal({
                    backdrop: 'static',
                    keyboard: false
                }).modal('show');
                $('#modal-form2 .modal-title').text('Tambah Data Bahan Paha');

                $('#modal-form2 form')[0].reset();
                $('#modal-form2 form').attr('action', url);
                $('#modal-form2 [name=_method]').val('post');
                $('#modal-form2 [name=nama]').focus();
            }

            function editForm2(url) {
                $('#modal-form2').modal({
                    backdrop: 'static',
                    keyboard: false
                }).modal('show');
                $('#modal-form2 .modal-title').text('Edit Data Bahan Paha');
                $('#modal-form2 form')[0].reset();
                $('#modal-form2 form').attr('action', url);
                $('#modal-form2 [name=_method]').val('put');
                $('#modal-form2 [name=nama]').focus();

                $.get(url)
                    .done((response) => {
                        $('#modal-form2 [name=nama]').val(response.nama);
                        $('#modal-form2 [name=kode]').val(response.kode);
                    })
                    .fail((errors) => {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Oops...',
                            text: 'Data gagal ditampilkan',
                            showConfirmButton: false,
                            timer: 1500
                        })
                    });
            }

            function deleteData2(url) {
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
                                table2.ajax.reload();
                                $('.alertdelete').fadeIn();

                                setTimeout(() => {
                                    $('.alertdelete').fadeOut();
                                }, 3000);
                            })
                            .fail((errors) => {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Oops...',
                                    text: 'Data gagal dihapus',
                                })
                            });
                    }
                })
            }
        </script>
    @endpush
