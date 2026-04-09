<?php
$no = 1;
$bulan = $_POST['bk'];
$vw_mitra = $this->M_matrik->get_petugas($bulan);
?>
<table id="gk" class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Mitra</th>
            <th>List Kegiatan</th>
            <th>Jam Kerja</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach( $vw_mitra as $data){
            $kd_mitra = $data->kd_mitra;
$count = $this->M_matrik->count_matrik($kd_mitra, $bulan);?>
        <tr>
            <td><?= $no++?></td>
            <td><?= ucwords(strtolower($data->nm_mitra))?></td>
            <td>
                <ul>
                    <?php 
                    $kegiatan =$this->M_matrik->get_matrik($kd_mitra,$bulan);
                    foreach($kegiatan as $list){
                        echo '<li>'.$list->nm_kegstat.'('.$list->jadwal_kegiatan.')</li>';
                        }
                    ?>
                </ul>
            </td>
            <td>0 Jam</td>
        </tr>
        <?php }
?>
    </tbody>
    <tfoot>
        <tr>
            <th>No</th>
            <th>Nama Mitra</th>
            <th>List Kegiatan</th>
            <th>Jam Kerja</th>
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
</script>