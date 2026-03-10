<?php
// config/constants.php

define('SITE_NAME', 'Nezha Motors');

define('BASE_URL', 'http://localhost/car-sales/public/');  
// change this when hosting

define('UPLOAD_CAR_PATH', __DIR__ . '/../uploads/cars/');
define('UPLOAD_SUBMISSION_PATH', __DIR__ . '/../uploads/submissions/');

// Booking lock days
define('BOOKING_DAYS', 3);

// Roles
define('ROLE_USER', 'user');
define('ROLE_ADMIN', 'admin');