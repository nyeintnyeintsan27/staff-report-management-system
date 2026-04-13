<?php
require 'config.php';

try {
    if (!$conn) {
        throw new Exception("Connection failed: " . mysqli_connect_error());
    }

    // Get table names
    $sql = "SELECT table_name FROM information_schema.tables WHERE table_schema = 'accexcdb'";
    $result = mysqli_query($conn, $sql);

    $tableNames = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $tableNames[] = $row['table_name'];
    }

    // Pagination
    $tablesPerCard = 10;
    $totalTables = count($tableNames);
    $totalCards = ceil($totalTables / $tablesPerCard);

    // Initialize filters
    $filterColumn = $_GET['column'] ?? '';
    $searchText = $_GET['search'] ?? '';
    $fromDate = $_GET['from_date'] ?? '';
    $toDate = $_GET['to_date'] ?? '';

    // Handle report creation
    if (isset($_POST['create_report']) ) {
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
    <style>
        .card-columns {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .col-card {
            flex: 1 0 23%;
        }
        a {
            text-decoration: none;
            font-weight: bold;
        }

    </style>
</head>
<body>
<div class="container my-5" style="max-width: 1730px;">
    <h1 class="mb-4">Database Viewer</h1>
    <p>Select a table to view and search its data:</p>

    <div class="card-columns">
        <?php for ($i = 0; $i < $totalCards; $i++): ?>
            <?php
            $start = $i * $tablesPerCard;
            $end = min(($i + 1) * $tablesPerCard, $totalTables);
            $tablesInCard = array_slice($tableNames, $start, $end - $start);
            ?>
            <div class="col-card">
                <div class="card">
                    <div class="card-body">
                        <ul>
                            <?php foreach ($tablesInCard as $tableName): ?>
                                <li><a href="?table=<?= $tableName ?>"><?= $tableName ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        <?php endfor; ?>
    </div>

    <?php if (isset($_GET['table'])): ?>
        <?php
        try {
            $selectedTable = mysqli_real_escape_string($conn, $_GET['table']);
            echo "<h2>Data from table: $selectedTable</h2>";

            // Fetch columns
            $columnQuery = "SHOW COLUMNS FROM `$selectedTable`";
            $columnResult = mysqli_query($conn, $columnQuery);
            $columns = [];
            while ($row = mysqli_fetch_assoc($columnResult)) {
                $columns[] = $row['Field'];
            }

            // Build the query with filters
            $filterQuery = "SELECT * FROM `$selectedTable` WHERE 1=1";

            if ($filterColumn && $searchText) {
                $filterQuery .= " AND `$filterColumn` LIKE '%$searchText%'";
            }
            if ($fromDate && $toDate) {
                $filterQuery .= " AND `ACCDate` BETWEEN '$fromDate' AND '$toDate'";
            }

            $filterQuery .= " ORDER BY `Code` ASC";
            $dataResult = mysqli_query($conn, $filterQuery);

            // Initialize variables
            $currentCode = null;
            $totalCredit = 0;
            $totalDebit = 0;
            $recountNo = 1;
            $rowCount = 0;
        } catch (Exception $e) {
            die("Error fetching table data: " . $e->getMessage());
        }
        ?>
        <form method="GET">
            <input type="hidden" name="table" value="<?= htmlspecialchars($selectedTable) ?>">
            <div class="row mb-3">
                <div class="col-md-3">
                    <select name="column" class="form-select">
                        <option value="">Select Column</option>
                        <?php foreach ($columns as $column): ?>
                            <option value="<?= $column ?>" <?= $filterColumn == $column ? 'selected' : '' ?>><?= $column ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="Search input" value="<?= htmlspecialchars($searchText) ?>">
                </div>
                <div class="col-md-2">
                    <input type="text" name="from_date" class="form-control" value="<?= htmlspecialchars($fromDate) ?>" placeholder="From Date">
                </div>
                <div class="col-md-2">
                    <input type="text" name="to_date" class="form-control" value="<?= htmlspecialchars($toDate) ?>" placeholder="To Date">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
            </div>
        </form>

        <?php if ($dataResult && mysqli_num_rows($dataResult) > 0): ?>
            <div class="table-responsive" style="max-width: 1800px;">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <?php foreach ($columns as $column): ?>
                                <?php if ($column !== 'id'): ?> <!-- Exclude 'id' column -->
                                    <th><?= $column ?></th>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $num = 1;
                        while ($row = mysqli_fetch_assoc($dataResult)): 
                            if ($currentCode !== $row['Code']) {
                                if ($currentCode !== null) {
                                    echo "<tr>
                                        <td><strong>Total :</strong> $rowCount</td>
                                        <td colspan='" . (count($columns)/3 - 1) . "'><strong>Total Credit:</strong> " . number_format($totalCredit, 2) . "</td>
                                        <td colspan='" . (count($columns) - 2) . "'>
                                            <strong>Total Debit:</strong> " . number_format(abs($totalDebit), 2) . "   
                                        </td>
                                    </tr>";
                                }
                                $currentCode = $row['Code'];
                                $totalCredit = 0;
                                $totalDebit = 0;
                                $rowCount = 0; // Reset for new code
                                $recountNo = 1; // Reset recount number for new code
                            }

                            foreach ($columns as $column) {
                                if (is_numeric($row[$column]) && $column != 'id' && $column != 'Code') {
                                    if ($row[$column] > 0) {
                                        $totalCredit += $row[$column];
                                    } elseif ($row[$column] < 0) {
                                        $totalDebit += $row[$column];
                                    }
                                }
                            }
                            $rowCount++;
                        ?>
                            <tr>
                                <td><?= $recountNo ?></td>
                                <?php foreach ($columns as $column): ?>
                                    <?php if ($column !== 'id'): ?> <!-- Exclude 'id' column -->
                                        <td><?= htmlspecialchars($row[$column]) ?></td>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                                <td></td>
                            </tr>
                        <?php 
                            $num++;
                            $recountNo++;
                        endwhile; 

                        echo "<tr>
                            <td><strong>Total :</strong> $rowCount</td>
                            <td colspan='" . (count($columns)/3 - 1) . "'><strong>Total Credit:</strong> " . number_format($totalCredit, 2) . "</td>
                            <td colspan='" . (count($columns) - 2) . "'>
                                <strong>Total Debit:</strong> " . number_format(abs($totalDebit), 2) . "
                            </td>
                        </tr>
                        <tr>
                            <td  colspan='".(count($columns))." '>Total : $num </td>
                        </tr>";
                        ?>
                    </tbody>
                </table>
                <button name="create_report">Report</button>
            </div>
        <?php else: ?>
            <p>No records found for the selected table.</p>
        <?php endif; ?>
    <?php endif; ?> 
</div>
</body>
</html>
