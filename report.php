<?php
session_start();
include("db.php");

if(!isset($_SESSION['users'])){
    header("Location:login.php");
    exit();
}

/* Total Income */
$income_query = mysqli_query($conn,
"SELECT SUM(amount) AS total_income FROM income");
$income_data = mysqli_fetch_assoc($income_query);
$total_income = $income_data['total_income'] ?? 0;

/* Total Expense */
$expense_query = mysqli_query($conn,
"SELECT SUM(amount) AS total_expense FROM expense");
$expense_data = mysqli_fetch_assoc($expense_query);
$total_expense = $expense_data['total_expense'] ?? 0;

/* Savings */
$savings = $total_income - $total_expense;

/* Goal */
$goal = 10000;
$progress = ($goal > 0) ? ($total_income / $goal) * 100 : 0;
if($progress > 100){
    $progress = 100;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Report - Finance Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="logo">💰 Finance <span>Tracker</span></div>

    <nav>
        <a href="index.php">Home</a>
        <a href="income.php">Income</a>
        <a href="expense.php">Expense</a>
        <a href="report.php">Report</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<section class="report-banner">
    <div class="overlay">
        <h1>Financial Reports</h1>
        <p>Track your monthly performance and financial growth</p>
    </div>
</section>

<section class="report-cards">

    <div class="report-card green">
        <h3>Total Income</h3>
        <h1>₹<?php echo $total_income; ?></h1>
        <p>This Month</p>
    </div>

    <div class="report-card red">
        <h3>Total Expense</h3>
        <h1>₹<?php echo $total_expense; ?></h1>
        <p>This Month</p>
    </div>

    <div class="report-card blue">
        <h3>Net Savings</h3>
        <h1>₹<?php echo $savings; ?></h1>
        <p>Available Balance</p>
    </div>

    <div class="report-card orange">
        <h3>Goal</h3>
        <h1><?php echo round($progress); ?>%</h1>
        <p>Completed</p>
    </div>

</section>

<section class="report-table">
    <h2>Financial Summary</h2>

    <table>
        <tr>
            <th>Type</th>
            <th>Amount</th>
        </tr>

        <tr>
            <td>Total Income</td>
            <td>₹<?php echo $total_income; ?></td>
        </tr>

        <tr>
            <td>Total Expense</td>
            <td>₹<?php echo $total_expense; ?></td>
        </tr>

        <tr>
            <td>Net Savings</td>
            <td>₹<?php echo $savings; ?></td>
        </tr>
    </table>
</section>

<section class="progress-section">
    <h2>Financial Goal</h2>

    <div class="progress-box">
        <div class="progress-bar"
        style="width:<?php echo $progress; ?>%;">
        </div>
    </div>

    <p><?php echo round($progress); ?>% Goal Completed</p>
</section>

<footer>
    © 2026 Finance Tracker | All Rights Reserved
</footer>

</body>
</html>