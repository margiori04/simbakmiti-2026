<html>

<head>
    <title>Cetak Kontrak</title>
    <style>
    .header .page-number:after {
        content: counter(page);
    }
    </style>
</head>

<body>
    <?php

    foreach ($vw_kontrak as $data) {
        if ($data->bulan_pekerjaan == "I") {
            $nm_bulan = "Januari";
        } elseif ($data->bulan_pekerjaan == "II") {
            $nm_bulan = "Februari";
        } elseif ($data->bulan_pekerjaan == "III") {
            $nm_bulan = "Maret";
        } elseif ($data->bulan_pekerjaan == "IV") {
            $nm_bulan = "April";
        } elseif ($data->bulan_pekerjaan == "V") {
            $nm_bulan = "Mei";
        } elseif ($data->bulan_pekerjaan == "VI") {
            $nm_bulan = "Juni";
        } elseif ($data->bulan_pekerjaan == "VII") {
            $nm_bulan = "Juli";
        } elseif ($data->bulan_pekerjaan == "VIII") {
            $nm_bulan = "Agustus";
        } elseif ($data->bulan_pekerjaan == "IX") {
            $nm_bulan = "September";
        } elseif ($data->bulan_pekerjaan == "X") {
            $nm_bulan = "Oktober";
        } elseif ($data->bulan_pekerjaan == "XI") {
            $nm_bulan = "Nopember";
        } elseif ($data->bulan_pekerjaan == "XII") {
            $nm_bulan = "Desember";
        }

        $vw_petugas = $this->M_kontrak->get_jenispetugas($data->bulan_pekerjaan, $data->kd_mitra);
        foreach ($vw_petugas as $jp) {
            if ($jp->jenis_kegstat == "Pengolahan") {
                $petugas = "Petugas Pengolahan";
            } else {
                $petugas = "Petugas Pendataan Lapangan";
            }
        } ?>

    <div style="margin-left: 1.5cm;margin-right: 0.5cm; ">
        <div>
            <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;">
                <b>
                    PERJANJIAN KERJA<br>
                    <?= strtoupper($data->jenis_petugas) ?> KEGIATAN SURVEI/SENSUS TAHUN
                    <?= $this->session->userdata('tahun'); ?> <br>
                    PADA BADAN PUSAT STATISTIK KABUPATEN BADUNG<br>
                    NOMOR: 5103.<?= $data->no_kontrak ?><br>
                </b>
            </p>
        </div>
        <div>
            <p style="font-size: 12; text-align:justify; font-family:Bookman Old Style;">
                Pada hari ini <?= $data->hari ?>, tanggal <?= $data->tanggal ?>, bulan <?= $data->bulan_kontrak ?>,
                tahun
                <?= $data->tahun ?>, bertempat di Kantor BPS Kabupaten Badung, yang bertanda tangan di bawah ini:
            </p>
        </div>
        <div>
            <table style="font-size:12; text-align:justify; font-family:Bookman Old Style;">
                <tr style="vertical-align:top;">
                    <td width="3%">1. </td>
                    <td width="35%">Ayu Manik Pratiwi, SST., M.Si</td>
                    <td width="2%">:</td>
                    <td width="60%">Pejabat Pembuat Komitmen Badan Pusat Statistik Kabupaten Badung, berkedudukan di Jl.
                        Raya Darmasaba No.28 Abiansemal, Badung, Bali, bertindak untuk dan atas nama Badan Pusat
                        Statistik Kabupaten Badung, selanjutnya disebut sebagai <b>PIHAK PERTAMA</b>. </td>
                </tr>
                <tr>
                    <td><br></td>
                    <td><br></td>
                    <td><br></td>
                </tr>
                <tr style="vertical-align:top;">
                    <td width="3%">2. </td>
                    <td width="35%"><?= ucwords(strtolower($data->nm_mitra)) ?></td>
                    <td width="2%">:</td>
                    <td width="60%">
                        <?php if($this->session->userdata('tahun') == "2023"){ echo "Mitra Statistik"; }else{ echo $data->pekerjaan;} ?>,
                        berkedudukan di <?= $data->alamat ?>, bertindak untuk dan
                        atas nama
                        diri sendiri, selanjutnya disebut <b>PIHAK KEDUA</b>.</td>
                </tr>
            </table>
        </div>
        <div>
            <p style="font-size: 12; text-align:justify; font-family:Bookman Old Style;">
                bahwa <b>PIHAK PERTAMA</b> dan <b>PIHAK KEDUA</b> yang secara bersama-sama disebut <b>PARA PIHAK</b>,
                sepakat untuk mengikatkan diri dalam Perjanjian Kerja <?= $data->jenis_petugas ?> Kegiatan Survei/Sensus
                Tahun <?= $this->session->userdata('tahun'); ?> pada Badan Pusat Statistik Kabupaten Badung, yang
                selanjutnya disebut Perjanjian, dengan
                ketentuan-ketentuan sebagai berikut:
            </p>
        </div>
        <!-- Pasal-pasal !-->
        <div>
            <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;"><b>Pasal 1.</b></p>
            <p style="font-size: 12; text-align:justify; font-family:Bookman Old Style;">
                <b>PIHAK PERTAMA</b> memberikan pekerjaan kepada <b>PIHAK KEDUA</b> dan <b>PIHAK KEDUA</b> menerima
                pekerjaan dari <b>PIHAK PERTAMA</b> sebagai <?= $data->jenis_petugas ?> Kegiatan Survei/Sensus Tahun
                <?= $this->session->userdata('tahun'); ?>
                pada Badan Pusat Statistik Kabupaten Badung, dengan lingkup pekerjaan yang ditetapkan oleh <b>PIHAK
                    PERTAMA</b>.
            </p>
        </div>
        <div>
            <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;"><b>Pasal 2.</b></p>
            <p style="font-size: 12; text-align:justify; font-family:Bookman Old Style;">
                Ruang lingkup pekerjaan dalam Perjanjian ini mengacu pada wilayah kerja dan beban kerja sebagaimana
                tertuang dalam lampiran Perjanjian. Pedoman <?= $data->jenis_petugas ?> Wilayah Kegiatan Survei/Sensus
                Tahun <?= $this->session->userdata('tahun'); ?> pada Badan Pusat Statistik Kabupaten Badung, dan
                ketentuan-ketentuan yang ditetapkan oleh
                <b>PIHAK PERTAMA</b>.
            </p>
        </div>
        <div>
            <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;"><b>Pasal 3.</b></p>
            <p style="font-size: 12; text-align:justify; font-family:Bookman Old Style;">
                Jangka Waktu Perjanjian terhitung sejak tanggal <?= $data->range_kontrak ?>.
            </p>
        </div>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <div style="page-break-before: always;">
            <div class="header" style="vertical-align: top;">
                <div style="text-align: center;">
                    <span>-2-</span>
                </div>
            </div>
        </div>
        <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;"><b>Pasal 4.</b></p>
        <p style="font-size: 12; text-align:justify; font-family:Bookman Old Style;">
            <b>PIHAK KEDUA</b> berkewajiban melaksanakan seluruh pekerjaan yang diberikan oleh <b>PIHAK PERTAMA</b>
            sampai selesai, sesuai ruang lingkup pekerjaan sebagaimana dimaksud dalam Pasal 2, dengan menerapkan
            protokol kesehatan pencegahan <i>covid-19</i> yang berlaku di wilayah kerja masing-masing.
        </p>
        <div>
            <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;"><b>Pasal 5.</b></p>
            <table style="font-size:12; text-align:justify; font-family:Bookman Old Style;">
                <tr style="vertical-align:top;">
                    <td width="3%">(1) </td>
                    <td width="97%"><b>PIHAK KEDUA</b> berhak untuk mendapatkan honorarium petugas dari <b>PIHAK
                            PERTAMA</b> sebesar Rp.<?= number_format($data->jml_honor, 2, ",", "."); ?>
                        (<?= $data->terbilang ?> Rupiah) untuk pekerjaan sebagaimana dimaksud dalam Pasal 2, termasuk
                        biaya pajak, bea materai, pulsa dan kuota internet untuk komunikasi, dan jasa pelayanan
                        keuangan.</td>
                </tr>
                <tr style="vertical-align:top;">
                    <td width="3%">(2) </td>
                    <td width="97%"><b>PIHAK KEDUA</b> tidak diberikan honorarium tambahan apabila melakukan kunjungan
                        di luar jadwal atau terdapat tambahan waktu pelaksanaan pekerjaan.</td>
                </tr>
            </table>
        </div>
        <div>
            <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;"><b>Pasal 6.</b></p>
            <table style="font-size:12; text-align:justify; font-family:Bookman Old Style;">
                <tr style="vertical-align:top;">
                    <td width="3%">(1) </td>
                    <td width="97%">Pembayaran honorarium sebagaimana dimaksud dalam Pasal 5 dilakukan setelah <b>PIHAK
                            KEDUA</b> menyelesaikan dan menyerahkan seluruh hasil pekerjaan sebagaimana dimaksud dalam
                        Pasal 2 kepada <b>PIHAK PERTAMA</b>.</td>
                </tr>
                <tr style="vertical-align:top;">
                    <td width="3%">(2) </td>
                    <td width="97%">Pembayaran sebagaimana dimaksud pada ayat (1) dilakukan oleh <b>PIHAK PERTAMA</b>
                        kepada <b>PIHAK KEDUA</b> sesuai dengan ketentuan peraturan perundang-undangan.</td>
                </tr>
            </table>
        </div>
        <div>
            <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;"><b>Pasal 7.</b></p>
            <p style="font-size: 12; text-align:justify; font-family:Bookman Old Style;">
                Penyerahan hasil pekerjaan sebagaimana dimaksud dalam Pasal 2 dilakukan secara bertahap dan
                selambat-lambatnya seluruh hasil pekerjaan diserahkan sesuai jadwal yang tercantum dalam
                Lampiran, yang dinyatakan dalam Berita Acara Serah Terima Hasil Pekerjaan yang ditandatangani oleh
                <b>PARA PIHAK</b>.
            </p>
        </div>
        <div>
            <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;"><b>Pasal 8.</b></p>
            <p style="font-size: 12; text-align:justify; font-family:Bookman Old Style;">
                <b>PIHAK PERTAMA</b> dapat memutuskan Perjanjian ini secara sepihak sewaktu-waktu dalam hal <b>PIHAK
                    KEDUA</b> tidak dapat melaksanakan kewajibannya sebagaimana dimaksud dalam Pasal 4, termasuk dalam
                kondisi terindikasi terinfeksi virus <i>covid-19</i>, dengan menerbitkan Surat Pemutusan Perjanjian
                Kerja.
            </p>
        </div>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>

        <div style="page-break-before: always;">
            <div class="header" style="vertical-align: top;">
                <div style="text-align: center;">
                    <span>-3-</span>
                </div>
            </div>
        </div>
        <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;"><b>Pasal 9.</b></p>
        <table style="font-size:12; text-align:justify; font-family:Bookman Old Style;">
            <tr style="vertical-align:top;">
                <td width="3%">(1) </td>
                <td width="97%">Apabila <b>PIHAK KEDUA</b> mengundurkan diri pada saat/setelah pelaksanaan pekerjaan
                    dengan tidak menyelesaikan pekerjaan yang menjadi tanggung jawabnya, maka wajib
                    membayar ganti rugi kepada <b>PIHAK PERTAMA</b> sebesar
                    Rp.<?= number_format($data->jml_honor, 2, ",", "."); ?>.</td>
            </tr>
            <tr style="vertical-align:top;">
                <td width="3%">(2) </td>
                <td width="97%">Dikecualikan tidak membayar ganti rugi sebagaimana dimaksud pada ayat (1) kepada
                    <b>PIHAK PERTAMA</b>, apabila <b>PIHAK KEDUA</b> meninggal dunia, mengundurkan diri karena sakit
                    dengan keterangan rawat inap, terindikasi terinfeksi virus <i>covid-19</i>, kecelakaan dengan
                    keterangan kepolisian, dan/atau telah diberikan Surat Pemutusan Perjanjian Kerja dari <b>PIHAK
                        PERTAMA</b>.
                </td>
            </tr>
            <tr style="vertical-align:top;">
                <td width="3%">(3) </td>
                <td width="97%">Dalam hal terjadi peristiwa sebagaimana dimaksud pada ayat (2), <b>PIHAK PERTAMA</b>
                    membayarkan honorarium kepada <b>PIHAK KEDUA</b> secara proporsional sesuai pekerjaan yang telah
                    dilaksanakan.</td>
            </tr>
        </table>
        <div>
            <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;"><b>Pasal 10.</b></p>
            <table style="font-size:12; text-align:justify; font-family:Bookman Old Style;">
                <tr style="vertical-align:top;">
                    <td width="3%">(1) </td>
                    <td width="97%">Apabila terjadi Keadaan Kahar, yang meliputi bencana alam dan bencana sosial,
                        <b>PIHAK KEDUA</b> memberitahukan kepada <b>PIHAK PERTAMA</b> dalam waktu paling lambat 7
                        (tujuh) hari sejak mengetahui atas kejadian Keadaan Kahar dengan menyertakan bukti.
                    </td>
                </tr>
                <tr style="vertical-align:top;">
                    <td width="3%">(2) </td>
                    <td width="97%">Pada saat terjadi Keadaan Kahar, pelaksanaan pekerjaan oleh <b>PIHAK KEDUA</b>
                        dihentikan sementara dan dilanjutkan kembali setelah Keadaan Kahar berakhir, namun apabila
                        akibat Keadaan Kahar tidak memungkinkan dilanjutkan/diselesaikannya pelaksanaan pekerjaan,
                        <b>PIHAK KEDUA</b> berhak menerima honorarium secara proporsional sesuai pekerjaan yang telah
                        dilaksanakan.
                    </td>
                </tr>
            </table>
        </div>
        <div>
            <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;"><b>Pasal 11.</b></p>
            <p style="font-size: 12; text-align:justify; font-family:Bookman Old Style;">
                Segala sesuatu yang belum atau tidak cukup diatur dalam Perjanjian ini, dituangkan dalam perjanjian
                tambahan/<i>addendum</i> dan merupakan bagian tidak terpisahkan dari perjanjian ini. </p>
        </div>
        <div>
            <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;"><b>Pasal 12.</b></p>
            <table style="font-size:12; text-align:justify; font-family:Bookman Old Style;">
                <tr style="vertical-align:top;">
                    <td width="3%">(1) </td>
                    <td width="97%">Segala perselisihan atau perbedaan pendapat yang timbul sebagai akibat adanya
                        Perjanjian ini akan diselesaikan secara musyawarah untuk mufakat. </td>
                </tr>
                <tr style="vertical-align:top;">
                    <td width="3%">(2) </td>
                    <td width="97%">Apabila perselisihan tidak dapat diselesaikan sebagaimana dimaksud pada ayat (1),
                        <b>PARA PIHAK</b> sepakat menyelesaikan perselisihan dengan memilih kedudukan/domisili hukum di
                        Panitera Pengadilan Negeri Kabupaten Badung.
                    </td>
                </tr>
            </table>
        </div>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>

        <div style="page-break-before: always;">
            <div class="header" style="vertical-align: top;">
                <div style="text-align: center;">
                    <span>-4-</span>
                </div>
            </div>
        </div>
        <p style="font-size: 12; text-align:justify; font-family:Bookman Old Style;">
            Demikian Perjanjian ini dibuat dan ditandatangani oleh <b>PARA PIHAK</b> dalam 2 (dua) rangkap asli
            bermeterai cukup, tanpa paksaan dari PIHAK manapun dan untuk dilaksanakan oleh <b>PARA PIHAK</b>.
        </p>
        <div><br><br></div>
        <div style="display: flex;">
            <table style="font-size:12; text-align:center; font-family:Bookman Old Style;width:100%">
                <thead>
                    <tr style="vertical-align:top;">
                        <th width="50%"><b>PIHAK KEDUA</b>,</th>
                        <th width="50%"><b>PIHAK PERTAMA</b>,</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="vertical-align:top;">
                        <td width="50%"><br></td>
                        <td width="50%"><br></td>
                    </tr>
                    <tr style="vertical-align:top;">
                        <td width="50%"><br></td>
                        <td width="50%"><br></td>
                    </tr>
                    <tr style="vertical-align:top;">
                        <td width="50%"><br></td>
                        <td width="50%"><br></td>
                    </tr>
                    <tr style="vertical-align:top;">
                        <td width="50%"><br></td>
                        <td width="50%"><br></td>
                    </tr>
                    <tr style="vertical-align:top;">
                        <td width="50%"><br></td>
                        <td width="50%"><br></td>
                    </tr>
                    <tr style="vertical-align:top;">
                        <td width="50%"><?= ucwords(strtolower($data->nm_mitra)) ?></td>
                        <td width="50%">Ayu Manik Pratiwi, SST., M.Si</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>

    <div style="width:150%; margin-left: 1cm;margin-top: 1cm;margin-bottom: 1cm;">
        <div style="transform:rotate(270deg) translate(-276mm,0mm);transform-origin:0 0; width:100%">
            <div style="display:flex">
                <table style="font-size:12; text-align:justify; font-family:Bookman Old Style;width:100%">
                    <tr style="vertical-align: top;">
                        <td width="50%"></td>
                        <td width="50%">
                            Lampiran <br>
                            PERJANJIAN KERJA PETUGAS <?= strtoupper($data->jenis_petugas) ?> KEGIATAN
                            SURVEI/SENSUS
                            TAHUN
                            <?= $this->session->userdata('tahun'); ?>
                            PADA BADAN PUSAT STATISTIK KABUPATEN BADUNG.<br>
                            NOMOR: <u>5103.<?= $data->no_kontrak ?></u>
                        </td>
                    </tr>
                </table>
            </div>
            <div>
                <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;">
                    <b>
                        DAFTAR URAIAN TUGAS, NILAI PERJANJIAN, DAN BEBAN ANGGARAN
                    </b>
                </p>
            </div>
            <div style="display: flex;">
                <table border="1" style="font-size:12; text-align:center; font-family:Bookman Old Style;width:100%">
                    <thead>
                        <tr style="vertical-align:top;">
                            <th width="3%" rowspan="2">No.</th>
                            <th width="25%" rowspan="2">Jadwal Pelaksanaan</th>
                            <th width="22%" rowspan="2">Uraian Tugas</th>
                            <th width="20%" colspan="2">Target Pekerjaan</th>
                            <th width="15%" rowspan="2">Harga Satuan</th>
                            <th width="15%" rowspan="2">Nilai Perjanjian</th>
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
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                                $vw_honor = $this->M_kontrak->cetak_honor($data->bulan_pekerjaan, $data->kd_mitra);
                                $no = 1;
                                $i = 0;
                                foreach ($vw_honor as $honor) { 
                                    $i++;
                                      if($i<10||$i>10){
                                        
                                      } else{
                                        echo '<div style="page-break-before: always; "></div>';
                                    }?>
                        <tr style="vertical-align:top;">
                            <td><?= $no++?></td>
                            <td style="text-align: left;"><?= $honor->jadwal_kegiatan ?></td>
                            <td style="text-align: left;"><?= $honor->nm_kegstat ?></td>
                            <td><?= $honor->volume ?></td>
                            <td><?php if ($honor->satuan == "") {
                                        echo 'DOK';
                                    } else {
                                        echo $honor->satuan;
                                    } ?></td>
                            <td><?= number_format($honor->harga, 0, ",", ".") ?></td>
                            <td><?= number_format($honor->jml_honor, 0, ",", ".") ?></td>
                        </tr>
                        <?php 
                        } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="6"><i>Terbilang: <?= $data->terbilang ?></i></td>
                            <td><?= number_format($data->jml_honor, 0, ",", ".") ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <?php $cek = $this->uri->segment(2);
if ($cek == 'cetakbulanan') {
    echo '<div style="page-break-before: always; "></div>';

}else{

}} ?>
</body>

</html>