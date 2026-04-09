<?php

class Login extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("M_user");
        $this->load->library(array('session', 'form_validation'));
        $this->load->helper('login');
        if ($this->session->userdata('database') == NULL) {
        } else {
            $database = $this->session->userdata('database');
            $this->load->database($database);
        }
    }

    public function index()
    {
        $this->load->view('./login.php');
    }

    public function doLogin()
    {
        //$username = $this->uri->segment(4);
        $database = "simakmas_2025";
        $this->load->database($database);
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $year = $this->input->post('database');


        // cari user berdasarkan username
        $where = array(
            'username' => $username,
            'status' => '1'
        );
        // jika user terdaftar
        if($this->M_user->cek_user($where)->num_rows()=='1'){
            $data=$this->M_user->cek_user($where)->row();
            // periksa password-nya
            if(hash_verified($password, $data->password)){ 
                // jika password benar dan dia admin
                $data_login = array(
                    'user_logged' => TRUE,
                    'nama' => $data->nama,
                    'jabatan' => $data->jabatan,
                    'role' => $data->role,
                    'database' => $database,
                    'tahun' => $year
                );
                $this->session->set_userdata($data_login);
                return redirect('./');
            }else{
                $this->session->set_flashdata('error', 'Password salah, silahkan cek kembali!');
                return redirect('./Login');
            }
        }else{
            $this->session->set_flashdata('error','Username tidak terdaftar,silahkan hubungi admin!');
            return redirect('./Login');
        }
    }

    public function isNotLogin()
    {
        return $this->session->userdata('user_logged') === null;
    }

    public function doLogout()
    {
        $this->session->set_flashdata('success', 'Anda telah berhasil logout.');
        $this->session->sess_destroy();
        redirect("https://simbakmiti.ketut.web.id");
    }
}