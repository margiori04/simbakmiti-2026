function addForm() {
    var addrow = '<tr><td>\<?=$no++?></td>\
    <td><select id="kd_mitra" name="kd_mitra"\
            class="form-control select2" style="width: 100%;">\
            <option selected="selected">Pilih Nama Mitra</option>\
            <?php foreach ($vw_mitra as $m) : ?>\
            <option value="<?= $m->kd_mitra?>"><?= $m->nama?></option>\
            <?php endforeach ?>\
        </select></td>\
    <td><input type="text" name="volume" id="volume" class="form-control" placeholder="Volume" aria-label="Volume Assignment"></td>\
    <td><input type="text" name="harga" id="harga" class="form-control" placeholder="Harga Satuan" value="0" aria-label="Harga Satuan" readonly>\
        <input type="hidden" readonly value="Jenis Survei" id="jensur" name="jensur" class="form-control">\
    </td>\
    <td><input type="text" name="jumlah" id="jumlah" class="form-control" placeholder="Jumlah Honor" aria-label="Jumlah Honor" value="0" readonly></td>\
    <td>\
        <div class="button-group">\
            <button type="button" class="btn btn-success btn-tambah"><i class="fa fa-plus"></i></button>\
            <button type="button" class="btn btn-danger btn-hapus"><i class="fa fa-times"></i></button>\
        </div>\
    </td>\
</tr>'
    $("#mitra").append(addrow);
}

$("#mitra").on("click", ".btn-tambah", function() {
    addForm()
    $(this).css("display", "none")
    var valtes = $(this).parent().find(".btn-hapus").css("display", "");
})

$("#mitra").on("click", ".btn-hapus", function() {
    $(this).parent().parent('.baru-data').remove();
    var bykrow = $(".baru-data").length;
    if (bykrow == 1) {
        $(".btn-hapus").css("display", "none")
        $(".btn-tambah").css("display", "");
    } else {
        $('.baru-data').last().find('.btn-tambah').css("display", "");
    }
});

$('.btn-simpan').on('click', function() {
    $('#mitra').find('input[type="text"], input[type="number"], select, textarea').each(function() {
        if ($(this).val() == "") {
            event.preventDefault()
            $(this).css('border-color', 'red');

            $(this).on('focus', function() {
                $(this).css('border-color', '#ccc');
            });
        }
    })
})