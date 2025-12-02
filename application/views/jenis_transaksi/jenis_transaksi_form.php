<div class="content-wrapper">
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo strtoupper($button) ?> DATA JENIS_TRANSAKSI</h3>
			</div>
			<form action="<?php echo $action; ?>" method="post" id="form_tbh">
			
				<table class='table table-bordered'>
	
					<tr>
						<td width='200'>Nama <?php echo form_error('nama') ?></td><td><input type="text" class="form-control" name="nama" id="nama" placeholder="Nama" value="<?php echo $nama; ?>" /></td>
					</tr>
	
					<tr>
						<td></td>
						<td>
							<input type="hidden" name="id" value="<?php echo $id; ?>" /> 
							<button type="submit" class="btn btn-danger"><i class="fa fa-floppy-o"></i> <?php echo $button ?></button> 
							<a href="<?php echo site_url('jenis_transaksi') ?>" class="btn btn-info"><i class="fa fa-sign-out"></i> Kembali</a>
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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>

    document.getElementById('form_tbh').addEventListener('submit', function(e) {
        e.preventDefault();
        $.ajax({
            type: 'POST',
            url: $(this).attr('action'),
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {

                if ($("#id_bahan").val() == '') {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Data Berhasil Diperbarui.',
                        icon: 'success',
                        confirmButtonColor: '#3085d6'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '<?php echo site_url('jenis_transaksi'); ?>';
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
                            window.location.href = '<?php echo site_url('jenis_transaksi'); ?>';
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
</script>>