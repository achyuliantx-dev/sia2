<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model {

    public function getTotalPenjualanPerItem() {
        $sql = "SELECT nama_produk, COUNT(*) AS total_penjualan FROM detail_penjualan GROUP BY nama_produk";
        $query = $this->db->query($sql);
        return ($query->num_rows() > 0) ? $query->result() : array();
    }

}
