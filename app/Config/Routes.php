<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


//El slash "/" representa el HOME de tu aplicación
//es decir www.miweb.com/programador

$routes->get('/', 'Home::dashboard');
$routes->get('/senati', 'Home::index'); //Primer ejemplo de navegación

//¿Cómo funciona una ruta?
//$routes->verbo('/ruta/', 'Controlador::MetodoAccion');
//Nota: Es posible crear más de una ruta para una vista

$routes->get('/programador', 'Carrera::showIngenieria');
$routes->get('/coder', 'Carrera::showIngenieria');

$routes->get('/creativo', 'Carrera::showDesign');
$routes->get('/marketing', 'Carrera::showDesign');

//Nuevas rutas para navegar desde DASHBOARD
$routes->get('/clientes','Cliente::index');//muestra la tabla con datos 
$routes->get('/clientes/registrar','Cliente::create');//Muestra solo el formulario 
$routes->post('/clientes/guardar','Cliente::registrarCliente');//enviar los datos del formulario a la tabla
$routes->get('/clientes/eliminar/(:num)','Cliente::eliminar/$1');
$routes->get('/clientes/editar/(:num)','Cliente::editar/$1'); 
$routes->post('/clientes/actualizar','Cliente::actualizar');


// nuevas rutas para neavegar desde DASHBOARD ( PROVEEDOR )
$routes->get('/proveedores','Proveedor::index');
$routes->get('/proveedor/registrar', 'Proveedor::create'); // formulario
$routes->post('/proveedor/guardar', 'Proveedor::registrarProveedor'); // guardar
$routes->get('/proveedor/eliminar/(:num)', 'Proveedor::eliminar/$1'); // eliminar


$routes->get('/productos','Producto::index');
