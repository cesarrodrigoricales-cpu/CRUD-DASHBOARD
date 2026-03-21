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


// PROVEEDOR CRUD
$routes->get('/proveedores','Proveedor::index');
$routes->get('/proveedor/registrar','Proveedor::create');
$routes->post('/proveedor/guardar','Proveedor::registrarProveedor');
$routes->get('/proveedor/eliminar/(:num)','Proveedor::eliminar/$1');
$routes->get('/proveedor/editar/(:num)','Proveedor::editar/$1');
$routes->post('/proveedor/actualizar','Proveedor::actualizar');


// PRODUCTO CRUD
$routes->get('/productos',                  'Producto::index');
$routes->get('/productos/registrar',         'Producto::create');
$routes->post('/productos/guardar',          'Producto::registrarProducto');
$routes->get('/productos/eliminar/(:num)',   'Producto::eliminar/$1');
$routes->get('/productos/editar/(:num)',     'Producto::editar/$1');
$routes->post('/productos/actualizar',       'Producto::actualizar');