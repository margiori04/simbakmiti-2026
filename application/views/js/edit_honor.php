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
    <form action="<?= base_url('./kontrak/update') ?>" method="post">
        <div class="modal-body">
            <div class="form-group">
                <label for="kd_kegstat">Kegiatan Statistik: </label>
                <select name="kd_kegstat" disabled id="kd_kegstat" class="form-control select2">
                    <option selected="selected" disabled>Pilih Kegiatan Statistik</option>
                    <?php foreach ($vw_kegstat as $data): ?>
                        <option data-jenhon="<?= $data->jenis_kegstat ?>" data-jensur="<?= $data->jenis_survei ?>"
                            data-harga="<?= $data->harga ?>" value="<?= $data->kd_kegstat ?>">
                            <?= $data->jenis_kegstat ?> <?= $data->nama ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="hidden" id="jenis_survei" name="jenis_survei" class="form-control">
                <input type="hidden" id="jenis_honor" name="jenis_honor" class="form-control">
            </div>
            <div class="form-group">
                <table border="1" class="table table-bordered table-striped dataTable">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Volume</th>
                            <th>Total Honor</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><select name="kd_mitra" id="ed_kd_mitra" class="form-control select2">
                                    <option>Pilih Nama Mitra</option>
                                    <option disabled>Pilih Nama Mitra</option>
                                    <?php foreach ($vw_mitra as $data): ?>
                                        <option value="<?= $data->kd_mitra ?>"><?= $data->nama ?></option>
                                    <?php endforeach; ?>
                                </select></td>
                            <td><input type="text" id="ed_volume" name="volume" class="form-control"></td>
                            <td><input type="text" id="ed_honor" readonly name="honor" class="form-control">
                            </td>
                            <td class="ed_status" style="text-align: center;"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Close</button>
            <button class="btn btn-primary" id="submit" type="submit">Update Data</button>
        </div>
    </form>
<?php endforeach ?>