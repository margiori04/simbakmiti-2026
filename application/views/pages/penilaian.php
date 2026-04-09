<?php
$this->load->view("_partial/header.php");
$this->load->view("_partial/nav.php");
$this->load->view("_partial/side.php");


?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <!-- Page Heading -->
                    <h1>
                        Penilaian Mitra
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
                        <li class="breadcrumb-item active">Analisa Beban Kerja</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header p-2">
                            <ul class="nav nav-pills">
                                <li class="nav-item"><a class="nav-link active" href="#matriks"
                                        data-toggle="tab">Matriks Beban Kerja</a></li>
                            </ul>
                        </div>
                        <!-- /.box-header -->
                        <div class="card-body">
                            <div class="tab-content">
                                <div class="active tab-pane" id="assign">
                                    <div class="form-group">
                                        <select id="bulan_pekerjaan" name="bulan_pekerjaan">
                                            <option selected="selected">Pilih Bulan Kontrak</option>
                                            <option value="I">Januari</option>
                                            <option value="II">Februari</option>
                                            <option value="III">Maret</option>
                                            <option value="IV">April</option>
                                            <option value="V">Mei</option>
                                            <option value="VI">Juni</option>
                                            <option value="VII">Juli</option>
                                            <option value="VIII">Agustus</option>
                                            <option value="IX">September</option>
                                            <option value="X">Oktober</option>
                                            <option value="XI">November</option>
                                            <option value="XII">Desember</option>
                                        </select>
                                    </div>
                                    <div id="get_abk">

                                        <table id="example1" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Nama Mitra</th>
                                                    <th>List Kegiatan</th>
                                                    <th>Jam Kerja</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td colspan="4" style="text-align: center;">Silahkan pilih bulan
                                                        terlebih dahulu!</td>
                                                </tr>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Nama Mitra</th>
                                                    <th>List Kegiatan</th>
                                                    <th>Jam Kerja</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- /.box-body -->
                        </div>
                        <!-- /.box -->
                    </div>
                    <!-- /.col -->
                </div>
            </div>
        </div>
        <!-- /.row -->
    </section>
    <!-- /.content -->
</div>

<div class="modal fade" id="importKontrak">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Import Assignment Kontrak</h4>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <form action="<?= base_url('kontrak/import') ?>" enctype="multipart/form-data" method="post"
                name="form_import">
                <div class="modal-body">

                    <div class="form-group">
                        <label for="import_assign">File : </label>
                        <div class="input-group">
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="exampleInputFile" name="import_assign">
                                <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary " type="submit">Import</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Build Kontrak -->
