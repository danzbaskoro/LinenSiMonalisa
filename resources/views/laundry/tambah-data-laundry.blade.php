@extends('layout.main')
@section('title', 'Laundry')
@section('content')



<div id="kt_app_content_container" class="app-container container-fluid">
    <div class="row gy-5 g-xl-8 pb-7 pt-7">
        <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
            <span class="card-label fw-bolder fs-3 text-dark mb-2 text-start">Laundry</span>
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
                <li class="breadcrumb-item text-muted">Tambah Data Laundry</li>
            </ul>
        </div>
    </div>
</div>
<div id="kt_app_content_container" class="app-container container-fluid">
    
        <div class="card-body">
            <div class="row g-9 mb-8">
                <!--begin::Col-->
                <div class="col-md-4 fv-row">
                    <label class=" fs-6 fw-semibold mb-2">Ruang</label>
                    <select class="form-select form-select-solid" id="idRuang" name="idRuang" data-control="select2" data-hide-search="true" data-placeholder="Pilih Ruangan" name="idRuang">
                       
                    </select>
                </div>
                <!--begin::Col-->
                <div class="col-md-4 fv-row">
                    <label class="fs-6 fw-semibold mb-2">User Penerimaan Unit</label>
                    <input class="form-control form-control-solid " placeholder="" type="text" id="petugas_unit" name="petugas_unit" />
                </div>
                <!--end::Col-->
                <!--begin::Col-->
                <div class="col-md-4 fv-row">
                    <label class="fs-6 fw-semibold mb-2">User Penerimaan Laundry</label>
                    <!--begin::Input-->
                   
                        <select class="form-select form-select-solid" id="petugas_laundry" name="petugas_laundry" data-control="select2" data-hide-search="true" data-placeholder="Pilih User" name="target_assign">
                        </select>
                    
                    <!--end::Input-->
                </div>
                <!--end::Col-->
                <!--end::Col-->
            </div>
            <div class="row g-9 mb-8">
                
                <!--begin::Col-->
                <div class="col-md-3 fv-row">
                    <label class="fs-6 fw-semibold mb-2">Tanggal Penyerahan Linen</label>
                    <!--begin::Input-->
                    <div class="position-relative d-flex align-items-center">
                        <!--begin::Icon-->
                        <i class="ki-outline ki-calendar-8 fs-2 position-absolute mx-4"></i>
                        <!--end::Icon-->
                        <!--begin::Datepicker-->
                        <input class="form-control form-control-solid ps-12" type="text" placeholder="Select a date" value="<?= date('Y-m-d') ?>" id="tanggal_penyerahan" name="tanggal_penyerahan" />
                        <!--end::Datepicker-->
                    </div>
                    <!--end::Input-->
                </div>
                <!--end::Col-->
                
                <!--begin::Col-->
                {{-- <div class="col-md-2 fv-row">
                    <label class="fs-6 fw-semibold mb-2">Tanggal Laundry</label>
                    <!--begin::Input-->
                    <div class="position-relative d-flex align-items-center">
                        <!--begin::Icon-->
                        <i class="ki-outline ki-calendar-8 fs-2 position-absolute mx-4"></i>
                        <!--end::Icon-->
                        <!--begin::Datepicker-->
                        <input class="form-control form-control-solid ps-12" type="text" placeholder="Select a date" value="<?= date('Y-m-d') ?>" id="tanggal_laundry" name="tanggal_laundry" />
                        <!--end::Datepicker-->
                    </div>
                    <!--end::Input-->
                </div> --}}
                {{-- <div class="col-md-1 fv-row">
                    <label class="fs-6 fw-semibold mb-2">Jam Laundry</label>
                    <!--begin::Input-->
                    <div class="position-relative d-flex align-items-center">
                        
                        <!--begin::Datepicker-->
                        <input class="form-control form-control-solid" type="text" placeholder="" value="<?= date('H:m') ?>" id="jam_laundry" name="jam_laundry" />
                        <!--end::Datepicker-->
                    </div>
                    <!--end::Input-->
                </div> --}}
                <!--end::Col-->
                
                <!--begin::Col-->
                <div class="col-md-3 fv-row">
                    <label class="fs-6 fw-semibold mb-2">Tanggal Pengembalian</label>
                    <!--begin::Input-->
                    <div class="position-relative d-flex align-items-center">
                        <!--begin::Icon-->
                        <i class="ki-outline ki-calendar-8 fs-2 position-absolute mx-4"></i>
                        <!--end::Icon-->
                        <!--begin::Datepicker-->
                        <input class="form-control form-control-solid ps-12" type="text" placeholder="Select a date" value="" id="tanggal_pengembalian_linen" name="tanggal_pengembalian_linen" />
                        <!--end::Datepicker-->
                    </div>
                    <!--end::Input-->
                </div>
                <!--end::Col-->
            </div>
            <!--end::Input group-->
            <!--begin::Input group-->
            <div class="row g-9 mb-8">
                <!--begin::Col-->
                <div class="col-md-3 fv-row">
                    <label class="fs-6 fw-semibold mb-2">Petugas Pencucian Linen</label>
                    <select class="form-select form-select-solid"  id="petugas_pencucian_linen" name="petugas_pencucian_linen" data-control="select2" data-hide-search="true" data-placeholder="Pilih User" >
                    </select>
                </div>
                <!--end::Col-->
                <!--begin::Col-->
                <div class="col-md-3 fv-row">
                    <label class="fs-6 fw-semibold mb-2">Petugas Packing Linen</label>
                    <!--begin::Input-->
                        <select class="form-select form-select-solid" id="petugas_packing_linen" name="petugas_packing_linen" data-control="select2" data-hide-search="true" data-placeholder="Pilih User" >
                        </select>
                    <!--end::Input-->
                </div>
                <!--end::Col-->
                {{-- <!--begin::Col-->
                <div class="col-md-3 fv-row">
                    <label class="fs-6 fw-semibold mb-2">Petugas Operator Linen</label>
                    <!--begin::Input-->
                        <select class="form-select form-select-solid" id="petugas_operator_linen" name="petugas_operator_linen" data-control="select2" data-hide-search="true" data-placeholder="Pilih User" >
                        </select>
                    <!--end::Input-->
                </div>
                <!--end::Col--> --}}
                <!--begin::Col-->
                <div class="col-md-3 fv-row">
                    <label class="fs-6 fw-semibold mb-2">Petugas Check Akhir Linen</label>
                    <!--begin::Input-->
                        <select class="form-select form-select-solid"  id="petugas_check_linen" name="petugas_check_linen" data-control="select2" data-hide-search="true" data-placeholder="Pilih User">
                        </select>
                    <!--end::Input-->
                </div>
                <!--end::Col-->
            </div>
            <!--end::Input group-->
            <!--begin::Input group-->
            <div class="row g-9 mb-8">
                <!--begin::Col-->
                <div class="col-md-6 fv-row">
                    <label class="fs-6 fw-semibold mb-2">Petugas Penerimaan dari Unit</label>
                    <input class="form-control form-control-solid " placeholder="" type="text" id="petugas_penerimaan_unit" name="petugas_penerimaan_unit" />
                </div>
                <!--end::Col-->
                <!--begin::Col-->
                <div class="col-md-6 fv-row">
                    <label class="fs-6 fw-semibold mb-2">Petugas Distribusi Laundry</label>
                    <!--begin::Input-->
                        <select class="form-select form-select-solid" id="petugas_distribusi_laundry" name="petugas_distribusi_laundry" data-control="select2" data-hide-search="true" data-placeholder="Pilih User" >
                        </select>
                    <!--end::Input-->
                </div>
                <!--end::Col-->
            </div>
            <div class="row g-9 mb-8">
                <!--begin::Col-->
                <div class="col-md-6 fv-row">
                    <label class="fs-6 fw-semibold mb-2">Catatan Petugas Laundry</label>
                    <textarea name="keterangan_petugas_laundry" id="keterangan_petugas_laundry" class="form-control form-control-solid " cols="10" rows="10"></textarea>
                </div>
            </div>
            <!--end::Input group-->
            <div class="separator d-flex flex-center mb-8"></div>
            <!--begin::Input group-->
            <div id="repeat_data_laundry">
                        <div data-repeater-list="repeat_data_laundry">
                            <div data-repeater-item>
                                <div class="row g-9 mb-8">
                                    <div class="col-md-1 text-center">
                                        <button class="btn btn-icon-danger btn-active-danger mt-8 p-2" data-repeater-delete
                                            type="button">
                                            <i class="fas fa-trash fs-2"></i>
                                        </button>
                                    </div>
                                    <!--begin::Col-->
                                    <div class="col-md-4 fv-row">
                                        <label class=" fs-6 fw-semibold mb-2">Jenis Linen</label>
                                        {{-- <select class="form-select form-select-solid ajuan_laundry" name="jenisLinenAjuan">
                                            <option ></option> <!-- Opsi kosong untuk placeholder --> --}}
                                        
                                        <!-- Hapus id="ajuan_laundry" -->
                                    <select class="form-select form-select-solid jenis-linen-select" name="jenisLinenData">
                                        <option ></option>
                                    </select>

                                        {{-- </select> --}}
                                    </div>
                                    <!--end::Col-->
                                    
                                    <!--begin::Col-->
                                    <div class="col-md-2 fv-row">
                                        <label class=" fs-6 fw-semibold mb-2">Jumlah </label>
                                        <!--begin::Input-->
                                        <div class="position-relative d-flex align-items-center">
                                            <!--begin::Datepicker-->
                                            <input class="form-control form-control-solid " type="text" placeholder=""
                                                name="jumlahBarangData" id="jumlahBarangData" />
                                            <!--end::Datepicker-->
                                        </div>
                                        <!--end::Input-->
                                    </div>
                                    <!--end::Col-->
                                    <!--begin::Col-->
                                    <div class="col-md-2 fv-row">
                                        <label class=" fs-6 fw-semibold mb-2">Berat (Kg)</label>
                                        <!--begin::Input-->
                                        <div class="position-relative d-flex align-items-center">

                                            <input class="form-control form-control-solid " type="text" placeholder=""
                                                name="beratBarangData" id="jumlahBeratData" />

                                        </div>
                                        <!--end::Input-->
                                    </div>
                                    <!--end::Col-->
                                </div>
                                <!--end::Input group-->
                            </div>
                        </div>

                        <div class="row g-9 mb-8">
                            <div class="col-md-3 fv-row">
                                <label class="fs-6 fw-semibold mb-2">Tambah Barang</label>
                                <!--begin::Input-->
                                <div class="position-relative d-flex align-items-center">

                                    <!--begin::Datepicker-->
                                    <button type="button" data-repeater-create class="btn btn-flex btn-primary">
                                        <i class="ki-outline ki-plus fs-2"></i>
                                    </button>
                                    <!--end::Datepicker-->
                                </div>
                                <!--end::Input-->
                            </div>
                        </div>
                    </div>
            <div class="separator d-flex flex-center mb-8"></div>
            <!--begin::Actions-->
            <div class="text-center">
               
                <button type="button" id="btn_simpan_data_laundry" class="btn btn-primary" >
                    <span class="indicator-label">Submit</span>
                    <span class="indicator-progress">Please wait... 
                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                </button>
            </div>

			
        </div>
    </div>
</div>


@endsection

@section('script-js')
<script src="{{ App\Helpers\VersionJS::Auto('/assets/plugins/custom/formrepeater/formrepeater.bundle.js')}}"></script>
<script src="{{ App\Helpers\VersionJS::Auto('/assets/js/steril/tambah-steril.js')}}"></script>
	{{-- <script src="{{ App\Helpers\VersionJS::Auto('/assets/js/custom/utilities/modals/new-target.js')}}"></script> --}}
    


@endsection