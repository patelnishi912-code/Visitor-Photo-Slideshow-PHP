<?php
declare(strict_types=1);
define('DB_HOST','127.0.0.1'); define('DB_NAME','visitor_slideshow');
define('DB_USER','root'); define('DB_PASS','');
define('APP_NAME','Moments Wall'); define('MAX_UPLOAD_BYTES',5*1024*1024);
define('MAX_PHOTOS_PER_UPLOAD',10); define('SLIDESHOW_DEFAULT_SECONDS',8);
date_default_timezone_set('Asia/Kolkata');
if(session_status()!==PHP_SESSION_ACTIVE) session_start();
