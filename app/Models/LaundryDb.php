<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Models\Exception;
use Illuminate\Support\Str;

class LaundryDb extends Model
{

    protected $table = 'transaksi_linen';
    protected $primaryKey = 'id';
    public $timestamps = true;

    public function getLinen($key)
    {
        $q = "SELECT * FROM master_linen WHERE nama_linen LIKE '%" . $key . "%'";
        $result = DB::connection('mysqlserver79')->select($q);
        return $result;
    }

    public function insert($namaTabel, $data)
    {
        try {
            $result = DB::connection('mysqlserver79')->table($namaTabel)
                ->insert($data);
            return $result;
        } catch (Exception $e) {
            // print_r($e->getMessage());
            return false;
        }
    }

    public function cekKodeLaundry($tahun)
    {
        $q = sprintf("SELECT * FROM transaksi_linen WHERE YEAR(tgl_penyerahan_linen) = '%s'
        ORDER BY kode_linen DESC LIMIT 1 ", $tahun);
        $result = DB::connection('mysqlserver79')->select($q);

        if (empty($result)) {
            $kode = null;
        } else {
            $kode = $result[0]->kode_linen;
        }

        return $kode;
    }

    public function getDataLinen($filters, int $start, int $length, string $sortField, string $sortOrder)
    {
        $q = sprintf("SELECT a.id, a.nama_linen, a.is_active
                            FROM master_linen a "
                    );

        if (!empty($filters)) {
            $q .= sprintf(" where (a.nama_linen like '%%%s%%' )", $filters);
        }

        $q .= sprintf("order by %s %s limit %s offset %s", $sortField, $sortOrder, $length, $start);
        $result = DB::connection('mysqlserver79')->select($q);
        return $result;
    }
    public function getTotalDataLinen($filters)
    {
        $q = sprintf("select COUNT(a.id) AS jumlah from master_linen a ");

        if (!empty($filters)) {
            $q .= sprintf(" where (a.nama_linen like '%%%s%%' )", $filters);
        }

        $result = DB::connection('mysqlserver79')->select($q)[0]->jumlah;
        return $result;
    }

    public function edit($namaTabel, $data, $id)
    {
        try {
            $result = DB::connection('mysqlserver79')->table($namaTabel)
                ->where('id', $id)
                ->update($data);
            return $result;
        } catch (Exception $e) {
            // print_r($e->getMessage());
            return false;
        }
    }

    public function getListTahun()
    {
        $tahun = DB::connection('mysqlserver79')->select("
            SELECT DISTINCT YEAR(tgl_penyerahan_linen) AS tahun
            FROM transaksi_linen
            ORDER BY tahun DESC
        ");

        $list = collect($tahun)->pluck('tahun')->toArray();

        if (!in_array(date('Y'), $list)) {
            array_unshift($list, date('Y'));
        }

        rsort($list);

        return collect($list)->map(function ($item) {
            return (object)['tahun' => $item];
        });
    }

    public function getDataLinenAdm($search, $tahun, $start, $length, $sortField, $sortOrder)
    {
        $q = "
            WITH DataLinenAdm AS
            (
                SELECT

                    ROW_NUMBER() OVER
                    (
                        PARTITION BY s.kode_linen
                        ORDER BY s.id ASC
                    ) AS rn,

                    s.id,
                    s.kode_linen,
                    r.nama_ruang,
                    s.tgl_penyerahan_linen,
                    s.status_pengambilan,
                    s.p_pencucian,
                    s.tgl_pengembalian_linen

                FROM transaksi_linen s
                LEFT JOIN tb_ruang r
                    ON s.id_ruangan = r.id_ruang

                WHERE 1=1
        ";
        // if (!empty($filters)) {
        //     $q .= sprintf(" where (r.nama_ruang like '%%%s%%' )", $filters);
        // }
        if (!empty($search)) {

            $q .= " AND (
                    r.nama_ruang LIKE '%$search%'
                    OR s.kode_linen LIKE '%$search%'
                )";
        }
        if (!empty($tahun) && $tahun != 'all') {
            $q .= " AND YEAR(s.tgl_penyerahan_linen) = '$tahun'";
        }

        // if (!empty($status) && $status != 'all') {
        //     if ($status == 'Kadaluarsa') {
        //         $q .= " AND s.tgl_kadaluarsa < GETDATE()";
        //     } else {
        //         $q .= " AND s.status_pengambilan = '$status'";
        //     }
        // }
        // if (!empty($ruang)) {
        //     $q .= " AND s.id_ruang='$ruang'";
        // }
        $q .= "
            )

            SELECT *
            FROM DataLinenAdm
            WHERE rn = 1

            ORDER BY
            $sortField $sortOrder

            OFFSET $start ROWS
            FETCH NEXT $length ROWS ONLY
            ";
        $result = DB::connection('mysqlserver79')->select($q);
        return $result;
    }

    public function getTotalDataLinenAdm($search, $tahun)
    {
        $q = "
            SELECT COUNT(DISTINCT s.kode_linen) AS jumlah
            FROM transaksi_linen s
            LEFT JOIN tb_ruang r
                ON s.id_ruangan = r.id_ruang
            WHERE 1=1
        ";

        // Search
        if (!empty($search)) {
            $q .= " AND (
                        r.nama_ruang LIKE '%$search%'
                        OR s.kode_linen LIKE '%$search%'
                    )";
        }

        // Tahun
        if (!empty($tahun) && $tahun != 'all') {
            $q .= " AND YEAR(s.tgl_penyerahan_linen) = '$tahun'";
        }

        return DB::connection('mysqlserver79')->select($q)[0]->jumlah;
    }

