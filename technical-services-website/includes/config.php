<?php
declare(strict_types=1);

/*
 * Business details. The business name and tagline were not supplied, so
 * editable professional defaults are used here.
 */
define('BUSINESS_NAME', 'Technical Services Dubai');
define('BUSINESS_TAGLINE', 'AC Installation & Precision Ducting Solutions');
define('LOGO_PATH', '/assets/images/logo.svg');
define('PHONE_PRIMARY', '+923089744891');
define('PHONE_SECONDARY', '+923236078255');
define('WHATSAPP_NUMBER', '923089744891');
define('BUSINESS_EMAIL', 'ceo.mrizwan@gmail.com');
define('BUSINESS_ADDRESS', 'Dubai, United Arab Emirates');
define('WORKING_HOURS', '9:00 AM to 5:00 PM');
define('SITE_URL', '');

$services = [
    [
        'name' => 'AC Installation',
        'description' => 'Professional air-conditioning installation for residential and commercial spaces.',
        'detail' => 'From selecting the right system to careful installation and commissioning, we focus on dependable cooling, neat workmanship and a clean handover.',
        'image' => '/assets/images/service-1.svg',
    ],
    [
        'name' => 'Ducting',
        'description' => 'Efficient ducting solutions designed to support balanced airflow.',
        'detail' => 'We provide practical ducting solutions for ventilation and air distribution, with attention to routing, fit, airflow and site requirements.',
        'image' => '/assets/images/service-2.svg',
    ],
    [
        'name' => 'PI Duct Installation',
        'description' => 'Precision PI duct installation with care at every connection.',
        'detail' => 'Our PI duct installation service is planned around the space, system requirements and a tidy installation process.',
        'image' => '/assets/images/service-3.svg',
    ],
    [
        'name' => 'GI Duct Installation',
        'description' => 'Durable GI duct installation for reliable air distribution.',
        'detail' => 'We install galvanized iron ductwork with a focus on secure joints, suitable support and a professional finish.',
        'image' => '/assets/images/service-4.svg',
    ],
];

$social_links = []; // Add verified profile URLs here when available.
