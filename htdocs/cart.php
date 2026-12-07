
<?php
include("database/config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];

// =====================================
// 1. GET CART PRODUCTS
// =====================================

$stmt = mysqli_prepare($conn, "
    SELECT cart.*, products.name, products.image, products.price
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id = ?
");

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$cart_items = [];
$total = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $cart_items[] = $row;
    $total += $row['price'] * $row['quantity'];
}

// =====================================
// 2. GET CURRENT ACTIVE ORDER
// =====================================

$order_stmt = mysqli_prepare($conn, "
    SELECT *
    FROM orders
    WHERE user_id = ?
    AND status IN (
        'Pending',
        'Accepted',
        'Preparing',
        'Ready',
        'Rejected'
    )
    ORDER BY id DESC
    LIMIT 1
");

mysqli_stmt_bind_param($order_stmt, "i", $user_id);
mysqli_stmt_execute($order_stmt);

$order_result = mysqli_stmt_get_result($order_stmt);
$active_order = mysqli_fetch_assoc($order_result);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Your Basket - Bella Italiano</title>

<style>

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f4f4;
}

.container {
    width: 90%;
    margin: 40px auto;
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-sizing: border-box;
}

h1 {
    color: #0d3b2e;
    text-align: center;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #0d3b2e;
    color: white;
    padding: 15px;
}

td {
    padding: 15px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

img {
    width: 90px;
    height: 70px;
    object-fit: cover;
    border-radius: 10px;
}

.qty-btn {
    padding: 6px 12px;
    background: #0d3b2e;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

.delete {
    background: #b22222;
    color: white;
    padding: 8px 12px;
    text-decoration: none;
    border-radius: 5px;
}

.checkout {
    display: inline-block;
    background: #b22222;
    color: white;
    padding: 15px 25px;
    text-decoration: none;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    font-size: 15px;
}

.total {
    text-align: right;
    font-size: 25px;
    font-weight: bold;
}

/* ORDER STATUS */

.order-status {
    text-align: center;
    padding: 25px;
    margin: 25px 0;
    background: #f8f5ef;
    border-radius: 15px;
}

.order-status h2 {
    color: #0d3b2e;
}

.status-pending {
    color: #b7791f;
}

.status-accepted,
.status-preparing {
    color: #0d7a46;
}

.status-ready {
    color: #2874a6;
}

.status-rejected {
    color: #b22222;
}

#countdown {
    font-size: 38px;
    font-weight: bold;
    color: #0d3b2e;
    margin: 15px;
}

.empty {
    text-align: center;
    padding: 30px;
    color: #777;
    font-size: 18px;
}

@media(max-width: 700px) {

    .container {
        width: 95%;
        padding: 12px;
        overflow-x: auto;
    }

    table {
        min-width: 650px;
    }
}

</style>


<link rel="stylesheet" href="/css/responsive.css">
</head>

<body>

<div class="container">

<h1>Your Basket 🛒</h1>


<!-- =====================================
     3. ORDER STATUS
====================================== -->

<?php if ($active_order): ?>

<div class="order-status">

    <h2>
        Order #<?php echo (int)$active_order['id']; ?>
    </h2>

    <?php if ($active_order['status'] == 'Pending'): ?>

        <h3 class="status-pending">
            ⏳ Your order is waiting for confirmation
        </h3>

        <p>Please wait for the chef to confirm your order.</p>


    <?php elseif ($active_order['status'] == 'Accepted'): ?>

        <h3 class="status-accepted">
            ✓ Your order is accepted!
        </h3>

        <p>The chef is getting ready to prepare your order.</p>


    <?php elseif ($active_order['status'] == 'Preparing'): ?>

        <h3 class="status-preparing">
            Your order is being prepared!
        </h3>

        <?php

        $duration = (int)$active_order['prep_seconds'];
        $started = $active_order['started_at'];

        if ($duration > 0 && !empty($started)) {

            $deadline = strtotime($started) + $duration;
            $remaining = max(0, $deadline - time());

        ?>

            <div
                id="countdown"
                data-deadline="<?php echo $deadline; ?>">
                Loading...
            </div>

            <p>Time remaining</p>

        <?php } else { ?>

            <p>Waiting for the chef to start the timer.</p>

        <?php } ?>


<?php elseif ($active_order['status'] == 'Ready'): ?>

    <h3 class="status-ready">
        🔔 Your order is ready!
    </h3>

    <p>Please proceed with your payment.</p>

    <a class="checkout"
       href="reviews.php?order_id=<?php echo (int)$active_order['id']; ?>">
        Payment & Rate Us
    </a>


    <?php elseif ($active_order['status'] == 'Rejected'): ?>

        <h3 class="status-rejected">
            ✕ Your order has been refused.
        </h3>

        <p>Sorry! The chef couldn't accept your order.</p>

        <a href="menu.php" class="checkout">
            Order Again
        </a>

    <?php endif; ?>

</div>

<?php endif; ?>


<!-- =====================================
     4. CART PRODUCTS
====================================== -->

<?php if (count($cart_items) > 0): ?>

<table>

<tr>
    <th>Image</th>
    <th>Name</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Subtotal</th>
    <th>Action</th>
</tr>

<?php foreach ($cart_items as $row):

    $subtotal = $row['price'] * $row['quantity'];

?>

<tr>

    <td>
        <img
            src="images/<?php echo htmlspecialchars($row['image']); ?>"
            alt="<?php echo htmlspecialchars($row['name']); ?>">
    </td>

    <td>
        <?php echo htmlspecialchars($row['name']); ?>
    </td>

    <td>
        £<?php echo number_format($row['price'], 2); ?>
    </td>

    <td>

        <a class="qty-btn"
           href="update_cart.php?id=<?php echo (int)$row['id']; ?>&action=minus">
           -
        </a>

        <?php echo (int)$row['quantity']; ?>

        <a class="qty-btn"
           href="update_cart.php?id=<?php echo (int)$row['id']; ?>&action=plus">
           +
        </a>

    </td>

    <td>
        £<?php echo number_format($subtotal, 2); ?>
    </td>

    <td>

        <a class="delete"
           href="remove_cart.php?id=<?php echo (int)$row['id']; ?>"
           onclick="return confirm('Remove this product?')">
           Delete
        </a>

    </td>

</tr>

<?php endforeach; ?>

</table>

<br>

<div class="total">
    Total: £<?php echo number_format($total, 2); ?>
</div>

<br>

<a class="checkout" href="checkout.php">
    Confirm Order
</a>


<?php else: ?>

<div class="empty">

    <h2>Your basket is empty 🛒</h2>

    <p>Add some delicious Italian food to your basket!</p>

    <a class="checkout" href="menu.php">
        Explore Menu
    </a>

</div>

<?php endif; ?>

</div>


<!-- =====================================
     5. COUNTDOWN
====================================== -->

<script>

const countdown = document.getElementById("countdown");

if (countdown) {

    const deadline = Number(countdown.dataset.deadline);

    function updateCountdown() {

        const now = Math.floor(Date.now() / 1000);
        const remaining = Math.max(0, deadline - now);

        const minutes = Math.floor(remaining / 60);
        const seconds = remaining % 60;

        countdown.textContent =
            String(minutes).padStart(2, "0") + ":" +
            String(seconds).padStart(2, "0");

        if (remaining === 0) {
            countdown.textContent = "00:00";
        }
    }

    updateCountdown();

    setInterval(updateCountdown, 1000);
}

</script>

<?php if ($active_order && in_array($active_order['status'], ['Pending','Accepted','Preparing'])): ?>
<script>
// Rafraichit la page pour suivre l'etat de la commande (cuisine)
setTimeout(function(){ location.reload(); }, 10000);
</script>
<?php endif; ?>

</body>
</html>
