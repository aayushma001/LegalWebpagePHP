<?php
include 'Includes/dbConnection.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "DELETE FROM case_documents WHERE doc_id = $id";
    $result = mysqli_query($conn, $query);

    if ($result) {
        header("Location: AdminDocument.php");
        exit;
    } else {
        echo "Failed to delete document.";
    }
} else {
    echo "No document ID provided.";
}
?>