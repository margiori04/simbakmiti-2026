<?php

class M_bast extends CI_Model
{
  // Get honor
  public function get_honor($bulan)
  {
    $query = $this->db->query("SELECT * FROM vw_honor Where bulan = '$bulan' ");

    return $query->result();
  }
  // Get honor
  public function get_kkhonor()
  {
    $query = $this->db->query("SELECT * FROM vw_honor");
    return $query->result();
  }

  // Get honor
  public function get_bast()
  {
    $query = $this->db->query("SELECT * FROM vw_bast");
    return $query->result();
  }

  public function cetak_permitra($bulan, $kd_mitra)
  {
    return $this->db->get_where('vw_bast', [
      'kd_mitra' => $kd_mitra,
      'bulan_pekerjaan' => $bulan
    ])->result();
  }

  // Get honor
  public function cetak_bast($where)
  {
    $query = $this->db->query("SELECT * FROM vw_bast where id = '$where' OR bulan_pekerjaan = '$where'");
    return $query->result();
  }
  // Get honor
  public function cetak_bastsenin($where)
  {
    $query = $this->db->query("SELECT * FROM `vw_bast` where `kd_mitra`IN ('MS433','MS473','MS428','MS429','MS472','MS431','MS436','MS463','MS464','MS465','MS466','MS467','MS468','MS469','MS470','MS471','MS649','MS427','MS650','MS434') AND `bulan_pekerjaan` = '$where'");
    return $query->result();
  }
  // Get honor
  public function cetak_bast_pes($list_mitra, $where)
{
    // Filter berdasarkan bulan
    $this->db->where('bulan_pekerjaan', $where);

    // Filter berdasarkan list mitra
    $this->db->where_in('kd_mitra', $list_mitra);

    // Ambil data dari view vw_kontrak
    $query = $this->db->get('vw_bast');

    return $query->result();
}
  // Get honor
  public function cetak_bastsbh($where)
  {
    $query = $this->db->query("SELECT * FROM `vw_bast` WHERE `kd_mitra` IN ('MS433','MS473','MS428','MS429','MS472','MS431','MS436','MS463','MS464','MS465','MS466','MS467','MS468','MS469','MS470','MS471','MS649','MS427','MS650','MS434')");
    return $query->result();
  }
  // Get honor
  public function cetak_bastsbhcover($where)
  {
    $query = $this->db->query("SELECT * FROM `vw_bast` WHERE `kd_mitra` IN ('MS142','MS140','MS125','MS049','MS081','MS120','MS092','MS114','MS090','MS123','MS228','MS064','MS184','MS182','MS193','MS195','MS023','MS230','MS169','MS118','MS040','MS127','MS158','MS056','MS026','MS150','MS089','MS012','MS138','MS189','MS105','MS007','MS005','MS121','MS069','MS180','MS179','MS100','MS110','MS191','MS131','MS143','MS077','MS074','MS170','MS445','MS181','MS450','MS265','MS262','MS268','MS259','MS271','MS419','MS270','MS264','MS261','MS253','MS255','MS252','MS254','MS260','MS269','MS272','MS266','MS263','MS267','MS256','MS258','MS251','MS019','MS473','MS499','MS231','MS245','MS161','MS317','MS472','MS471') AND bulan_pekerjaan = '$where'");
    return $query->result();
  }
  /* Get honor
  public function cetak_bastsbholah($where)
  {
    $query = $this->db->query("SELECT * FROM `vw_bast` WHERE `kd_mitra` IN ('MS506','MS051','MS001','MS044','MS063','MS080','MS129','MS097','MS186','MS021','MS308','MS295','MS247','MS250','MS093','MS437','MS249','MS447','MS448','MS291','MS449','MS435','MS018','MS421','MS248','MS442','MS443','MS444','MS374','MS464','MS465','MS344','MS135','MS463','MS085','MS131','MS105','MS142','MS426','MS467','MS468','MS469','MS470','MS052') AND bulan_pekerjaan = '$where'");
    return $query->result();
  }*/
  public function cetak_bastsbholah($where)
  {
    $query = $this->db->query("SELECT * FROM `vw_bast` WHERE `kd_mitra` IN ('MS464','MS467','MS044','MS468','MS443','MS186','MS469','MS470','MS435','MS021','MS249','MS465') AND bulan_pekerjaan = '$where'");
    return $query->result();
  }
  public function cetak_bastsbhcacah($where)
  {
    $query = $this->db->query("SELECT * FROM `vw_bast` WHERE `kd_mitra` IN ('MS142','MS140','MS125','MS049','MS081','MS120','MS092','MS114','MS090','MS123','MS228','MS064','MS184','MS182','MS193','MS195','MS023','MS230','MS169','MS118','MS040','MS127','MS158','MS056','MS026','MS150','MS089','MS012','MS138','MS189','MS445','MS181','MS450','MS265','MS262','MS268','MS259','MS271','MS419','MS270','MS264','MS261','MS253','MS255','MS252','MS254','MS260','MS251','MS473','MS499','MS231','MS245','MS472','MS471') AND bulan_pekerjaan = '$where'");
    return $query->result();
  }
  public function cetak_bastsbhriksa($where)
  {
    $query = $this->db->query("SELECT * FROM `vw_bast` WHERE `kd_mitra` IN ('MS105','MS007','MS005','MS121','MS069','MS180','MS179','MS100','MS110','MS191','MS131','MS143','MS077','MS074','MS170','MS269','MS272','MS266','MS263','MS267','MS256','MS258','MS189','MS019','MS161','MS317') AND bulan_pekerjaan = '$where'");
    return $query->result();
  }
  // Get honor
  public function cetak_honor($bulan, $kd_mitra)
  {
    $query = $this->db->query("SELECT * FROM vw_honor where bulan = '$bulan' AND kd_mitra = '$kd_mitra'");
    return $query->result();
  }
  public function cetak_honortahunan($kd_mitra)
  {
    $query = $this->db->query("SELECT * FROM vw_honor where kd_mitra = '$kd_mitra'");
    return $query->result();
  }

