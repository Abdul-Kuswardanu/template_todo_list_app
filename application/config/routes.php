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
|	https://codeigniter.com/userguide3/general/routing.html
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
$route['default_controller'] = 'todo';

// Todo Routes
$route['todo'] = 'todo/index';
$route['todo/create'] = 'todo/create';
$route['todo/store'] = 'todo/store';
$route['todo/edit/(:num)'] = 'todo/edit/$1';
$route['todo/update/(:num)'] = 'todo/update/$1';
$route['todo/toggle/(:num)'] = 'todo/toggle_status/$1';
$route['todo/mark_done'] = 'todo/mark_done';
$route['todo/delete/(:num)'] = 'todo/delete/$1';
$route['todo/filter/(:any)'] = 'todo/filter/$1';
$route['todo/completed'] = 'todo/completed';
$route['todo/categories'] = 'todo/categories';
$route['todo/category/create'] = 'todo/category_create';
$route['todo/category/store'] = 'todo/category_store';
$route['todo/category/edit/(:num)'] = 'todo/category_edit/$1';
$route['todo/category/update/(:num)'] = 'todo/category_update/$1';
$route['todo/category/delete/(:num)'] = 'todo/category_delete/$1';

// Admin Routes
$route['admin'] = 'admin/index';

// Admin Users Routes
$route['admin/users/create'] = 'admin/create';
$route['admin/users/store'] = 'admin/store';
$route['admin/users/edit/(:num)'] = 'admin/edit/$1';
$route['admin/users/update/(:num)'] = 'admin/update/$1';
$route['admin/users/delete/(:num)'] = 'admin/delete/$1';
$route['admin/users'] = 'admin/users';

// Admin Profile Routes
$route['admin/profile/update'] = 'admin/profile_update';
$route['admin/profile/change_password'] = 'admin/change_password';

// Admin Pengaturan Routes
$route['admin/pengaturan/save'] = 'admin/pengaturan_save';

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
