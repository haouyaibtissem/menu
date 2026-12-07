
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

/* ================================
   CART RESPONSIVE DESIGN
================================ */

/* Tablet */
@media (max-width: 900px) {

    .container {
        width: 94%;
        margin: 25px auto;
        padding: 22px;
    }

    h1 {
        font-size: 27px;
    }

    th, td {
        padding: 12px 9px;
        font-size: 14px;
    }

    img {
        width: 75px;
        height: 65px;
    }
}

/* Mobile */
@media (max-width: 600px) {

    body {
        background: #f7f3eb;
    }

    .container {
        width: 94%;
        margin: 15px auto;
        padding: 16px 12px;
        border-radius: 12px;
        overflow: hidden;
    }

    h1 {
        font-size: 23px;
        margin: 10px 0 22px;
        
    }

    /* Cart table */
    table {
        display: block;
        width: 100%;
        overflow-x: auto;
        white-space: nowrap;
        border-collapse: collapse;
        -webkit-overflow-scrolling: touch;
    }

    table th {
        padding: 12px 10px;
        font-size: 12px;
        
    }

    table td {
        padding: 12px 10px;
        font-size: 13px;
    }

    img {
        width: 65px;
        height: 60px;
        border-radius: 8px;
    }

    /* Quantity buttons */
    .qty-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 28px;
        min-height: 28px;
        padding: 5px;
        
        border-radius: 6px;
    }

    /* Delete button */
    .delete {
        display: inline-block;
        padding: 8px 11px;
        font-size: 12px;
        
        border-radius: 7px;
    }

    /* Total */
    .total {
        font-size: 21px;
        text-align: right;
        margin-top: 15px;
        
    }

    /* Checkout */
    .checkout {
        display: block;
        width: 100%;
        box-sizing: border-box;
        text-align: center;
        padding: 14px 12px;
        font-size: 14px;
        border-radius: 9px;
        
        margin-top: 12px;
    }

    /* Order status */
    .order-status {
        padding: 18px 12px;
        margin: 18px 0;
        border-radius: 12px;
    }

    .order-status h2 {
        font-size: 20px;
    }

    .order-status h3 {
        font-size: 16px;
        line-height: 1.5;
    }

    .order-status p {
        font-size: 13px;
        line-height: 1.6;
    }

    #countdown {
        font-size: 32px;
        margin: 12px;
    }

    .empty {
        padding: 20px 8px;
        font-size: 15px;
    }

    .empty h2 {
        font-size: 20px;
    }

}

/* Small phones */
@media (max-width: 360px) {

    .container {
        width: 96%;
        padding: 12px 8px;
    }

    h1 {
        font-size: 20px;
    }

    .total {
        font-size: 18px;
    }

    #countdown {
        font-size: 27px;
    }
}

</style>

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

    <h3 class="status-ready">🔔 Your order is ready!</h3>
    <p>Please proceed with your payment.</p>

    <button type="button" id="enableSoundBtn" class="checkout">
        🔊 Enable sound notification
    </button>

    <a class="checkout"
       href="reviews.php?order_id=<?php echo (int)$active_order['id']; ?>">
        Payment & Rate Us
    </a>
<?php endif; ?>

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
<script>
/* ==============READY SOUND========== */

const orderStatus = <?php echo json_encode($active_order['status'] ?? ''); ?>;
const orderId = <?php echo json_encode((string)($active_order['id'] ?? '')); ?>;

let audioContext = null;

const soundButton = document.getElementById("enableSoundBtn");

const soundKey = "bella_ready_sound_order_" + orderId;

function playReadySound() {

    return new Promise(async (resolve, reject) => {

        try {

            const AudioContextClass =
                window.AudioContext || window.webkitAudioContext;

            if (!AudioContextClass) {
                reject("Audio is not supported by this browser.");
                return;
            }

            if (!audioContext) {
                audioContext = new AudioContextClass();
            }

            if (audioContext.state === "suspended") {
                await audioContext.resume();
            }

            const oscillator = audioContext.createOscillator();
            const gain = audioContext.createGain();

            oscillator.connect(gain);
            gain.connect(audioContext.destination);

            oscillator.type = "sine";
            oscillator.frequency.setValueAtTime(
                880,
                audioContext.currentTime
            );

            gain.gain.setValueAtTime(
                0.25,
                audioContext.currentTime
            );

            gain.gain.exponentialRampToValueAtTime(
                0.001,
                audioContext.currentTime + 0.7
            );

            oscillator.start();

            oscillator.stop(audioContext.currentTime + 0.7);

            oscillator.onended = () => {
                resolve();
            };

        } catch (error) {
            reject(error);
        }

    });
}


/* Play notification only once for this order */

async function notifyOrderReady() {

    if (orderStatus !== "Ready" || !orderId) {
        return;
    }

    // Don't play again if this order was already announced
    if (localStorage.getItem(soundKey) === "played") {
        return;
    }

    try {

        await playReadySound();

        // Save only after successful playback
        localStorage.setItem(soundKey, "played");

        if (soundButton) {
            soundButton.textContent = "✓ Sound notification enabled";
        }

    } catch (error) {

        console.log("Sound notification needs user interaction:", error);

        if (soundButton) {
            soundButton.textContent = "🔊 Click to hear notification";
        }

    }
}


/* Enable sound after the user clicks */

if (soundButton) {

    soundButton.addEventListener("click", async function () {

        try {

            await playReadySound();

            localStorage.setItem("bellaSoundEnabled", "yes");

            if (orderStatus === "Ready" && orderId) {
                localStorage.setItem(soundKey, "played");
            }

            soundButton.textContent = "✓ Sound is working";

        } catch (error) {

            console.error("Sound error:", error);

            soundButton.textContent = "Sound could not be enabled";

        }

    });

}


/* Check order status when page loads */

document.addEventListener("DOMContentLoaded", function () {
    notifyOrderReady();
});

</script>

</body>
</html>
