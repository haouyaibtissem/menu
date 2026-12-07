
<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $secret = getenv("IMPORT_SECRET");
    $enteredSecret = $_POST["secret"] ?? "";

    if (!$secret || !hash_equals($secret, $enteredSecret)) {
        $message = "Invalid access key.";

    } elseif (
        !isset($_FILES["sql_file"]) ||
        $_FILES["sql_file"]["error"] !== UPLOAD_ERR_OK
    ) {
        $message = "Please select a valid SQL file.";

    } elseif (
        strtolower(pathinfo($_FILES["sql_file"]["name"], PATHINFO_EXTENSION)) !== "sql" ||
        $_FILES["sql_file"]["size"] > 1024 * 1024
    ) {
        $message = "Only SQL files up to 1 MB are accepted.";

    } else {

        try {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

            require_once __DIR__ . "/database/config.php";

            $tables = $conn->query("SHOW TABLES");

            if ($tables->num_rows > 0) {
                throw new Exception(
                    "Database is not empty. Import cancelled."
                );
            }

            $sql = file_get_contents($_FILES["sql_file"]["tmp_name"]);

            if ($sql === false || trim($sql) === "") {
                throw new Exception("The SQL file is empty.");
            }

            $conn->multi_query($sql);

            do {
                $result = $conn->store_result();

                if ($result) {
                    $result->free();
                }

            } while ($conn->more_results() && $conn->next_result());

            $message = "Import completed successfully!";

        } catch (Throwable $e) {
            $message = "Import failed: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bella Italiano - Database Import</title>
</head>
<body>
    <h2>Bella Italiano Database Import</h2>

    <?php if ($message !== ""): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Import Secret:</label><br>
        <input type="password" name="secret" required><br><br>

        <label>SQL File:</label><br>
        <input type="file" name="sql_file"
               accept=".sql" required><br><br>

        <button type="submit">Import Database</button>
    </form>
</body>
</html>
