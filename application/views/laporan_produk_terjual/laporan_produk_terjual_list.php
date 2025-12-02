<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="box box-warning box-solid">
    
                    <div class="box-header">
                        <h3 class="box-title">KELOLA HISTORY DATA PRODUK TERJUAL</h3>
                    </div>
        
        <div class="box-body">
        <form method="post" action="<?php echo site_url('laporan_produk_terjual/cetak_pdf'); ?>" style="margin-bottom: 10px;" id="print">
            <label for="bulan">Laporan Bulan:</label><br>
            <div style="display: flex; align-items: center;">
                <input class="form-control" type="month" name="bulan" id="bulan" style="margin-right:10px;">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fa fa-print" aria-hidden="true"></i> Cetak PDF
                </button>
            </div>
        </form>
        <table class="table table-bordered table-striped" id="mytable">
            <thead>
                <tr>
                    <th width="30px">No</th>
        		    <th>Id Penjualan</th>
                    <th>Tanggal Terjual</th>
        		    <th>Produk Terjual</th>
        		    <th>Stok Awal</th>
                    <th>Jumlah Terjual</th>
                    <th>Stok Akhir</th>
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
<script src="<?php echo base_url('assets/sweetalert2v11.js') ?>"></script>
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
                    ajax: {"url": "laporan_produk_terjual/json", "type": "POST"},
                    columns: [
                        {
                            "data": "id_laporan",
                            "orderable": false
                        },
                        {"data": "id_penjualan"},
                        {"data": "tanggal_terjual"},
                        {"data": "nama_produk"},
                        {"data": "stok_awal"},
                        {"data": "jumlah_terjual"},
                        {"data": "stok_akhir"},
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

            $('#print').submit(function(e) {
                e.preventDefault();

                const bulan = $('#bulan').val();

                if (bulan == '') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Anda harus memilih bulan!',
                        confirmButtonColor: '#d33'
                    });
                } else {
                    $.ajax({
                        type: 'POST',
                        url: '<?= site_url("laporan_produk_terjual/cetak_pdf/"); ?>' + bulan,
                        success: function(response) {
                            console.log(response);

                            if (response.trim() == 'gagal') {
                                Swal.fire({
                                    title: 'Gagal!',
                                    text: 'Data tidak ditemukan untuk bulan yang dipilih',
                                    icon: 'error',
                                    confirmButtonColor: '#d33'
                                });
                            } else {
                                window.location.href = '<?= site_url("laporan_produk_terjual/cetak_pdf/"); ?>' + bulan;
                            }
                        },
                        error: function() {
                            Swal.fire({
                                title: 'Gagal!',
                                text: 'Gagal memuat laporan',
                                icon: 'error',
                                confirmButtonColor: '#d33'
                            });
                        }
                    });
                }
            });
        </script>