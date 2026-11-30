<?php
declare(strict_types=1);
final class Security {
 public static function startSession(): void {
  if(session_status()===PHP_SESSION_ACTIVE) return;
  session_name('CZOOSESSID');
  session_set_cookie_params([
   'httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off',
   'samesite'=>'Lax','path'=>'/'
  ]);
  session_start();
 }
 public static function csrfToken(): string {
  self::startSession();
  if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32));
  return $_SESSION['csrf'];
 }
 public static function verifyCsrf(): bool {
  self::startSession();
  $token=$_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf'] ?? '');
  return is_string($token) && hash_equals($_SESSION['csrf'] ?? '',$token);
 }
 public static function json(array $data,int $status=200): never {
  http_response_code($status);
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode($data,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
  exit;
 }
 public static function requireLogin(): array {
  self::startSession();
  if(empty($_SESSION['user'])) self::json(['error'=>'Authentification requise'],401);
  return $_SESSION['user'];
 }
}
