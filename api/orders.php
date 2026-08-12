<?php

header("Content-Type: application/json");

require_once "../config/database.php";

$method = $_SERVER["REQUEST_METHOD"];

if ($method === "POST") {

    createOrder();

} elseif ($method === "GET") {

    getOrders();

} else {

    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Method not allowed."
    ]);
}


function createOrder() {

    global $pdo;

    $data =
        json_decode(
            file_get_contents("php://input"),
            true
        );

    if (
        !isset($data["items"]) ||
        !is_array($data["items"]) ||
        count($data["items"]) === 0
    ) {

        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "No items in order."
        ]);

        return;
    }

    $tableNumber =
        $data["table_number"] ?? null;

    try {

        $pdo->beginTransaction();

        $total = 0;

        $validatedItems = [];

        foreach ($data["items"] as $item) {

            $productId =
                intval($item["product_id"]);

            $quantity =
                intval($item["quantity"]);

            if ($quantity <= 0) {
                throw new Exception(
                    "Invalid quantity."
                );
            }

            $stmt = $pdo->prepare("
                SELECT id, name, price
                FROM products
                WHERE id = ?
                AND available = 1
            ");

            $stmt->execute([$productId]);

            $product =
                $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$product) {

                throw new Exception(
                    "Product not found."
                );
            }

            $subtotal =
                $product["price"] * $quantity;

            $total += $subtotal;

            $validatedItems[] = [
                "product_id" => $product["id"],
                "quantity" => $quantity,
                "price" => $product["price"]
            ];
        }

        $orderNumber =
            "ORD-" .
            date("YmdHis") .
            rand(100, 999);

        $stmt = $pdo->prepare("
            INSERT INTO orders
            (
                order_number,
                table_number,
                total_amount
            )
            VALUES (?, ?, ?)
        ");

        $stmt->execute([
            $orderNumber,
            $tableNumber,
            $total
        ]);

        $orderId =
            $pdo->lastInsertId();

        $stmt = $pdo->prepare("
            INSERT INTO order_items
            (
                order_id,
                product_id,
                quantity,
                price
            )
            VALUES (?, ?, ?, ?)
        ");

        foreach ($validatedItems as $item) {

            $stmt->execute([
                $orderId,
                $item["product_id"],
                $item["quantity"],
                $item["price"]
            ]);
        }

        $pdo->commit();

        echo json_encode([
            "success" => true,
            "order_id" => $orderId,
            "order_number" => $orderNumber,
            "total" => $total
        ]);

    } catch (Exception $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => $e->getMessage()
        ]);
    }
}


function getOrders() {

    global $pdo;

    try {

        $stmt = $pdo->query("
            SELECT
                id,
                order_number,
                table_number,
                total_amount,
                payment_status,
                order_status,
                created_at
            FROM orders
            ORDER BY created_at DESC
        ");

        $orders =
            $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            "success" => true,
            "orders" => $orders
        ]);

    } catch (PDOException $e) {

        http_response_code(500);

        echo json_encode([
            "success" => false,
            "message" => "Failed to retrieve orders."
        ]);
    }
}