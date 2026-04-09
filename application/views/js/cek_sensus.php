<?php
$kd_mitra = $_POST['kd_mitra'];
$bulan = $_POST['bulan'];
$jenis_survei = $_POST['jenis_survei'];
$vw_mitra = $this->M_kontrak->cek_perbulan($kd_mitra, $bulan);
$cek = $this->M_kontrak->jmlhonor($kd_mitra, $bulan);
if ($cek['rows'] > 0) {

    foreach ($vw_mitra as $data):
        if ($data->jenis_survei == "Sensus") {
            echo '<i class="fa fa-ban" style="color:red" title="Petugas tidak dapat dialokasikan pekerjaan karena mengikuti sensus."></i>';
        } elseif ($data->jenis_survei == "Survei" && $jenis_survei == "Sensus") {
            echo '<i class="fa fa-ban" style="color:red" title="Petugas tidak dapat dialokasikan pekerjaan sensus karena mengikuti kegiatan survei lainnya."></i>';
        } else {
            echo '<i class="fa fa-exclamation-circle" style="color:goldenrod;" title="Silahkan memasukan jumlah volume pekerjaan yang dialokasikan."></i>';
        }
    endforeach;
} else {
    echo '<i class="fa fa-exclamation-circle" style="color:goldenrod;" title="Silahkan memasukan jumlah volume pekerjaan yang dialokasikan."></i>';
}
