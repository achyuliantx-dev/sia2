<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="box box-warning box-solid">
    
                    <div class="box-header">
                        <h3 class="box-title">KELOLA DATA JENIS_TRANSAKSI</h3>
                    </div>
        
        <div class="box-body">
        <div style="padding-bottom: 10px;">
        <?php echo anchor(site_url('jenis_transaksi/create'), '<i class="fa fa-wpforms" aria-hidden="true"></i> Tambah Data', 'class="btn btn-danger btn-sm"'); ?></div>
        <table class="table table-bordered table-striped" id="mytable">
            <thead>
                <tr>
                    <th width="30px">No</th>
		    <th>Nama</th>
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

            .swal2-confirm,
            .swal2-cancel {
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
                    ajax: {"url": "jenis_transaksi/json", "type": "POST"},
                    columns: [
                        {
                            "data": "id",
                            "orderable": false
                        },{"data": "nama"},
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
                 $('#mytable').on('click', '.delete-btn', function(e) {
                    e.preventDefault();
                    var id = $(this).data('id');
                    
                    Swal.fire({
                        title: 'Hapus',
                        text: 'Apakah Anda Yakin Ingin Menghapus Data Ini?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Ya',
                        cancelButtonText: 'Tidak'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                type: 'POST',
                                url: '<?php echo site_url("jenis_transaksi/delete/"); ?>' + id,
                                success: function(response) {
                                    if (response.trim() == 'berhasil') {
                                        Swal.fire({
                                            title: 'Berhasil!',
                                            text: 'Data Berhasil Dihapus',
                                            icon: 'success',
                                            confirmButtonColor: '#3085d6',
                                            confirmButtonText: 'Ok'
                                         }).then((hasil) => {
                                            if (hasil.isConfirmed) {
                                                window.location = "";
                                            }
                                         });
                                    } else if (response.trim() == 'gagal') {
                                        Swal.fire({
                                            title: 'Gagal!',
                                            text: 'Data Gagal Dihapus!',
                                            icon: 'error',
                                            confirmButtonColor: '#d33'
                                        });
                                    } else if (response.trim() == 'data_used') {
                                        Swal.fire({
                                            title: 'Gagal!',
                                            text: 'Data Masih Digunakan oleh Tabel Lain',
                                            icon: 'error',
                                            confirmButtonColor: '#d33'
                                        });
                                    } else {
                                        Swal.fire({
                                            title: 'Gagal!',
                                            text: 'Terjadi Kesalahan!',
                                            icon: 'error',
                                            confirmButtonColor: '#d33'
                                        });
                                    }
                                },
                                error: function() {
                                    Swal.fire(
                                        'Error!',
                                        'Ada Sesuatu yang Salah!',
                                        'error'
                                    );
                                }
                            });
                        }
                    });
                });
            });
        </script>