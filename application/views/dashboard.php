                <!-- Begin Page Content -->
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

                            <!-- Content Row -->
                            <div class="row" style="display: flex;justify-content: center;">
                                <!-- Earnings (Monthly) Card Example -->
                                <div class="card-body">
                                    <div class="card border-left-primary shadow h-100 py-2">
                                        <div class="row no-gutters align-items-center">
                                            <div class="card-body">
                                                <?php
                                                $this->load->view("_partial/quotes.php");
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row" style="display: flex;justify-content: center;">
                                <!-- Earnings (Monthly) Card Example -->
                                <div class="col-xl-3 col-md-6 mb-4">
                                    <a href="#">
                                        <div class="card border-left-primary shadow h-100 py-2">
                                            <div class="card-body">
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col-auto">
                                                        <img src="assets/img/korupsi.png" alt="anti_korupsi"
                                                            style="width: 50%;">
                                                        <span>Anti Korupsi</span>
                                                    </div>
                                                    <div class="col-auto"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <!-- Earnings (Annual) Card Example -->
                                <div class="col-xl-3 col-md-6 mb-4">
                                    <a href="#">
                                        <div class="card border-left-success shadow h-100 py-2">
                                            <div class="card-body">
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col mr-2">
                                                        <img src="assets/img/no_gratifikasi.png" alt="gratifikasi"
                                                            style="width: 50%;">
                                                        <span>Anti Gratifikasi</span>
                                                    </div>
                                                    <div class="col-auto">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <!-- Earnings (Annual) Card Example -->
                                <div class="col-xl-3 col-md-6 mb-4">
                                    <a href="https://s.bps.go.id/FormPengaduan5103" target="_BLANK">
                                        <div class="card border-left-warning shadow h-100 py-2">
                                            <div class="card-body">
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col mr-2">
                                                        <img src="assets/img/whistle.png" alt="wbs" style="width: 30%;">
                                                        <span>Whistle Blowing System</span>
                                                    </div>
                                                    <div class="col-auto">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>

                            </div>

                        </div>
                    </section>
                </div>

                <!-- End of Main Content -->
                <?php $this->load->view("_partial/footer.php"); ?>