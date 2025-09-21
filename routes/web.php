<?php
use App\Http\Controllers\{DepartmentController, PositionController, EmployeeController};
use Illuminate\Support\Facades\Route;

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

Route::get('/', fn() => redirect()->route('employees.index'));
Route::resources([
'departments' => DepartmentController::class,
'positions' => PositionController::class,
'employees' => EmployeeController::class,
]);
