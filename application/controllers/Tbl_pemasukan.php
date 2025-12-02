<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Tbl_pemasukan extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        //is_login();
        $this->load->model(array('Tbl_pemasukan_model','Jurnal_model', 'Buku_besar_model', 'Neraca_lajur_model', 'Neraca_saldo_model'));
        $this->load->library('form_validation');        
	   $this->load->library('datatables');
    }

    public function index()
    {
        $this->template->load('template','tbl_pemasukan/tbl_pemasukan_list');
    } 
    
    public function json() {
        header('Content-Type: application/json');
        echo $this->Tbl_pemasukan_model->json();
    }

    public function read($id) 
    {
        $row = $this->Tbl_pemasukan_model->get_by_id($id);
        if ($row) {
            $data = array(
    		'id_pemasukan' => $row->id_pemasukan,
    		'nama_pemasukan' => $row->nama_pemasukan,
    		'id_akun' => $row->id_akun,
    		'jenis_transaksi' => $row->jenis_transaksi,
    		'tgl_pemasukan' => $row->tgl_pemasukan,
    		'nominal' => $row->nominal,
    		'keterangan' => $row->keterangan,
    	    );
            $this->template->load('template','tbl_pemasukan/tbl_pemasukan_read', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('tbl_pemasukan'));
        }
    }

    public function create() 
    {
        $id = $this->Tbl_pemasukan_model->kode_pemasukan();
        $data = array(
            'button' => 'Create',
            'action' => site_url('tbl_pemasukan/create_action'),
    	    'id_pemasukan' => $id,
    	    'nama_pemasukan' => set_value('nama_pemasukan'),
    	    'id_akun' => set_value('id_akun'),
    	    'jenis_transaksi' => set_value('jenis_transaksi'),
    	    'tgl_pemasukan' => set_value('tgl_pemasukan'),
    	    'nominal' => set_value('nominal'),
    	    'keterangan' => set_value('keterangan'),
            'operation' => 'create',
	);
        $this->template->load('template','tbl_pemasukan/tbl_pemasukan_form', $data);
    }
    
    public function create_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
                'id_pemasukan' => $this->input->post('id_pemasukan', TRUE),
                'nama_pemasukan' => $this->input->post('nama_pemasukan', TRUE),
                'id_akun' => $this->input->post('id_akun', TRUE),
                'jenis_transaksi' => $this->input->post('jenis_transaksi', TRUE),
                'tgl_pemasukan' => $this->input->post('tgl_pemasukan', TRUE),
                'nominal' => $this->input->post('nominal', TRUE),
                'keterangan' => $this->input->post('keterangan', TRUE),
            );

            // BUKTI PEMASUKAN
            // $foto = $_FILES['bukti_transaksi'];
            // $config['upload_path'] = './assets/img';
            // $config['allowed_types'] = 'jpg|jpeg|png|gif';
            // $config['max_size'] = 2000;

            // $this->load->library('upload', $config);
            // $this->upload->do_upload('bukti_transaksi');
            // $upload_data = $this->upload->data();
            // $foto = $upload_data['file_name'];

            // $id_bukti = $this->Bukti_transaksi_model->kode_bukti();
            // $tanggal_bukti = date('Y-m-d');
            // $this->Bukti_transaksi_model->simpan_bukti($id_bukti, $id_transaksi, $tanggal_bukti, $foto, $ket);


            // JURNAL
            $id_jurnal = $this->Jurnal_model->kode_jurnal();
            $id_transaksi=$data['jenis_transaksi'];
            $tanggal_jurnal = date('Y-m-d H:i:s');
            $id_akun = $data['id_akun'];

            // Jurnal 1
            $debit = $data['nominal'];
            $kredit = '';
            $ket = 'Saldo Debit' . ' ' . $data['keterangan'];
            $this->Jurnal_model->simpan_jurnal($id_jurnal, $id_transaksi, $tanggal_jurnal, $id_akun, $debit, $kredit, $ket);

            // Jurnal 2
            $id_jurnal2 = $this->Jurnal_model->kode_jurnal();
            $debet2 = '';
            $kredit2 = $data['nominal'];
            $ket2 = 'Saldo Kredit' . ' ' . $data['keterangan'];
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
            // $dataBukuBesar = $this->Neraca_saldo_model->get_debit_kredit($id_akun);
            // $id_neraca_saldo = $this->Neraca_saldo_model->kode_neraca_saldo();
            // $tanggal_laporan = date('Y-m-d');
            // $total_debit = $dataBukuBesar['total_debit'];
            // $total_kredit = $dataBukuBesar['total_kredit'];
            // $saldo = $total_debit - $total_kredit;

            // $this->Neraca_saldo_model->input_neraca_saldo($id_neraca_saldo, $id_akun, $tanggal_laporan, $total_debit, $total_kredit, $saldo);

            $this->Tbl_pemasukan_model->insert($data);
            echo json_encode(array('status' => 'success', 'operation' => 'create'));
        }
    }

    
    public function update($id) 
    {
        $row = $this->Tbl_pemasukan_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('tbl_pemasukan/update_action'),
        		'id_pemasukan' => set_value('id_pemasukan', $row->id_pemasukan),
        		'nama_pemasukan' => set_value('nama_pemasukan', $row->nama_pemasukan),
        		'id_akun' => set_value('id_akun', $row->id_akun),
        		'jenis_transaksi' => set_value('jenis_transaksi', $row->jenis_transaksi),
        		'tgl_pemasukan' => set_value('tgl_pemasukan', $row->tgl_pemasukan),
        		'nominal' => set_value('nominal', $row->nominal),
        		'keterangan' => set_value('keterangan', $row->keterangan),
                'operation' => 'update',
	    );
            $this->template->load('template','tbl_pemasukan/tbl_pemasukan_form', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('tbl_pemasukan'));
        }
    }
    
    public function update_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('id_pemasukan', TRUE));
        } else {
            $data = array(
    		'nama_pemasukan' => $this->input->post('nama_pemasukan',TRUE),
    		'id_akun' => $this->input->post('id_akun',TRUE),
    		'jenis_transaksi' => $this->input->post('jenis_transaksi',TRUE),
    		'tgl_pemasukan' => $this->input->post('tgl_pemasukan',TRUE),
    		'nominal' => $this->input->post('nominal',TRUE),
    		'keterangan' => $this->input->post('keterangan',TRUE),
	    );

            $this->Tbl_pemasukan_model->update($this->input->post('id_pemasukan', TRUE), $data);
            echo json_encode(array('status' => 'success', 'operation' => 'update'));
        }
    }
    
    public function delete($id) 
    {
        $row = $this->Tbl_pemasukan_model->get_by_id($id);

        if ($row) {
            $this->Tbl_pemasukan_model->delete($id);
            $this->session->set_flashdata('message', 'Delete Record Success');
            redirect(site_url('tbl_pemasukan'));
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('tbl_pemasukan'));
        }
    }

    public function _rules() 
    {
	$this->form_validation->set_rules('nama_pemasukan', 'nama pemasukan', 'trim|required');
	$this->form_validation->set_rules('id_akun', 'id akun', 'trim|required');
	$this->form_validation->set_rules('jenis_transaksi', 'jenis transaksi', 'trim|required');
	$this->form_validation->set_rules('tgl_pemasukan', 'tgl pemasukan', 'trim|required');
	$this->form_validation->set_rules('nominal', 'nominal', 'trim|required|numeric');
	$this->form_validation->set_rules('keterangan', 'keterangan', 'trim|required');

	$this->form_validation->set_rules('id_pemasukan', 'id_pemasukan', 'trim');
	$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

}

/* End of file Tbl_pemasukan.php */
/* Location: ./application/controllers/Tbl_pemasukan.php */
/* Please DO NOT modify this information : */
/* Generated by Harviacode Codeigniter CRUD Generator 2023-08-29 13:40:15 */
/* http://harviacode.com */