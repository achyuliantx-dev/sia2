<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Perubahan_modal extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        //is_login();
        $this->load->model(array('Perubahan_modal_model'));
        $this->load->library('form_validation');        
	    $this->load->library('datatables');
    }

    public function index()
    {
        $this->template->load('template','perubahan_modal/perubahan_modal_list');
    } 
    
    public function json() {
        header('Content-Type: application/json');
        echo $this->Perubahan_modal_model->json();
    }

    public function cetak_pdf($bulan) {
        $bulanx = ltrim($bulan, ".js");
        $laporan = $this->Perubahan_modal_model->get_laporan_by_month($bulanx);

        if ($laporan) {
            $data['laporan'] = $laporan;
            $this->load->view('perubahan_modal/cetakpdf', $data);
        } else {
            echo "gagal";
        }
    }

    public function simpan_perubahan_modal() {
        $hari_ini = new DateTime(); 
        $tanggal_sekarang = $hari_ini->format('Y-m-d'); 
        $jam_sekarang = $hari_ini->format('H:i:s'); 
        $akhir_tahun = $tanggal_sekarang === date('Y-12-31');  
        $waktu_sekarang = new DateTime($jam_sekarang);
        $akhir_periode_hari = $waktu_sekarang >= new DateTime('00:05:00') && $waktu_sekarang <= new DateTime('23:57:00');

        // Ubah kondisi ke $tanggal_sekarang untuk testing
        if ($akhir_tahun && $akhir_periode_hari) {
            $id_perubahan_modal = $this->Perubahan_modal_model->kode_perubahan_modal();
            $tanggal_perubahan = date('Y-m-t H:i:s');
            $modal_awal = $this->Perubahan_modal_model->hitung_modal_awal();
            $total_laba_bersih = $this->Perubahan_modal_model->hitung_total_laba_bersih();
            $modal_akhir = $modal_awal + $total_laba_bersih;
            
            $input_result = $this->Perubahan_modal_model->input_perubahan_modal($id_perubahan_modal, $tanggal_perubahan, $modal_awal, $total_laba_bersih, $modal_akhir);
            if ($input_result) {
                echo json_encode(array('status' => 'success')); 
            }
        } 
    }


    public function read($id) 
    {
        $row = $this->Perubahan_modal_model->get_by_id($id);
        if ($row) {
            $data = array(
    		'id_perubahan_modal' => $row->id_perubahan_modal,
    		'tanggal_perubahan' => $row->tanggal_perubahan,
    		'modal_awal' => $row->modal_awal,
            'total_laba_bersih' => $row->total_laba_bersih,
            'modal_akhir' => $row->modal_akhir
	    );
            $this->template->load('template','perubahan_modal/perubahan_modal_read', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('perubahan_modal'));
        }
    }
}
