<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\LaundryDb;
use App\Traits\JsonResult;
use App\Traits\Helper;
use Illuminate\Support\Facades\Session;
use App\Enums\ConstSessions;
use App\Enums\ConstLogAuditrail;
use App\Traits\LogAuditrail;
use App\Enums\ConstActivityStatus;
use Illuminate\Support\Facades\Hash;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf as DomPDF;
use Illuminate\Support\Str;

class LaundryController extends Controller
{
    use JsonResult;
    use Helper;
    private $laundryDb;

    public function __construct()
    {
        $this->laundryDb = new LaundryDb();
    }

    public function viewLaundry(Request $request)
    {
        $tahunList = $this->laundryDb->getListTahun();

        return view('laundry.data-laundry', compact('tahunList'));
    }

    public function viewTambahLinen()
    {
        return view('laundry.tambah-data-linen');
    }
    
    public function getListLinen(Request $request)
    {
        $resultLinen = $this->laundryDb->getLinen($request->key);
        return $this->resultWithData($resultLinen, true, 200);
    }

    public function simpanAjuanLaundry(Request $request)
    {   
        $idRuang = $request->dataAjuanLaundry['idRuang'];
       
        $petugas_unit = $request->dataAjuanLaundry['petugasUnit'];
        $tanggalPenyerahan = $request->dataAjuanLaundry['tanggalPenyerahan'];
        $ketUserPengirim = $request->dataAjuanLaundry['ketUserPengirim'];
        $ttdUnitPengirim = $request->dataAjuanLaundry['ttdUnitPengirim'];
       
        $alatLinen = $request->dataAjuanLaundry['barangLaundry'];
        $checkKode = $this->laundryDb->cekKodeLaundry($tanggalPenyerahan);
        $lastKode = (int) substr($checkKode, 6);
        // $lastKode = (int) substr($checkKode[0]->kode_linen, 5);
        
        if ($checkKode != null) {
            $nokodeLinen = $lastKode + 1;
            $kodeLinen = sprintf("LINEN-%04d", $nokodeLinen);

        }else{
            $kodeLinen = sprintf("LINEN-%04d", 1);
        }
    //    dd($kodeLinen);
        foreach ($alatLinen as $listAlat) {
            $arrayDataAjuanLinen = array(
                    "kode_linen" => $kodeLinen,
                    "id_ruangan" => $idRuang,
                    "id_linen" => $listAlat['idLinen'],
                    "jumlah_masuk" => $listAlat['jmlBarang'],
                    "berat_kg" => $listAlat['brtBarang'],
                    "tgl_penyerahan_linen" => $tanggalPenyerahan." ".date('H:i:s'),
                    "p_unit_penerimaan" => $petugas_unit,
                    "ttd_unit_pengirim" => $ttdUnitPengirim,
                    "keterangan_user" => $ketUserPengirim,
                    "status_pengambilan" => 'Belum diambil'
            );

            $arrayDataAjuanL = $this->laundryDb->insert('transaksi_linen', $arrayDataAjuanLinen);
        }
        // dd($arrayDataPengambilanSteril);
        
        if (!$arrayDataAjuanL) {
            return $this->resultWithData("Gagal Update Data Linen", false, 200);
        } else {
            return $this->resultWithData($arrayDataAjuanLinen, true, 200);
        }
    }

