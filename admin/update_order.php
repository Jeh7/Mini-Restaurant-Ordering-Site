<?php

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    /*
     * AJAX / JSON request
     */
    if (
        isset($_SERVER["CONTENT_TYPE"]) &&
        str_contains(
            $_SERVER["CONTENT_TYPE"],
            "application/json"
        )
    ) {

        header("Content-Type: application/json");

        $data =
            json_decode(
                file_get_contents("php://input"),
                true
            );

        $orderId =
            intval($data["order_id"] ?? 0);

        $paymentStatus =
            $data["payment_status"] ?? null;

        $orderStatus =
            $data["order_status"] ?? null;

    } else {

        /*
         * Admin form request
         */

        $orderId =
            intval(
                $_POST["order_id"] ?? 0
            );

        $paymentStatus =
            $_POST["payment_status"] ?? null;

        $orderStatus =
            $_POST["order_status"] ?? null;
    }


    if ($orderId <= 0) {

        if (
            isset($_SERVER["CONTENT_TYPE"]) &&
            str_contains(
                $_SERVER["CONTENT_TYPE"],
                "application/json"
            )
        ) {

            http_response_code(400);

            echo json_encode([
                "success" => false,
                "message" => "Invalid order."
            ]);

        } else {

            header(
                "Location: index.php"
            );
        }

        exit;
    }


    try {

        if ($paymentStatus !== null) {

            $allowedPayments = [
                "pending",
                "paid",
                "failed"
            ];

            if (
                !in_array(
                    $paymentStatus,
                    $allowedPayments
                )
            ) {

                throw new Exception(
                    "Invalid payment status."
                );
            }

            $stmt = $pdo->prepare("
                UPDATE orders
                SET payment_status = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $paymentStatus,
                $orderId
            ]);
        }


        if ($orderStatus !== null) {

            $allowedStatuses = [
                "pending",
                "preparing",
                "ready",
                "completed",
                "cancelled"
            ];

            if (
                !in_array(
                    $orderStatus,
                    $allowedStatuses
                )
            ) {

                throw new Exception(
                    "Invalid order status."
                );
            }

            $stmt = $pdo->prepare("
                UPDATE orders
                SET order_status = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $orderStatus,
                $orderId
            ]);
        }


        /*
         * Return JSON for payment simulation
         */
        if (
            isset($_SERVER["CONTENT_TYPE"]) &&
            str_contains(
                $_SERVER["CONTENT_TYPE"],
                "application/json"
            )
        ) {

            header("Content-Type: application/json");

            echo json_encode([
                "success" => true,
                "message" =>
                    "Order updated successfully."
            ]);

            exit;
        }


        /*
         * Return to dashboard
         */
        header(
            "Location: index.php"
        );

        exit;


    } catch (Exception $e) {

        if (
            isset($_SERVER["CONTENT_TYPE"]) &&
            str_contains(
                $_SERVER["CONTENT_TYPE"],
                "application/json"
            )
        ) {

            header(
                "Content-Type: application/json"
            );

            http_response_code(400);

            echo json_encode([
                "success" => false,
                "message" => $e->getMessage()
            ]);

        } else {

            echo "Error: " .
                htmlspecialchars(
                    $e->getMessage()
                );
        }
    }
}