<!-- Detail Honor -->
<?php 
    $kd_detail = $_POST['kd_detail'];
    $vw_detail = $this->M_kontrak->cetak_kontrak($kd_detail);
    $no = 1;
    foreach ($vw_detail as $data) :
        
        if ($data->bulan_pekerjaan == "I") {
            $bulan = "Januari";
        } elseif ($data->bulan_pekerjaan == "II") {
            $bulan = "Februari";
        } elseif ($data->bulan_pekerjaan == "III") {
            $bulan = "Maret";
        } elseif ($data->bulan_pekerjaan == "IV") {
            $bulan = "April";
        } elseif ($data->bulan_pekerjaan == "V") {
            $bulan = "Mei";
        } elseif ($data->bulan_pekerjaan == "VI") {
            $bulan = "Juni";
        } elseif ($data->bulan_pekerjaan == "VII") {
            $bulan = "Juli";
        } elseif ($data->bulan_pekerjaan == "VIII") {
            $bulan = "Agustus";
        } elseif ($data->bulan_pekerjaan == "IX") {
            $bulan = "September";
        } elseif ($data->bulan_pekerjaan == "X") {
            $bulan = "Oktober";
        } elseif ($data->bulan_pekerjaan == "XI") {
            $bulan = "Nopember";
        } elseif ($data->bulan_pekerjaan == "XII") {
            $bulan = "Desember";
        }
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
        $no = 1;
        $vw_honorbulanan = $this->M_kontrak->cek_honorbulan($data->kd_mitra, $data->bulan_pekerjaan);
        foreach ($vw_honorbulanan as $honor) { ?>
        <tr style="vertical-align:top;">
            <td><?= $no++ ?></td>
            <td style="text-align: left;"><?= $honor->nm_kegstat ?></td>
            <td><?= $honor->jadwal_kegiatan ?></td>
            <td><?= $honor->volume ?></td>
            <td><?= $honor->satuan ?></td>
            <td><?= number_format($honor->harga, 0, ",", ".") ?></td>
            <td><?= number_format($honor->jml_honor, 0, ",", ".") ?></td>
            <td style="text-align: left;"><?= $honor->beban ?></td>
        </tr>
        <?php } ?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="6"><i>Total Honor Bulan <?php echo $bulan; ?></i></th>
            <th><?= number_format($data->jml_honor, 0, ",", ".") ?></th>
        </tr>
        <tr>
            <th colspan="6"><i>Download Kontrak Bulan <?php echo $bulan; ?></i></th>
            <th><a target="_BLANK" href="<?= base_url('./kontrak/cetak/' . $data->id) ?>">Download</a>
            </th>
        </tr>
    </tfoot>
</table>

<?php endforeach; ?>