    public function getDataLinen(Request $request)
    {
        $result = array();
        $ls = array();
        $draw = $request->draw;
        // $filters = $request->search['value'];
        // $start = $request->start ?? 0;
        // $length = $request->length ?? 10;
        $filters = $request->search['value'];

        $tahun = $request->tahun;
        $status = $request->status;
        // $ruang = $request->ruang ?? '';

        $start = $request->start ?? 0;
        $length = $request->length ?? 10;
        $kolom = 'kode_linen';
        $order = 'desc';
        if ($request->order ?? false) {
            $kolom = $request->order[0]['column'];
            $order = $request->order[0]['dir'];
        }

        $result = $this->laundryDb->getDataLinenAdm(
                        $filters,
                        $tahun,
                        // $status,
                        $start,
                        $length,
                        $kolom,
                        $order
                    );
        $total = $this->laundryDb->getTotalDataLinenAdm(
            $filters,
            $tahun
            // $status
        );

        if ($total > 0) {
            $a = array();
            $i = $request->start + 1;
            foreach ($result as $item) {
                $data_name = $item->kode_linen . "|" . $item->tgl_penyerahan_linen;
                if ($item->status_pengambilan == 'Sudah diambil' && isset($item->tgl_pengembalian_linen) && $item->tgl_pengembalian_linen!='0000-00-00') {
                    $pdfFormulir='
                     <button type="button" class="btn btn-sm btn-flex btn-primary ms-3 text-center" id="' . $item->kode_linen . '" name="' . $item->kode_linen . '" onclick=CetakDataLaundry(this.id)><i class="ki-outline ki-file fs-3 ms-1"></i></button>';
                 }
                 else
                 {
                    $pdfFormulir='
                     <button type="button" class="btn btn-sm btn-flex btn-default ms-3 text-center" id="' . $item->kode_linen . '" name="' . $item->kode_linen . '" ><i class="ki-outline ki-file fs-3 ms-1"></i></button>';
                 }
                 if($item->p_pencucian!=null){
                    $editButton ='<button type="button" class="btn btn-sm btn-flex btn-warning ms-3 text-center" id="' . $item->kode_linen . '" name="' . $data_name . '" onclick=EditDataPengambilan(this.id,this.name)><i class="ki-outline ki-scan-barcode fs-3 ms-1"></i></button>';
                 }
                 else
                 {
                    $editButton='';
                 }
                $aksi = '<div class="w-100 text-center">' . $editButton . '<button type="button" class="btn btn-sm btn-flex btn-success ms-3 text-center" id="' . $item->kode_linen . '" name="' . $data_name . '" onclick=EditDataLaundry(this.id,this.name)><i class="ki-outline ki-notepad-edit fs-3 ms-1"></i></button><button type="button" class="btn btn-sm btn-flex btn-danger ms-3 text-center" id="' . $item->kode_linen . '" name="' . $item->kode_linen . '" onclick=HapusDataLaundry(this.id)><i class="ki-outline ki-cross-square fs-3 ms-1"></i></button></button>' . $pdfFormulir . '</div>';
                
                // $aksi = '<div class="w-100 text-center"><button type="button" class="btn btn-sm btn-flex btn-success ms-3 text-center" id="' . $item->kode_steril . '" name="' . $data_name . '" onclick=EditDataSteril(this.id,this.name)><i class="ki-outline ki-notepad-edit fs-3 ms-1"></i></button><button type="button" class="btn btn-sm btn-flex btn-warning text-center" id="' . $item->kode_steril . '" name="' . $data_name . '" onclick=DetailDataSteril(this.id,this.name)><i class="ki-outline ki-eye fs-3 ms-1"></i></button><button type="button" class="btn btn-sm btn-flex btn-danger ms-3 text-center" id="' . $item->kode_steril . '" name="' . $item->kode_steril . '" onclick=HapusDataSteril(this.id)><i class="ki-outline ki-cross-square fs-3 ms-1"></i></button></div>';

                // $barcode='<div class="w-100 text-center">
                // <button type="button" class="btn btn-sm btn-flex btn-success text-center" id="' . $item->kode_steril . '" name="' . $data_name . '" onclick=EditDataSteril(this.id,this.name)><i class="ki-outline ki-scan-barcode fs-3 ms-1"></i></button></div>';

                if (!empty($item->created_at)) {
                    $item->created_at = date('d-m-Y H:i:s', strtotime($item->created_at));
                }

                if (!empty($item->updated_at)) {
                    $item->updated_at = date('d-m-Y H:i:s', strtotime($item->updated_at));
                }

                $a = array($i, $item->kode_linen, $item->nama_ruang, $item->tgl_penyerahan_linen,$item->status_pengambilan, $aksi);
                array_push($ls, $a);
                $i++;
            }
        }

        $result = array('draw' => $draw, 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $ls);
        return response()->json($result);
    }

