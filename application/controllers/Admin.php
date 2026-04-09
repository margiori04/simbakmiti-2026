<?php
if (ob_get_length() > 0) ob_end_clean();

use PhpOffice\PhpSpreadsheet\IOFactory;

defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'form', 'terbilang']);
        $this->load->model([
            'M_mitra',
            'M_pegawai',
            'M_matrik',
            'M_user',
            'M_error',
            'M_kegstat',
            'M_kontrak',
            'M_bast'
        ]);
        $this->load->library('pdf');
        if ($this->session->userdata('database') == NULL) {
        } else {
            $database = $this->session->userdata('database');
            $this->load->database($database);
        }
    }

    //load view dashboard
    public function index()
    {
        if ($this->session->userdata('user_logged') == FALSE) {
            redirect("./login");
        } else {
            $data['title'] = "Dashboard";
            $data['info'] = 'Sedang build cache, mohon tunggu sebentar...';
            $this->load->view('./dashboard', $data);
            //$this->output->enable_profiler(true);
            $this->buildcache_ajax(); // Panggil fungsi buildcache_ajax untuk membangun cache
        }
    }

    public function buildcache_ajax()
    {
        $this->output->delete_cache();
        $this->load->driver('cache');
        $this->cache->file->clean();

        $pages = [
            'dashboard' => function () {
                $data['title'] = "Dashboard";
                $this->load->view('./dashboard', $data, TRUE);
            },
            'mitra' => function () {
                $data['title'] = "Manajemen Mitra";
                $data['vw_mitra'] = $this->M_mitra->get_mitra();
                $this->load->view('./pages/mitra', $data, TRUE);
            },
            'user' => function () {
                $data['title'] = "Manajemen User";
                $data['vw_users'] = $this->M_user->get_user();
                $this->load->view('./pages/user', $data, TRUE);
            },
            'kegstat' => function () {
                $data['title'] = "Manajemen Kegiatan Statistik";
                $data['vw_kegstat'] = $this->M_kegstat->get_kegstat();
                $this->load->view('./pages/kegstat', $data, TRUE);
            },
            'penugasan' => function () {
                $data['title'] = "Analisa Penugasan Mitra";
                $data['vw_mitra'] = $this->M_mitra->get_mitra();
                $this->load->view('./pages/penugasan', $data, TRUE);
            },
            'kontrak' => function () {
                $data['title'] = "Manajemen Kontraktual";
                $data['vw_mitra'] = $this->M_mitra->get_mitra();
                $data['vw_kegstat'] = $this->M_kegstat->get_kegstat();
                $data['vw_kkhonor'] = $this->M_kontrak->get_kkhonor();
                $data['vw_kontrak'] = $this->M_kontrak->get_kontrak();
                $data['vw_error'] = $this->M_error->get_error();
                $data['count_error'] = $this->M_error->count_error();
                $this->load->view('./pages/kontrak', $data, TRUE);
            },
            'penilaian' => function () {
                $data['title'] = "Penilaian Mitra";
                $data['vw_mitra'] = $this->M_mitra->get_mitra();
                $data['vw_kegstat'] = $this->M_kegstat->get_kegstat();
                $data['vw_kkhonor'] = $this->M_kontrak->get_kkhonor();
                $data['vw_kontrak'] = $this->M_kontrak->get_kontrak();
                $data['vw_error'] = $this->M_error->get_error();
                $data['count_error'] = $this->M_error->count_error();
                $this->load->view('./pages/penilaian', $data, TRUE);
            }
        ];
    }

    //load view mitra
    public function mitra()
    {
        if ($this->session->userdata('user_logged') == FALSE) {
            redirect(base_url('login'));
        } else {
            $data['title'] = "Manajemen Mitra";
            $data['vw_mitra'] = $this->M_mitra->get_mitra();
            $this->load->view('./pages/mitra', $data);
            $this->output->enable_profiler(true);
        }
    }

    //load view user
    public function user()
    {
        if ($this->session->userdata('user_logged') == FALSE) {
            redirect(base_url('login'));
        } else {
            $data['title'] = "Manajemen User";
            $data['vw_users'] = $this->M_user->get_user();
            $this->load->view('./pages/user', $data);
        }
    }

    //load view kegstat
    public function kegstat()
    {
        if ($this->session->userdata('user_logged') == FALSE) {
            redirect(base_url('login'));
        } else {
            $data['title'] = "Manajemen Kegiatan Statistik";
            $data['vw_kegstat'] = $this->M_kegstat->get_kegstat();
            $this->load->view('./pages/kegstat', $data);
        }
    }

    //load view penugasan
    public function penugasan()
    {
        if ($this->session->userdata('user_logged') == FALSE) {
            redirect(base_url('login'));
        } else {
            $data['title'] = "Analisa Penugasan Mitra";
            $data['vw_mitra'] = $this->M_mitra->get_mitra();
            $this->load->view('./pages/penugasan', $data);
        }
    }

    //load view kontrak
    public function kontrak()
    {
        if ($this->session->userdata('user_logged') == FALSE) {
            redirect(base_url('login'));
        } else {
            $data['title'] = "Manajemen Kontraktual";
            $data['vw_mitra'] = $this->M_mitra->get_mitra();
            $data['vw_kegstat'] = $this->M_kegstat->get_kegstat();
            $data['vw_kkhonor'] = $this->M_kontrak->get_kkhonor();
            $data['vw_kontrak'] = $this->M_kontrak->get_kontrak();
            $data['vw_error'] = $this->M_error->get_error();
            $data['count_error'] = $this->M_error->count_error();
            $this->load->view('./pages/kontrak', $data);
        }
    }

    //load view kontrak
    public function penilaian()
    {
        if ($this->session->userdata('user_logged') == FALSE) {
            redirect(base_url('login'));
        } else {
            $data['title'] = "Penilaian Mitra";
            $data['vw_mitra'] = $this->M_mitra->get_mitra();
            $data['vw_kegstat'] = $this->M_kegstat->get_kegstat();
            $data['vw_kkhonor'] = $this->M_kontrak->get_kkhonor();
            $data['vw_kontrak'] = $this->M_kontrak->get_kontrak();
            $data['vw_error'] = $this->M_error->get_error();
            $data['count_error'] = $this->M_error->count_error();
            $this->load->view('./pages/penilaian', $data);
        }
    }

    //load view Matrik
    public function matrik()
    {
        if ($this->session->userdata('user_logged') == FALSE) {
            redirect(base_url('login'));
        } else {
            $data['title'] = "Manajemen Matriks Kegiatan Statistik ";
            $data['vw_mitra'] = $this->M_mitra->get_mitra();
            $data['vw_pegawai'] = $this->M_pegawai->get_pegawai();
            $data['vw_matrik'] = $this->M_matrik->get_matrik();
            $data['vw_kegstat'] = $this->M_kegstat->get_kegstat();
            $this->load->view('./pages/matrikkegiatan', $data);
        }
    }

    public function cetak_bast()
    {
        if ($this->session->userdata('user_logged') == FALSE) {
            redirect(base_url('login'));
        } else {
            $cek = $this->uri->segment(2);
            if ($cek == 'cetakbast') {
                $where = $this->input->post('bulan');
                $this->pdf->filename = "BAST Mitra BL" . $where . ".pdf";
            } else {
                $where = $this->uri->segment(3);
                $this->pdf->filename = "BAST Mitra.pdf";
            }
            $data['title'] = "Cetak BAST";
            $data['vw_bast'] = $this->M_bast->cetak_bast($where);
            //$this->load->view('./pages/cetak_bast', $data);
            $this->pdf->setPaper('A4');
            $this->pdf->load_view('./pages/cetak_bast', $data);
            //$this->pdf->stream('BAST_Mitra.pdf', array('Attachment' => 1));
        }
    }

