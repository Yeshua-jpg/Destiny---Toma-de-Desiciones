<?php
session_start();
header('Content-Type: application/json');

$mysqli = new mysqli("localhost", "root", "", "destiny_db");

if (!$mysqli || $mysqli->connect_errno) {
    echo json_encode(["error" => true]);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error"=>true, "msg"=>"No autenticado"]);
    exit;
}

$user_id = $_SESSION['user_id'];
$seccion = $_GET['seccion'] ?? "";

$map = [
    "ethics" => "etica",
    "economy" => "economia",
    "history" => "historia"
];

if (!isset($map[$seccion])) {
    echo json_encode(["error"=>true]);
    exit;
}

$col = $map[$seccion];

// Verificar si ya respondió
$q1 = $mysqli->prepare("SELECT id FROM decisiones_realizadas WHERE id_usuario=? AND seccion=? LIMIT 1");
$q1->bind_param("is", $user_id, $seccion);
$q1->execute();
$q1->store_result();

$respondido = $q1->num_rows > 0;
$q1->close();

// Consultar puntos actuales
$q2 = $mysqli->prepare("SELECT $col FROM progreso WHERE id_usuario=?");
$q2->bind_param("i", $user_id);
$q2->execute();
$res = $q2->get_result();
$row = $res->fetch_assoc();
$puntos = intval($row[$col] ?? 0);
$q2->close();

echo json_encode([
    "respondido" => $respondido,
    "puntos" => $puntos
]);
