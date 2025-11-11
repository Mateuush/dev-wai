<?php

require_once 'controllers/auth.controller.php';
require_once 'controllers/images.controller.php';

$endpoints = [];

$endpoints['GET']['/login'] = [AuthController::class, 'loginPage'];
$endpoints['GET']['/register'] = [AuthController::class, 'registerPage'];
$endpoints['GET']['/logout'] = [AuthController::class, 'logout'];
$endpoints['GET']['/'] = [ImagesController::class, 'galleryPage'];
$endpoints['GET']['/search'] = [ImagesController::class, 'searchPage'];
$endpoints['GET']['/search-api'] = [ImagesController::class, 'searchAPI'];
$endpoints['GET']['/upload'] = [ImagesController::class, 'uploadPage'];
$endpoints['POST']['/upload'] = [ImagesController::class, 'uploadAction'];
$endpoints['POST']['/login'] = [AuthController::class, 'loginAction'];
$endpoints['POST']['/register'] = [AuthController::class, 'registerAction'];
$endpoints['GET']['/selected-images'] = [ImagesController::class, 'selectedImagesPage'];