<?php
    require 'config.php';

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Numeric</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="table.css">
</head>
<body>
    <div class="container my-5">
        <h1 class="mb-4">You Can Choose Data Tables</h1>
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
                $selectedTable = mysqli_real_escape_string($conn, $_GET['table']);
                echo "<h2>Data from table: $selectedTable</h2>";

                // Fetch columns
                $columnQuery = "SHOW COLUMNS FROM `$selectedTable`";
                $columnResult = mysqli_query($conn, $columnQuery);
                $columns = [];
                while ($row = mysqli_fetch_assoc($columnResult)) {
                    $columns[] = $row['Field'];
                }

                // Search form
                $searchColumn = $_GET['column'] ?? '';
                $searchValue = $_GET['search'] ?? '';
                $fromDate = $_GET['fromDate'] ?? '';
                $toDate = $_GET['toDate'] ?? '';
            ?>
            <form method="GET" class="mb-4">
                <input type="hidden" name="table" value="<?= $selectedTable ?>">
                <div class="row">
                    <div class="col-md-4">
                        <label for="column" class="form-label">Column:</label>
                        <select name="column" id="column" class="form-select">
                            <?php foreach ($columns as $column): ?>
                                <option value="<?= $column ?>" <?= $searchColumn === $column ? 'selected' : '' ?>><?= $column ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="search" class="form-label">Search Value:</label>
                        <input type="text" name="search" id="search" class="form-control" value="<?= $searchValue ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="dateRange" class="form-label">Date Range:</label>
                        <input type="text" name="fromDate" class="form-control" value="<?= $fromDate ?>"> to
                        <input type="text" name="toDate" class="form-control" value="<?= $toDate ?>">
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>
            </form>

            <?php
            // Build query
            $whereClause = '';
            if ($searchColumn && $searchValue) {
                $whereClause = "WHERE `$searchColumn` LIKE '%$searchValue%'";
            } elseif ($fromDate && $toDate) {
                $whereClause = "WHERE `ACCDate` BETWEEN '$fromDate' AND '$toDate'";
            }

            $dataQuery = "SELECT * FROM `$selectedTable` $whereClause";
            $dataResult = mysqli_query($conn, $dataQuery);
            ?>

            <?php if ($dataResult && mysqli_num_rows($dataResult) > 0): ?>
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <td>NO</td>
                        <?php foreach ($columns as $column): ?>
                            <th><?= $column ?></th>
                        <?php endforeach; ?>
                    </tr>
                    </thead>
                    <tbody>

                    <?php
                    $totalNumValFields = [];
                    $num = 1;
                    while ($row = mysqli_fetch_assoc($dataResult)): 
                        echo "<tr>";
                        echo "<td>" . $num . "</td>";
                        $num++;
                    ?>
                        <?php foreach ($columns as $column): ?>
                            <td><?= htmlspecialchars($row[$column]);
                            if (is_numeric($row[$column]) && $column != 'id' && $column != 'Code' && $column != 'VrNo' && $column != 'Vouncher' && $column != 'code' && $column != 'ACC') {
                                if (!isset($totalNumValFields[$column]['positive'])) {
                                    $totalNumValFields[$column]['positive'] = 0;
                                }
                                if (!isset($totalNumValFields[$column]['negative'])) {
                                    $totalNumValFields[$column]['negative'] = 0;
                                }
                                if ($row[$column] > 0) {
                                    $totalNumValFields[$column]['positive'] += $row[$column];
                                } elseif ($row[$column] < 0) {
                                    $totalNumValFields[$column]['negative'] += $row[$column];
                                }
                            }
                            ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <?php endwhile; 

                    if (!empty($totalNumValFields)) {
                        echo "<tr><td><strong>TotalCredit</strong></td>";
                        foreach ($columns as $column) {
                            if (isset($totalNumValFields[$column]['positive'])) {
                                echo "<td><strong>" . number_format($totalNumValFields[$column]['positive'], 2) . "</strong></td>";
                            } else {
                                echo "<td></td>";
                            }
                        }
                        echo "</tr>";

                        echo "<tr><td><strong>TotalDebit</strong></td>";
                        foreach ($columns as $column) {
                            if (isset($totalNumValFields[$column]['negative'])) {
                                echo "<td><strong>" . number_format($totalNumValFields[$column]['negative'], 2) . "</strong></td>";
                            } else {
                                echo "<td></td>";
                            }
                        }
                        echo "</tr>";
                    }
                    ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No data found.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php mysqli_close($conn); ?>


