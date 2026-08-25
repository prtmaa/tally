@extends('layouts.master')

@section('tittle')
    Pengiriman
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"> <a href="{{ url('/') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Pengiriman</li>
@endsection

@section('content')
    <style>
        .laporan {
            padding: 15px;
        }

        .grid-laporan {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        @media (max-width: 768px) {
            .grid-laporan {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {

            .laporan-table {
                font-size: 11px;
            }

            .tujuan-header {
                font-size: 12px;
            }

            .laporan-table th,
            .laporan-table td {
                padding: 4px;
            }
        }

        .tujuan-section {
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .1);
        }

        .tujuan-header {
            padding: 8px 12px;
            font-weight: 600;
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .tujuan-header .badge {
            font-size: 10px;
            font-weight: 600;
        }

        .laporan-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .laporan-table th {
            background: #f8f9fa;
            color: #495057;
            font-weight: 600;
            padding: 6px;
            border-bottom: 1px solid #dee2e6;
        }

        .laporan-table td {
            padding: 5px 6px;
            border-bottom: 1px solid #f1f1f1;
        }

        .laporan-table tbody tr:nth-child(even) {
            background: #fafafa;
        }

        .table-wrapper {
            padding: 10px 15px;
        }

        .laporan-table td:nth-child(2),
        .laporan-table td:nth-child(3),
        .laporan-table td:nth-child(4) {}

        .total-row {
            background: #e9ecef;
            font-weight: bold;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            .laporan {
                background: white;
                padding: 0;
            }
        }

        .row-hijau {
            background-color: #d4edda !important;
            color: #155724;
        }
    </style>
    <div class="card shadow-sm mb-3">
        <div class="card-body">

            <div class="row align-items-center">

                <div class="col-md-2">
                    <label class="mb-1 font-weight-bold">
                        Tanggal Produksi
                    </label>

                    <div class="input-group">
                        <input type="text" id="tanggal" class="form-control"
                            value="{{ request('tanggal', date('Y-m-d')) }}">

                        <div class="input-group-append">
                            <button id="btnFilter" class="btn btn-success">
                                <i class="fa fa-filter"></i>
                                Filter
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-md-10 text-md-right mt-3 mt-md-0">
                    <button id="btnFoto" class="btn btn-primary">
                        <i class="fa fa-image"></i>
                        Simpan
                    </button>
                </div>

            </div>

        </div>
    </div>

    <div class="card card-outline card-primary shadow-sm">

        <div class="card-body">
            <div class="laporan">

                <div class="text-center mb-4">
                    <h5 class="font-weight-bold mb-1">
                        KEKURANGAN FRESH
                    </h5>
                    <small class="text-muted">
                        {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
                    </small>
                </div>

                <div class="grid-laporan">

                    @foreach ($data as $namaTujuan => $items)
                        @php
                            $isClosed = $items->every(function ($item) {
                                return (bool) optional($item->tujuan)->close;
                            });
                        @endphp

                        <div class="tujuan-section">

                            <div class="tujuan-header">
                                <span>{{ $namaTujuan }}</span>

                                @if ($isClosed)
                                    <span class="badge badge-sm bg-danger">CLOSED</span>
                                @endif
                            </div>

                            <div class="table-wrapper">
                                <table class="laporan-table">

                                    <thead>
                                        <tr>
                                            <th style="width: 35%;">Produk</th>
                                            <th style="width: 18%;">Plan</th>
                                            <th style="width: 18%;">Realisasi</th>
                                            <th style="width: 19%;">Kurang</th>
                                            <th style="width: 10%">Pcs</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @php
                                            $totalPlan = 0;
                                            $totalRealisasi = 0;
                                            $totalKurang = 0;
                                            $totalPcs = 0;
                                        @endphp

                                        @foreach ($items as $item)
                                            @php
                                                $totalPlan += $item->plan;
                                                $totalRealisasi += $item->realisasi;
                                                $totalKurang += $item->kekurangan;
                                                $totalPcs += $item->pcs;
                                            @endphp

                                            <tr class="{{ $item->kekurangan < 10 ? 'row-hijau' : '' }}">
                                                <td>{{ $item->produk->nama_produk }}</td>
                                                <td>{{ number_format($item->plan, 0) }}</td>
                                                <td>{{ number_format($item->realisasi, 2) }}</td>
                                                <td>{{ number_format($item->kekurangan, 2) }}</td>
                                                <td>{{ number_format($item->pcs, 0) }}</td>
                                            </tr>
                                        @endforeach

                                    </tbody>

                                </table>
                            </div>

                        </div>
                    @endforeach

                </div>

            </div>
        </div>

    </div>
@endsection
@push('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        $('#btnFilter').click(function() {

            let tanggal = $('#tanggal').val();

            window.location.href =
                "{{ route('pengiriman.index') }}?tanggal=" + tanggal;

        });

        $('#btnFoto').click(function() {

            html2canvas(document.querySelector('.laporan'), {
                scale: 2
            }).then(canvas => {

                let link = document.createElement('a');
                link.download = 'laporan-pengiriman.jpg';
                link.href = canvas.toDataURL('image/jpeg', 1.0);
                link.click();

            });

        });

        flatpickr("#tanggal", {
            dateFormat: "Y-m-d",
            defaultDate: "{{ request('tanggal', date('Y-m-d')) }}",
            locale: "id",
            onReady: function(selectedDates, dateStr, instance) {
                instance.input.style.backgroundColor = "#fff";
                instance.input.style.color = "#000";
                instance.input.style.border = "1px solid #ced4da";
            }
        });
    </script>
@endpush
