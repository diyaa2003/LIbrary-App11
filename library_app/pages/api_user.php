<?php
require_once '../config.php';
require_once '../includes/Database.php';

header('Content-Type: application/json');

$id = $_GET['id'] ?? 0;
$db = Database::getInstance()->getConnection();

$stmt = $db->prepare("SELECT * FROM Utilisateur WHERE utilisateur_id = :id");
$stmt->execute([':id' => $id]);
echo json_encode($stmt->fetch());