  public function get_jenispetugas($bulan, $kd_mitra)
  {
    $query = $this->db->query("SELECT * FROM vw_honor where bulan = '$bulan' AND kd_mitra = '$kd_mitra' LIMIT 1");
    return $query->result();
  }

  public function cek_data($bulan)
  {
    $query = $this->db->query("SELECT * FROM vw_honor where bulan = '$bulan'");
    return $query->num_rows();
  }

  public function cek_datapes($kd_kegstat)
  {
    $query = $this->db->query("SELECT * FROM vw_honor where kd_kegstat = '$kd_kegstat'");
    return $query->num_rows();
  }
  public function cek_data_bast($bulan, $kd_mitra)
  {
    $query = $this->db->query("SELECT * FROM vw_honor where bulan = '$bulan' and kd_mitra = '$kd_mitra'");
    return $query->num_rows();
  }
  /*public function cek_data($bulan)
  {
    $query = $this->db->query("SELECT * FROM vw_honor where bulan = '$bulan'");
    return $query->num_rows();
  }*/

  public function cek_datasbh($bulan)
  {
    $query = $this->db->query("SELECT * FROM vw_honor where bulan = '$bulan' AND nm_kegstat LIKE '%sbh%'");
    return $query->num_rows();
  }

  // Input honor
  function tambah_data($data)
  {
    $this->db->insert("tbl_kkhonor", $data);
  }

  // Cek honor mitra
  function cek_mitra($kd_mitra)
  {
    $query = $this->db->query("SELECT * FROM tbl_kkhonor where kd_mitra = '$kd_mitra'");
    return $query->result();
  }
  function cek_mitrapes($kd_mitra, $kd_kegstat)
  {
    $query = $this->db->query("SELECT * FROM tbl_kkhonor where kd_mitra = '$kd_mitra' AND kd_kegstat = '$kd_kegstat'");
    return $query->result();
  }

