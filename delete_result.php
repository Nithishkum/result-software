<?php
include 'db.php';

$lot = $_POST['lot'];

$sql = "DELETE FROM results WHERE lot_number=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $lot);

if ($stmt->execute()) {
    echo "deleted";
} else {
    echo "error";
}
?>
