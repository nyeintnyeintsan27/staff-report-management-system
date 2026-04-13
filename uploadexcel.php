<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <title>Import Multiple Excel Files To MySQL</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <?php include('usersMenu.php'); ?>
    <form action="" method="post" enctype="multipart/form-data" class="container p-5 excelform gy-5 mt-5" style="background-color: #e9ffeb; border-radius: 8px; max-width: 500px;">
        <label class="text-center mb-3 fs-4" for="">Upload Here</label><br>
        <input type="file" name="excel[]" multiple required>
        <button type="submit" class="btnimport" name="import">Import</button>
    </form>
    <?php
    if (isset($_POST["import"])) 
    {
        $files = $_FILES["excel"];
        $fileCount = count($files["name"]);

        // Include libraries only once
        require_once 'excelReader/excel_reader2.php';
        require_once 'excelReader/SpreadsheetReader.php';

        for ($i = 0; $i < $fileCount; $i++) {
            $fileName = $files["name"][$i];
            $onlyfileName = pathinfo($fileName, PATHINFO_FILENAME);
            $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
            $newFileName = $onlyfileName . "_" . date("Y.m.d") . "-" . date("h.i.sa") . "." . $fileExtension;

            $targetDirectory = "uploads/" . $newFileName;
            move_uploaded_file($files['tmp_name'][$i], $targetDirectory);

            try {
                $reader = new SpreadsheetReader($targetDirectory);

                foreach ($reader->Sheets() as $sheetIndex => $sheetName) {
                    $reader->ChangeSheet($sheetIndex);

                    $header = [];
                    $isFirstRow = true;

                    $tableName = mysqli_real_escape_string($conn, $onlyfileName . "_" . str_replace(' ', '_', $sheetName) . "_" . date("Ymd_His"));

                    foreach ($reader as $row) {
                        if ($isFirstRow) {
                            $header = $row;
                            $createTableQuery = "CREATE TABLE `$tableName` (id INT AUTO_INCREMENT PRIMARY KEY, ";

                            foreach ($header as $col) {
                                $colName = mysqli_real_escape_string($conn, $col);
                                $createTableQuery .= "`$colName` TEXT, ";
                            }

                            $createTableQuery = rtrim($createTableQuery, ", ") . ")";
                            mysqli_query($conn, $createTableQuery);

                            $isFirstRow = false;
                            continue;
                        }

                        $insertQuery = "INSERT INTO `$tableName` (" . implode(", ", array_map(function ($col) {
                            return "`" . mysqli_real_escape_string($GLOBALS['conn'], $col) . "`";
                        }, $header)) . ") VALUES ('" . implode("', '", array_map(function ($value) {
                            return mysqli_real_escape_string($GLOBALS['conn'], $value);
                        }, $row)) . "')";

                        mysqli_query($conn, $insertQuery);
                    }

                    echo "<p>Successfully imported sheet <strong>$sheetName</strong> from file <strong>$fileName</strong> into table <strong>$tableName</strong>.</p>";
                }
            } catch (Exception $e) {
                echo "<p>Error in file <strong>$fileName</strong>: " . $e->getMessage() . "</p>";
            }
        }

        echo "
        <script>
        alert('Successfully Imported All Files.');
        document.location.href = '';
        </script>";
    }
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
