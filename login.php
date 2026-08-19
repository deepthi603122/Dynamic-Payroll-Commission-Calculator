<?php

session_start();

include 'config.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = $_POST['email'];
    $password = $_POST['password'];


    $query = "SELECT * FROM users WHERE email = ?";


    $stmt = mysqli_prepare($conn, $query);


    mysqli_stmt_bind_param(
        $stmt,
        "s",
        $email
    );


    mysqli_stmt_execute($stmt);


    $result = mysqli_stmt_get_result($stmt);


    $user = mysqli_fetch_assoc($result);


    if ($user) {

        if (
            password_verify(
                $password,
                $user['password']
            )
        ) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];


            if ($user['role'] == 'admin') {

                header("Location: admin/admindashboard.php");

                exit;

            } else {

                header("Location: payroll.php");

                exit;

            }

        } else {

            $message = "Invalid password";

        }

    } else {

        $message = "User not found";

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

    <title>Login</title>

</head>

<body>

    <h1>Login</h1>


    <?php

    if ($message != "") {

        echo "<p>$message</p>";

    }

    ?>


    <form method="POST">

        <input
            type="email"
            name="email"
            placeholder="Email"
            required
        >

        <br><br>

        <input
            type="password"
            name="password"
            placeholder="Password"
            required
        >

        <br><br>

        <button type="submit">
            Login
        </button>

    </form>


    <br>

    <a href="reg.php">
        If not signed up, click here
    </a>

</body>

</html>