    function viewEditDataLinen(Request $request)
    {
        $kodeLinen = $request->kodeLinen;
        
        $cekkodeLinen = $this->laundryDb->cekKodeLinen($kodeLinen);
        if (empty($cekkodeLinen)) {
            $idLinen = $this->laundryDb->getIdLinen($kodeLinen)[0]->id;
            $namaRuang = $this->laundryDb->getIdLinen($kodeLinen)[0]->nama_ruang;
            $idRuang = $this->laundryDb->getIdLinen($kodeLinen)[0]->id_ruang;
            $tgl_penyerahan_linen = $this->laundryDb->getIdLinen($kodeLinen)[0]->tgl_penyerahan_linen;
            $tgl_pengembalian_linen = $this->laundryDb->getIdLinen($kodeLinen)[0]->tgl_pengembalian_linen;
            $jam_pengembalian_linen = $this->laundryDb->getIdLinen($kodeLinen)[0]->jam_pengambilan;
            $tgl_laundry = $this->laundryDb->getIdLinen($kodeLinen)[0]->tgl_laundry;
            $jam_laundry = $this->laundryDb->getIdLinen($kodeLinen)[0]->jam_laundry;
            
            $id_p_pencucian = $this->laundryDb->getIdLinen($kodeLinen)[0]->id_p_pencucian;
            $p_pencucian = "-";
            $id_p_packing = $this->laundryDb->getIdLinen($kodeLinen)[0]->id_p_packing;
            $p_packing ="-";
            $id_p_operator = $this->laundryDb->getIdLinen($kodeLinen)[0]->id_p_operator;
            $p_operator = "-";
            $id_p_check = $this->laundryDb->getIdLinen($kodeLinen)[0]->id_p_check;
            $p_check = "-";
            $id_p_laundry_penerimaan = $this->laundryDb->getIdLinen($kodeLinen)[0]->id_p_laundry_penerimaan;
            $p_laundry_penerimaan = "-";
            $p_unit_penerimaan = $this->laundryDb->getIdLinen($kodeLinen)[0]->p_unit_penerimaan;
            $id_p_laundry_pengembalian = $this->laundryDb->getIdLinen($kodeLinen)[0]->id_p_laundry_pengembalian;
            $p_laundry_pengembalian = $this->laundryDb->getIdLinen($kodeLinen)[0]->id_p_laundry_pengembalian;
            $p_unit_pengembalian = $this->laundryDb->getIdLinen($kodeLinen)[0]->p_unit_pengembalian;
            $status_pengembalian = $this->laundryDb->getIdLinen($kodeLinen)[0]->status_pengambilan;
            $keterangan_laundry = $this->laundryDb->getIdLinen($kodeLinen)[0]->keterangan;
            $keterangan_pengirim = $this->laundryDb->getIdLinen($kodeLinen)[0]->keterangan_user;
            // $ttdcanvas = "data:image/png;base64, " . $getData[0]->ttd_unit_pengambilan;
            $ttd_unit_pengambilan = "data:image/png;base64, " . $this->laundryDb->getIdLinen($kodeLinen)[0]->ttd_unit_pengambilan;
        }else
        {
            $idLinen = $this->laundryDb->cekKodeLinen($kodeLinen)[0]->id_linen;
            $namaRuang = $this->laundryDb->cekKodeLinen($kodeLinen)[0]->nama_ruang;
            $idRuang = $this->laundryDb->cekKodeLinen($kodeLinen)[0]->id_ruang;
            $tgl_penyerahan_linen = $this->laundryDb->cekKodeLinen($kodeLinen)[0]->tgl_penyerahan_linen;
            $tgl_pengembalian_linen = $this->laundryDb->cekKodeLinen($kodeLinen)[0]->tgl_pengembalian_linen;
            $jam_pengembalian_linen = $this->laundryDb->getIdLinen($kodeLinen)[0]->jam_pengambilan;
            $tgl_laundry = $this->laundryDb->cekKodeLinen($kodeLinen)[0]->tgl_laundry;
            $jam_laundry = $this->laundryDb->getIdLinen($kodeLinen)[0]->jam_laundry;
            
            $id_p_pencucian = $this->laundryDb->cekKodeLinen($kodeLinen)[0]->id_p_pencucian;
            $p_pencucian = $this->laundryDb->cekKodeLinen($kodeLinen)[0]->p_pencucian;
            $id_p_packing = $this->laundryDb->cekKodeLinen($kodeLinen)[0]->id_p_packing;
            $p_packing = $this->laundryDb->cekKodeLinen($kodeLinen)[0]->p_packing;
            $id_p_operator = $this->laundryDb->cekKodeLinen($kodeLinen)[0]->id_p_operator;
            $p_operator = $this->laundryDb->cekKodeLinen($kodeLinen)[0]->p_operator;
            $id_p_check = $this->laundryDb->cekKodeLinen($kodeLinen)[0]->id_p_check;
            $p_check = $this->laundryDb->cekKodeLinen($kodeLinen)[0]->p_check;
            $id_p_laundry_penerimaan = $this->laundryDb->cekKodeLinen($kodeLinen)[0]->id_p_laundry_penerimaan;
            $p_laundry_penerimaan = $this->laundryDb->cekKodeLinen($kodeLinen)[0]->p_laundry_penerimaan;
            $p_unit_penerimaan = $this->laundryDb->cekKodeLinen($kodeLinen)[0]->p_unit_penerimaan;
            $id_p_laundry_pengembalian = $this->laundryDb->cekKodeLinen($kodeLinen)[0]->id_p_laundry_pengembalian;
            $p_laundry_pengembalian = $this->laundryDb->cekKodeLinen($kodeLinen)[0]->p_laundry_pengembalian;
            $p_unit_pengembalian = $this->laundryDb->cekKodeLinen($kodeLinen)[0]->p_unit_pengembalian;
            $status_pengembalian = $this->laundryDb->cekKodeLinen($kodeLinen)[0]->status_pengambilan;
            $keterangan_laundry = $this->laundryDb->getIdLinen($kodeLinen)[0]->keterangan;
            $keterangan_pengirim = $this->laundryDb->getIdLinen($kodeLinen)[0]->keterangan_user;
            $ttd_unit_pengambilan = "data:image/png;base64, " . $this->laundryDb->cekKodeLinen($kodeLinen)[0]->ttd_unit_pengambilan;
        }
        
        $url=config('app.url') . '/laundry/view-data-pengambilan-linen/'.$kodeLinen;
        // $url=route('data-steril');
        // dd($status_pengembalian);
        $qrCodeLaundry = QrCode::size(300)->generate($url);
        return View('laundry.edit-data-laundry', compact('idLinen','kodeLinen','namaRuang','idRuang', 'tgl_penyerahan_linen','tgl_pengembalian_linen','jam_pengembalian_linen', 'tgl_laundry','jam_laundry', 'id_p_pencucian', 'p_pencucian','id_p_packing','p_packing','id_p_operator', 'p_operator','id_p_check', 'p_check','id_p_laundry_penerimaan', 'p_laundry_penerimaan' , 'p_unit_penerimaan','id_p_laundry_pengembalian', 'p_laundry_pengembalian', 'p_unit_pengembalian', 'status_pengembalian','keterangan_laundry','keterangan_pengirim','ttd_unit_pengambilan','qrCodeLaundry'));
    }

