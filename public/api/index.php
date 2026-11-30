<?php
declare(strict_types=1);
$config=require __DIR__.'/../../src/Config/config.php';
require_once __DIR__.'/../../src/Controllers/AuthController.php';
$auth=new AuthController($config);
$path=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH) ?: '';
if (str_ends_with($path, '/index.php')) $path=(string)($_GET['route']??'');
$path=preg_replace('#^/api/?#','',$path);
$method=$_SERVER['REQUEST_METHOD'];
if($path==='health' && $method==='GET') require __DIR__.'/health.php';
elseif($path==='v02/auth/csrf' && $method==='GET') $auth->csrf();
elseif($path==='v02/auth/login' && $method==='POST') $auth->login();
elseif($path==='v02/auth/me' && $method==='GET') $auth->me();
elseif($path==='v02/auth/logout' && $method==='POST') $auth->logout();
else {http_response_code(404);header('Content-Type: application/json');echo json_encode(['error'=>'Route API inconnue']);}
