 <!-- /.content-wrapper -->
 <footer class="main-footer">
     <strong>Copyright &copy; 2014-2021 <a href="https://adminlte.io">AdminLTE.io</a>.</strong>
     All rights reserved.
     <div class="float-right d-none d-sm-inline-block">
         <b>Version</b> 3.2.0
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
 <script src="plugins/jquery/jquery.min.js"></script>
 <!-- jQuery UI 1.11.4 -->
 <script src="plugins/jquery-ui/jquery-ui.min.js"></script>
 <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
 <script>
$.widget.bridge('uibutton', $.ui.button)
 </script>
 <!-- Bootstrap 4 -->
 <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
 <!-- Select2 -->
 <script src="plugins/select2/js/select2.full.min.js"></script>
 <!-- ChartJS -->
 <script src="plugins/chart.js/Chart.min.js"></script>
 <!-- Sparkline -->
 <script src="plugins/sparklines/sparkline.js"></script>
 <!-- JQVMap -->
 <script src="plugins/jqvmap/jquery.vmap.min.js"></script>
 <script src="plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
 <!-- jQuery Knob Chart -->
 <script src="plugins/jquery-knob/jquery.knob.min.js"></script>
 <!-- daterangepicker -->
 <script src="plugins/moment/moment-with-locales.min.js"></script>
 <script src="plugins/daterangepicker/daterangepicker.js"></script>
 <!-- Tempusdominus Bootstrap 4 -->
 <script src="plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
 <!-- Summernote -->
 <script src="plugins/summernote/summernote-bs4.min.js"></script>
 <!-- overlayScrollbars -->
 <script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
 <!-- DataTables  & Plugins -->
 <script src="plugins/datatables/jquery.dataTables.min.js"></script>
 <script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
 <script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
 <script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
 <script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
 <script src="plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
 <script src="plugins/jszip/jszip.min.js"></script>
 <script src="plugins/pdfmake/pdfmake.min.js"></script>
 <script src="plugins/pdfmake/vfs_fonts.js"></script>
 <script src="plugins/datatables-buttons/js/buttons.html5.min.js"></script>
 <script src="plugins/datatables-buttons/js/buttons.print.min.js"></script>
 <script src="plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
 <!-- AdminLTE App -->
 <script src="dist/js/adminlte.js"></script>
 <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
 <script src="dist/js/pages/dashboard.js"></script>
 <!-- SweetAlert2 -->
 <script src="plugins/sweetalert2/sweetalert2.min.js"></script>

 <!-- Toastr -->
 <script src="plugins/toastr/toastr.min.js"></script>
 <!-- bs-custom-file-input -->
 <script src="plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
 <!-- date-range-picker -->
 <script src="plugins/daterangepicker/daterangepicker.js"></script>
 <!-- <script src="plugins/formadd/formadd.js"></script> !-->


 <script type="text/javascript">
$(document).ready(function() {

    $('#jenis_kegstat').change(function() {
        var jenis_kegstat = $('#jenis_kegstat').val();
        var jenis_survei = $('#jenis_survei').val();
        $.ajax({
            url: "<?php echo site_url('kontrak/getkegstat');?>",
            method: "POST",
            data: {
                jenis_kegstat: jenis_kegstat,
                jenis_survei: jenis_survei
            },
            async: true,
            dataType: 'json',
            success: function(data) {


                $.each(data, function(key, value) {

                    $('select[name="kd_kegstat"]').append('<option value="' + value
                        .kd_kegstat + '">' + value.nama + '</option>');

                });

            }
        });
        return false;
    });


    $('#jmlpetugas').change(function() {
        var jmlpetugas = $('jmlpetugas').val();
        for (i = 0; i < jmlpetugas; i++) {

        }
    });

    $('#kd_kegstat').change(function() {
        var kd_kegstat = $('#kd_kegstat').val();
        $.ajax({
            url: "<?php echo site_url('kontrak/getharga');?>",
            method: "POST",
            data: {
                kd_kegstat: kd_kegstat
            },
            async: true,
            dataType: 'json',
            success: function(data) {

                var harga = '';
                //var html = '';
                var jensur = '';
                var i;
                for (i = 0; i < data.length; i++) {
                    harga += '' + data[i].harga;
                    jensur += '' + data[i].jenis_survei;
                    //html += '<option value='+data[i].kd_kegstat+'>'+data[i].nama+'</option>';
                }
                //$('#kd_kegstat').html(html);
                $('#harga').val(harga);
                $('#jensur').val(jensur);

            }
        });
        return false;
    });

    $("#volume").change(function() {
        var volume = parseInt($("#volume").val());
        var harga = parseInt($("#harga").val());
        var jumlah = volume * harga;
        $("#jumlah").val(jumlah);
    });

});
<?php if($this->session->flashdata('success')){ ?>
toastr.success("<?php echo $this->session->flashdata('success'); ?>");
<?php }else if($this->session->flashdata('error')){  ?>
toastr.error("<?php echo $this->session->flashdata('error'); ?>");
<?php }?>
 </script>

 <script>
