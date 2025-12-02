<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Penjualan extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        //is_login();
        $this->load->model(array('Penjualan_model','Produk_model','Jurnal_model', 'Laporan_produk_terjual_model', 'Buku_besar_model', 'Neraca_lajur_model', 'Neraca_saldo_model','Bukti_transaksi_model'));
        $this->load->library('form_validation');        
       $this->load->library('datatables');
    }

    public function index()
    {
        $data['title'] = 'Data Penjualan';
        $data['all_penjualan'] = $this->Penjualan_model->get_all();
        $this->template->load('template','penjualan/penjualan_list',$data);
    } 
    
    public function jual(){
        $data['title'] = 'Penjualan Produk';
        $data['produk'] = $this->Produk_model->get_all();
        $this->template->load('template','penjualan/penjualan_form',$data);
    }

    
    function add_to_cart(){ //fungsi Add To Cart
        $data = array(
                'id' => $this->input->post('id_produk'), 
                'name' => $this->input->post('nama_produk'), 
                'price' => $this->input->post('harga_satuan'), 
                'qty' => $this->input->post('quantity'), 
        );
        $this->cart->insert($data);
        echo $this->show_cart(); //tampilkan cart setelah added
    }

    function show_cart(){ //Fungsi untuk menampilkan Cart
        $output = '';
        $no = 0;
        foreach ($this->cart->contents() as $items) {
                $no++;
                $output .='
                        <tr>
                                <td>'.$items['name'].'</td>
                                <td>'.number_format($items['price']).'</td>
                                <td>'.$items['qty'].'</td>
                                <td>'.number_format($items['subtotal']).'</td>
                                <td><button type="button" id="'.$items['rowid'].'" class="hapus_cart btn btn-danger btn-xs">Batal</button></td>
                        </tr>
                ';
        }
        $output .= '
                <tr>
            <th><input type="hidden" id="total" name="total" value="'.$this->cart->total().'"></th>
            </tr>
        ';
        return $output;
    }

    function load_cart(){ //load data cart
        echo $this->show_cart();
    }

    function hapus_cart(){ //fungsi untuk menghapus item cart
        $data = array(
                'rowid' => $this->input->post('row_id'), 
                'qty' => 0, 
        );
        $this->cart->update($data);
        echo $this->show_cart();
    }

    public function simpan_penjualan() {
        //penjualan
        $id_penjualan = $this->Penjualan_model->kode_penjualan();
        $id_detail=$this->Penjualan_model->kode_detail();
        $id_transaksi=$this->input->post('transaksi');
        $id_akun=$this->input->post('akun');
        $tanggal_penjualan = date('Y-m-d H:i:s');
        $total=$this->input->post('total2');

        //jurnal
        $id_jurnal = $this->Jurnal_model->kode_jurnal();
        $tanggal_jurnal = date('Y-m-d H:i:s');
        $debit=$total;
        $kredit='';
        $ket='Penjualan Produk';
        $debet2='';
        $kredit2=$total;
        $ket2='Saldo Debet'.' '.$ket;

        //buku besar
        $id_buku_besar = $this->Buku_besar_model->kode_buku();
        $tanggal_transaksi = date('Y-m-d H:i:s');
        $saldo_awal = $this->Buku_besar_model->get_saldo_awal($id_akun);
        $saldo_akhir = $saldo_awal + ($debit - $kredit);

        // Simpan penjualan
        $order_proses = $this->Penjualan_model->simpan_penjualan($id_penjualan, $id_detail, $id_transaksi, $id_akun, $tanggal_penjualan, $total);
        if ($order_proses == TRUE) {
            // Simpan bukti penjualan
            $foto = $_FILES['bukti_transaksi'];
            $config['upload_path'] = './assets/img';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size'] = 2000;

            $this->load->library('upload', $config);
            $this->upload->do_upload('bukti_transaksi');
            $upload_data = $this->upload->data();
            $foto = $upload_data['file_name'];

            $id_bukti = $this->Bukti_transaksi_model->kode_bukti();
            $tanggal_bukti = date('Y-m-d H:i:s');
            $this->Bukti_transaksi_model->simpan_bukti($id_bukti, $id_transaksi, $tanggal_bukti, $foto, $ket);


            // Simpan laporan penjualan
            $items = $this->cart->contents();
            foreach ($items as $item) {
                    $id_laporan=$this->Laporan_produk_terjual_model->kode_laporan();
                    $tanggal_terjual=$tanggal_penjualan;
                    $id_produk = $item['id'];
                    $nama_produk = $item['name'];
                    $jumlah_terjual = $item['qty'];
                    $stok_awal = $this->Produk_model->getStokProduk($id_produk);
                    $stok_akhir = $stok_awal - $jumlah_terjual;
                    $laporan_proses = $this->Laporan_produk_terjual_model->input_laporan_produk_terjual($id_laporan, $id_penjualan, $tanggal_terjual, $id_produk, $nama_produk, $stok_awal, $jumlah_terjual, $stok_akhir);
                    $this->Produk_model->update_stok_produk($id_produk, $stok_akhir);
            }
            $this->cart->destroy();

            // Simpan jurnal
            $this->Jurnal_model->simpan_jurnal($id_jurnal, $id_transaksi, $tanggal_jurnal, $id_akun, $debit, $kredit, $ket);
          
            //simpan jurnal 2
            $id_jurnal2 = $this->Jurnal_model->kode_jurnal();
            $this->Jurnal_model->simpan_jurnal($id_jurnal2, $id_transaksi, $tanggal_jurnal, $id_akun, $debet2, $kredit2, $ket2);
    
            // Simpan buku besar
            $this->Buku_besar_model->input_buku_besar($id_buku_besar, $id_akun, $tanggal_transaksi, $debit, $kredit, $saldo_awal, $saldo_akhir);

            //Simpan neraca lajur
            $id_neraca_lajur = $this->Neraca_lajur_model->kode_neraca();
            $this->Neraca_lajur_model->input_neraca_lajur($id_neraca_lajur, $id_buku_besar, $tanggal_transaksi, $debit, $kredit);

            echo json_encode(array('status' => 'success'));
        } else {
             echo json_encode(array('status' => 'error'));
         }
    }
    
    public function json() {
        header('Content-Type: application/json');
        echo $this->Penjualan_model->json();
    }

    public function read($id)
    {
        $penjualan = $this->Penjualan_model->get_penjualan_by_id($id);

        if (!$penjualan) {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('penjualan'));
        }
        $produk = $this->Penjualan_model->get_produk_by_id_penjualan($penjualan->id_penjualan);

        $data = array(
            'penjualan' => $penjualan,
            'produk' => $produk
        );

        $this->template->load('template','penjualan/penjualan_read', $data);
    }


    public function create() 
    {
        $data = array(
            'button' => 'Create',
            'action' => site_url('penjualan/create_action'),
            'id_penjualan' => set_value('id_penjualan'),
            'id_transaksi' => set_value('id_transaksi'),
            'tanggal_penjualan' => set_value('tanggal_penjualan'),
            'total' => set_value('total'),
    );
        $this->template->load('template','penjualan/penjualan_form', $data);
    }
    
    public function create_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
        'id_transaksi' => $this->input->post('id_transaksi',TRUE),
        'tanggal_penjualan' => $this->input->post('tanggal_penjualan',TRUE),
        'total' => $this->input->post('total',TRUE),
        );

            $this->Penjualan_model->insert($data);
            echo json_encode(array('status' => 'success'));
        }
    }
    
    public function update($id) 
    {
        $row = $this->Penjualan_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('penjualan/update_action'),
                'id_penjualan' => set_value('id_penjualan', $row->id_penjualan),
                'id_transaksi' => set_value('id_transaksi', $row->id_transaksi),
                'tanggal_penjualan' => set_value('tanggal_penjualan', $row->tanggal_penjualan),
                'total' => set_value('total', $row->total),
        );
            $this->template->load('template','penjualan/penjualan_form', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('penjualan'));
        }
    }
    
    public function update_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('id_penjualan', TRUE));
        } else {
            $data = array(
        'id_transaksi' => $this->input->post('id_transaksi',TRUE),
        'tanggal_penjualan' => $this->input->post('tanggal_penjualan',TRUE),
        'total' => $this->input->post('total',TRUE),
        );

            $this->Penjualan_model->update($this->input->post('id_penjualan', TRUE), $data);
            echo json_encode(array('status' => 'success'));
        }
    }
    
    public function delete($id) 
    {
        $row = $this->Penjualan_model->get_by_id($id);

        if ($row) {
            $this->Penjualan_model->delete($id);
            $this->session->set_flashdata('message', 'Delete Record Success');
            redirect(site_url('penjualan'));
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('penjualan'));
        }
    }

    public function _rules() 
    {
    $this->form_validation->set_rules('id_transaksi', 'id transaksi', 'trim|required');
    $this->form_validation->set_rules('tanggal_penjualan', 'tanggal penjualan', 'trim|required');
    $this->form_validation->set_rules('total', 'total', 'trim|required|numeric');

    $this->form_validation->set_rules('id_penjualan', 'id_penjualan', 'trim');
    $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

}

/* End of file Penjualan.php */
/* Location: ./application/controllers/Penjualan.php */
/* Please DO NOT modify this information : */
/* Generated by Harviacode Codeigniter CRUD Generator 2023-08-10 02:13:42 */
/* http://harviacode.com */