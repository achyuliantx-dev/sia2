<div class="content-wrapper">
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo strtoupper($button) ?> DATA PRODUK</h3>
			</div>
			<form action="<?php echo $action; ?>" method="post" id="form_tbh">
			
				<table class='table table-bordered'>
	
					<tr>
						<td width='200'>Nama Produk <?php echo form_error('nama_produk') ?></td><td><input type="text" class="form-control" name="nama_produk" id="nama_produk" placeholder="Nama Produk" value="<?php echo $nama_produk; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Harga Satuan <?php echo form_error('harga_satuan') ?></td><td><input type="text" class="form-control" name="harga_satuan" id="harga_satuan" placeholder="Harga Satuan" value="<?php echo $harga_satuan; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Stok <?php echo form_error('stok') ?></td><td><input type="text" class="form-control" name="stok" id="stok" placeholder="Stok" value="<?php echo $stok; ?>" /></td>
					</tr>
	
					<tr>
						<td></td>
						<td>
							<input type="hidden" name="id_produk" value="<?php echo $id_produk; ?>" /> 
							<button type="submit" class="btn btn-danger"><i class="fa fa-floppy-o"></i> <?php echo $button ?></button> 
							<a href="<?php echo site_url('produk') ?>" class="btn btn-info"><i class="fa fa-sign-out"></i> Kembali</a>
						</td>
					</tr>
	
				</table>
			</form>
		</div>
	</section>
</div>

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

<script src="<?php echo base_url('assets/sweetalert2v11.js') ?>"></script>
<script>

    document.getElementById('form_tbh').addEventListener('submit', function(e) {
        e.preventDefault();
        $.ajax({
            type: 'POST',
            url: $(this).attr('action'),
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                var operation = '<?php echo isset($operation) ? $operation : ""; ?>';

                if (operation === 'create') {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Data Berhasil Ditambahkan',
                        icon: 'success',
                        confirmButtonColor: '#3085d6'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '<?php echo site_url('produk'); ?>';
                        }
                    });
                } else if (operation === 'update') {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Data Berhasil Diperbarui',
                        icon: 'success',
                        confirmButtonColor: '#3085d6'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '<?php echo site_url('produk'); ?>';
                        }
                    });
                }
            },
            error: function() {
                Swal.fire({
                    title: 'Gagal!',
                    text: 'Cek Isian Data Anda!',
                    icon: 'error',
                    confirmButtonColor: '#d33'
                });
            }
        });
    });

</script>