    public function cekKodeLinen($kodeLinen)
    {
        $q = sprintf("SELECT s.id AS id_linen,r.id_ruang,r.nama_ruang, s.tgl_penyerahan_linen,s.tgl_pengembalian_linen, s.jam_pengambilan, s.jam_laundry,
                        s.tgl_laundry, s.keterangan, s.keterangan_user,
								u.kode_nama AS p_pencucian, u.id AS id_p_pencucian,u.paraf_user AS paraf_p_pencucian,
                        us.kode_nama AS p_packing, us.id AS id_p_packing,us.paraf_user AS paraf_p_packing,
                        uo.kode_nama AS p_operator, uo.id AS id_p_operator,uo.paraf_user AS paraf_p_operator,
                        uc.kode_nama AS p_check,uc.id AS id_p_check,uc.paraf_user AS paraf_p_check,
                        uct.name AS p_laundry_penerimaan,uct.id AS id_p_laundry_penerimaan, uct.paraf_user AS paraf_p_laundry_penerimaan,
                        uca.name AS p_laundry_pengembalian,uca.id AS id_p_laundry_pengembalian, uca.paraf_user AS paraf_p_laundry_pengembalian,
                        s.p_unit_penerimaan, s.p_unit_pengembalian, s.status_pengambilan, s.ttd_unit_pengambilan, s.ttd_unit_pengirim
                        from transaksi_linen s 
                        INNER JOIN tb_ruang r ON s.id_ruangan = r.id_ruang
                        INNER JOIN users u ON s.p_pencucian = u.id
                        INNER JOIN users us ON s.p_packing = us.id
                        INNER JOIN users uo ON s.p_operator = uo.id
                        INNER JOIN users uc ON s.p_check_akhir = uc.id
                        INNER JOIN users uct ON s.p_laundry_penerimaan = uct.id
                        INNER JOIN users uca ON s.p_laundry_pengembalian = uca.id WHERE s.kode_linen  = '%s'
        GROUP BY s.kode_linen", $kodeLinen);
        $result = DB::connection('mysqlserver79')->select($q);
        return $result;
    }

    public function getIdLinen($kodeLinen)
    {
        $q = sprintf("SELECT s.id,r.id_ruang,r.nama_ruang, s.tgl_penyerahan_linen,s.tgl_pengembalian_linen, s.keterangan, s.keterangan_user,
                        s.tgl_laundry,s.jam_pengambilan, s.jam_laundry, s.p_pencucian  AS id_p_pencucian,
                        s.p_packing AS id_p_packing,
                        s.p_operator AS id_p_operator, 
                        s.p_check_akhir AS id_p_check,
                        s.p_laundry_penerimaan AS id_p_laundry_penerimaan,
                        s.p_unit_penerimaan,s.p_laundry_pengembalian AS id_p_laundry_pengembalian,
						s.p_unit_pengembalian, s.status_pengambilan, s.ttd_unit_pengambilan
                        from transaksi_linen s 
                        INNER JOIN tb_ruang r ON s.id_ruangan = r.id_ruang
                        WHERE s.kode_linen  = '%s'
        GROUP BY s.kode_linen", $kodeLinen);
        $result = DB::connection('mysqlserver79')->select($q);
        return $result;
    }

    public function getDataLinenLaundry($kodeLinen,$filters, int $start, int $length, string $sortField, string $sortOrder)
    {
        $q = sprintf("SELECT s.id, a.id AS id_linen_master, a.nama_linen, s.jumlah_masuk, s.berat_kg 
                        FROM transaksi_linen s
                        INNER JOIN master_linen a ON s.id_linen = a.id
                        WHERE s.kode_linen = '%s' 
                       ", $kodeLinen);

        if (!empty($filters)) {
            $q .= sprintf(" AND (a.nama_linen like '%%%s%%' )",$filters);
        }

        $q .= sprintf(" group by %s %s limit %s offset %s", $sortField, $sortOrder, $length, $start);
        $result = DB::connection('mysqlserver79')->select($q);
        return $result;
    }

    public function getTotalDataLinenLaundry($kodeLinen,$filters)
    {
        $q = sprintf("SELECT COUNT(s.id) AS jumlah
                        FROM transaksi_linen s
                        INNER JOIN master_linen a ON s.id_linen = a.id 
                        where s.kode_linen = '%s' ", $kodeLinen);

        if (!empty($filters)) {
            $q .= sprintf("AND (a.nama_linen like '%%%s%%' )",$filters);
        }

        $result = DB::connection('mysqlserver79')->select($q)[0]->jumlah;
        return $result;
    }

    public static function getMasterRuangan(): array
    {
        return DB::connection('mysqlserver79')
            ->table('tb_ruang')
            ->orderBy('id_ruang', 'asc')
            ->pluck('nama_ruang')
            ->map(fn ($nama) => strtoupper(trim($nama)))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Ambil daftar jenis linen aktif dari master_linen (is_active = 1)
     */
    public static function getMasterJenisLinen(): array
    {
        return DB::connection('mysqlserver79')
            ->table('master_linen')
            ->where('is_active', 1)
            ->orderBy('id', 'asc')
            ->pluck('nama_linen')
            ->map(fn ($nama) => strtoupper(trim($nama)))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Rekap bulanan dengan SQL pivot SUM(CASE WHEN ...)
     * Mendukung 1 bulan atau hingga 3 periode bulan sekaligus
     */
    public function getLaporanBulan($bulan1, $tahun1, $bulan2 = null, $tahun2 = null, $bulan3 = null, $tahun3 = null): array
    {
        $ruangans = self::getMasterRuangan();
        $linens = self::getMasterJenisLinen();

        $pivotRuanganSql = [];
        foreach ($ruangans as $ruang) {
            $alias = Str::slug($ruang, '_');
            $escapedRuang = str_replace("'", "''", $ruang);
            $pivotRuanganSql[] = "SUM(CASE WHEN UPPER(TRIM(r.nama_ruang)) = '{$escapedRuang}' THEN COALESCE(t.jumlah_masuk, 0) ELSE 0 END) AS `{$alias}`";
        }

        $selectRuangan = !empty($pivotRuanganSql)
            ? ",\n                " . implode(",\n                ", $pivotRuanganSql)
            : "";

        $orderFieldSql = "";
        if (!empty($linens)) {
            $quotedLinens = implode(', ', array_map(
                fn ($item) => "'" . str_replace("'", "''", $item) . "'",
                $linens
            ));
            $orderFieldSql = "FIELD(UPPER(TRIM(l.nama_linen)), {$quotedLinens}),";
        }

        // Susun kondisi WHERE dinamis berdasarkan periode yang dikirim
        $conditions = [];
        $bindings = [];

        $periodes = [
            [$bulan1, $tahun1],
            [$bulan2, $tahun2],
            [$bulan3, $tahun3],
        ];

        foreach ($periodes as [$b, $t]) {
            if (!empty($b) && !empty($t)) {
                $conditions[] = "(MONTH(t.tgl_penyerahan_linen) = ? AND YEAR(t.tgl_penyerahan_linen) = ?)";
                $bindings[] = (int) $b;
                $bindings[] = (int) $t;
            }
        }

        $wherePeriode = !empty($conditions) ? implode(' OR ', $conditions) : '1=0';

        $sql = "
            SELECT
                YEAR(t.tgl_penyerahan_linen) AS tahun,
                MONTH(t.tgl_penyerahan_linen) AS bulan,
                UPPER(TRIM(l.nama_linen)) AS jenis_linen
                {$selectRuangan},
                SUM(COALESCE(t.jumlah_masuk, 0)) AS jml_masuk,
                SUM(
                    CASE
                        WHEN t.tgl_pengembalian_linen IS NOT NULL
                             OR LOWER(TRIM(COALESCE(t.status_pengambilan, ''))) IN ('sudah diambil', 'selesai', 'dikembalikan')
                        THEN COALESCE(t.jumlah_masuk, 0)
                        ELSE 0
                    END
                ) AS jml_kirim,
                SUM(
                    COALESCE(t.jumlah_masuk, 0) -
                    CASE
                        WHEN t.tgl_pengembalian_linen IS NOT NULL
                             OR LOWER(TRIM(COALESCE(t.status_pengambilan, ''))) IN ('sudah diambil', 'selesai', 'dikembalikan')
                        THEN COALESCE(t.jumlah_masuk, 0)
                        ELSE 0
                    END
                ) AS selisih
            FROM transaksi_linen t
            LEFT JOIN master_linen l ON t.id_linen = l.id
            LEFT JOIN tb_ruang r ON t.id_ruangan = r.id_ruang
            WHERE t.tgl_penyerahan_linen IS NOT NULL
              AND ({$wherePeriode})
            GROUP BY
                YEAR(t.tgl_penyerahan_linen),
                MONTH(t.tgl_penyerahan_linen),
                UPPER(TRIM(l.nama_linen))
            ORDER BY
                tahun ASC,
                bulan ASC,
                {$orderFieldSql}
                jenis_linen ASC
        ";

        $result = DB::connection('mysqlserver79')->select($sql, $bindings);
    return $result;
        
   }

    /* belum fix */
    // public function getLaporanBulanLinen($bulan1, $tahun1,$bulan2, $tahun2,$bulan3, $tahun3)
    // {
    //     $q = sprintf("SELECT 
    //                 s.tgl_laundry AS 'tgl_laundry',s.tgl_penyerahan_linen AS 'tgl_penyerahan',
    //                 r.nama_ruang AS 'nama_ruang',
    //                 SUM(CASE WHEN a.nama_alat = 'Medikasi set' THEN s.jml_alat ELSE 0 END) AS 'medikasi_set',
    //                 SUM(CASE WHEN a.nama_alat = 'Bak Instrumen Besar' THEN s.jml_alat ELSE 0 END) AS 'bak_instrumen_besar',
    //                 SUM(CASE WHEN a.nama_alat = 'Bak Instrumen Kecil' THEN s.jml_alat ELSE 0 END) AS 'bak_instrumen_kecil',
    //                 SUM(CASE WHEN a.nama_alat = 'Bengkok' THEN s.jml_alat ELSE 0 END) AS 'bengkok',
    //                 SUM(CASE WHEN a.nama_alat = 'Kom' THEN s.jml_alat ELSE 0 END) AS 'kom',
    //                 SUM(CASE WHEN a.nama_alat = 'Gunting' THEN s.jml_alat ELSE 0 END) AS 'gunting',
    //                 SUM(CASE WHEN a.nama_alat = 'Vooder' THEN s.jml_alat ELSE 0 END) AS 'vooder',
    //                 SUM(CASE WHEN a.nama_alat = 'Klem' THEN s.jml_alat ELSE 0 END) AS 'klem',
    //                 SUM(CASE WHEN a.nama_alat = 'Pinset Anatomis' THEN s.jml_alat ELSE 0 END) AS 'pinset_anatomis',
    //                 SUM(CASE WHEN a.nama_alat = 'Pinset Cirugis' THEN s.jml_alat ELSE 0 END) AS 'pinset_cirugis',
    //                 SUM(CASE WHEN a.nama_alat = 'Pinset THT' THEN s.jml_alat ELSE 0 END) AS 'pinset_tht',
    //                 SUM(CASE WHEN a.nama_alat = 'Tounge Spatel' THEN s.jml_alat ELSE 0 END) AS 'tounge_spatel',
    //                 SUM(CASE WHEN a.nama_alat = 'Kassa' THEN s.jml_alat ELSE 0 END) AS 'kassa',
    //                 SUM(CASE WHEN a.nama_alat = 'Spekullum Recta' THEN s.jml_alat ELSE 0 END) AS 'spekullum_recta',
    //                 SUM(CASE WHEN a.nama_alat = 'Diagnostik Set' THEN s.jml_alat ELSE 0 END) AS 'diagnostik_set',
    //                 SUM(CASE WHEN a.nama_alat = 'Obgyn Set' THEN s.jml_alat ELSE 0 END) AS 'obgyn_set',
    //                 SUM(CASE WHEN a.nama_alat = 'Basic Set OK 1/Hernia/APP' THEN s.jml_alat ELSE 0 END) AS 'basic_set_ok_hernia',
    //                 SUM(CASE WHEN a.nama_alat = 'Basic Set OK 2/SC set' THEN s.jml_alat ELSE 0 END) AS 'basic_set_ok_sc',
    //                 SUM(CASE WHEN a.nama_alat = 'Laparatomy Set' THEN s.jml_alat ELSE 0 END) AS 'laparatomy_set',
    //                 SUM(CASE WHEN a.nama_alat = 'Tang Cabut Gigi' THEN s.jml_alat ELSE 0 END) AS 'tang_cabut_gigi',
    //                 SUM(CASE WHEN a.nama_alat = 'Blade Laringoskop' THEN s.jml_alat ELSE 0 END) AS 'blade_laringoskop',
    //                 SUM(CASE WHEN a.nama_alat = 'Ambubag' THEN s.jml_alat ELSE 0 END) AS 'ambubag',
    //                 SUM(CASE WHEN a.nama_alat = 'Masker Sipack' THEN s.jml_alat ELSE 0 END) AS 'masker_sipack',
    //                 SUM(CASE WHEN a.nama_alat = 'selang Ambubag' THEN s.jml_alat ELSE 0 END) AS 'selang_ambubag',
    //                 SUM(CASE WHEN a.nama_alat = 'Selang Suction' THEN s.jml_alat ELSE 0 END) AS 'selang_suction',
    //                 SUM(CASE WHEN a.nama_alat = 'set brathing sirkuit' THEN s.jml_alat ELSE 0 END) AS 'set_brathing_sirkuit',
    //                 SUM(CASE WHEN a.nama_alat = 'Set Ventilator' THEN s.jml_alat ELSE 0 END) AS 'set_ventilator',
    //                 SUM(CASE WHEN a.nama_alat = 'Duk Lubang' THEN s.jml_alat ELSE 0 END) AS 'duk_lubang',
    //                 SUM(CASE WHEN a.nama_alat = 'Root Elevator' THEN s.jml_alat ELSE 0 END) AS 'root_elevator',
    //                 SUM(CASE WHEN a.nama_alat = 'Scapel Handle' THEN s.jml_alat ELSE 0 END) AS 'scapel_handle',
    //                 SUM(CASE WHEN a.nama_alat = 'Kassa Darm Doek' THEN s.jml_alat ELSE 0 END) AS 'kassa_darm_doek',
    //                 SUM(CASE WHEN a.nama_alat = 'Curatage Set' THEN s.jml_alat ELSE 0 END) AS 'curatage_set',
    //                 SUM(CASE WHEN a.nama_alat = 'Breathing Set' THEN s.jml_alat ELSE 0 END) AS 'breathing_set',
    //                 SUM(CASE WHEN a.nama_alat = 'Mandrin' THEN s.jml_alat ELSE 0 END) AS 'mandrin',
    //                 SUM(CASE WHEN a.nama_alat = 'Medikasi Set Ok Besar' THEN s.jml_alat ELSE 0 END) AS 'medikasi_set_ok_besar',
    //                 SUM(CASE WHEN a.nama_alat = 'Medikasi Set Ok Kecil' THEN s.jml_alat ELSE 0 END) AS 'medikasi_set_ok_kecil',
    //                 SUM(CASE WHEN a.nama_alat = 'Heating Set' THEN s.jml_alat ELSE 0 END) AS 'heating_set',
    //                 SUM(CASE WHEN a.nama_alat = 'Cocor bebek ' THEN s.jml_alat ELSE 0 END) AS 'cocor_bebek',
    //                 SUM(CASE WHEN a.nama_alat = 'Gunting THT ' THEN s.jml_alat ELSE 0 END) AS 'gunting_tht',
    //                 SUM(s.jml_alat) AS 'TOTAL'
    //                 FROM steril s
    //                 LEFT JOIN alat a ON s.id_alat = a.id_alat
    //                 LEFT JOIN tb_ruang r ON s.id_ruang = r.id_ruang
    //                 WHERE MONTH(s.tgl_steril) = '%s' AND YEAR(s.tgl_steril) = '%s'
    //                 GROUP BY s.tgl_steril,r.nama_ruang
    //                 UNION ALL
    //                 SELECT 
    //                 s.tgl_steril,s.tgl_penyerahan_alat,
    //                 CONCAT('TOTAL ', s.tgl_steril) AS 'nama_ruang',
    //                 SUM(CASE WHEN a.nama_alat = 'Medikasi set' THEN s.jml_alat ELSE 0 END) AS 'medikasi_set',
    //                 SUM(CASE WHEN a.nama_alat = 'Bak Instrumen Besar' THEN s.jml_alat ELSE 0 END) AS 'bak_instrumen_besar',
    //                 SUM(CASE WHEN a.nama_alat = 'Bak Instrumen Kecil' THEN s.jml_alat ELSE 0 END) AS 'bak_instrumen_kecil',
    //                 SUM(CASE WHEN a.nama_alat = 'Bengkok' THEN s.jml_alat ELSE 0 END) AS 'bengkok',
    //                 SUM(CASE WHEN a.nama_alat = 'Kom' THEN s.jml_alat ELSE 0 END) AS 'kom',
    //                 SUM(CASE WHEN a.nama_alat = 'Gunting' THEN s.jml_alat ELSE 0 END) AS 'gunting',
    //                 SUM(CASE WHEN a.nama_alat = 'Vooder' THEN s.jml_alat ELSE 0 END) AS 'vooder',
    //                 SUM(CASE WHEN a.nama_alat = 'Klem' THEN s.jml_alat ELSE 0 END) AS 'klem',
    //                 SUM(CASE WHEN a.nama_alat = 'Pinset Anatomis' THEN s.jml_alat ELSE 0 END) AS 'pinset_anatomis',
    //                 SUM(CASE WHEN a.nama_alat = 'Pinset Cirugis' THEN s.jml_alat ELSE 0 END) AS 'pinset_cirugis',
    //                 SUM(CASE WHEN a.nama_alat = 'Pinset THT' THEN s.jml_alat ELSE 0 END) AS 'pinset_tht',
    //                 SUM(CASE WHEN a.nama_alat = 'Tounge Spatel' THEN s.jml_alat ELSE 0 END) AS 'tounge_spatel',
    //                 SUM(CASE WHEN a.nama_alat = 'Kassa' THEN s.jml_alat ELSE 0 END) AS 'kassa',
    //                 SUM(CASE WHEN a.nama_alat = 'Spekullum Recta' THEN s.jml_alat ELSE 0 END) AS 'spekullum_recta',
    //                 SUM(CASE WHEN a.nama_alat = 'Diagnostik Set' THEN s.jml_alat ELSE 0 END) AS 'diagnostik_set',
    //                 SUM(CASE WHEN a.nama_alat = 'Obgyn Set' THEN s.jml_alat ELSE 0 END) AS 'obgyn_set',
    //                 SUM(CASE WHEN a.nama_alat = 'Basic Set OK 1/Hernia/APP' THEN s.jml_alat ELSE 0 END) AS 'basic_set_ok_hernia',
    //                 SUM(CASE WHEN a.nama_alat = 'Basic Set OK 2/SC set' THEN s.jml_alat ELSE 0 END) AS 'basic_set_ok_sc',
    //                 SUM(CASE WHEN a.nama_alat = 'Laparatomy Set' THEN s.jml_alat ELSE 0 END) AS 'laparatomy_set',
    //                 SUM(CASE WHEN a.nama_alat = 'Tang Cabut Gigi' THEN s.jml_alat ELSE 0 END) AS 'tang_cabut_gigi',
    //                 SUM(CASE WHEN a.nama_alat = 'Blade Laringoskop' THEN s.jml_alat ELSE 0 END) AS 'blade_laringoskop',
    //                 SUM(CASE WHEN a.nama_alat = 'Ambubag' THEN s.jml_alat ELSE 0 END) AS 'ambubag',
    //                 SUM(CASE WHEN a.nama_alat = 'Masker Sipack' THEN s.jml_alat ELSE 0 END) AS 'masker_sipack',
    //                 SUM(CASE WHEN a.nama_alat = 'selang Ambubag' THEN s.jml_alat ELSE 0 END) AS 'selang_ambubag',
    //                 SUM(CASE WHEN a.nama_alat = 'Selang Suction' THEN s.jml_alat ELSE 0 END) AS 'selang_suction',
    //                 SUM(CASE WHEN a.nama_alat = 'set brathing sirkuit' THEN s.jml_alat ELSE 0 END) AS 'set_brathing_sirkuit',
    //                 SUM(CASE WHEN a.nama_alat = 'Set Ventilator' THEN s.jml_alat ELSE 0 END) AS 'set_ventilator',
    //                 SUM(CASE WHEN a.nama_alat = 'Duk Lubang' THEN s.jml_alat ELSE 0 END) AS 'duk_lubang',
    //                 SUM(CASE WHEN a.nama_alat = 'Root Elevator' THEN s.jml_alat ELSE 0 END) AS 'root_elevator',
    //                 SUM(CASE WHEN a.nama_alat = 'Scapel Handle' THEN s.jml_alat ELSE 0 END) AS 'scapel_handle',
    //                 SUM(CASE WHEN a.nama_alat = 'Kassa Darm Doek' THEN s.jml_alat ELSE 0 END) AS 'kassa_darm_doek',
    //                 SUM(CASE WHEN a.nama_alat = 'Curatage Set' THEN s.jml_alat ELSE 0 END) AS 'curatage_set',
    //                 SUM(CASE WHEN a.nama_alat = 'Breathing Set' THEN s.jml_alat ELSE 0 END) AS 'breathing_set',
    //                 SUM(CASE WHEN a.nama_alat = 'Mandrin' THEN s.jml_alat ELSE 0 END) AS 'mandrin',
    //                 SUM(CASE WHEN a.nama_alat = 'Medikasi Set Ok Besar' THEN s.jml_alat ELSE 0 END) AS 'medikasi_set_ok_besar',
    //                 SUM(CASE WHEN a.nama_alat = 'Medikasi Set Ok Kecil' THEN s.jml_alat ELSE 0 END) AS 'medikasi_set_ok_kecil',
    //                 SUM(CASE WHEN a.nama_alat = 'Heating Set' THEN s.jml_alat ELSE 0 END) AS 'heating_set',
    //                 SUM(CASE WHEN a.nama_alat = 'Cocor bebek ' THEN s.jml_alat ELSE 0 END) AS 'cocor_bebek',
    //                 SUM(CASE WHEN a.nama_alat = 'Gunting THT ' THEN s.jml_alat ELSE 0 END) AS 'gunting_tht',
    //                 SUM(s.jml_alat) AS total
    //                 FROM steril s
    //                 LEFT JOIN alat a ON s.id_alat = a.id_alat
    //                 LEFT JOIN tb_ruang r ON s.id_ruang = r.id_ruang
    //                 WHERE MONTH(s.tgl_steril) = '%s' AND YEAR(s.tgl_steril) = '%s'
    //                 GROUP BY s.tgl_steril
    //                 UNION ALL
    //                 SELECT 
    //                 CONCAT(YEAR(s.tgl_steril), '-', MONTH(s.tgl_steril), '-01') AS tgl_steril,s.tgl_penyerahan_alat,
    //                 CONCAT('TOTAL BULAN ', MONTH(s.tgl_steril)) AS 'nama_ruang',
    //                 SUM(CASE WHEN a.nama_alat = 'Medikasi set' THEN s.jml_alat ELSE 0 END) AS 'medikasi_set',
    //                 SUM(CASE WHEN a.nama_alat = 'Bak Instrumen Besar' THEN s.jml_alat ELSE 0 END) AS 'bak_instrumen_besar',
    //                 SUM(CASE WHEN a.nama_alat = 'Bak Instrumen Kecil' THEN s.jml_alat ELSE 0 END) AS 'bak_instrumen_kecil',
    //                 SUM(CASE WHEN a.nama_alat = 'Bengkok' THEN s.jml_alat ELSE 0 END) AS 'bengkok',
    //                 SUM(CASE WHEN a.nama_alat = 'Kom' THEN s.jml_alat ELSE 0 END) AS 'kom',
    //                 SUM(CASE WHEN a.nama_alat = 'Gunting' THEN s.jml_alat ELSE 0 END) AS 'gunting',
    //                 SUM(CASE WHEN a.nama_alat = 'Vooder' THEN s.jml_alat ELSE 0 END) AS 'vooder',
    //                 SUM(CASE WHEN a.nama_alat = 'Klem' THEN s.jml_alat ELSE 0 END) AS 'klem',
    //                 SUM(CASE WHEN a.nama_alat = 'Pinset Anatomis' THEN s.jml_alat ELSE 0 END) AS 'pinset_anatomis',
    //                 SUM(CASE WHEN a.nama_alat = 'Pinset Cirugis' THEN s.jml_alat ELSE 0 END) AS 'pinset_cirugis',
    //                 SUM(CASE WHEN a.nama_alat = 'Pinset THT' THEN s.jml_alat ELSE 0 END) AS 'pinset_tht',
    //                 SUM(CASE WHEN a.nama_alat = 'Tounge Spatel' THEN s.jml_alat ELSE 0 END) AS 'tounge_spatel',
    //                 SUM(CASE WHEN a.nama_alat = 'Kassa' THEN s.jml_alat ELSE 0 END) AS 'kassa',
    //                 SUM(CASE WHEN a.nama_alat = 'Spekullum Recta' THEN s.jml_alat ELSE 0 END) AS 'spekullum_recta',
    //                 SUM(CASE WHEN a.nama_alat = 'Diagnostik Set' THEN s.jml_alat ELSE 0 END) AS 'diagnostik_set',
    //                 SUM(CASE WHEN a.nama_alat = 'Obgyn Set' THEN s.jml_alat ELSE 0 END) AS 'obgyn_set',
    //                 SUM(CASE WHEN a.nama_alat = 'Basic Set OK 1/Hernia/APP' THEN s.jml_alat ELSE 0 END) AS 'basic_set_ok_hernia',
    //                 SUM(CASE WHEN a.nama_alat = 'Basic Set OK 2/SC set' THEN s.jml_alat ELSE 0 END) AS 'basic_set_ok_sc',
    //                 SUM(CASE WHEN a.nama_alat = 'Laparatomy Set' THEN s.jml_alat ELSE 0 END) AS 'laparatomy_set',
    //                 SUM(CASE WHEN a.nama_alat = 'Tang Cabut Gigi' THEN s.jml_alat ELSE 0 END) AS 'tang_cabut_gigi',
    //                 SUM(CASE WHEN a.nama_alat = 'Blade Laringoskop' THEN s.jml_alat ELSE 0 END) AS 'blade_laringoskop',
    //                 SUM(CASE WHEN a.nama_alat = 'Ambubag' THEN s.jml_alat ELSE 0 END) AS 'ambubag',
    //                 SUM(CASE WHEN a.nama_alat = 'Masker Sipack' THEN s.jml_alat ELSE 0 END) AS 'masker_sipack',
    //                 SUM(CASE WHEN a.nama_alat = 'selang Ambubag' THEN s.jml_alat ELSE 0 END) AS 'selang_ambubag',
    //                 SUM(CASE WHEN a.nama_alat = 'Selang Suction' THEN s.jml_alat ELSE 0 END) AS 'selang_suction',
    //                 SUM(CASE WHEN a.nama_alat = 'set brathing sirkuit' THEN s.jml_alat ELSE 0 END) AS 'set_brathing_sirkuit',
    //                 SUM(CASE WHEN a.nama_alat = 'Set Ventilator' THEN s.jml_alat ELSE 0 END) AS 'set_ventilator',
    //                 SUM(CASE WHEN a.nama_alat = 'Duk Lubang' THEN s.jml_alat ELSE 0 END) AS 'duk_lubang',
    //                 SUM(CASE WHEN a.nama_alat = 'Root Elevator' THEN s.jml_alat ELSE 0 END) AS 'root_elevator',
    //                 SUM(CASE WHEN a.nama_alat = 'Scapel Handle' THEN s.jml_alat ELSE 0 END) AS 'scapel_handle',
    //                 SUM(CASE WHEN a.nama_alat = 'Kassa Darm Doek' THEN s.jml_alat ELSE 0 END) AS 'kassa_darm_doek',
    //                 SUM(CASE WHEN a.nama_alat = 'Curatage Set' THEN s.jml_alat ELSE 0 END) AS 'curatage_set',
    //                 SUM(CASE WHEN a.nama_alat = 'Breathing Set' THEN s.jml_alat ELSE 0 END) AS 'breathing_set',
    //                 SUM(CASE WHEN a.nama_alat = 'Mandrin' THEN s.jml_alat ELSE 0 END) AS 'mandrin',
    //                 SUM(CASE WHEN a.nama_alat = 'Medikasi Set Ok Besar' THEN s.jml_alat ELSE 0 END) AS 'medikasi_set_ok_besar',
    //                 SUM(CASE WHEN a.nama_alat = 'Medikasi Set Ok Kecil' THEN s.jml_alat ELSE 0 END) AS 'medikasi_set_ok_kecil',
    //                 SUM(CASE WHEN a.nama_alat = 'Heating Set' THEN s.jml_alat ELSE 0 END) AS 'heating_set',
    //                 SUM(CASE WHEN a.nama_alat = 'Cocor bebek ' THEN s.jml_alat ELSE 0 END) AS 'cocor_bebek',
    //                 SUM(CASE WHEN a.nama_alat = 'Gunting THT ' THEN s.jml_alat ELSE 0 END) AS 'gunting_tht',
    //                 SUM(s.jml_alat) AS total
    //                 FROM steril s
    //                 LEFT JOIN alat a ON s.id_alat = a.id_alat
    //                 LEFT JOIN tb_ruang r ON s.id_ruang = r.id_ruang
    //                 WHERE MONTH(s.tgl_steril) = '%s' AND YEAR(s.tgl_steril) = '%s'
    //                 GROUP BY MONTH(s.tgl_steril)
    //                 ORDER BY tgl_steril, CASE WHEN nama_ruang = 'TOTAL' THEN 1 ELSE 0 END, nama_ruang ", $bulan1, $tahun1,$bulan2, $tahun2,$bulan3, $tahun3);
    //     $result = DB::connection('mysqlserver79')->select($q);
    //     return $result;
    // }

}
