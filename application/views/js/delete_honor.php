<!-- Detail Honor -->
<?php
$id = $_POST['id'];
$vw_detail = $this->M_kontrak->get_data_honor($id);
foreach ($vw_detail as $data) :

    if ($data->bulan == "I") {
        $bulan = "Januari";
    } elseif ($data->bulan == "II") {
        $bulan = "Februari";
    } elseif ($data->bulan == "III") {
        $bulan = "Maret";
    } elseif ($data->bulan == "IV") {
        $bulan = "April";
    } elseif ($data->bulan == "V") {
        $bulan = "Mei";
    } elseif ($data->bulan == "VI") {
        $bulan = "Juni";
    } elseif ($data->bulan == "VII") {
        $bulan = "Juli";
    } elseif ($data->bulan == "VIII") {
        $bulan = "Agustus";
    } elseif ($data->bulan == "IX") {
        $bulan = "September";
    } elseif ($data->bulan == "X") {
        $bulan = "Oktober";
    } elseif ($data->bulan == "XI") {
        $bulan = "Nopember";
    } elseif ($data->bulan == "XII") {
        $bulan = "Desember";
    }
?>
<form action="<?= base_url('./kontrak/del') ?>" method="post">
    <div class="modal-body">
        <div class="form-group">
            <p>Apakah anda yakin menghapus honor bulan <b><?= $bulan ?></b> atas nama <b><?= $data->nm_mitra ?></b> pada
                kegiatan <b><?= $data->nm_kegstat ?></b></p>
            <input type="hidden" name="id_kkhonor" value="<?= $data->id_kkhonor ?>">
        </div>
    </div>
    <div class="modal-footer justify-content-between">
        <button class="btn btn-outline-light pull-left" type="button" data-dismiss="modal">Cancel</button>
        <button class="btn btn-outline-light" type="submit">Hapus</button>
    </div>
</form>
<?php endforeach ?>