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
            if ($jp->jenis_kegstat == "Pencacahan") {
                $jenis_kegstat = "Pencacahan";
            } elseif ($jp->jenis_kegstat == "Pemeriksaan") {
                $jenis_kegstat = "Pemeriksaan";
            } elseif ($jp->jenis_kegstat == "Pengolahan") {
                $jenis_kegstat = "Pengolahan";
            } else {
                $jenis_kegstat = "Pendataan";
            }
            $jenis_survei = $jp->jenis_survei;
        } ?>

    <div style="margin-left: 1.5cm;margin-right: 0.5cm; ">
        <div>
            <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;">
                <b>
                    PERJANJIAN KERJA<br>
                    <?= strtoupper($petugas) ?> KEGIATAN <?= strtoupper($jenis_survei) ?> TAHUN
                    <?= $this->session->userdata('tahun'); ?> <br>
                    PADA BADAN PUSAT STATISTIK KABUPATEN BADUNG<br>
                    NOMOR: 5103.<?= $data->no_kontrak ?><br>
                </b>
            </p>
        </div>
        <div>
            <p style="font-size: 12; text-align:justify; font-family:Bookman Old Style;">
                Pada hari ini <?= $data->hari ?>, tanggal <?= $data->tanggal ?>, bulan <?= $data->bulan_kontrak ?>,
                tahun <?= $data->tahun ?> bertempat di kantor Badan Pusat Statistik Kabupaten Badung, yang bertanda
                tangan di bawah ini:
            </p>
        </div>
        <div>
            <table style="font-size:12; text-align:justify; font-family:Bookman Old Style;">
                <tr style="vertical-align:top;">
                    <td width="3%">1. </td>
                    <td width="97%">Siska Ambarwati, SST &nbsp; : &nbsp; Pejabat Pembuat Komitmen Badan Pusat Statistik
                        Kabupaten
                        Badung, berkedudukan di Jl. Raya Darmasaba No 28, Abiansemal, Badung, bertindak untuk dan atas
                        nama Badan Pusat Statistik Kabupaten Badung, selanjutnya disebut sebagai <b>PIHAK PERTAMA</b>.
                    </td>
                </tr>
                <tr>
                    <td><br></td>
                    <td><br></td>
                    <td><br></td>
                </tr>
                <tr style="vertical-align:top;">
                    <td width="3%">2. </td>
                    <td width="97%"><?= ucwords(strtolower($data->nm_mitra)) ?> &nbsp;:
                        &nbsp;<?= $petugas ?>, berkedudukan
                        di <?= $data->alamat ?>, bertindak untuk dan atas nama diri sendiri, selanjutnya disebut
                        <b>PIHAK
                            KEDUA</b>.
                    </td>
                </tr>
            </table>
        </div>
        <div>
            <p style="font-size: 12; text-align:justify; font-family:Bookman Old Style;">
                bahwa <b>PIHAK PERTAMA</b> dan <b>PIHAK KEDUA</b> yang secara bersama-sama disebut <b>PARA PIHAK</b>,
                sepakat untuk
                mengikatkan diri dalam Perjanjian Kerja <?= $petugas ?> Kegiatan
                <?= $jenis_survei ?> Tahun <?= $this->session->userdata('tahun'); ?> pada Badan Pusat Statistik
                Kabupaten Badung Nomor: 5103.<?= $data->no_kontrak ?>, yang selanjutnya disebut Perjanjian, dengan
                ketentuan-ketentuan sebagai berikut:
            </p>
        </div>
        <!-- Pasal-pasal !-->
        <div>
            <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;"><b>Pasal 1.</b></p>
            <p style="font-size: 12; text-align:justify; font-family:Bookman Old Style;">
                <b>PIHAK PERTAMA</b> memberikan pekerjaan kepada <b>PIHAK KEDUA</b> dan <b>PIHAK KEDUA</b> menerima
                pekerjaan dari <b>PIHAK
                    PERTAMA</b> sebagai <?= $petugas ?> pada Badan Pusat Statistik Kabupaten Badung, dengan
                lingkup pekerjaan yang ditetapkan oleh <b>PIHAK PERTAMA</b>.
            </p>
        </div>
        <div>
            <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;"><b>Pasal 2.</b></p>
            <p style="font-size: 12; text-align:justify; font-family:Bookman Old Style;">
                Ruang lingkup pekerjaan dalam Perjanjian ini mengacu pada wilayah kerja dan beban kerja sebagaimana
                tercantum dalam Lampiran yang merupakan bagian tidak terpisahkan dari Perjanjian ini, Pedoman
                <?= $petugas ?> terkait kegiatan <?= $jenis_survei ?>, dan ketentuan-ketentuan lainnya
                yang ditetapkan oleh <b>PIHAK PERTAMA</b>.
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
        <div>
            <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;"><b>Pasal 4.</b></p>
            <table style="font-size:12; text-align:justify; font-family:Bookman Old Style;">
                <tr style="vertical-align:top;">
                    <td width="3%">(1) </td>
                    <td width="97%"><b>PIHAK KEDUA</b> berkewajiban melaksanakan pekerjaan yang diberikan oleh <b>PIHAK
                            PERTAMA</b> sesuai dengan ruang lingkup pekerjaan sebagaimana dimaksud dalam Pasal 2, dengan
                        menerapkan protokol kesehatan yang berlaku di wilayah kerja masing-masing merujuk pada
                        ketentuan
                        pemerintah.</td>
                </tr>
                <tr style="vertical-align:top;">
                    <td width="3%">(2) </td>
                    <td width="97%"><b>PIHAK KEDUA</b> untuk waktu yang tidak terbatas dan/atau tidak terikat kepada
                        masa
                        berlakunya Perjanjian ini, menjamin untuk memberlakukan sebagai rahasia setiap data/informasi
                        yang diterima atau diperolehnya dari <b>PIHAK PERTAMA</b>, serta menjamin bahwa keterangan
                        demikian
                        hanya dipergunakan untuk melaksanakan tujuan menurut Perjanjian ini.</td>
                </tr>
            </table>
        </div>
        <div>
            <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;"><b>Pasal 5.</b></p>
            <table style="font-size:12; text-align:justify; font-family:Bookman Old Style;">
                <tr style="vertical-align:top;">
                    <td width="3%">(1) </td>
                    <td width="97%"><b>PIHAK KEDUA</b> apabila melakukan peminjaman dokumen/data/aset milik <b>PIHAK
                            PERTAMA</b>,
                        wajib menjaga dan menggunakan sesuai dengan tujuan perjanjian dan mengembalikan dalam keadaan
                        utuh sama dengan saat peminjaman, serta dilarang menggandakan, menyalin, menunjukkan, dan/atau
                        mendokumentasikan dalam bentuk foto atau bentuk apapun untuk kepentingan pribadi ataupun
                        kepentingan lain yang tidak berkaitan dengan tujuan perjanjian ini.</td>
                </tr>
                <tr style="vertical-align:top;">
                    <td width="3%">(2) </td>
                    <td width="97%"><b>PIHAK KEDUA</b> dilarang memberikan dokumen/data/aset milik <b>PIHAK PERTAMA</b>
                        yang
                        berada dalam penguasaan <b>PIHAK KEDUA</b>, baik secara langsung maupun tidak langsung, termasuk
                        memberikan akses kepada pihak lain untuk menggunakan, menyalin, memfotokopi, menunjukkan,
                        dan/atau mendokumentasikan dalam bentuk foto atau bentuk apapun, sehingga informasi diketahui
                        oleh pihak lain untuk tujuan apapun.</td>
                </tr>
            </table>
        </div>
        <div>
            <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;"><b>Pasal 6.</b></p>
            <table style="font-size:12; text-align:justify; font-family:Bookman Old Style;">
                <tr style="vertical-align:top;">
                    <td width="3%">(1) </td>
                    <td width="97%"><b>PIHAK KEDUA</b> berhak untuk mendapatkan honorarium dari <b>PIHAK PERTAMA</b>
                        sebesar Rp.
                        <?= number_format($data->jml_honor, 2, ",", "."); ?> (<?= $data->terbilang ?> Rupiah) untuk
                        pekerjaan sebagaimana dimaksud dalam Pasal 2, termasuk biaya pajak, bea meterai, pulsa dan kuota
                        internet untuk komunikasi, dan jasa pelayanan keuangan.</td>
                </tr>
                <tr style="vertical-align:top;">
                    <td width="3%">(2) </td>
                    <td width="97%">Honorarium sebagaimana dimaksud pada ayat (1) dibayarkan oleh <b>PIHAK PERTAMA</b>
                        kepada <b>PIHAK KEDUA</b> setelah menyelesaikan seluruh pekerjaan yang ditargetkan sebagaimana
                        tercantum dalam Lampiran Perjanjian ini, dituangkan dalam Berita Acara Serah Terima Hasil
                        Pekerjaan.</td>
                </tr>
                <tr style="vertical-align:top;">
                    <td width="3%">(3) </td>
                    <td width="97%"><b>PIHAK KEDUA</b> tidak diberikan honorarium tambahan apabila melakukan kunjungan
                        di
                        luar jadwal atau terdapat tambahan waktu pelaksanaan pekerjaan di luar jangka waktu Perjanjian
                        sebagaimana dimaksud dalam Pasal 3.</td>
                </tr>
            </table>
        </div>
        <div>
            <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;"><b>Pasal 7.</b></p>
            <table style="font-size:12; text-align:justify; font-family:Bookman Old Style;">
                <tr style="vertical-align:top;">
                    <td width="3%">(1) </td>
                    <td width="97%">Pembayaran honorarium sebagaimana dimaksud dalam Pasal 6 dilakukan setelah <b>PIHAK
                            KEDUA</b> menyelesaikan dan menyerahkan hasil pekerjaan sebagaimana dimaksud dalam Pasal 2
                        kepada
                        <b>PIHAK PERTAMA</b>.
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

        <div style="page-break-before: always;">
            <div class="header" style="vertical-align: top;">
                <div style="text-align: center;">
                    <span>-3-</span>
                </div>
            </div>
        </div>
        <div>
            <table style="font-size:12; text-align:justify; font-family:Bookman Old Style;">
                <tr style="vertical-align:top;">
                    <td width="3%">(2) </td>
                    <td width="97%">Pembayaran sebagaimana dimaksud pada ayat (1) dilakukan oleh <b>PIHAK PERTAMA</b>
                        kepada <b>PIHAK KEDUA</b> sesuai dengan ketentuan peraturan perundang-undangan.</td>
                </tr>
            </table>
        </div>
        <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;"><b>Pasal 8.</b></p>
        <table style="font-size:12; text-align:justify; font-family:Bookman Old Style;">
            <tr style="vertical-align:top;">
                <td width="3%">(1) </td>
                <td width="97%"><b>PIHAK PERTAMA</b> secara berjenjang melalui Tim Teknis di BPS Kabupaten/Kota
                    melakukan
                    pemeriksaan dan evaluasi atas target penyelesaian dan kualitas hasil pekerjaan yang dilaksanakan
                    oleh <b>PIHAK KEDUA</b> secara berkala setiap minggu.</td>
            </tr>
            <tr style="vertical-align:top;">
                <td width="3%">(2) </td>
                <td width="97%">Hasil pemeriksaan dan evaluasi sebagaimana dimaksud pada ayat (1) menjadi dasar
                    pembayaran honorarium <b>PIHAK KEDUA</b> oleh <b>PIHAK PERTAMA</b> sebagaimana dimaksud dalam Pasal
                    6 ayat (2),
                    yang dituangkan dalam Berita Acara Serah Terima Hasil Pekerjaan yang ditandatangani oleh <b>PARA
                        PIHAK</b>.
                </td>
            </tr>
        </table>
        <div>
            <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;"><b>Pasal 9.</b></p>
            <p style="font-size: 12; text-align:justify; font-family:Bookman Old Style;">
                <b>PIHAK PERTAMA</b> dapat memutuskan Perjanjian ini secara sepihak sewaktu-waktu dalam hal <b>PIHAK
                    KEDUA</b> tidak
                dapat melaksanakan kewajibannya sebagaimana dimaksud dalam Pasal 4, dengan menerbitkan Surat Pemutusan
                Perjanjian Kerja.
            </p>
        </div>
        <div>
            <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;"><b>Pasal 10.</b></p>
            <table style="font-size:12; text-align:justify; font-family:Bookman Old Style;">
                <tr style="vertical-align:top;">
                    <td width="3%">(1) </td>
                    <td width="97%">Apabila <b>PIHAK KEDUA</b> mengundurkan diri dengan tidak menyelesaikan pekerjaan
                        sebagaimana dimaksud dalam Pasal 2, maka akan diberikan sanksi oleh <b>PIHAK PERTAMA</b>,
                        sebagai
                        berikut:
                        <table style="font-size:12; text-align:justify; font-family:Bookman Old Style;">
                            <tr style="vertical-align:top;">
                                <td width="3%">a. </td>
                                <td width="97%">mengundurkan diri setelah pelatihan dikenakan denda sebesar nilai biaya
                                    pelatihan petugas
                                    yang dikeluarkan oleh <b>PIHAK PERTAMA</b> untuk <b>PIHAK KEDUA</b>.</td>
                            </tr>
                            <tr style="vertical-align:top;">
                                <td width="3%">b. </td>
                                <td width="97%">mengundurkan diri pada saat pelaksanaan pekerjaan lapangan, maka tidak
                                    diberikan honorarium atas pekerjaan yang telah dilaksanakan.</td>
                            </tr>
                        </table>
                </tr>
                <tr style="vertical-align:top;">
                    <td width="3%">(2) </td>
                    <td width="97%">Dikecualikan tidak dikenakan sanksi sebagaimana dimaksud pada ayat (1) oleh
                        <b>PIHAK PERTAMA</b>, apabila <b>PIHAK KEDUA</b> meninggal dunia, mengundurkan diri karena sakit
                        dengan
                        keterangan rawat inap, kecelakaan dengan keterangan kepolisian, dan/atau telah diberikan Surat
                        Pemutusan Perjanjian Kerja dari <b>PIHAK PERTAMA</b>.
                    </td>
                </tr>
                <tr style="vertical-align:top;">
                    <td width="3%">(3) </td>
                    <td width="97%">Dalam hal terjadi peristiwa sebagaimana dimaksud pada ayat (2), <b>PIHAK
                            PERTAMA</b>
                        membayarkan honorarium kepada <b>PIHAK KEDUA</b> secara proporsional sesuai dengan pekerjaan
                        yang telah
                        dilaksanakan.
                    </td>
                </tr>
            </table>
        </div>
        <div>
            <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;"><b>Pasal 11.</b></p>
            <table style="font-size:12; text-align:justify; font-family:Bookman Old Style;">
                <tr style="vertical-align:top;">
                    <td width="3%">(1) </td>
                    <td width="97%">Apabila terjadi Keadaan Kahar, yang meliputi bencana alam, bencana non alam, dan
                        bencana sosial, <b>PIHAK KEDUA</b> memberitahukan kepada <b>PIHAK PERTAMA</b> dalam waktu paling
                        lambat 7
                        (tujuh) hari sejak mengetahui atas kejadian Keadaan Kahar dengan menyertakan bukti.</td>
                </tr>
                <tr style="vertical-align:top;">
                    <td width="3%">(2) </td>
                    <td width="97%">Apabila terjadi kerusakan perangkat pencacahan yang menyebabkan pelaksanaan
                        <?= $petugas ?> <?= $jenis_survei ?> terkait tidak dapat dilakukan, <b>PIHAK
                            KEDUA</b>
                        melalui Petugas Pemeriksaan Lapangan memberitahukan kepada <b>PIHAK PERTAMA</b> dalam waktu
                        paling
                        lambat 7 (tujuh) hari kalender sejak terjadi kerusakan dimaksud.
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
        <div>
            <table style="font-size:12; text-align:justify; font-family:Bookman Old Style;">
                <tr style="vertical-align:top;">
                    <td width="3%">(3) </td>
                    <td width="97%">Dalam hal terjadi peristiwa sebagaimana dimaksud pada ayat (1) dan/atau ayat
                        (2), pelaksanaan pekerjaan oleh <b>PIHAK KEDUA</b> dihentikan sementara dan dilanjutkan kembali
                        setelah
                        Keadaan Kahar berakhir, merujuk pada ketentuan yang ditetapkan oleh <b>PIHAK PERTAMA</b>.</td>
                </tr>
                <tr style="vertical-align:top;">
                    <td width="3%">(4) </td>
                    <td width="97%">Apabila akibat Keadaan Kahar tidak memungkinkan dilanjutkan/diselesaikannya
                        pelaksanaan pekerjaan, <b>PIHAK KEDUA</b> berhak menerima honorarium secara proporsional sesuai
                        dengan
                        pekerjaan yang telah diselesaikan dan diterima oleh <b>PIHAK PERTAMA</b>.
                    </td>
                </tr>
            </table>
        </div>
        <div>
            <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;"><b>Pasal 12.</b></p>
            <p style="font-size: 12; text-align:justify; font-family:Bookman Old Style;">
                Hal-hal yang belum diatur dalam Perjanjian ini atau segala perubahan terhadap Perjanjian ini diatur
                lebih lanjut oleh <b>PARA PIHAK</b> dalam perjanjian tambahan/adendum dan merupakan bagian tidak
                terpisahkan
                dari Perjanjian ini.
            </p>
        </div>
        <div>
            <p style="font-size: 12; text-align:center; font-family:Bookman Old Style;"><b>Pasal 13.</b></p>
            <table style="font-size:12; text-align:justify; font-family:Bookman Old Style;">
                <tr style="vertical-align:top;">
                    <td width="3%">(1) </td>
                    <td width="97%">Segala perselisihan atau perbedaan pendapat yang mungkin timbul sebagai akibat
                        dari Perjanjian ini, diselesaikan secara musyawarah untuk mufakat oleh <b>PARA PIHAK</b>. </td>
                </tr>
                <tr style="vertical-align:top;">
                    <td width="3%">(2) </td>
                    <td width="97%">Apabila musyawarah untuk mufakat sebagaimana dimaksud pada ayat (1) tidak
                        berhasil, maka <b>PARA PIHAK</b> sepakat untuk menyelesaikan perselisihan dengan memilih
                        kedudukan/domisili hukum di Kepaniteraan Pengadilan Negeri Badung.
                    </td>
                </tr>
                <tr style="vertical-align:top;">
                    <td width="3%">(3) </td>
                    <td width="97%">Selama perselisihan dalam proses penyelesaian pengadilan, <b>PIHAK PERTAMA</b> dan
                        <b>PIHAK KEDUA</b> wajib tetap melaksanakan kewajiban masing-masing berdasarkan Perjanjian ini.
                    </td>
                </tr>
            </table>
        </div>
        <div>
            <p style="font-size: 12; text-align:justify; font-family:Bookman Old Style;">
                Demikian Perjanjian ini dibuat dan ditandatangani oleh <b>PARA PIHAK</b> dalam 2 (dua) rangkap asli
                bermeterai
                cukup, tanpa paksaan dari <b>PIHAK</b> manapun dan untuk dilaksanakan oleh <b>PARA PIHAK</b>.
            </p>
        </div>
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
                        <td width="50%"><br>
                            <table style="border-collapse: collapse; width:100%;text-align:center">
                                <tr>
                                    <td style="border:1px solid black; width:40%;height:60px">Materai Rp 10.000,-</td>
                                    <td style="border:0px solid black; border-left:none; width:60%;">&nbsp;</td>
                                </tr>
                            </table>
                            <br>
                        </td>
                        <td width="50%"><br></td>
                    </tr>

                </tbody>
                <tfoot>

                    <tr style="vertical-align:top;">
                        <td width="50%"><?= ucwords(strtolower($data->nm_mitra)) ?></td>
                        <td width="50%">Siska Ambarwati, SST</td>
                    </tr>
                </tfoot>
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
                            PERJANJIAN KERJA <?= strtoupper($petugas) ?> KEGIATAN
                            <?= strtoupper($jenis_survei) ?>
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
                        DAFTAR URAIAN TUGAS, TARGET PEKERJAAN, JANGKA WAKTU, NILAI PERJANJIAN,
                        DAN BEBAN ANGGARAN
                    </b>
                </p>
            </div>
            <div style="display: flex;">
                <table border="1" style="font-size:12; text-align:center; font-family:Bookman Old Style;width:100%">
                    <thead>
                        <tr style="vertical-align:top;">
                            <th width="40%" rowspan="2" colspan="2">Uraian Tugas</th>
                            <th width="20%" rowspan="2">Jadwal Pelaksanaan</th>
                            <th width="15%" colspan="2">Target Pekerjaan</th>
                            <th width="10%" rowspan="2">Harga Satuan</th>
                            <th width="10%" rowspan="2">Nilai Perjanjian</th>
                            <th width="10%" rowspan="2">Beban Anggaran</th>
                        </tr>
                        <tr style="vertical-align:top;">
                            <th width="5%">Volume</th>
                            <th width="10%">Satuan</th>
                        </tr>
                        <tr style="vertical-align:top;">
                            <th colspan="2">(1)</th>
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

                            $vw_honor = $this->M_kontrak->cetak_honor($data->bulan_pekerjaan, $data->kd_mitra, $jenis_kegstat);
                            $no = 1;
                            $i = 0;
                            foreach ($vw_honor as $honor) {
                                $i++;
                                if ($i < 10 || $i > 10) {
                                } else {
                                    echo '<div style="page-break-before: always; "></div>';
                                } ?>
                        <tr style="vertical-align:top;">
                            <td width="3%" style="text-align: left;border-right:0"><?= $no++ . '.' ?></td>
                            <td style="text-align: left;border-left:0"><?= $honor->jenis_kegstat ?>
                                <?= $honor->nm_kegstat ?></td>
                            <td style="text-align: center;"><?= $honor->jadwal_kegiatan ?></td>
                            <td><?= $honor->volume ?></td>
                            <td><?php if ($honor->satuan == "") {
                                            echo 'DOK';
                                        } else {
                                            echo $honor->satuan;
                                        } ?></td>
                            <td><?= number_format($honor->harga, 0, ",", ".") ?></td>
                            <td><?= number_format($honor->jml_honor, 0, ",", ".") ?></td>
                            <td style="text-align: left;"><?= $honor->beban ?></td>
                        </tr>
                        <?php
                            } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="6"><i>Terbilang: <?= $data->terbilang ?> Rupiah</i></td>
                            <td><?= number_format($data->jml_honor, 0, ",", ".") ?></td>
                            <td style="background-color: black;"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <?php $cek = $this->uri->segment(2);
        if ($cek == 'cetakbulanan' || $cek == 'cetakpesgel1' || $cek == 'cetakpesgel2') {
            echo '<div style="page-break-before: always; "></div>';
        } else {
        }
    } ?>
</body>

</html>