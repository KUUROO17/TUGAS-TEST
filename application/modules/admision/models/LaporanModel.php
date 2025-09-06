<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class LaporanModel extends CI_Model
{
    public function kunjungan_poliklinik($tahun)
    {
        $query = $this->db->query("
            SELECT 
                po.nama_poliklinik,
                MONTH(p.tgl_berobat) AS bulan,
                COUNT(p.id_pendaftaran) AS jumlah
            FROM tbl_pendaftaran p
            JOIN tbl_poliklinik po ON po.id_poliklinik = p.id_poliklinik
            WHERE CAST(YEAR(p.tgl_berobat) AS UNSIGNED) = ?
            GROUP BY po.nama_poliklinik, MONTH(p.tgl_berobat)
            ORDER BY po.nama_poliklinik, bulan
        ", [$tahun]);

        return $query->result();
    }
}
