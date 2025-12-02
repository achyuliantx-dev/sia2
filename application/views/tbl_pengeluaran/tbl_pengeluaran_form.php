<div class="content-wrapper">
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo strtoupper($button) ?> DATA TBL_PENGELUARAN</h3>
			</div>
			<form action="<?php echo $action; ?>" method="post" id="form_tbh">
			
				<table class='table table-bordered'>
	
					<tr>
						<td width='200'>Nama Pengeluaran <?php echo form_error('nama_pengeluaran') ?></td><td><input type="text" class="form-control" name="nama_pengeluaran" id="nama_pengeluaran" placeholder="Nama Pengeluaran" value="<?php echo $nama_pengeluaran; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Nama Akun <?php echo form_error('id_akun') ?></td><td><?php echo cmb_dinamis('id_akun', 'akun', 'nama_akun', 'id_akun','DESC') ?></td>
					</tr>
	
					<tr>
						<td width='200'>Jenis Transaksi <?php echo form_error('jenis_transaksi') ?></td><td><?php echo cmb_dinamis('jenis_transaksi', 'jenis_transaksi', 'nama', 'id') ?></td>
					</tr>
	
					<tr>
						<td width='200'>Tanggal Pengeluaran <?php echo form_error('tgl_pengeluaran') ?></td>
						<td><input type="date" class="form-control" name="tgl_pengeluaran" id="tgl_pengeluaran" placeholder="Tgl Pengeluaran" value="<?php echo $tgl_pengeluaran; ?>" /></td>
					</tr>
					<tr>
						<td width='200'>Nominal <?php echo form_error('nominal') ?></td>
						<td><input type="text" class="form-control" name="nominal" id="nominal" placeholder="Nominal Pengeluaran" value="<?php echo $nominal; ?>" /></td>
					</tr>
					<tr>
						<td width='200'>Keterangan <?php echo form_error('keterangan') ?></td><td><input type="text" class="form-control" name="keterangan" id="keterangan" placeholder="Keterangan" value="<?php echo $keterangan; ?>" /></td>
					</tr>
	
					<tr>
						<td></td>
						<td>
							<input type="hidden" name="id_pengeluaran" value="<?php echo $id_pengeluaran; ?>" /> 
							<button type="submit" class="btn btn-danger"><i class="fa fa-floppy-o"></i> <?php echo $button ?></button> 
							<a href="<?php echo site_url('tbl_pengeluaran') ?>" class="btn btn-info"><i class="fa fa-sign-out"></i> Kembali</a>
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
                        window.location.href = '<?php echo site_url('tbl_pengeluaran'); ?>';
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
                        window.location.href = '<?php echo site_url('tbl_pengeluaran'); ?>';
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