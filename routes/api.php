<?php

use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProdutoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
    Route::middleware('auth:sanctum')->group(function(){
    Route::apiResource('produtos', ProdutoController::class);
    Route::apiResource('pedidos', PedidoController::class);

});
Route::post('login',function(Request $request){
    $credencial = $request->validate([
        'email'=>'required|email',
        'password'=>'required'

    ]);
    if(!Auth::attempt($credencial)){
        return response()->json(['msg'=>'credencial invalida'], 401);

    }
    $user = Auth::user();
    $token = $user->createToken('api token')->plainTextToken;
    return response()->json(['token'=>$token], 200);
});


Route::get('teste', function(){
     return 'Ola';
});