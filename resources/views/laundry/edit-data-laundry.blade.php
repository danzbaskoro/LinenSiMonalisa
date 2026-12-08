@extends('layout.main')
@section('title', 'Laundry')
@section('content')



<div id="kt_app_content_container" class="app-container container-fluid">
    <div class="row gy-5 g-xl-8 pb-7 pt-7">
        <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
            <span class="card-label fw-bolder fs-3 text-dark mb-2 text-start">LAUNDRY</span>
            <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                <li class="breadcrumb-item text-muted">
                    <a href="/dashboard/main" class="text-muted text-hover-primary">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <span class="bullet bg-gray-400 w-5px h-2px"></span>
                </li>
                <li class="breadcrumb-item text-muted">Laundry</li>
                <li class="breadcrumb-item">
                    <span class="bullet bg-gray-400 w-5px h-2px"></span>
                </li>
                <li class="breadcrumb-item text-muted">Data Laundry</li>
            </ul>
        </div>
    </div>
</div>
<div id="kt_app_content_container" class="app-container container-fluid">
    <div class="card mb-5 mb-xl-10" id="kt_profile_details_view">
        <!--begin::Card header-->
        <div class="card-header cursor-pointer">
            <!--begin::Card title-->
            <div class="card-title m-0">
                <h3 class="fw-bold m-0">Detail Laundry</h3>
            </div>
            <!--end::Card title-->
            <!--begin::Action-->
            {{-- <a href="account/settings.html" class="btn btn-sm btn-primary align-self-center">Edit Profile</a> --}}
            <!--end::Action-->
        </div>
        <!--begin::Card header-->
        <!--begin::Card body-->
        <div class="card-body p-9">
            <form id="" class="form" action="#">
               
                <!--begin::Input group-->
                
                <!--begin::Input group-->
                <div class="row g-9 mb-8">
                    <!--begin::Col-->
                    <div class="col-md-4 fv-row">
                        <label class=" fs-6 fw-semibold mb-2">Ruang</label>
                        <input class="form-control form-control-solid " placeholder="" value="{{ $idLinen }}" type="hidden" id="idLinenEdit" name="idLinenEdit" />
                        <input class="form-control form-control-solid " placeholder="" value="{{ $kodeLinen }}" type="hidden" id="kodeLinenEdit" name="kodeLinenEdit" />
                        <input class="form-control form-control-solid " placeholder="" value="{{ $idRuang }}" type="hidden" id="idRuangDtLinen" name="idRuangDtLinen" />
                        <input class="form-control form-control-solid " placeholder="" value="{{ $id_p_pencucian }}" type="hidden" id="id_p_pencucian" name="id_p_pencucian" />
                        <input class="form-control form-control-solid " placeholder="" value="{{ $id_p_packing }}" type="hidden" id="id_p_packing" name="id_p_packing" />
                        <input class="form-control form-control-solid " placeholder="" value="{{ $id_p_operator }}" type="hidden" id="id_p_operator" name="id_p_operator" />
                        <input class="form-control form-control-solid " placeholder="" value="{{ $id_p_check }}" type="hidden" id="id_p_check" name="id_p_check" />
                        <input class="form-control form-control-solid " placeholder="" value="{{ $id_p_laundry_penerimaan }}" type="hidden" id="id_p_laundry_penerimaan" name="id_p_laundry_penerimaan" />
                        <input class="form-control form-control-solid " placeholder="" value="{{ $id_p_laundry_pengembalian }}" type="hidden" id="id_p_laundry_pengembalian" name="id_p_laundry_pengembalian" />
                        <div class="position-relative d-flex align-items-center">
                            <select class="form-select form-select-solid" data-dropdown-parent="" id="idRuangEditLinen" name="idRuangEditLinen" data-control="select2" data-hide-search="true" data-placeholder="Pilih Ruangan">
                            </select>
                        </div>
                    </div>
                    <!--begin::Col-->
                    <div class="col-md-4 fv-row">
                        <label class="fs-6 fw-semibold mb-2">User Penerimaan Unit</label>
                        <input class="form-control form-control-solid " placeholder="" value="{{ $p_unit_penerimaan }}" type="text" id="petugas_unit_edit" name="petugas_unit_edit" />
                    </div>
                    <!--end::Col-->
                    <!--begin::Col-->
                    <div class="col-md-4 fv-row">
                        <label class="fs-6 fw-semibold mb-2">User Penerimaan Laundry</label>
                        <!--begin::Input-->
                            {{-- <input class="form-control form-control-solid " placeholder="" type="text" value="{{ $p_cssd_penerimaan }}" id="petugas_cssd" name="petugas_cssd" /> --}}
                            <div class="position-relative d-flex align-items-center">
                                <select class="form-select form-select-solid" data-dropdown-parent="" id="id_p_laundry_penerimaan_select" name="id_p_laundry_penerimaan_select" data-control="select2" data-hide-search="true" data-placeholder="Pilih User">
                                </select>
                            </div>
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
                            <input class="form-control form-control-solid ps-12" type="text" placeholder="Select a date" value="{{ $tgl_penyerahan_linen }}" id="tanggal_penyerahan_edit" name="tanggal_penyerahan_edit" />
                            <!--end::Datepicker-->
                        </div>
                        <!--end::Input-->
                    </div>
                    <!--end::Col-->
                    
                    <!--begin::Col-->
                    <div class="col-md-2 fv-row">
                        <label class="fs-6 fw-semibold mb-2">Tanggal Laundry</label>
                        <!--begin::Input-->
                        <div class="position-relative d-flex align-items-center">
                            <!--begin::Icon-->
                            <i class="ki-outline ki-calendar-8 fs-2 position-absolute mx-4"></i>
                            <!--end::Icon-->
                            <!--begin::Datepicker-->
                            <input class="form-control form-control-solid ps-12" type="text" placeholder="Select a date" value="{{ $tgl_laundry }}" id="tanggal_laundry_edit" name="tanggal_laundry_edit" />
                            <!--end::Datepicker-->
                        </div>
                        <!--end::Input-->
                    </div>
                    <div class="col-md-1 fv-row">
                        <label class="fs-6 fw-semibold mb-2">Jam Laundry</label>
                        <!--begin::Input-->
                        <div class="position-relative d-flex align-items-center">
                            
                            <!--begin::Datepicker-->
                            <input class="form-control form-control-solid" type="text" placeholder="00:00" value="{{ $jam_laundry }}" id="jam_laundry_edit" name="jam_laundry_edit" />
                            <!--end::Datepicker-->
                        </div>
                        <!--end::Input-->
                    </div>
                    <!--end::Col-->
                    <!--begin::Col-->
                    <div class="col-md-2 fv-row">
                        <label class="fs-6 fw-semibold mb-2">Tanggal Pengambilan</label>
                        <!--begin::Input-->
                        <div class="position-relative d-flex align-items-center">
                            <!--begin::Icon-->
                            <i class="ki-outline ki-calendar-8 fs-2 position-absolute mx-4"></i>
                            <!--end::Icon-->
                            <!--begin::Datepicker-->
                            <input class="form-control form-control-solid ps-12" type="text" placeholder="Select a date" value="{{ $tgl_pengembalian_linen }}" id="tanggal_pengembalian_linen_edit" name="tanggal_pengembalian_linen_edit" />
                            <!--end::Datepicker-->
                        </div>
                        <!--end::Input-->
                    </div>
                    <div class="col-md-1 fv-row">
                        <label class="fs-6 fw-semibold mb-2">Jam Pengambilan</label>
                        <!--begin::Input-->
                        <div class="position-relative d-flex align-items-center">
                            
                            <!--begin::Datepicker-->
                            <input class="form-control form-control-solid" type="text" placeholder="00:00" value="{{ $jam_pengembalian_linen }}" id="jam_pengambilan_edit" name="jam_pengambilan_edit" />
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
                        <label class="fs-6 fw-semibold mb-2">Petugas Pencucian</label>
                        {{-- <input class="form-control form-control-solid " placeholder="" value="{{ $p_pencucian }}" type="text" id="petugas_pencucian" name="petugas_pencucian" /> --}}
                        <select class="form-select form-select-solid" data-dropdown-parent="" id="petugas_pencucian_edit" name="petugas_pencucian_edit" data-control="select2" data-hide-search="true" data-placeholder="Pilih User" name="target_assign">
                        </select>
                    </div>
                    <!--end::Col-->
                    <!--begin::Col-->
                    <div class="col-md-3 fv-row">
                        <label class="fs-6 fw-semibold mb-2">Petugas Packing</label>
                        <!--begin::Input-->
                        {{-- <div class="position-relative d-flex align-items-center"> --}}
                            
                            {{-- <input class="form-control form-control-solid " placeholder="" value="{{ $p_packing }}" type="text" id="petugas_packing" name="petugas_packing" /> --}}
                            <select class="form-select form-select-solid" data-dropdown-parent="" id="petugas_packing_edit" name="petugas_packing_edit" data-control="select2" data-hide-search="true" data-placeholder="Pilih User" name="target_assign">
                            </select>
                        {{-- </div> --}}
                        <!--end::Input-->
                    </div>
                    <!--end::Col-->
                    <!--begin::Col-->
                    <div class="col-md-3 fv-row">
                        <label class="fs-6 fw-semibold mb-2">Petugas Operator</label>
                        <!--begin::Input-->
                        {{-- <div class="position-relative d-flex align-items-center"> --}}
                            
                            {{-- <input class="form-control form-control-solid " placeholder="" value="{{ $p_operator }}" type="text" id="petugas_operator" name="petugas_operator" /> --}}
                            <select class="form-select form-select-solid" data-dropdown-parent="" id="petugas_operator_edit" name="petugas_operator_edit" data-control="select2" data-hide-search="true" data-placeholder="Pilih User" name="target_assign">
                            </select>
                        {{-- </div> --}}
                        <!--end::Input-->
                    </div>
                    <!--end::Col-->
                    <!--begin::Col-->
                    <div class="col-md-3 fv-row">
                        <label class="fs-6 fw-semibold mb-2">Petugas Check Akhir</label>
                        <!--begin::Input-->
                        {{-- <div class="position-relative d-flex align-items-center"> --}}
                            
                            {{-- <input class="form-control form-control-solid " placeholder="" type="text" value="{{ $p_check }}" id="petugas_check" name="petugas_check" /> --}}
                            <select class="form-select form-select-solid" data-dropdown-parent="" id="petugas_check_edit" name="petugas_check_edit" data-control="select2" data-hide-search="true" data-placeholder="Pilih User" name="target_assign">
                            </select>
                        {{-- </div> --}}
                        <!--end::Input-->
                    </div>
                    <!--end::Col-->
                    
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="row g-9 mb-8">
                    <!--begin::Col-->
                    <div class="col-md-6 fv-row">
                        <label class="fs-6 fw-semibold mb-2">Petugas Unit Pengambilan</label>
                        <input class="form-control form-control-solid " placeholder="" value="{{ $p_unit_pengembalian }}" type="text" id="petugas_unit_pengembalian_edit" name="petugas_unit_pengembalian_edit" />
                        {{-- <select class="form-select form-select-solid" data-dropdown-parent="#modal_tambah_steril" id="petugas_unit_pengembalian" name="petugas_unit_pengembalian" data-control="select2" data-hide-search="true" data-placeholder="Pilih User" name="target_assign">
                        </select> --}}
                    </div>
                    <!--end::Col-->
                    <!--begin::Col-->
                    <div class="col-md-6 fv-row">
                        <label class="fs-6 fw-semibold mb-2">Petugas Laundry Pengambilan</label>
                        <!--begin::Input-->
                        {{-- <div class="position-relative d-flex align-items-center"> --}}
                            {{-- <input class="form-control form-control-solid " placeholder="" value="{{ $p_cssd_pengembalian }}" type="text" id="petugas_cssd_pengembalian" name="petugas_cssd_pengembalian" /> --}}
                            <select class="form-select form-select-solid" data-dropdown-parent="" id="petugas_laundry_pengembalian_edit" name="petugas_laundry_pengembalian_edit" data-control="select2" data-hide-search="true" data-placeholder="Pilih User" name="target_assign">
                            </select>
                        {{-- </div> --}}
                        <!--end::Input-->
                    </div>
                    <!--end::Col-->
                <div class="row g-9 mb-8">
                <!--begin::Col-->
                    <div class="col-md-6 fv-row">
                        <label class="fs-6 fw-semibold mb-2">Catatan Petugas Laundry</label>
                        <textarea name="keterangan_petugas_laundry" id="keterangan_petugas_laundry" class="form-control form-control-solid " cols="10" rows="10">{{ $keterangan_laundry }}</textarea>
                    </div>
                    <div class="col-md-6 fv-row">
                        <label class="fs-6 fw-semibold mb-2">Catatan User Pengirim</label>
                        <textarea name="keterangan_petugas_laundry" id="keterangan_petugas_laundry" class="form-control form-control-solid " cols="10" rows="10" disabled>{{ $keterangan_pengirim }}</textarea>
                    </div>
                </div>
                </div>
                <div class="row g-9 mb-8">
                    <div class="col-md-6 fv-row">
                        <label class="fs-6 fw-semibold mb-2">Tandatangan Unit Pengambilan</label><br>
                        <img class="img-fluid w-100px h-100px mb-2 text-center border border-2" src="{{ $ttd_unit_pengambilan }}">
                    </div>
                </div>
                <div class="text-left">
                    <button type="button" id="btn_update_steril" class="btn btn-primary" >
                        <span class="indicator-label">Submit</span>
                        <span class="indicator-progress">Please wait... 
                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                    </button>
                </div>
                <!--end::Input group-->
                <div class="separator d-flex flex-center mb-8"></div>
                
                <!--begin::Input group-->
                <div class="card-header pt-7">
                    <div class="card-title">
                        <div class="d-flex align-items-center position-relative my-1">
                            <i class="ki-outline ki-magnifier fs-1 position-absolute ms-6"></i>
                            <input type="text" id="search_grid_dataset" data-kt-permissions-table-filter="search"
                                class="form-control form-control-solid w-300px ps-15" placeholder="Cari Data Alat Disini" />
                        </div>
                    </div>
                </div>
                <div class="row g-9 mb-8">
                    <table class="table align-middle table-row-dashed fs-6" id="data_linen_laundry">
                        <thead>
                            <tr>
                                <th class="text-dark fw-bold fs-6 text-center align-middle">No.</th>
                                <th class="text-dark fw-bold fs-6 text-start align-middle">Jenis Linen</th>
                                <th class="text-dark fw-bold fs-6 text-center align-middle">Jumlah</th>
                                <th class="text-dark fw-bold fs-6 text-center align-middle">Berat</th>
                                <th class="text-dark fw-bold fs-6 text-center align-middle">Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
                <div class="separator d-flex flex-center mb-8"></div>
                
            </form>
            <div class="separator d-flex flex-center mb-8"></div>
            <div class="row g-9 mb-8">
                <div class="col-md-6 fv-row">
                    <h4>Silahkan scan QRCode</h4>
                    {{ $qrCodeLaundry }}
                </div>
            </div>
            
            <div class="separator d-flex flex-center mb-8"></div>
        </div>
        <!--end::Card body-->
        <!--begin::Modal - New Target-->
			<div class="modal fade" id="modal_edit_linen_laundry" tabindex="-1" aria-hidden="true">
				{{-- <div class="modal fade" id="kt_modal_new_target" id="modal_tambah_alat" tabindex="-1" aria-hidden="true"> --}}
				<!--begin::Modal dialog-->
				<div class="modal-dialog modal-dialog-centered mw-650px">
					<!--begin::Modal content-->
					<div class="modal-content rounded">
						<!--begin::Modal header-->
						<div class="modal-header pb-0 border-0 justify-content-end">
							<!--begin::Close-->
							<div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
								<i class="ki-outline ki-cross fs-1"></i>
							</div>
							<!--end::Close-->
						</div>
						<!--begin::Modal header-->
						<!--begin::Modal body-->
						<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
							<!--begin:Form-->
							<form id="kt_modal_new_target_form" class="form" action="#" method="post">
								<label id="id_linen" name="id_linen" type="text" class="form-control form-control-sm ms-2" value="" hidden></label>
								<!--begin::Heading-->
								<div class="mb-13 text-center">
									<!--begin::Title-->
									<h1 class="mb-3">Edit Data Linen</h1>
									<!--end::Title-->
									
								</div>
								<!--end::Heading-->
								
								<!--begin::Input group-->
								<div class="row g-9 mb-8">
									<!--begin::Col-->
									<label class="required fs-6 fw-semibold mb-2">Jenis Linen</label>
									<select class="form-select form-select-solid" data-dropdown-parent="#modal_edit_linen_laundry" data-control="select2" data-hide-search="true" data-placeholder="Pilih Linen" name="id_linen_laundry" id="id_linen_laundry">
										{{-- <option value="set">Set</option>
										<option value="buah">Buah</option> --}}
									</select>
									<!--end::Col-->
								</div>
								<!--end::Input group-->
								<!--begin::Input group-->
								<div class="d-flex flex-column mb-8 fv-row">
									<!--begin::Label-->
									<label class="d-flex align-items-center fs-6 fw-semibold mb-2">
										<span class="required">Jumlah Linen</span>
									</label>
									<!--end::Label-->
									<input type="text" class="form-control form-control-solid" placeholder="Isikan jumlah linen" id="jml_linen_laundry" name="jml_linen_laundry" />
								</div>
								<!--end::Input group-->
                                <!--begin::Col-->
                                <div class="col-md-4 fv-row">
                                    <label class="fs-6 fw-semibold mb-2">Berat Linen</label>
                                    <!--begin::Input-->
                                    
                                            <input type="text" class="form-control form-control-solid" placeholder="Isikan berat linen" id="berat_linen_laundry" name="berat_linen_laundry" />
                                        
                                    </div>
                                    <!--end::Input-->
                                </div>
                                <!--end::Col-->
								<!--begin::Actions-->
								<div class="text-center">
									<button type="button" id="kt_modal_new_target_submit " class="btn btn-primary" onclick="UpdateDataLinenLaundry()">
										<span class="indicator-label">Submit</span>
										<span class="indicator-progress">Please wait... 
										<span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
									</button>
								</div>
								<!--end::Actions-->
							</form>
							<!--end:Form-->
						</div>
						<!--end::Modal body-->
					</div>
					<!--end::Modal content-->
				</div>
				<!--end::Modal dialog-->
			</div>
			<!--end::Modal - New Target-->
            
    </div>
</div>

@endsection

@section('script-js')
<script src="{{ App\Helpers\VersionJS::Auto('/assets/plugins/custom/formrepeater/formrepeater.bundle.js')}}"></script>
<script src="{{ App\Helpers\VersionJS::Auto('/assets/js/laundry/laundry.js')}}"></script>
	{{-- <script src="{{ App\Helpers\VersionJS::Auto('/assets/js/custom/utilities/modals/new-target.js')}}"></script> --}}
    


@endsection