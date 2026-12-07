
<?php
include("database/config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];
$error = "";

// Get cart products
$stmt = mysqli_prepare($conn, "
    SELECT cart.product_id, cart.quantity, products.price
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id = ?
");

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$items = mysqli_fetch_all($result, MYSQLI_ASSOC);

if (empty($items)) {
    header("Location: cart.php");
    exit();
}

// Calculate total
$total = 0;
foreach ($items as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Handle confirmation
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $table_number = $_POST['table_number'] ?? '';

    $allowed_tables = [
        'Table 1', 'Table 2', 'Table 3', 'Table 4',
        'Table 5', 'Table 6', 'Table 7', 'Table 8'
    ];

    if (!in_array($table_number, $allowed_tables, true)) {
        $error = "Please select a valid table.";
    } else {

        mysqli_begin_transaction($conn);

        try {
            // Create order with table number
            $order_stmt = mysqli_prepare($conn, "
                INSERT INTO orders
                (user_id, total_price, payment_method, status, table_number)
                VALUES (?, ?, 'Cash', 'Pending', ?)
            ");

            mysqli_stmt_bind_param(
                $order_stmt,
                "ids",
                $user_id,
                $total,
                $table_number
            );

            if (!mysqli_stmt_execute($order_stmt)) {
                throw new Exception(mysqli_error($conn));
            }

            $order_id = mysqli_insert_id($conn);

            // Insert order details
            $detail_stmt = mysqli_prepare($conn, "
                INSERT INTO order_details
                (order_id, product_id, quantity, price, subtotal)
                VALUES (?, ?, ?, ?, ?)
            ");

            foreach ($items as $item) {
                $product_id = (int)$item['product_id'];
                $quantity = (int)$item['quantity'];
                $price = (float)$item['price'];
                $subtotal = $price * $quantity;

                mysqli_stmt_bind_param(
                    $detail_stmt,
                    "iiidd",
                    $order_id,
                    $product_id,
                    $quantity,
                    $price,
                    $subtotal
                );

                if (!mysqli_stmt_execute($detail_stmt)) {
                    throw new Exception(mysqli_error($conn));
                }
            }

            // Empty cart only after successful order
            $delete_stmt = mysqli_prepare(
                $conn,
                "DELETE FROM cart WHERE user_id = ?"
            );

            mysqli_stmt_bind_param($delete_stmt, "i", $user_id);

            if (!mysqli_stmt_execute($delete_stmt)) {
                throw new Exception(mysqli_error($conn));
            }

            mysqli_commit($conn);

            echo "<script>
                alert('Order placed successfully!');
                window.location.href = 'cart.php';
            </script>";
            exit();

        } catch (Exception $e) {
            mysqli_rollback($conn);
            $error = "Order failed: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Order - Bella Italiano</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #141110;
            color: #f3ede4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .checkout-box {
            background: #25211e;
            padding: 35px;
            border-radius: 15px;
            width: 90%;
            max-width: 430px;
            text-align: center;
        }

        h1 { color: #d4af37; }

        select {
            width: 100%;
            padding: 13px;
            margin: 20px 0;
            border-radius: 7px;
            font-size: 16px;
        }

        button {
            background: #7a8c3a;
            color: white;
            border: none;
            padding: 14px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }

        .back {
            display: block;
            margin-top: 18px;
            color: #d4af37;
        }

        .error { color: #ff7777; }
    </style>

<link rel="stylesheet" href="/css/responsive.css">
</head>

<body>

<div class="checkout-box">

    <h1>Confirm Your Order</h1>

    <p>Total: <strong>
        <?php echo number_format($total, 2); ?>
    </strong></p>

    <?php if ($error !== ""): ?>
        <p class="error">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="checkout.php">

        <label for="table_number">Choose Your Table</label>

        <select name="table_number" id="table_number" required>
            <option value="">-- Select a Table --</option>

            <?php for ($i = 1; $i <= 8; $i++): ?>
                <option value="Table <?php echo $i; ?>">
                    Table <?php echo $i; ?>
                </option>
            <?php endfor; ?>

        </select>

        <button type="submit">
            Confirm Order
        </button>

    </form>

    <a class="back" href="cart.php">Back to Cart</a>

</div>

</body>
</html>
