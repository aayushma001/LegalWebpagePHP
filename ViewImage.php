<?php
include 'Includes/dbConnection.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = mysqli_query($conn, "SELECT CitizenshipImage FROM clientregister WHERE Client_id = $id");

    if ($query && mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        header("Content-Type: image/jpeg");
        echo $data['CitizenshipImage'];
        exit;
    } else {
        header("HTTP/1.0 404 Not Found");
        echo "Image not found.";
    }
} else {
    echo "No ID provided.";
}
?>