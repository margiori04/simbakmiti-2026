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
        <h1 class="h3 mb-2 text-gray-800">Manajemen Users</h1>
        </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="breadcrumb-item active">Manajemen Users</li>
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
              <h3 class="card-title">List Users | </h3><a class="btn btn-primary btn-icon-split btn-sm" href="#" data-toggle="modal" data-target="#tambahUsers"><span> Tambah Users </span></a>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
            <?php if($alert= $this->session->flashdata('alert')){
                echo $alert;
            }else{}?>
            <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </tfoot>
                    <tbody>
                        
                        <?php $no = 1; foreach ($vw_users as $data) : ?>
                            <tr>
                            <?php 
                            if($data->role=="0"){
                                $role ="Admin";
                            }elseif($data->role=="1"){
                                $role ="PPK";
                            }elseif($data->role=="2"){
                                $role ="Pengelola SDM";
                            }
                            if($data->status=="1"){
                                    $status ="Aktif";
                                }elseif($data->status=="0"){
                                    $status ="Non Aktif";
                                }?>
                                <td><?= $no++ ?></td>
                                <td><?= $data->nama ?></td>
                                <td><?= $data->username ?></td>
                                <td><?= $role ?></td>
                                <td><?= $status ?></td>
                                <td style="text-align: center;"><a href="#" class="btn btn-warning" data-toggle="modal" data-target="#edit<?=$data->id_user?>">
                                    <i class="fa fa-edit"></i>
                                </a>&nbsp;<a href="#" class="btn btn-success" data-toggle="modal" data-target="#active<?=$data->id_user?>">Set Active
                                </a>&nbsp;<a href="#" class="btn btn-danger" data-toggle="modal" data-target="#deactive<?=$data->id_user?>">Set Deactive
                                </a>&nbsp;<a href="#" class="btn btn-danger" data-toggle="modal" data-target="#delete<?=$data->id_user?>">
                                    <i class="fa fa-trash"></i>
                                </a></td>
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
    <!-- Tambah Users Modal-->
<div class="modal fade" id="tambahUsers">
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title">Tambah Data User</h4>
            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
            </button>
        </div>
        <div class="modal-body">
            <form action="<?= base_url('./user/add')?>" method="post">
                <div class="form-group">
                    <label for="nama">Nama Pegawai : </label>
                    <input type="text" name="nama" id="nama" class="form-control" placeholder="Nama Pegawai" aria-label="Nama Pegawai">
                </div>
                <div class="form-group">
                    <label for="alamat">Username : </label>
                    <input type="text" name="username" id="username" class="form-control" placeholder="Username" aria-label="Username">
                </div>                
                <div class="form-group">
                    <label for="password">Password : </label>
                    <div class="input-group">
                    <input type="password" name="password" id="password" class="form-control" aria-label="Password">
                    <div class="input-group-append">
            <div class="input-group-text">
              <i class="fas fa-eye" id="togglePassword"></i>
            </div>
          </div>
                </div>
                </div>
                <div class="form-group">
                    <label for="role">Role : </label>
                    <select class="form-control" id="exampleFormControlSelect1" name="role" id="role">
                        <option value="2">Pengelola SDM</option>
                        <option value="1">PPK</option>
                        <option value="0">Admin</option>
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
    <!-- Delete User Modal-->
    <?php foreach ($vw_users as $data) : ?>
<div class="modal fade" id="delete<?= $data->id_user?>" >
<div class="modal-dialog">
    <div class="modal-content bg-danger">
        <div class="modal-header">
            <h4 class="modal-title">Hapus Data User</h4>
            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <form action="<?= base_url('./user/del'); ?>" method="post">
                <div class="form-group">
                <input type="hidden" readonly value="<?=$data->id_user;?>" name="id_user" class="form-control" >
                    <p>Apakah anda yakin menghapus User atas nama <?= $data->nama?>?</p>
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
<?php endforeach; ?>

  <!-- Active User Modal-->
  <?php foreach ($vw_users as $data) : ?>
<div class="modal fade" id="active<?= $data->id_user?>" >
<div class="modal-dialog">
    <div class="modal-content bg-success">
        <div class="modal-header">
            <h4 class="modal-title">Set Active User</h4>
            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <form action="<?= base_url('./user/status'); ?>" method="post">
                <div class="form-group">
                    <input type="hidden" readonly value="<?=$data->id_user;?>" name="id_user" class="form-control" >
                    <input type="hidden" readonly value="1" name="status" class="form-control" >
                    <p>Apakah anda yakin mengaktifkan User atas nama <?= $data->nama?>?</p>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button class="btn btn-outline-light pull-left" type="button" data-dismiss="modal">Cancel</button>
                <button class="btn btn-outline-light" type="submit">Set Active</button>
            </div>
        </form>
    </div>
</div>
</div>
<?php endforeach; ?>
   
  <!-- Deactive User Modal-->
  <?php foreach ($vw_users as $data) : ?>
<div class="modal fade" id="deactive<?= $data->id_user?>" >
<div class="modal-dialog">
    <div class="modal-content bg-danger">
        <div class="modal-header">
            <h4 class="modal-title">Deactive User</h4>
            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <form action="<?= base_url('./user/status'); ?>" method="post">
                <div class="form-group">
                <input type="hidden" readonly value="0" name="status" class="form-control" >
                <input type="hidden" readonly value="<?=$data->id_user;?>" name="id_user" class="form-control" >
                    <p>Apakah anda yakin menonaktifkan User atas nama <?= $data->nama?>?</p>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button class="btn btn-outline-light pull-left" type="button" data-dismiss="modal">Cancel</button>
                <button class="btn btn-outline-light" type="submit">Set Deactive</button>
            </div>
        </form>
    </div>
</div>
</div>
<?php endforeach; ?>
<!-- Edit User Modal-->
<?php foreach ($vw_users as $data) : ?>
    <div class="modal fade" id="edit<?=$data->id_user?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="exampleModalLabel">Edit Data User</h4>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="<?= base_url('./user/update'); ?>" method="post">
                    <div class="form-group">
                        <label for="nama">Nama Pegawai : </label>
                        <input type="hidden" readonly value="<?=$data->id_user;?>" name="id_user" class="form-control" >
                        <input type="text" value="<?= $data->nama?>" name="nama" id="nama" class="form-control" placeholder="Nama Pegawai" aria-label="Nama Pegawai">
                </div>
                <div class="form-group">
                    <label for="alamat">Username : </label>
                    <input type="text" name="username" value="<?= $data->username?>" id="username" class="form-control" placeholder="Username" aria-label="Username">
                </div>                
                <div class="form-group">
                    <label for="password">Password : </label>
                    <div class="input-group">
                    <input type="password" name="password" id="password" class="form-control" aria-label="Password">
                    <div class="input-group-append">
            <div class="input-group-text">
              <i class="fas fa-eye" id="togglePassword"></i>
            </div>
          </div>
                </div>
                </div>
                <div class="form-group">
                    <label for="role">Role : </label>
                    <select class="form-control" id="exampleFormControlSelect1" name="role" id="role">
                        <?php 
                            if($data->role=='0'){
                                $role = "admin";
                            }elseif($data->role=='1'){
                                $role = "PPK";
                            }elseif($data->role=='2'){
                                $role = "Pengelola SDM";
                            }
                        ?>
                        <option selected="selected" value="<?= $data->role?>"><?= $role ?></option>
                        <option value="2">Pengelola SDM</option>
                        <option value="1">PPK</option>
                        <option value="0">Admin</option>
                    </select>
                </div>    
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>
    <?php endforeach; ?>
    
    
<?php $this->load->view("_partial/footer.php"); ?>