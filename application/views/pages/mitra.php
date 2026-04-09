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
                    <h1 class="h3 mb-2 text-gray-800">Manajemen Mitra</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
                        <li class="breadcrumb-item active">Manajemen Mitra</li>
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
                                <li class="nav-item"><a class="nav-link active" href="#listmitra" data-toggle="tab">List
                                        Mitra</a></li>
                                <li class="nav-item"><a class="nav-link" href="#penilaian"
                                        data-toggle="tab">Penilaian</a></li>
                            </ul>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="tab-content">
                                <!-- List Mitra Tab Pane -->
                                
                                <!-- Tab Content -->
                                <div class="active tab-pane" id="listmitra">
                                    <div style="text-align: left;padding-bottom:10px">
                                        <a class="btn btn-primary btn-icon-split btn-sm" href="#" data-toggle="modal"
                                            data-target="#tambahMitra"><span> Tambah Mitra </span></a> <br>
                                    </div>
                                    <a class="btn btn-success btn-icon-split btn-sm" href="#" data-toggle="modal"
                                data-target="#importMitra">
                                <span><i class="fa fa-file-excel"></i> Import Data</span>
                            </a>
                                    <?php if($alert= $this->session->flashdata('alert')){
                                        echo $alert;
                                        }else{}?>
                                    <div>
                                        <table id="mitra" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Nama</th>
                                                    <th>Alamat</th>
                                                    <th>Pendidikan</th>
                                                    <th>No Telp</th>
                                                    <th>Pekerjaan</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tfoot>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Nama</th>
                                                    <th>Alamat</th>
                                                    <th>Pendidikan</th>
                                                    <th>No Telp</th>
                                                    <th>Pekerjaan</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </tfoot>
                                            <tbody>

                                                <?php $no = 1; foreach ($vw_mitra as $data) : ?>
                                                <tr>
                                                    <td><?= $no++ ?></td>
                                                    <td><?= ucwords(strtolower($data->nama)) ?></td>
                                                    <td><?= $data->alamat ?></td>
                                                    <td><?= $data->pendidikan ?></td>
                                                    <td><?= $data->no_telp ?></td>
                                                    <td><?= $data->pekerjaan ?></td>
                                                    <td style="text-align: center;"><a href="#" class="btn btn-warning"
                                                            data-toggle="modal" data-target="#edit<?=$data->kd_mitra?>">
                                                            <i class="fa fa-edit"></i>
                                                        </a>&nbsp;<a href="#" class="btn btn-success"
                                                            data-toggle="modal"
                                                            data-target="#upload<?=$data->kd_mitra?>">
                                                            <i class="fa fa-upload"></i>
                                                        </a>&nbsp;<a href="#" class="btn btn-danger" data-toggle="modal"
                                                            data-target="#delete<?=$data->kd_mitra?>">
                                                            <i class="fa fa-trash"></i>
                                                        </a></td>
                                                </tr>
                                                <?php endforeach ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <!-- /.list mitra tab-pane
                                <div class="tab-pane" id="penilaian">
                                    <table id="example2" class="table table-bordered table-striped"
                                        style="text-align: center;">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama</th>
                                                <th>Penilaian</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>$no++</td>
                                                <td>$nama</td>
                                                <td>
                                                    <div class="rating">
                                                        <progress class="rating-bg" value="2.7" max="5"></progress>
                                                        <svg>
                                                            <use xlink:href="#fivestars" />
                                                        </svg>
                                                    </div>
                                                </td>
                                                <td>
                                                    <a href="#" class="button">
                                                        <ion-icon name="ion-eye"></ion-icon>
                                                    </a>
                                                </td>
                                            </tr>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama</th>
                                                <th>Penilaian</th>
                                                <th>Aksi</th>
                                            </tr>
                                            </thead>
                                    </table>
                                </div-->
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <!-- /.col -->
                </div>
                <!-- /.row -->
            </div>
            <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->
<!-- Tambah Mitra Modal-->
<div class="modal fade" id="tambahMitra">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tambah Data Mitra</h4>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="add" method="post">
                    <div class="form-group">
                        <label for="nik">Nik Mitra : </label>
                        <input type="text" name="nik" id="nik" class="form-control" placeholder="Nama Mitra"
                            aria-label="NIk Mitra">
                    </div>
                    <div class="form-group">
                        <label for="nama">Nama Mitra : </label>
                        <input type="text" name="nama" id="nama" class="form-control" placeholder="Nama Mitra"
                            aria-label="Nama Lengkap Mitra">
                    </div>
                    <div class="form-group">
                        <label for="alamat">Alamat Mitra : </label>
                        <input type="text" name="alamat" id="alamat" class="form-control" placeholder="Alamat Mitra"
                            aria-label="Alamat Lengkap Mitra">
                    </div>
                    <div class="form-group">
                        <label for="pendidikan">Pendidikan Mitra : </label>
                        <select class="form-control" id="exampleFormControlSelect1" name="pendidikan" id="pendidikan">
                            <option value="SMA/SMK">SMA/SMK</option>
                            <option value="D1/D2/D3">D1/D2/D3</option>
                            <option value="D4/S1">D4/S1</option>
                            <option value="S2">S2</option>
                            <option value="S3">S3</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="telp">Nomor Telp Mitra : </label>
                        <input type="text" name="telp" id="telp" class="form-control" placeholder="62819-9999-9999"
                            aria-label="Telp Mitra">
                    </div>
                    <div class="form-group">
                        <label for="pekerjaan">Pekerjaan Mitra : </label>
                        <input type="text" name="pekerjaan" id="pekerjaan" class="form-control"
                            placeholder="Pekerjaan Mitra" aria-label="Pekerjaan Mitra">
                    </div>
                    <div class="form-group">
                        <label for="email">Email Mitra : </label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="Email Mitra"
                            aria-label="Email Mitra">
                    </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <button class="btn btn-primary" type="submit">Tambah Data</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- Delete Mitra Modal-->
