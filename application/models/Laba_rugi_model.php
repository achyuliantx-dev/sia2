<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Laba_rugi_model extends CI_Model
{

    public $table = 'laba_rugi';
    public $id = 'id_laba_rugi';
    public $order = 'DESC';

    function __construct()
    {
        parent::__construct();
    }

    //get kode
   public function kode_laba_rugi(){
        $tahun= date('ymd');
        $q = $this->db->query("SELECT MAX(RIGHT(id_laba_rugi, 4)) AS kd_max FROM laba_rugi WHERE id_laba_rugi LIKE'%$tahun%'");
        $kd = "";
        if($q->num_rows()>0){
            foreach($q->result() as $k){
                $tmp = ((int)$k->kd_max)+1;
                $kd = sprintf("%05d", $tmp);
            }
        }else{
            $kd = "00001";
        }
        return $tahun.$kd;
    }

    public function hitung_pendapatan() {
        // Pendapatan dari tabel penjualan
        $this->db->select('SUM(total) as total_pendapatan');
        $this->db->from('penjualan');
        $this->db->where("DATE_FORMAT(tanggal_penjualan, '%Y-%m') =", date('Y-m'));
        $query_penjualan = $this->db->get();
        $result_penjualan = $query_penjualan->result_array();
        $total_pendapatan_penjualan = $result_penjualan[0]['total_pendapatan'] ?? 0;

        // Pendapatan dari tabel pemasukan
        $this->db->select('SUM(nominal) as total_pendapatan');
        $this->db->from('tbl_pemasukan');
        $this->db->where("DATE_FORMAT(tgl_pemasukan, '%Y-%m') =", date('Y-m')); 
        $query_pemasukan = $this->db->get();
        $result_pemasukan = $query_pemasukan->result_array();
        $total_pendapatan_pemasukan = $result_pemasukan[0]['total_pendapatan'] ?? 0;

        $total_pendapatan = $total_pendapatan_penjualan + $total_pendapatan_pemasukan;

        return $total_pendapatan;
    }


   public function hitung_biaya_penjualan() {
        $this->db->select('SUM(total) as total_biaya_penjualan');
        $this->db->from('pembelian');
        $this->db->where("DATE_FORMAT(tanggal_pembelian, '%Y-%m') =", date('Y-m'));
        $query = $this->db->get();
        $result = $query->result_array();
        return $result[0]['total_biaya_penjualan'] ?? 0;
    }

   public function hitung_biaya_operasional() {
        $this->db->select('SUM(nominal) as total_biaya_operasional');
        $this->db->from('tbl_pengeluaran');
        $this->db->where("DATE_FORMAT(tgl_pengeluaran, '%Y-%m') =", date('Y-m'));
        $query = $this->db->get();
        $result = $query->result_array();
        return $result[0]['total_biaya_operasional'] ?? 0;
    }

    //input laba rugi
   public function input_laba_rugi($id_laba_rugi, $tanggal_laporan, $pendapatan, $biaya_penjualan, $biaya_operasional, $laba_kotor, $laba_bersih) {
        $data = array(
            'id_laba_rugi' => $id_laba_rugi,
            'tanggal_laporan' => $tanggal_laporan,
            'pendapatan' => $pendapatan,
            'biaya_penjualan' => $biaya_penjualan,
            'biaya_operasional' => $biaya_operasional,
            'laba_kotor' => $laba_kotor,
            'laba_bersih' => $laba_bersih
        );

        $this->db->insert('laba_rugi', $data);
        return $this->db->affected_rows() > 0;
    }

    // datatables
    function json() {
        $this->datatables->select('id_laba_rugi, tanggal_laporan, pendapatan, biaya_penjualan, biaya_operasional, laba_kotor, laba_bersih');
        $this->datatables->from('laba_rugi');
        $this->datatables->add_column('action', anchor(site_url('laba_rugi/read/$1'),'<i class="fa fa-eye" aria-hidden="true"></i>', array('class' => 'btn btn-danger btn-sm')), 'id_laba_rugi');
        return $this->datatables->generate();
    }

    // get all
    function get_all()
    {
        $this->db->order_by($this->id, $this->order);
        return $this->db->get($this->table)->result();
    }

    // get data by id
    function get_by_id($id)
    {
        $this->db->where($this->id, $id);
        return $this->db->get($this->table)->row();
    }
    
    // get total rows
    function total_rows($q = NULL) {
        $this->db->like('id_laba_rugi', $q);
    	$this->db->or_like('tanggal laporan', $q);
        $this->db->or_like('pendapatan', $q);
    	$this->db->or_like('biaya_penjualan', $q);
    	$this->db->or_like('biaya_operasional', $q);
        $this->db->or_like('laba_kotor', $q);
        $this->db->or_like('laba_bersih', $q);
    	$this->db->from($this->table);
        return $this->db->count_all_results();
    }

    // get data with limit and search
    function get_limit_data($limit, $start = 0, $q = NULL) {
        $this->db->order_by($this->id, $this->order);
        $this->db->like('id_laba_rugi', $q);
        $this->db->or_like('tanggal laporan', $q);
        $this->db->or_like('pendapatan', $q);
        $this->db->or_like('biaya_penjualan', $q);
        $this->db->or_like('biaya_operasional', $q);
        $this->db->or_like('laba_kotor', $q);
        $this->db->or_like('laba_bersih', $q);
	    $this->db->limit($limit, $start);
        return $this->db->get($this->table)->result();
    }

    // insert data
    function insert($data)
    {
        $this->db->insert($this->table, $data);
    }

    // ambil bulan cetak
    function get_laporan_by_month($bulan) {
        $bul = substr($bulan, 5);
        $thn = substr($bulan, 0, 4);
        $sql = "SELECT * FROM laba_rugi WHERE MONTH(tanggal_laporan) = '$bul' AND YEAR(tanggal_laporan) = '$thn'";
        $querySQL = $this->db->query($sql);
        if($querySQL){return $querySQL->result();}
        else{return 0;}
    }
}

/* End of file laba_rugi_model.php */
/* Location: ./application/models/laba_rugi_model.php */
/* Please DO NOT modify this information : */
/* Generated by Harviacode Codeigniter CRUD Generator 2023-08-08 02:12:31 */
/* http://harviacode.com */