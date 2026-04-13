<?php
require 'config.php';

try {
    if (!$conn) {
        throw new Exception("Connection failed: " . mysqli_connect_error());
    }

    // Handle report creation
    if (isset($_POST['create_report']) && isset($_GET['table'])) {
        $selectedTable = mysqli_real_escape_string($conn, $_GET['table']);
        $reportDate = date('Y-m-d');

        $fromDate = $_POST['from_date'] ?? '';
        $toDate = $_POST['to_date'] ?? '';

        // Fetch summarized data for the report
        $query = "SELECT Code, MIN(ACCDate) AS ACCDateFrom, MAX(ACCDate) AS ACCDateTo, 
                         COUNT(*) AS TotalQuantity, 
                         SUM(CASE WHEN Amount > 0 THEN Amount ELSE 0 END) AS TotalCreditAmount, 
                         SUM(CASE WHEN Amount < 0 THEN Amount ELSE 0 END) AS TotalDebitAmount 
                  FROM `$selectedTable` 
                  WHERE ACCDate BETWEEN '$fromDate' AND '$toDate'
                  GROUP BY Code";

        $dataResult = mysqli_query($conn, $query);

        if (!$dataResult) {
            throw new Exception("Query failed: " . mysqli_error($conn));
        }

        $reportData = [];

        while ($row = mysqli_fetch_assoc($dataResult)) {
            $reportData[] = "('$reportDate', '{$row['Code']}', '{$row['ACCDateFrom']}', '{$row['ACCDateTo']}', '$selectedTable', '{$row['TotalQuantity']}', '{$row['TotalCreditAmount']}', '{$row['TotalDebitAmount']}')";
        }

        if (!empty($reportData)) {
            $insertQuery = "INSERT INTO report (ReportDate, Code, ACCDateFrom, ACCDateTo, Ledgers, TotalQuantity, TotalCreditAmount, TotalDebitAmount) 
                            VALUES " . implode(", ", $reportData);

            if (!mysqli_query($conn, $insertQuery)) {
                throw new Exception("Insert failed: " . mysqli_error($conn));
            }

            echo "<script>alert('Report Created Successfully!');</script>";
        } else {
            echo "<script>alert('No data available for the selected date range.');</script>";
        }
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
    <title>Report Generation</title>
    <link href="assets/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container">
    <h1 class="mb-4">Generate Report</h1>

    <form method="POST">
        <div class="row mb-3">
            <div class="col-md-3">
                <input type="date" name="from_date" class="form-control" required placeholder="From Date">
            </div>
            <div class="col-md-3">
                <input type="date" name="to_date" class="form-control" required placeholder="To Date">
            </div>
            <div class="col-md-2">
                <button type="submit" name="create_report" class="btn btn-primary">Generate Report</button>
            </div>
        </div>
    </form>

</div>

</body>
</html>
