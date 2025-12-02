<div class="content-wrapper">
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo strtoupper($button) ?> DATA LAPORAN STOK BAHAN</h3>
			</div>
			<form action="<?php echo $action; ?>" method="post">
			
				<table class='table table-bordered'>
	
					<tr>
						<td width='200'>Id Bahan<?php echo form_error('id_bahan') ?></td>
						<td>
							<select class="form-control select2" name="id_bahan" id="id_bahan" onchange="filter_bahan(updateJumlahBeli)">
								<option value="">Silahkan Pilih</option>
			                    <?php foreach ($dtbahan as $option): ?>
			                      <option value="<?= $option->id_bahan ?>"><?= $option->id_bahan?> | <?= $option->nama_bahan?></option>
			                    <?php endforeach; ?>
							</select>
						</td>
					</tr>
	
					<tr>
						<td width='200'>Nama Bahan<?php echo form_error('nama_bahan') ?></td><td><input type="text" class="form-control" name="nama_bahan" id="nama_bahan" placeholder="Nama Bahan" readonly value="<?php echo $nama_bahan; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Stok Awal<?php echo form_error('stok_awal') ?></td><td><input type="text" class="form-control" name="stok_awal" id="stok_awal" placeholder="Stok Awal" readonly value="<?php echo $stok_awal; ?>" /></td>
					</tr>

					<tr>
						<td width='200'>Jumlah Beli<?php echo form_error('jumlah_beli') ?></td><td><input type="text" class="form-control" name="jumlah_beli" id="jumlah_beli" readonly placeholder="Jumlah Beli" value="<?php echo $jumlah_beli; ?>" /></td>
					</tr>

					<tr>
						<td width='200'>Stok Akhir<?php echo form_error('stok_akhir') ?></td>
						<td><input type="text" class="form-control" name="stok_akhir" id="stok_akhir" readonly placeholder="Stok Akhir" value="<?php echo $stok_akhir; ?>" /></td>
					</tr>

					<tr>
						<td width='200'>Tanggal Laporan<?php echo form_error('tanggal_laporan') ?></td><td><input type="date" class="form-control" name="tanggal_laporan" id="tanggal_laporan" placeholder="Tanggal Laporan" value="<?php echo $tanggal_laporan; ?>" /></td>
					</tr>
	
					<tr>
						<td></td>
						<td>
							<input type="hidden" name="id_laporan" value="<?php echo $id_laporan; ?>" /> 
							<button type="submit" class="btn btn-danger"><i class="fa fa-floppy-o"></i> <?php echo $button ?></button> 
							<a href="<?php echo site_url('laporan_stok_bahan') ?>" class="btn btn-info"><i class="fa fa-sign-out"></i> Kembali</a>
						</td>
					</tr>
	
				</table>
			</form>
		</div>
	</section>
</div>

<script type="text/javascript">
	function filter_bahan(callback) {
    	var selectedId = $("#id_bahan").val();

	    $.ajax({
	        type: "POST",
	        url: "<?php echo base_url('Laporan_stok_bahan/filter_bahan'); ?>",
	        data: { id_bahan: selectedId },
	        dataType: "json",
	        success: function(data) {
	            if (data) {
	                $("#nama_bahan").val(data.nama_bahan);
	                $("#stok_awal").val(data.stok);
	                if (typeof callback === 'function') {
	                    callback(); // Panggil callback setelah mengisi data
	                }
	            } else {
	                alert("Bahan tidak ditemukan.");
	                // Handle ketika produk tidak ditemukan
	            }
	        },
	        error: function() {
	            alert("Terjadi kesalahan saat mengambil data produk.");
	            // Handle kesalahan AJAX
	        }
	    });
	}


function updateJumlahBeli() {
    var selectedId = $("#id_bahan").val();
    //var tanggalLaporan = $("#tanggal_laporan").val();

    $.ajax({
        type: "POST",
        url: "<?php echo base_url('Laporan_stok_bahan/get_jumlah_beli'); ?>",
        data: { id_bahan: selectedId},
        dataType: "json",
        success: function(data) {
            if (data) {
                $("#jumlah_beli").val(data.jumlah_beli);
                hitungStokAkhir(); // Panggil fungsi hitungStokAkhir saat jumlah terjual diperbarui
            } else {
                $("#jumlah_beli").val(""); // Kosongkan jika tidak ada data
            }
        },
        error: function() {
            alert("Terjadi kesalahan saat mengambil data jumlah terjual.");
            // Handle kesalahan AJAX
        }
    });
}

function hitungStokAkhir() {
    var stokAwal = parseFloat($("#stok_awal").val()) || 0; 
    var jumlahBeli = parseFloat($("#jumlah_beli").val()) || 0; 
    var stokAkhir = stokAwal + jumlahBeli;
    $("#stok_akhir").val(stokAkhir);
}


$("#stok_awal, #jumlah_beli").on("input", function () {
    hitungStokAkhir(); // Panggil fungsi hitungStokAkhir saat ada perubahan pada input
});

// Function to be called when bahan is selected
function bahanSelected() {
    filter_bahan(function() {
        hitungStokAkhir(); // Panggil fungsi hitungStokAkhir setelah filter_produk selesai
    });
}

// Initialize stok akhir saat halaman dimuat
$(document).ready(function() {
    bahanSelected(); // Panggil bahanSelected saat halaman dimuat
});

</script>