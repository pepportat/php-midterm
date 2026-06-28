<?php



use Illuminate\Http\Request;

use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Hash;

use App\Models\User;

use App\Http\Controllers\Api\TaskControllerApi;



Route::post('/login', function (Request $request) {

$request->validate([

'email' => 'required|email',

'password' => 'required',

]);



$user = User::where('email', $request->email)->first();



if (!$user || !Hash::check($request->password, $user->password)) {

return response()->json(['error' => 'Invalid credentials'], 401);

}



$token = $user->createToken('api')->plainTextToken;



return response()->json([

'success' => true,

'token' => $token,

'user' => $user,

]);

});



Route::middleware('auth:sanctum')->group(function () {


Route::get('/user', function (Request $request) {

return response()->json([

'success' => true,

'data' => $request->user(),

]);

});



// Task API endpoints

Route::get('/tasks', [TaskControllerApi::class, 'index']);

Route::get('/tasks/{task}', [TaskControllerApi::class, 'show']);

Route::post('/tasks', [TaskControllerApi::class, 'store']);

Route::put('/tasks/{task}', [TaskControllerApi::class, 'update']);

Route::delete('/tasks/{task}', [TaskControllerApi::class, 'destroy']);

Route::patch('/tasks/{task}/toggle', [TaskControllerApi::class, 'toggle']);

});