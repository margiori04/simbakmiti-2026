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
                    <h1 class="h3 mb-2 text-gray-800">Master Kegiatan Statistik</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
                        <li class="breadcrumb-item active">Kegiatan Statistik</li>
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
                        <div class="card-header">
                            <h3 class="card-title">List Kegiatan Statistik | </h3>
                            <a class="btn btn-primary btn-icon-split btn-sm" href="#" data-toggle="modal"
                                data-target="#tambahKegiatan">
                                <span> Tambah Kegiatan </span>
                            </a>
                            <a class="btn btn-success btn-icon-split btn-sm" href="#" data-toggle="modal"
                                data-target="#importKegiatan">
                                <span><i class="fa fa-file-excel"></i> Import Data</span>
                            </a>
                        </div>
                        <?php if ($this->session->flashdata('log_error')): ?>
                            <div class="alert alert-warning">
                                Terdapat error saat import. <a href="<?= $this->session->flashdata('log_error') ?>"
                                    target="_blank">Download log error</a>
                            </div>
                        <?php endif; ?>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Jenis Survei</th>
                                        <th>Jenis Kegiatan</th>
                                        <th>Nama</th>
                                        <th>Harga Satuan</th>
                                        <th>Satuan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>No</th>
                                        <th>Jenis Survei</th>
                                        <th>Jenis Kegiatan</th>
                                        <th>Nama</th>
                                        <th>Harga Satuan</th>
                                        <th>Satuan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </tfoot>
                                <tbody>

                                    <?php $no = 1;
                                    foreach ($vw_kegstat as $data): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= $data->jenis_survei ?></td>
                                            <td><?= $data->jenis_kegstat ?></td>
                                            <td><?= $data->nama ?></td>
                                            <td><?= $data->harga ?></td>
                                            <td><?= $data->satuan ?></td>
                                            <td style="text-align: center;">
                                                <a href="#" class="btn btn-warning" data-toggle="modal"
                                                    data-target="#edit<?= $data->kd_kegstat ?>"><i class="fa fa-edit"></i>
                                                </a>
                                                &nbsp;
                                                <a href="#" class="btn btn-danger" data-toggle="modal"
                                                    data-target="#delete<?= $data->kd_kegstat ?>"><i
                                                        class="fa fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach ?>
                                </tbody>
                            </table>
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
<!-- Tambah Kegiatan Modal-->
<div class="modal fade" id="tambahKegiatan" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLabel">Tambah Data Kegiatan</h4>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('./kegstat/add') ?>" method="post">
                    <div class="form-group">
                        <label for="j_survei">Jenis Survei: </label>
                        <select class="form-control" id="exampleFormControlSelect1" name="jenis_survei"
                            id="jenis_survei">
                            <option selected="selected">Pilih Jenis Survei</option>
                            <option value="Sensus">Sensus</option>
                            <option value="Survei">Survei</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="j_kegstat">Jenis Kegiatan Statistik: </label>
                        <select class="form-control" id="exampleFormControlSelect1" name="jenis_kegstat"
                            id="jenis_kegstat">
                            <option selected="selected">Pilih Jenis Survei</option>
                            <option value="Pencacahan">Pencacahan</option>
                            <option value="Pemeriksaan">Pemeriksaan</option>
                            <option value="Pengolahan">Pengolahan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="nama">Nama Kegiatan: </label>
                        <input type="text" name="nama" id="nama" class="form-control" placeholder="Nama Kegiatan"
                            aria-label="Nama Kegiatan">

                    </div>
                    <div class="form-group">
                        <label for="harga">Harga Satuan: </label>
                        <input type="text" name="harga" id="harga" class="form-control" placeholder="Harga Satuan"
                            aria-label="Harga Satuan">
                    </div>
                    <div class="form-group">
                        <label for="satuan">Satuan Kegiatan: </label>
                        <input type="text" name="satuan" id="satuan" class="form-control" placeholder="Satuan Kegiatan"
                            aria-label="Satuan Kegiatan">
                    </div>
                    <div class="form-group">
                        <label for="beban">MAK: </label>
                        <input type="text" name="beban" id="beban" class="form-control"
                            placeholder="9999.XXX.999.999.X.999999" aria-label="MAK">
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