public function cetak_bast_pes_gel1()
{
    if ($this->session->userdata('user_logged') == FALSE) {
        redirect(base_url('login'));
    } else {
        $where = $this->input->post('bulan');   // ambil bulan dari form POST
        $this->pdf->filename = "BAST Mitra PES GL 1 ".$where.".pdf";
        $data['title'] = "Cetak BAST PES GL 1";

        // List mitra yang ingin difilter
        $list_mitra = array(
            "M250","M261","M313","M307","M314","M158","M051","M280","M290","M305","M060"
        );

        // Panggil model dengan filter bulan + list mitra
        $data['vw_bast'] = $this->M_bast->cetak_bast_pes($list_mitra, $where);

        // Generate PDF
        $this->pdf->setPaper('A4');
        $this->pdf->load_view('./pages/cetak_bast', $data);
        // Kalau mau debug tanpa PDF, bisa pakai:
        // $this->load->view('./pages/cetak_bast', $data);
    }
}
public function cetak_bast_pes_gel2()
{
    if ($this->session->userdata('user_logged') == FALSE) {
        redirect(base_url('login'));
    } else {
        $where = $this->input->post('bulan');   // ambil bulan dari form POST
        $this->pdf->filename = "BAST Mitra PES GL 2 ".$where.".pdf";
        $data['title'] = "Cetak BAST PES GL 2";

        // List mitra yang ingin difilter
        $list_mitra = array(
            "M267","M024","M005","M019","M014","M013",
            "M309","M023","M012","M304","M018","M020","M017"
        );

        // Panggil model dengan filter bulan + list mitra
        $data['vw_bast'] = $this->M_bast->cetak_bast_pes($list_mitra, $where);

        // Generate PDF
        $this->pdf->setPaper('A4');
        $this->pdf->load_view('./pages/cetak_bast', $data);
        // Kalau mau debug tanpa PDF, bisa pakai:
        // $this->load->view('./pages/cetak_bast', $data);
    }
}

    public function cetak_kontrak()
    {
        if ($this->session->userdata('user_logged') == FALSE) {
            redirect(base_url('login'));
        } else {
            $cek = $this->uri->segment(2);
            if ($cek == 'cetakbulanan') {
                $where = $this->input->post('bulan');
                $this->pdf->filename = "Kontrak Mitra BL" . $where . ".pdf";
            } else {
                $where = $this->uri->segment(3);
                $this->pdf->filename = "Kontrak Mitra.pdf";
            }
            $data['title'] = "Cetak Kontrak";
            $data['vw_kontrak'] = $this->M_kontrak->cetak_kontrak($where);
            $this->pdf->setPaper('A4');
            $this->pdf->load_view('./pages/cetak_kontrak', $data);
            //$this->load->view('./pages/cetak_kontrak', $data);
        }
    }
    
    public function cetak_kontrak_pes_gel1()
{
    if ($this->session->userdata('user_logged') == FALSE) {
        redirect(base_url('login'));
    } else {
        $where = $this->input->post('bulan');   // ambil bulan dari form POST
        $this->pdf->filename = "Kontrak Mitra PES GL 1 ".$where.".pdf";
        $data['title'] = "Cetak Kontrak PES GL 1";

        // List mitra yang ingin difilter
        $list_mitra = array(
            "M250","M261","M313","M307","M314","M158","M051","M280","M290","M305","M060"
        );

        // Panggil model dengan filter bulan + list mitra
        $data['vw_kontrak'] = $this->M_kontrak->cetak_kontrak_pes($list_mitra, $where);

        // Generate PDF
        $this->pdf->setPaper('A4');
        $this->pdf->load_view('./pages/cetak_kontrak', $data);
        // Kalau mau debug tanpa PDF, bisa pakai:
        // $this->load->view('./pages/cetak_kontrak', $data);
    }
}
    public function cetak_kontrak_pes_gel2()
{
    if ($this->session->userdata('user_logged') == FALSE) {
        redirect(base_url('login'));
    } else {
        $where = $this->input->post('bulan');   // ambil bulan dari form POST
        $this->pdf->filename = "Kontrak Mitra PES GL 2 ".$where.".pdf";
        $data['title'] = "Cetak Kontrak PES GL 2";

        // List mitra yang ingin difilter
        $list_mitra = array(
            "M267","M024","M005","M019","M014","M013",
            "M309","M023","M012","M304","M018","M020","M017"
        );

        // Panggil model dengan filter bulan + list mitra
        $data['vw_kontrak'] = $this->M_kontrak->cetak_kontrak_pes($list_mitra, $where);

        // Generate PDF
        $this->pdf->setPaper('A4');
        $this->pdf->load_view('./pages/cetak_kontrak', $data);
        // Kalau mau debug tanpa PDF, bisa pakai:
        // $this->load->view('./pages/cetak_kontrak', $data);
    }
}

    function getkontrak()
    {
        $bulan = $this->input->post('bulan_kontrak', TRUE);
        $data = $this->M_kontrak->get_honor($bulan);
        echo json_encode($data);
    }
    function getharga()
    {
        $kd_kegstat = $this->input->post('kd_kegstat', TRUE);
        $where = array(
            'kd_kegstat' => $kd_kegstat
        );
        $data = $this->M_kegstat->get_harga($where)->result();
        echo json_encode($data);
    }

    function getkegstat()
    {
        $jenis_survei = $this->input->post('jenis_survei', TRUE);
        $jenis_kegstat = $this->input->post('jenis_kegstat', TRUE);
        $data = $this->M_kegstat->get_kegiatan($jenis_survei, $jenis_kegstat)->result();
        echo json_encode($data);
    }

    //tambah assignmentmitra
    function tambahassign()
    {
        $bulan = $this->input->post('bulan');
        $jadwal_kegiatan = $this->input->post('jadwal_kegiatan');
        $kd_kegstat = $this->input->post('kd_kegstat');
        //$where_kegstat = array('kd_kegstat' => $kd_kegstat);
        $kd_mitra = $this->input->post('kd_mitra[]');
        $volume = $this->input->post('volume[]');
        $tahun = $this->session->userdata('tahun');
        $i = 0;
        foreach ($kd_mitra as $mitra) {
            $data = array(
                'kd_kegstat' => $kd_kegstat,
                'kd_mitra' => $kd_mitra[$i],
                'bulan' => $bulan,
                'jadwal_kegiatan' => $jadwal_kegiatan,
                'volume' => $volume[$i],
                'tahun' => $tahun
            );
            $this->M_kontrak->tambah_data($data);
            $i++;
        }
        $this->session->set_flashdata('success', 'Pekerjaan berhasil diassignment ke petugas.');
        redirect(base_url('./kontrak'));
    }
    //tambah assignmentmitra
    function edit_assign()
    {
        $id_kkhonor = $this->input->post('id_kkhonor');
        $kd_mitra = $this->input->post('kd_mitra[]');
        $volume = $this->input->post('volume[]');
        $data = array(
            'kd_kegstat' => $kd_kegstat,
            'kd_mitra' => $kd_mitra,
            'volume' => $volume
        );
        $this->M_kontrak->tambah_data($data);
        $this->session->set_flashdata('success', 'Data berhasil diupdate.');
        redirect(base_url('./kontrak'));
    }

    function importassign()
    {
        set_time_limit(0);

        $inputFileName = $_FILES['import_assign']['tmp_name'];
        $inputTileType = IOFactory::identify($inputFileName);
        $reader = IOFactory::createReader($inputTileType);
        $spreadsheet = $reader->load($inputFileName);
        $sheet = $spreadsheet->setActiveSheetIndexByName("Kertas Kerja");
        $rows = $sheet->toArray(null, true, true, true);

        $data_insert = [];
        $data_error = [];
        $duplikat = 0;

        for ($i = 2; $i <= count($rows); $i++) {
            $row = $rows[$i];
            $kd_kegstat = $row['C'];
            $kd_mitra = $row['D'];
            $jensur = $row['E'];
            $jenhon = $row['G'];
            $bulan = $row['J'];
            $jadwal_kegiatan = $row['L'];
            $volume = $row['M'];
            $jumlah = $row['O'];
            $tahun = $row['P'];

            // Cek kd_mitra kosong
            if (empty($kd_mitra)) {
                $data_error[] = [
                    'row_excel' => $i,
                    'kd_mitra' => $kd_mitra,
                    'kd_kegstat' => $kd_kegstat,
                    'bulan' => $bulan,
                    'date' => date("Y-m-d"),
                    'time' => date("H:i"),
                    'keterangan' => 'Kolom kd_mitra kosong.',
                    'source' => $_FILES['import_assign']['name'], 
                    'tahun' => $tahun
                ];
                continue;
            }

            $jenis_kontrak = ($jenhon == "Pencacahan/Pemeriksaan") ? "Petugas Pendataan Lapangan" : "Petugas Pengolahan";

            $cek_duplikat = $this->M_kontrak->isInput($kd_kegstat . $kd_mitra . $bulan . $volume);
            $cek_honor = $this->M_kontrak->jmlhonor($kd_mitra, $bulan);

            if ($cek_duplikat == 0) {
                if ($cek_honor['rows'] > 0) {
                    // Cek apakah ada jenis_kegstat yang berbeda
                    $jenis_kegstat_sama = true;
                    $jenis_kegstat_sebelumnya = null;
                    foreach ($cek_honor['result'] as $ch) {
                        if ($jenis_kegstat_sebelumnya === null) {
                            $jenis_kegstat_sebelumnya = $ch->jenis_kegstat;
                        } else {
                            if ($ch->jenis_kegstat != $jenis_kegstat_sebelumnya) {
                                $jenis_kegstat_sama = false;
                                break;
                            }
                        }
                    }
                    foreach ($cek_honor['result'] as $ch) {
                        $jenis_survei = $ch->jenis_survei;
                        $jml_honor = $ch->jml_honor;
                        if ($jenis_survei == "Sensus") {
                            $data_error[] = [
                                'row_excel' => $i,
                                'kd_mitra' => $kd_mitra,
                                'kd_kegstat' => $kd_kegstat,
                                'bulan' => $bulan,
                                'date' => date("Y-m-d"),
                                'time' => date("H:i"),
                                'keterangan' => 'Petugas tidak dapat dialokasikan pekerjaan karena mengikuti sensus.',
                                'source' => $_FILES['import_assign']['name'], 
                                'tahun' => $tahun
                            ];
                        } else {
                            if ($jensur == "Survei") {
                                // Jika mengambil jenis_kegstat berbeda, max = 3694000
                                $max = $jenis_kegstat_sama ? (($jenis_kontrak == "Petugas Pendataan Lapangan") ? 3993000 : 3694000) : 3694000;
                                if ((int)$jml_honor + (int)$jumlah > (int)$max) {
                                    $data_error[] = [
                                        'row_excel' => $i,
                                        'kd_mitra' => $kd_mitra,
                                        'kd_kegstat' => $kd_kegstat,
                                        'bulan' => $bulan,
                                        'date' => date("Y-m-d"),
                                        'time' => date("H:i"),
                                        'keterangan' => 'Petugas tidak dapat menerima pekerjaan karena jumlah honor yang diterima melebihi maksimal Honorarium',
                                        'source' => $_FILES['import_assign']['name'], 
                                        'tahun' => $tahun
                                    ];
                                } else {
                                    $data_insert[] = [
                                        'kd_kegstat' => $kd_kegstat,
                                        'kd_mitra' => $kd_mitra,
                                        'bulan' => $bulan,
                                        'jadwal_kegiatan' => $jadwal_kegiatan,
                                        'volume' => $volume, 
                                        'tahun' => $tahun
                                    ];
                                }
                            } else {
                                $data_error[] = [
                                    'row_excel' => $i,
                                    'kd_mitra' => $kd_mitra,
                                    'kd_kegstat' => $kd_kegstat,
                                    'bulan' => $bulan,
                                    'date' => date("Y-m-d"),
                                    'time' => date("H:i"),
                                    'keterangan' => 'Petugas tidak dapat dialokasikan pekerjaan sensus karena mengikuti kegiatan survei lainnya.',
                                    'source' => $_FILES['import_assign']['name'], 
                                    'tahun' => $tahun
                                ];
                            }
                        }
                    }
                } else {
                    $data_insert[] = [
                        'kd_kegstat' => $kd_kegstat,
                        'kd_mitra' => $kd_mitra,
                        'bulan' => $bulan,
                        'jadwal_kegiatan' => $jadwal_kegiatan,
                        'volume' => $volume,
                        'tahun' => $tahun
                    ];
                }
            } else {
                $duplikat++;
                $data_error[] = [
                    'row_excel' => $i,
                    'kd_mitra' => $kd_mitra,
                    'kd_kegstat' => $kd_kegstat,
                    'bulan' => $bulan,
                    'date' => date("Y-m-d"),
                    'time' => date("H:i"),
                    'keterangan' => 'Data duplikat.',
                    'source' => $_FILES['import_assign']['name'], 
                    'tahun' => $tahun
                ];
            }
        }

        // Batch insert
        if (!empty($data_insert)) {
            $this->M_kontrak->batch_insert($data_insert);
        }
        if (!empty($data_error)) {
            $this->M_error->batch_insert($data_error);
        }

        // Clear cache dan build cache ulang
        $this->output->delete_cache(); // hapus semua cache
        // Build cache ulang untuk halaman kontrak (akses sekali agar cache terbuat)
        $this->load->driver('cache');
        $this->cache->file->clean(); // bersihkan cache file jika pakai file cache

        // Set flashdata
        if ($duplikat > 0) {
            $this->session->set_flashdata('warning', 'Pekerjaan berhasil diassignment ke petugas namun terdapat duplikasi sebanyak ' . $duplikat . '.');
        } else if (!empty($data_error)) {
            $this->session->set_flashdata('warning', 'Pekerjaan berhasil diassignment ke petugas namun beberapa terdapat error, silahkan cek menu error.');
        } else {
            $this->session->set_flashdata('success', 'Pekerjaan berhasil diassignment ke petugas.');
        }

        redirect(base_url('./kontrak'));
    }

    //build db kontrak
    function build_dbkontrak()
    {
        $hari = $this->input->post('hari');
        $tanggal = substr($this->input->post('tanggal'), -7, 2);
        $bulan_kerja = substr($this->input->post('tanggal'), -10, 2);
        $rangekontrak = str_replace("-", "sampai dengan tanggal", $this->input->post('rangekontrak'));
        $tahun = $this->session->userdata('tahun');
        $bulan = $this->input->post('bulan');
        $mitra = $this->input->post('kd_mitra');
        if ($mitra == "all") {
            $kd_mitra_list = $this->M_mitra->get_mitra();
        } else {
            $kd_mitra_list = [];
            if (is_array($mitra)) {
                foreach ($mitra as $m) {
                    $kd_mitra_list[] = (object)['kd_mitra' => $m];
                }
            } else {
                $kd_mitra_list[] = (object)['kd_mitra' => $mitra];
            }
        }

        $bk = $this->map_bulan($bulan_kerja);
        $nm_bulan = $this->map_bulan_romawi($bulan);

        $cek_data = $this->M_kontrak->cek_data($bulan);
        $cek_data_bulan = $this->M_kontrak->cek_kontrak_perbulan($bulan);
        if ($cek_data_bulan > 0) {
            $no = $cek_data_bulan + 1;
        } else {
            $no = 1;
        }
        if ($cek_data > 0) {
            foreach ($kd_mitra_list as $km) {
                $mitra_kd = $km->kd_mitra;
                $cek_mitra = $this->M_kontrak->cek_mitra($mitra_kd);

                if ($cek_mitra) {
                    $jumlah = $this->M_kontrak->jmlhonor($mitra_kd, $bulan);

                    foreach ($jumlah['result'] as $jml) {
                        $jmlhonor = $jml->jumlah_honor;
                        $jenis_kegstat = $jml->jenis_kegstat;
                        $jenis_petugas = ($jenis_kegstat == "Pencacahan" || $jenis_kegstat == "Pemeriksaan") ? "Pendataan Lapangan" : "Pengolahan";

                        if (!empty($jmlhonor)) {
                            $terbilang = ucwords(number_to_words($jmlhonor));
                            $tgl = ucwords(number_to_words(ltrim($tanggal, '0')));
                            $th = ucwords(number_to_words($tahun));

                            // Cek apakah kontrak sudah ada
                            $where_kontrak = [
                                'kd_mitra' => $mitra_kd,
                                'bulan_pekerjaan' => $bulan,
                                'jumlah' => $jmlhonor
                            ];
                            $prev_kontrak = $this->M_kontrak->get_kontrak_by_detail($where_kontrak);

                            $data = [
                                'kd_mitra' => $mitra_kd,
                                'bulan_kontrak' => $bk,
                                'bulan_pekerjaan' => $bulan,
                                'jumlah' => $jmlhonor,
                                'terbilang' => str_replace("  ", " ", $terbilang),
                                'hari' => $hari,
                                'tanggal' => $tgl,
                                'tahun' => $th,
                                'range_kontrak' => $rangekontrak,
                                'jenis_petugas' => $jenis_petugas,
                                'tahun_kontrak' => $tahun
                            ];

                            if ($prev_kontrak) {
                                // Jika jenis_petugas berbeda, update menjadi Pengolahan
                                if (isset($prev_kontrak->jenis_petugas) && $prev_kontrak->jenis_petugas != $jenis_petugas) {
                                    $data['jenis_petugas'] = "Pengolahan";
                                }
                                // Update data kontrak
                                $this->M_kontrak->update_dbkontrak($where_kontrak, $data);
                            } else {
                                // Insert data kontrak baru
                                $no_kontrak = str_pad($no++, 3, '0', STR_PAD_LEFT) . "/SPK/" . $bulan . "/" . $tahun;
                                $data['no_kontrak'] = $no_kontrak;
                                $this->M_kontrak->tambah_dbkontrak($data);
                            }
                        }
                    }
                }
                $this->session->set_flashdata('success', 'Data bulan ' . $nm_bulan . ' selesai dikompilasi.');
            }
        } else {
            $this->session->set_flashdata('error', 'Tidak ada data pada bulan ' . $nm_bulan . '.');
        }
        redirect(base_url('./kontrak'));
    }

    // Helper untuk mapping bulan numerik ke nama bulan
    private function map_bulan($bulan)
    {
        $bulan_map = [
            "01" => "Januari",
            "02" => "Februari",
            "03" => "Maret",
            "04" => "April",
            "05" => "Mei",
            "06" => "Juni",
            "07" => "Juli",
            "08" => "Agustus",
            "09" => "September",
            "10" => "Oktober",
            "11" => "Nopember",
            "12" => "Desember"
        ];
        return $bulan_map[$bulan] ?? "Tidak Diketahui";
    }

    // Helper untuk mapping bulan romawi ke nama bulan
    private function map_bulan_romawi($bulan)
    {
        $bulan_romawi_map = [
            "I" => "Januari",
            "II" => "Februari",
            "III" => "Maret",
            "IV" => "April",
            "V" => "Mei",
            "VI" => "Juni",
            "VII" => "Juli",
            "VIII" => "Agustus",
            "IX" => "September",
            "X" => "Oktober",
            "XI" => "Nopember",
            "XII" => "Desember"
        ];
        return $bulan_romawi_map[$bulan] ?? "Tidak Diketahui";
    }

    //build bast
    function build_bast()
    {
        $hari = $this->input->post('hari');
        $tanggal = substr($this->input->post('tanggal'), -7, 2);
        $bulan_kerja = substr($this->input->post('tanggal'), -10, 2);
        $tahun = substr($this->input->post('tanggal'), -4, 4);
        $no = 1;
        $count = $this->M_mitra->count_mitra();
        $jmlmitra = $count;
        $bulan = $this->input->post('bulan');
        if ($bulan_kerja == "01") {
            $bk = "Januari";
        } elseif ($bulan_kerja == "02") {
            $bk = "Februari";
        } elseif ($bulan_kerja == "03") {
            $bk = "Maret";
        } elseif ($bulan_kerja == "04") {
            $bk = "April";
        } elseif ($bulan_kerja == "05") {
            $bk = "Mei";
        } elseif ($bulan_kerja == "06") {
            $bk = "Juni";
        } elseif ($bulan_kerja == "07") {
            $bk = "Juli";
        } elseif ($bulan_kerja == "08") {
            $bk = "Agustus";
        } elseif ($bulan_kerja == "09") {
            $bk = "September";
        } elseif ($bulan_kerja == "10") {
            $bk = "Oktober";
        } elseif ($bulan_kerja == "11") {
            $bk = "Nopember";
        } elseif ($bulan_kerja == "12") {
            $bk = "Desember";
        }
        if ($bulan_kerja == "01") {
            $bulanr = "I";
        } elseif ($bulan_kerja == "02") {
            $bulanr = "II";
        } elseif ($bulan_kerja == "03") {
            $bulanr = "III";
        } elseif ($bulan_kerja == "04") {
            $bulanr = "IV";
        } elseif ($bulan_kerja == "05") {
            $bulanr = "V";
        } elseif ($bulan_kerja == "06") {
            $bulanr = "VI";
        } elseif ($bulan_kerja == "07") {
            $bulanr = "VII";
        } elseif ($bulan_kerja == "08") {
            $bulanr = "VIII";
        } elseif ($bulan_kerja == "09") {
            $bulanr = "IX";
        } elseif ($bulan_kerja == "10") {
            $bulanr = "X";
        } elseif ($bulan_kerja == "11") {
            $bulanr = "XI";
        } elseif ($bulan_kerja == "12") {
            $bulanr = "XII";
        }
        $kd_mitra = $this->M_mitra->get_mitra();
        $cek_data = $this->M_bast->cek_data($bulan);
        if ($cek_data > 0) {
            foreach ($kd_mitra as $km) {
                $mitra = $km->kd_mitra;
                $cek_mitra = $this->M_bast->cek_mitra($mitra);
                if ($cek_mitra > 0) {
                    $cek_honor = $this->M_bast->cek_bast($mitra, $bulan);
                    $jumlah = $this->M_bast->jmlhonor($mitra, $bulan);
                    foreach ($jumlah as $jml) {
                        $jmlhonor = $jml->jml_honor;
                        $jenis_kegstat = $jml->jenis_kegstat;
                        if ($jenis_kegstat == "Pencacahan" || $jenis_kegstat == "Pemeriksaan") {
                            $jenis_petugas = "Pendataan Lapangan";
                        } else {
                            $jenis_petugas = "Pengolahan";
                        }
                        if (!empty($jmlhonor)) {

                            if (substr($tanggal, -2, 1) == "0") {
                                $tgl = ucwords(number_to_words(substr($tanggal, -1, 1)));
                            } else {
                                $tgl = ucwords(number_to_words($tanggal));
                            }
                            $th = ucwords(number_to_words($tahun));
                            $no_bast = str_pad($no++, 3, '0', STR_PAD_LEFT) . "/BAST-Mitra/" . $bulanr . "/" . $tahun;
                            $where = array(
                                'kd_mitra' => $mitra,
                                'bulan_pekerjaan' => $bulan,
                            );
                            $data = array(
                                'no_bast' => $no_bast,
                                'kd_mitra' => $mitra,
                                'bulan_bast' => $bk,
                                'bulan_pekerjaan' => $bulan,
                                'hari' => $hari,
                                'tanggal' => $tgl,
                                'tahun' => $th,
                                'jenis_petugas' => $jenis_petugas
                            );
                            $cek_bast = $this->M_bast->cek_mitra($mitra);
                            if ($cek_bast) {
                                $this->M_bast->hapus_bast($where);
                                $this->M_bast->tambah_dbbast($data);
                            } else {
                                $this->M_bast->tambah_dbbast($data);
                            }
                        }
                    }
                }
            }
            $this->session->set_flashdata('success', 'BAST bulan ' . $nm_bulan . ' selesai dikompilasi.');
            redirect(base_url('./kontrak'));
        } else {
            $this->session->set_flashdata('error', 'Tidak ada data pada bulan ' . $nm_bulan . '.');
            redirect(base_url('./kontrak'));
        }
    }

    //update data mitra
    function updatemitra()
    {
        $kd_mitra = $this->input->post('kd_mitra');
        $nama = $this->input->post('nama');
        $alamat = $this->input->post('alamat');
        $nik = $this->input->post('nik');
        $no_telp = $this->input->post('telp');
        $pendidikan = $this->input->post('pendidikan');
        $pekerjaan = $this->input->post('pekerjaan');
        $email = $this->input->post('email');

        $data = array(
            'nama' => $nama,
            'alamat' => $alamat,
            'nik' => $nik,
            'no_telp' => $no_telp,
            'pendidikan' => $pendidikan,
            'pekerjaan' => $pekerjaan,
            'email' => $email,
        );
        $where = array(
            'kd_mitra' => $kd_mitra
        );

        $this->M_mitra->update_data($where, $data);
        redirect(base_url('./mitra'));
    }

    //delete assign mitra
    function delassign()
    {
        $id_kkhonor = $this->input->post('id_kkhonor');
        $this->M_kontrak->hapus_honor($id_kkhonor);
        redirect(base_url('./kontrak'));
    }
    //delete error mitra
    function delerror()
    {
        $where = array(
            'date' => date("Y-m-d")
        );

        $this->M_error->hapus_error($where);
        redirect(base_url('./kontrak'));
    }



    //add data kegiatan statistik
    function addkegstat()
    {
        $jenis_survei = $this->input->post('jenis_survei');
        $jenis_kegstat = $this->input->post('jenis_kegstat');
        $nama = $this->input->post('nama');
        $harga = $this->input->post('harga');
        $satuan = $this->input->post('satuan');
        $beban = $this->input->post('beban');

        $data = array(
            'jenis_survei' => $jenis_survei,
            'jenis_kegstat' => $jenis_kegstat,
            'nama' => $nama,
            'harga' => $harga,
            'satuan' => $satuan,
            'beban' => $beban
        );

        $this->M_kegstat->input_kegstat($data);
        redirect(base_url('./kegstat'));
    }
    //add data matrik
    function addmatrik()
    {
        $nama = $this->input->post('nm_kegiatan');
        $bulan = $this->input->post('bulan');
        $ketua = $this->input->post('ketua');
        $anggota = implode("<br>", $this->input->post('anggota'));
        $petugas = implode("<br>", $this->input->post('petugas'));

        $data = array(
            'nm_kegiatan' => $nama,
            'bulan' => $bulan,
            'ketua' => $ketua,
            'anggota' => $anggota,
            'petugas' => $petugas
        );

        $this->M_matrik->input_matrik($data);
        redirect(base_url('./matrik'));
    }
    //add data user
    function adduser()
    {
        $nama = $this->input->post('nama');
        $role = $this->input->post('role');
        $password = $this->input->post('password');
        $option = [
            'cost' => 5, // proses hash sebanyak: 2^5 = 32x
        ];
        $hashpass = password_hash($password, PASSWORD_DEFAULT, $option);
        $username = $this->input->post('username');

        $data = array(
            'nama' => $nama,
            'role' => $role,
            'password' => $hashpass,
            'username' => $username,
            'status' => '1'
        );

        $this->M_user->add_user($data);
        redirect(base_url('./user'));
    }

    //update data user
    function updateuser()
    {
        $id_user = $this->input->post('id_user');
        $nama = $this->input->post('nama');
        $role = $this->input->post('role');
        $password = $this->input->post('password');
        $option = [
            'cost' => 5, // proses hash sebanyak: 2^5 = 32x
        ];
        $hashpass = password_hash($password, PASSWORD_DEFAULT, $option);
        $username = $this->input->post('username');

        $data = array(
            'nama' => $nama,
            'role' => $role,
            'password' => $hashpass,
            'username' => $username
        );

        $where = array(
            'id_user' => $id_user
        );

        $this->M_user->update_user($where, $data);
        redirect(base_url('./user'));
    }

    //update data user
    function statususer()
    {
        $id_user = $this->input->post('id_user');
        $status = $this->input->post('status');

        $data = array(
            'status' => $status
        );

        $where = array(
            'id_user' => $id_user
        );

        $this->M_user->update_user($where, $data);
        redirect(base_url('./user'));
    }

    //update data kegiatan statistik
    function updatekegstat()
    {
        $kd_kegstat = $this->input->post('kd_kegstat');
        $jenis_survei = $this->input->post('jenis_survei');
        $jenis_kegstat = $this->input->post('jenis_kegstat');
        $nama = $this->input->post('nama');
        $harga = $this->input->post('harga');
        $satuan = $this->input->post('satuan');
        $beban = $this->input->post('beban');

        $data = array(
            'jenis_survei' => $jenis_survei,
            'jenis_kegstat' => $jenis_kegstat,
            'nama' => $nama,
            'harga' => $harga,
            'satuan' => $satuan,
            'beban' => $beban
        );

        $where = array(
            'kd_kegstat' => $kd_kegstat
        );

        $this->M_kegstat->update_data($where, $data);
        redirect(base_url('./kegstat'));
    }
    public function clearcache()
    {
        $this->output->delete_cache();
        $this->load->driver('cache');
        $this->cache->file->clean();
        $this->session->set_flashdata('success', 'Cache berhasil dibersihkan.');
        redirect($_SERVER['HTTP_REFERER'] ?? base_url());
    }

    function importkegstat()
    {
        set_time_limit(0);

        $inputFileName = $_FILES['import_kegstat']['tmp_name'];
        $inputTileType = IOFactory::identify($inputFileName);
        $reader = IOFactory::createReader($inputTileType);
        $spreadsheet = $reader->load($inputFileName);
        $sheet = $spreadsheet->setActiveSheetIndexByName("kegstat");
        $rows = $sheet->toArray(null, true, true, true);

        $data_insert = [];
        $data_update = [];
        $log_error = [];

        for ($i = 2; $i <= count($rows); $i++) {
            $row = $rows[$i];
            $kd_kegstat = isset($row['B']) ? trim($row['B']) : '';
            $jenis_survei = isset($row['C']) ? trim($row['C']) : '';
            $jenis_kegstat = isset($row['D']) ? trim($row['D']) : '';
            $nama = isset($row['E']) ? trim($row['E']) : '';
            $satuan = isset($row['H']) ? trim($row['H']) : '';
            $harga = isset($row['I']) ? trim($row['I']) : '';
            $beban = isset($row['J']) ? trim($row['J']) : '';

            // Skip baris jika semua kolom kosong
            if (
                empty($kd_kegstat) &&
                empty($jenis_survei) &&
                empty($jenis_kegstat) &&
                empty($nama) &&
                empty($satuan) &&
                empty($harga) &&
                empty($beban)
            ) {
                continue;
            }

            // Skip jika kd_kegstat kosong
            if (empty($kd_kegstat)) {
                $log_error[] = "Baris $i: Kolom kd_kegstat kosong.";
                continue;
            }

            // Cek duplikat berdasarkan kd_kegstat
            $where = ['kd_kegstat' => $kd_kegstat];
            $cek = $this->M_kegstat->get_harga($where)->num_rows();
            $data_row = [
                'kd_kegstat' => $kd_kegstat,
                'jenis_survei' => $jenis_survei,
                'jenis_kegstat' => $jenis_kegstat,
                'nama' => $nama,
                'satuan' => $satuan,
                'harga' => $harga,
                'beban' => $beban
            ];

            if ($cek > 0) {
                // Jika duplikat, update data
                $data_update[] = [
                    'where' => $where,
                    'data' => $data_row
                ];
            } else {
                // Data baru, insert
                $data_insert[] = $data_row;
            }
        }

        // Batch insert jika ada data baru
        if (!empty($data_insert)) {
            $this->M_kegstat->batch_insert($data_insert);
        }

        // Batch update jika ada data duplikat
        if (!empty($data_update)) {
            foreach ($data_update as $upd) {
                $this->M_kegstat->update_data($upd['where'], $upd['data']);
            }
        }
        // Clear cache dan build cache ulang
        $this->output->delete_cache(); // hapus semua cache
        // Build cache ulang untuk halaman kontrak (akses sekali agar cache terbuat)
        $this->load->driver('cache');
        $this->cache->file->clean(); // bersihkan cache file jika pakai file cache
        // Buat file log error jika ada error
        if (!empty($log_error)) {
            $log_content = "Log Error Import Kegiatan Statistik\nTanggal: " . date("Y-m-d H:i:s") . "\n\n";
            $log_content .= implode("\n", $log_error);

            $filename = FCPATH . 'uploads/log_error.txt';
            file_put_contents($filename, $log_content);

            $this->session->set_flashdata('log_error', base_url('uploads/log_error.txt'));
            $this->session->set_flashdata('warning', 'Import selesai, beberapa baris gagal. Silakan download log error.');
        } else {
            $this->session->set_flashdata('success', 'Import data kegiatan statistik berhasil.');
        }
        redirect(base_url('./kegstat'));
    }
    function importmitra()
    {
        set_time_limit(0);

        $inputFileName = $_FILES['import_mitra']['tmp_name'];
        $inputTileType = IOFactory::identify($inputFileName);
        $reader = IOFactory::createReader($inputTileType);
        $spreadsheet = $reader->load($inputFileName);
        $sheet = $spreadsheet->setActiveSheetIndexByName("kegstat");
        $rows = $sheet->toArray(null, true, true, true);

        $data_insert = [];
        $data_update = [];
        $log_error = [];

        for ($i = 2; $i <= count($rows); $i++) {
            $row = $rows[$i];
            $kd_mitra = isset($row['A']) ? trim($row['A']) : '';
            $nama = isset($row['B']) ? trim($row['B']) : '';
            $alamat = isset($row['C']) ? trim($row['C']) : '';
            $no_telp = isset($row['D']) ? trim($row['D']) : '';
            $pendidikan = isset($row['E']) ? trim($row['E']) : '';
            $pekerjaan = isset($row['F']) ? trim($row['F']) : '';
            $email = isset($row['G']) ? trim($row['G']) : '';
            $tahun = isset($row['H']) ? trim($row['H']) : '';

            // Skip baris jika semua kolom kosong
            if (
                empty($kd_mitra) &&
                empty($nama) &&
                empty($alamat) &&
                empty($no_telp) &&
                empty($pendidikan) &&
                empty($pekerjaan) &&
                empty($email) &&
                empty($tahun)
            ) {
                continue;
            }

            // Skip jika kd_kegstat kosong
            if (empty($kd_mitra)) {
                $log_error[] = "Baris $i: Kolom kd_mitra kosong.";
                continue;
            }

            // Cek duplikat berdasarkan kd_kegstat
            $where = ['kd_mitra' => $kd_mitra];
            $cek = $this->M_mitra->get_harga($where)->num_rows();
            $data_row = [
                'kd_mitra' => $kd_kegstat,
                'nama' => $nama,
                'alamat' => $alamat,
                'no_telp' => $no_telp,
                'pendidikan' => $pendidikan,
                'pekerjaan' => $pekerjaan,
                'email' => $email,
                'tahun' => $tahun
            ];

            if ($cek > 0) {
                // Jika duplikat, update data
                $data_update[] = [
                    'where' => $where,
                    'data' => $data_row
                ];
            } else {
                // Data baru, insert
                $data_insert[] = $data_row;
            }
        }

        // Batch insert jika ada data baru
        if (!empty($data_insert)) {
            $this->M_kegstat->batch_insert($data_insert);
        }

        // Batch update jika ada data duplikat
        if (!empty($data_update)) {
            foreach ($data_update as $upd) {
                $this->M_kegstat->update_data($upd['where'], $upd['data']);
            }
        }
        // Clear cache dan build cache ulang
        $this->output->delete_cache(); // hapus semua cache
        // Build cache ulang untuk halaman kontrak (akses sekali agar cache terbuat)
        $this->load->driver('cache');
        $this->cache->file->clean(); // bersihkan cache file jika pakai file cache
        // Buat file log error jika ada error
        if (!empty($log_error)) {
            $log_content = "Log Error Import Kegiatan Statistik\nTanggal: " . date("Y-m-d H:i:s") . "\n\n";
            $log_content .= implode("\n", $log_error);

            $filename = FCPATH . 'uploads/log_error.txt';
            file_put_contents($filename, $log_content);

            $this->session->set_flashdata('log_error', base_url('uploads/log_error.txt'));
            $this->session->set_flashdata('warning', 'Import selesai, beberapa baris gagal. Silakan download log error.');
        } else {
            $this->session->set_flashdata('success', 'Import data kegiatan statistik berhasil.');
        }
        redirect(base_url('./kegstat'));
    }
}