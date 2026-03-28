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

//$routes->get('/programador', 'Carrera::showIngenieria');
//$routes->get('/coder', 'Carrera::showIngenieria');
//$routes->get('/creativo', 'Carrera::showDesign');
//$routes->get('/marketing', 'Carrera::showDesign');

//Nuevas rutas para navegar desde DASHBOARD
$routes->get('/clientes','Cliente::index'); //Muestra la tabla con datos
$routes->get('/clientes/registrar', 'Cliente::create'); //Muestra solo el formulario
$routes->post('/clientes/guardar','Cliente::registrarCliente'); //Envía los datos del form a la tabla DB
$routes->get('/clientes/eliminar/(:num)', 'Cliente::eliminar/$1');
$routes->get('/clientes/buscar/(:num)', 'Cliente::buscar/$1'); //Antes de actualizar, tenemos que buscar
$routes->post('/clientes/actualizar', 'Cliente::actualizar'); //Después de buscar, actualizamos los datos

// PROVEEDOR CRUD
$routes->get('/proveedores','Proveedor::index');
$routes->get('/proveedor/registrar','Proveedor::create');
$routes->post('/proveedor/guardar','Proveedor::registrarProveedor');
$routes->get('/proveedor/eliminar/(:num)','Proveedor::eliminar/$1');
$routes->get('/proveedor/editar/(:num)','Proveedor::editar/$1');
$routes->post('/proveedor/actualizar','Proveedor::actualizar');







$routes->get('/vehiculos', 'Vehiculo::index');

//BD > Modelo > Controlador > Ruta > JS > HTML
$routes->get('/vehiculos/listar', 'Vehiculo::getVehiculos');
$routes->post('/vehiculos/registrar','Vehiculo::registrarVehiculo');

$routes->get('/marcas/listar', 'Marca::getMarcas');




// Vista principal
$routes->get('/proveedoresSin', 'ProveedoresSin::index');

// Para AJAX
$routes->get('/proveedoresSin/listar', 'ProveedoresSin::getProveedoresSin');
$routes->post('/proveedoresSin/registrar', 'ProveedoresSin::registrarProveedorSin');
$routes->post('/proveedoresSin/actualizar', 'ProveedoresSin::actualizar');
$routes->post('/proveedoresSin/eliminar', 'ProveedoresSin::eliminar');