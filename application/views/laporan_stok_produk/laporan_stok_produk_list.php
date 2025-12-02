<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="box box-warning box-solid">
    
                    <div class="box-header">
                        <h3 class="box-title">KELOLA DATA LAPORAN STOK PRODUK</h3>
                    </div>
        
        <div class="box-body">
        <div style="padding-bottom: 10px;">
        <?php echo anchor(site_url('laporan_stok_produk/create'), '<i class="fa fa-wpforms" aria-hidden="true"></i> Tambah Data', 'class="btn btn-danger btn-sm"'); ?></div>
        <form method="post" action="<?php echo site_url('laporan_stok_produk/cetak_pdf'); ?>">
            <label for="bulan">Pilih Bulan:</label>
            <input class="form-control" type="month" name="bulan" id="bulan" style="padding: 5px; box-sizing: border-box;" >
            <div style="text-align:right; margin: 10px 0 10px 0;">
                  <!-- <?php echo anchor(site_url('laporan_stok_produk/cetak_pdf'), '<i class="fa fa-print" aria-hidden="true"></i> Cetak PDF', 'class="btn btn-warning btn-sm"'); ?> -->
                <button type="submit" class="btn btn-warning btn-sm fa fa-print">CETAK PDF</button>
            </div>
        </form>
        <!-- <?php echo anchor(site_url('laporan_stok_produk/cetakpdf'), '<i class="fa fa-print" aria-hidden="true"></i> Cetak PDF', 'class="btn btn-warning btn-sm"'); ?> -->
        <table class="table table-bordered table-striped" id="mytable">
            <thead>
                <tr>
                    <th width="30px">No</th>
        		    <th>Id Produk</th>
        		    <th>Nama Produk</th>
        		    <th>Stok Awal</th>
                    <th>Jumlah Terjual</th>
                    <th>Stok Akhir</th>
                    <th>Tanggal Laporan</th>
        		    <th width="200px">Action</th>
                </tr>
            </thead>
	    
        </table>
        </div>
                    </div>
            </div>
            </div>
    </section>
</div>
        <script src="<?php echo base_url('assets/js/jquery-1.11.2.min.js') ?>"></script>
        <script src="<?php echo base_url('assets/datatables/jquery.dataTables.js') ?>"></script>
        <script src="<?php echo base_url('assets/datatables/dataTables.bootstrap.js') ?>"></script>
        <script type="text/javascript">
            $(document).ready(function() {
                $.fn.dataTableExt.oApi.fnPagingInfo = function(oSettings)
                {
                    return {
                        "iStart": oSettings._iDisplayStart,
                        "iEnd": oSettings.fnDisplayEnd(),
                        "iLength": oSettings._iDisplayLength,
                        "iTotal": oSettings.fnRecordsTotal(),
                        "iFilteredTotal": oSettings.fnRecordsDisplay(),
                        "iPage": Math.ceil(oSettings._iDisplayStart / oSettings._iDisplayLength),
                        "iTotalPages": Math.ceil(oSettings.fnRecordsDisplay() / oSettings._iDisplayLength)
                    };
                };

                var t = $("#mytable").dataTable({
                    initComplete: function() {
                        var api = this.api();
                        $('#mytable_filter input')
                                .off('.DT')
                                .on('keyup.DT', function(e) {
                                    if (e.keyCode == 13) {
                                        api.search(this.value).draw();
                            }
                        });
                    },
                    oLanguage: {
                        sProcessing: "loading..."
                    },
                    processing: true,
                    serverSide: true,
                    ajax: {"url": "laporan_stok_produk/json", "type": "POST"},
                    columns: [
                        {
                            "data": "id_laporan",
                            "orderable": false
                        },{"data": "id_produk"},{"data": "nama_produk"},{"data": "stok_awal"},{"data": "jumlah_terjual"},{"data": "stok_akhir"},{"data": "tanggal_laporan"},
                        {
                            "data" : "action",
                            "orderable": false,
                            "className" : "text-center"
                        }
                    ],
                    order: [[0, 'desc']],
                    rowCallback: function(row, data, iDisplayIndex) {
                        var info = this.fnPagingInfo();
                        var page = info.iPage;
                        var length = info.iLength;
                        var index = page * length + (iDisplayIndex + 1);
                        $('td:eq(0)', row).html(index);
                    }
                });
            });
        </script>