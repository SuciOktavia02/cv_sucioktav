<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'CvController::index');
$routes->get('/pendidikan-detail', 'CvController::pendidikanDetail');
$routes->get('/pengalaman-detail', 'CvController::pengalamanDetail');
$routes->get('keahlian-detail', 'CvController::keahlianDetail');



