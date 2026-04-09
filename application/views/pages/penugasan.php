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
                    <h1 class="h3 mb-2 text-gray-800"><?=$title?></h1>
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
                            <ul class="nav nav-pills">
                                <li class="nav-item active"><a class="nav-link active" href="#fpetugas"
                                        data-toggle="tab">Form Permohonan Petugas Mitra Statistik</a></li>
                                <li class="nav-item active"><a class="nav-link" href="#lpetugas"
                                        data-toggle="tab">Lampiran</a></li>
                            </ul>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <form action="add" method="post">
                                <div class="tab-content">
                                    <div class="active tab-pane" id="fpetugas">
                                        <table id="example1" class="table table-bordered table-striped">
                                            <tr>
                                                <td>Tanggal Permohonan</br><small
                                                        style="color:red;"><i>Format:Tahun-Bulan-Tanggal</i></small>
                                                </td>
                                                <td>
                                                    <input type="text" id="tglpengajuan" value="<?= date("Y-m-d")?>"
                                                        name="tanggal" class="form-control">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Pengelola Kegiatan</td>
                                                <td><select id="pengelola" name="pengelola"
                                                        class="form-control select2bs4" style="width: 100%;">
                                                        <option>Pilih Pengelola kegiatan</option>

                                                    </select></td>
                                            </tr>
                                            <tr>
                                                <td>Kegiatan Survei/Sensus</td>
                                                <td><select id="jenis_survei" name="jenis_survei" class="custom-select"
                                                        style="width: 100%;">
                                                        <option selected="selected">Pilih Jenis Survei</option>
                                                        <option value="Sensus">Sensus</option>
                                                        <option value="Survei">Survei</option>
                                                    </select></td>
                                            </tr>
                                            <tr>
                                                <td>Jenis Kegiatan</td>
                                                <td><select id="jenis_kegstat" name="jenis_kegstat"
                                                        class="custom-select" style="width: 100%;">
                                                        <option selected="selected">Pilih Jenis Kegiatan</option>
                                                        <option value="Pencacahan">Pencacahan</option>
                                                        <option value="Pemeriksaan">Pemeriksaan</option>
                                                        <option value="Pengolahan">Pengolahan</option>
                                                    </select></td>
                                            </tr>
                                            <tr>
                                                <td>Nama Kegiatan</td>
                                                <td><select id="kd_kegstat" name="kd_kegstat"
                                                        class="form-control select2bs4" style="width: 100%;">
                                                        <option>Pilih Kegiatan Statistik</option>

                                                    </select></td>
                                            </tr>
                                            <tr>
                                                <td>NAMA SOP/Pedoman</td>
                                                <td><input type="text" class="form-control"></td>
                                            </tr>
                                            <tr>
                                                <td>Tersedia Anggaran</td>
                                                <td>
                                                    <div class="icheck-primary d-inline">
                                                        <input type="radio" id="radioYa" name="anggaran" value="Tidak">
                                                        <label for="radioYa">
                                                            Tersedia
                                                        </label>
                                                    </div>
                                                    <div class="icheck-primary d-inline">
                                                        <input type="radio" id="radioTidak" name="anggaran"
                                                            value="Tidak">
                                                        <label for="radioTidak">
                                                            Tidak
                                                        </label>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Jumlah Petugas Yang Dialokasikan (Orang)</td>
                                                <td><input id="jmlpetugas" type="number" class="form-control"
                                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                                        value="0"></td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="tab-pane" id="lpetugas">
                                        <table id="example1" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Nama Mitra</th>
                                                    <th>Volume</th>
                                                    <th>Harga</th>
                                                    <th>Jumlah</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody id="mitra">
                                                <tr>

                                                </tr>
                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                        </div>
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer">
                        <div class="row">
                            <div class="col-md-5"></div>
                            <div class="col-md-2 text-center">
                                <a id="prevbtn" class="btn btn-primary">Prev</a>
                                <a id="nextbtn" class="btn btn-primary">Next</a>
                            </div>
                            <div class="col-md-5 text-right">
                                <button type="submit" class="btn btn-success"><i
                                        class="nav-icon fas fa-paper-plane"></i>Kirim</button>
                            </div>
                        </div>
                    </div>
                </div>
                </form>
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

<?php $this->load->view("_partial/footer.php"); ?>