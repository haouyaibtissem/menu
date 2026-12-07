
<?php
include("database/config.php");

// User must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];

// Get order ID
$order_id = isset($_GET['order_id'])
    ? (int) $_GET['order_id']
    : (int) ($_POST['order_id'] ?? 0);

$error = "";
$success = false;

// Check that the order belongs to this user and is Ready
$stmt = mysqli_prepare($conn, "
    SELECT id, status
    FROM orders
    WHERE id = ? AND user_id = ? AND status = 'Ready'
    LIMIT 1
");

mysqli_stmt_bind_param($stmt, "ii", $order_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$order) {
    die("This order is not available for review.");
}

// Check whether this order already has a review
$stmt = mysqli_prepare($conn, "
    SELECT id FROM reviews WHERE order_id = ? LIMIT 1
");
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$existing = mysqli_stmt_get_result($stmt);
$already_reviewed = mysqli_num_rows($existing) > 0;
mysqli_stmt_close($stmt);

if ($already_reviewed) {
    die("You have already reviewed this order.");
}

// Save review
if (isset($_POST['send'])) {

    $rating = (int) $_POST['rating'];
    $comment = trim($_POST['comment']);

    if ($rating < 1 || $rating > 5 || $comment === "") {
        $error = "Please enter a valid rating and comment.";
    } else {

        $stmt = mysqli_prepare($conn, "
            INSERT INTO reviews (user_id, order_id, rating, comment)
            VALUES (?, ?, ?, ?)
        ");

        mysqli_stmt_bind_param(
            $stmt,
            "iiis",
            $user_id,
            $order_id,
            $rating,
            $comment
        );

        if (mysqli_stmt_execute($stmt)) {
            $success = true;
        } else {
            $error = "Unable to save your review. Please try again.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="UTF-8">
<title>Review Bella Italiano</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
}

.box {
    width: 450px;
    max-width: 90%;
    background: white;
    margin: 50px auto;
    padding: 30px;
    border-radius: 15px;
    box-sizing: border-box;
}

h1 {
    text-align: center;
    color: #0d3b2e;
}

input, textarea, select {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    box-sizing: border-box;
}

button {
    width: 100%;
    padding: 15px;
    background: #0d3b2e;
    color: white;
    border: none;
    cursor: pointer;
    border-radius: 6px;
}

.message {
    text-align: center;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 6px;
}

.error {
    background: #ffe0e0;
    color: #a00000;
}

.success {
    background: #e0f4e8;
    color: #0d3b2e;
}

.stars {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin: 15px 0;
}

.stars input {
    display: none;
}

.stars label {
    font-size: 35px;
    color: #ccc;
    cursor: pointer;
}

.stars label.active {
    color: #d4a017;
}
</style>

<link rel="stylesheet" href="/css/responsive.css">
</head>

<body>

<div class="box">

<h1>Rate Us ⭐</h1>

<?php if ($success): ?>

    <div class="message success">
        Thank you for your review!
    </div>

    <a href="index.php">Back to Home</a>

<?php else: ?>

    <?php if ($error !== ""): ?>
        <div class="message error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <p>Order #<?php echo $order_id; ?></p>

    <form method="POST">

        <input type="hidden" name="order_id"
               value="<?php echo $order_id; ?>">

        <div class="stars">
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <input type="radio"
                       id="star<?php echo $i; ?>"
                       name="rating"
                       value="<?php echo $i; ?>"
                       required>

                <label for="star<?php echo $i; ?>">★</label>
            <?php endfor; ?>
        </div>

        <textarea name="comment"
                  placeholder="Your comment"
                  required></textarea>

        <button type="submit" name="send">
            Send Review
        </button>

    </form>

<?php endif; ?>

</div>

<script>
const stars = document.querySelectorAll('.stars input');

stars.forEach((star) => {
    star.addEventListener('change', () => {
        stars.forEach((item) => {
            const label = document.querySelector(
                'label[for="' + item.id + '"]'
            );

            label.classList.toggle(
                'active',
                Number(item.value) <= Number(star.value)
            );
        });
    });
});
</script>

</body>
</html>
