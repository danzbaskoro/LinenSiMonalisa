<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Models\Exception;

class LaundryDb extends Model
{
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

}
