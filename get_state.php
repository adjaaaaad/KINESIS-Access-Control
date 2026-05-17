<?php
require "config_db.php";

$conn = get_db();

if ($conn->connect_error) {
    die("Erreur connexion DB");
}


// 🔹 CAS 1 : récupérer TOUTES les salles (dashboard)
if(isset($_GET['all'])){

    $sql = "SELECT salles.numero_salle, serrures.etat
    FROM serrures
    JOIN salles ON serrures.salle_id = salles.id";

    $res = $conn->query($sql);

    $data = [];

    while($row = $res->fetch_assoc()){
        $data[] = $row;
    }

    echo json_encode($data);
    $conn->close();
    exit;
}

// 🔹 CAS 2 : récupérer UNE salle
if(isset($_GET['numero'])){

    $numero = $_GET['numero'];

    $sql = "SELECT serrures.etat
    FROM serrures
    JOIN salles ON serrures.salle_id = salles.id
    WHERE salles.numero_salle = '$numero'";

    $res = $conn->query($sql);

    if($res->num_rows > 0){

        $row = $res->fetch_assoc();

        echo json_encode([
            "success" => true,
            "etat" => $row['etat']
        ]);

    } else {

        echo json_encode([
            "success" => false,
            "message" => "Salle inexistante"
        ]);

    }

    $conn->close();
    exit;
}

// 🔹 CAS ERREUR
echo json_encode([
    "success" => false,
    "message" => "Paramètre manquant"
]);

$conn->close();
?>