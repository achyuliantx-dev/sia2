<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Penjualan_model extends CI_Model
{

    public $table = 'penjualan';
    public $id = 'id_penjualan';
    public $order = 'DESC';

    function __construct()
    {
        parent::__construct();
    }

    //get kode otomatis
    public function kode_penjualan(){
        $tahun= date('ymd');
        $q = $this->db->query("SELECT MAX(RIGHT(id_penjualan, 4)) AS kd_max FROM penjualan WHERE id_penjualan LIKE'%$tahun%'");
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

       //get kode detail beli otomatis
       public function kode_detail() {
       $sql = "SELECT MAX(RIGHT(id_detail_penjualan, 4)) AS kode_detail FROM detail_penjualan WHERE LEFT (id_detail_penjualan, 6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
       $query = $this->db->query($sql);
       if ($query->num_rows() > 0) {
           $row = $query->row();
           $n = ((int) $row->kode_detail) + 1;
           $no = sprintf("%'.05d", $n);
       } else {
           $no = "00001";
       }
       $kode_detail = date('ymd') . $no;
       return $kode_detail;
   }

    // public function getTransaksiTerbaru() {
    //     $this->db->select()->from('detail_penjualan')->where('tanggal_penjualan', date('Y-m-d'))->get()->result();
    // }

    // simpan penjualan
    public function simpan_penjualan($id_penjualan, $id_detail, $id_transaksi, $id_akun, $tanggal_penjualan, $total)
    {
        $this->db->trans_start(); 

        // Insert data penjualan
        $data_penjualan = array(
            'id_penjualan' => $id_penjualan,
            'id_transaksi' => $id_transaksi,
            'id_akun' => $id_akun,
            'tanggal_penjualan' => $tanggal_penjualan,
            'total' => $total
        );
        $this->db->insert('penjualan', $data_penjualan);

        // Insert data detail penjualan
        foreach ($this->cart->contents() as $item) {
            $no = $id_detail++;
            $data_detail = array(
                'id_detail_penjualan' => $no,
                'id_penjualan' => $id_penjualan,
                'id_produk' => $item['id'],
                'nama_produk' => $item['name'],
                'jumlah' => $item['qty'],
                'harga_jual' => $item['price'],
                'sub_total' => $item['subtotal']
            );
            $this->db->insert('detail_penjualan', $data_detail);
        }

        $this->db->trans_complete(); 

        if ($this->db->trans_status() === FALSE) {
            return FALSE;
        } else {
            return TRUE;
        }
    }

    
    // datatables
    function json() {
        $this->datatables->select('id_penjualan,id_transaksi,tanggal_penjualan,total,jenis_transaksi.id,jenis_transaksi.nama,akun.id_akun,akun.nama_akun,akun.tipe_akun');
        $this->datatables->from('penjualan');
        //add this line for join
        $this->datatables->join('jenis_transaksi', 'penjualan.id_transaksi = jenis_transaksi.id');
        $this->datatables->join('akun', 'penjualan.id_akun = akun.id_akun');
        $this->datatables->add_column('action', anchor(site_url('penjualan/read/$1'),'<i class="fa fa-eye" aria-hidden="true"></i>', array('class' => 'btn btn-danger btn-sm'))." 
            ".anchor(site_url('penjualan/update/$1'),'<i class="fa fa-pencil-square-o" aria-hidden="true"></i>', array('class' => 'btn btn-danger btn-sm')), 'id_penjualan');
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

     public function get_penjualan_by_id($id)
    {
        return $this->db->get_where('penjualan', array('id_penjualan' => $id))->row();
    }

     public function get_produk_by_id_penjualan($id_penjualan)
    {
        return $this->db->get_where('detail_penjualan', array('id_penjualan' => $id_penjualan))->result();
    }
    
    // get total rows
    function total_rows($q = NULL) {
        $this->db->like('id_penjualan', $q);
	$this->db->or_like('id_transaksi', $q);
	$this->db->or_like('tanggal_penjualan', $q);
	$this->db->or_like('total', $q);
	$this->db->from($this->table);
        return $this->db->count_all_results();
    }

    // get data with limit and search
    function get_limit_data($limit, $start = 0, $q = NULL) {
        $this->db->order_by($this->id, $this->order);
        $this->db->like('id_penjualan', $q);
	$this->db->or_like('id_transaksi', $q);
	$this->db->or_like('tanggal_penjualan', $q);
	$this->db->or_like('total', $q);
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