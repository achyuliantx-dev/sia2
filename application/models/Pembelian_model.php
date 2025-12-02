<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Pembelian_model extends CI_Model
{

    public $table = 'pembelian';
    public $id = 'id_pembelian';
    public $order = 'DESC';

    function __construct()
    {
        parent::__construct();
    }

    //get kode otomatis
    public function kode_pembelian() {
        $sql = "SELECT MAX(RIGHT(id_pembelian, 4)) AS kode_pembelian FROM pembelian WHERE LEFT (id_pembelian, 6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            $row = $query->row();
            $n = ((int) $row->kode_pembelian) + 1;
            $no = sprintf("%'.05d", $n);
        } else {
            $no = "00001";
        }
        $kode_pembelian = date('ymd') . $no;
        return $kode_pembelian;
    }

       //get kode detail beli otomatis
       public function kode_detail() {
       $sql = "SELECT MAX(RIGHT(id_detail_pembelian, 4)) AS kode_detail FROM detail_pembelian WHERE LEFT (id_detail_pembelian, 6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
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

    function data(){
        $sql = "SELECT * FROM pembelian";
        $querySQL = $this->db->query($sql);
        if($querySQL){return $querySQL->result();}
        else{return 0;}
    }
    
    // simpan pembelian
    function simpan_pembelian($id_pembelian, $id_detail, $id_transaksi, $id_akun, $tanggal_pembelian, $total)
    {
        $this->db->trans_start(); // Mulai transaksi

        // Insert data pembelian
        $data_pembelian = array(
            'id_pembelian' => $id_pembelian,
            'id_transaksi' => $id_transaksi,
            'id_akun' => $id_akun,
            'tanggal_pembelian' => $tanggal_pembelian,
            'total' => $total
        );
        $this->db->insert('pembelian', $data_pembelian);

        // Insert data detail pembelian
        foreach ($this->cart->contents() as $item) {
            $no = $id_detail++;
            $data_detail = array(
                'id_detail_pembelian' => $no,
                'id_pembelian' => $id_pembelian,
                'id_bahan' => $item['id'],
                'nama_bahan' => $item['name'],
                'jumlah' => $item['qty'],
                'harga_beli' => $item['price'],
                'sub_total' => $item['subtotal']
            );
            $this->db->insert('detail_pembelian', $data_detail);
        }

        $this->db->trans_complete(); // Selesai transaksi

        if ($this->db->trans_status() === FALSE) {
            // Jika terjadi kesalahan
            return FALSE;
        } else {
            // Jika berhasil
            return TRUE;
        }
    }


    // datatables
    function json() {
        $this->datatables->select('id_pembelian,id_transaksi,tanggal_pembelian,total,jenis_transaksi.id,jenis_transaksi.nama,akun.id_akun,akun.nama_akun,akun.tipe_akun');
        $this->datatables->from('pembelian');
        //add this line for join
        $this->datatables->join('jenis_transaksi', 'pembelian.id_transaksi = jenis_transaksi.id');
        $this->datatables->join('akun', 'pembelian.id_akun = akun.id_akun');
        $this->datatables->add_column('action', anchor(site_url('pembelian/read/$1'),'<i class="fa fa-eye" aria-hidden="true"></i>', array('class' => 'btn btn-danger btn-sm'))." 
            ".anchor(site_url('pembelian/update/$1'),'<i class="fa fa-pencil-square-o" aria-hidden="true"></i>', array('class' => 'btn btn-danger btn-sm')), 'id_pembelian');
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

    function get_pembelian_by_id($id)
    {
        return $this->db->get_where('pembelian', array('id_pembelian' => $id))->row();
    }

    function get_bahan_by_id_pembelian($id_pembelian)
    {
        return $this->db->get_where('detail_pembelian', array('id_pembelian' => $id_pembelian))->result();
    }
    
    // get total rows
    function total_rows($q = NULL) {
        $this->db->like('id_pembelian', $q);
        $this->db->or_like('id_transaksi', $q);
        $this->db->or_like('tanggal_pembelian', $q);
        $this->db->or_like('total', $q);
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }

    // get data with limit and search
    function get_limit_data($limit, $start = 0, $q = NULL) {
        $this->db->order_by($this->id, $this->order);
        $this->db->like('id_pembelian', $q);
        $this->db->or_like('id_transaksi', $q);
        $this->db->or_like('tanggal_pembelian', $q);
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

    function delete($id)
    {
        return $this->db->delete($this->table,["id_pembelian" => $id]);
    }   

}