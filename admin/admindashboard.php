<?php

include '../config.php';


// query the database

$query = "SELECT * FROM users";


// execute the query

$result = mysqli_query($conn, $query);


if (!$result) {

    die("Query failed: " . mysqli_error($conn));

}


// fetch all users

$users = mysqli_fetch_all(
    $result,
    MYSQLI_ASSOC
);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Admin Dashboard</title>


    <style>

        .user-card {

            border: 1px solid black;

            width: 550px;

            padding: 20px;

            margin-bottom: 20px;

            background-color: gray;

            color: white;

        }

    </style>

</head>

<body>


<h1>Admin Dashboard</h1>


<?php

$display = array_map(
    function ($x) {

        return "

        <div class='user-card'>

            <p>
                <b>USERNAME :</b>
                " . htmlspecialchars($x['username']) . "
            </p>

            <p>
                <b>EMAIL :</b>
                " . htmlspecialchars($x['email']) . "
            </p>

            <p>
                <b>PHONE NUMBER :</b>
                " . htmlspecialchars($x['phone']) . "
            </p>

            <p>
                <b>ADDRESS :</b>
                " . htmlspecialchars($x['address']) . "
            </p>

            <p>
                <b>GENDER :</b>
                " . htmlspecialchars($x['gender']) . "
            </p>

            <p>
                <b>ROLE :</b>
                " . htmlspecialchars($x['role']) . "
            </p>


            <a href='edit_user.php?id=" . $x['id'] . "'>
                <button>Edit</button>
            </a>


            <a href='delete_user.php?id=" . $x['id'] . "'>
                <button>Delete</button>
            </a>

        </div>

        ";

    },
    $users
);


echo implode("", $display);

?>


<br>

<a href="../logout.php">
    Logout
</a>


</body>

</html>