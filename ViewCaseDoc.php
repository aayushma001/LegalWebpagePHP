<?php
include 'Includes/dbConnection.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT file_name, file_data FROM case_documents WHERE doc_id = $id";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Determine content type based on file extension
        $ext = pathinfo($row['file_name'], PATHINFO_EXTENSION);
        $mime = 'application/octet-stream';

        if ($ext === 'pdf') {
            $mime = 'application/pdf';
        } elseif ($ext === 'doc') {
            $mime = 'application/msword';
        } elseif ($ext === 'docx') {
            $mime = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
        }

        header("Content-Type: $mime");
        echo $row['file_data'];
        exit;
    } else {
        echo "Document not found.";
    }
} else {
    echo "No document ID provided.";
}
?>