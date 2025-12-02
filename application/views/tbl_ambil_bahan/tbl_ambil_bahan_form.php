<div class="content-wrapper">
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo strtoupper($button) ?> DATA TBL_AMBIL_BAHAN</h3>
			</div>
			<form action="<?php echo $action; ?>" method="post" id="form_tbh">
			
				<table class='table table-bordered'>
	
					<tr>
						<td width='200'>Nama Bahan <?php echo form_error('id_bahan') ?></td><td><?php echo cmb_dinamis('id_bahan', 'bahan', 'nama_bahan', 'id_bahan') ?></td>
					</tr>
	
					<tr>
						<td width='200'>Tgl Ambil <?php echo form_error('tgl_ambil') ?></td>
						<td><input type="date" class="form-control" name="tgl_ambil" id="tgl_ambil" placeholder="Tgl Ambil" value="<?php echo $tgl_ambil; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Jumlah <?php echo form_error('jumlah') ?></td><td><input type="text" class="form-control" name="jumlah" id="jumlah" placeholder="Jumlah" value="<?php echo $jumlah; ?>" /></td>
					</tr>
	
					<tr>
						<td></td>
						<td>
							<input type="hidden" name="id_ambil_bahan" value="<?php echo $id_ambil_bahan; ?>" /> 
							<button type="submit" class="btn btn-danger"><i class="fa fa-floppy-o"></i> <?php echo $button ?></button> 
							<a href="<?php echo site_url('tbl_ambil_bahan') ?>" class="btn btn-info"><i class="fa fa-sign-out"></i> Kembali</a>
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
                        window.location.href = '<?php echo site_url('tbl_ambil_bahan'); ?>';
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
                        window.location.href = '<?php echo site_url('tbl_ambil_bahan'); ?>';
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