 <!-- /.content-wrapper -->
 <footer class="main-footer">
     <strong>Copyright &copy; 2025 <a href="https://wa.me/6289605470905">I Putu Alit Yogantara</a>.</strong>
     <div class="float-right d-none d-sm-inline-block">
         <b>Version</b> 1.0
     </div>
 </footer>

 <!-- Control Sidebar -->
 <aside class="control-sidebar control-sidebar-dark">
     <!-- Control sidebar content goes here -->
 </aside>
 <!-- /.control-sidebar -->
 </div>
 <!-- ./wrapper -->

 <!-- jQuery -->
 <script src="<?= base_url() ?>/plugins/jquery/jquery.min.js"></script>
 <!-- jQuery UI 1.11.4 -->
 <script src="<?= base_url() ?>/plugins/jquery-ui/jquery-ui.min.js"></script>
 <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
 <script>
$.widget.bridge('uibutton', $.ui.button)
 </script>
 <!-- Bootstrap 4 -->
 <script src="<?= base_url() ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
 <!-- bs-custom-file-input -->
 <script src="<?= base_url() ?>/plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
 <!-- Tempusdominus Bootstrap 4 -->
 <script src="<?= base_url() ?>/plugins/moment/moment.min.js"></script>
 <script src="<?= base_url() ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
 <!-- Select2 -->
 <script src="<?= base_url() ?>/plugins/select2/js/select2.full.min.js"></script>
 <!-- ChartJS -->
 <script src="<?= base_url() ?>/plugins/chart.js/Chart.min.js"></script>
 <!-- Sparkline -->
 <script src="<?= base_url() ?>/plugins/sparklines/sparkline.js"></script>
 <!-- JQVMap -->
 <script src="<?= base_url() ?>/plugins/jqvmap/jquery.vmap.min.js"></script>
 <script src="<?= base_url() ?>/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
 <!-- jQuery Knob Chart -->
 <script src="<?= base_url() ?>/plugins/jquery-knob/jquery.knob.min.js"></script>
 <!-- daterangepicker -->
 <script src="<?= base_url() ?>/plugins/moment/moment-with-locales.min.js"></script>
 <script src="<?= base_url() ?>/plugins/daterangepicker/daterangepicker.js"></script>
 <!-- Summernote -->
 <script src="<?= base_url() ?>/plugins/summernote/summernote-bs4.min.js"></script>
 <!-- overlayScrollbars -->
 <script src="<?= base_url() ?>/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
 <!-- DataTables  & Plugins -->
 <script src="<?= base_url() ?>/plugins/datatables/jquery.dataTables.min.js"></script>
 <script src="<?= base_url() ?>/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
 <script src="<?= base_url() ?>/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
 <script src="<?= base_url() ?>/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
 <script src="<?= base_url() ?>/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
 <script src="<?= base_url() ?>/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
 <script src="<?= base_url() ?>/plugins/jszip/jszip.min.js"></script>
 <script src="<?= base_url() ?>/plugins/pdfmake/pdfmake.min.js"></script>
 <script src="<?= base_url() ?>/plugins/pdfmake/vfs_fonts.js"></script>
 <script src="<?= base_url() ?>/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
 <script src="<?= base_url() ?>/plugins/datatables-buttons/js/buttons.print.min.js"></script>
 <script src="<?= base_url() ?>/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
 <!-- AdminLTE App -->
 <script src="<?= base_url() ?>/dist/js/adminlte.js"></script>
 <!-- SweetAlert2 -->
 <script src="<?= base_url() ?>/plugins/sweetalert2/sweetalert2.min.js"></script>

 <!-- Toastr -->
 <script src="<?= base_url() ?>/plugins/toastr/toastr.min.js"></script>

 <!-- date-range-picker -->
 <script src="<?= base_url() ?>/plugins/daterangepicker/daterangepicker.js"></script>
 <!-- <script src="plugins/formadd/formadd.js"></script> !-->

 <script>
