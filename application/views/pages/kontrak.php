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
                        Manajemen dan Monitoring Beban Kerja Mitra
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
                        <li class="breadcrumb-item active">Manajemen Kontraktual</li>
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
                                <li class="nav-item"><a class="nav-link active" href="#assign"
                                        data-toggle="tab">Assignment Pekerjaan Mitra</a></li>
                                <li class="nav-item"><a class="nav-link" href="#rekaphonor" data-toggle="tab">Rekap
                                        Honor</a></li>
                                <?php if ($count_error > 0) { ?>
                                <li class="nav-item"><a class="nav-link" href="#errorinsert" data-toggle="tab">List
                                        Error Insert</a></li>
                                <?php } ?>
                            </ul>
                        </div>
                        <!-- /.box-header -->
                        <div class="card-body">
                            <div class="tab-content">
                                <div class="active tab-pane" id="assign">
                                    <div style="text-align: left;">
                                        <a class="btn btn-primary btn-icon-split btn-sm" href="#" data-toggle="modal"
                                            data-target="#tambahKontrak"><i class="fa fa-users"></i><span> Assignment
                                                Pekerjaan </span></a>
                                        <a class="btn btn-primary btn-icon-split btn-sm" href="#" data-toggle="modal"
                                            data-target="#importKontrak"><i class="fa fa-download"></i><span> Import
                                                Assignment Pekerjaan </span></a>
                                        <a class="btn btn-primary btn-icon-split btn-sm" href="#" data-toggle="modal"
                                            data-target="#buildkontrak">Kompilasi Kontrak Mitra</a>
                                        <a class="btn btn-primary btn-icon-split btn-sm" href="#" data-toggle="modal"
                                            data-target="#buildbast">Kompilasi BAST</a>
                                    </div><br>
                                    <div class="form-group">
                                        <select id="bulan_kontrak" name="bulan_kontrak">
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
                                    <div id="get_kontrak">

                                        <table class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Nama Mitra</th>
                                                    <th>Nama Kegiatan</th>
                                                    <th>Volume</th>
                                                    <th>Satuan</th>
                                                    <th>Honor</th>
                                                    <th>Jumlah</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td colspan="8" style="text-align: center;">Silahkan pilih bulan
                                                        kontrak
                                                        terlebih dahulu!</td>
                                                </tr>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Nama Mitra</th>
                                                    <th>Nama Kegiatan</th>
                                                    <th>Volume</th>
                                                    <th>Satuan</th>
                                                    <th>Honor</th>
                                                    <th>Jumlah</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>

                                <div class="tab-pane" id="rekaphonor">
                                    <div class="row mb-2">
                                        <div class="col"></div>
                                        <div class="col-auto">
                                            <div class="d-flex flex-row">
                                                <form action="<?= base_url('kontrak/cetakbulanan') ?>" method="post"
                                                    name="form_assignment" target="_BLANK" class="mr-2">
                                                    <div class="form-group mb-0 d-flex flex-row align-items-center">
                                                        <select id="bulan_kontrak" name="bulan"
                                                            class="form-control form-control-sm mr-2">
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
                                                        <button class="btn btn-primary" type="submit"><i
                                                                class="fa fa-print"> Cetak
                                                                Kontrak </i></button>
                                                    </div>
                                                </form>
                                                <!-- kontrak pes
                                                <form action="<?= base_url('kontrak/cetakpesgel1') ?>" method="post"
                                                    name="form_assignment" target="_BLANK" class="mr-2">
                                                    <div class="form-group mb-0 d-flex flex-row align-items-center">

                                                        <select id="bulan_kontrak" name="bulan"
                                                            class="form-control form-control-sm mr-2">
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
                                                        <button class="btn btn-primary" type="submit"><i
                                                                class="fa fa-print"> Cetak
                                                                PES Gel 1</i></button>
                                                    </div>
                                                </form>
                                                <form-- action="<?= base_url('kontrak/cetakpesgel2') ?>" method="post"
                                                    name="form_assignment" target="_BLANK" class="mr-2">
                                                    <div class="form-group mb-0 d-flex flex-row align-items-center">

                                                        <select id="bulan_kontrak" name="bulan"
                                                            class="form-control form-control-sm mr-2">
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
                                                        <button class="btn btn-primary" type="submit"><i
                                                                class="fa fa-print"> Cetak
                                                                PES Gel 2</i></button>
                                                    </div>
                                                </form-->
                                                <form action="<?= base_url('kontrak/cetakbast') ?>" method="post"
                                                    name="form_assignment" target="_BLANK" class="mr-2">
                                                    <div class="form-group mb-0 d-flex flex-row align-items-center">
                                                        <select id="bulan_bast" name="bulan"
                                                            class="form-control form-control-sm mr-2">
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
                                                        <button class="btn btn-primary" type="submit"><i
                                                                class="fa fa-print"> Cetak
                                                                BAST </i></button>
                                                    </div>
                                                </form>
                                                <!-- bast pes
                                                <form action="<?= base_url('kontrak/cetakbastpesgel1') ?>" method="post"
                                                    name="form_assignment" target="_BLANK" class="mr-2">
                                                    <div class="form-group mb-0 d-flex flex-row align-items-center">
                                                        <select id="bulan_bast" name="bulan"
                                                            class="form-control form-control-sm mr-2">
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
                                                        <button class="btn btn-primary" type="submit"><i
                                                                class="fa fa-print"> Cetak
                                                                BAST PES Gel1</i></button>
                                                    </div>
                                                </form>
                                                <form-- action="<?= base_url('kontrak/cetakbastpesgel2') ?>" method="post"
                                                    name="form_assignment" target="_BLANK" class="mr-2">
                                                    <div class="form-group mb-0 d-flex flex-row align-items-center">
                                                        <select id="bulan_bast" name="bulan"
                                                            class="form-control form-control-sm mr-2">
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
                                                        <button class="btn btn-primary" type="submit"><i
                                                                class="fa fa-print"> Cetak
                                                                BAST PES Gel2</i></button>
                                                    </div>
                                                </form-->
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <button class="btn btn-warning btn-sm" id="filter-rekap-honor">
                                            <i class="fa fa-filter"></i> Filter Honor 3.694.000 - 3.993.000
                                        </button>
                                        <button class="btn btn-secondary btn-sm" id="reset-rekap-honor">
                                            <i class="fa fa-undo"></i> Tampilkan Semua
                                        </button>
                                    </div>
                                    <table id="example2" class="table table-bordered table-striped"
                                        style="text-align:center;">
                                        <thead>
                                            <tr>
                                                <th rowspan="2" style="vertical-align: middle;">No</th>
                                                <th rowspan="2" style="vertical-align: middle;">Nama Mitra</th>
                                                <th colspan="12">Bulan</th>
                                            </tr>
                                            <tr>
                                                <th>Jan</th>
                                                <th>Feb</th>
                                                <th>Mar</th>
                                                <th>Apr</th>
                                                <th>Mei</th>
                                                <th>Jun</th>
                                                <th>Jul</th>
                                                <th>Agt</th>
                                                <th>Sep</th>
                                                <th>Okt</th>
                                                <th>Nop</th>
                                                <th>Des</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            foreach ($vw_mitra as $data) { ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= ucwords(strtolower($data->nama)) ?></td>
                                                <?php
                                                    $bulan = array('I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII');
                                                    for ($i = 0; $i < 12; $i++) {
                                                        $gethonor = $this->M_kontrak->cek_perbulan($data->kd_mitra, $bulan[$i]);
                                                        if (!empty($gethonor)) {
                                                            foreach ($gethonor as $d2) {
                                                                $total = (int)$d2->total;
                                                                $is_red = ($total == 3993000);
                                                                $is_yellow = ($total > 3694000 && $total < 3993000);
                                                                $cell_class = $is_red ? 'rekap-red' : ($is_yellow ? 'rekap-yellow' : '');
                                                                echo '<td class="' . $cell_class . '"><a href="#" class="rekap" data-honor="' . number_format($total, 0, ",", ".") . '" data-bulan="' . $bulan[$i] . '" data-id="' . $d2->kd_mitra . '" data-toggle="modal" data-target="#detailKontrak">' . number_format($total, 0, ",", ".") . '</a></td>';
                                                            }
                                                        } else {
                                                            echo '<td>-</td>';
                                                        }
                                                        //}
                                                    } ?>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama Mitra</th>
                                                <th>Jan</th>
                                                <th>Feb</th>
                                                <th>Mar</th>
                                                <th>Apr</th>
                                                <th>Mei</th>
                                                <th>Jun</th>
                                                <th>Jul</th>
                                                <th>Agt</th>
                                                <th>Sep</th>
                                                <th>Okt</th>
                                                <th>Nop</th>
                                                <th>Des</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                <!-- /.box-header -->
                                <?php if ($count_error > 0) { ?>
                                <div class="tab-pane" id="errorinsert">
                                    <div style="text-align: left;">
                                        <a class="btn btn-danger btn-icon-split btn-sm" href="#" data-toggle="modal"
                                            data-target="#delerror">Hapus Riwayat Error</a>
                                    </div><br>
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th width="5%">No</th>
                                                <th width="5%">Bulan</th>
                                                <th width="20%">Nama Mitra</th>
                                                <th width="20%">Nama Kegiatan</th>
                                                <th width="30%">Keterangan</th>
                                                <th width="10%">Waktu</th>
                                                <th width="10%">Tanggal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $no = 1;
                                                foreach ($vw_error as $data) :
                                                    $bulan_map = [
    "I" => "Januari", "II" => "Februari", "III" => "Maret", 
    "IV" => "April", "V" => "Mei", "VI" => "Juni",
    "VII" => "Juli", "VIII" => "Agustus", "IX" => "September",
    "X" => "Oktober", "XI" => "Nopember", "XII" => "Desember"
];
$bulan = isset($bulan_map[$data->bulan]) ? $bulan_map[$data->bulan] : "Tidak Diketahui";
                                                ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= $bulan ?></td>
                                                <td><?= $data->nm_mitra ?></td>
                                                <td><?= $data->nm_kegstat ?></td>
                                                <td><?= $data->keterangan ?></td>
                                                <td><?= $data->time ?></td>
                                                <td><?= $data->date ?></td>
                                            </tr>
                                            <?php endforeach ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>No</th>
                                                <th>Bulan</th>
                                                <th>Nama Mitra</th>
                                                <th>Nama Kegiatan</th>
                                                <th>Keterangan</th>
                                                <th>Waktu</th>
                                                <th>Tanggal</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                <?php } ?>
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
                        <label>File : </label>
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
                    <div class="form-group"><label for="kd_mitra">Pilih Mitra</label>
                        <select multiple name="kd_mitra" id="kd_mitra" class="select2 form-control select2-build">
                            <option value="all">Semua Mitra</option>
                            <?php foreach ($vw_mitra as $data): ?>
                            <option value="<?= $data->kd_mitra ?>"><?= $data->nama ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Bulan Pekerjaan: </label>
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
                        <label>Hari Kontrak: </label>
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
                        <label>Bulan Pekerjaan: </label>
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
                        <label>Hari Kontrak: </label>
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
            <form action="<?= base_url('kontrak/add') ?>" method="post" name="form_assignment">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="bulan_assignment">Bulan Pekerjaan: </label>
                        <select id="bulan_assignment" name="bulan" class="form-control">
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
                        <label for="kd_kegstat">Kegiatan Statistik: </label>
                        <select name="kd_kegstat" id="kd_kegstat" class="form-control select2">
                            <option selected="selected" disabled>Pilih Kegiatan Statistik</option>
                            <?php foreach ($vw_kegstat as $data): ?>
                            <option data-jenhon="<?= $data->jenis_kegstat ?>" data-jensur="<?= $data->jenis_survei ?>"
                                data-harga="<?= $data->harga ?>" value="<?= $data->kd_kegstat ?>">
                                <?= $data->jenis_kegstat ?> <?= $data->nama ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="hidden" id="jenis_survei" name="jenis_survei" class="form-control">
                        <input type="hidden" id="jenis_honor" name="jenis_honor" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Jadwal Kegiatan:</label>

                        <div class="input-group jadwal_kegiatan">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="far fa-calendar-alt"></i>
                                </span>
                            </div>
                            <input type="text" name="jadwal_kegiatan" class="form-control float-right"
                                id="jadwal_kegiatan">
                        </div>
                        <!-- /.input group -->
                    </div>
                    <div class="form-group">
                        <a class="btn btn-info" onclick="add_mitra()">Tambah Mitra</a>
                        <table border="1" class="table table-bordered table-striped dataTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Volume</th>
                                    <th>Total Honor</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody class="mitra">
                                <tr class="row_mitra row_mitra_1">
                                    <td>1</td>
                                    <td><select name="kd_mitra[]" id="kd_mitra_1" class="form-control select2">
                                            <option selected="selected" disabled>Pilih Nama Mitra</option>
                                            <?php foreach ($vw_mitra as $data): ?>
                                            <option value="<?= $data->kd_mitra ?>"><?= $data->nama ?></option>
                                            <?php endforeach; ?>
                                        </select></td>
                                    <td><input type="text" id="volume_1" name="volume[]" class="form-control"></td>
                                    <td><input type="text" id="honor_1" readonly name="honor[]" class="form-control">
                                    </td>
                                    <td class="status_1" style="text-align: center;"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary" id="submit" type="submit">Simpan Data</button>
                </div>
            </form>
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
<!-- Delete honor -->
<div class="modal fade" id="delete">
    <div class="modal-dialog" style="max-width: 1000px;">
        <div class="modal-content bg-danger">
            <div class="modal-header">
                <h4 class="modal-title">Hapus Honor</h4>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div id="delete_honor_body">

            </div>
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
<div class="modal fade" id="edit">
    <div class="modal-dialog" style="max-width: 1000px;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Edit Honor Petugas</h4>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="ed">

            </div>
        </div>
    </div>
</div>
<style>
.rekap-yellow {
    background-color: #fff3cd !important;
}

.rekap-red {
    background-color: #f8d7da !important;
    color: #721c24 !important;
    font-weight: bold;
}
</style>
<?php $this->load->view("_partial/footer.php"); ?>