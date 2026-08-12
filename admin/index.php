<?php

require_once "../config/database.php";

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

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

    <link
        rel="stylesheet"
        href="../css/style.css">

</head>

<body>

<header class="admin-header">

    <h1>🍔 Restaurant Admin</h1>

    <a href="../index.html">
        View Menu
    </a>

</header>

<main class="admin-container">

    <h2>Orders</h2>

    <div class="stats">

        <div class="stat-card">

            <h3>
                <?= count($orders) ?>
            </h3>

            <p>Total Orders</p>

        </div>

        <div class="stat-card">

            <h3>
                <?=
                    count(
                        array_filter(
                            $orders,
                            fn($o) =>
                                $o["order_status"]
                                === "pending"
                        )
                    )
                ?>
            </h3>

            <p>Pending</p>

        </div>

        <div class="stat-card">

            <h3>
                <?=
                    count(
                        array_filter(
                            $orders,
                            fn($o) =>
                                $o["payment_status"]
                                === "paid"
                        )
                    )
                ?>
            </h3>

            <p>Paid</p>

        </div>

    </div>


    <div class="table-container">

        <table>

            <thead>

                <tr>

                    <th>Order</th>
                    <th>Table</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Order Status</th>
                    <th>Date</th>
                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

            <?php foreach ($orders as $order): ?>

                <tr>

                    <td>
                        <?= htmlspecialchars(
                            $order["order_number"]
                        ) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars(
                            $order["table_number"]
                        ) ?>
                    </td>

                    <td>
                        ₱<?= number_format(
                            $order["total_amount"],
                            2
                        ) ?>
                    </td>

                    <td>

                        <span class="status
                            <?= $order[
                                "payment_status"
                            ] ?>">

                            <?= ucfirst(
                                $order[
                                    "payment_status"
                                ]
                            ) ?>

                        </span>

                    </td>

                    <td>

                        <span class="status
                            <?= $order[
                                "order_status"
                            ] ?>">

                            <?= ucfirst(
                                $order[
                                    "order_status"
                                ]
                            ) ?>

                        </span>

                    </td>

                    <td>
                        <?= $order["created_at"] ?>
                    </td>

                    <td>

                        <form
                            action="update_order.php"
                            method="POST">

                            <input
                                type="hidden"
                                name="order_id"
                                value="<?= $order["id"] ?>">

                            <select
                                name="payment_status">

                                <option
                                    value="pending"
                                    <?= $order[
                                        "payment_status"
                                    ] === "pending"
                                        ? "selected"
                                        : "" ?>>

                                    Pending

                                </option>

                                <option
                                    value="paid"
                                    <?= $order[
                                        "payment_status"
                                    ] === "paid"
                                        ? "selected"
                                        : "" ?>>

                                    Paid

                                </option>

                                <option
                                    value="failed"
                                    <?= $order[
                                        "payment_status"
                                    ] === "failed"
                                        ? "selected"
                                        : "" ?>>

                                    Failed

                                </option>

                            </select>


                            <select
                                name="order_status">

                                <option
                                    value="pending"
                                    <?= $order[
                                        "order_status"
                                    ] === "pending"
                                        ? "selected"
                                        : "" ?>>

                                    Pending

                                </option>

                                <option
                                    value="preparing"
                                    <?= $order[
                                        "order_status"
                                    ] === "preparing"
                                        ? "selected"
                                        : "" ?>>

                                    Preparing

                                </option>

                                <option
                                    value="ready"
                                    <?= $order[
                                        "order_status"
                                    ] === "ready"
                                        ? "selected"
                                        : "" ?>>

                                    Ready

                                </option>

                                <option
                                    value="completed"
                                    <?= $order[
                                        "order_status"
                                    ] === "completed"
                                        ? "selected"
                                        : "" ?>>

                                    Completed

                                </option>

                                <option
                                    value="cancelled"
                                    <?= $order[
                                        "order_status"
                                    ] === "cancelled"
                                        ? "selected"
                                        : "" ?>>

                                    Cancelled

                                </option>

                            </select>

                            <button type="submit">
                                Update
                            </button>

                        </form>

                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</main>

</body>
</html>