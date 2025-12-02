
<div class="content-wrapper">
	
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title">DETAIL DATA PEMBELIAN</h3>
			</div>
		
		<table class='table table-bordered'>        

			<tr>
                <td>Id Pembelian</td>
                <td><?php echo $pembelian->id_pembelian; ?></td>
            </tr>
            <tr>
                <td>Tanggal pembelian</td>
                <td><?php echo $pembelian->tanggal_pembelian; ?></td>
            </tr>
            <tr>
                <td>Daftar Bahan</td>
                <td>
                    <?php if (!empty($bahan)): ?>
                        <ul>
                            <?php foreach ($bahan as $product): ?>
                                <li>
                                    <?php echo $product->nama_bahan; ?><br>
                                    Jumlah : <?php echo $product->jumlah; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        Tidak ada bahan terkait.
                    <?php endif; ?>
                </td>
            </tr>
             <tr>
                <td>Total Harga</td>
                <td><?php echo $pembelian->total; ?></td>
            </tr>
	
			<tr>
				<td></td>
				<td><a href="<?php echo site_url('pembelian') ?>" class="btn btn-default">Kembali</a></td>
			</tr>
	
		</table>
		</div>
	</section>
</div>