<?php
include 'db.php';

$lot = $_POST['lot'];
$r1  = $_POST['r1'];
$r2  = $_POST['r2'];
$r3  = $_POST['r3'];
$total = $_POST['total'];

$sql = "INSERT INTO results (lot_number, round1, round2, round3, total) 
        VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE round1=?, round2=?, round3=?, total=?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iiiiiiiii", $lot, $r1, $r2, $r3, $total, $r1, $r2, $r3, $total);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "error";
}
?>
        