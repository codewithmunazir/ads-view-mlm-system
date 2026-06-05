<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'home/sign_in';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
// $route[''] = 'Home';
$route['about-us'] = 'Home/about';
$route['service-details'] = 'Home/service_detials';
$route['contact'] = 'Home/contact';
$route['services'] = 'Home/services';
$route['gallery'] = 'Home/gallery';
$route['blog-details'] = 'Home/blog_details';
$route['forgot-password']='Home/forget_password';
$route['signin'] = 'Home/sign_in';
$route['user-logout']='Home/user_logout';
$route['godirect/(:any)/(:any)']="Home/directLogin/$1/$2";
$route['signup/(:any)'] = 'Home/sign_up/$1';
/////////////////////////////////////////////////////////////------- users controller 
$route['dashboard']='User/index';
$route['profile']="User/profile";
$route['change-password']="User/change_pwd";
$route['change-txn-password']="User/change_Txnpwd";
$route['update-bank']="User/update_bankDetails";
$route['update-usdt']="User/update_usdt";
$route['myrefrral']="User/getdirect";
$route['my-team']="User/getlevel";
$route['top-up']="User/mytopup";
// $route['top_up/(:any)']="User/mytop_uppop_up/$1";
$route['top-up-history']="User/mytop_history";
$route['funds-request']="User/my_fund_request";
$route['fund_transfer_active']="User/fundsTransfer_usrs";
$route['fund-request-history']="User/fundrequest_history";
$route['fund-transfer-recieve-details']="User/transfer_receive_fund";
$route['statement']="User/all_statement";

$route['withdrawal']="User/withdrawal";
$route['withdrawal-request']="User/withdrawal_request";
$route['widthrawal-history']="User/my_withdrawl_history";
 $route['delemail/(:any)'] = 'User/hide_mail/$1';
$route['mail/(:any)'] = "User/mail_page/$1";
$route['support-inbox'] = "User/supportInbox";
$route['support-outbox'] = "User/supportOutbox";
$route['support-email'] = "User/supportEmail";
$route['video-ads']="User/myvideos";
$route['ads-income']="User/show_add_income";
$route['ads-level-income']="User/show_adds_level_income";
$route['income-statement']="user/myincome";
$route['royalty-income']="User/royalty_income";
$route['reward-income']="user/reward_income";
$route['nominee']="user/nominee_detisl";
$route['fastest-reward-income']="User/fastest_month_income";

