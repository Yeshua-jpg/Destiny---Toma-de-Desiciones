<?php
session_start();
header('Content-Type: application/json');

$host = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "destiny_db";

$mysqli = new mysqli($host, $dbuser, $dbpass, $dbname);
if ($mysqli->connect_errno) {
    echo json_encode(['ok'=>false,'msg'=>'DB error']);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['ok'=>false,'msg'=>'No autenticado']);
    exit;
}

$user_id = intval($_SESSION['user_id']);
$section = $_POST['section'] ?? '';
$choice = $_POST['choice'] ?? '';

// Validar sección
if (!in_array($section, ['ethics','economy','history'])) {
    echo json_encode(['ok'=>false,'msg'=>'Sección inválida']);
    exit;
}

// Mapear nombre exacto de la sección en BD
$map = [
    "ethics"  => "etica",
    "economy" => "economia",
    "history" => "historia"
];

$col = $map[$section];

// Validar buenas y malas
$good_for_section = [
    'ethics' => ['decir'],
    'economy' => ['verde'],
    'history' => ['paz']
];

$points_good = 33;
$points_bad = 15;

// 1️⃣ Verificar si este usuario YA respondió esta sección
$stmt = $mysqli->prepare("SELECT id FROM decisiones_realizadas WHERE id_usuario=? AND seccion=? LIMIT 1");
$stmt->bind_param("is", $user_id, $section);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo json_encode([
        'ok'=>false,
        'msg'=>"Ya respondiste esta sección. No puedes sumar puntos nuevamente."
    ]);
    exit;
}
$stmt->close();

// 2️⃣ Registrar su decisión en la tabla (impide repetir en el futuro)
$stmt = $mysqli->prepare("INSERT INTO decisiones_realizadas (id_usuario, seccion, elegido) VALUES (?, ?, ?)");
$stmt->bind_param("iss", $user_id, $section, $choice);
$stmt->execute();
$stmt->close();

// 3️⃣ Calcular puntos
$is_good = in_array($choice, $good_for_section[$section]);
$points = $is_good ? $points_good : $points_bad;

// 4️⃣ Obtener progreso actual
$stmt = $mysqli->prepare("SELECT id, etica, economia, historia FROM progreso WHERE id_usuario=? LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();

// 5️⃣ Sumar puntos (máximo 100)
$current = intval($row[$col]);
$new = $current + $points;
if ($new > 100) $new = 100;

// 6️⃣ Actualizar progreso
$stmt = $mysqli->prepare("UPDATE progreso SET $col=? WHERE id_usuario=?");
$stmt->bind_param("ii", $new, $user_id);
$stmt->execute();
$stmt->close();

// 7️⃣ Obtener nuevo total general
$stmt = $mysqli->prepare("SELECT etica, economia, historia FROM progreso WHERE id_usuario=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
$vals = $res->fetch_assoc();
$stmt->close();

$total_percent = intval(round(($vals['etica'] + $vals['economia'] + $vals['historia']) / 3));
$achievement = ($total_percent >= 60);

echo json_encode([
    'ok'=>true,
    'msg'=>"Decisión registrada correctamente",
    'new_value'=>$new,
    'etica'=>$vals['etica'],
    'economia'=>$vals['economia'],
    'historia'=>$vals['historia'],
    'total_percent'=>$total_percent,
    'achievement'=>$achievement,
    'points_added'=>$points
]);
