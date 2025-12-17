<?php

use App\Http\Controllers\ConsultaCarteraController;
use App\Http\Controllers\ConsultarJhonHController;
use Illuminate\Support\Facades\Route;
use App\Mail\WelcomeMailable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
//use App\Http\Controllers\InventarioController;
use App\Http\Controllers\Login\LoginController;
use App\Http\Controllers\Login\LoginRolController;
use App\Http\Controllers\Web\InicioController;
use App\Http\Controllers\Web\BodegaController;
use App\Http\Controllers\Web\BodegaConfiguracionController;
use App\Http\Controllers\Web\UsuarioController;
use App\Http\Controllers\Web\RolController;
use App\Http\Controllers\Web\InventarioDunaController;
use App\Http\Controllers\Web\InventarioTerceroController;
use App\Http\Controllers\Web\RetiroInventarioController;
use App\Http\Controllers\Web\MovimientoController;
use App\Http\Controllers\Web\ExistenciasController;
use App\Http\Controllers\Web\ClientesController;
use App\Http\Controllers\ImportacionesController;

//RICHARD
use App\Http\Controllers\Tercero\TerceroController;
use App\Http\Controllers\web\ConsultasComercialController;

//BRYAN
use App\Http\Controllers\ConsultasGeneralesController;
use App\Http\Controllers\ConsultasEdwardController;
use App\Http\Controllers\ConsultasRecibosController;
use App\Http\Controllers\ConsultasHarolController;
use App\Http\Controllers\ConsultasBrendaController;
use App\Http\Controllers\ConsultasIvanController;
use App\Http\Controllers\ConsultasJulianController;
use App\Http\Controllers\UpdateMarianaController;
use App\Http\Controllers\ConsultaLogisticaController;
use App\Http\Controllers\ConsultasSusanController;
use App\Http\Controllers\DevolucionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*Auth::routes(['verify' => true]);
Route::get('/', [App\Http\Controllers\Web\HomeController::class, 'index'])->name('web.index');

Route::get('/prueba', [App\Http\Controllers\Web\HomeController::class, 'prueba'])->name('prueba');


Route::get('/bemvindos', function(){
    $email = new WelcomeMailable;
    Mail::to('noreply@galpha.co')->send($email);
});
*/



Route::get('/indexConsultaReabastecimiento', [ConsultaLogisticaController::class, 'index'])->name('indexConsultaReabastecimiento.index');
Route::get('/reabastecimiento', [ConsultaLogisticaController::class, 'indexReabastecimiento'])->name('reabastecimiento.index');
Route::post('/reabastecimiento', [ConsultaLogisticaController::class, 'store'])->name('reabastecimiento.store');
Route::put('/reabastecimiento/{id}', [ConsultaLogisticaController::class, 'update'])->name('reabastecimiento.update');

Route::get('/', [App\Http\Controllers\Login\LoginController::class, 'index'])->name('login.index');
//Route::get('/login', [App\Http\Controllers\Login\LoginController::class, 'index'])->name('login.index');
Route::resource('login', LoginController::class);
Route::resource('loginrol', LoginRolController::class);
Route::get('cerrarsesion', [LoginController::class, 'cerrarsesion'])->name('cerrarsesion');


Route::resource('inicio', InicioController::class)->middleware('loginJson');
//bodegas
Route::resource('bodegas', BodegaController::class)->middleware('loginJson');
Route::post('obtenerbodegas', [BodegaController::class, 'obtenerbodegas'])->middleware('loginJson');
Route::resource('bodegaconfiguracion', BodegaConfiguracionController::class)->middleware('loginJson');
Route::post('obtenerbodegaconfiguracion', [BodegaConfiguracionController::class, 'obtenerbodegaconfiguracion'])->middleware('loginJson');
Route::post('pasarbodegaproduccion', [BodegaConfiguracionController::class, 'pasarbodegaproduccion'])->middleware('loginJson');

//finbodegas

//inventario duna 
Route::resource('inventarioduna', InventarioDunaController::class)->middleware('loginJson');
Route::post('sincronizarproductos', [InventarioDunaController::class, 'sincronizarproductos'])->middleware('loginJson');
Route::post('cargarbodegainventarioduna', [InventarioDunaController::class, 'cargarbodegainventarioduna'])->middleware('loginJson');
Route::post('cargarinventarioduna', [InventarioDunaController::class, 'cargarinventarioduna'])->middleware('loginJson');
//fin inventario duna



//inventario tercero 

