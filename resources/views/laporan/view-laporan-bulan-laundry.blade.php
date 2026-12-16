@extends('layout.main')
@section('title', 'Laporan Laundry Bulanan')
@section('content')


    <div id="kt_app_content_container" class="app-container container-fluid">
        <div class="row gy-5 g-xl-8 pb-7 pt-7">
            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                <span class="card-label fw-bolder fs-3 text-dark mb-2 text-start">LAPORAN LAUNDRY</span>
                <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                    <li class="breadcrumb-item text-muted">
                        <a href="#" class="text-muted text-hover-primary">Home</a>
                    </li>
                    <li class="breadcrumb-item">
                        <span class="bullet bg-gray-400 w-5px h-2px"></span>
                    </li>
                    <li class="breadcrumb-item text-muted">Laundry</li>
                    <li class="breadcrumb-item">
                        <span class="bullet bg-gray-400 w-5px h-2px"></span>
                    </li>
                    <li class="breadcrumb-item text-muted">Data Laporan Laundry</li>
                </ul>
            </div>
        </div>
    </div>
    <hr>
    <div id="kt_app_content_container" class="app-container container-fluid">
        <h3>
            <span class="fw-bold text-dark fs-3">LAPORAN BULANAN</span>
        </h3>
        <hr>
        <div class="row g-9 mb-8">
            
            <!--begin::Col Old-->
            {{-- <div class="col-md-3 fv-row">
                <button class="btn  btn-danger mt-11 p-2 " onclick="CetakLaporanBulanLaundry()"><i
                        class="fas fa-file-pdf fs-2"></i></button>
                <button class="btn btn-success mt-11 p-2 " onclick="ExcelLaporanBulanLaundry()"><i
                        class="fas fa-file-excel fs-2"></i></button>
            </div> --}}
            <!--end::Col Old-->

            <div class="card-body pt-0">
                {{-- Filter Bulan (mm-yyyy) --}}
                <form method="GET" action="{{ route('laporan-bulan-laundry') }}" class="row g-3 align-items-end mb-6">
                    <div class="col-md-3">
                        <label for="bulan_laporan_laundry" class="form-label fw-semibold">Pilih Bulan &amp; Tahun</label>
                        <input type="text" class="form-control form-control-solid" id="bulan_laporan_laundry"
                            name="bulan_laporan_laundry" value="{{ $bulanTahunStr }}" placeholder="mm-yyyy" readonly />
                    </div>

                    <div class="col-md-9 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Tampilkan
                        </button>
                        <button type="button" class="btn btn-danger" onclick="CetakLaporanBulanLaundry()">
                            Cetak PDF
                        </button>
                        <button type="button" class="btn btn-success" onclick="ExcelLaporanBulanLaundry()">
                            Export Excel
                        </button>
                    </div>
                </form>

                {{-- Tabel Rekap Bulanan --}}
                @foreach ($laporanPerBulan as $blok)
                    <div class="mb-3">
                        <div class="fw-bold fs-6">PENGELOLAAN LINEN INSTALASI LAUNDRY (POTONG)</div>
                        <div class="fw-bold fs-6">RSJD Dr RM SOEDJARWADI PROVINSI JAWA TENGAH</div>
                        <div class="fw-semibold text-muted">BULAN {{ $blok['nama_bulan'] }} {{ $blok['tahun'] }}</div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle fs-7">
                            <thead class="table-light text-center fw-bold">
                                <tr>
                                    <th>NO</th>
                                    <th>BULAN</th>
                                    <th>JENIS LINEN</th>
                                    @foreach ($ruanganMap as $labelRuang => $keyRuang)
                                        <th>{{ $labelRuang }}</th>
                                    @endforeach
                                    <th>&Sigma; Masuk</th>
                                    <th>&Sigma; Kirim</th>
                                    <th>SELISIH</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($blok['rows'] as $idx => $row)
                                    <tr>
                                        <td class="text-center">{{ $idx === 0 ? 1 : '' }}</td>
                                        <td class="text-center fw-semibold">{{ $idx === 0 ? $blok['nama_bulan'] : '' }}</td>
                                        <td class="fw-semibold">{{ $row['jenis_linen'] }}</td>
                                        @foreach ($ruanganMap as $labelRuang => $keyRuang)
                                            <td class="text-end">{{ $row[$keyRuang] ?? 0 }}</td>
                                        @endforeach
                                        <td class="text-end fw-semibold">{{ $row['jml_masuk'] }}</td>
                                        <td class="text-end fw-semibold">{{ $row['jml_kirim'] }}</td>
                                        <td class="text-end fw-semibold">{{ $row['selisih'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="fw-bold table-secondary">
                                    <td></td>
                                    <td></td>
                                    <td>SUB JUMLAH</td>
                                    @foreach ($ruanganMap as $labelRuang => $keyRuang)
                                        <td class="text-end">{{ $blok['sub_jumlah'][$keyRuang] ?? 0 }}</td>
                                    @endforeach
                                    <td class="text-end">{{ $blok['sub_jumlah']['jml_masuk'] }}</td>
                                    <td class="text-end">{{ $blok['sub_jumlah']['jml_kirim'] }}</td>
                                    <td class="text-end">{{ $blok['sub_jumlah']['selisih'] }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endforeach
            </div>


        </div>
    </div>

@endsection

@section('script-js')
    <script src="{{ App\Helpers\VersionJS::Auto('/assets/js/laporan/laporan-bulan-laundry.js') }}"></script>
@endsection
