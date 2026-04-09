<!-- Detail Honor -->
<?php
$no = 1;
$bulan = $_POST['bk'];
$vw_kontrak = $this->M_kontrak->get_honor($bulan); ?>
<table id="gk" class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Mitra</th>
            <th>Nama Kegiatan</th>
            <th>Volume</th>
            <th>Satuan</th>
            <th>Honor</th>
            <th>Jumlah</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($vw_kontrak as $data) { ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= ucwords($data->nm_mitra) ?></td>
                <td><?= $data->nm_kegstat ?></td>
                <td><?= $data->volume ?></td>
                <td><?= $data->satuan ?></td>
                <td><?= $data->harga ?></td>
                <td><?= $data->jml_honor ?></td>

                <td style="text-align: center;">
                    <a href="#" class="btn btn-warning" data-id="<?= $data->id_kkhonor ?>" data-toggle="modal"
                        data-target="#edit"><i class="fa fa-edit"></i>
                    </a>
                    &nbsp;
                    <a href="#" class="btn btn-danger delete_honor" data-id="<?= $data->id_kkhonor ?>" data-toggle="modal"
                        data-target="#delete"><i class="fa fa-trash"></i>
                    </a>
                </td>

            </tr>
        <?php }
        ?>
    </tbody>
    <tfoot>
        <tr>
            <th>No</th>
            <th>Nama Mitra</th>
            <th>Nama Kegiatan</th>
            <th>Volume</th>
            <th>Satuan</th>
            <th>Honor</th>
            <th>Jumlah</th>
            <th>Aksi</th>
        </tr>
    </tfoot>
</table>
<script>
    $(function() {
        $('#gk').DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            "buttons": ["excel", "colvis"]
        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)')
    });
    $('.delete_honor').on('click', function(e) {
        let id = $(this).attr("data-id");
        $('#delete_honor_body').val(null).trigger('change');
        $.ajax({
            type: 'POST',
            url: '<?= base_url("./delete_honor"); ?>',
            data: {
                id: id,
            },
            success: function(html) {
                $('#delete_honor_body').html(html);
            },
            error: function(data) {
                console.log(data);
            }
        })
    });
</script>