<!-- Import Kegiatan Modal-->
<div class="modal fade" id="importKegiatan" tabindex="-1" role="dialog" aria-labelledby="importModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?= base_url('./kegstat/importkegstat') ?>" method="post" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="importModalLabel">Import Data Kegiatan Statistik</h4>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="import_kegstat">Pilih File Excel (.xlsx):</label>
                        <input type="file" name="import_kegstat" id="import_kegstat" class="form-control"
                            accept=".xlsx,.xls" required>
                        <small class="form-text text-muted">
                            Format kolom: B=kd_kegstat, C=jenis_survei, D=jenis_kegstat, E=nama, F=satuan, G=harga,
                            H=beban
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

<!-- Delete Mitra Modal-->
<?php foreach ($vw_kegstat as $data): ?>
    <div class="modal fade" id="delete<?= $data->kd_kegstat ?>" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="exampleModalLabel">Hapus Data Kegiatan</h4>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="<?= base_url('./kegstat/del'); ?>" method="post">
                        <div class="form-group">
                            <input type="hidden" readonly value="<?= $data->kd_kegstat; ?>" name="kd_mitra"
                                class="form-control">
                            <p>Apakah anda yakin menghapus mitra atas nama <?= $data->nama ?>?</p>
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

<!-- Edit Kegiatan Modal -->
<?php foreach ($vw_kegstat as $data): ?>
    <div class="modal fade" id="edit<?= $data->kd_kegstat ?>" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="exampleModalLabel">Edit Data Kegiatan</h4>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="<?= base_url('./kegstat/update'); ?>" method="post">
                        <div class="form-group">
                            <input type="hidden" readonly value="<?= $data->kd_kegstat; ?>" name="kd_kegstat"
                                class="form-control">
                            <label for="j_survei">Jenis Survei: </label>
                            <select class="form-control" id="exampleFormControlSelect1" name="jenis_survei"
                                id="jenis_survei">
                                <option selected="selected" value="<?= $data->jenis_survei ?>"><?= $data->jenis_survei ?>
                                </option>
                                <option>Pilih Jenis Survei</option>
                                <option value="Sensus">Sensus</option>
                                <option value="Survei">Survei</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="j_kegstat">Jenis Kegiatan Statistik: </label>
                            <select class="form-control" id="exampleFormControlSelect1" name="jenis_kegstat"
                                id="jenis_kegstat">
                                <option selected="selected" value="<?= $data->jenis_kegstat ?>"><?= $data->jenis_kegstat ?>
                                </option>
                                <option>Pilih Jenis Survei</option>
                                <option value="Pencacahan">Pencacahan</option>
                                <option value="Pemeriksaan">Pemeriksaan</option>
                                <option value="Pengolahan">Pengolahan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="nama">Nama Kegiatan: </label>
                            <input type="text" name="nama" id="nama" value="<?= $data->nama ?>" class="form-control"
                                placeholder="Nama Kegiatan" aria-label="Nama Kegiatan">
                        </div>
                        <div class="form-group">
                            <label for="harga">Harga Satuan: </label>
                            <input type="text" name="harga" id="harga" class="form-control" value="<?= $data->harga ?>"
                                placeholder="Harga Satuan" aria-label="Harga Satuan">
                        </div>
                        <div class="form-group">
                            <label for="satuan">Satuan Kegiatan: </label>
                            <input type="text" name="satuan" id="satuan" class="form-control" value="<?= $data->satuan ?>"
                                placeholder="Satuan Kegiatan" aria-label="Satuan Kegiatan">
                        </div>
                        <div class="form-group">
                            <label for="beban">MAK: </label>
                            <input type="text" name="beban" id="beban" class="form-control" value="<?= $data->beban ?>"
                                placeholder="9999.XXX.999.999.X.999999" aria-label="MAK">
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



<?php $this->load->view("_partial/footer.php"); ?>