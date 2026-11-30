<?php
declare(strict_types=1);
require_once __DIR__.'/../Core/Security.php';
require_once __DIR__.'/../Core/Database.php';
final class AuthController {
 private PDO $db;
 public function __construct(array $config){$this->db=Database::connection($config['db']);}
 public function csrf(): never { Security::json(['csrf'=>Security::csrfToken()]); }
 public function login(): never {
  Security::startSession();
  if(!Security::verifyCsrf()) Security::json(['error'=>'Jeton CSRF invalide'],419);
  $data=json_decode(file_get_contents('php://input'),true) ?: [];
  $email=strtolower(trim((string)($data['email']??'')));
  $password=(string)($data['password']??'');
  if(!filter_var($email,FILTER_VALIDATE_EMAIL)||$password==='') Security::json(['error'=>'Identifiants invalides'],422);
  $ip=$_SERVER['REMOTE_ADDR']??'unknown';
  $st=$this->db->prepare('SELECT COUNT(*) FROM cccz_v02_login_attempts WHERE email=? AND attempted_at >= (NOW()-INTERVAL 15 MINUTE)');
  $st->execute([$email]);
  if((int)$st->fetchColumn()>=8) Security::json(['error'=>'Trop de tentatives. Réessayez dans 15 minutes.'],429);
  $st=$this->db->prepare('SELECT u.id,u.full_name,u.email,u.password_hash,u.active,s.name AS service,r.code AS role,r.label AS role_label FROM cccz_v02_users u LEFT JOIN cccz_v02_services s ON s.id=u.service_id JOIN cccz_v02_roles r ON r.id=u.role_id WHERE u.email=? LIMIT 1');
  $st->execute([$email]); $user=$st->fetch();
  $this->db->prepare('INSERT INTO cccz_v02_login_attempts(email,ip_address) VALUES(?,?)')->execute([$email,$ip]);
  if(!$user||!$user['active']||!password_verify($password,$user['password_hash'])) Security::json(['error'=>'Identifiants invalides'],401);
  session_regenerate_id(true);
  $_SESSION['user']=['id'=>(int)$user['id'],'name'=>$user['full_name'],'email'=>$user['email'],'service'=>$user['service'],'role'=>$user['role'],'role_label'=>$user['role_label']];
  $this->db->prepare('UPDATE cccz_v02_users SET last_login_at=NOW() WHERE id=?')->execute([$user['id']]);
  $this->audit((int)$user['id'],'auth.login','user',(string)$user['id']);
  Security::json(['user'=>$_SESSION['user'],'csrf'=>Security::csrfToken()]);
 }
 public function me(): never {Security::json(['user'=>Security::requireLogin(),'csrf'=>Security::csrfToken()]);}
 public function logout(): never {
  Security::startSession();
  if(!Security::verifyCsrf()) Security::json(['error'=>'Jeton CSRF invalide'],419);
  $user=$_SESSION['user']??null;
  if($user)$this->audit((int)$user['id'],'auth.logout','user',(string)$user['id']);
  $_SESSION=[];
  if(ini_get('session.use_cookies')){$p=session_get_cookie_params();setcookie(session_name(),'',time()-42000,$p['path'],$p['domain']??'',(bool)$p['secure'], (bool)$p['httponly']);}
  session_destroy();
  Security::json(['ok'=>true]);
 }
 private function audit(?int $uid,string $action,string $entity, string $entityId): void {
  $st=$this->db->prepare('INSERT INTO cccz_v02_audit_log(user_id,action,entity_type,entity_id,ip_address) VALUES(?,?,?,?,?)');
  $st->execute([$uid,$action,$entity,$entityId,$_SERVER['REMOTE_ADDR']??null]);
 }
}
