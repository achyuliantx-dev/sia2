<div class="content-wrapper">
    <section class="content">
        <div class="box box-warning box-solid">
            <div class="box-header with-border">
                <h3 class="box-title">DATA PEMBELIAN BAHAN</h3>
                
            </div>
        </div>
        
        <div class="col-md-7">
                        <div class="row">
                        <?php foreach ($bahan as $row) : ?>
                                <div class="col-md-4">
                                    <div class="caption">
                                            <h4><?php echo $row->nama_bahan;?></h4>
                                            <div class="row">
                                                    <div class="col-md-7">
                                                            <h4><?php echo 'Rp '.number_format($row->harga_satuan);?></h4>
                                                    </div>
                                                    <div class="col-md-5">
                                                            <input type="number" name="quantity" id="<?php echo $row->id_bahan;?>" value="1" class="quantity form-control">
                                                    </div>
                                            </div>
                                            <button class="add_cart_beli btn btn-success btn-block" data-id_bahan="<?php echo $row->id_bahan;?>" data-nama_bahan="<?php echo $row->nama_bahan;?>" data-harga_satuan="<?php echo $row->harga_satuan;?>">Add To Cart</button>
                                    </div>
                                </div>
                        <?php endforeach;?>
                                 
                        </div>
        </div>
        
        <div class="col-md-5">
        <h4>Detail Pembelian</h4>
           
           <table class="table table-striped">
           
               <thead>
                   <tr>
                       <th>Bahan</th>
                       <th>Harga</th>
                       <th>Qty</th>
                       <th>Subtotal</th>
                       <th>Aksi</th>
                   </tr>
               </thead>
                
               <tbody id="detail_cart">
                    
               </tbody>
                             
           </table>
           <form action="<?php echo base_url().'pembelian/simpan_pembelian'?>" method="post" id='form_tbh'>
                <table class="table table-striped">
                    <tr>    
                        <th style="width:140px;">Total Pembelian(Rp)</th>
                        <th style="text-align:right;width:140px;">
                            <input type="text" id="total2" name="total2" value="<?php echo number_format($this->cart->total());?>" class="form-control input-sm" style="text-align:right;margin-bottom:5px;" readonly>
                        </th>
                        <input type="hidden" id="total_jual" name="total_jual" value="<?php echo $this->cart->total();?>" class="form-control input-sm" style="text-align:right;margin-bottom:5px;" readonly>
                    </tr>
                    <tr>
                        <td style="width:140px;">Bukti Pembelian</td>
                        <td>
                            <input type="file" name="bukti_transaksi" id="bukti_transaksi">
                        </td>
                    </tr>
                    <tr>
                        <td>Jenis Transaksi</td>
                        <td>
                            <?php echo cmb_dinamis('transaksi', 'jenis_transaksi', 'nama', 'id') ?>
                        </td>
                    </tr>
                    <tr>
                        <td>Akun Akuntansi</td>
                        <td>
                            <?php echo cmb_dinamis('akun', 'akun', 'nama_akun', 'id_akun','DESC') ?>
                        </td>
                    </tr>
                </table>
                <button class="add_cart_beli btn btn-success btn-block" type="Submit">Simpan Pembelian</button>
            </form>
        </div>
    </section>
</div>

<script src="<?php echo base_url('assets/sweetalert2v11.js') ?>"></script>
<style>
    .swal2-popup {
        width: 500px; 
        height: auto; 
        font-size: 16px; 
    }

    .swal2-confirm{
        width: 80px; 
        height: 40px; 
        font-size: 16px; 
    }
</style>
<script>
document.addEventListener("DOMContentLoaded", function() {
    document.getElementById('form_tbh').addEventListener('submit', function(e) {
        e.preventDefault();
        var cart = $("#detail_cart").find('tr').length;
            if(cart == 0) {
            Swal.fire({
                title: 'Gagal!',
                text: 'Tambahkan setidaknya satu item ke dalam keranjang pembelian.',
                icon: 'error',
                confirmButtonColor: '#d33'
            });
        } else {
            var form = $(this)[0];
            var formData = new FormData(form);

            $.ajax({
                type: 'POST',
                url: $(this).attr('action'),
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    if ($("#id_pembelian").val() == '') {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: 'Data Berhasil Diperbarui.',
                            icon: 'success',
                            confirmButtonColor: '#3085d6'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = '<?php echo site_url('pembelian'); ?>';
                            }
                        });
                    } else {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: 'Data Berhasil Ditambahkan.',
                            icon: 'success',
                            confirmButtonColor: '#3085d6'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = '<?php echo site_url('pembelian'); ?>';
                            }
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        title: 'Gagal!',
                        text:  'Cek Isian Data Anda!',
                        icon: 'error',
                        confirmButtonColor: '#d33'
                    });
                }
            });
        }
    });
});
</script>