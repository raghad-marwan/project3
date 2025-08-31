 <?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Profiles\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('/project3')->name('project3.')->group(function () {

    Route::prefix('/profiles')->name('profiles.')->controller(ProfileController::Class)->group(function () {
        Route::get('/','index')->name('index');
         Route::get('/edit/{id}','edit')->name('edit');
         Route::post('/update','update')->name('update');
       
    });

});
