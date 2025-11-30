<?php
namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (is_file(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Improved).
// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.
$routes->setAutoRoute(true);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
/* ../test=url, Home=controller, test=function */ 

$routes->get('/', 'Home::index');

$routes->match(['get', 'post'], 'mails/sendmail', 'SendMail::sendMail');
$routes->get('/admin', 'Admin::index');
$routes->post('/admin/order-status', 'Admin::order_status');
$routes->post('/admin/order-delivery', 'Admin::order_delivery');
$routes->match(['get', 'post'], 'admin/validatelogin', 'Admin::validatelogin');
$routes->match(['get', 'post'],'/admin/(:any)', 'Admin::view/$1');

$routes->get('/admin/dashboard', 'Admin::dashboard',['filter' => 'authadminGuard']);
$routes->get('admin-notifications', 'AdminNotificationController::getNotifications');
$routes->get('user-notifications', 'AdminNotificationController::getUserNotifications');
$routes->get('mark-notification-read/(:any)', 'AdminNotificationController::markreaduser/$1');
$routes->get('admin-mark-notification-read/(:any)', 'AdminNotificationController::adminmarkreaduser/$1');

$routes->get('/', 'UserSignup::index');
$routes->get('/useraccount/register', 'UserSignup::index');
$routes->match(['get', 'post'], 'useraccount/register/continues', 'UserSignup::continues');
$routes->match(['get', 'post'], 'useraccount/register/verify-account', 'UserSignup::verifyaccount');

$routes->match(['get', 'post'], 'login/validatelogin', 'UserLogin::validatelogin');
$routes->match(['get', 'post'], 'login/loginwithotp', 'UserLogin::loginwithotp');
$routes->match(['get', 'post'], 'login/resend-otp', 'UserLogin::resendotp');
$routes->match(['get', 'post'], 'login/loginwithpassword', 'UserLogin::loginwithpassword');
$routes->match(['get', 'post'], 'login/retrievepassword', 'UserLogin::retrievepassword');


$routes->get('/useraccount/login', 'UserLogin::index');
$routes->match(['get', 'post'], 'useraccount/login/sociallogin', 'UserLogin::sociallogin');

$routes->get('/useraccount/order-history/(:any)', 'Home::single_order/$1',['filter' => 'authGuard']);
$routes->get('/useraccount/order-view/(:any)', 'Home::single_order_view/$1',['filter' => 'authGuard']);
$routes->get('/useraccount/order-invoice/(:any)', 'Home::order_invoice/$1',['filter' => 'authGuard']);
$routes->get('/useraccount/download-order-invoice/(:any)', 'Home::order_invoice_email/$1',['filter' => 'authGuard']);
$routes->get('/useraccount/(:any)', 'Home::useraccount/$1',['filter' => 'authGuard']);

$routes->match(['get', 'post'],'/achangepropic', 'Home::achangepropic');

$routes->match(['get', 'post'],'/store_locator', 'Home::store_locator');

$routes->match(['get', 'post'],'/blogs', 'Home::blogs');

$routes->get('/blog/(:any)', 'Home::blog/$1');


$routes->get('/', 'Demo::index');
$routes->get('/demo', 'Demo::index');
$routes->get('/demo/index', 'Demo::index');
$routes->get('/demo/search', 'Demo::search');
$routes->get('/demo/blogsearch', 'Demo::blogsearch');

$routes->get('/products', 'Products::index');
$routes->match(['get', 'post'], '/products/(:any)/(:any)', 'Products::single_product_view/$1/$2');
//$routes->match(['get', 'post'], '/(:any)/(:any)', 'Products::single_product_view/$1/$2/$3');
$routes->match(['get', 'post'], '/products/(:any)', 'Products::view/$1');

$routes->match(['get', 'post'], 'moreProducts/loadmoreproducts', 'Products::loadMoreProducts');
$routes->match(['get', 'post'], 'moreProducts/fetchData', 'Products::fetchData');

$routes->get('/shopping-manager', 'ShoppingManager::index');
$routes->post('/cancel-order', 'ShoppingManager::cancelled_order');
$routes->post('/place-order', 'ShoppingManager::place_order');

$routes->get('user/edit-basic-detail', 'UserProfileController::edit_basic_detail');
$routes->post('user/update-basic-detail', 'UserProfileController::update_basic_detail');
$routes->get('user/wishlist/(:any)', 'UserProfileController::wishlist/$1');

$routes->post('user/add-child-details', 'UserProfileController::child_details');
$routes->get('user/edit-child-details/(:any)', 'UserProfileController::child_detail_edit/$1');
$routes->get('user/delete-child-details/(:any)', 'UserProfileController::child_detail_delete/$1');
$routes->post('user/shipping-address', 'UserProfileController::shipping_address');
$routes->post('user/product-feedback', 'UserProfileController::rate_review_product');
$routes->post('user/order-return', 'UserProfileController::return_order');

$routes->post('user/change-password', 'UserProfileController::password_change');

$routes->get('user/edit-email', 'UserProfileController::edit_email');


$routes->post('user/send-email-otp', 'UserProfileController::send_email_otp');


$routes->get('(:any)', 'Home::view/$1');




/* help 
 REFF https://localhost/myfirstoys/about/edit/1/john/33
 1. users - the controller
 2. edit  - the function
 3. 1     - the id of user
 4. john  - the name of user
 5. 33    - the age of user
 
 $route['about/edit/(:num)/(:any)/(:num)'] = 'users/edit/$1/$2/$3;
 public function edit($id, $name, $age){
   echo $id;
 }
*/

/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