$(function() {



    $('#jmlpetugas').change(function() {
        var jml_mitra = $('#jmlpetugas').val();
        var i;
        var j;
        var html;
        var tambah;
        for (i = 1; i <= jml_mitra; i++) {
            if (jml_mitra = '1') {
                tambah = '<button type="button" class="btn btn-success btn-tambah">'
            } else {
                if (i != jml_mitra) {
                    tambah =
                        '<button type="button" class="btn btn-success btn-tambah" style="display:none;">'
                } else {
                    tambah =
                        '<button type="button" class="btn btn-success btn-tambah" >'
                }
            }
            html += '<tr><td>' + i + '</td><td><select id="kd_mitra" name="kd_mitra[' + i +
                ']" class="form-control select2" style="width: 100%;"><option selected="selected">Pilih Nama Mitra</option><option value=""></option></select></td><td><input type="text" name="volume[' +
                i +
                ']" id="volume" class="form-control" placeholder="Volume" aria-label="Volume Assignment"></td><td><input type="text" name="harga" id="harga" class="form-control" placeholder="Harga Satuan" value="0" aria-label="Harga Satuan" readonly><input type="hidden" readonly value="Jenis Survei" id="jensur" name="jensur" class="form-control"></td><td><input type="text" name="jumlah[' +
                i +
                ']" id="jumlah" class="form-control" placeholder="Jumlah Honor" aria-label="Jumlah Honor" value="0" readonly></td><td><div class="button-group">' +
                tambah +
                '<i class="fa fa-plus"></i></button><button type="button" class="btn btn-danger btn-hapus"><i class="fa fa-times"></i></button></div></td></tr>';

        }

        $('#mitra').append(html);
    });

    $('#nextbtn').click(function() {
        $('.nav-pills > .active').next('li').find('a').trigger('click');
    });

    $('#prevbtn').click(function() {
        $('.nav-pills > .active').prev('li').find('a').trigger('click');
    });

    //Initialize Select2 Elements
    $('#kd_mitra,#kd_kegstat').select2({
        dropdownParent: $('#tambahKontrak')
    });

    //Initialize Select2 Elements
    $('.select2bs4').select2({
        theme: 'bootstrap4'
    });

    $('#example1').DataTable({
        "responsive": true,
        "lengthChange": false,
        "autoWidth": false,
        "buttons": ["excel", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');

    $('#example2').DataTable({
        "paging": true,
        "lengthChange": false,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
        "buttons": ["excel"]
    }).buttons().container().appendTo('#example2_wrapper .col-md-6:eq(0)');
    bsCustomFileInput.init();

    //Date picker
    $('#tglkontrak').datetimepicker({
        format: 'L',
        locale: 'id'
    });
    moment.locale('id');
    //Date range picker
    $('#rangekontrak').daterangepicker({
        locale: {
            format: 'DD MMMM YYYY',
            language: 'id'
        }
    });

});
 </script>
 </body>

 </html>