<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Laporan_keuangan extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        //is_login();
        $this->load->model('Laporan_keuangan_model');
        $this->load->library('form_validation');        
	$this->load->library('datatables');
    }

    public function index()
    {
        $this->template->load('template','laporan_keuangan/laporan_keuangan_list');
    } 
    
    public function json() {
        header('Content-Type: application/json');
        echo $this->Laporan_keuangan_model->json();
    }

    public function read($id) 
    {
        $row = $this->Laporan_keuangan_model->get_by_id($id);
        if ($row) {
            $data = array(
		'id_laporan' => $row->id_laporan,
		'tanggal_laporan' => $row->tanggal_laporan,
		'pendapatan' => $row->pendapatan,
		'harga_pokok_penjualan' => $row->harga_pokok_penjualan,
		'laba_kotor' => $row->laba_kotor,
		'biaya_operasional' => $row->biaya_operasional,
		'laba_bersih' => $row->laba_bersih,
	    );
            $this->template->load('template','laporan_keuangan/laporan_keuangan_read', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('laporan_keuangan'));
        }
    }

    public function create() 
    {
        $data = array(
            'button' => 'Create',
            'action' => site_url('laporan_keuangan/create_action'),
	    'id_laporan' => set_value('id_laporan'),
	    'tanggal_laporan' => set_value('tanggal_laporan'),
	    'pendapatan' => set_value('pendapatan'),
	    'harga_pokok_penjualan' => set_value('harga_pokok_penjualan'),
	    'laba_kotor' => set_value('laba_kotor'),
	    'biaya_operasional' => set_value('biaya_operasional'),
	    'laba_bersih' => set_value('laba_bersih'),
	);
        $this->template->load('template','laporan_keuangan/laporan_keuangan_form', $data);
    }
    
    public function create_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
		'tanggal_laporan' => $this->input->post('tanggal_laporan',TRUE),
		'pendapatan' => $this->input->post('pendapatan',TRUE),
		'harga_pokok_penjualan' => $this->input->post('harga_pokok_penjualan',TRUE),
		'laba_kotor' => $this->input->post('laba_kotor',TRUE),
		'biaya_operasional' => $this->input->post('biaya_operasional',TRUE),
		'laba_bersih' => $this->input->post('laba_bersih',TRUE),
	    );

            $this->Laporan_keuangan_model->insert($data);
            $this->session->set_flashdata('message', 'Create Record Success 2');
            redirect(site_url('laporan_keuangan'));
        }
    }
    
    public function update($id) 
    {
        $row = $this->Laporan_keuangan_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('laporan_keuangan/update_action'),
		'id_laporan' => set_value('id_laporan', $row->id_laporan),
		'tanggal_laporan' => set_value('tanggal_laporan', $row->tanggal_laporan),
		'pendapatan' => set_value('pendapatan', $row->pendapatan),
		'harga_pokok_penjualan' => set_value('harga_pokok_penjualan', $row->harga_pokok_penjualan),
		'laba_kotor' => set_value('laba_kotor', $row->laba_kotor),
		'biaya_operasional' => set_value('biaya_operasional', $row->biaya_operasional),
		'laba_bersih' => set_value('laba_bersih', $row->laba_bersih),
	    );
            $this->template->load('template','laporan_keuangan/laporan_keuangan_form', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('laporan_keuangan'));
        }
    }
    
    public function update_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('id_laporan', TRUE));
        } else {
            $data = array(
		'tanggal_laporan' => $this->input->post('tanggal_laporan',TRUE),
		'pendapatan' => $this->input->post('pendapatan',TRUE),
		'harga_pokok_penjualan' => $this->input->post('harga_pokok_penjualan',TRUE),
		'laba_kotor' => $this->input->post('laba_kotor',TRUE),
		'biaya_operasional' => $this->input->post('biaya_operasional',TRUE),
		'laba_bersih' => $this->input->post('laba_bersih',TRUE),
	    );

            $this->Laporan_keuangan_model->update($this->input->post('id_laporan', TRUE), $data);
            $this->session->set_flashdata('message', 'Update Record Success');
            redirect(site_url('laporan_keuangan'));
        }
    }
    
    public function delete($id) 
    {
        $row = $this->Laporan_keuangan_model->get_by_id($id);

        if ($row) {
            $this->Laporan_keuangan_model->delete($id);
            $this->session->set_flashdata('message', 'Delete Record Success');
            redirect(site_url('laporan_keuangan'));
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('laporan_keuangan'));
        }
    }

    public function _rules() 
    {
	$this->form_validation->set_rules('tanggal_laporan', 'tanggal laporan', 'trim|required');
	$this->form_validation->set_rules('pendapatan', 'pendapatan', 'trim|required|numeric');
	$this->form_validation->set_rules('harga_pokok_penjualan', 'harga pokok penjualan', 'trim|required|numeric');
	$this->form_validation->set_rules('laba_kotor', 'laba kotor', 'trim|required|numeric');
	$this->form_validation->set_rules('biaya_operasional', 'biaya operasional', 'trim|required|numeric');
	$this->form_validation->set_rules('laba_bersih', 'laba bersih', 'trim|required|numeric');

	$this->form_validation->set_rules('id_laporan', 'id_laporan', 'trim');
	$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

}

/* End of file Laporan_keuangan.php */
/* Location: ./application/controllers/Laporan_keuangan.php */
/* Please DO NOT modify this information : */
/* Generated by Harviacode Codeigniter CRUD Generator 2023-08-08 02:12:31 */
/* http://harviacode.com */