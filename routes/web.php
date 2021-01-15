<?php
Route::get('/', 'EmployeeController@index');
Route::get('login', 'EmployeeController@login');
Route::get('register', 'EmployeeController@register');

/***:- Admin section -:***/
Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {

    Route::group(['middleware' => 'auth:admin'], function () {
        Route::get('/', 'AdminMasterController@dashboardRediect');

        Route::get('dashboard', 'AdminMasterController@adminDashboard')->name('dashboard');
        Route::match(['get', 'post'], 'profile', 'AdminMasterController@adminProfile')->name('adminProfile');

        Route::resource('content-manager', 'ContentManagerController');
    });

    Route::get('/', 'AdminMasterController@loginRedirect');

    Route::match(['get', 'post'], 'admin-register', 'AdminMasterController@adminRegister');

    Route::match(['get', 'post'], 'login', 'AdminMasterController@adminLogin')
        ->name('adminLogin')
        ->middleware('guest:admin');


    Route::match(['get', 'post'], 'change-password', 'AdminMasterController@adminChangePassword')
        ->name('adminChangePassword');

    Route::match(['get', 'post'], 'password-reset-link', 'AdminMasterController@adminPasswordResetLink')->name('adminPasswordResetLink');

    Route::match(['get', 'post'], 'forget-password', 'AdminMasterController@adminForgetPassword')->name('adminForgetPassword');

    // adminForgetPasswordChanged
    Route::get('admin-logout', 'AdminMasterController@adminLogout')->name('adminLogout');
});



use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;


Route::get('/create_user', function () {

    // $user = \App\User::create([
    //     'first_name' => 'kailash',
    //     'last_name' => 'shaw',
    //     'email' => 'kailash@yopmail.com',
    //     'password' => bcrypt(123456),
    //     'status' => 1
    // ]);


    // $role = Role::create(['name' => 'recuiter']);

    // $user->assignRole(1);


    // Auth::loginUsingId(1);
    $credentials = ['email' => 'kailash@yopmail.com', 'password' => '123456'];
    // Auth::attempt($credentials);
    Auth::guard('admin')->attempt($credentials);
    // $users = \App\User::role('recruiter')->get();

    if (Auth::guard('admin')->check()) {

        return redirect()->route('rr');
        // dd('logged in', Auth::user()->hasRole('recruiter'), Auth::check());
        // The user is logged in...
    } else {
        dd('create-user');
    }
});

Route::get('/recruiter', function () {


    $users =  Auth::user()->hasRole('recruiter');
    dd('recruiter-user', $users);
})->name('rr')->middleware('role:recruiter');

// Route::group(['middleware' => ['role:recruiter']], function () {
//     Route::get('/recruiter', function () {


//         $users =  Auth::user();
//         dd('recruiter-user', $users);
//     });
// });

Route::group(['middleware' => ['role:employee']], function () {
    Route::get('/employee', function () {


        $users =  Auth::user();
        dd('employee-user', $users);
    });
});
