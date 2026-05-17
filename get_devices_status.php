<?php
require "config_db.php";
$conn = get_db();

$res = $conn->query("
SELECT 
  salles.numero_salle,
  serrures.last_seen,
  TIMESTAMPDIFF(SECOND, serrures.last_seen, NOW()) as diff_sec
FROM serrures
JOIN salles ON serrures.salle_id = salles.id
");

$data = [];

while($row = $res->fetch_assoc()){

    if($row['diff_sec'] > 300){ // 5 minutes
        $row['status'] = 'offline';
    } else {
        $row['status'] = 'online';
    }

    $data[] = $row;
}

echo json_encode($data);
?>