<div class="content-wrapper">
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo strtoupper($button) ?> DATA LAPORAN STOK PRODUK</h3>
			</div>
			<form action="<?php echo $action; ?>" method="post">
			
				<table class='table table-bordered'>
	
					<tr>
						<td width='200'>Id Produk<?php echo form_error('id_produk') ?></td>
						<td>
							<select class="form-control select2" name="id_produk" id="id_produk" onchange="filter_produk(updateJumlahTerjual)">
								<option value="">Silahkan Pilih</option>
			                    <?php foreach ($dtproduk as $option): ?>
			                      <option value="<?= $option->id_produk ?>"><?= $option->id_produk?> | <?= $option->nama_produk?></option>
			                    <?php endforeach; ?>
							</select>
						</td>
					</tr>
	
					<tr>
						<td width='200'>Nama Produk<?php echo form_error('nama_produk') ?></td><td><input type="text" class="form-control" name="nama_produk" id="nama_produk" placeholder="Nama Produk" readonly value="<?php echo $nama_produk; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Stok Awal<?php echo form_error('stok_awal') ?></td><td><input type="text" class="form-control" name="stok_awal" id="stok_awal" placeholder="Stok Awal" readonly value="<?php echo $stok_awal; ?>" /></td>
					</tr>

					<tr>
						<td width='200'>Jumlah Terjual<?php echo form_error('jumlah_terjual') ?></td><td><input type="text" class="form-control" name="jumlah_terjual" id="jumlah_terjual" readonly placeholder="Jumlah Terjual" value="<?php echo $jumlah_terjual; ?>" /></td>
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
							<a href="<?php echo site_url('laporan_stok_produk') ?>" class="btn btn-info"><i class="fa fa-sign-out"></i> Kembali</a>
						</td>
					</tr>
	
				</table>
			</form>
		</div>
	</section>
</div>

<script type="text/javascript">

	// document.getElementById("id_produk").addEventListener("change", function () {
	//     // Panggil fungsi filter_produk yang sudah ada
	//     filter_produk(function() {
	//         // Panggil fungsi updateJumlahTerjual setelah filter_produk selesai
	//         updateJumlahTerjual();
	//     });
	// });

	// function filter_produk() {
	// 	var selectedId = $("#id_produk").val();
	// 	$.ajax({
	// 	    type: "POST",
	// 	    url: "<?php echo base_url('Laporan_stok_produk/filter_produk'); ?>",
	// 	    data: { id_produk: selectedId },
	// 	    dataType: "json",
	// 	    success: function(data) {
	// 	        if (data) {
	// 	            $("#nama_produk").val(data.nama_produk);
	// 	            $("#stok_awal").val(data.stok);
	// 	        } else {
	// 	            alert("Produk tidak ditemukan.");
	// 	            // Handle ketika produk tidak ditemukan
	// 	        }
	// 	    },
	// 	    error: function() {
	// 	        alert("Terjadi kesalahan saat mengambil data produk.");
	// 	        // Handle kesalahan AJAX
	// 	    }
	// 	});
	// }


	function filter_produk(callback) {
    var selectedId = $("#id_produk").val();

    $.ajax({
        type: "POST",
        url: "<?php echo base_url('Laporan_stok_produk/filter_produk'); ?>",
        data: { id_produk: selectedId },
        dataType: "json",
        success: function(data) {
            if (data) {
                $("#nama_produk").val(data.nama_produk);
                $("#stok_awal").val(data.stok);
                if (typeof callback === 'function') {
                    callback(); // Panggil callback setelah mengisi data
                }
            } else {
                alert("Produk tidak ditemukan.");
                // Handle ketika produk tidak ditemukan
            }
        },
        error: function() {
            alert("Terjadi kesalahan saat mengambil data produk.");
            // Handle kesalahan AJAX
        }
    });
}

function updateJumlahTerjual() {
    var selectedId = $("#id_produk").val();
    //var tanggalLaporan = $("#tanggal_laporan").val();

    $.ajax({
        type: "POST",
        url: "<?php echo base_url('Laporan_stok_produk/get_jumlah_terjual'); ?>",
        data: { id_produk: selectedId},
        dataType: "json",
        success: function(data) {
            if (data) {
                $("#jumlah_terjual").val(data.jumlah_terjual);
                hitungStokAkhir(); // Panggil fungsi hitungStokAkhir saat jumlah terjual diperbarui
            } else {
                $("#jumlah_terjual").val(""); // Kosongkan jika tidak ada data
            }
        },
        error: function() {
            alert("Terjadi kesalahan saat mengambil data jumlah terjual.");
            // Handle kesalahan AJAX
        }
    });
}

function hitungStokAkhir() {
    var stokAwal = parseFloat($("#stok_awal").val()) || 0; // Ambil nilai stok awal, default ke 0 jika kosong
    var jumlahTerjual = parseFloat($("#jumlah_terjual").val()) || 0; // Ambil nilai jumlah terjual, default ke 0 jika kosong
    var stokAkhir = stokAwal - jumlahTerjual;
    $("#stok_akhir").val(stokAkhir);
}

$("#stok_awal, #jumlah_terjual").on("input", function () {
    hitungStokAkhir(); // Panggil fungsi hitungStokAkhir saat ada perubahan pada input
});

// Function to be called when produk is selected
function produkSelected() {
    filter_produk(function() {
        hitungStokAkhir(); // Panggil fungsi hitungStokAkhir setelah filter_produk selesai
    });
}

// Initialize stok akhir saat halaman dimuat
$(document).ready(function() {
    produkSelected(); // Panggil produkSelected saat halaman dimuat
});

</script>