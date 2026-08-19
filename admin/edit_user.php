<?php

include '../config.php';


// GET USER ID

if (!isset($_GET['id'])) {

    die("User ID is missing");

}


$id = intval($_GET['id']);


// GET USER DETAILS

$query = "SELECT * FROM users WHERE id = ?";


$stmt = mysqli_prepare(
    $conn,
    $query
);


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);


mysqli_stmt_execute($stmt);


$result = mysqli_stmt_get_result($stmt);


$user = mysqli_fetch_assoc($result);


mysqli_stmt_close($stmt);


if (!$user) {

    die("User not found");

}


// UPDATE USER

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'];

    $email = $_POST['email'];

    $phone = $_POST['phone'];

    $address = $_POST['address'];

    $gender = $_POST['gender'];


    $query = "UPDATE users
              SET username = ?,
                  email = ?,
                  phone = ?,
                  address = ?,
                  gender = ?
              WHERE id = ?";


    $stmt = mysqli_prepare(
        $conn,
        $query
    );


    mysqli_stmt_bind_param(
        $stmt,
        "sssssi",
        $username,
        $email,
        $phone,
        $address,
        $gender,
        $id
    );


    if (mysqli_stmt_execute($stmt)) {

        mysqli_stmt_close($stmt);

        header(
            "Location: admindashboard.php"
        );

        exit;

    } else {

        echo "Update failed: " .
             mysqli_stmt_error($stmt);

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Update User</title>

</head>

<body>


<h1>Update User</h1>


<form method="POST">


    <label>Username</label>

    <br>

    <input
        type="text"
        name="username"
        value="<?php echo htmlspecialchars($user['username']); ?>"
        required
    >

    <br><br>


    <label>Email</label>

    <br>

    <input
        type="email"
        name="email"
        value="<?php echo htmlspecialchars($user['email']); ?>"
        required
    >

    <br><br>


    <label>Phone</label>

    <br>

    <input
        type="text"
        name="phone"
        value="<?php echo htmlspecialchars($user['phone']); ?>"
        required
    >

    <br><br>


    <label>Address</label>

    <br>

    <input
        type="text"
        name="address"
        value="<?php echo htmlspecialchars($user['address']); ?>"
        required
    >

    <br><br>


    <label>Gender</label>

    <br>

    <select name="gender">

        <option
            value="male"
            <?php
            if ($user['gender'] == 'male') {
                echo "selected";
            }
            ?>
        >
            Male
        </option>


        <option
            value="female"
            <?php
            if ($user['gender'] == 'female') {
                echo "selected";
            }
            ?>
        >
            Female
        </option>

    </select>

    <br><br>


    <button type="submit">
        Update User
    </button>


</form>


<br>

<a href="admindashboard.php">
    Back to Dashboard
</a>


</body>

</html>