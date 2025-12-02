<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Tbl_pengeluaran extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        //is_login();
        $this->load->model(array('Tbl_pengeluaran_model','Jurnal_model', 'Buku_besar_model', 'Neraca_lajur_model'));
        $this->load->library('form_validation');        
	   $this->load->library('datatables');
    }

    public function index()
    {
        $this->template->load('template','tbl_pengeluaran/tbl_pengeluaran_list');
    } 
    
    function json() {
        header('Content-Type: application/json');
        echo $this->Tbl_pengeluaran_model->json();
    }

    public function read($id) 
    {
        $row = $this->Tbl_pengeluaran_model->get_by_id($id);
        //var_dump($id);
        if ($row) {
            $data = array(
        		'id_pengeluaran' => $row->id_pengeluaran,
        		'nama_pengeluaran' => $row->nama_pengeluaran,
        		'id_akun' => $row->id_akun,
        		'jenis_transaksi' => $row->jenis_transaksi,
        		'tgl_pengeluaran' => $row->tgl_pengeluaran,
                'nominal' => $row->nominal,
        		'keterangan' => $row->keterangan,
	       );
            $this->template->load('template','tbl_pengeluaran/tbl_pengeluaran_read', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('tbl_pengeluaran'));
        }
    }

    public function create() 
    {
        $id_pengeluaran = $this->Tbl_pengeluaran_model->kode_pengeluaran();
        $data = array(
            'button' => 'Create',
            'action' => site_url('tbl_pengeluaran/create_action'),
    	    'id_pengeluaran' => $id_pengeluaran,
    	    'nama_pengeluaran' => set_value('nama_pengeluaran'),
    	    'id_akun' => set_value('id_akun'),
    	    'jenis_transaksi' => set_value('jenis_transaksi'),
    	    'tgl_pengeluaran' => set_value('tgl_pengeluaran'),
            'nominal' => set_value('nominal'),
    	    'keterangan' => set_value('keterangan'),
            'operation' => 'create',
	   );
        $this->template->load('template','tbl_pengeluaran/tbl_pengeluaran_form', $data);
    }
    
    public function create_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
            'id_pengeluaran' => $this->input->post('id_pengeluaran',TRUE),
            'nama_pengeluaran' => $this->input->post('nama_pengeluaran',TRUE),
    		'id_akun' => $this->input->post('id_akun',TRUE),
    		'jenis_transaksi' => $this->input->post('jenis_transaksi',TRUE),
    		'tgl_pengeluaran' => $this->input->post('tgl_pengeluaran',TRUE),
            'nominal' => $this->input->post('nominal',TRUE),
    		'keterangan' => $this->input->post('keterangan',TRUE),
    	    );
            
            // JURNAL
            $id_jurnal = $this->Jurnal_model->kode_jurnal();
            $id_transaksi=$data['jenis_transaksi'];
            $tanggal_jurnal = date('Y-m-d H:i:s');
            $id_akun = $data['id_akun'];

            // Jurnal 1
            $debit = '';
            $kredit = $data['nominal'];
            $ket = 'Saldo Kredit' . ' ' . $data['keterangan'];
            $this->Jurnal_model->simpan_jurnal($id_jurnal, $id_transaksi, $tanggal_jurnal, $id_akun, $debit, $kredit, $ket);

            // Jurnal 2
            $id_jurnal2 = $this->Jurnal_model->kode_jurnal();
            $debet2 = $data['nominal'];
            $kredit2 = '';
            $ket2 = 'Saldo Debit' . ' ' . $data['keterangan'];
            $this->Jurnal_model->simpan_jurnal($id_jurnal2, $id_transaksi, $tanggal_jurnal, $id_akun, $debet2, $kredit2, $ket2);

            // BUKU BESAR
            $id_buku_besar = $this->Buku_besar_model->kode_buku();
            $tanggal_transaksi = date('Y-m-d H:i:s');
            $saldo_awal = $this->Buku_besar_model->get_saldo_awal($id_akun);
            $saldo_akhir = $saldo_awal + ($debit - $kredit);
            $this->Buku_besar_model->input_buku_besar($id_buku_besar, $id_akun, $tanggal_transaksi, $debit, $kredit, $saldo_awal, $saldo_akhir);

            // NERACA LAJUR
            $id_neraca_lajur = $this->Neraca_lajur_model->kode_neraca();
            $this->Neraca_lajur_model->input_neraca_lajur($id_neraca_lajur, $id_buku_besar, $tanggal_transaksi, $debit, $kredit);

            // NERACA SALDO

            $this->Tbl_pengeluaran_model->insert($data);
            echo json_encode(array('status' => 'success', 'operation' => 'create'));
        }
    }
    
    public function update($id) 
    {
        $row = $this->Tbl_pengeluaran_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('tbl_pengeluaran/update_action'),
        		'id_pengeluaran' => set_value('id_pengeluaran', $row->id_pengeluaran),
        		'nama_pengeluaran' => set_value('nama_pengeluaran', $row->nama_pengeluaran),
        		'id_akun' => set_value('id_akun', $row->id_akun),
        		'jenis_transaksi' => set_value('jenis_transaksi', $row->jenis_transaksi),
        		'tgl_pengeluaran' => set_value('tgl_pengeluaran', date('Y-m-d', strtotime($row->tgl_pengeluaran))),
                'nominal' => set_value('nominal', $row->nominal),
        		'keterangan' => set_value('keterangan', $row->keterangan),
                'operation' => 'update',
	    );
            $this->template->load('template','tbl_pengeluaran/tbl_pengeluaran_form', $data);
        } else {
            redirect(site_url('tbl_pengeluaran'));
        }
    }
    
    public function update_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('id_pengeluaran', TRUE));
        } else {
            $data = array(
        		'nama_pengeluaran' => $this->input->post('nama_pengeluaran',TRUE),
        		'id_akun' => $this->input->post('id_akun',TRUE),
        		'jenis_transaksi' => $this->input->post('jenis_transaksi',TRUE),
        		'tgl_pengeluaran' => $this->input->post('tgl_pengeluaran',TRUE),
                'nominal' => $this->input->post('nominal',TRUE),
        		'keterangan' => $this->input->post('keterangan',TRUE),
	       );

            $this->Tbl_pengeluaran_model->update($this->input->post('id_pengeluaran', TRUE), $data);
            echo json_encode(array('status' => 'success', 'operation' => 'update'));
        }
    }
    
    public function delete($id) 
    {
        $row = $this->Tbl_pengeluaran_model->get_by_id($id);
        if ($row) {
            $this->Tbl_pengeluaran_model->delete($id);
            $this->session->set_flashdata('message', 'Delete Record Success');
            redirect(site_url('tbl_pengeluaran'));
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('tbl_pengeluaran'));
        }
    }

    public function _rules() 
    {
	$this->form_validation->set_rules('nama_pengeluaran', 'nama pengeluaran', 'trim|required');
//	$this->form_validation->set_rules('id_akun', 'id akun', 'trim|required');
//	$this->form_validation->set_rules('jenis_transaksi', 'jenis transaksi', 'trim|required');
	$this->form_validation->set_rules('tgl_pengeluaran', 'tgl pengeluaran', 'trim|required');
	$this->form_validation->set_rules('keterangan', 'keterangan', 'trim|required');

	$this->form_validation->set_rules('id_pengeluaran', 'id_pengeluaran', 'trim');
	$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

}

/* End of file Tbl_pengeluaran.php */
/* Location: ./application/controllers/Tbl_pengeluaran.php */
/* Please DO NOT modify this information : */
/* Generated by Harviacode Codeigniter CRUD Generator 2023-08-26 03:57:53 */
/* http://harviacode.com */