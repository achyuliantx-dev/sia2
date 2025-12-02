<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Detail_pembelian extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        //is_login();
        $this->load->model('Detail_pembelian_model');
        $this->load->library('form_validation');        
	    $this->load->library('datatables');
    }

    public function index()
    {
        $this->template->load('template','detail_pembelian/detail_pembelian_list');
    } 
    
    public function json() {
        header('Content-Type: application/json');
        echo $this->Detail_pembelian_model->json();
    }

    public function read($id) 
    {
        $row = $this->Detail_pembelian_model->get_by_id($id);
        if ($row) {
            $data = array(
		'id_detail_pembelian' => $row->id_detail_pembelian,
		'id_pembelian' => $row->id_pembelian,
		'id_bahan' => $row->id_bahan,
        'nama_bahan' => $row->nama_bahan,
		'jumlah' => $row->jumlah,
		'harga_beli' => $row->harga_beli,
		'sub_total' => $row->sub_total,
	    );
            $this->template->load('template','detail_pembelian/detail_pembelian_read', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('detail_pembelian'));
        }
    }

    public function create() 
    {
        $data = array(
            'button' => 'Create',
            'action' => site_url('detail_pembelian/create_action'),
	    'id_detail_pembelian' => set_value('id_detail_pembelian'),
	    'id_pembelian' => set_value('id_pembelian'),
	    'id_bahan' => set_value('id_bahan'),
        'nama_bahan' => set_value('nama_bahan'),
	    'jumlah' => set_value('jumlah'),
	    'harga_beli' => set_value('harga_beli'),
	    'sub_total' => set_value('sub_total'),
	);
        $this->template->load('template','detail_pembelian/detail_pembelian_form', $data);
    }
    
    public function create_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
		'id_pembelian' => $this->input->post('id_pembelian',TRUE),
		'id_bahan' => $this->input->post('id_bahan',TRUE),
        'nama_bahan' => $this->input->post('nama_bahan',TRUE),
		'jumlah' => $this->input->post('jumlah',TRUE),
		'harga_beli' => $this->input->post('harga_beli',TRUE),
		'sub_total' => $this->input->post('sub_total',TRUE),
	    );

            $this->Detail_pembelian_model->insert($data);
            $this->session->set_flashdata('message', 'Create Record Success 2');
            redirect(site_url('detail_pembelian'));
        }
    }
    
    public function update($id) 
    {
        $row = $this->Detail_pembelian_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('detail_pembelian/update_action'),
        		'id_detail_pembelian' => set_value('id_detail_pembelian', $row->id_detail_pembelian),
        		'id_pembelian' => set_value('id_pembelian', $row->id_pembelian),
        		'id_bahan' => set_value('id_bahan', $row->id_bahan),
                'nama_bahan' => set_value('nama_bahan', $row->nama_bahan),
        		'jumlah' => set_value('jumlah', $row->jumlah),
        		'harga_beli' => set_value('harga_beli', $row->harga_beli),
        		'total_harga' => set_value('total_harga', $row->total_harga),
	    );
            $this->template->load('template','detail_pembelian/detail_pembelian_form', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('detail_pembelian'));
        }
    }
    
    public function update_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('id_detail_pembelian', TRUE));
        } else {
            $data = array(
		'id_pembelian' => $this->input->post('id_pembelian',TRUE),
		'id_bahan' => $this->input->post('id_bahan',TRUE),
        'nama_bahan' => $this->input->post('nama_bahan',TRUE),
		'jumlah' => $this->input->post('jumlah',TRUE),
		'harga_beli' => $this->input->post('harga_beli',TRUE),
		'sub_total' => $this->input->post('sub_total',TRUE),
	    );

            $this->Detail_pembelian_model->update($this->input->post('id_detail_pembelian', TRUE), $data);
            $this->session->set_flashdata('message', 'Update Record Success');
            redirect(site_url('detail_pembelian'));
        }
    }
    
    public function delete($id) 
    {
        $row = $this->Detail_pembelian_model->get_by_id($id);

        if ($row) {
            $this->Detail_pembelian_model->delete($id);
            $this->session->set_flashdata('message', 'Delete Record Success');
            redirect(site_url('detail_pembelian'));
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('detail_pembelian'));
        }
    }

    public function _rules() 
    {
	$this->form_validation->set_rules('id_pembelian', 'id pembelian', 'trim|required');
	$this->form_validation->set_rules('id_bahan', 'id bahan', 'trim|required');
    $this->form_validation->set_rules('nama_bahan', 'nama bahan', 'trim|required');
	$this->form_validation->set_rules('jumlah', 'jumlah', 'trim|required');
	$this->form_validation->set_rules('harga_beli', 'harga beli', 'trim|required|numeric');
	$this->form_validation->set_rules('sub_total', 'sub total ', 'trim|required|numeric');

	$this->form_validation->set_rules('id_detail_pembelian', 'id_detail_pembelian', 'trim');
	$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

}

/* End of file Detail_pembelian.php */
/* Location: ./application/controllers/Detail_pembelian.php */
/* Please DO NOT modify this information : */
/* Generated by Harviacode Codeigniter CRUD Generator 2023-08-08 02:12:31 */
/* http://harviacode.com */