    public function detailDataLinenLaundry(Request $request)
    {
        $result = array();
        $ls = array();
        $draw = $request->draw;
        $filters = $request->search['value'];
        $start = $request->start ?? 0;
        $length = $request->length ?? 10;
        $kodeLinen = $request->kodeLinen;
        // dd($kodeLinen);
        $kolom = 'id_linen';
        $order = 'desc';
        if ($request->order ?? false) {
            $kolom = $request->order[0]['column'];
            $order = $request->order[0]['dir'];
        }

        $result = $this->laundryDb->getDataLinenLaundry($kodeLinen,$filters, $start, $length, $kolom, $order);
        $total = $this->laundryDb->getTotalDataLinenLaundry($kodeLinen,$filters);

        if ($total > 0) {
            $a = array();
            $i = $request->start + 1;
            foreach ($result as $item) {
                $data_name = $item->id . "|" . $item->id_linen_master. "|" . $item->nama_linen . "|" . $item->jumlah_masuk . "|" . $item->berat_kg;
                $aksi = '<div class="w-100 text-center"><button type="button" class="btn btn-sm btn-flex btn-warning text-center" id="' . $item->id . '" name="' . $data_name . '" onclick=EditDataLinenLaundry(this.id,this.name)><i class="ki-outline ki-notepad-edit fs-3 ms-1"></i></button><button type="button" class="btn btn-sm btn-flex btn-danger ms-3 text-center" id="' . $item->id . '" name="' . $item->id . '" onclick=HapusDataLinenLaundry(this.id)><i class="ki-outline ki-cross-square fs-3 ms-1"></i></button></div>';

                if (!empty($item->created_at)) {
                    $item->created_at = date('d-m-Y H:i:s', strtotime($item->created_at));
                }

                if (!empty($item->updated_at)) {
                    $item->updated_at = date('d-m-Y H:i:s', strtotime($item->updated_at));
                }

                $a = array($i, $item->nama_linen, $item->jumlah_masuk,$item->berat_kg,  $aksi);
                array_push($ls, $a);
                $i++;
            }
        }
        $result = array('draw' => $draw, 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $ls);
        return response()->json($result);
    }

