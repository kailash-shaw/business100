<?php
Route::get('/', 'HomeController@index');


Route::group(['middleware' => ['guest']], function () {
    Route::match(['get', 'post'], 'login', 'LoginController@login')->name('login');
    Route::match(['get', 'post'], 'register', 'LoginController@register')->name('register');
});



Route::get('login/{provider}', 'SocialController@redirect');
Route::get('login/{provider}/callback', 'SocialController@Callback');

Route::post('social-role-assignr', 'SocialController@socialRoleAssign')->name('socialRoleAssign');

Route::get('logout', 'LoginController@logout')->name('logout');

Route::get('blog', 'HomeController@blogList');
Route::get('blog-detail/{id}', 'HomeController@blogDetail')->name('blogDetail');



Route::get('jobs', 'HomeController@jobList')->name('jobList');
Route::get('job-detail/{id}', 'HomeController@jobDetail');




Route::group(['middleware' => ['role:seeker|role:employer']], function () {

    Route::post('apply-job/{id}', 'HomeController@applyJob')->name('applyJob');

    Route::get('remove-my-job/{id}', 'HomeController@removeMyJob');

    Route::get('bookmark-add-remove/{id}', 'BookmarkController@show');

    Route::get('add-to-cart/{id}', 'CartController@show');
    Route::get('cart-list', 'CartController@index');



    Route::get('payment-confirmation', 'PaymentController@create')->name('paymentConfirmation');

    Route::get('payment-order', 'PaymentController@store');


    Route::post('blog-comment-post/{blog_id}', 'HomeController@blogCommentPost')->name('blogCommentPost');
});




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



/***:- SeekerController section -:***/
Route::group(['prefix' => 'seeker', 'as' => 'seeker.'], function () {
    Route::group(['middleware' => 'role:seeker'], function () {
        Route::get('/', 'SeekerController@index');

        Route::get('dashboard', 'SeekerController@dashboard')->name('dashboard');

        Route::match(['get', 'post'], 'my-jobs', 'SeekerController@myJobs')->name('myJobs');

        Route::match(['get', 'post'], 'profile-setting', 'SeekerController@profileSetting')->name('profileSetting');
        Route::match(['get', 'post'], 'account-setting', 'SeekerController@accountSetting')->name('accountSetting');

        Route::get('delete-attachment/{id}', 'SeekerController@deleteAttachment')->name('deleteAttachment');

        Route::get('bookmark-jobs-list', 'BookmarkController@index')->name('bookmarkJobsList');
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
