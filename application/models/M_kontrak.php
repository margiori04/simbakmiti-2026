<?php

class M_kontrak extends CI_Model
{
  public function batch_insert($data)
  {
    if (!empty($data)) {
      $this->db->insert_batch('tbl_kkhonor', $data);
    }
  }
  public function get_honor($bulan)
  {
    return $this->db->get_where('vw_honor', ['bulan' => $bulan])->result();
  }

  public function isInput($cek)
  {
    return $this->db->get_where('vw_honor', ['cek' => $cek])->num_rows();
  }

  public function get_kkhonor()
  {
    return $this->db->get('vw_honor')->result();
  }

  public function get_kontrak()
  {
    return $this->db->get('vw_kontrak')->result();
  }

  public function cetak_kontrak($where)
  {
    $this->db->where('id', $where);
    $this->db->or_where('bulan_pekerjaan', $where);
    return $this->db->get('vw_kontrak')->result();
  }

  public function cetak_kontrak_pes($list_mitra, $where)
{
    // Filter berdasarkan bulan
    $this->db->where('bulan_pekerjaan', $where);

    // Filter berdasarkan list mitra
    $this->db->where_in('kd_mitra', $list_mitra);

    // Ambil data dari view vw_kontrak
    $query = $this->db->get('vw_kontrak');

    return $query->result();
}

  public function cek_kontrak_perbulan($where)
  {
    $this->db->where('bulan_pekerjaan', $where);
    return $this->db->get('vw_kontrak')->num_rows();
  }

  public function cetak_permitra($bulan, $kd_mitra)
  {
    return $this->db->get_where('vw_kontrak', [
      'kd_mitra' => $kd_mitra,
      'bulan_pekerjaan' => $bulan
    ])->result();
  }

  public function cetak_honor($bulan, $kd_mitra, $jenis_kegstat)
  {
    return $this->db->get_where('vw_honor', [
      'bulan' => $bulan,
      'kd_mitra' => $kd_mitra,
      'jenis_kegstat' => $jenis_kegstat
    ])->result();
  }

  public function get_jenispetugas($bulan, $kd_mitra)
  {
    return $this->db->get_where('vw_honor', [
      'bulan' => $bulan,
      'kd_mitra' => $kd_mitra
    ], 1)->result();
  }

  public function cek_data($bulan)
  {
    return $this->db->get_where('vw_honor', ['bulan' => $bulan])->num_rows();
  }

  public function cek_data_kontrak($bulan, $kd_mitra)
  {
    return $this->db->get_where('vw_honor', [
      'bulan' => $bulan,
      'kd_mitra' => $kd_mitra
    ])->num_rows();
  }

  public function get_data_honor($id)
  {
    return $this->db->get_where('vw_honor', ['id_kkhonor' => $id])->result();
  }

  public function tambah_data($data)
  {
    $this->db->insert('tbl_kkhonor', $data);
  }

  public function cek_mitra($kd_mitra)
  {
    return $this->db->get_where('tbl_kkhonor', ['kd_mitra' => $kd_mitra])->result();
  }

  public function cek_kontrak($kd_mitra, $bulan, $jml_honor, $jenis_petugas)
  {
    return $this->db->get_where('tbl_kontrak', [
      'kd_mitra' => $kd_mitra,
      'bulan_pekerjaan' => $bulan,
      'jumlah' => $jml_honor,
      'jenis_petugas' => $jenis_petugas
    ])->num_rows();
  }

  public function cek_perbulan($kd_mitra, $bulan)
  {
    $this->db->select('*, SUM(jml_honor) as total');
    $this->db->from('vw_honor');
    $this->db->where(['bulan' => $bulan, 'kd_mitra' => $kd_mitra]);
    $this->db->group_by(['kd_mitra', 'bulan']);
    return $this->db->get()->result();
  }

  public function cek_honorbulan($kd_mitra, $bulan, $jenis_kegstat)
  {
    return $this->db->get_where('vw_honor', [
      'bulan' => $bulan,
      'kd_mitra' => $kd_mitra,
      'jenis_kegstat' => $jenis_kegstat
    ])->result();
  }

  public function tambah_dbkontrak($data)
  {
    $this->db->insert('tbl_kontrak', $data);
    $this->db->cache_delete_all();
  }

  public function jmlhonor($kd_mitra, $bulan)
  {
    $this->db->select('kd_mitra, jenis_kegstat, SUM(jml_honor) as jumlah_honor');
    $this->db->from('vw_honor');
    $this->db->where(['bulan' => $bulan, 'kd_mitra' => $kd_mitra]);
    $this->db->group_by('kd_mitra');
    $query = $this->db->get();
    return [
      'result' => $query->result(),
      'rows' => $query->num_rows()
    ];
  }

  public function jmlvolume($kd_kegstat, $bulan)
  {
    $this->db->select('SUM(volume) as volume');
    $this->db->from('vw_honor');
    $this->db->where(['bulan' => $bulan, 'kd_kegstat' => $kd_kegstat]);
    return $this->db->get()->result();
  }

  public function hapus_honor($id_kkhonor)
  {
    $this->db->delete('tbl_kkhonor', ['id_kkhonor' => $id_kkhonor]);
  }

  public function hapus_kontrak($bulan_pekerjaan)
  {
    $this->db->delete('tbl_kontrak', ['bulan_pekerjaan' => $bulan_pekerjaan]);
  }

  public function edit_data($where)
  {
    return $this->db->get_where('tbl_kkhonor', $where);
  }

  public function update_data($where, $data)
  {
    $this->db->update('tbl_kkhonor', $data, $where);
  }

  public function update_dbkontrak($where, $data)
  {
    $this->db->update('tbl_kontrak', $data, $where);
  }
  public function get_kontrak_by_detail($where)
  {
    return $this->db->get_where('tbl_kontrak', $where)->row();
  }
}