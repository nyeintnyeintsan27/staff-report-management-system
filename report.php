<?php
require 'config.php';

try {
    if (!$conn) {
        throw new Exception("Connection failed: " . mysqli_connect_error());
    }

    // Fetch table names from the database
    $sql = "SELECT table_name FROM information_schema.tables WHERE table_schema = 'accexcdb'";
    $result = mysqli_query($conn, $sql);

    $tableNames = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $tableNames[] = $row['table_name'];
    }

    // Handle report creation
    if (isset($_POST['create_report']) && isset($_GET['table'])) {
        $selectedTable = mysqli_real_escape_string($conn, $_GET['table']);
        $reportDate = date('Y-m-d');

        // Fetch summarized data for the report
        $query = "SELECT Code, COUNT(*) AS TotalQuantity, 
                         SUM(CASE WHEN Amount > 0 THEN Amount ELSE 0 END) AS TotalCreditAmount, 
                         SUM(CASE WHEN Amount < 0 THEN Amount ELSE 0 END) AS TotalDebitAmount 
                  FROM `$selectedTable` GROUP BY Code";
        $dataResult = mysqli_query($conn, $query);

        if (!$dataResult) {
            throw new Exception("Query failed: " . mysqli_error($conn));
        }

        while ($row = mysqli_fetch_assoc($dataResult)) {
            $code = $row['Code'];
            $totalQuantity = $row['TotalQuantity'];
            $totalCreditAmount = $row['TotalCreditAmount'];
            $totalDebitAmount = $row['TotalDebitAmount'];

            // Insert report data
            $insertQuery = "INSERT INTO report (ReportDate, Code, TotalQuantity, TotalCreditAmount, TotalDebitAmount) 
                            VALUES ('$reportDate', '$code', '$totalQuantity', '$totalCreditAmount', '$totalDebitAmount')";
            if (!mysqli_query($conn, $insertQuery)) {
                throw new Exception("Insert failed: " . mysqli_error($conn));
            }
        }
        echo "<script>alert('Report Created Successfully!');</script>";
    }
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Viewer</title>
    <link href="assets/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h1 class="mb-4">Database Viewer</h1>
    <div class="row">
        <?php foreach ($tableNames as $tableName): ?>
            <div class="col-md-4">
                <div class="card mb-3">
                    <div class="card-body text-center">
                        <a href="?table=<?= htmlspecialchars($tableName) ?>" class="btn btn-primary">View <?= htmlspecialchars($tableName) ?></a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <?php if (isset($_GET['table'])): ?>
        <h2 class="mt-4">Data from Table: <?= htmlspecialchars($_GET['table']) ?></h2>
        <form method="POST">
            <button type="submit" name="create_report" class="btn btn-success">Create Report</button>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
