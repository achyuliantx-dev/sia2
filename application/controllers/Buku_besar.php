<?php

if (!defined('BASEPATH'))
exit('No direct script access allowed');

class Buku_besar extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        //is_login();
        $this->load->model('Buku_besar_model');
        $this->load->library('form_validation');        
	$this->load->library('datatables');
    }

    public function index()
    {
        $this->template->load('template','buku_besar/buku_besar_list');
    } 
    
    public function json() {
        header('Content-Type: application/json');
        echo $this->Buku_besar_model->json();
    }

    public function read($id) 
    {
        $row = $this->Buku_besar_model->get_by_id($id);
        if ($row) {
            $data = array(
        		'id_buku_besar' => $row->id_buku_besar,
        		'id_akun' => $row->id_akun,
        		'tanggal_transaksi' => $row->tanggal_transaksi,
        		'saldo_awal' => $row->saldo_awal,
        		'debit' => $row->debit,
        		'kredit' => $row->kredit,
        		'saldo_akhir' => $row->saldo_akhir,
	        );
            $this->template->load('template','buku_besar/buku_besar_read', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('buku_besar'));
        }
    }

    public function create() 
    {
        $data = array(
            'button' => 'Create',
            'action' => site_url('buku_besar/create_action'),
    	    'id_buku_besar' => set_value('id_buku_besar'),
    	    'id_akun' => set_value('id_akun'),
    	    'tanggal_transaksi' => set_value('tanggal_transaksi'),
    	    'saldo_awal' => set_value('saldo_awal'),
    	    'debit' => set_value('debit'),
    	    'kredit' => set_value('kredit'),
    	    'saldo_akhir' => set_value('saldo_akhir'),
	);
        $this->template->load('template','buku_besar/buku_besar_form', $data);
    }
    
    public function create_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
    		'id_akun' => $this->input->post('id_akun',TRUE),
    		'tanggal_transaksi' => $this->input->post('tanggal_transaksi',TRUE),
    		'saldo_awal' => $this->input->post('saldo_awal',TRUE),
    		'debit' => $this->input->post('debit',TRUE),
    		'kredit' => $this->input->post('kredit',TRUE),
    		'saldo_akhir' => $this->input->post('saldo_akhir',TRUE),
	    );

            $this->Buku_besar_model->insert($data);
            $this->session->set_flashdata('message', 'Create Record Success 2');
            redirect(site_url('buku_besar'));
        }
    }
    
    public function update($id) 
    {
        $row = $this->Buku_besar_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('buku_besar/update_action'),
        		'id_buku_besar' => set_value('id_buku_besar', $row->id_buku_besar),
        		'id_akun' => set_value('id_akun', $row->id_akun),
        		'tanggal_transaksi' => set_value('tanggal_transaksi', $row->tanggal_transaksi),
        		'saldo_awal' => set_value('saldo_awal', $row->saldo_awal),
        		'debit' => set_value('debit', $row->debit),
        		'kredit' => set_value('kredit', $row->kredit),
        		'saldo_akhir' => set_value('saldo_akhir', $row->saldo_akhir),
	    );
            $this->template->load('template','buku_besar/buku_besar_form', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('buku_besar'));
        }
    }
    
    public function update_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('id_buku_besar', TRUE));
        } else {
            $data = array(
		'id_akun' => $this->input->post('id_akun',TRUE),
		'tanggal_transaksi' => $this->input->post('tanggal_transaksi',TRUE),
		'saldo_awal' => $this->input->post('saldo_awal',TRUE),
		'debit' => $this->input->post('debit',TRUE),
		'kredit' => $this->input->post('kredit',TRUE),
		'saldo_akhir' => $this->input->post('saldo_akhir',TRUE),
	    );

            $this->Buku_besar_model->update($this->input->post('id_buku_besar', TRUE), $data);
            $this->session->set_flashdata('message', 'Update Record Success');
            redirect(site_url('buku_besar'));
        }
    }
    
    public function delete($id) 
    {
        $row = $this->Buku_besar_model->get_by_id($id);

        if ($row) {
            $this->Buku_besar_model->delete($id);
            $this->session->set_flashdata('message', 'Delete Record Success');
            redirect(site_url('buku_besar'));
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('buku_besar'));
        }
    }

    public function cetak_pdf($bulan) {
        $bulanx = ltrim($bulan, ".js");
        $laporan = $this->Buku_besar_model->get_laporan_by_month($bulanx);

        if ($laporan) {
            $data['laporan'] = $laporan;
            $this->load->view('buku_besar/cetakpdf', $data);
        } else {
            echo "gagal";
        }
    }

    public function _rules() 
    {
	$this->form_validation->set_rules('id_akun', 'id akun', 'trim|required');
	$this->form_validation->set_rules('tanggal_transaksi', 'tanggal transaksi', 'trim|required');
	$this->form_validation->set_rules('saldo_awal', 'saldo awal', 'trim|required|numeric');
	$this->form_validation->set_rules('debit', 'debit', 'trim|required|numeric');
	$this->form_validation->set_rules('kredit', 'kredit', 'trim|required|numeric');
	$this->form_validation->set_rules('saldo_akhir', 'saldo akhir', 'trim|required|numeric');

	$this->form_validation->set_rules('id_buku_besar', 'id_buku_besar', 'trim');
	$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

}

/* End of file Buku_besar.php */
/* Location: ./application/controllers/Buku_besar.php */
/* Please DO NOT modify this information : */
/* Generated by Harviacode Codeigniter CRUD Generator 2023-08-08 02:12:31 */
/* http://harviacode.com */