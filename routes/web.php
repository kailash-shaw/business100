<?php
Route::get('/', 'HomeController@index');
Route::match(['get', 'post'], 'login', 'LoginController@login')->name('login');
Route::match(['get', 'post'], 'register', 'LoginController@register')->name('register');

Route::get('login/{provider}', 'SocialController@redirect');
Route::get('login/{provider}/callback', 'SocialController@Callback');

Route::get('logout', 'LoginController@logout')->name('logout');

Route::get('blog-list', 'HomeController@blogList');
Route::get('blog-detail/{id}', 'HomeController@blogDetail')->name('blogDetail');
Route::post('blog-comment-post/{blog_id}', 'HomeController@blogCommentPost')->name('blogCommentPost');

Route::get('job-list', 'HomeController@jobList');
Route::get('job-detail/{id}', 'HomeController@jobDetail');
Route::get('contact', 'HomeController@contactUs');
Route::post('contact-post', 'HomeController@contactPost')->name('contactPost');

Route::get('user-interface', 'HomeController@userInterface')->name('userInterface');

Route::get('user-dashboard', 'HomeController@userDashboard')->name('userDashboard');
Route::get('user-profile', 'HomeController@userProfile')->name('userProfile');


/***:- Admin section -:***/
Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {

    Route::group(['middleware' => 'auth:admin'], function () {
        Route::get('/', 'AdminMasterController@dashboardRediect');

        Route::get('dashboard', 'AdminMasterController@adminDashboard')->name('dashboard');
        Route::match(['get', 'post'], 'profile', 'AdminMasterController@adminProfile')->name('adminProfile');

        Route::resource('content-manager', 'ContentManagerController');

        Route::resource('skill', 'SkillController');
        Route::resource('keyword', 'KeywordController');

        Route::resource('category', 'CategoryController');
        Route::resource('tag', 'TagController');
        Route::resource('blog', 'BlogController');
        Route::resource('job', 'JobController');

        Route::resource('faq', 'FaqController');

        Route::resource('contact', 'ContactController');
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

    Route::get('admin-logout', 'AdminMasterController@adminLogout')->name('adminLogout');
});


/***:- Freelancer section -:***/
Route::group(['prefix' => 'freelancer', 'as' => 'freelancer.'], function () {
    Route::group(['middleware' => 'role:freelancer'], function () {
        Route::get('/', 'FreelancerController@index');

        Route::get('dashboard', 'FreelancerController@dashboard')->name('dashboard');
        Route::get('setting', 'FreelancerController@setting')->name('setting');
    });
});


/***:- Employer section -:***/
Route::group(['prefix' => 'employer', 'as' => 'employer.'], function () {
    Route::group(['middleware' => 'role:employer'], function () {
        Route::get('/', 'EmployerController@index');
        Route::get('dashboard', 'EmployerController@dashboard')->name('dashboard');
        Route::get('setting', 'EmployerController@setting')->name('setting');
    });
});




Route::get('mail_testing', function () {
    $msg = "First line of text\nSecond line of text";
    $msg = wordwrap($msg, 70);
    //mail("testing55@yopmail.com", "My subject", $msg);
    $mail_testing = \Illuminate\Support\Facades\Mail::raw('This is mail testing', function ($m) {
        $m->from('karmickphp61@gmail.com', 'testing_to');
        $m->to('b100@yopmail.com', 'testing_from');
    });
    pr(111);
});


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