<?php foreach ($vw_mitra as $data) : ?>
<div class="modal fade" id="delete<?= $data->kd_mitra?>">
    <div class="modal-dialog">
        <div class="modal-content bg-danger">
            <div class="modal-header">
                <h4 class="modal-title">Hapus Data Mitra</h4>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('./mitra/del'); ?>" method="post">
                    <div class="form-group">
                        <input type="hidden" readonly value="<?=$data->kd_mitra;?>" name="kd_mitra"
                            class="form-control">
                        <p>Apakah anda yakin menghapus mitra atas nama <?= $data->nama?>?</p>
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
<?php endforeach ?>

<!-- Edit Mitra Modal-->
<?php foreach ($vw_mitra as $data) : ?>
<div class="modal fade" id="edit<?=$data->kd_mitra?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLabel">Edit Data Mitra</h4>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('./mitra/update'); ?>" method="post">
                    <div class="form-group">
                        <input type="hidden" readonly value="<?=$data->kd_mitra;?>" name="kd_mitra"
                            class="form-control">
                        <label for="nik">NIK Mitra : </label>
                        <input type="text" name="nik" id="nik" value="<?= $data->nik ?>" class="form-control"
                            placeholder="NIK Mitra" aria-label="NIK Mitra">
                    </div>
                    <div class="form-group">
                        <label for="nama">Nama Mitra : </label>
                        <input type="text" name="nama" id="nama" value="<?= $data->nama ?>" class="form-control"
                            placeholder="Nama Mitra" aria-label="Nama Lengkap Mitra">
                    </div>
                    <div class="form-group">
                        <label for="alamat">Alamat Mitra : </label>
                        <input type="text" name="alamat" id="alamat" value="<?= $data->alamat ?>" class="form-control"
                            placeholder="Alamat Mitra" aria-label="Alamat Lengkap Mitra">
                    </div>
                    <div class="form-group">
                        <label for="pendidikan">Pendidikan Mitra : </label>
                        <select class="form-control" id="exampleFormControlSelect1" name="pendidikan" id="pendidikan">
                            <option selected="selected" value="<?= $data->pendidikan ?>"><?= $data->pendidikan ?>
                            </option>
                            <option>Pilih Pendidikan</option>
                            <option value="SMA/SMK">SMA/SMK</option>
                            <option value="D1/D2/D3">D1/D2/D3</option>
                            <option value="D4/S1">D4/S1</option>
                            <option value="S2">S2</option>
                            <option value="S3">S3</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="telp">Nomor Telp Mitra : </label>
                        <input type="text" name="telp" id="telp" value="<?= $data->no_telp ?>" class="form-control"
                            placeholder="62819-9999-9999" aria-label="Telp Mitra">
                    </div>
                    <div class="form-group">
                        <label for="pekerjaan">Pekerjaan Mitra : </label>
                        <input type="text" name="pekerjaan" id="pekerjaan" value="<?= $data->pekerjaan ?>"
                            class="form-control" placeholder="Pekerjaan Mitra" aria-label="Pekerjaan Mitra">
                    </div>
                    <div class="form-group">
                        <label for="email">Email Mitra : </label>
                        <input type="text" name="email" id="email" value="<?= $data->email ?>" class="form-control"
                            placeholder="Email Mitra" aria-label="Email Mitra">
                    </div>

            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Data</button>
            </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach ?>

<!-- Import Kegiatan Modal-->
<div class="modal fade" id="importMitra" tabindex="-1" role="dialog" aria-labelledby="importModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('./mitra/importmitra') ?>" method="post" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="importModalLabel">Import Data Mitra Statistik</h4>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="import_mitra">Pilih File Excel (.xlsx):</label>
                        <input type="file" name="import_mitra" id="import_mitra" class="form-control"
                            accept=".xlsx,.xls" required>
                        <small class="form-text text-muted">
                            Format kolom: A=kd_mitra, B=nama, C=alamat, D=no_telp, E=pendidikan, F=pekerjaan, G=email,
                            H=tahun mitra
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <button class="btn btn-success" type="submit">Import Data</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php $this->load->view("_partial/footer.php"); ?>