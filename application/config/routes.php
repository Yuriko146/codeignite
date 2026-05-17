<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'Vehiculos';
$route['404_override']       = '';
$route['translate_uri_dashes'] = FALSE;

// Rutas CRUD vehiculos
$route['vehiculos']              = 'Vehiculos/index';
$route['vehiculos/crear']        = 'Vehiculos/crear';
$route['vehiculos/guardar']      = 'Vehiculos/guardar';
$route['vehiculos/editar/(:num)']   = 'Vehiculos/editar/$1';
$route['vehiculos/actualizar/(:num)'] = 'Vehiculos/actualizar/$1';
$route['vehiculos/eliminar/(:num)']  = 'Vehiculos/eliminar/$1';
