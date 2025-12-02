<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Detail_jurnal_penutup extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        //is_login();
        $this->load->model('Detail_jurnal_penutup_model');
        $this->load->library('form_validation');        
	$this->load->library('datatables');
    }

    public function index()
    {
        $this->template->load('template','detail_jurnal_penutup/detail_jurnal_penutup_list');
    } 
    
    public function json() {
        header('Content-Type: application/json');
        echo $this->Detail_jurnal_penutup_model->json();
    }

    public function read($id) 
    {
        $row = $this->Detail_jurnal_penutup_model->get_by_id($id);
        if ($row) {
            $data = array(
		'id_detail_jurnal_penutup' => $row->id_detail_jurnal_penutup,
		'id_jurnal_penutup' => $row->id_jurnal_penutup,
		'id_akun' => $row->id_akun,
		'debit' => $row->debit,
		'kredit' => $row->kredit,
	    );
            $this->template->load('template','detail_jurnal_penutup/detail_jurnal_penutup_read', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('detail_jurnal_penutup'));
        }
    }

    public function create() 
    {
        $data = array(
            'button' => 'Create',
            'action' => site_url('detail_jurnal_penutup/create_action'),
	    'id_detail_jurnal_penutup' => set_value('id_detail_jurnal_penutup'),
	    'id_jurnal_penutup' => set_value('id_jurnal_penutup'),
	    'id_akun' => set_value('id_akun'),
	    'debit' => set_value('debit'),
	    'kredit' => set_value('kredit'),
	);
        $this->template->load('template','detail_jurnal_penutup/detail_jurnal_penutup_form', $data);
    }
    
    public function create_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
		'id_jurnal_penutup' => $this->input->post('id_jurnal_penutup',TRUE),
		'id_akun' => $this->input->post('id_akun',TRUE),
		'debit' => $this->input->post('debit',TRUE),
		'kredit' => $this->input->post('kredit',TRUE),
	    );

            $this->Detail_jurnal_penutup_model->insert($data);
            $this->session->set_flashdata('message', 'Create Record Success 2');
            redirect(site_url('detail_jurnal_penutup'));
        }
    }
    
    public function update($id) 
    {
        $row = $this->Detail_jurnal_penutup_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('detail_jurnal_penutup/update_action'),
		'id_detail_jurnal_penutup' => set_value('id_detail_jurnal_penutup', $row->id_detail_jurnal_penutup),
		'id_jurnal_penutup' => set_value('id_jurnal_penutup', $row->id_jurnal_penutup),
		'id_akun' => set_value('id_akun', $row->id_akun),
		'debit' => set_value('debit', $row->debit),
		'kredit' => set_value('kredit', $row->kredit),
	    );
            $this->template->load('template','detail_jurnal_penutup/detail_jurnal_penutup_form', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('detail_jurnal_penutup'));
        }
    }
    
    public function update_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('id_detail_jurnal_penutup', TRUE));
        } else {
            $data = array(
		'id_jurnal_penutup' => $this->input->post('id_jurnal_penutup',TRUE),
		'id_akun' => $this->input->post('id_akun',TRUE),
		'debit' => $this->input->post('debit',TRUE),
		'kredit' => $this->input->post('kredit',TRUE),
	    );

            $this->Detail_jurnal_penutup_model->update($this->input->post('id_detail_jurnal_penutup', TRUE), $data);
            $this->session->set_flashdata('message', 'Update Record Success');
            redirect(site_url('detail_jurnal_penutup'));
        }
    }
    
    public function delete($id) 
    {
        $row = $this->Detail_jurnal_penutup_model->get_by_id($id);

        if ($row) {
            $this->Detail_jurnal_penutup_model->delete($id);
            $this->session->set_flashdata('message', 'Delete Record Success');
            redirect(site_url('detail_jurnal_penutup'));
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('detail_jurnal_penutup'));
        }
    }

    public function _rules() 
    {
	$this->form_validation->set_rules('id_jurnal_penutup', 'id jurnal penutup', 'trim|required');
	$this->form_validation->set_rules('id_akun', 'id akun', 'trim|required');
	$this->form_validation->set_rules('debit', 'debit', 'trim|required|numeric');
	$this->form_validation->set_rules('kredit', 'kredit', 'trim|required|numeric');

	$this->form_validation->set_rules('id_detail_jurnal_penutup', 'id_detail_jurnal_penutup', 'trim');
	$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

}

/* End of file Detail_jurnal_penutup.php */
/* Location: ./application/controllers/Detail_jurnal_penutup.php */
/* Please DO NOT modify this information : */
/* Generated by Harviacode Codeigniter CRUD Generator 2023-08-08 02:12:31 */
/* http://harviacode.com */