    public function detailDataLinenLaundryEdit(Request $request)
    {
        $result = array();
        $ls = array();
        $draw = $request->draw;
        $filters = $request->search['value'];
        $start = $request->start ?? 0;
        $length = $request->length ?? 10;
        $kodeLinen = $request->kodeLinen;
        // dd($kodeLinen);
        $kolom = 'id';
        $order = 'desc';
        if ($request->order ?? false) {
            $kolom = $request->order[0]['column'];
            $order = $request->order[0]['dir'];
        }

        $result = $this->laundryDb->getDataAlatSteril($kodeLinen,$filters, $start, $length, $kolom, $order);
        $total = $this->laundryDb->getTotalDataAlatSteril($kodeLinen,$filters);

        if ($total > 0) {
            $a = array();
            $i = $request->start + 1;
            foreach ($result as $item) {
                
                if (!empty($item->created_at)) {
                    $item->created_at = date('d-m-Y H:i:s', strtotime($item->created_at));
                }

                if (!empty($item->updated_at)) {
                    $item->updated_at = date('d-m-Y H:i:s', strtotime($item->updated_at));
                }

                $a = array($i, $item->nama_linen, $item->jumlah_masuk,$item->berat_kg);
                array_push($ls, $a);
                $i++;
            }
        }

        $result = array('draw' => $draw, 'recordsTotal' => $total, 'recordsFiltered' => $total, 'data' => $ls);
        return response()->json($result);
    }

    public function viewTambahLaundry()
    {
        return view('laundry.tambah-data-laundry');
    }

    public function viewLaporanLaundry()
    {
        return view('laporan.view-laporan-laundry');
    }

    public function viewLaporanBulanLaundry(Request $request)
    {
        /**
     * Halaman Tampilan Laporan Bulanan
     */
        [$bulan, $tahun] = $this->parseBulanTahun($request->input('bulan_laporan_laundry'));
        $bulanTahunStr = sprintf('%02d-%04d', $bulan, $tahun);

        $data = $this->buildLaporanData($bulan, $tahun);

        return view('laporan.view-laporan-bulan-laundry', [
            'bulanTahunStr'   => $bulanTahunStr,
            'bulan'           => $bulan,
            'tahun'           => $tahun,
            'ruanganMap'      => $data['ruanganMap'],
            'laporanPerBulan' => $data['laporanPerBulan'],
        ]);
    
        // return view('laporan.view-laporan-bulan-laundry');
    }

