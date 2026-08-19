<?php

include '../config.php';


if (!isset($_GET['id'])) {

    die("User ID is missing");

}


$id = intval($_GET['id']);


$query = "DELETE FROM users WHERE id = ?";


$stmt = mysqli_prepare(
    $conn,
    $query
);


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);


if (mysqli_stmt_execute($stmt)) {

    mysqli_stmt_close($stmt);

    header(
        "Location: admindashboard.php"
    );

    exit;

} else {

    echo "Delete failed: " .
         mysqli_stmt_error($stmt);

}

?>