Route::resource('inventarioterceros', InventarioTerceroController::class)->middleware('loginJson');
Route::post('sincronizarproductostercero', [InventarioTerceroController::class, 'sincronizarproductostercero'])->middleware('loginJson');
//fin inventario tercero

//retiro inventario

Route::resource('retiroinventario', RetiroInventarioController::class)->middleware('loginJson');
Route::post('cargarretiroinventario', [RetiroInventarioController::class, 'cargarretiroinventario'])->middleware('loginJson');

//fin retiro inventario

//movimientos inventario 
Route::resource('movimientos', MovimientoController::class)->middleware('loginJson');

//fin movimientosinventario

//existencias inventario 
Route::resource('existencias', ExistenciasController::class)->middleware('loginJson');

//fin existencias inventario


//clientes
Route::resource('clientes', ClientesController::class)->middleware('loginJson');
Route::post('obtenerclientes', [ClientesController::class, 'obtenerclientes'])->middleware('loginJson');
//fin clientes



Route::resource('roles', RolController::class)->middleware('loginJson');
Route::resource('usuarios', UsuarioController::class)->middleware('loginJson');


//Route::get('login', [App\Http\Controllers\InventarioController::class, 'index'])->name('login.index');

//INVENTARIO
/*Route::get('inventario', [App\Http\Controllers\InventarioController::class, 'index'])->name('inventario');
Route::get('agregarExistencia/{idProducto}', [App\Http\Controllers\InventarioController::class, 'agregarExistencia'])->name('agregarExistencia');

Route::get('agregarProductoNuevo', [App\Http\Controllers\InventarioController::class, 'agregarProductoNuevo'])->name('agregarProductoNuevo');
Route::get('listarExistencias', [App\Http\Controllers\InventarioController::class, 'listarExistencias'])->name('listarExistencias');
Route::get('detalleExistencias/{idProducto}', [App\Http\Controllers\InventarioController::class, 'detalleExistencias'])->name('detalleExistencias');
Route::get('crearExistencia', [App\Http\Controllers\InventarioController::class, 'crearExistencia'])->name('crearExistencia');
Route::get('irCrearExistencia', [App\Http\Controllers\InventarioController::class, 'irCrearExistencia'])->name('irCrearExistencia');
Route::get('listarExistencia', [App\Http\Controllers\InventarioController::class, 'listarExistencia'])->name('listarExistencia');*/

//PRODUCTOS
/*Route::get('listarProductos', [App\Http\Controllers\Inventario\ProductoController::class, 'listarProductos'])->name('listarProductos');*/


//TERCEROS
Route::get('listarTerceros', [TerceroController::class, 'listarTerceros'])->middleware('loginJson');

Route::get('eliminarTerceros/{nit}', [TerceroController::class, 'eliminarTerceros'])->middleware('loginJson');

Route::get('actualizarTerceros/{nit}/{razonSocial}/{formaPago}/{listaPrecios}', [TerceroController::class, 'actualizarTerceros'])->middleware('loginJson');

Route::get('updateTerceros', [TerceroController::class, 'updateTerceros'])->middleware('loginJson');

Route::get('listarClientes', [TerceroController::class, 'listarClientes'])->middleware('loginJson');

Route::get('listarClientesUpdate/{id_cliente}', [TerceroController::class, 'listarClientesUpdate'])->middleware('loginJson');
Route::post('clientesUpdate', [TerceroController::class, 'clientesUpdate'])->middleware('loginJson');


//VENTAS Y PRESUPESTO

Route::get('informeVentas', [ConsultasComercialController::class, 'informeVentas'])->middleware('loginJson');


//CONSULTAS GENERALES
//EDWARD
// Route::get('consultaDevoluciones', [ConsultasGeneralesController::class, 'consultaDevoluciones'])->middleware('loginJson');

// Route::get('consultaFacturaDevoluciones', [ConsultasEdwardController::class, 'consultaFacturaDevoluciones'])->middleware('loginJson');

// Route::get('indexConsultaDevoluciones', [ConsultasEdwardController::class, 'indexConsultaDevoluciones'])->middleware('loginJson');

//JULIAN
Route::get('indexMovimientoInventario', [ConsultasJulianController::class, 'indexMovimientoInventario'])->middleware('loginJson');
Route::get('movimientoInventario', [ConsultasJulianController::class, 'movimientoInventario'])->middleware('loginJson');

