<?php

$host = "mysql-kinesis.alwaysdata.net";
$dbname = "kinesis_bd";
$user = "kinesis";
$pass = "gpr-32026";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Erreur connexion DB");
}

header("Content-Type: application/json");

// 🔹 Récupération données
$uid = strtoupper($_GET['uid'] ?? '');
$numero = $_GET['numero'] ?? '';

// 🔹 Vérification UID
$sqlUser = "SELECT id FROM users WHERE rfid_uid = '$uid'";
$resUser = $conn->query($sqlUser);

if($resUser->num_rows == 0){
    echo json_encode([
        "success"=>false,
        "message"=>"Badge inconnu"
    ]);
    exit;
}

$user = $resUser->fetch_assoc();
$user_id = $user['id'];

// 🔹 Vérification salle
$sqlSalle = "SELECT id FROM salles WHERE numero_salle = '$numero'";
$resSalle = $conn->query($sqlSalle);

if($resSalle->num_rows == 0){
    echo json_encode([
        "success"=>false,
        "message"=>"Salle inexistante"
    ]);
    exit;
}

$salle = $resSalle->fetch_assoc();
$salle_id = $salle['id'];

// 🔹 Vérification accès
$sqlAccess = "SELECT * FROM access
WHERE user_id = '$user_id'
AND salle_id = '$salle_id'";

$resAccess = $conn->query($sqlAccess);

if($resAccess->num_rows == 0){
    echo json_encode([
        "success"=>false,
        "message"=>"Accès refusé"
    ]);
    exit;
}

// 🔹 Récupérer état actuel
$sqlEtat = "SELECT etat FROM serrures WHERE salle_id = $salle_id";
$resEtat = $conn->query($sqlEtat);
$rowEtat = $resEtat->fetch_assoc();

$etat = $rowEtat['etat'];

// 🔄 Toggle (ouvrir/fermer)
$newEtat = ($etat == 1) ? 0 : 1;

// 🔹 Mise à jour
$conn->query("UPDATE serrures SET etat = $newEtat WHERE salle_id = $salle_id");

// 🔹 Log
$action = ($newEtat == 1) ? "ouverte (RFID)" : "fermee (RFID)";

$conn->query("INSERT INTO logs (user_id, salle_id, action)
VALUES ('$user_id', '$salle_id', '$action')");

// 🔹 Réponse
echo json_encode([
    "success"=>true,
    "etat"=>$newEtat,
    "message"=>"Action effectuée"
]);

$conn->close();
?>