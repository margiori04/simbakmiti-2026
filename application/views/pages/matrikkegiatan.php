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
                        Manajemen Matriks Kegiatan Statistik
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
                        <li class="breadcrumb-item active">Manajemen Matriks Kegiatan Statistik</li>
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
                                <li class="nav-item"><a class="nav-link active" href="#rekaphonor"
                                        data-toggle="tab">Matriks
                                        Kegiatan Statistik</a></li>
                            </ul>
                        </div>
                        <!-- /.box-header -->
                        <div class="card-body">
                            <div class="active tab-content">
                                <div class="active tab-pane" id="rekaphonor">
                                    <div style="text-align: left;">
                                        <a class="btn btn-primary btn-icon-split btn-sm" href="#" data-toggle="modal"
                                            data-target="#tambahMatrik"><i class="fa fa-users"></i><span> Matrik
                                                Kegiatan </span></a>
                                    </div>
                                </div><br>
                                <table id="example2" class="table table-bordered table-striped"
                                    style="text-align:center;">
                                    <thead>
                                        <tr>
                                            <th style="vertical-align: middle;">No</th>
                                            <th style="vertical-align: middle;">Nama Kegiatan</th>
                                            <th style="vertical-align: middle;">Bulan Pelaksanaan</th>
                                            <th style="vertical-align: middle;">Ketua Proyek</th>
                                            <th style="vertical-align: middle;">Anggota Proyek</th>
                                            <th style="vertical-align: middle;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                  $no = 1;
                  foreach ($vw_matrik as $data){ 
                    if($data->bulan=="I"){
                        $bulan = "Januari";
                      }elseif ($data->bulan=="II") {
                        $bulan = "Februari";
                      }elseif ($data->bulan=="III") {
                        $bulan = "Maret";
                      }elseif ($data->bulan=="IV") {
                        $bulan = "April";
                      }elseif ($data->bulan=="V") {
                        $bulan = "Mei";
                      }elseif ($data->bulan=="VI") {
                        $bulan = "Juni";
                      }elseif ($data->bulan=="VII") {
                        $bulan = "Juli";
                      }elseif ($data->bulan=="VIII") {
                        $bulan = "Agustus";
                      }elseif ($data->bulan=="IX") {
                        $bulan = "September";
                      }elseif ($data->bulan=="X") {
                        $bulan = "Oktober";
                      }elseif ($data->bulan=="XI") {
                        $bulan = "Nopember";
                      }elseif ($data->bulan=="XII") {
                        $bulan = "Desember";
                      }
                      ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= $data->nm_kegiatan ?>
                                            </td>
                                            <td><?= $bulan ?></td>
                                            <td><?= $data->ketua ?></td>
                                            <td><?= $data->anggota ?></td>
                                            <td>
                                                <a class="btn btn-success" href="#" data-toggle="modal"
                                                    data-target="#detailMatrik<?= $data->id_matrik ?>">Detail</a>
                                                <a class="btn btn-success" href="#" data-toggle="modal"
                                                    data-target="#editMatrik<?= $data->id_matrik ?>">Edit</a>
                                                <a class="btn btn-success" href="#" data-toggle="modal"
                                                    data-target="#delete<?= $data->id_matrik ?>">Delete</a>
                                            </td>

                                            <?php }?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th style="vertical-align: middle;">No</th>
                                            <th style="vertical-align: middle;">Nama Kegiatan</th>
                                            <th style="vertical-align: middle;">Bulan Pelaksanaan</th>
                                            <th style="vertical-align: middle;">Ketua Proyek</th>
                                            <th style="vertical-align: middle;">Anggota Proyek</th>
                                            <th style="vertical-align: middle;">Aksi</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            <!-- /.box-header -->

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