  // Cek honor mitra
  function cek_bast($kd_mitra, $bulan)
  {
    $query = $this->db->query("SELECT * FROM tbl_bast where bulan_pekerjaan = '$bulan' AND kd_mitra = '$kd_mitra'");
    return $query->result();
  }
  function cek_basttahunan($kd_mitra)
  {
    $query = $this->db->query("SELECT * FROM tbl_bast_tahunan where kd_mitra = '$kd_mitra'");
    return $query->result();
  }

  // get honor mitra per bulan
  function cek_perbulan($kd_mitra, $bulan)
  {
    $query = $this->db->query("SELECT * FROM vw_bast where bulan_pekerjaan = '$bulan' AND kd_mitra = '$kd_mitra'");
    return $query->result();
  }

  // get honor mitra per bulan
  function cek_honorbulan($kd_mitra, $bulan)
  {
    $query = $this->db->query("SELECT * FROM vw_honor where bulan = '$bulan' AND kd_mitra = '$kd_mitra'");
    return $query->result();
  }

  // Input honor
  function tambah_dbbast($data)
  {
    $this->db->insert("tbl_bast", $data);
  }
  // Input honor
  function tambah_dbbasttahunan($data)
  {
    $this->db->insert("tbl_bast_tahunan", $data);
  }
  // Jumlahkan honor
  function jmlhonor($kd_mitra, $bulan)
  {
    $query = $this->db->query("SELECT jenis_survei,jenis_kegstat,SUM(jml_honor) as jml_honor FROM vw_honor WHERE `bulan` = '$bulan' AND `kd_mitra` = '$kd_mitra'");
    return $query->result();
  }
  // Jumlahkan honor
  function jmlhonorsbh($kd_mitra)
  {
    $query = $this->db->query("SELECT jenis_survei,jenis_kegstat,SUM(jml_honor) as jml_honor FROM vw_honor WHERE `kd_mitra` = '$kd_mitra' AND nm_kegstat LIKE '%sbh%'");
    return $query->result();
  }
  // Jumlahkan honor
  function jmlhonorpes($kd_mitra, $kd_kegstat)
  {
    $query = $this->db->query("SELECT jenis_survei,jenis_kegstat,SUM(jml_honor) as jml_honor FROM vw_honor WHERE `kd_mitra` = '$kd_mitra' AND kd_kegstat = '$kd_kegstat'");
    return $query->result();
  }

  // Jumlahkan honor
  function jmlvolume($kd_kegstat, $bulan)
  {
    $query = $this->db->query("SELECT SUM(volume) as volume FROM vw_honor WHERE `bulan` = '$bulan' AND `kd_kegstat` = '$kd_kegstat'");
    return $query->result();
  }
  // Jumlahkan honor
  function jmlvolumesbh($kd_kegstat)
  {
    $query = $this->db->query("SELECT SUM(volume) as volume FROM vw_honor WHERE`kd_kegstat` = '$kd_kegstat'");
    return $query->result();
  }

  public function cetak_kontrak($bulan, $mitra)
  {
    $query = $this->db->query("SELECT * FROM vw_kontrak where kd_mitra = '$mitra' AND bulan_pekerjaan = '$bulan'");
    return $query->result();
  }

  // Delete honor
  function hapus_bast($where)
  {
    $this->db->where($where);
    $this->db->delete("tbl_bast");
  }
  // Delete honor
  function hapus_basttahunan($where)
  {
    $this->db->where($where);
    $this->db->delete("tbl_bast_tahunan");
  }

  // Get 4 Edit honor
  function edit_data($where)
  {
    return $this->db->get_where("tbl_kkhonor", $where);
  }

  // Update honor
  function update_data($where, $data)
  {
    $this->db->where($where);
    $this->db->update("tbl_kkhonor", $data);
  }

  // Update kotnrak
  function update_dbbast($where, $data)
  {
    $this->db->where($where);
    $this->db->update("tbl_bast", $data);
  }

  // Get Bank
  public function get_bank()
  {
    $query = $this->db->query("SELECT * FROM tbl_bank");
    return $query->result();
  }
}