<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Bukti_pembelian extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        //is_login();
        $this->load->model('Bukti_pembelian_model');
        $this->load->model('Pembelian_model');
        $this->load->library('form_validation');        
	   $this->load->library('datatables');
    }

    public function index()
    {
        $this->template->load('template','bukti_pembelian/bukti_pembelian_list');
    } 
    
    public function json() {
        header('Content-Type: application/json');
        echo $this->Bukti_pembelian_model->json();
    }

    public function read($id) 
    {
        $row = $this->Bukti_pembelian_model->get_by_id($id);
        if ($row) {
            $data = array(
		'id_bukti' => $row->id_bukti,
		'id_pembelian' => $row->id_pembelian,
		'tanggal_bukti' => $row->tanggal_bukti,
		'foto' => $row->foto,
        'keterangan' => $row->keterangan,
	    );
            $this->template->load('template','bukti_pembelian/bukti_pembelian_read', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('bukti_pembelian'));
        }
    }

    public function create() 
    {
        $id = $this->Bukti_pembelian_model->kode_bukti();
        $data_beli = $this->Pembelian_model->data();
        $data = array(
            'button' => 'Create',
            'action' => site_url('bukti_pembelian/create_action'),
    	    'id_bukti' => $id,
    	    'id_pembelian' => set_value('id_pembelian'),
    	    'tanggal_bukti' => set_value('tanggal_bukti'),
    	    'foto' => set_value('foto'),
            'keterangan' => set_value('keterangan'),
            'dtpembelian' => $data_beli,
	);
        $this->template->load('template','bukti_pembelian/bukti_pembelian_form', $data);
    }
    
  public function create_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $config['upload_path'] = './assets/img/'; 
            $config['allowed_types'] = 'gif|jpg|png|jpeg'; 
            $config['max_size'] = 2048; 

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('foto')) {
                $upload_data = $this->upload->data();
                $data = array(
                    'id_bukti' => $this->input->post('id_bukti', TRUE),
                    'id_pembelian' => $this->input->post('id_pembelian', TRUE),
                    'tanggal_bukti' => $this->input->post('tanggal_bukti', TRUE),
                    'foto' => $upload_data['file_name'], // Nama file yang diunggah
                    'keterangan' => $this->input->post('keterangan', TRUE),
                );

                $this->Bukti_pembelian_model->insert($data);
                $this->session->set_flashdata('message', 'Create Record Success');
                redirect(site_url('bukti_pembelian'));
            } else {
                $error = array('error' => $this->upload->display_errors());
                $this->template->load('template','bukti_pembelian/bukti_pembelian_form', $error);
            }
        }
    }

    
    public function update($id) 
    {
        $row = $this->Bukti_pembelian_model->get_by_id($id);

        if ($row) {
            $data = array(
            'button' => 'Update',
            'action' => site_url('bukti_pembelian/update_action'),
    		'id_bukti' => set_value('id_bukti', $row->id_bukti),
    		'id_pembelian' => set_value('id_pembelian', $row->id_pembelian),
    		'tanggal_bukti' => set_value('tanggal_bukti', $row->tanggal_bukti),
    		'foto' => set_value('foto', $row->foto),
            'keterangan' => set_value('keterangan', $row->keterangan),
	       );
            $this->template->load('template','bukti_pembelian/bukti_pembelian_form', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('bukti_pembelian'));
        }
    }
    
    public function update_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('id_bukti', TRUE));
        } else {
            $data = array(
    		'id_pembelian' => $this->input->post('id_pembelian',TRUE),
    		'tanggal_bukti' => $this->input->post('tanggal_bukti',TRUE),
    		'foto' => $this->input->post('foto',TRUE),
            'keterangan' => $this->input->post('keterangan',TRUE),
	    );

            $this->Bukti_pembelian_model->update($this->input->post('id_bukti', TRUE), $data);
            $this->session->set_flashdata('message', 'Update Record Success');
            redirect(site_url('bukti_pembelian'));
        }
    }
    
    public function delete($id) 
    {
        $row = $this->Bukti_pembelian_model->get_by_id($id);

        if ($row) {
            $this->Bukti_pembelian_model->delete($id);
            $this->session->set_flashdata('message', 'Delete Record Success');
            redirect(site_url('bukti_pembelian'));
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('bukti_pembelian'));
        }
    }

    public function _rules() 
    {
	$this->form_validation->set_rules('id_pembelian', 'nama bukti_pembelian', 'trim|required');
	$this->form_validation->set_rules('tanggal_bukti', 'harga satuan', 'trim|required');
	$this->form_validation->set_rules('foto', 'foto', 'trim|required');
    $this->form_validation->set_rules('keterangan', 'keterangan', 'trim|required');

	$this->form_validation->set_rules('id_bukti', 'id_bukti', 'trim');
	$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

}

/* End of file bukti_pembelian.php */
/* Location: ./application/controllers/bukti_pembelian.php */
/* Please DO NOT modify this information : */
/* Generated by Harviacode Codeigniter CRUD Generator 2023-08-09 00:53:55 */
/* http://harviacode.com */