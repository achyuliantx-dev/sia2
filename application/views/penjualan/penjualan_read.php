<div class="content-wrapper">
	
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title">DETAIL DATA PENJUALAN</h3>
			</div>
		
		<table class='table table-bordered'>    
			<tr>
                <td>Id Penjualan</td>
                <td><?php echo $penjualan->id_penjualan; ?></td>
            </tr>
            <tr>
                <td>Tanggal Penjualan</td>
                <td><?php echo $penjualan->tanggal_penjualan; ?></td>
            </tr>
            <tr>
                <td>Daftar Produk</td>
                <td>
                    <?php if (!empty($produk)): ?>
                        <ul>
                            <?php foreach ($produk as $product): ?>
                                <li>
                                    <?php echo $product->nama_produk; ?><br>
                                    Jumlah: <?php echo $product->jumlah; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        Tidak ada produk terkait.
                    <?php endif; ?>
                </td>
            </tr>
             <tr>
                <td>Total Harga</td>
                <td><?php echo $penjualan->total; ?></td>
            </tr>
	
			<tr>
				<td></td>
				<td><a href="<?php echo site_url('penjualan') ?>" class="btn btn-default">Kembali</a></td>
			</tr>
	
		</table>
		</div>
	</section>
</div>