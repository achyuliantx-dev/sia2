<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Detail_penjualan extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        //is_login();
        $this->load->model('Detail_penjualan_model');
        $this->load->library('form_validation');        
	$this->load->library('datatables');
    }

    public function index()
    {
        $this->template->load('template','detail_penjualan/detail_penjualan_list');
    } 
    
    public function json() {
        header('Content-Type: application/json');
        echo $this->Detail_penjualan_model->json();
    }

    public function read($id) 
    {
        $row = $this->Detail_penjualan_model->get_by_id($id);
        if ($row) {
            $data = array(
		'id_detail_penjualan' => $row->id_detail_penjualan,
		'id_penjualan' => $row->id_penjualan,
		'id_produk' => $row->id_produk,
        'nama_produk' => $row->nama_produk,
		'jumlah' => $row->jumlah,
		'harga_jual' => $row->harga_jual,
		'total_harga' => $row->sub_total,
	    );
            $this->template->load('template','detail_penjualan/detail_penjualan_read', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('detail_penjualan'));
        }
    }

    public function create() 
    {
        $data = array(
            'button' => 'Create',
            'action' => site_url('detail_penjualan/create_action'),
	    'id_detail_penjualan' => set_value('id_detail_penjualan'),
	    'id_penjualan' => set_value('id_penjualan'),
	    'id_produk' => set_value('id_produk'),
	    'jumlah' => set_value('jumlah'),
	    'harga_jual' => set_value('harga_jual'),
	    'total_harga' => set_value('total_harga'),
	);
        $this->template->load('template','detail_penjualan/detail_penjualan_form', $data);
    }
    
    public function create_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
		'id_penjualan' => $this->input->post('id_penjualan',TRUE),
		'id_produk' => $this->input->post('id_produk',TRUE),
		'jumlah' => $this->input->post('jumlah',TRUE),
		'harga_jual' => $this->input->post('harga_jual',TRUE),
		'total_harga' => $this->input->post('total_harga',TRUE),
	    );

            $this->Detail_penjualan_model->insert($data);
            $this->session->set_flashdata('message', 'Create Record Success 2');
            redirect(site_url('detail_penjualan'));
        }
    }
    
    public function update($id) 
    {
        $row = $this->Detail_penjualan_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('detail_penjualan/update_action'),
		'id_detail_penjualan' => set_value('id_detail_penjualan', $row->id_detail_penjualan),
		'id_penjualan' => set_value('id_penjualan', $row->id_penjualan),
		'id_produk' => set_value('id_produk', $row->id_produk),
		'jumlah' => set_value('jumlah', $row->jumlah),
		'harga_jual' => set_value('harga_jual', $row->harga_jual),
		'total_harga' => set_value('total_harga', $row->total_harga),
	    );
            $this->template->load('template','detail_penjualan/detail_penjualan_form', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('detail_penjualan'));
        }
    }
    
    public function update_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('id_detail_penjualan', TRUE));
        } else {
            $data = array(
		'id_penjualan' => $this->input->post('id_penjualan',TRUE),
		'id_produk' => $this->input->post('id_produk',TRUE),
		'jumlah' => $this->input->post('jumlah',TRUE),
		'harga_jual' => $this->input->post('harga_jual',TRUE),
		'total_harga' => $this->input->post('total_harga',TRUE),
	    );

            $this->Detail_penjualan_model->update($this->input->post('id_detail_penjualan', TRUE), $data);
            $this->session->set_flashdata('message', 'Update Record Success');
            redirect(site_url('detail_penjualan'));
        }
    }
    
    public function delete($id) 
    {
        $row = $this->Detail_penjualan_model->get_by_id($id);

        if ($row) {
            $this->Detail_penjualan_model->delete($id);
            $this->session->set_flashdata('message', 'Delete Record Success');
            redirect(site_url('detail_penjualan'));
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('detail_penjualan'));
        }
    }

    public function _rules() 
    {
	$this->form_validation->set_rules('id_penjualan', 'id penjualan', 'trim|required');
	$this->form_validation->set_rules('id_produk', 'id produk', 'trim|required');
    $this->form_validation->set_rules('nama_produk', 'nama produk', 'trim|required');
	$this->form_validation->set_rules('jumlah', 'jumlah', 'trim|required');
	$this->form_validation->set_rules('harga_jual', 'harga jual', 'trim|required|numeric');
	$this->form_validation->set_rules('total_harga', 'total harga', 'trim|required|numeric');

	$this->form_validation->set_rules('id_detail_penjualan', 'id_detail_penjualan', 'trim');
	$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

}

/* End of file Detail_penjualan.php */
/* Location: ./application/controllers/Detail_penjualan.php */
/* Please DO NOT modify this information : */
/* Generated by Harviacode Codeigniter CRUD Generator 2023-08-08 02:12:31 */
/* http://harviacode.com */