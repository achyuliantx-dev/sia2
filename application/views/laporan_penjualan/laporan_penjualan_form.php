<div class="content-wrapper">
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo strtoupper($button) ?> DATA LAPORAN PENJUALAN</h3>
			</div>
			<form action="<?php echo $action; ?>" method="post">
			
				<table class='table table-bordered'>
	
					<tr>
						<td width='200'>Tanggal Laporan <?php echo form_error('tanggal_laporan') ?></td>
						<td>
							<input type="date" class="form-control" name="tanggal_laporan" id="tanggal_laporan" placeholder="Tanggal Laporan" value="<?php echo $tanggal_laporan; ?>" />
						</td>
					</tr>
					
					<tr>
						<td width='200'>Id Penjualan <?php echo form_error('id_penjualan') ?></td>
						<td>
							<select class="form-control select2" name="id_penjualan" id="id_penjualan" onchange="get_detail_penjualan()">
								<option value="">Silahkan Pilih</option>
			                    <?php foreach ($dtpenjualan as $option): ?>
			                      <option value="<?= $option->id_penjualan ?>"><?= $option->id_penjualan?></option>
			                    <?php endforeach; ?>
							</select>
						</td>
					</tr>
	
					<tr>
						<td width='200'>Jumlah Produk Terjual <?php echo form_error('jumlah_produk_terjual') ?></td><td><input type="text" class="form-control" name="jumlah_produk_terjual" id="jumlah_produk_terjual" placeholder="Jumlah Produk Terjual" value="<?php echo $jumlah_produk_terjual; ?>" readonly/></td>
					</tr>

					<tr>
						<td width='200'>Total Penjualan <?php echo form_error('total_penjualan') ?></td><td><input type="text" class="form-control" name="total_penjualan" id="total_penjualan" placeholder="Total Penjualan" value="<?php echo $total_penjualan; ?>" readonly/></td>
					</tr>
	
					<tr>
						<td></td>
						<td>
							<input type="hidden" name="id_laporan" value="<?php echo $id_laporan; ?>" /> 
							<button type="submit" class="btn btn-danger"><i class="fa fa-floppy-o"></i> <?php echo $button ?></button> 
							<a href="<?php echo site_url('laporan_penjualan') ?>" class="btn btn-info"><i class="fa fa-sign-out"></i> Kembali</a>
						</td>
					</tr>
	
				</table>
			</form>
		</div>
	</section>
</div>

<script type="text/javascript">
	function get_detail_penjualan() {
		var selectedId = $("#id_penjualan").val();
		$.ajax({
		    type: "POST",
		    url: "<?php echo base_url('Laporan_penjualan/get_detail_penjualan'); ?>",
		    data: { id_penjualan: selectedId },
		    dataType: "json",
		    success: function(data) {
		        if (data) {
		            $("#total_penjualan").val(data.total_penjualan);
		            $("#jumlah_produk_terjual").val(data.jumlah_produk_terjual);
		        } else {
		            alert("Data penjualan tidak ditemukan.");
		            // Handle ketika produk tidak ditemukan
		        }
		    },
		    error: function() {
		        alert("Terjadi kesalahan saat mengambil data penjualan.");
		        // Handle kesalahan AJAX
		    }
		});
	}

</script>
