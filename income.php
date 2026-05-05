<?php
session_start();
include("db.php");

if(!isset($_SESSION['users'])){
    header("Location:login.php");
    exit();
}

/* Add Income */
if(isset($_POST['add_income'])){

    $source = $_POST['source'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];
    $desc = $_POST['description'];

    mysqli_query($conn,
    "INSERT INTO income(source,amount,date,description)
    VALUES('$source','$amount','$date','$desc')");
}

/*
   Income Summary From DB
*/

// Total Income
$totalIncomeQuery = mysqli_query($conn,
"SELECT SUM(amount) AS total FROM income");
$totalIncomeData = mysqli_fetch_assoc($totalIncomeQuery);
$totalIncome = $totalIncomeData['total'] ?? 0;

// Income Sources Count
$sourceQuery = mysqli_query($conn,
"SELECT COUNT(DISTINCT source) AS total_sources FROM income");
$sourceData = mysqli_fetch_assoc($sourceQuery);
$totalSources = $sourceData['total_sources'] ?? 0;

// Average Income
$avgQuery = mysqli_query($conn,
"SELECT AVG(amount) AS avg_income FROM income");
$avgData = mysqli_fetch_assoc($avgQuery);
$avgIncome = round($avgData['avg_income'] ?? 0);

// Monthly Goal
$monthlyGoal = 10000;
$goalPercent = 0;

if($monthlyGoal > 0){
    $goalPercent = ($totalIncome / $monthlyGoal) * 100;

    if($goalPercent > 100){
        $goalPercent = 100;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Income - Finance Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="income-page">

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

<section class="income-banner">
    <div class="overlay">
        <h1>Income Management</h1>
        <p>Add and manage all your income sources easily.</p>
    </div>
</section>

<section class="income-summary">

    <div class="summary-card">
        <div class="icon green">💵</div>
        <div class="info">
            <h4>Total Income</h4>
            <h2>₹<?php echo number_format($totalIncome,2); ?></h2>
            <p>All Income</p>
        </div>
    </div>

    <div class="summary-card">
        <div class="icon blue">👥</div>
        <div class="info">
            <h4>Income Sources</h4>
            <h2><?php echo $totalSources; ?></h2>
            <p>Total Sources</p>
        </div>
    </div>

    <div class="summary-card">
        <div class="icon purple">🎯</div>
        <div class="info">
            <h4>Monthly Goal</h4>
            <h2>₹<?php echo number_format($monthlyGoal,2); ?></h2>

            <div class="progress">
                <div class="bar" style="width:<?php echo $goalPercent; ?>%;"></div>
            </div>

            <p><?php echo round($goalPercent); ?>%</p>
        </div>
    </div>

    <div class="summary-card">
        <div class="icon orange">📈</div>
        <div class="info">
            <h4>Average Income</h4>
            <h2>₹<?php echo number_format($avgIncome,2); ?></h2>
            <p>Per Entry</p>
        </div>
    </div>

</section>

<section class="income-form">
    <h2>Add New Income</h2>

    <form method="POST" onsubmit="return validateIncome()">
        <input type="text" id="source" name="source" placeholder="Income Source" required>
        <input type="number" id="amount" name="amount" placeholder="Amount" required>
        <input type="date" id="date" name="date" required>
        <textarea id="desc" name="description" placeholder="Description"></textarea>

        <button type="submit" name="add_income">Add Income</button>
    </form>
</section>

<section class="income-table">
    <h2>Income History</h2>

    <table>
        <tr>
            <th>Date</th>
            <th>Source</th>
            <th>Amount</th>
            <th>Description</th>
        </tr>

        <?php
        // Show only latest 5 records
        $result = mysqli_query($conn,
        "SELECT * FROM income ORDER BY id DESC LIMIT 5");

        while($row = mysqli_fetch_assoc($result)){
        ?>
        <tr>
            <td><?php echo $row['date']; ?></td>
            <td><?php echo $row['source']; ?></td>
            <td>₹<?php echo number_format($row['amount'],2); ?></td>
            <td><?php echo $row['description']; ?></td>
        </tr>
        <?php } ?>

    </table>

    <div style="text-align:center; margin-top:20px;">
        <a href="income_history.php" class="view-btn">View Full History</a>
    </div>
</section>

<footer>
    © 2026 Finance Tracker | All Rights Reserved
</footer>

<script src="script.js"></script>
</body>
</html>