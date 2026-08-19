<?php

// calculate payroll
function calculatePayroll($salary, $sales, $taxRate)
{
    $bonus = 0;

    if ($sales > 25000) {
        $bonus = $salary * 0.10;
    } elseif ($sales > 10000) {
        $bonus = $salary * 0.05;
    }

    $grossPay = $salary + $bonus;
    $tax = $grossPay * ($taxRate / 100);
    $netPay = $grossPay - $tax;

    return [
        "grossPay" => $grossPay,
        "bonus" => $bonus,
        "tax" => $tax,
        "netPay" => $netPay
    ];
}

$result = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $salary = $_POST['salary'];
    $sales = $_POST['sales'];
    $taxRate = $_POST['taxRate'];

    $result = calculatePayroll($salary, $sales, $taxRate);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payroll Calculator</title>

    <style>

        .container {
            width: 700px;
            margin: 30px auto;
            display: flex;
            gap: 30px;
        }

        .box {
            border: 1px solid black;
            padding: 20px;
            width: 300px;
        }

        input {
            width: 90%;
            padding: 8px;
            margin-bottom: 15px;
        }

        button {
            padding: 8px 20px;
        }

    </style>

</head>

<body>

<h1>Payroll & Commission Calculator</h1>

<div class="container">

    <div class="box">

        <h2>Payroll Form</h2>

        <form method="POST">

            <label>Base Salary</label>
            <br>

            <input
                type="number"
                name="salary"
                min="0"
                required
            >

            <br>

            <label>Total Sales</label>
            <br>

            <input
                type="number"
                name="sales"
                min="0"
                required
            >

            <br>

            <label>Tax Rate (%)</label>
            <br>

            <input
                type="number"
                name="taxRate"
                min="0"
                required
            >

            <br>

            <button type="submit">
                Calculate
            </button>

        </form>

    </div>


    <?php if ($result) { ?>

        <div class="box">

            <h2>Payroll Result</h2>

            <p>
                <b>Gross Pay :</b>
                $<?php echo number_format($result['grossPay'], 2); ?>
            </p>

            <p>
                <b>Total Bonus :</b>
                $<?php echo number_format($result['bonus'], 2); ?>
            </p>

            <p>
                <b>Tax Deduction :</b>
                $<?php echo number_format($result['tax'], 2); ?>
            </p>

            <p>
                <b>Final Net Pay :</b>
                $<?php echo number_format($result['netPay'], 2); ?>
            </p>

        </div>

    <?php } ?>

</div>

</body>

</html>