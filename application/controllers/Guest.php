<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Guest extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->helper('url', 'form');
		$this->load->database('simakmas_2023');
		$this->load->model('M_mitra');
		$this->load->model('M_pegawai');
		$this->load->model('M_matrik');
		$this->load->model('M_user');
		$this->load->model('M_error');
		$this->load->model('M_kegstat');
		$this->load->model('M_kontrak');
	}

	public function index()
	{
		if ($this->session->userdata('user_logged') == TRUE) {
			redirect(base_url('admin'));
		} else {
			$data['title'] = "Dashboard";
			$this->load->view('./dashboard', $data);
		}
	}
	//load view penugasan
	public function penugasan()
	{
		$data['title'] = "Analisa Penugasan Mitra";
		$data['vw_mitra'] = $this->M_mitra->get_mitra();
		$this->load->view('./pages/penugasan', $data);
	}
}