<div class="modal fade" id="tambahMatrik">
    <div class="modal-dialog" style="max-width: 1000px;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tambah Matrik Pekerjaan</h4>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('matrik/add')?>" method="post" name="form_assignment">
                    <div class="form-group">
                        <label for="nm_kegiatan">Kegiatan Statistik: </label>
                        <input type="text" id="nm_kegiatan" name="nm_kegiatan" class="form-control"
                            style="width: 100%;">
                    </div>
                    <div class="form-group">
                        <label for="bulan">Bulan Pekerjaan: </label>
                        <?php 
                  if(date("m")=="01"){
                    $bp = '
                    <option value="I" selected="selected">Januari</option>
                    ';
                  }elseif(date("m")=="02"){
                    $bp = '
                    <option value="II" selected="selected">Februari</option>
                    ';
                  }elseif(date("m")=="03"){
                    $bp= '
                    <option value="III" selected="selected">Maret</option>
                    ';
                  }elseif(date("m")=="04"){
                    $bp= '
                    <option value="IV" selected="selected">April</option>
                    ';
                  }elseif(date("m")=="05"){
                    $bp= '
                    <option value="V" selected="selected">Mei</option>
                    ';
                  }elseif(date("m")=="06"){
                    $bp= '
                    <option value="VI" selected="selected">Juni</option>
                    ';
                  }elseif(date("m")=="07"){
                    $bp= '
                    <option value="VII" selected="selected">Juli</option>
                    ';
                  }elseif(date("m")=="08"){
                    $bp= '
                    <option value="VIII" selected="selected">Agustus</option>
                    ';
                  }elseif(date("m")=="09"){
                    $bp= '
                    <option value="IX" selected="selected">September</option>
                    ';
                  }elseif(date("m")=="10"){
                    $bp = '
                    <option value="X" selected="selected">Oktober</option>
                    ';
                  }elseif(date("m")=="11"){
                    $bp = '
                    <option value="XI" selected="selected">November</option>
                    ';
                  }elseif(date("m")=="12"){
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
                        <label for="bank">Nama Ketua: </label>
                        <select id="ketua" name="ketua" class="form-control select2" style="width: 100%;">
                            <option selected="selected">Pilih Nama Pegawai</option>
                            <?php foreach ($vw_pegawai as $m) : ?>
                            <option value="<?= $m->nm_pegawai?>"><?= $m->nm_pegawai?></option>
                            <?php endforeach ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Anggota</label>
                        <select name="anggota[]" class="form-control select2" multiple="multiple"
                            data-placeholder="Pilih anggota" style="width: 100%;">
                            <?php foreach ($vw_pegawai as $m) : ?>
                            <option value="<?= $m->nm_pegawai?>"><?= $m->nm_pegawai?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Petugas</label>
                        <select name="petugas[]" class="form-control select2" multiple="multiple"
                            data-placeholder="Pilih petugas" style="width: 100%;">
                            <?php foreach ($vw_mitra as $m) : ?>
                            <option value="<?= $m->nama?>"><?= $m->nama?></option>
                            <?php endforeach ?>
                        </select>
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

<?php $no = 1; foreach ($vw_matrik as $data) : 
                  if($data->bulan=="I"){
      $bulan = "Januari";
    }elseif ($data->bulan=="II") {
      $bulan = "Februari";
    }elseif ($data->bulan=="III") {
      $bulan = "Maret";
    }elseif ($data->bulan=="IV") {
      $bulan = "April";
    }elseif ($data->bulan=="V") {
      $bulan = "Mei";
    }elseif ($data->bulan=="VI") {
      $bulan = "Juni";
    }elseif ($data->bulan=="VII") {
      $bulan = "Juli";
    }elseif ($data->bulan=="VIII") {
      $bulan = "Agustus";
    }elseif ($data->bulan=="IX") {
      $bulan = "September";
    }elseif ($data->bulan=="X") {
      $bulan = "Oktober";
    }elseif ($data->bulan=="XI") {
      $bulan = "Nopember";
    }elseif ($data->bulan=="XII") {
      $bulan = "Desember";
    }
    ?>

<div class="modal fade" id="detailMatrik<?= $data->id_matrik?>">
    <div class="modal-dialog" style="max-width: 1000px;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Detail Matrik <?= $data->nm_kegiatan ?></h4>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <table>
                    <tr>
                        <td>Ketua Kegiatan</td>
                        <td>:</td>
                        <td><?= $data->ketua ?></td>
                    </tr>
                    <tr>
                        <td>Bulan Kegiatan</td>
                        <td>:</td>
                        <td><?= $bulan ?></td>
                    </tr>
                    <tr>
                        <td style="vertical-align:top">Anggota</td>
                        <td style="vertical-align:top">:</td>
                        <td><?= $data->anggota ?></td>
                    </tr>
                    <tr>
                        <td style="vertical-align:top">Petugas</td>
                        <td style="vertical-align:top">:</td>
                        <td><?= $data->petugas ?></td>
                    </tr>
                    <tr>
                        <td style="vertical-align:top">Laporan Pengelolaan Proyek</td>
                        <td style="vertical-align:top">:</td>
                        <td><a class="btn btn-success" href="#">Menuju Link</a></td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <button class="btn btn-primary" type="submit">Tambah Data</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editMatrik<?= $data->id_matrik?>">
    <div class="modal-dialog" style="max-width: 1000px;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Edit Matrik Pekerjaan</h4>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('matrik/edit')?>" method="post" name="form_assignment">
                    <div class="form-group">
                        <label for="nm_kegiatan">Kegiatan Statistik: </label>
                        <input type="text" id="nm_kegiatan" name="nm_kegiatan" class="form-control" style="width: 100%;"
                            value="<?= $data->nm_kegiatan?>">
                    </div>
                    <div class="form-group">
                        <label for="bulan">Bulan Pekerjaan: </label>
                        <select name="bulan" class="form-control" style="width: 100%;">
                            <?= $bulan; ?>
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
                        <label for="bank">Nama Ketua: </label>
                        <select id="ketua" name="ketua" class="form-control select2" style="width: 100%;">
                            <option value="<?= $data->nm_kegiatan?>" selected="selected"><?= $data->nm_kegiatan?>
                            </option>
                            <option>Pilih Nama Pegawai</option>
                            <?php foreach ($vw_pegawai as $m) : ?>
                            <option value="<?= $m->nm_pegawai?>"><?= $m->nm_pegawai?></option>
                            <?php endforeach ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Anggota</label>
                        <select name="anggota[]" class="form-control select2" multiple="multiple"
                            data-placeholder="Pilih anggota" style="width: 100%;">
                            <?php foreach ($vw_pegawai as $m) : ?>
                            <option value="<?= $m->nm_pegawai?>"><?= $m->nm_pegawai?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Petugas</label>
                        <select name="petugas[]" class="form-control select2" multiple="multiple"
                            data-placeholder="Pilih petugas" style="width: 100%;">
                            <?php foreach ($vw_mitra as $m) : ?>
                            <option value="<?= $m->nama?>"><?= $m->nama?></option>
                            <?php endforeach ?>
                        </select>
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

<!-- Delete assignment -->
<div class="modal fade" id="delete<?=$data->id_matrik?>">
    <div class="modal-dialog" style="max-width: 1000px;">
        <div class="modal-content bg-danger">
            <div class="modal-header">
                <h4 class="modal-title">Delete Matrik Kegiatan</h4>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('./matrik/del'); ?>" method="post">
                    <div class="form-group">
                        <input type="hidden" readonly value="<?=$data->id_matrik;?>" name="id_matrik"
                            class="form-control">
                        <p>Apakah anda yakin menghapus Matrik Kegiatan <?= $data->nm_kegiatan?> </p>
                    </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button class="btn btn-outline-light pull-left" type="button" data-dismiss="modal">Cancel</button>
                <button class="btn btn-outline-light" type="submit">Hapus Data</button>
            </div>
            </form>
        </div>
    </div>
</div>
</div>
<?php endforeach ?>

</div>



<?php $this->load->view("_partial/footer.php"); ?>