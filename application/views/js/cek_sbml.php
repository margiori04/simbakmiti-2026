<?php
$kd_mitra = $_POST['kd_mitra'];
$bulan = $_POST['bulan'];
$jenis_survei = $_POST['jenis_survei'];
$jenis_honor = $_POST['jenis_honor'];
$honor = $_POST['honor'];
$cek = $this->M_kontrak->jmlhonor($kd_mitra, $bulan);
if ($cek['rows'] > 0) {
    foreach ($cek['result'] as $data):
        $jenis_kegstat = $data->jenis_kegstat;
        if ($jenis_kegstat == "Pencacahan" || $jenis_kegstat == "Pemeriksaan") {
            $max = 3993000;
        } else {
            $max = 3694000;
        }

        if ((int)$data->jumlah_honor + (int)$honor > $max) {
            echo '<i class="fa fa-ban" style="color:red" title="Petugas tidak dapat dialokasikan pekerjaan karena melebihi Honorarium."></i>';
        } else {
            echo '<i class="fa fa-check-circle" style="color:green;" title="Mitra boleh dialokasikan."></i>';
        }

    endforeach;
} else {
    if ($jenis_honor == "Pencacahan" || $jenis_honor == "Pemeriksaan") {
        $max = 3993000;
    } else {
        $max = 3694000;
    }
    if ((int)$honor > $max) {
        echo '<i class="fa fa-ban" style="color:red" title="Petugas tidak dapat dialokasikan pekerjaan karena melebihi Honorarium."></i>';
    } else {
        echo '<i class="fa fa-check-circle" style="color:green;" title="Mitra boleh dialokasikan."></i>';
    }
}
