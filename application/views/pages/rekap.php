<div class="tab-pane" id="rekaphonor">
              <table id="example2" class="table table-bordered table-striped" style="text-align:center;">
                <thead>
                  <tr>
                    <th rowspan="2" style="vertical-align: middle;">No</th>
                    <th rowspan="2" style="vertical-align: middle;">Nama Mitra</th>
                    <th colspan="12">Bulan</th>
                  </tr>
                  <tr>
                    <th>Jan</th>
                    <th>Feb</th>
                    <th>Mar</th>
                    <th>Apr</th>
                    <th>Mei</th>
                    <th>Jun</th>
                    <th>Jul</th>
                    <th>Agt</th>
                    <th>Sep</th>
                    <th>Okt</th>
                    <th>Nop</th>
                    <th>Des</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $no = 1; foreach ($vw_kontrak as $data) : ?>
                    <tr>
                      <td><?= $no++ ?></td>
                      <td><?= $data->nm_mitra ?></td>
                      <td>
                        <a href="#" data-toggle="modal" data-target="#detail<?=$data->id?>">
                          <?php if($data->bulan=='I'){ echo $data->jml_honor; }else{echo '-';}?></a></td>
                      <td>
                        <a href="#" data-toggle="modal" data-target="#detail<?=$data->id?>">
                          <?php if($data->bulan=='II'){ echo $data->jml_honor; }else{echo '-';}?></a></td>
                      <td>
                        <a href="#" data-toggle="modal" data-target="#detail<?=$data->id?>">
                          <?php if($data->bulan=='III'){ echo $data->jml_honor; }else{echo '-';}?></a></td>
                      <td>
                        <a href="#" data-toggle="modal" data-target="#detail<?=$data->id?>">
                          <?php if($data->bulan=='IV'){ echo $data->jml_honor; }else{echo '-';}?></a></td>
                      <td>
                        <a href="#" data-toggle="modal" data-target="#detail<?=$data->id?>">
                          <?php if($data->bulan=='V'){ echo $data->jml_honor; }else{echo '-';}?></a></td>
                      <td>
                        <a href="#" data-toggle="modal" data-target="#detail<?=$data->id?>">
                          <?php if($data->bulan=='VI'){ echo $data->jml_honor; }else{echo '-';}?></a></td>
                      <td>
                        <a href="#" data-toggle="modal" data-target="#detail<?=$data->id?>">
                          <?php if($data->bulan=='VII'){ echo $data->jml_honor; }else{echo '-';}?></a></td>
                      <td>
                        <a href="#" data-toggle="modal" data-target="#detail<?=$data->id?>">
                          <?php if($data->bulan=='VIII'){ echo $data->jml_honor; }else{echo '-';}?></a></td>
                      <td>
                        <a href="#" data-toggle="modal" data-target="#detail<?=$data->id?>">
                          <?php if($data->bulan=='IX'){ echo $data->jml_honor; }else{echo '-';}?></a></td>
                      <td>
                        <a href="#" data-toggle="modal" data-target="#detail<?=$data->id?>">
                          <?php if($data->bulan=='X'){ echo $data->jml_honor; }else{echo '-';}?></a></td>
                      <td>
                        <a href="#" data-toggle="modal" data-target="#detail<?=$data->id?>">
                          <?php if($data->bulan=='XI'){ echo $data->jml_honor; }else{echo '-';}?></a></td>
                      <td>
                        <a href="#" data-toggle="modal" data-target="#detail<?=$data->id?>">
                          <?php if($data->bulan=='XII'){ echo $data->jml_honor; }else{echo '-';}?></a></td>
                    </tr>
                    <?php endforeach ?>
                </tbody>
                <tfoot>
                  <tr>
                    <th>No</th>
                    <th>Nama Mitra</th>
                    <th>Jan</th>
                    <th>Feb</th>
                    <th>Mar</th>
                    <th>Apr</th>
                    <th>Mei</th>
                    <th>Jun</th>
                    <th>Jul</th>
                    <th>Agt</th>
                    <th>Sep</th>
                    <th>Okt</th>
                    <th>Nop</th>
                    <th>Des</th>
                  </tr>
                </tfoot>
              </table>
            </div>