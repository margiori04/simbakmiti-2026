<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?= base_url() ?>" class="brand-link">
        <img src="<?= base_url() ?>/dist/img/simakmasLogo.png" alt="SimakMas Logo"
            class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">SI MBAK MITI
            <?php if ($this->session->userdata('user_logged') != 1) {
                echo date("Y");
            } else {
                echo $this->session->userdata('tahun');
            } ?></span>
    </a>
    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar Menu -->
        <nav>
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Sidebar user panel (optional) -->
                <li class="nav-item">
                    <?php if ($this->session->userdata('user_logged') != 1) { ?>
                        <a href="<?= base_url('./login') ?>" class="user-panel nav-link d-flex" style="padding-left: 0;">
                            <div class="image">
                                <p class="img-circle elevation-2"
                                    style="background-color: grey;width: 40px;display: inline-block;height: 100%;text-align: center;font-size: 25px;">
                                </p>
                            </div>
                            <div class="info">
                                <p class="d-block">LOGIN</p>
                            </div>
                        </a>
                    <?php } else { ?>
                        <a href="#" class="user-panel nav-link d-flex" style="padding-left: 0;">
                            <div class="image" style="
    align-content: center;
">
                                <p class="img-circle elevation-2" style="background-color: grey;width: 40px;display: inline-block;height: 40px;text-align: center;font-size: 25px;">
                                    <?= substr($this->session->userdata('nama'), 0, 1) ?></p>
                                </p>
                            </div>

                            <div class="info">
                                <p class="d-block"><?= $this->session->userdata('nama') ?></p>
                            </div>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item"><a class="nav-link" style="text-align:right" href="">Edit Profile</a>
                            </li>
                            <li class="nav-item"><a class="nav-link" style="text-align:right"
                                    href="<?= base_url("./logout") ?>">Logout</a>
                            </li>
                        </ul>
                </li>
            <?php } ?>
            <li class="nav-item mt-2">
                <?php if ($title == "Dashboard") { ?>
                    <a href="<?= base_url() ?>" class="nav-link active">
                    <?php } else { ?>
                        <a href="<?= base_url() ?>" class="nav-link">
                        <?php } ?>
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                        </a>
            </li>
            <?php
            $role = $this->session->userdata('role');

            if ($this->session->userdata('user_logged') == TRUE) {


                if ($role == '0' || $role == '1') {
            ?>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-book"></i>
                            <p>Master
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <?php if ($title == "Manajemen Mitra") { ?>
                                    <a href="<?= base_url('admin/mitra') ?>" class="nav-link active">
                                    <?php } else { ?>
                                        <a href="<?= base_url('admin/mitra') ?>" class="nav-link">
                                        <?php } ?>
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>
                                            Mitra Statistik
                                        </p>
                                        </a>
                            </li>
                        <?php }
                    if ($role == '0' || $role == '1') {
                        ?>
                            <li class="nav-item">
                                <?php if ($title == "Manajemen Kegiatan Statistik") { ?>
                                    <a href="<?= base_url('admin/kegstat') ?>" class="nav-link active">
                                    <?php } else { ?>
                                        <a href="<?= base_url('admin/kegstat') ?>" class="nav-link">
                                        <?php } ?>
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>
                                            Kegiatan Statistik
                                        </p>
                                        </a>
                            </li>
                        </ul>
                    </li><?php } ?>
                <?php if ($role == '0' || $role == '1' || $role == '2') {
                ?>
                    <li class="nav-item">
                        <?php if ($title == "Manajemen Kontraktual") { ?>
                            <a href="<?= base_url('admin/kontrak') ?>" class="nav-link active">
                            <?php } else { ?>
                                <a href="<?= base_url('admin/kontrak') ?>" class="nav-link">
                                <?php } ?>
                                <i class="nav-icon far fa-file-alt"></i>
                                <p>
                                    Manajemen dan Monitoring Beban Kerja Mitra
                                </p>
                                </a>
                    </li>

                <?php } ?>
                <?php if ($role == '0') { ?>
                    <li class="nav-item">
                        <?php if ($title == "Manajemen User") { ?>
                            <a href="<?= base_url('admin/user') ?>" class="nav-link active">
                            <?php } else { ?>
                                <a href="<?= base_url('admin/user') ?>" class="nav-link">
                                <?php } ?>
                                <i class="nav-icon fas fa-users"></i>
                                <p>
                                    User
                                </p>
                                </a>
                    </li>
                <?php } ?>


            <?php
            } else { ?>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-book"></i>
                        <p>Master
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <?php if ($title == "Manajemen Mitra") { ?>
                                <a href="<?= base_url('mitra') ?>" class="nav-link active">
                                <?php } else { ?>
                                    <a href="<?= base_url('mitra') ?>" class="nav-link">
                                    <?php } ?>
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>
                                        Mitra Statistik
                                    </p>
                                    </a>
                        </li>

                        <li class="nav-item">
                            <?php if ($title == "Master Kegiatan Statistik") { ?>
                                <a href="<?= base_url('kegstat') ?>" class="nav-link active">
                                <?php } else { ?>
                                    <a href="<?= base_url('kegstat') ?>" class="nav-link">
                                    <?php } ?>
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>
                                        Kegiatan Statistik
                                    </p>
                                    </a>
                        </li>
                    </ul>
                </li>
            <?php } ?>

            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>