<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Laporan_penjualan extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        //is_login();
        $this->load->model(array('Laporan_penjualan_model', 'Detail_penjualan_model'));
        $this->load->library('form_validation');        
	   $this->load->library('datatables');
    }

    public function index()
    {
        $data['title'] = 'Data Laporan Penjualan';
        $this->template->load('template','laporan_penjualan/laporan_penjualan_list',$data);
    } 
    
    public function get_detail_penjualan()
    {
        $id_penjualan = $this->input->post('id_penjualan');
        $result = $this->Laporan_penjualan_model->get_detail_penjualan($id_penjualan);
        if ($result) {
            echo json_encode($result);
        } else {
            echo json_encode(['error' => 'Data penjualan tidak ditemukan']);
        }
    }

    public function json() {
        header('Content-Type: application/json');
        echo $this->Laporan_penjualan_model->json();
    }

    public function read($id) 
    {
        $row = $this->Laporan_penjualan_model->get_by_id($id);
        if ($row) {
            $data = array(
    		'id_laporan' => $row->id_laporan, 
    		'tanggal_laporan' => $row->tanggal_laporan,
            'id_penjualan' => $row->id_penjualan,
    		'total_penjualan' => $row->total_penjualan,
    		'jumlah_produk_terjual' => $row->jumlah_produk_terjual,
	       );
            $this->template->load('template','laporan_penjualan/laporan_penjualan_read', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('laporan_penjualan'));
        }
    }

    public function create() 
    {
        $id = $this->Laporan_penjualan_model->kode_laporan();
        $data_penjualan = $this->Detail_penjualan_model->data();
        $data = array(
            'button' => 'Create',
            'action' => site_url('laporan_penjualan/create_action'),
            'id_laporan' => $id,
            // 'id_laporan' => set_value('id_laporan'),
    	    'tanggal_laporan' => set_value('tanggal_laporan'),
            'id_penjualan' => set_value('id_penjualan'),
    	    'total_penjualan' => set_value('total_penjualan'),
    	    'jumlah_produk_terjual' => set_value('jumlah_produk_terjual'),
            'dtpenjualan' => $data_penjualan,
	   );
        $this->template->load('template','laporan_penjualan/laporan_penjualan_form', $data);
    }
    
    public function create_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
                'id_laporan' => $this->input->post('id_laporan',TRUE),
        		'tanggal_laporan' => $this->input->post('tanggal_laporan',TRUE),
                'id_penjualan' => $this->input->post('id_penjualan',TRUE),
        		'total_penjualan' => $this->input->post('total_penjualan',TRUE),
        		'jumlah_produk_terjual' => $this->input->post('jumlah_produk_terjual',TRUE),
	    );

            $this->Laporan_penjualan_model->insert($data);
            $this->session->set_flashdata('message', 'Create Record Success 2');
            redirect(site_url('laporan_penjualan'));
        }
    }
    
    public function update($id) 
    {
        $row = $this->Laporan_penjualan_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('laporan_penjualan/update_action'),
        		'id_laporan' => set_value('id_laporan', $row->id_laporan),
        		'tanggal_laporan' => set_value('tanggal_laporan', $row->tanggal_laporan),
                'id_penjualan' => set_value('id_penjualan', $row->id_penjualan),
        		'total_penjualan' => set_value('total_penjualan', $row->total_penjualan),
        		'jumlah_produk_terjual' => set_value('jumlah_produk_terjual', $row->jumlah_produk_terjual),
	    );
            $this->template->load('template','laporan_penjualan/laporan_penjualan_form', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('laporan_penjualan'));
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
            'id_penjualan' => $this->input->post('id_penjualan',TRUE),
            'total_penjualan' => $this->input->post('total_penjualan',TRUE),
            'jumlah_produk_terjual' => $this->input->post('jumlah_produk_terjual',TRUE),
	    );

            $this->Laporan_penjualan_model->update($this->input->post('id_laporan', TRUE), $data);
            $this->session->set_flashdata('message', 'Update Record Success');
            redirect(site_url('laporan_penjualan'));
        }
    }
    
    public function delete($id) 
    {
        $row = $this->Laporan_penjualan_model->get_by_id($id);

        if ($row) {
            $this->Laporan_penjualan_model->delete($id);
            $this->session->set_flashdata('message', 'Delete Record Success');
            redirect(site_url('laporan_penjualan'));
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('laporan_penjualan'));
        }
    }

    public function _rules() 
    {
	$this->form_validation->set_rules('tanggal_laporan', 'tanggal_laporan', 'trim|required');
    $this->form_validation->set_rules('id_penjualan', 'id_penjualan', 'trim|required');
	$this->form_validation->set_rules('total_penjualan', 'total_penjualan', 'trim|required');
	$this->form_validation->set_rules('jumlah_produk_terjual', 'jumlah_produk_terjual', 'trim|required|numeric');

	$this->form_validation->set_rules('id_laporan', 'id_laporan', 'trim');
	$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

}

/* End of file Penjualan.php */
/* Location: ./application/controllers/Penjualan.php */
/* Please DO NOT modify this information : */
/* Generated by Harviacode Codeigniter CRUD Generator 2023-08-10 02:13:42 */
/* http://harviacode.com */