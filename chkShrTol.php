<?php
// Include config.php file for database connection
require 'config.php';

// Check if the connection is successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get table names from the database
$tableNames = [];
$sql = "SELECT table_name FROM information_schema.tables WHERE table_schema = 'accexcdb'";
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    $tableNames[] = $row['table_name'];
}

// Handle table deletion
if (isset($_POST['delete_table'])) {
    $selectedTables = $_POST['tables'] ?? [];
    if (!empty($selectedTables)) {
        foreach ($selectedTables as $selectedTable) {
            $deleteQuery = "DROP TABLE `$selectedTable`";
            if (mysqli_query($conn, $deleteQuery)) {
                echo "<p class='text-success'>Table '$selectedTable' deleted successfully.</p>";
                echo "<script>window.location='quantests.php'</script>";
            } else {
                echo "<p class='text-danger'>Failed to delete table '$selectedTable': " . mysqli_error($conn) . "</p>";
            }
        }
    } else {
        echo "<p class='text-warning'>No tables selected for deletion.</p>";
    }
}

// Pagination settings
$tablesPerCard = 10;
$totalTables = count($tableNames);
$totalCards = ceil($totalTables / $tablesPerCard);

// Handle form submissions
$selectedTables = $_POST['tables'] ?? [];
$columnsByTable = $_POST['columns'] ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Viewer</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card { margin-top: 20px; }
        .col-card { flex: 1 0 30%; box-sizing: border-box; }
        .table-name-list { list-style-type: none; padding: 0; }
        .table-name-list li { margin-bottom: 10px; }
    </style>
</head>
<body>
<div class="container my-5">
    <h1 class="mb-4">Database Tables Viewer</h1>

    <?php if (empty($selectedTables) && empty($columnsByTable)): ?>
        <!-- Step 1: Display tables -->
        <form method="post">
            <div class="card-columns">
                <?php for ($i = 0; $i < $totalCards; $i++): 
                    $start = $i * $tablesPerCard;
                    $end = min(($i + 1) * $tablesPerCard, $totalTables);
                    $tablesInCard = array_slice($tableNames, $start, $end - $start);
                ?>
                    <div class="col-card">
                        <div class="card">
                            <div class="card-body">
                                <ul class="table-name-list">
                                    <?php foreach ($tablesInCard as $tableName): ?>
                                        <li>
                                            <input type="checkbox" id="table-<?php echo $tableName; ?>" name="tables[]" value="<?php echo $tableName; ?>">
                                            <label for="table-<?php echo $tableName; ?>"><?php echo $tableName; ?></label>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
            <button type="submit" class="btn btn-primary mt-4">Select Columns</button>
            <button type="submit" class="btn btn-danger mt-4" name="delete_table" onclick="return confirm('Are you sure you want to delete the selected tables?');">Delete Selected Tables</button>
        </form>
    <?php elseif (!empty($selectedTables) && empty($columnsByTable)): ?>
        <!-- Step 2: Display columns -->
        <form method="post">
            <?php foreach ($selectedTables as $selectedTable): 
                $columnQuery = "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = 'accexcdb' AND TABLE_NAME = '$selectedTable'";
                $columnResult = mysqli_query($conn, $columnQuery);
            ?>
                <div class="col-card">
                    <div class="card">
                        <div class="card-body">
                            <h5>Select Columns from: <?php echo $selectedTable; ?></h5>
                            <ul class="table-name-list">
                                <?php while ($column = mysqli_fetch_assoc($columnResult)): ?>
                                    <li>
                                        <input type="checkbox" name="columns[<?php echo $selectedTable; ?>][]" value="<?php echo $column['COLUMN_NAME']; ?>">
                                        <label><?php echo $column['COLUMN_NAME']; ?></label>
                                    </li>
                                <?php endwhile; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <button type="submit" class="btn btn-primary mt-4">Show Data</button>
        </form>
    <?php elseif (!empty($columnsByTable)): ?>
        <!-- Step 3: Display combined data -->
        <div class="card">
            <div class="card-body">
                <h5>Combined Data</h5>
                <div class="row">
                    <?php
                    // Collect and display data for each selected table
                    foreach ($columnsByTable as $table => $columns) {
                        $columnsString = implode(', ', $columns);
                        $dataQuery = "SELECT $columnsString FROM $table";
                        $dataResult = mysqli_query($conn, $dataQuery);

                        echo "<div class='col-md-12'>"; // Display tables side by side
                        echo "<h5>$table</h5>";
                        echo "<table class='table table-bordered'>";
                        echo "<thead><tr>";
                        echo "<th>No</th>";

                        // Display table columns as headers
                        foreach ($columns as $column) {
                            echo "<th>$column</th>";
                        }
                        echo "</tr></thead><tbody>";

                        // Initialize total calculation arrays
                        $positiveTotals = [];
                        $negativeTotals = [];

                        // Fetch data and display table rows
                        $num = 1;
                        while ($row = mysqli_fetch_assoc($dataResult)) {
                            echo "<tr>";
                            echo "<td>" . $num++ . "</td>";
                            foreach ($columns as $column) {
                                echo "<td>" . htmlspecialchars($row[$column]) . "</td>";

                                // Check if the column value is numeric
                                if (is_numeric($row[$column]) && $column!='Kyat' && $column!='ACC' && $column!='Code' && $column!='Reference' && $column!='quantity' && $column!='Quantity' && $column!='Price') {
                                    if ($row[$column] > 0) {
                                        $positiveTotals[$column] = ($positiveTotals[$column] ?? 0) + $row[$column];
                                    } elseif ($row[$column] < 0) {
                                        $negativeTotals[$column] = ($negativeTotals[$column] ?? 0) + $row[$column];
                                    }
                                }
                            }
                            echo "</tr>";
                        }

                        // Display totals for positive and negative numbers
                        if (!empty($positiveTotals) || !empty($negativeTotals)) {
                            echo "<tr><td><strong>Positive Total</strong></td>";
                            foreach ($columns as $column) {
                                echo "<td><strong>" . number_format($positiveTotals[$column] ?? 0, 2) . "</strong></td>";
                            }
                            echo "</tr>";

                            echo "<tr><td><strong>Negative Total</strong></td>";
                            foreach ($columns as $column) {
                                echo "<td><strong>" . number_format($negativeTotals[$column] ?? 0, 2) . "</strong></td>";
                            }
                            echo "</tr>";
                        }

                        echo "</tbody></table>";
                        echo "</div>"; // End of col-md-6
                    }
                    ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="container">
    <a class="backbtn text-center" href="quantests.php">Back to this page</a>
</div>

<div class="container">
    <a class="homebtn text-center" href="index.php">Back to home page</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php mysqli_close($conn); ?>
