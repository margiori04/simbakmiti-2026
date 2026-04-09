<?php
defined('BASEPATH') or exit('No direct script access allowed');


/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/

/*$route['default_controller'] = 'Guest';
$route['login'] = 'Login';
$route['login/doLogin'] = 'Login/doLogin';
$route['login/doLogout'] = 'Login/doLogout';
//GUEST
$route['mitra'] = 'Guest/mitra';
$route['penugasan'] = 'Guest/penugasan';
$route['pegawai'] = 'Guest/pegawai';
$route['kegstat'] = 'Guest/kegstat';
//ADMIN
//mitra
$route['admin/mitra'] = 'Admin/mitra';
$route['admin/mitra/do_upload_mitra'] = 'Admin/do_upload_mitra';
$route['admin/mitra/update'] = 'Admin/updatemitra';
//user
$route['admin/user'] = 'Admin/user';
$route['admin/user/add'] = 'Admin/adduser';
$route['admin/user/update'] = 'Admin/updateuser';
$route['admin/user/status'] = 'Admin/statususer';
//penugasan
$route['admin/penugasan'] = 'Admin/penugasan';
$route['admin/kontrak'] = 'Admin/kontrak';
$route['admin/rekap'] = 'Admin/rekap';
$route['admin/kontrak/add'] = 'Admin/tambahassign';
$id_cetak = $this->uri->segment(3);
$route['admin/kontrak/cetak/' . $id_cetak] = 'Admin/cetak_kontrak';
$route['admin/kontrak/cetakbulanan'] = 'Admin/cetak_kontrak';
$route['admin/kontrak/cetaksenin'] = 'Admin/cetak_kontraksenin';
$route['admin/kontrak/cetak_kontraksbh'] = 'Admin/cetak_kontraksbh';
$route['admin/kontrak/cetak_kontraksbhcover'] = 'Admin/cetak_kontraksbhcover';
$route['admin/kontrak/cetak_kontraksbhlapangan'] = 'Admin/cetak_kontraksbhlapangan';
$route['admin/kontrak/cetak_kontraksbholah'] = 'Admin/cetak_kontraksbholah';
$route['admin/kontrak/cetak_kontraksbhcacah'] = 'Admin/cetak_kontraksbhcacah';
$route['admin/kontrak/cetak_kontraksbhriksa'] = 'Admin/cetak_kontraksbhriksa';
$route['admin/kontrak/getharga'] = 'Admin/getharga';
$route['admin/kontrak/import'] = 'Admin/importassign';
$route['admin/kontrak/del'] = 'Admin/delassign';
$route['admin/kontrak/delerror'] = 'Admin/delerror';
$route['admin/kontrak/getkegstat'] = 'Admin/getkegstat';
$route['admin/kontrak/build'] = 'Admin/build_dbkontrak';
$route['admin/kontrak/buildsbh'] = 'Admin/build_dbkontraksbh';
//kegstat
$route['admin/kegstat'] = 'Admin/kegstat';
$route['admin/kegstat/add'] = 'Admin/addkegstat';
$route['admin/kegstat/update'] = 'Admin/updatekegstat';
//matriks
$route['admin/matrik'] = 'Admin/matrik';
$route['admin/matrik/add'] = 'Admin/addmatrik';

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;*/


$route['default_controller'] = 'Admin';
$route['login'] = 'Login';
$route['login/doLogin'] = 'Login/doLogin';
$route['logout'] = 'Login/doLogout';
$route['admin/clearcache'] = 'Admin/clearcache';
$route['admin/buildcache_ajax'] = 'Admin/buildcache_ajax';
/*GUEST
$route['mitra'] = 'Guest/mitra';
$route['penugasan'] = 'Guest/penugasan';
$route['pegawai'] = 'Guest/pegawai';
$route['kegstat'] = 'Guest/kegstat';
//ADMIN*/
//js
$route['detailk'] = 'Js/detailk';
$route['getkontrak'] = 'Js/getkontrak';
$route['cekmitra'] = 'Js/cek_mitra';
$route['ceksbml'] = 'Js/cek_sbml';
$route['delete_honor'] = 'Js/delete_honor';
//mitra
$route['mitra'] = 'Admin/mitra';
$route['mitra/do_upload_mitra'] = 'Admin/do_upload_mitra';
$route['mitra/update'] = 'Admin/updatemitra';
//user
$route['user'] = 'Admin/user';
$route['user/add'] = 'Admin/adduser';
$route['user/update'] = 'Admin/updateuser';
$route['user/status'] = 'Admin/statususer';
//penugasan
$route['penugasan'] = 'Admin/penugasan';
$route['rekap'] = 'Admin/rekap';
//abk
$route['penilaian'] = 'Admin/penilaian';
$route['getmatriks'] = 'js/getmatriks';
//kontrak
$route['kontrak'] = 'Admin/kontrak';
$route['kontrak/add'] = 'Admin/tambahassign';
$id_cetak = $this->uri->segment(3);
$route['kontrak/cetak/' . $id_cetak] = 'Admin/cetak_kontrak';
$route['kontrak/cetakbulanan'] = 'Admin/cetak_kontrak';
$route['kontrak/cetakpesgel1'] = 'Admin/cetak_kontrak_pes_gel1';
$route['kontrak/cetakbastpesgel1'] = 'Admin/cetak_bast_pes_gel1';
$route['kontrak/cetakpesgel2'] = 'Admin/cetak_kontrak_pes_gel2';
$route['kontrak/cetakbastpesgel2'] = 'Admin/cetak_bast_pes_gel2';
$route['kontrak/cetakbast'] = 'Admin/cetak_bast';
$route['kontrak/bast/' . $id_cetak] = 'Admin/cetak_bast';
$route['kontrak/getharga'] = 'Admin/getharga';
$route['kontrak/import'] = 'Admin/importassign';
$route['kontrak/del'] = 'Admin/delassign';
$route['kontrak/update'] = 'Admin/update_assign';
$route['kontrak/delerror'] = 'Admin/delerror';
$route['kontrak/getkegstat'] = 'Admin/getkegstat';
$route['kontrak/build'] = 'Admin/build_dbkontrak';
$route['kontrak/buildbast'] = 'Admin/build_bast';
//kegstat
$route['kegstat'] = 'Admin/kegstat';
$route['kegstat/add'] = 'Admin/addkegstat';
$route['kegstat/update'] = 'Admin/updatekegstat';
$route['kegstat/hapus'] = 'Admin/hapuskegstat';
$route['kegstat/importkegstat'] = 'Admin/importkegstat';
//matriks
$route['matrik'] = 'Admin/matrik';
$route['matrik/add'] = 'Admin/addmatrik';

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;