<?php
// API pour l'interface cuisine (ESP32) - meme protocole que l'ancienne fonction Netlify.
//  GET  -> {"success":true,"orders":{"Order12":{...}}}   (commandes Pending)
//  POST -> JSON {"action":"accept|reject|start|ready","orderId":"Order12","prepSeconds":600}
require_once __DIR__ . "/../database/config.php";
header("Content-Type: application/json; charset=utf-8");

$token = $_SERVER['HTTP_X_ESP32_TOKEN'] ?? ($_GET['key'] ?? '');
if (!defined('ESP32_API_KEY') || !hash_equals(ESP32_API_KEY, (string)$token)) {
    http_response_code(401);
    echo json_encode(["success" => false, "error" => "unauthorized"]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $res = mysqli_query($conn, "
        SELECT o.id, o.created_at, u.fullname
        FROM orders o
        LEFT JOIN users u ON u.id = o.user_id
        WHERE o.status = 'Pending'
        ORDER BY o.id ASC
        LIMIT 30
    ");
    $orders = new stdClass();
    while ($o = mysqli_fetch_assoc($res)) {
        $oid = (int)$o['id'];
        $items = [];
        $r2 = mysqli_query($conn, "
            SELECT p.name, d.quantity
            FROM order_details d
            JOIN products p ON p.id = d.product_id
            WHERE d.order_id = $oid
        ");
        while ($i = mysqli_fetch_assoc($r2)) {
            $items[] = ["name" => $i['name'], "quantity" => (int)$i['quantity']];
        }
        $name = trim((string)$o['fullname']);
        $orders->{"Order" . $oid} = [
            "status" => "pending",
            "tableNumber" => $name !== '' ? mb_substr($name, 0, 14) : "N/A",
            "orderTimeFormatted" => $o['created_at'] ? date("H:i", strtotime($o['created_at'])) : "",
            "items" => $items,
        ];
    }
    echo json_encode(["success" => true, "orders" => $orders]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = json_decode(file_get_contents("php://input"), true) ?: [];
    $action = $in['action'] ?? '';
    $id = (int)preg_replace('/\D/', '', (string)($in['orderId'] ?? ''));
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(["success" => false, "error" => "bad orderId"]);
        exit;
    }

    if ($action === 'accept' || $action === 'reject' || $action === 'ready') {
        $status = ['accept' => 'Accepted', 'reject' => 'Rejected', 'ready' => 'Ready'][$action];
        $stmt = mysqli_prepare($conn, "UPDATE orders SET status=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "si", $status, $id);
    } elseif ($action === 'start') {
        $secs = max(0, (int)($in['prepSeconds'] ?? 0));
        $now = date('Y-m-d H:i:s');
        $status = 'Preparing';
        $stmt = mysqli_prepare($conn, "UPDATE orders SET status=?, prep_seconds=?, started_at=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "sisi", $status, $secs, $now, $id);
    } else {
        http_response_code(400);
        echo json_encode(["success" => false, "error" => "unknown action"]);
        exit;
    }
    mysqli_stmt_execute($stmt);
    echo json_encode(["success" => true]);
    exit;
}

http_response_code(405);
echo json_encode(["success" => false, "error" => "method not allowed"]);
