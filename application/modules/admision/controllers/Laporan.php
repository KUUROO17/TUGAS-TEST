<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Laporan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('LaporanModel');
    }

    public function kunjungan_poliklinik()
    {
        $data['selected_tahun'] = $this->input->get('tahun') ?? date('Y');
        $result = $this->LaporanModel->kunjungan_poliklinik($data['selected_tahun']);

        // mapping data jadi array: [nama_poli][bulan] = jumlah
        $kunjungan = [];
        foreach ($result as $row) {
            $kunjungan[$row->nama_poliklinik][(int)$row->bulan] = (int)$row->jumlah;
        }

        $data['kunjungan'] = $kunjungan;
        $this->template->render('admision.laporan.kunjungan_poliklinik', $data);
    }

}
