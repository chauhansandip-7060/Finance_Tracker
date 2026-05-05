<?php
session_start();
include("db.php");

if(!isset($_SESSION['users'])){
    header("Location:login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Expense History - Finance Tracker</title>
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

<section class="expense-table">
    <h2>Full Expense History</h2>

    <table>
        <tr>
            <th>Date</th>
            <th>Category</th>
            <th>Amount</th>
            <th>Description</th>
        </tr>

        <?php
        $result = mysqli_query($conn,
        "SELECT * FROM expense ORDER BY id DESC");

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
        <a href="expense.php" class="view-btn">Back</a>
    </div>
</section>

<footer>
    © 2026 Finance Tracker | All Rights Reserved
</footer>

</body>
</html>