    private function parseBulanTahun(?string $bulanTahun): array
    {
        if (!empty($bulanTahun) && str_contains($bulanTahun, '-')) {
            [$b, $t] = explode('-', $bulanTahun);
            return [(int) $b, (int) $t];
        }

        return [(int) date('m'), (int) date('Y')];
    }

    private function buildLaporanData(int $bulan, int $tahun): array
    {
        // $model = new LaporanBulananLinenModel();
        $rawRows = $this->laundryDb->getLaporanBulan($bulan, $tahun);

        $ruangans = $this->laundryDb->getMasterRuangan();
        $urutanLinen = $this->laundryDb->getMasterJenisLinen();

        $ruanganMap = [];
        foreach ($ruangans as $ruang) {
            $ruanganMap[$ruang] = Str::slug($ruang, '_');
        }

        $indexed = [];
        foreach ($rawRows as $row) {
            if ((int) $row->bulan === $bulan && (int) $row->tahun === $tahun) {
                $indexed[$row->jenis_linen] = $row;
            }
        }

        $allJenis = array_values(array_unique(array_merge($urutanLinen, array_keys($indexed))));

        $rowsBulan = [];
        $subJumlah = array_fill_keys(array_values($ruanganMap), 0);
        $subJumlah['jml_masuk'] = 0;
        $subJumlah['jml_kirim'] = 0;
        $subJumlah['selisih'] = 0;

        foreach ($allJenis as $jenis) {
            $src = $indexed[$jenis] ?? null;

            $item = [
                'jenis_linen' => $jenis,
            ];

            foreach ($ruanganMap as $keyRuang) {
                $val = (int) ($src->{$keyRuang} ?? 0);
                $item[$keyRuang] = $val;
                $subJumlah[$keyRuang] += $val;
            }

            $item['jml_masuk'] = (int) ($src->jml_masuk ?? 0);
            $item['jml_kirim'] = (int) ($src->jml_kirim ?? 0);
            $item['selisih']   = (int) ($src->selisih ?? 0);

            $subJumlah['jml_masuk'] += $item['jml_masuk'];
            $subJumlah['jml_kirim'] += $item['jml_kirim'];
            $subJumlah['selisih']   += $item['selisih'];

            $rowsBulan[] = $item;
        }

        return [
            'ruanganMap'      => $ruanganMap,
            'laporanPerBulan' => [[
                'bulan'      => $bulan,
                'tahun'      => $tahun,
                'nama_bulan' => strtoupper($this->namaBulanIndonesia($bulan)),
                'rows'       => $rowsBulan,
                'sub_jumlah' => $subJumlah,
            ]],
        ];
    }

    private function namaBulanIndonesia(int $bulan): string
    {
        $map = [
            1  => 'Januari',  2  => 'Februari', 3  => 'Maret',
            4  => 'April',    5  => 'Mei',      6  => 'Juni',
            7  => 'Juli',     8  => 'Agustus',  9  => 'September',
            10 => 'Oktober',  11 => 'November', 12 => 'Desember',
        ];

        return $map[$bulan] ?? (string) $bulan;
    }

