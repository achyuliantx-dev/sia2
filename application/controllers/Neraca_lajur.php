<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Neraca_lajur extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        //is_login();
        $this->load->model('Neraca_lajur_model');
        $this->load->library('form_validation');        
	   $this->load->library('datatables');
    }

    public function index()
    {
        $this->template->load('template','neraca_lajur/neraca_lajur_list');
    } 
    
    public function json() {
        header('Content-Type: application/json');
        echo $this->Neraca_lajur_model->json();
    }

    public function read($id) 
    {
        $row = $this->Neraca_lajur_model->get_by_id($id);
        if ($row) {
            $data = array(
        		'id_neraca_lajur' => $row->id_neraca_lajur,
        		'id_buku_besar' => $row->id_buku_besar,
        		'tanggal_transaksi' => $row->tanggal_transaksi,
        		'debit' => $row->debit,
        		'kredit' => $row->kredit,
	       );
            $this->template->load('template','neraca_lajur/neraca_lajur_read', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('neraca_lajur'));
        }
    }

    public function create() 
    {
        $data = array(
            'button' => 'Create',
            'action' => site_url('neraca_lajur/create_action'),
	    'id_neraca_lajur' => set_value('id_neraca_lajur'),
	    'id_buku_besar' => set_value('id_buku_besar'),
	    'tanggal_transaksi' => set_value('tanggal_transaksi'),
	    'debit' => set_value('debit'),
	    'kredit' => set_value('kredit'),
	);
        $this->template->load('template','neraca_lajur/neraca_lajur_form', $data);
    }
    
    public function create_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
		'id_buku_besar' => $this->input->post('id_buku_besar',TRUE),
		'tanggal_transaksi' => $this->input->post('tanggal_transaksi',TRUE),
		'debit' => $this->input->post('debit',TRUE),
		'kredit' => $this->input->post('kredit',TRUE),
	    );

            $this->Neraca_lajur_model->insert($data);
            $this->session->set_flashdata('message', 'Create Record Success 2');
            redirect(site_url('neraca_lajur'));
        }
    }
    
    public function update($id) 
    {
        $row = $this->Neraca_lajur_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('neraca_lajur/update_action'),
		'id_neraca_lajur' => set_value('id_neraca_lajur', $row->id_neraca_lajur),
		'id_buku_besar' => set_value('id_buku_besar', $row->id_buku_besar),
		'tanggal_transaksi' => set_value('tanggal_transaksi', $row->tanggal_transaksi),
		'debit' => set_value('debit', $row->debit),
		'kredit' => set_value('kredit', $row->kredit),
	    );
            $this->template->load('template','neraca_lajur/neraca_lajur_form', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('neraca_lajur'));
        }
    }
    
    public function update_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('id_neraca_lajur', TRUE));
        } else {
            $data = array(
		'id_buku_besar' => $this->input->post('id_buku_besar',TRUE),
		'tanggal_transaksi' => $this->input->post('tanggal_transaksi',TRUE),
		'debit' => $this->input->post('debit',TRUE),
		'kredit' => $this->input->post('kredit',TRUE),
	    );

            $this->Neraca_lajur_model->update($this->input->post('id_neraca_lajur', TRUE), $data);
            $this->session->set_flashdata('message', 'Update Record Success');
            redirect(site_url('neraca_lajur'));
        }
    }
    
    public function delete($id) 
    {
        $row = $this->Neraca_lajur_model->get_by_id($id);

        if ($row) {
            $this->Neraca_lajur_model->delete($id);
            $this->session->set_flashdata('message', 'Delete Record Success');
            redirect(site_url('neraca_lajur'));
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('neraca_lajur'));
        }
    }

   public function cetak_pdf($bulan) {
        $bulanx = ltrim($bulan, ".js");
        $laporan = $this->Neraca_lajur_model->get_laporan_by_month($bulanx);

        if ($laporan) {
            $data['laporan'] = $laporan;
            $this->load->view('neraca_lajur/cetakpdf', $data);
        } else {
            echo "gagal";
        }
    }

    public function _rules() 
    {
	$this->form_validation->set_rules('id_buku_besar', 'id buku besar', 'trim|required');
	$this->form_validation->set_rules('tanggal_transaksi', 'tanggal transaksi', 'trim|required');
	$this->form_validation->set_rules('debit', 'debit', 'trim|required|numeric');
	$this->form_validation->set_rules('kredit', 'kredit', 'trim|required|numeric');

	$this->form_validation->set_rules('id_neraca_lajur', 'id_neraca_lajur', 'trim');
	$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

}

/* End of file Neraca_lajur.php */
/* Location: ./application/controllers/Neraca_lajur.php */
/* Please DO NOT modify this information : */
/* Generated by Harviacode Codeigniter CRUD Generator 2023-08-08 02:12:31 */
/* http://harviacode.com */