$(function() {
    bsCustomFileInput.init()
    moment.locale('id')
    //Date picker
    $('#reservationdate').datetimepicker({
        format: 'L',
        locale: 'id'
    })
    //Date range picker
    $('#reservation').daterangepicker({
        locale: {
            format: 'DD MMMM YYYY',
            language: 'id'
        }
    })
    $('#reservationdate2').datetimepicker({
        format: 'L',
        locale: 'id'
    })
    //Date range picker
    $('#reservation2').daterangepicker({
        locale: {
            format: 'DD MMMM YYYY',
            language: 'id'
        }
    })
    $('#jadwal_kegiatan').daterangepicker({
        locale: {
            format: 'DD MMMM YYYY',
            language: 'id'
        }
    })

    $('#mitra').DataTable({
        "buttons": ["excel"],
        "lengthChange": true,
        "info": false,
        "responsive": true,
    }).buttons().container().appendTo('#example2_wrapper .col-md-6:eq(0)')
    $('#example2').DataTable({
        "paging": true,
        "lengthChange": false,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
        "buttons": ["excel"]
    }).buttons().container().appendTo('#example2_wrapper .col-md-6:eq(0)')
    // Cek apakah tabel 'example3' sudah pernah diinisialisasi sebagai DataTable
    if (!$.fn.DataTable.isDataTable('#example3')) {

        var table = $('#example3').DataTable({
            "paging": true,
            "lengthChange": false,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            "buttons": ["excel"]
        });

        // Pindahkan tombol hanya jika tabel baru pertama kali dibuat
        table.buttons().container().appendTo('#example3_wrapper .col-md-6:eq(0)');

    } else {
        // Jika sudah ada, cukup ambil instance-nya tanpa menambah tombol lagi
        $('#example3').DataTable();
    }
    //$('#nextbtn').click(function() {
    //    $('.nav-pills > .active').next('li').find('a').trigger('click');
    //})

    //$('#prevbtn').click(function() {
    //    $('.nav-pills > .active').prev('li').find('a').trigger('click');
    //})


    //Initialize Select2 Elements
    $('.select2').select2()


    //Initialize Select2 Elements
    $('.select2bs4').select2({
        theme: 'bootstrap4'
    })

    $('#example1').DataTable({
        "responsive": true,
        "lengthChange": false,
        "autoWidth": false,
        "buttons": ["excel", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)')
    $('#example3').DataTable({
        "buttons": ["excel", "colvis"],
        "responsive": true,
        "lengthChange": false,
        "autoWidth": false,
    }).buttons().container().appendTo('#example3_wrapper .col-md-6:eq(0)')



});
 </script>

 <script type="text/javascript">
$('.select2-build').change(function() {
    let value = $(this).val();
    if (value === 'all' || (Array.isArray(value) && value.includes('all'))) {
        // Set value menjadi 'all' saja, hilangkan multiple
        $(this).removeAttr('multiple');
        $(this).val('all').trigger('change.select2');
    } else {
        // Jika bukan 'all', aktifkan multiple
        $(this).attr('multiple', 'multiple');
    }
});

$('#volume_1').change(function() {
    let volume = $('#volume_1').val();
    let harga_satuan = $('option:selected', '#kd_kegstat').attr('data-harga');
    $('#honor_1').val(volume * harga_satuan);
    cek_honor();
});

function cek_honor() {
    let countrow = $('.row_mitra').length;
    for (let i = 1; i <= countrow; i++) {
        let honor = $('#honor_' + i).val();
        let kd_mitra = $('#kd_mitra_' + i).val();
        let bulan = $('#bulan_assignment').val();
        let jenis_survei = $('#jenis_survei').val();
        let jenis_honor = $('#jenis_honor').val();
        $.ajax({
            type: 'POST',
            url: '<?= base_url("./ceksbml"); ?>',
            data: {
                kd_mitra: kd_mitra,
                bulan: bulan,
                honor: honor,
                jenis_survei: jenis_survei,
                jenis_honor: jenis_honor,
            },
            success: function(html) {
                $('.status_1').html(html);
                if ($('.fa-ban').length > 0) {
                    $('#submit').attr('disabled', true);
                } else {
                    $('#submit').removeAttr('disabled');
                }
            },
            error: function(data) {
                console.log(data);
            }
        })
    }


}
$('#kd_mitra_1').change(function() {
    let kd_mitra = $(this).val();
    let bulan = $('#bulan_assignment').val();
    let jenis_survei = $('#jenis_survei').val();
    $.ajax({
        type: 'POST',
        url: '<?= base_url("./cekmitra"); ?>',
        data: {
            kd_mitra: kd_mitra,
            bulan: bulan,
            jenis_survei: jenis_survei,
        },
        success: function(html) {
            $('.status_1').html(html);
            if ($('.fa-ban').length > 0) {
                $('#submit').attr('disabled', true);
            } else {
                $('#submit').removeAttr('disabled');
            }
        },
        error: function(data) {
            console.log(data);
        }
    })
});
$('#kd_kegstat').change(function() {
    let harga_satuan = $('option:selected', '#kd_kegstat').attr('data-harga');
    let jenis_survei = $('option:selected', this).attr('data-jensur');
    let jenis_honor = $('option:selected', this).attr('data-jenhon');
    $('#jenis_survei').val(jenis_survei);
    if (jenis_honor == "Pencacahan" || jenis_honor == "Pemeriksaan") {
        $('#jenis_honor').val("Pendataan Lapangan");
    } else {
        $('#jenis_honor').val("Pengolahan");
    }
    let countrow = $('.row_mitra').length;
    for (let i = 1; i <= countrow; i++) {

        let volume = $('#volume_' + i).val();
        $('#honor_' + i).val(volume * harga_satuan);
        cek_honor();
    }
});

//add
function add_mitra() {
    let countrow = $('.row_mitra').length + 1;
    $('.mitra').each(function() {
        $(this).append(
            `<tr class='row_mitra_` + countrow + ` row_mitra'>
                    <td style="text-align:center"><i class="fa fa-trash" style="color:red;" onclick="hapusrow(` +
            countrow + `)"></i></td>
                                    <td><select name="kd_mitra[]" id="kd_mitra_` + countrow + `" class="form-control smitra">
                                            <option selected="selected" disabled>Pilih Nama Mitra</option>
                                            <?php foreach ($vw_mitra as $data): ?>
                                            <option value="<?= $data->kd_mitra ?>"><?= $data->nama ?></option>
                                            <?php endforeach; ?>
                                        </select></td>
                                    <td><input type="text" id="volume_` + countrow + `" name="volume[]" class="form-control"></td>
                                    <td><input type="text" id="honor_` + countrow + `" readonly name="honor[]" class="form-control">
                                    </td>
                                    <td class="status_` + countrow +
            `" style="text-align: center;"></td>
                                    </tr>
                    `
        )
    });
    $('.smitra').select2();
    $('#volume_' + countrow).change(function() {
        let volume = $(this).val();
        let harga_satuan = $('option:selected', '#kd_kegstat').attr('data-harga');
        $('#honor_' + countrow).val(volume * harga_satuan);
        cek_honor();
    });

    function cek_honor() {
        let honor = $('#honor_' + countrow).val();
        let kd_mitra = $('#kd_mitra_' + countrow).val();
        let bulan = $('#bulan_assignment').val();
        let jenis_survei = $('#jenis_survei').val();
        let jenis_honor = $('#jenis_honor').val();
        $.ajax({
            type: 'POST',
            url: '<?= base_url("./ceksbml"); ?>',
            data: {
                kd_mitra: kd_mitra,
                bulan: bulan,
                honor: honor,
                jenis_survei: jenis_survei,
                jenis_honor: jenis_honor,
            },
            success: function(html) {
                $('.status_' + countrow).html(html);
                if ($('.fa-ban').length > 0) {
                    $('#submit').attr('disabled', true);
                } else {
                    $('#submit').removeAttr('disabled');
                }
            },
            error: function(data) {
                console.log(data);
            }
        })
    }
    $('#kd_mitra_' + countrow).change(function() {
        let kd_mitra = $(this).val();
        let bulan = $('#bulan_assignment').val();
        let jenis_survei = $('#jenis_survei').val();
        $.ajax({
            type: 'POST',
            url: '<?= base_url("./cekmitra"); ?>',
            data: {
                kd_mitra: kd_mitra,
                bulan: bulan,
                jenis_survei: jenis_survei,
            },
            success: function(html) {
                $('.status_' + countrow).html(html);
                if ($('.fa-ban').length > 0) {
                    $('#submit').attr('disabled', true);
                } else {
                    $('#submit').removeAttr('disabled');
                }
            },
            error: function(data) {
                console.log(data);
            }
        })
    });
}
//remove row mitra
function hapusrow(number_row) {
    $('.mitra').each(function() {
        $('.row_mitra_' + number_row).remove();
    });
}

$(document).ready(function() {
    $('#example2').on('click', '.rekap', function(e) {
        var kd_mitra = $(this).attr("data-id");
        var bulan = $(this).attr("data-bulan");
        var jml_honor = $(this).attr("data-honor");
        $('#dh').val(null).trigger('change');
        $.ajax({
            type: 'POST',
            url: '<?= base_url("./detailk"); ?>',
            data: {
                kd_mitra: kd_mitra,
                bulan: bulan,
                jml_honor: jml_honor
            },
            success: function(html) {
                $('#dh').html(html);
            },
            error: function(data) {
                console.log(data);
            }
        })
    });


    $('#bulan_kontrak').on('change', function(e) {
        var bk = $(this).val();
        $('#get_kontrak').val(null).trigger('change');
        $.ajax({
            type: 'POST',
            url: '<?= base_url("./getkontrak"); ?>',
            data: 'bk=' + bk,
            success: function(html) {
                $('#get_kontrak').html(html);
            },
            error: function(data) {
                console.log(data);
            }
        })
    });
    $('#bulan_pekerjaan').on('change', function(e) {
        var bk = $(this).val();
        $('#get_abk').val(null).trigger('change');
        $.ajax({
            type: 'POST',
            url: '<?= base_url("./getmatriks"); ?>',
            data: 'bk=' + bk,
            success: function(html) {
                $('#get_abk').html(html);
            },
            error: function(data) {
                console.log(data);
            }
        })
    });
});

<?php if ($this->session->flashdata('success')) { ?>
toastr.success("<?= $this->session->flashdata('success'); ?>");
<?php } ?>
<?php if ($this->session->flashdata('error')) { ?>
toastr.error("<?= $this->session->flashdata('error'); ?>");
<?php } ?>
<?php if ($this->session->flashdata('warning')) { ?>
toastr.warning("<?= $this->session->flashdata('warning'); ?>");
<?php } ?>
<?php if ($this->session->flashdata('info')) { ?>
toastr.info("<?= $this->session->flashdata('info'); ?>");
<?php } ?>

$(document).ready(function() {
    var table = $('#example2').DataTable();

    // Custom filter untuk rekap-yellow dan rekap-red
    var filterActive = false;

    $.fn.dataTable.ext.search.push(
        function(settings, data, dataIndex) {
            if (!filterActive) return true;
            var row = table.row(dataIndex).node();
            // Tampilkan baris jika ada cell kuning atau merah
            return $(row).find('td.rekap-yellow, td.rekap-red').length > 0;
        }
    );

    $('#filter-rekap-honor').on('click', function() {
        filterActive = true;
        table.draw();
    });

    $('#reset-rekap-honor').on('click', function() {
        filterActive = false;
        table.draw();
    });
});
 </script>


 </body>

 </html>