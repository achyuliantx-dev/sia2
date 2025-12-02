<?php   
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Pembelian extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        is_login();
        $this->load->model(array('Pembelian_model','Bahan_model','Jurnal_model','Buku_besar_model','Tbl_saldo_model', 'Laporan_bahan_terbeli_model', 'Neraca_lajur_model', 'Neraca_saldo_model', 'Bukti_transaksi_model', 'Laba_rugi_model'));
        $this->load->library('form_validation');        
    $this->load->library('datatables');
    }

    public function index()
    {
        $data['title'] = 'Data Pembelian';
        $data['all_pembelian'] = $this->Pembelian_model->get_all(); 
        $this->template->load('template','pembelian/pembelian_list',$data);
    } 
    
    public function beli(){
        $data['title'] = 'Pembelian Bahan';
        $data['bahan'] = $this->Bahan_model->get_all();
        $this->template->load('template','pembelian/pembelian_form',$data);
    }

    
    function add_to_cart(){ //fungsi Add To Cart
        $data = array(
                'id' => $this->input->post('id_bahan'), 
                'name' => $this->input->post('nama_bahan'), 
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

    public function simpan_pembelian() {
        //pembelian
        $id_pembelian = $this->Pembelian_model->kode_pembelian();
        $id_detail=$this->Pembelian_model->kode_detail();
        $id_transaksi=$this->input->post('transaksi');
        $id_akun=$this->input->post('akun');
        $tanggal_pembelian = date('Y-m-d H:i:s');
        $total=$this->input->post('total2');

        //jurnal
        $id_jurnal = $this->Jurnal_model->kode_jurnal();
        $tanggal_jurnal = date('Y-m-d H:i:s');
        $debit='';
        $kredit=$total;
        $ket='Pembelian Bahan Produk';
        $debet2=$total;
        $kredit2='';
        $ket2='Saldo Kredit'.' '.$ket;

        //buku besar
        $id_buku_besar = $this->Buku_besar_model->kode_buku();
        $tanggal_transaksi = date('Y-m-d H:i:s');
        $saldo_awal = $this->Buku_besar_model->get_saldo_awal($id_akun);
        $saldo_akhir = $saldo_awal + ($debit - $kredit);
        
       //simpan pembelian
        $order_proses=$this->Pembelian_model->simpan_pembelian($id_pembelian,$id_detail,$id_transaksi,$id_akun,$tanggal_pembelian,$total);
        if($order_proses==TRUE){
            // Simpan bukti transaksi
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

            //Simpan laporan pembelian
            $items = $this->cart->contents();
            foreach ($items as $item) {
                    $id_laporan=$this->Laporan_bahan_terbeli_model->kode_laporan();
                    $tanggal_beli=$tanggal_pembelian;
                    $id_bahan = $item['id'];
                    $nama_bahan = $item['name'];
                    $jumlah_beli = $item['qty'];
                    $stok_awal = $this->Bahan_model->getStokBahan($id_bahan);
                    $stok_akhir = $stok_awal + $jumlah_beli;
                $laporan_proses = $this->Laporan_bahan_terbeli_model->input_laporan_bahan_terbeli($id_laporan, $id_pembelian, $tanggal_beli, $id_bahan, $nama_bahan, $stok_awal, $jumlah_beli, $stok_akhir);
                $this->Bahan_model->update_stok_bahan($id_bahan, $stok_akhir);
            }
            $this->cart->destroy();

            //simpan jurnal
            $jurnal_proses = $this->Jurnal_model->simpan_jurnal($id_jurnal,$id_transaksi,$tanggal_jurnal,$id_akun,$debet,$kredit,$ket);

            //Simpan jurnal 2
            $id_jurnal2 = $this->Jurnal_model->kode_jurnal();
            $jurnal2= $this->Jurnal_model->simpan_jurnal($id_jurnal2,$id_transaksi,$tanggal_jurnal,$id_akun,$debet2,$kredit2,$ket2); 
       
            //Simpan buku besar
            $buku_proses = $this->Buku_besar_model->input_buku_besar($id_buku_besar, $id_akun, $tanggal_transaksi, $debit, $kredit, $saldo_awal, $saldo_akhir);

            //Simpan neraca lajur
            $id_neraca_lajur = $this->Neraca_lajur_model->kode_neraca();
            $neraca_lajur = $this->Neraca_lajur_model->input_neraca_lajur($id_neraca_lajur, $id_buku_besar, $tanggal_transaksi, $debit, $kredit);

            // Simpan neraca saldo
            $hari_ini = new DateTime(); // Ambil tanggal dan waktu saat ini
            $tanggal_sekarang = $hari_ini->format('Y-m-d'); // Ambil tanggal hari ini 
            $jam_sekarang = $hari_ini->format('H:i:s'); // Ambil waktu saat ini

            $akhir_periode_bulan = $tanggal_sekarang === date('Y-m-t'); // Cek apakah hari ini merupakan akhir bulan
            $akhir_periode_hari = ($jam_sekarang >= '00:05:00' && $jam_sekarang <= '23:57:00'); // Cek apakah waktu saat ini berada di rentang 00:05:00 - 23:57:00
            if ($akhir_periode_hari) {
                $dataBukuBesar = $this->Buku_besar_model->get_debit_kredit();  
                foreach ($dataBukuBesar as $akun) {
                    $id_neraca_saldo = $this->Neraca_saldo_model->kode_neraca();
                    $id_akun = $akun->id_akun;
                    $tanggal_laporan = date('Y-m-t');
                    $existingData = $this->Neraca_saldo_model->get_existing_data($id_akun, $tanggal_laporan);

                    if ($existingData) {
                        $total_debit = $akun->debit;
                        $total_kredit = $akun->kredit;
                        $saldo = $total_debit - $total_kredit;
                        $this->Neraca_saldo_model->update_neraca_saldo($existingData->id_neraca_saldo, $total_debit, $total_kredit, $saldo);
                    } else {
                        $total_debit = $akun->debit;
                        $total_kredit = $akun->kredit;
                        $saldo = $total_debit - $total_kredit;
                        $this->Neraca_saldo_model->input_neraca_saldo($id_neraca_saldo, $id_akun, $tanggal_laporan, $total_debit, $total_kredit, $saldo);
                    }
                }
            }

            // Simpan laba-rugi
            $hari_ini = new DateTime(); // Ambil tanggal dan waktu saat ini
            $tanggal_sekarang = $hari_ini->format('Y-m-d'); // Ambil tanggal hari ini
            $jam_sekarang = $hari_ini->format('H:i:s'); // Ambil waktu saat ini
            $akhir_periode_bulan = $tanggal_sekarang === date('Y-m-t'); // Cek apakah hari ini merupakan akhir bulan
            $akhir_periode_hari = ($jam_sekarang >= '00:05:00' && $jam_sekarang <= '23:57:00'); // Cek apakah waktu saat ini berada di rentang 00:05:00 - 23:57:00

            if ($akhir_periode_bulan && $akhir_periode_hari) {
                $id_laba_rugi = $this->Laba_rugi_model->kode_laba_rugi();
                $tanggal_laporan = date('Y-m-t');
                $existingData = $this->Laba_rugi_model->get_existing_data($tanggal_laporan);

                if ($existingData) {
                    $pendapatan = $this->Laba_rugi_model->hitung_pendapatan();
                    $biaya_penjualan = $this->Laba_rugi_model->hitung_biaya_penjualan();
                    $biaya_operasional = $this->Laba_rugi_model->hitung_biaya_operasional();
                    $laba_kotor = $pendapatan - $biaya_penjualan;
                    $laba_bersih = $pendapatan - ($biaya_penjualan + $biaya_operasional);

                    $this->Laba_rugi_model->update_laba_rugi($existingData->id_laba_rugi, $pendapatan, $biaya_penjualan, $biaya_operasional, $laba_kotor, $laba_bersih);
                } else {
                    $pendapatan = $this->Laba_rugi_model->hitung_pendapatan();
                    $biaya_penjualan = $this->Laba_rugi_model->hitung_biaya_penjualan();
                    $biaya_operasional = $this->Laba_rugi_model->hitung_biaya_operasional();
                    $laba_kotor = $pendapatan - $biaya_penjualan;
                    $laba_bersih = $pendapatan - ($biaya_penjualan + $biaya_operasional);

                    $this->Laba_rugi_model->input_laba_rugi($id_laba_rugi, $tanggal_laporan, $pendapatan, $biaya_penjualan, $biaya_operasional, $laba_kotor, $laba_bersih);
                }
            }

             echo json_encode(array('status' => 'success'));
        }else{
             echo json_encode(array('status' => 'error'));
        }
    }

    public function json() {
        header('Content-Type: application/json');
        echo $this->Pembelian_model->json();
    }

  public function read($id)
    {
        $pembelian = $this->Pembelian_model->get_pembelian_by_id($id);

        if (!$pembelian) {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('pembelian'));
        }
        $bahan = $this->Pembelian_model->get_bahan_by_id_pembelian($pembelian->id_pembelian);

        $data = array(
            'pembelian' => $pembelian,
            'bahan' => $bahan
        );

        $this->template->load('template','pembelian/pembelian_read', $data);
    }

    public function create() 
    {
        $data = array(
            'button' => 'Create',
            'action' => site_url('pembelian/create_action'),
            'id_pembelian' => set_value('id_pembelian'),
            'id_transaksi' => set_value('id_transaksi'),
            'tanggal_pembelian' => set_value('tanggal_pembelian'),
            'total' => set_value('total'),
            'operation' => 'create', 
    );
        $this->template->load('template','pembelian/pembelian_form', $data);
    }
    
    public function create_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
                'id_pembelian' => $this->input->post('id_pembelian',TRUE),
                'id_transaksi' => $this->input->post('id_transaksi',TRUE),
                'tanggal_pembelian' => $this->input->post('tanggal_pembelian',TRUE),
                'total' => $this->input->post('total',TRUE),
            );

            $this->Pembelian_model->insert($data);
            echo json_encode(array('status' => 'success', 'operation' => 'create'));
        }
    }
    
    public function update($id)
    {
        $row = $this->Pembelian_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('pembelian/update_action'),
                'id_pembelian' => set_value('id_pembelian', $row->id_pembelian),
                'id_transaksi' => set_value('id_transaksi', $row->id_transaksi),
                'tanggal_pembelian' => set_value('tanggal_pembelian', $row->tanggal_pembelian),
                'total' => set_value('total', $row->total),
                'operation' => 'update', 
            );
            $this->template->load('template','pembelian/pembelian_form', $data);
        } else {
            redirect(site_url('pembelian'));
        }
    }

    
    public function update_action()
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('id_pembelian', TRUE));
        } else {
            $id_pembelian = $this->input->post('id_pembelian', TRUE);
            $row = $this->Pembelian_model->get_by_id($id_pembelian);

            if ($row) {
                $data = array(
                    'id_transaksi' => $this->input->post('id_transaksi', TRUE),
                    'tanggal_pembelian' => $this->input->post('tanggal_pembelian', TRUE),
                    'total' => $this->input->post('total', TRUE),
                );
                $this->Pembelian_model->update($id_pembelian, $data);
                echo json_encode(array('status' => 'success', 'operation' => 'update'));
            } else {
                redirect(site_url('pembelian'));
            }
        }
    }

    
    public function delete($id) 
    {
        $row = $this->Pembelian_model->get_by_id($id);
        if ($row) {
            $this->Pembelian_model->delete($id);
            $this->session->set_flashdata('message', 'Delete Record Success');
            redirect(site_url('pembelian'));
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('pembelian'));
        }

    }

    public function _rules() 
    {
    $this->form_validation->set_rules('id_transaksi', 'id transaksi', 'trim|required');
    $this->form_validation->set_rules('tanggal_pembelian', 'tanggal pembelian', 'trim|required');
    $this->form_validation->set_rules('total', 'total', 'trim|required|numeric');

    $this->form_validation->set_rules('id_pembelian', 'id_pembelian', 'trim');
    $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

}