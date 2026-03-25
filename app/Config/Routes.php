<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/tampilandepan', 'Home::halamandepan');
$routes->get('/propinsi', 'Home::propinsi');

$routes->get('/jurusan', 'ControllerJurusan::index');
$routes->post('/simpanjurusan', 'ControllerJurusan::simpandata');
$routes->post('/updatedatajurusan', 'ControllerJurusan::updatedata');
$routes->post('/hapusdatajurusan', 'ControllerJurusan::hapusdata');

$routes->get('/prodi', 'ControllerProdi::index');
$routes->get('/simpanprodi', 'ControllerProdi::simpandata');

$routes->get('/biodata', 'MahasiswaController::index');
$routes->get('/kirimdata', 'MahasiswaController::savebiodata');

$routes->get('/biodatamahasiswa', 'MahasiswaController::biodata');
$routes->post('/simpanbiodata', 'MahasiswaController::simpanbiodata');

$routes->get('/register', 'LoginController::index');
$routes->post('/cekdata', 'LoginController::cekdata');
