<?php

include 'config.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $gender = $_POST['gender'];
    $password = $_POST['password'];

    $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
    );


    $query = "INSERT INTO users
              (username, email, phone, address, gender, role, password)
              VALUES (?, ?, ?, ?, ?, 'user', ?)";


    $stmt = mysqli_prepare($conn, $query);


    mysqli_stmt_bind_param(
        $stmt,
        "ssssss",
        $username,
        $email,
        $phone,
        $address,
        $gender,
        $hashedPassword
    );


    if (mysqli_stmt_execute($stmt)) {

        $message = "Registration successful";

    } else {

        $message = "Registration failed: " . mysqli_stmt_error($stmt);

    }


    mysqli_stmt_close($stmt);

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Register</title>

</head>

<body>

    <h1>Register</h1>


    <?php

    if ($message != "") {

        echo "<p>$message</p>";

    }

    ?>


    <form method="POST">


        <label>Username</label>

        <br>

        <input
            type="text"
            name="username"
            required
        >

        <br><br>


        <label>Email</label>

        <br>

        <input
            type="email"
            name="email"
            required
        >

        <br><br>


        <label>Phone</label>

        <br>

        <input
            type="text"
            name="phone"
            required
        >

        <br><br>


        <label>Address</label>

        <br>

        <input
            type="text"
            name="address"
            required
        >

        <br><br>


        <label>Gender</label>

        <br>

        <select name="gender">

            <option value="male">
                Male
            </option>

            <option value="female">
                Female
            </option>

        </select>

        <br><br>


        <label>Password</label>

        <br>

        <input
            type="password"
            name="password"
            required
        >

        <br><br>


        <button type="submit">
            Register
        </button>


    </form>


    <br>

    <a href="login.php">
        Already registered? Login
    </a>

</body>

</html>