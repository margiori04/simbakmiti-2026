<!-- Detail Honor -->
<?php
$kd_mitra = $_POST['kd_mitra'];
$bRom = $_POST['bulan'];
$jml_honor = $_POST['jml_honor'];
$vw_data = $this->M_kontrak->jmlhonor($kd_mitra, $bRom);

?>

<table border="1" style="text-align:center;">
    <thead>
        <tr style="vertical-align:top;">
            <th width="3%" rowspan="2">No.</th>
            <th width="12%" rowspan="2">Uraian Tugas</th>
            <th width="10%" rowspan="2">Jangka Waktu</th>
            <th width="20%" colspan="2">Target Pekerjaan</th>
            <th width="15%" rowspan="2">Harga Satuan</th>
            <th width="15%" rowspan="2">Nilai Perjanjian</th>
            <th width="25%" rowspan="2">Beban Anggaran</th>
        </tr>
        <tr style="vertical-align:top;">
            <th width="10%">Volume</th>
            <th width="10%">Satuan</th>
        </tr>
        <tr style="vertical-align:top;">
            <th>(1)</th>
            <th>(2)</th>
            <th>(3)</th>
            <th>(4)</th>
            <th>(5)</th>
            <th>(6)</th>
            <th>(7)</th>
            <th>(8)</th>
        </tr>
    </thead>
    <tbody>
        <?php
        foreach ($vw_data['result'] as $data) :

            if ($bRom == "I") {
                $bulan = "Januari";
            } elseif ($bRom == "II") {
                $bulan = "Februari";
            } elseif ($bRom == "III") {
                $bulan = "Maret";
            } elseif ($bRom == "IV") {
                $bulan = "April";
            } elseif ($bRom == "V") {
                $bulan = "Mei";
            } elseif ($bRom == "VI") {
                $bulan = "Juni";
            } elseif ($bRom == "VII") {
                $bulan = "Juli";
            } elseif ($bRom == "VIII") {
                $bulan = "Agustus";
            } elseif ($bRom == "IX") {
                $bulan = "September";
            } elseif ($bRom == "X") {
                $bulan = "Oktober";
            } elseif ($bRom == "XI") {
                $bulan = "Nopember";
            } elseif ($bRom == "XII") {
                $bulan = "Desember";
            }
            $no = 1;
            $jenis_kegstat = $data->jenis_kegstat;
            $vw_detail = $this->M_kontrak->cek_honorbulan($kd_mitra, $bRom, $jenis_kegstat);
            foreach ($vw_detail as $honor) { ?>
                <tr style="vertical-align:top;">
                    <td><?= $no++ ?></td>
                    <td style="text-align: left;"><?= $honor->jenis_kegstat ?> <?= $honor->nm_kegstat ?></td>
                    <td><?= $honor->jadwal_kegiatan ?></td>
                    <td><?= $honor->volume ?></td>
                    <td><?= $honor->satuan ?></td>
                    <td><?= number_format($honor->harga, 0, ",", ".") ?></td>
                    <td><?= number_format($honor->jml_honor, 0, ",", ".") ?></td>
                    <td style="text-align: center;"><?= $honor->beban ?></td>
                </tr>
            <?php } ?>
        <?php endforeach ?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="6"><i>Total Honor Bulan <?php echo $bulan; ?></i></th>
            <th><?= $jml_honor ?></th>
        </tr>
        <?php
        $vw_kontrak = $this->M_kontrak->cetak_permitra($bRom, $kd_mitra);
        foreach ($vw_kontrak as $data):
            echo '
            <tr>
            
            <th colspan="6"><i>Download Kontrak ' . $data->jenis_petugas . ' Bulan ' . $bulan . '</i></th>
            <th>
            <a target="_BLANK" href="' . base_url('./kontrak/cetak/' . $data->id) . '">Download</a>
            </th>
            </tr>
            
            ';
        endforeach;
        $vw_bast = $this->M_bast->cetak_permitra($bRom, $kd_mitra);
        if (!empty($vw_bast) && isset($bulan) && isset($data->id)) {
            foreach ($vw_bast as $bast):
                echo '
            <tr>
                <th colspan="6"><i>Download BAST ' . $bast->jenis_petugas . ' Bulan ' . $bulan . '</i></th>
                <th>
                    <a target="_BLANK" href="' . base_url('./kontrak/bast/' . $bast->id) . '">Download</a>
                </th>
            </tr>';
            endforeach;
        } else {
            echo '<tr><td colspan="7">Data tidak tersedia atau variabel belum didefinisikan.</td></tr>';
        } ?>
    </tfoot>
</table>