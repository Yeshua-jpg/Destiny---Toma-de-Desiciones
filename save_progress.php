<?php
// save_progress.php - guarda decisiones de usuarios autenticados
session_start();
header('Content-Type: application/json');
if(!isset($_SESSION['user_id'])){
  echo json_encode(['success'=>false,'message'=>'No autenticado']); exit;
}
$input = json_decode(file_get_contents('php://input'), true);
$scenario = $input['scenario'] ?? '';
$choice = $input['choice'] ?? '';
$impact = intval($input['impact'] ?? 0);
$user_id = intval($_SESSION['user_id']);
try{
  $pdo = new PDO('mysql:host=localhost;dbname=myfuture_db;charset=utf8mb4','dbuser','dbpass', [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
  $stmt = $pdo->prepare('INSERT INTO decisiones (user_id, escenario, decision, puntaje) VALUES (?,?,?,?)');
  $stmt->execute([$user_id, $scenario, $choice, $impact]);
  // actualizar puntaje acumulado en tabla usuarios
  $stmt = $pdo->prepare('UPDATE usuarios SET score = score + ?, updated_at = NOW() WHERE id = ?');
  $stmt->execute([$impact, $user_id]);
  echo json_encode(['success'=>true]);
}catch(Exception $e){
  echo json_encode(['success'=>false,'message'=>'Error al guardar: '.$e->getMessage()]);
}
?>