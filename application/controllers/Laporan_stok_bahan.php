<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Laporan_stok_bahan extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        //is_login();
        $this->load->model(array('Laporan_stok_bahan_model', 'Bahan_model'));
        $this->load->library('form_validation');        
	   $this->load->library('datatables');
    }

    public function index()
    {
        $data['title'] = 'Data Laporan Stok Bahan';
        $this->template->load('template','laporan_stok_bahan/laporan_stok_bahan_list',$data);
    } 
    
     public function filter_bahan()
    {
        $id_bahan = $this->input->post('id_bahan');
        $result = $this->Laporan_stok_bahan_model->filter_bahan($id_bahan);
        if ($result) {
            echo json_encode($result);
        } else {
            echo json_encode(['error' => 'Bahan tidak ditemukan']);
        }
    }

    public function get_jumlah_beli()
    {
        $id_bahan = $this->input->post('id_bahan');
        $jumlah_beli = $this->Laporan_stok_bahan_model->get_jumlah_beli($id_bahan);
        echo json_encode(['jumlah_beli' => $jumlah_beli]);
    }


    public function json() {
        header('Content-Type: application/json');
        echo $this->Laporan_stok_bahan_model->json();
    }

    public function read($id) 
    {
        $row = $this->Laporan_stok_bahan_model->get_by_id($id);
        if ($row) {
            $data = array(
		'id_laporan' => $row->id_laporan, 
		'id_bahan' => $row->id_bahan,
		'nama_bahan' => $row->nama_bahan,
		'stok_awal' => $row->stok_awal,
        'jumlah_beli' => $row->jumlah_beli,
        'stok_akhir' => $row->stok_akhir,
        'tanggal_laporan' => $row->tanggal_laporan
	    );
            $this->template->load('template','laporan_stok_bahan/laporan_stok_bahan_read', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('Laporan_stok_bahan'));
        }
    }

    public function create() 
    {
        $id = $this->Laporan_stok_bahan_model->kode_laporan();
        $bahan_data = $this->Bahan_model->data();
        $data = array(
            'button' => 'Create',
            'action' => site_url('Laporan_stok_bahan/create_action'),
            'id_laporan' => $id,
    	    'id_bahan' => set_value('id_bahan'),
    	    'nama_bahan' => set_value('nama_bahan'),
    	    'stok_awal' => set_value('stok_awal'),
            'jumlah_beli' => set_value('jumlah_beli'),
            'stok_akhir' => set_value('stok_akhir'),
            'tanggal_laporan' => set_value('tanggal_laporan'),
            'dtbahan' => $bahan_data,
	);
        $this->template->load('template','laporan_stok_bahan/laporan_stok_bahan_form', $data);
    }
    
   public function create_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
                'id_laporan' => $this->input->post('id_laporan', TRUE),
                'id_bahan' => $this->input->post('id_bahan', TRUE),
                'nama_bahan' => $this->input->post('nama_bahan', TRUE),
                'stok_awal' => $this->input->post('stok_awal', TRUE),
                'jumlah_beli' => $this->input->post('jumlah_beli', TRUE),
                'stok_akhir' => $this->input->post('stok_akhir', TRUE),
                'tanggal_laporan' => $this->input->post('tanggal_laporan', TRUE),
            );

            $this->Laporan_stok_bahan_model->insert($data);
            $this->session->set_flashdata('message', 'Create Record Success 2');
            redirect(site_url('Laporan_stok_bahan'));
        }
    }

    public function update($id) 
    {
        $row = $this->Laporan_stok_bahan_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('Laporan_stok_bahan/update_action'),
        		'id_laporan' => set_value('id_laporan', $row->id_laporan),
        		'id_bahan' => set_value('id_bahan', $row->id_bahan),
        		'nama_bahan' => set_value('nama_bahan', $row->nama_bahan),
        		'stok_awal' => set_value('stok_awal', $row->stok_awal),
                'jumlah_beli' => set_value('jumlah_beli', $row->jumlah_beli),
                'stok_akhir' => set_value('stok_akhir', $row->stok_akhir),
                'tanggal_laporan' => set_value('tanggal_laporan', $row->tanggal_laporan),
	    );
            $this->template->load('template','laporan_stok_bahan/laporan_stok_bahan_form', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('Laporan_stok_bahan'));
        }
    }
    
    public function update_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('id_laporan', TRUE));
        } else {
            $data = array(
    		'id_bahan' => $this->input->post('id_bahan',TRUE),
            'nama_bahan' => $this->input->post('nama_bahan',TRUE),
            'stok_awal' => $this->input->post('stok_awal',TRUE),
            'jumlah_beli' => $this->input->post('jumlah_beli',TRUE),
            'stok_akhir' => $this->input->post('stok_akhir',TRUE),
            'tanggal_laporan' => $this->input->post('tanggal_laporan',TRUE),
	    );

            $this->Laporan_stok_bahan_model->update($this->input->post('id_laporan', TRUE), $data);
            $this->session->set_flashdata('message', 'Update Record Success');
            redirect(site_url('Laporan_stok_bahan'));
        }
    }
    
    public function delete($id) 
    {
        $row = $this->Laporan_stok_bahan_model->get_by_id($id);

        if ($row) {
            $this->Laporan_stok_bahan_model->delete($id);
            $this->session->set_flashdata('message', 'Delete Record Success');
            redirect(site_url('Laporan_stok_bahan'));
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('Laporan_stok_bahan'));
        }
    }

    public function _rules() 
    {
	$this->form_validation->set_rules('id_bahan', 'id_bahan', 'trim|required');
	$this->form_validation->set_rules('nama_bahan', 'nama_bahan', 'trim|required');
	$this->form_validation->set_rules('stok_awal', 'stok_awal', 'trim|required|numeric');
    $this->form_validation->set_rules('jumlah_beli', 'jumlah_beli', 'trim|numeric');
    $this->form_validation->set_rules('stok_akhir', 'stok_akhir', 'trim|required|numeric');
    $this->form_validation->set_rules('tanggal_laporan', 'tanggal_laporan', 'trim|required|date');
   
	$this->form_validation->set_rules('id_laporan', 'id_laporan', 'trim');
	$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

}

/* End of file Penjualan.php */
/* Location: ./application/controllers/Penjualan.php */
/* Please DO NOT modify this information : */
/* Generated by Harviacode Codeigniter CRUD Generator 2023-08-10 02:13:42 */
/* http://harviacode.com */