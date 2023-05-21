<?php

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


use App\Models\Cart;
use App\Http\Controllers\WEB\Admin\PaymentController;
use App\Models\Setting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => [
        'localeSessionRedirect',
        'localizationRedirect',
        'localeViewPath'
    ]
], function () {
   
    Route::get('/contact-us','WEB\Site\HomeController@contact')->name('contact');
    Route::post('/contact-us-store','WEB\Site\HomeController@contactUs')->name('contactUs');
    Route::get('/privacy', 'WEB\Site\HomeController@privacy')->name('privacy');
    Route::get('/policy', 'WEB\Site\HomeController@policy')->name('policy');
    Route::get('/terms', 'WEB\Site\HomeController@terms')->name('terms');
    Route::get('/about', 'WEB\Site\HomeController@about')->name('about');
    Route::get('/category/products/{id}', 'WEB\Site\HomeController@categoryProducts')->name('category.products');
    Route::get('/category/all-products/{id}', 'WEB\Site\HomeController@allCategoryProducts')->name('all.products');
    Route::get('/home', 'WEB\Site\HomeController@index')->name('home');
Route::post('coupon-apply','WEB\Site\OrderController@CouponApply')->name('applycoupon');
Route::post('increase/promo_codes/{promo_code}', 'WEB\Site\PromoCodesController@updateUses')->name('update.usetimes');

Route::get('/coupon-calculation','WEB\Site\OrderController@CouponCalculation' );
Route::get('/product/detail/{id}', 'WEB\Site\ProductController@ProductDetails')->name('product.details');
   // Route::get('/checkPayment/{order_id}', 'API\v1\CartController@checkPayment')->name('checkPayment');
    Route::get('/mycheckout','WEB\Site\CheckoutController@showCheckout')->name('mycheckout');
    Route::post('/checkout/store','WEB\Site\OrderController@CheckoutStore')->name('checkout.store');
    //Route::post('/store/order','WEB\Site\OrderController@PlaceOrder')->name('order.store');
    Route::post('/cart/data/store', 'WEB\Site\CartController@storeCart')->name('cart.store');
    Route::post('/cart/data/store/product', 'WEB\Site\CartController@AddCartDetails');
    Route ::get('/product/detail/{id}', 'WEB\Site\ProductController@ProductDetails')->name('product.details');
    Route::get('/get/total' , 'WEB\Site\OrderController@getTotal');
    Route::get('/get/total' , 'WEB\Site\CartController@getTotal');
    Route::get('/city/{id}' , 'WEB\Site\OrderController@getCity');
    Route::post('/address/{address}' , 'WEB\Site\OrderController@postAddressCity')->name('address_city');
    Route::get('/sizes/{color_id}/{product_id}', 'WEB\Site\ProductController@getsizes')->name('get.sizes');
   Route::get('/mycart' , 'WEB\Site\CartController@MyCart')->name('mycart');
   Route::get('/total' , 'WEB\Site\CartController@total');
    Route::delete('/cart-remove/{id}' , 'WEB\Site\CartController@CartRemove');
    Route::post('/update-quantity' , 'WEB\Site\CartController@updateQuantity');
    Route::post('/cart-increment/{id}' , 'WEB\Site\CartController@CartIncrement');
    Route::post('/cart-decrement/{id}' , 'WEB\Site\CartController@CartDecrement');
    Route::get('/myorder' , 'WEB\Site\OrderController@showOrders')->name('myorders');
    Route::get('/order/details/{id}','WEB\Site\OrderController@orderDetails')->name('orderdetails');
    Route::get('forgot/password', 'Auth\ForgotPasswordController@forgotPasswordForm')->name('forgotPasswordForm');
    Route::post('sendResetLinkEmail', 'Auth\ForgotPasswordController@sendResetLinkEmail')->name('sendResetLinkEmail');
    Route::post('password/email', 'Auth\ForgotPasswordController@sendResetLinkEmail')->name('password.email');
    Route::post('password/reset', 'Auth\ResetPasswordController@reset')->name('password.new');
    Route::get('password/reset/{token}', 'Auth\ResetPasswordController@showResetForm')->name('password.reset');

    Route::group(['middleware' => ['auth']], function () {
       // Route::get('/mycart' , 'WEB\Site\CartController@MyCart')->name('mycart');
       
        Route::patch('/users/account/edit/{id}', 'WEB\Site\UsersController@update')->name('users.edit_account');
        Route::get('/users/account/edit/{id}', 'WEB\Site\UsersController@edit')->name('users.edit');
        Route::get('/changeMyPassword', 'WEB\Site\UsersController@changeMyPassword')->name('users.changeMyPassword');
        Route::post('/updateMyPassword', 'WEB\Site\UsersController@updateMyPassword')->name('users.updateMyPassword');
    
    
    
    
  

});
Route::get('/addresses', 'WEB\Site\AddressController@index')->name('addresses');
    Route::post('/addresses/store', 'WEB\Site\AddressController@store')->name('addresses.store');
    Route::get('/addresses/create', 'WEB\Site\AddressController@create')->name('addresses.create');
    Route::get('/adresses/{id}/edit', 'WEB\Site\AddressController@edit')->name('addresses.edit');
    Route::patch('/addresses/{id}', 'WEB\Site\AddressController@update')->name('addresses.update');
    Route::delete('/delete/address/{id}', 'WEB\Site\AddressController@destroy')->name('addresses.destroy');
    
    Route::get('/search-product' , 'WEB\Site\ProductController@SearchProduct')->name('search'); 
    
   
    Route::group(['prefix' => 'user'], function () {
        Route::get('/', function () {
            return route('/login');
        });
        Route::get('/login', 'Auth\LoginController@showSign')->name('showSign');
        Route::get('/register', 'Auth\RegisterController@showRegister')->name('showRegister');
        Route::post('/register', 'Auth\RegisterController@store')->name('users.store');
        Route::post('/login', 'Auth\LoginController@login')->name('users.login');
        Route::get('/logout', 'Auth\LoginController@logout')->name('user.logout');
    });
    
    //ADMIN AUTH ///
    Route::group(['prefix' => 'admin'], function () {
        Route::get('/', function () {
            return route('/login');
        });


        Route::get('/login', 'AdminAuth\LoginController@showLoginForm')->name('admin.login.form');
        Route::post('/login', 'AdminAuth\LoginController@login')->name('admin.login');
        Route::get('/logout', 'AdminAuth\LoginController@logout')->name('admin.logout');
    });


    Route::group(['middleware' => ['web', 'admin'], 'prefix' => 'admin', 'as' => 'admin.',], function () {
        Route::get('/', function () {
            return redirect('/admin/home');
        });
        Route::post('/changeStatus/{model}', 'WEB\Admin\HomeController@changeStatus');

        Route::get('home', 'WEB\Admin\HomeController@index')->name('admin.home');

        Route::get('/admins/{id}/edit', 'WEB\Admin\AdminController@edit')->name('admins.edit');
        Route::patch('/admins/{id}', 'WEB\Admin\AdminController@update')->name('users.update');
        Route::get('/admins/{id}/edit_password', 'WEB\Admin\AdminController@edit_password')->name('admins.edit_password');
        Route::post('/admins/{id}/edit_password', 'WEB\Admin\AdminController@update_password')->name('admins.edit_password');


        Route::get('/admins', 'WEB\Admin\AdminController@index')->name('admins.all');
        Route::post('/admins/changeStatus', 'WEB\Admin\AdminController@changeStatus')->name('admin_changeStatus');
        Route::delete('admins/{id}', 'WEB\Admin\AdminController@destroy')->name('admins.destroy');
        Route::post('/admins', 'WEB\Admin\AdminController@store')->name('admins.store');
        Route::get('/admins/create', 'WEB\Admin\AdminController@create')->name('admins.create');
        Route::get('/editMyProfile', 'WEB\Admin\AdminController@editMyProfile')->name('admins.editMyProfile');
        Route::post('/updateProfile', 'WEB\Admin\AdminController@updateProfile')->name('admins.updateProfile');
        Route::get('/changeMyPassword', 'WEB\Admin\AdminController@changeMyPassword')->name('admins.changeMyPassword');
        Route::post('/updateMyPassword', 'WEB\Admin\AdminController@updateMyPassword')->name('admins.updateMyPassword');
        
        Route::resource('/categories', 'WEB\Admin\CategoryController');
        Route::resource('/product_offers', 'WEB\Admin\ProductOfferController');


        Route::resource('/cities', 'WEB\Admin\CityController');
        Route::resource('/promo_codes', 'WEB\Admin\PromoCodesController');
       

        Route::get('getNewOrdersCount/orders','WEB\Admin\OrderController@getNewOrdersCount');
       // Route::get('invoice/orders/{id}','WEB\Admin\OrderController@invoice')->name('invoice');
      //  Route::get('refund/orders/{id}','WEB\Admin\OrderController@refund');
        Route::get('changeOrdersCount/orders','WEB\Admin\OrderController@changeOrdersCount');
        Route::get('/orders/changeStatus/{id}/{status}', 'WEB\Admin\OrderController@changeStatus')->name('changeOrderStatus');
       // Route::get('/report/orders', 'WEB\Admin\OrderController@report')->name('ordersReport');
        Route::get('/pdfOrders', 'WEB\Admin\OrderController@pdfOrders');
        Route::get('/export/excel/orders', 'WEB\Admin\OrderController@OrdersExportForAdmin');
        
        Route::resource('/orders', 'WEB\Admin\OrderController');
        Route::resource('/notifications', 'WEB\Admin\NotificationsController');

        Route::resource('/sizes', 'WEB\Admin\SizeController');
        Route::resource('/brands', 'WEB\Admin\BrandController');
        Route::resource('/colors', 'WEB\Admin\ColorController');
        Route::resource('/countries', 'WEB\Admin\CountryController');
        Route::resource('/products', 'WEB\Admin\ProductController');
       


        Route::get('settings', 'WEB\Admin\SettingController@index')->name('settings.all');
        Route::post('settings', 'WEB\Admin\SettingController@update')->name('settings.update');

        Route::get('system_maintenance', 'WEB\Admin\SettingController@system_maintenance')->name('system.maintenance');
        Route::post('system_maintenance', 'WEB\Admin\SettingController@update_system_maintenance')->name('update.system.maintenance');


        Route::resource('/pages', 'WEB\Admin\PagesController');
        Route::resource('/payments','WEB\Admin\PaymentsController');

        Route::resource('/roles', 'WEB\Admin\RolesController');
        Route::resource('/notifications', 'WEB\Admin\NotificationsController');

        Route::get('logs', 'WEB\Admin\LogController@index');


    });

});