<div class="modal fade" id="buildkontrak">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Kompilasi Data Kontrak Mitra</h4>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <form action="<?= base_url('kontrak/build') ?>" method="post" name="form_assignment">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="bulan">Bulan Pekerjaan: </label>
                        <select name="bulan" class="form-control">
                            <option selected="selected">Pilih Bulan Pekerjaan</option>
                            <option value="I">Januari</option>
                            <option value="II">Februari</option>
                            <option value="III">Maret</option>
                            <option value="IV">April</option>
                            <option value="V">Mei</option>
                            <option value="VI">Juni</option>
                            <option value="VII">Juli</option>
                            <option value="VIII">Agustus</option>
                            <option value="IX">September</option>
                            <option value="X">Oktober</option>
                            <option value="XI">November</option>
                            <option value="XII">Desember</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="hari">Hari Kontrak: </label>
                        <select name="hari" class="form-control">
                            <option selected="selected">Pilih Hari Kontrak</option>
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                            <option value="Minggu">Minggu</option>
                        </select>
                    </div>
                    <!-- Date -->
                    <div class="form-group">
                        <label>Date:</label>
                        <div class="input-group date" id="reservationdate" data-target-input="nearest">
                            <input type="text" name="tanggal" class="form-control datetimepicker-input"
                                data-target="#reservationdate" />
                            <div class="input-group-append" data-target="#reservationdate" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>
                    </div>
                    <!-- Date range -->
                    <div class="form-group">
                        <label>Date range:</label>

                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="far fa-calendar-alt"></i>
                                </span>
                            </div>
                            <input type="text" name="rangekontrak" class="form-control float-right" id="reservation">
                        </div>
                        <!-- /.input group -->
                    </div>
                    <!-- /.form group -->
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary " type="submit">Build</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="buildbast">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Kompilasi Data BAST</h4>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <form action="<?= base_url('kontrak/buildbast') ?>" method="post" name="form_assignment">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="bulan">Bulan Pekerjaan: </label>
                        <select name="bulan" class="form-control">
                            <option selected="selected">Pilih Bulan Pekerjaan</option>
                            <option value="I">Januari</option>
                            <option value="II">Februari</option>
                            <option value="III">Maret</option>
                            <option value="IV">April</option>
                            <option value="V">Mei</option>
                            <option value="VI">Juni</option>
                            <option value="VII">Juli</option>
                            <option value="VIII">Agustus</option>
                            <option value="IX">September</option>
                            <option value="X">Oktober</option>
                            <option value="XI">November</option>
                            <option value="XII">Desember</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="hari">Hari Kontrak: </label>
                        <select name="hari" class="form-control">
                            <option selected="selected">Pilih Hari Kontrak</option>
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                            <option value="Minggu">Minggu</option>
                        </select>
                    </div>
                    <!-- Date -->
                    <div class="form-group">
                        <label>Date:</label>
                        <div class="input-group date" id="reservationdate2" data-target-input="nearest">
                            <input type="text" name="tanggal" class="form-control datetimepicker-input"
                                data-target="#reservationdate2" />
                            <div class="input-group-append" data-target="#reservationdate2"
                                data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>
                    </div>

                    <!-- /.form group -->
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary " type="submit">Build</button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="tambahKontrak">
    <div class="modal-dialog" style="max-width: 1000px;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Assignment Pekerjaan Mitra</h4>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('kontrak/add') ?>" method="post" name="form_assignment">
                    <div class="form-group">
                        <label for="bulan">Bulan Pekerjaan: </label>
                        <?php
                        if (date("m") == "01") {
                            $bp = '
                        <option value="I" selected="selected">Januari</option>
                        ';
                        } elseif (date("m") == "02") {
                            $bp = '
                        <option value="II" selected="selected">Februari</option>
                        ';
                        } elseif (date("m") == "03") {
                            $bp = '
                        <option value="III" selected="selected">Maret</option>
                        ';
                        } elseif (date("m") == "04") {
                            $bp = '
                        <option value="IV" selected="selected">April</option>
                        ';
                        } elseif (date("m") == "05") {
                            $bp = '
                        <option value="V" selected="selected">Mei</option>
                        ';
                        } elseif (date("m") == "06") {
                            $bp = '
                        <option value="VI" selected="selected">Juni</option>
                        ';
                        } elseif (date("m") == "07") {
                            $bp = '
                        <option value="VII" selected="selected">Juli</option>
                        ';
                        } elseif (date("m") == "08") {
                            $bp = '
                        <option value="VIII" selected="selected">Agustus</option>
                        ';
                        } elseif (date("m") == "09") {
                            $bp = '
                        <option value="IX" selected="selected">September</option>
                        ';
                        } elseif (date("m") == "10") {
                            $bp = '
                        <option value="X" selected="selected">Oktober</option>
                        ';
                        } elseif (date("m") == "11") {
                            $bp = '
                        <option value="XI" selected="selected">November</option>
                        ';
                        } elseif (date("m") == "12") {
                            $bp = '
                        <option value="XII" selected="selected">Desember</option>
                        ';
                        }
                        ?>
                        <select name="bulan" class="form-control" style="width: 100%;">
                            <?= $bp; ?>
                            <option>Pilih Bulan Pekerjaan</option>
                            <option value="I">Januari</option>
                            <option value="II">Februari</option>
                            <option value="III">Maret</option>
                            <option value="IV">April</option>
                            <option value="V">Mei</option>
                            <option value="VI">Juni</option>
                            <option value="VII">Juli</option>
                            <option value="VIII">Agustus</option>
                            <option value="IX">September</option>
                            <option value="X">Oktober</option>
                            <option value="XI">November</option>
                            <option value="XII">Desember</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="bank">Nama Mitra: </label>
                        <select id="kd_mitra" name="kd_mitra" class="form-control select2" style="width: 100%;">
                            <option selected="selected">Pilih Nama Mitra</option>
                            <?php foreach ($vw_mitra as $m) : ?>
                            <option value="<?= $m->kd_mitra ?>"><?= $m->nama ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="jenis_survei">Jenis Survei: </label>
                        <select id="jenis_survei" name="jenis_survei" class="custom-select" style="width: 100%;">
                            <option selected="selected">Pilih Jenis Survei</option>
                            <option value="Sensus">Sensus</option>
                            <option value="Survei">Survei</option>

                        </select>
                    </div>

                    <div class="form-group">
                        <label for="jenis_kegstat">Jenis Kegiatan Statistik: </label>
                        <select id="jenis_kegstat" name="jenis_kegstat" class="custom-select" style="width: 100%;">
                            <option selected="selected">Pilih Jenis Kegiatan</option>
                            <option value="Pencacahan">Pencacahan</option>
                            <option value="Pemeriksaan">Pemeriksaan</option>
                            <option value="Pengolahan">Pengolahan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="kd_kegstat">Kegiatan Statistik: </label>
                        <select id="kd_kegstat" name="kd_kegstat" class="form-control select2" style="width: 100%;">
                            <option>Pilih Kegiatan Statistik</option>

                        </select>
                    </div>
                    <div class="form-group">
                        <label for="volume">Volume: </label>
                        <input type="text" name="volume" id="volume" class="form-control" placeholder="Volume"
                            aria-label="Volume Assignment">
                        <span id="max"></span>
                        <input type="hidden" readonly value="Jenis Survei" id="jensur" name="jensur"
                            class="form-control">
                        <label for="Harga">Harga: </label>
                        <input type="text" name="harga" id="harga" class="form-control" placeholder="Harga Satuan"
                            value="0" aria-label="Harga Satuan" readonly>
                        <label for="Jumlah">Jumlah: </label>
                        <input type="text" name="jumlah" id="jumlah" class="form-control" placeholder="Jumlah Honor"
                            aria-label="Jumlah Honor" value="0" readonly>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                        <button class="btn btn-primary" type="submit">Tambah Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete riwayat error -->
<div class="modal fade" id="delerror">
    <div class="modal-dialog" style="max-width: 1000px;">
        <div class="modal-content bg-danger">
            <div class="modal-header">
                <h4 class="modal-title">Hapus Riwayat Error</h4>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('./kontrak/delerror'); ?>" method="post">
                    <div class="form-group">
                        <p>Apakah anda yakin menghapus riwayat error?</p>
                    </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button class="btn btn-outline-light pull-left" type="button" data-dismiss="modal">Cancel</button>
                <button class="btn btn-outline-light" type="submit">Hapus</button>
            </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="detailKontrak">
    <div class="modal-dialog" style="max-width: 1000px;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Detail Kontrak</h4>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body" id="dh">
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("_partial/footer.php"); ?>