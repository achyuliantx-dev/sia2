<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Laporan_stok_produk extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        //is_login();
        $this->load->model(array('Laporan_stok_produk_model', 'Produk_model'));
        $this->load->library('form_validation');        
	   $this->load->library('datatables');
    }

    public function index()
    {
        $data['title'] = 'Data Laporan Stok Produk';
        $this->template->load('template','laporan_stok_produk/laporan_stok_produk_list',$data);
    } 
    
     public function filter_produk()
    {
        $id_produk = $this->input->post('id_produk');
        $result = $this->Laporan_stok_produk_model->filter_produk($id_produk);
        if ($result) {
            echo json_encode($result);
        } else {
            echo json_encode(['error' => 'Produk tidak ditemukan']);
        }
    }

    public function get_jumlah_terjual()
    {
        $id_produk = $this->input->post('id_produk');
        $jumlah_terjual = $this->Laporan_stok_produk_model->get_jumlah_terjual($id_produk);
        echo json_encode(['jumlah_terjual' => $jumlah_terjual]);
    }


    public function json() {
        header('Content-Type: application/json');
        echo $this->Laporan_stok_produk_model->json();
    }

    public function read($id) 
    {
        $row = $this->Laporan_stok_produk_model->get_by_id($id);
        if ($row) {
            $data = array(
		'id_laporan' => $row->id_laporan, 
		'id_produk' => $row->id_produk,
		'nama_produk' => $row->nama_produk,
		'stok_awal' => $row->stok_awal,
        'jumlah_terjual' => $row->jumlah_terjual,
        'stok_akhir' => $row->stok_akhir,
        'tanggal_laporan' => $row->tanggal_laporan
	    );
            $this->template->load('template','laporan_stok_produk/laporan_stok_produk_read', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('laporan_stok_produk'));
        }
    }

    public function create() 
    {
        $id = $this->Laporan_stok_produk_model->kode_laporan();
        $produk_data = $this->Produk_model->data();
        $data = array(
            'button' => 'Create',
            'action' => site_url('laporan_stok_produk/create_action'),
            'id_laporan' => $id,
    	    'id_produk' => set_value('id_produk'),
    	    'nama_produk' => set_value('nama_produk'),
    	    'stok_awal' => set_value('stok_awal'),
            'jumlah_terjual' => set_value('jumlah_terjual'),
            'stok_akhir' => set_value('stok_akhir'),
            'tanggal_laporan' => set_value('tanggal_laporan'),
            'dtproduk' => $produk_data,
	);
        $this->template->load('template','laporan_stok_produk/laporan_stok_produk_form', $data);
    }
    
   public function create_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
                'id_laporan' => $this->input->post('id_laporan', TRUE),
                'id_produk' => $this->input->post('id_produk', TRUE),
                'nama_produk' => $this->input->post('nama_produk', TRUE),
                'stok_awal' => $this->input->post('stok_awal', TRUE),
                'stok_akhir' => $this->input->post('stok_akhir', TRUE),
                'jumlah_terjual' => $this->input->post('jumlah_terjual', TRUE),
                'tanggal_laporan' => $this->input->post('tanggal_laporan', TRUE),
            );

            $this->Laporan_stok_produk_model->insert($data);
            $this->session->set_flashdata('message', 'Create Record Success 2');
            redirect(site_url('laporan_stok_produk'));
        }
    }


    
    public function update($id) 
    {
        $row = $this->Laporan_stok_produk_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('laporan_stok_produk/update_action'),
        		'id_laporan' => set_value('id_laporan', $row->id_laporan),
        		'id_produk' => set_value('id_produk', $row->id_produk),
        		'nama_produk' => set_value('nama_produk', $row->nama_produk),
        		'stok_awal' => set_value('stok_awal', $row->stok_awal),
                'jumlah_terjual' => set_value('jumlah_terjual', $row->jumlah_terjual),
                'stok_akhir' => set_value('stok_akhir', $row->stok_akhir),
                'tanggal_laporan' => set_value('tanggal_laporan', $row->tanggal_laporan),
	    );
            $this->template->load('template','laporan_stok_produk/laporan_stok_produk_form', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('laporan_stok_produk'));
        }
    }
    
    public function update_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('id_laporan', TRUE));
        } else {
            $data = array(
    		'id_produk' => $this->input->post('id_produk',TRUE),
            'nama_produk' => $this->input->post('nama_produk',TRUE),
            'stok_awal' => $this->input->post('stok_awal',TRUE),
            'jumlah_terjual' => $this->input->post('jumlah_terjual',TRUE),
            'stok_akhir' => $this->input->post('stok_akhir',TRUE),
            'tanggal_laporan' => $this->input->post('tanggal_laporan',TRUE),
	    );

            $this->Laporan_stok_produk_model->update($this->input->post('id_laporan', TRUE), $data);
            $this->session->set_flashdata('message', 'Update Record Success');
            redirect(site_url('laporan_stok_produk'));
        }
    }
    
    public function delete($id) 
    {
        $row = $this->Laporan_stok_produk_model->get_by_id($id);

        if ($row) {
            $this->Laporan_stok_produk_model->delete($id);
            $this->session->set_flashdata('message', 'Delete Record Success');
            redirect(site_url('laporan_stok_produk'));
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('laporan_stok_produk'));
        }
    }

    public function cetak_pdf() {
        $bulan = $this->input->post('bulan');
        $data['laporan'] = $this->Laporan_stok_produk_model->get_laporan_by_month($bulan);
        $this->load->view('laporan_stok_produk/cetakpdf', $data);
    }

    // public function cetakpdf(){
    //     $data["laporan"] = $this->Laporan_stok_produk_model->data();
    //     $this->load->library('Pdf');
    //     $this->load->view('laporan_stok_produk/cetakpdf', $data);
    // }



    public function _rules() 
    {
	$this->form_validation->set_rules('id_produk', 'id_produk', 'trim|required');
	$this->form_validation->set_rules('nama_produk', 'nama_produk', 'trim|required');
	$this->form_validation->set_rules('stok_awal', 'stok_awal', 'trim|required|numeric');
    $this->form_validation->set_rules('jumlah_terjual', 'jumlah_terjual', 'trim|numeric');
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