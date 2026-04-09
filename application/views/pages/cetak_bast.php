<!DOCTYPE html>
<html>

<head>
    <title>Cetak BAST</title>
    <style>
        body {
            font-family: 'Bookman Old Style', serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }

        .container {
            margin-left: 1.5cm;
            margin-right: 0.5cm;
        }

        .judul {
            text-align: center;
            font-size: 12px;
            margin-bottom: 0;
        }

        .nomor {
            text-align: center;
            font-size: 12px;
            margin-top: 0;
        }

        .isi {
            text-align: justify;
            font-size: 12px;
        }

        table {
            font-size: 12px;
            font-family: 'Bookman Old Style', serif;
            width: 100%;
            border-collapse: collapse;
        }

        .ttd-table th,
        .ttd-table td {
            text-align: center;
            vertical-align: top;
            padding-top: 10px;
        }

        .page-break {
            page-break-before: always;
        }
    </style>
</head>

<body>
    <?php foreach ($vw_bast as $data) :
        // Bulan romawi ke nama bulan
        $bulan_map = [
            "I"  => "Januari",
            "II" => "Februari",
            "III" => "Maret",
            "IV" => "April",
            "V"  => "Mei",
            "VI" => "Juni",
            "VII" => "Juli",
            "VIII" => "Agustus",
            "IX" => "September",
            "X" => "Oktober",
            "XI" => "Nopember",
            "XII" => "Desember"
        ];
        $nm_bulan = isset($bulan_map[$data->bulan_pekerjaan]) ? $bulan_map[$data->bulan_pekerjaan] : $data->bulan_pekerjaan;

        $vw_petugas = $this->M_bast->get_jenispetugas($data->bulan_pekerjaan, $data->kd_mitra);
        $vw_kontrak = $this->M_bast->cetak_kontrak($data->bulan_pekerjaan, $data->kd_mitra);
        $nk = '';
        foreach ($vw_kontrak as $k) {
            $nk = $k->no_kontrak;
        }
        $jenis_kegstat = '';
        foreach ($vw_petugas as $jp) {
            $jenis_kegstat = $jp->jenis_kegstat;
            $petugas = ($jp->jenis_kegstat == "Pengolahan") ? "Petugas Pengolahan" : "Petugas Pendataan Lapangan";
        }
    ?>
        <div class="container">
            <!-- Judul -->
            <p class="judul">
                <b>
                    BERITA ACARA SERAH TERIMA<br>
                    HASIL PEKERJAAN PETUGAS <?= strtoupper($data->jenis_petugas) ?><br>
                    HASIL <?= strtoupper($jenis_kegstat) ?> <?= $this->session->userdata('tahun'); ?><br>
                </b>
            </p>
            <p class="nomor">
                Nomor: <?= $data->no_bast ?>
            </p>
            <!-- Body -->
            <p class="isi">
                Pada hari ini <?= $data->hari ?>, tanggal <?= $data->tanggal ?>, bulan <?= $data->bulan_bast ?>,
                tahun <?= $data->tahun ?>, bertempat di Kantor BPS Kabupaten Badung, kami yang bertanda tangan di bawah ini:
            </p>
            <table>
                <tr>
                    <td width="3%">1.</td>
                    <td width="20%">Nama</td>
                    <td width="2%">:</td>
                    <td width="75%">Siska Ambarwati, SST</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Jabatan</td>
                    <td>:</td>
                    <td>Pejabat Pembuat Komitmen</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Unit Kerja</td>
                    <td>:</td>
                    <td>BPS Kabupaten Badung</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Alamat Unit Kerja</td>
                    <td>:</td>
                    <td>Jl.Raya Darmasaba No.28 Abiansemal, Badung, Bali</td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="3">bertindak untuk dan atas nama BPS Kabupaten Badung, selanjutnya disebut sebagai PIHAK
                        PERTAMA.</td>
                </tr>
                <tr>
                    <td>2.</td>
                    <td>Nama</td>
                    <td>:</td>
                    <td><?= ucwords(strtolower($data->nm_mitra)) ?></td>
                </tr>
                <tr>
                    <td></td>
                    <td>Jabatan</td>
                    <td>:</td>
                    <td>Mitra Statistik</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Unit Kerja</td>
                    <td>:</td>
                    <td>BPS Kabupaten Badung</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Alamat</td>
                    <td>:</td>
                    <td><?= $data->alamat ?></td>
                </tr>
                <tr>
                    <td></td>
                    <td colspan="3">bertindak untuk dan atas namanya sendiri, selanjutnya disebut sebagai PIHAK KEDUA.</td>
                </tr>
            </table>
            <p class="isi">
                Dengan ini menyatakan: <br>
            </p>
            <table>
                <tr>
                    <td width="5%">1.</td>
                    <td width="95%">
                        PIHAK KEDUA telah melaksanakan pekerjaan di bulan <?= $nm_bulan ?>
                        <?= $this->session->userdata('tahun'); ?> berdasarkan
                        Perjanjian Kerja pada Badan Pusat Statistik Kabupaten Badung Nomor: 5103.<?= $nk ?>.
                    </td>
                </tr>
                <tr>
                    <td>2.</td>
                    <td>
                        PIHAK KEDUA telah menyelesaikan pekerjaan di bulan <?= $nm_bulan ?>
                        <?= $this->session->userdata('tahun'); ?> berdasarkan hasil pemeriksaan dan
                        evaluasi pekerjaan sebagaimana tercantum dalam lampiran.
                    </td>
                </tr>
                <tr>
                    <td>3.</td>
                    <td>
                        Berdasarkan angka 2 tersebut di atas, PIHAK KEDUA menyerahkan hasil pekerjaan <?= $nm_bulan ?>
                        <?= $this->session->userdata('tahun'); ?>
                        kepada PIHAK PERTAMA, dan PIHAK PERTAMA menerima hasil pekerjaan tersebut yang telah sesuai dengan
                        seharusnya;
                    </td>
                </tr>
                <tr>
                    <td>4.</td>
                    <td>
                        Hasil pekerjaan <?= $nm_bulan ?> <?= $this->session->userdata('tahun'); ?> sebagaimana dimaksud
                        dalam angka 3 di atas, berupa dokumen
                        hasil <?= $nm_bulan ?> <?= $this->session->userdata('tahun'); ?> sejumlah sesuai dengan lampiran
                        Perjanjian Kerja.
                    </td>
                </tr>
            </table>
            <p class="isi">
                Demikian Berita Acara ini dibuat dengan sebenarnya dalam rangkap 2 (dua) dan menjadi sah berlaku setelah
                ditandatangani oleh KEDUA BELAH PIHAK.
            </p>
            <!-- Tanda Tangan -->
            <table class="ttd-table">
                <tr>
                    <th width="50%"><b>PIHAK KEDUA</b>,</th>
                    <th width="50%"><b>PIHAK PERTAMA</b>,</th>
                </tr>
                <tr>
                    <td height="60px"></td>
                    <td></td>
                </tr>
                <tr>
                    <td><?= ucwords(strtolower($data->nm_mitra)) ?></td>
                    <td>Siska Ambarwati, SST</td>
                </tr>
            </table>
        </div>
        <div class="page-break"></div>
    <?php endforeach; ?>
</body>

</html>