<?php
session_start();
include("db.php");

if(!isset($_SESSION['users'])){
    header("Location:login.php");
    exit();
}

/* Add Expense */
if(isset($_POST['add_expense'])){

    $category = $_POST['category'];
    $amount   = $_POST['amount'];
    $date     = $_POST['date'];
    $desc     = $_POST['description'];

    mysqli_query($conn,
    "INSERT INTO expense(category,amount,date,description)
    VALUES('$category','$amount','$date','$desc')");
}

/* Expense Summary From DB */

// Total Expense
$totalExpenseQuery = mysqli_query($conn,
"SELECT SUM(amount) AS total FROM expense");
$totalExpenseData = mysqli_fetch_assoc($totalExpenseQuery);
$totalExpense = $totalExpenseData['total'] ?? 0;

// Total Transactions
$transactionQuery = mysqli_query($conn,
"SELECT COUNT(*) AS total_transactions FROM expense");
$transactionData = mysqli_fetch_assoc($transactionQuery);
$totalTransactions = $transactionData['total_transactions'] ?? 0;

// Monthly Budget
$monthlyBudget = 5000;

// Remaining Budget
$remainingBudget = $monthlyBudget - $totalExpense;

if($remainingBudget < 0){
    $remainingBudget = 0;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Expense - Finance Tracker</title>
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

<section class="expense-banner">
    <div class="overlay">
        <h1>Expense Management</h1>
        <p>Track your spending and manage your budget wisely.</p>
    </div>
</section>

<section class="expense-summary">

    <div class="expense-card red">
        <h3>Total Expense</h3>
        <h1>₹<?php echo number_format($totalExpense,2); ?></h1>
        <p>Total Spending</p>
    </div>

    <div class="expense-card blue">
        <h3>Transactions</h3>
        <h1><?php echo $totalTransactions; ?></h1>
        <p>Total Entries</p>
    </div>

    <div class="expense-card orange">
        <h3>Remaining Budget</h3>
        <h1>₹<?php echo number_format($remainingBudget,2); ?></h1>
        <p>Available</p>
    </div>

</section>

<section class="expense-form">
    <h2>Add New Expense</h2>

    <form method="POST" onsubmit="return validateExpense()">
        <input type="text" id="category" name="category" placeholder="Expense Category" required>
        <input type="number" id="amount" name="amount" placeholder="Amount" required>
        <input type="date" id="date" name="date" required>
        <textarea id="desc" name="description" placeholder="Description"></textarea>

        <button type="submit" name="add_expense">Add Expense</button>
    </form>
</section>

<section class="expense-table">
    <h2>Expense History</h2>

    <table>
        <tr>
            <th>Date</th>
            <th>Category</th>
            <th>Amount</th>
            <th>Description</th>
        </tr>

        <?php
        // Show only latest 5 records
        $result = mysqli_query($conn,
        "SELECT * FROM expense ORDER BY id DESC LIMIT 5");

        while($row = mysqli_fetch_assoc($result)){
        ?>
        <tr>
            <td><?php echo $row['date']; ?></td>
            <td><?php echo $row['category']; ?></td>
            <td>₹<?php echo number_format($row['amount'],2); ?></td>
            <td><?php echo $row['description']; ?></td>
        </tr>
        <?php } ?>

    </table>

    <div style="text-align:center; margin-top:20px;">
        <a href="expense_history.php" class="view-btn">View Full History</a>
    </div>
</section>

<footer>
    © 2026 Finance Tracker | All Rights Reserved
</footer>

<script src="script.js"></script>
</body>
</html>