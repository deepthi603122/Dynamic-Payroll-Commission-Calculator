<?php

session_start();

include '../config.php';


if (!isset($_SESSION['user_id'])) {

    header("Location: ../login.php");

    exit;

}


$user_id = $_SESSION['user_id'];


// GET EMPLOYEE DETAILS

$query = "SELECT * FROM employees WHERE id = ?";


$stmt = mysqli_prepare(
    $conn,
    $query
);


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $user_id
);


mysqli_stmt_execute($stmt);


$result = mysqli_stmt_get_result($stmt);


$employee = mysqli_fetch_assoc($result);


mysqli_stmt_close($stmt);


if (!$employee) {

    die("Employee record not found");

}


// UPDATE EMPLOYEE

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $first_name = filter_var(
        $_POST['first_name'],
        FILTER_SANITIZE_SPECIAL_CHARS
    );

    $last_name = filter_var(
        $_POST['last_name'],
        FILTER_SANITIZE_SPECIAL_CHARS
    );

    $phone = filter_var(
        $_POST['phone'],
        FILTER_SANITIZE_SPECIAL_CHARS
    );

    $emergency_contact_name = filter_var(
        $_POST['emergency_contact_name'],
        FILTER_SANITIZE_SPECIAL_CHARS
    );

    $emergency_contact_phone = filter_var(
        $_POST['emergency_contact_phone'],
        FILTER_SANITIZE_SPECIAL_CHARS
    );

    $bio = filter_var(
        $_POST['bio'],
        FILTER_SANITIZE_SPECIAL_CHARS
    );


    $query = "UPDATE employees
              SET first_name = ?,
                  last_name = ?,
                  phone = ?,
                  emergency_contact_name = ?,
                  emergency_contact_phone = ?,
                  bio = ?
              WHERE id = ?";


    $stmt = mysqli_prepare(
        $conn,
        $query
    );


    mysqli_stmt_bind_param(
        $stmt,
        "ssssssi",
        $first_name,
        $last_name,
        $phone,
        $emergency_contact_name,
        $emergency_contact_phone,
        $bio,
        $user_id
    );


    if (mysqli_stmt_execute($stmt)) {

        $message = "Profile updated successfully";


        $employee['first_name'] = $first_name;

        $employee['last_name'] = $last_name;

        $employee['phone'] = $phone;

        $employee['emergency_contact_name'] =
            $emergency_contact_name;

        $employee['emergency_contact_phone'] =
            $emergency_contact_phone;

        $employee['bio'] = $bio;

    } else {

        $message = "Update failed";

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

    <title>Employee Profile</title>

</head>

<body>


<h1>Employee Profile</h1>


<?php

if (isset($message)) {

    echo "<p>$message</p>";

}

?>


<form method="POST">


    <label>First Name</label>

    <br>

    <input
        type="text"
        name="first_name"
        value="<?php echo htmlspecialchars($employee['first_name']); ?>"
        required
    >

    <br><br>


    <label>Last Name</label>

    <br>

    <input
        type="text"
        name="last_name"
        value="<?php echo htmlspecialchars($employee['last_name']); ?>"
        required
    >

    <br><br>


    <label>Phone</label>

    <br>

    <input
        type="text"
        name="phone"
        value="<?php echo htmlspecialchars($employee['phone']); ?>"
        required
    >

    <br><br>


    <label>Emergency Contact Name</label>

    <br>

    <input
        type="text"
        name="emergency_contact_name"
        value="<?php echo htmlspecialchars($employee['emergency_contact_name']); ?>"
    >

    <br><br>


    <label>Emergency Contact Phone</label>

    <br>

    <input
        type="text"
        name="emergency_contact_phone"
        value="<?php echo htmlspecialchars($employee['emergency_contact_phone']); ?>"
    >

    <br><br>


    <label>Bio</label>

    <br>

    <textarea
        name="bio"
        maxlength="500"
    ><?php echo htmlspecialchars($employee['bio']); ?></textarea>

    <br><br>


    <button type="submit">
        Update Profile
    </button>


</form>


<br>

<a href="../payroll.php">
    Payroll Calculator
</a>

<br><br>

<a href="../logout.php">
    Logout
</a>


</body>

</html>