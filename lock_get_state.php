<?php
/**
 * lock_get_state.php
 * Retourne l'état des serrures (JSON).
 * ?all=1          → toutes les salles (admin)
 * ?numero=X       → une salle précise
 */

require "auth_middleware.php";
require "config_db.php";
api_require_auth();

header('Content-Type: application/json');

$conn = get_db();

// Toutes les salles
if (isset($_GET['all'])) {
    $sql = "SELECT salles.id as salle_id, salles.numero_salle, serrures.etat
            FROM serrures
            JOIN salles ON serrures.salle_id = salles.id
            ORDER BY salles.numero_salle ASC";
    $res  = $conn->query($sql);
    $data = [];
    while ($row = $res->fetch_assoc()) {
        $data[] = $row;
    }
    $conn->close();
    echo json_encode($data);
    exit;
}

// Une salle précise
if (isset($_GET['numero'])) {
    $numero = (int)$_GET['numero'];
    $stmt   = $conn->prepare(
        "SELECT serrures.etat FROM serrures
         JOIN salles ON serrures.salle_id = salles.id
         WHERE salles.numero_salle = ?"
    );
    $stmt->bind_param('i', $numero);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode(['success' => true, 'etat' => $row['etat']]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Salle introuvable']);
    }
    $stmt->close();
    $conn->close();
    exit;
}

echo json_encode(['success' => false, 'message' => 'Paramètre manquant']);
$conn->close();
