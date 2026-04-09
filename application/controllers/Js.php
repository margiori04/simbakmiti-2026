<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Js extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->helper('url', 'form');
		$this->load->model('M_mitra');
		$this->load->model('M_bast');
		$this->load->model('M_pegawai');
		$this->load->model('M_user');
		$this->load->model('M_error');
		$this->load->model('M_kegstat');
		$this->load->model('M_kontrak');
		if ($this->session->userdata('database') == NULL) {
		} else {
			$database = $this->session->userdata('database');
			$this->load->database($database);
		}
	}

	//load view penugasan
	public function detailk()
	{
		$this->load->view('./js/detailkontrak');
	}
	public function delete_honor()
	{
		$this->load->view('./js/delete_honor');
	}
	public function getkontrak()
	{
		$this->load->view('./js/getkontrak');
	}
	public function getmatriks()
	{
		$this->load->view('./js/getmatriks');
	}
	public function cek_mitra()
	{
		$this->load->view('./js/cek_sensus');
	}
	public function cek_sbml()
	{
		$this->load->view('./js/cek_sbml');
	}
}