//HAROL
//Route::get('indexConsultaInventarios', [ConsultasHarolController::class, 'indexConsultaInventarios'])->middleware('loginJson');

Route::get('consultaInventarioProductos', [ConsultasHarolController::class, 'consultaInventarioProductos'])->middleware('loginJson');;

Route::get('indexConsultaInventarioProductos', [ConsultasHarolController::class, 'indexConsultaInventarios'])->middleware('loginJson');

//SUSAN
Route::get('consultaInfoClientes', [ConsultasSusanController::class, 'consultaInfoClientes'])->middleware('loginJson');
Route::get('indexConsultaClientes', [ConsultasSusanController::class, 'indexConsultaClientes'])->middleware('loginJson');
Route::get('exportarExcel', [ConsultasSusanController::class, 'exportarExcel'])->name('exportarExcel')->middleware('loginJson');


//MARIANA
Route::get('/indexUpdateEstadoPedido', [UpdateMarianaController::class, 'indexUpdateEstadoPedido'])->name('indexUpdateEstadoPedido');
Route::post('/indexUpdateEstadoPedido', [UpdateMarianaController::class, 'indexUpdateEstadoPedido'])->name('indexUpdateEstadoPedido');


//BRENDA
Route::get('consultaArticulos', [ConsultasBrendaController::class, 'consultaArticulos'])->middleware('loginJson');
Route::get('indexConsultaArticulos', [ConsultasBrendaController::class, 'indexConsultaInventarios'])->middleware('loginJson');

//RECIBOS
Route::get('indexRecibos', [ConsultasRecibosController::class, 'indexRecibos'])->middleware('loginJson');
Route::get('indexRecibos', [ConsultasRecibosController::class, 'indexRecibos'])->middleware('loginJson');
Route::get('consultaRecibos', [ConsultasRecibosController::class, 'consultaRecibos'])->middleware('loginJson');

//CARTERA
Route::get('indexConsultaCartera', [ConsultaCarteraController::class, 'indexConsultaCartera'])->middleware('loginJson')->name('indexConsultaCartera');
Route::get('verLista4', [ConsultaCarteraController::class, 'verLista4'])->middleware('loginJson')->name('verLista4');
Route::get('/ver-detalles-pedido/{idPedido}', [ConsultaCarteraController::class, 'verDetallesPedido'])->name('verDetallesPedido');

//PRUEBA DEVOLUCIONES
//Route::get('/guardar', [DevolucionController::class, 'CrearDevolucion'])->name('guardar-devolucion');
// Ruta para mostrar el formulario
Route::get('/crear', [DevolucionController::class, 'mostrarFormulario'])->name('crear-devolucion');

// Ruta para procesar los datos del formulario y guardarlos en la base de datos
Route::post('/guardar-devolucion', [DevolucionController::class, 'guardarDevolucion'])->name('guardar-devolucion');
Route::get('/exportar-devoluciones-excel', [DevolucionController::class, 'exportarDevolucionesExcel']);
Route::get('/consultar-articulo', [DevolucionController::class, 'consultarArticulo'])->name('consultar-articulo');



Route::get('/upload', [DevolucionController::class, 'showUploadForm'])->name('upload');
Route::post('/import', [DevolucionController::class, 'importExcel'])->name('import');
Route::post('/store', [DevolucionController::class, 'store'])->name('store');

//Iván
Route::get('indexConsultaFacturaCliente', [ConsultasIvanController::class, 'indexConsultaClientePorFactura'])->middleware('loginJson');
Route::get('consultaClientePorFactura', [ConsultasIvanController::class, 'consultaClientePorFactura'])->middleware('loginJson');
Route::get('indexConsultaPdcCliente', [ConsultasIvanController::class, 'indexConsultaClientePorPdc'])->middleware('loginJson');
Route::get('consultaClientePorPdc', [ConsultasIvanController::class, 'consultaClientePorPdc'])->middleware('loginJson');;

//H
Route::get('indexConsultaArticulo', [ConsultarJhonHController::class, 'indexConsultaArticulo'])->middleware('loginJson');
Route::get('consultaArticulo', [ConsultarJhonHController::class, 'consultaArticulo'])->middleware('loginJson');
Route::get('/exportarArticulo', [ConsultarJhonHController::class, 'exportarArticulo'])->name('exportar.articulo');
Route::get('/indexConsultaImportaciones', [ImportacionesController::class, 'indexConsultaImportaciones']);
Route::get('resultadoImportaciones', [ImportacionesController::class, 'consultaImportaciones']);
