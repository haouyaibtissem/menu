
<?php
include("database/config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['send'])) {

    $first_name = trim($_POST['first_name'] ?? '');
    $last_name  = trim($_POST['last_name'] ?? '');
    $name       = $first_name . " " . $last_name;
    $email      = trim($_POST['email'] ?? '');
    $subject    = trim($_POST['subject'] ?? '');
    $message    = trim($_POST['message'] ?? '');

    if ($name == '' || $email == '' || $subject == '' || $message == '') {
        die("Please fill in all required fields.");
    }

    $sql = "INSERT INTO contact_messages
            (fullname, email, subject, message)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("SQL Prepare Error: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $name,
        $email,
        $subject,
        $message
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
            alert('Message sent successfully!');
            window.location.href = 'contact.php';
        </script>";
        exit;
    } else {
        die("Insert Error: " . mysqli_stmt_error($stmt));
    }

} else {
    echo "Invalid request.";
}
?>
