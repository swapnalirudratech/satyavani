<?php

include '../config/conn.php';

$id = $_POST['id'];

$sql = "DELETE FROM gallery WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    echo "Record deleted successfully";
} else {
    echo "Error deleting record: " . $conn->error;
}

