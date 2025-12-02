<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Laporan_stok_produk_model extends CI_Model
{

    public $table = 'laporan_stok_produk';
    public $id = 'id_laporan';
    public $order = 'DESC';

    function __construct()
    {
        parent::__construct();
    }

    public function kode_laporan(){
        $tahun= date('ymd');
        $q = $this->db->query("SELECT MAX(RIGHT(id_laporan, 4)) AS kd_max FROM laporan_stok_produk WHERE id_laporan LIKE'%$tahun%'");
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

    //cetak
    public function get_laporan_by_month($bulan) {
        $bul = substr($bulan, 5);
        $thn = substr($bulan, 0, 4);
        $sql = "SELECT * FROM laporan_stok_produk WHERE MONTH(tanggal_laporan) = '$bul' AND YEAR(tanggal_laporan) = '$thn'";
         $querySQL = $this->db->query($sql);
         if($querySQL){return $querySQL->result();}
         else{return 0;}
    }

    //get produk
    public function filter_produk($id){
        $sql = "SELECT * FROM produk WHERE id_produk='$id' ORDER BY id_produk DESC LIMIT 1";
        $querySQL = $this->db->query($sql);
        if($querySQL->num_rows() > 0){
            return $querySQL->row(); 
        } else {
            return null; 
        }
    }

    //get jumlah terjual
   public function get_jumlah_terjual($id_produk)
    {
        $query = $this->db->query("SELECT SUM(jumlah) AS jumlah_terjual FROM detail_penjualan WHERE id_produk = $id_produk AND id_penjualan = (SELECT MAX(id_penjualan) FROM detail_penjualan WHERE id_produk = $id_produk)");
        $result = $query->row();

        if ($result) {
            return $result->jumlah_terjual;
        } else {
            return 0;
        }
    }


    // public function get_jumlah_terjual($id_produk, $tanggal_laporan)
    // {
    //     $query = $this->db->query("SELECT SUM(jumlah) AS jumlah_terjual FROM detail_penjualan WHERE id_produk = ? AND tanggal = ?", array($id_produk, $tanggal_laporan));
    //     $result = $query->row();

    //     if ($result) {
    //         return $result->jumlah_terjual;
    //     } else {
    //         return 0;
    //     }
    // }
    
    // datatables
    function json() {
        $this->datatables->select('id_laporan,id_produk,nama_produk,stok_awal,jumlah_terjual,stok_akhir,tanggal_laporan');
        $this->datatables->from('laporan_stok_produk');
        $this->datatables->add_column('action', anchor(site_url('laporan_stok_produk/read/$1'),'<i class="fa fa-eye" aria-hidden="true"></i>', array('class' => 'btn btn-danger btn-sm'))." 
            ".anchor(site_url('laporan_stok_produk/update/$1'),'<i class="fa fa-pencil-square-o" aria-hidden="true"></i>', array('class' => 'btn btn-danger btn-sm'))." 
            ".anchor(site_url('laporan_stok_produk/delete/$1'),'<i class="fa fa-trash-o" aria-hidden="true"></i>','class="btn btn-danger btn-sm" onclick="javasciprt: return confirm(\'Are You Sure ?\')"'), 'id_laporan');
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
        $this->db->like('id_laporan', $q);
    	$this->db->or_like('id_produk', $q);
    	$this->db->or_like('nama_produk', $q);
    	$this->db->or_like('stok_awal', $q);
        $this->db->or_like('jumlah_terjual', $q);
        $this->db->or_like('stok_akhir', $q);
        $this->db->or_like('tanggal_laporan', $q);
    	$this->db->from($this->table);
        return $this->db->count_all_results();
    }

    // get data with limit and search
    function get_limit_data($limit, $start = 0, $q = NULL) {
        $this->db->order_by($this->id, $this->order);
        $this->db->like('id_laporan', $q);
        $this->db->or_like('id_produk', $q);
        $this->db->or_like('nama_produk', $q);
        $this->db->or_like('stok_awal', $q);
        $this->db->or_like('jumlah_terjual', $q);
        $this->db->or_like('stok_akhir', $q);
        $this->db->or_like('tanggal_laporan', $q);
    	$this->db->limit($limit, $start);
        return $this->db->get($this->table)->result();
    }

    // insert data
    function insert($data)
    {
        $this->db->insert($this->table, $data);
    }

    // update data
    function update($id, $data)
    {
        $this->db->where($this->id, $id);
        $this->db->update($this->table, $data);
    }

    // delete data
    function delete($id)
    {
        $this->db->where($this->id, $id);
        $this->db->delete($this->table);
    }

}

/* End of file Penjualan_model.php */
/* Location: ./application/models/Penjualan_model.php */
/* Please DO NOT modify this information : */
/* Generated by Harviacode Codeigniter CRUD Generator 2023-08-10 02:13:42 */
/* http://harviacode.com */