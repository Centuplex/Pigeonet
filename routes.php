<?php

ini_set('display_errors', 0);




require_once("router.php");

function subdomain($domain){
  
    $URL = $domain;
      
    // Split string into array
    $arr = explode('.', $URL);
      
    // Get the first element of array
    $subdomain = $arr[0];
      
    return $subdomain;
}


if("about" == subdomain($_SERVER['SERVER_NAME'])){
    get('/', 'about/index');
}

if("faq" == subdomain($_SERVER['SERVER_NAME'])){
    get('/', 'faq/index');
}



get('/logout', 'pigeonet/api/do_logout');


post('/api/do_register', 'pigeonet/api/do_register');

post('/api/do_login', 'pigeonet/api/do_login');


get("/terms", 'pigeonet/views/terms');




post('/api/check_notification', 'pigeonet/api/check_notification');



get('/follow/$username', 'pigeonet/api/follow');
post('/follow/$username', 'pigeonet/api/follow');

get('/unfollow/$username', 'pigeonet/api/unfollow');
post('/unfollow/$username', 'pigeonet/api/unfollow');


/////////////////////////////////////////

get('/', 'pigeonet/views/index');
post('/', 'pigeonet/views/index');

get('/otp', 'pigeonet/views/otp');
post('/otp', 'pigeonet/views/otp');



get('/search', 'pigeonet/views/search');
post('/search', 'pigeonet/views/search');

get('/notifications', 'pigeonet/views/notifications');
post('/notifications', 'pigeonet/views/notifications');

get('/settings', 'pigeonet/views/settings');
post('/settings', 'pigeonet/views/settings');

/////////////////////////////////////////



get('/discovery', 'pigeonet/views/discovery');

get('/board', 'pigeonet/views/board');
post('/board', 'pigeonet/views/board');

get('/reset', 'pigeonet/views/reset');
post('/reset', 'pigeonet/views/reset');

get('/comments/$post_id', 'pigeonet/views/comments');
post('/comments/$post_id', 'pigeonet/views/comments');

/////////////////////////////////////////

get('/login', 'pigeonet/views/login');
post('/login', 'pigeonet/views/login');

get('/register', 'pigeonet/views/register');
post('/register', 'pigeonet/views/register');

get('/recover', 'pigeonet/views/recover');
post('/recover', 'pigeonet/views/recover');


/////////////////////////////////////////ù



get('/splash/$option', "pigeonet/style/splash");

get('/$username', 'pigeonet/views/profile');



any('/404', '404');



?>