    /**
     * Endpoint Download Excel untuk ExcelLaporanBulanLaundry() pada laporan-bulan-laundry.js
     */
    public function exportExcel(Request $request)
    {
        $bulan = (int) ($request->query('bulan') ?? date('m'));
        $tahun = (int) ($request->query('tahun') ?? date('Y'));

        $data = $this->buildLaporanData($bulan, $tahun);
        $ruanganMap = $data['ruanganMap'];
        $blok = $data['laporanPerBulan'][0];

        $filename = sprintf('Laporan-Linen-Bulan-%02d-%04d.xls', $bulan, $tahun);

        $html = view('laporan.bulanan-linen-excel', [
            'ruanganMap' => $ruanganMap,
            'blok'       => $blok,
        ])->render();

        return response($html, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function cetakLaporanBulanLaundry(Request $request)
    {
        $dataBulan = $request->dataBulan;
        $bulan = $request->dataBulan['bulan'];
        $tahun = $request->dataBulan['tahun'];
        $jumlahHari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
        $logo = $this->base64LogoJateng();
        $htmllaporan='';

       
        $tabelLaporan = '<br><table style=\"border-collapse: collapse;width:100%\" border="1" cellspacing="0">';
            $htmllaporan .= $tabelLaporan;
            $tdTanggalLaporan = '<th rowspan="2">Tanggal</th>';
            $tdRuangLaporan = '<th rowspan="2">Nama Ruang</th>';
            $tdLinenLaporan = '<th colspan="39" ">Nama Linen</th>';
            $tdTglLaundryLaporan = '<th rowspan="2">Tanggal Laundry</th>';
            $tdKeteranganLaporan = '<th rowspan="2">Keterangan</th>';
            $barisHeader = "<tr>" . $tdTanggalLaporan . $tdRuangLaporan . $tdLinenLaporan .$tdTglLaundryLaporan. $tdKeteranganLaporan ."</tr>";
            $htmllaporan .= $barisHeader;
            $headerRuang = '<tr><td>Jenis Linen</td><td>Jumlah Linen</td><td>Berat Linen</td><td>Bougenvil</td><td>Dewandaru</td><td>Flamboyan</td><td>Edelweis</td><td>Geranium</td><td>Helikonia</td><td>Ivy</td><td>Jasmin</td><td>Kana</td><td>Poli Gigi</td><td>EEG</td><td>Poli Bedah</td><td>HD</td><td>OK</td><td>Seroja</td></tr>';
            $trLinen = "<tr>";
            $htmllaporan .= $trLinen;
            $linen = $this->laundryDb->getLinen();
            foreach ($linen as $valueLinen) {
                $namaLinen = "<td>".$valueLinen->nama_linen."</td>";
                $htmllaporan .= $namaLinen;
            }
            $barisNamaLinen = "</tr>";
            $htmllaporan .= $barisNamaLinen;
            $getLinen = $this->laundryDb->getLaporanBulanLinen($bulan, $tahun,$bulan, $tahun,$bulan, $tahun);
            
            foreach ($getLinen as $valueIsiLinen) {
                $tanggal = "<td>".$valueIsiLinen->tgl_penyerahan."</td>";
                $namaRuang = "<td>".$valueIsiLinen->nama_ruang."</td>";
                $medikasi_set = "<td>".$valueIsiLinen->medikasi_set."</td>";
                $bak_instrumen_besar = "<td>".$valueIsiLinen->bak_instrumen_besar."</td>";
                $bak_instrumen_kecil = "<td>".$valueIsiLinen->bak_instrumen_kecil."</td>";
                $bengkok = "<td>".$valueIsiLinen->bengkok."</td>";
                $kom = "<td>".$valueIsiLinen->kom."</td>";
                $gunting = "<td>".$valueIsiLinen->gunting."</td>";
                $vooder = "<td>".$valueIsiLinen->vooder."</td>";
                $klem = "<td>".$valueIsiLinen->klem."</td>";
                $pinset_anatomis = "<td>".$valueIsiLinen->pinset_anatomis."</td>";
                $pinset_cirugis = "<td>".$valueIsiLinen->pinset_cirugis."</td>";
                $pinset_tht = "<td>".$valueIsiLinen->pinset_tht."</td>";
                $tounge_spatel = "<td>".$valueIsiLinen->tounge_spatel."</td>";
                $kassa = "<td>".$valueIsiLinen->kassa."</td>";
                $spekullum_recta = "<td>".$valueIsiLinen->spekullum_recta."</td>";
                $diagnostik_set = "<td>".$valueIsiLinen->diagnostik_set."</td>";
                $obgyn_set = "<td>".$valueIsiLinen->obgyn_set."</td>";
                $basic_set_ok_hernia = "<td>".$valueIsiLinen->basic_set_ok_hernia."</td>";
                $basic_set_ok_sc = "<td>".$valueIsiLinen->basic_set_ok_sc."</td>";
                $laparatomy_set = "<td>".$valueIsiLinen->laparatomy_set."</td>";
                $tang_cabut_gigi = "<td>".$valueIsiLinen->tang_cabut_gigi."</td>";
                $blade_laringoskop = "<td>".$valueIsiLinen->blade_laringoskop."</td>";
                $ambubag = "<td>".$valueIsiLinen->ambubag."</td>";
                $masker_sipack = "<td>".$valueIsiLinen->masker_sipack."</td>";
                $selang_ambubag = "<td>".$valueIsiLinen->selang_ambubag."</td>";
                $selang_suction = "<td>".$valueIsiLinen->selang_suction."</td>";
                $set_brathing_sirkuit = "<td>".$valueIsiLinen->set_brathing_sirkuit."</td>";
                $set_ventilator = "<td>".$valueIsiLinen->set_ventilator."</td>";
                $duk_lubang = "<td>".$valueIsiLinen->duk_lubang."</td>";
                $root_elevator = "<td>".$valueIsiLinen->root_elevator."</td>";
                $scapel_handle = "<td>".$valueIsiLinen->scapel_handle."</td>";
                $kassa_darm_doek = "<td>".$valueIsiLinen->kassa_darm_doek."</td>";
                $curatage_set = "<td>".$valueIsiLinen->curatage_set."</td>";
                $breathing_set = "<td>".$valueIsiLinen->breathing_set."</td>";
                $mandrin = "<td>".$valueIsiLinen->mandrin."</td>";
                $medikasi_set_ok_besar = "<td>".$valueIsiLinen->medikasi_set_ok_besar."</td>";
                $medikasi_set_ok_kecil = "<td>".$valueIsiLinen->medikasi_set_ok_kecil."</td>";
                $heating_set = "<td>".$valueIsiLinen->heating_set."</td>";
                $cocor_bebek = "<td>".$valueIsiLinen->cocor_bebek."</td>";
                $gunting_tht = "<td>".$valueIsiLinen->gunting_tht."</td>";
                $tgl_steril = "<td>".$valueIsiLinen->tgl_steril."</td>";
                $total = "<td>".$valueIsiLinen->TOTAL."</td>";
                $barisIsiLinen = "<tr>" . $tanggal . $namaRuang . $medikasi_set . $bak_instrumen_besar . $bak_instrumen_kecil . $bengkok . $kom . $gunting . $vooder . $klem .$pinset_anatomis . $pinset_cirugis . $pinset_tht . $tounge_spatel . $kassa . $spekullum_recta . $diagnostik_set . $obgyn_set . $basic_set_ok_hernia . $basic_set_ok_sc . $laparatomy_set . $tang_cabut_gigi . $blade_laringoskop . $ambubag . $masker_sipack . $selang_ambubag . $selang_suction . $set_brathing_sirkuit . $set_ventilator . $duk_lubang . $root_elevator . $scapel_handle . $kassa_darm_doek . $curatage_set . $breathing_set . $mandrin . $medikasi_set_ok_besar . $medikasi_set_ok_kecil . $heating_set . $cocor_bebek . $gunting_tht . $tgl_steril . $total ."</tr>";
                $htmllaporan .= $barisIsiLinen;
            }
        $arrayData = array(
            "logo" => $logo,
            "tabelLaporan" => $htmllaporan
        );
        // print_r($arrayData);
        // die;
        $pdf = DomPDF::loadView('laporan.cetak-laporan-bulan', $arrayData);
        $pdf->setPaper('A2', 'landscape');
        $content = $pdf->download()->getOriginalContent();

        $base64 = base64_encode($content);
        return $this->resultWithData($base64, true, 200);
        // dd($jumlahHari);
    }

}
