<?php
require_once('connection.php');

// 1. Save Multiple Orders for One Table
if (isset($_POST['submit_order'])) {
    $table_id   = $_POST['table_id'];   // Single selected table ID
    $item_ids   = $_POST['item_id'];    // Array of selected item IDs
    $quantities = $_POST['quantity'];   // Array of quantities

    // Loop through each food item row
    for ($i = 0; $i < count($item_ids); $i++) {
        $item_id  = $item_ids[$i];
        $quantity = $quantities[$i];

        // Fetch item price from the database
        $item_query  = mysqli_query($conn, "SELECT price FROM items WHERE item_id = $item_id");
        $item_data   = mysqli_fetch_assoc($item_query);
        $total_price = $item_data['price'] * $quantity;

        // Insert into orders table
        $sql = "INSERT INTO orders (table_id, item_id, quantity, total_price) 
                VALUES ($table_id, $item_id, $quantity, $total_price)";
        mysqli_query($conn, $sql);
    }

    // Update the selected table's status to occupied
    mysqli_query($conn, "UPDATE `tables` SET status = 'occupied' WHERE table_id = $table_id");

    header("Location: order.php");
    exit();
}

// 2. Mark All Unpaid Orders of a Table as Paid and Free the Table
if (isset($_GET['pay_table_id'])) {
    $table_id = $_GET['pay_table_id'];

    // Update all pending orders for this table to 'paid'
    mysqli_query($conn, "UPDATE orders SET order_status = 'paid' WHERE table_id = $table_id AND order_status != 'paid'");

    // Set the table status back to 'available'
    mysqli_query($conn, "UPDATE `tables` SET status = 'available' WHERE table_id = $table_id");

    header("Location: order.php");
    exit();
}

// 3. Cancel All Unpaid Orders of a Table and Free the Table
if (isset($_GET['cancel_table_id'])) {
    $table_id = $_GET['cancel_table_id'];

    // Delete all unpaid orders for this table
    mysqli_query($conn, "DELETE FROM orders WHERE table_id = $table_id AND order_status != 'paid'");

    // Set the table status back to 'available'
    mysqli_query($conn, "UPDATE `tables` SET status = 'available' WHERE table_id = $table_id");

    header("Location: order.php");
    exit();
}

// 4. Fetch Data for Dropdowns
$tables_result = mysqli_query($conn, "SELECT * FROM `tables`");
$items_result  = mysqli_query($conn, "SELECT * FROM items");

// 5. Fetch Grouped Orders (Combines multiple items for the same table into 1 row)
$orders_result = mysqli_query($conn, "
    SELECT 
        orders.table_id,
        `tables`.table_number,
        GROUP_CONCAT(CONCAT(items.item_name, ' (x', orders.quantity, ')') SEPARATOR ', ') AS ordered_items,
        SUM(orders.quantity) AS total_qty,
        SUM(orders.total_price) AS grand_total,
        orders.order_status
    FROM orders
    JOIN `tables` ON orders.table_id = `tables`.table_id
    JOIN items ON orders.item_id = items.item_id
    GROUP BY orders.table_id, orders.order_status
    ORDER BY MAX(orders.order_id) DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Orders Management</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 30px 15px;
            color: #333;
        }

        /* Center the entire page content */
        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        /* Navigation bar */
        .nav {
            text-align: center;
            margin-bottom: 25px;
        }
        .nav a {
            display: inline-block;
            margin: 0 10px;
            padding: 8px 16px;
            text-decoration: none;
            color: #2c3e50;
            background: #e9ecef;
            border-radius: 5px;
            font-weight: bold;
        }
        .nav a:hover {
            background: #dce1e6;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 25px;
        }
        h2 {
            margin-top: 0;
            color: #34495e;
            font-size: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        /* White card box */
        .box {
            background: #ffffff;
            padding: 25px;
            margin-bottom: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        /* Single Table Selection at Top */
        .table-select-group {
            margin-bottom: 18px;
        }
        .table-select-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
            color: #2c3e50;
        }
        .table-select-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            height: 42px;
        }

        /* Row layout for Food Item, Quantity, and + button */
        .order-row {
            display: flex;
            gap: 12px;
            margin-bottom: 12px;
            align-items: center;
        }
        .order-row select {
            flex: 1;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            height: 42px;
        }
        .order-row input {
            width: 110px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            height: 42px;
            text-align: center;
        }

        /* Plus and Minus buttons */
        .plus-btn, .remove-btn {
            width: 42px;
            height: 42px;
            color: white;
            border: none;
            font-size: 20px;
            font-weight: bold;
            cursor: pointer;
            border-radius: 5px;
        }
        .plus-btn {
            background-color: #007bff;
        }
        .plus-btn:hover {
            background-color: #0069d9;
        }
        .remove-btn {
            background-color: #dc3545;
        }
        .remove-btn:hover {
            background-color: #c82333;
        }

        /* Centered Submit Button */
        .submit-wrapper {
            text-align: center;
            margin-top: 18px;
        }
        .submit-btn {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 12px 35px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
        }
        .submit-btn:hover {
            background-color: #218838;
        }

        /* Orders Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #e0e0e0;
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #f8f9fa;
            color: #2c3e50;
        }

        /* Action Buttons (Paid and Cancel) */
        .pay-link, .cancel-link {
            display: inline-block;
            padding: 6px 10px;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 13px;
            margin: 2px;
        }
        .pay-link {
            background: #17a2b8;
        }
        .pay-link:hover {
            background: #138496;
        }
        .cancel-link {
            background: #dc3545;
        }
        .cancel-link:hover {
            background: #c82333;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="nav">
        <a href="index.php">Home</a>
        <a href="add_items.php">Menu Items</a>
        <a href="tables.php">Tables</a>
        <a href="order.php">Orders</a>
    </div>

    <h1>Orders Management</h1>

    <!-- PLACE NEW ORDER FORM -->
    <div class="box">
        <h2>Place New Order</h2>
        <form method="POST" action="">
            
            <!-- Select Table Once -->
            <div class="table-select-group">
                <label for="table_id">Select Table:</label>
                <select name="table_id" id="table_id" required>
                    <option value="">-- Choose Table --</option>
                    <?php while ($t = mysqli_fetch_assoc($tables_result)) { ?>
                        <option value="<?php echo $t['table_id']; ?>">
                            <?php echo $t['table_number']; ?> (<?php echo $t['status']; ?>)
                        </option>
                    <?php } ?>
                </select>
            </div>

            <!-- Dynamic Food Items Container -->
            <div id="order-container">
                
                <!-- First Food Item Row -->
                <div class="order-row">
                    <select name="item_id[]" required>
                        <option value="">-- Select Food Item --</option>
                        <?php while ($i = mysqli_fetch_assoc($items_result)) { ?>
                            <option value="<?php echo $i['item_id']; ?>">
                                <?php echo $i['item_name']; ?> - Rs. <?php echo $i['price']; ?>
                            </option>
                        <?php } ?>
                    </select>

                    <input type="number" name="quantity[]" value="1" min="1" title="Quantity" required>

                    <button type="button" class="plus-btn" onclick="addRow()">+</button>
                </div>

            </div>

            <div class="submit-wrapper">
                <button type="submit" name="submit_order" class="submit-btn">Place All Orders</button>
            </div>
        </form>
    </div>

    <!-- SHOW ALL ORDERS (GROUPED BY TABLE) -->
    <div class="box">
        <h2>All Orders</h2>
        <table>
            <tr>
                <th>Table</th>
                <th>Ordered Items</th>
                <th>Total Qty</th>
                <th>Grand Total</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php while ($o = mysqli_fetch_assoc($orders_result)) { ?>
                <tr>
                    <td><strong><?php echo $o['table_number']; ?></strong></td>
                    <td><?php echo $o['ordered_items']; ?></td>
                    <td><?php echo $o['total_qty']; ?></td>
                    <td>Rs. <?php echo number_format($o['grand_total'], 2); ?></td>
                    <td><?php echo ucfirst($o['order_status']); ?></td>
                    <td>
                        <?php if ($o['order_status'] != 'paid') { ?>
                            <a class="pay-link" href="order.php?pay_table_id=<?php echo $o['table_id']; ?>">
                                Mark All Paid
                            </a>
                            <a class="cancel-link" href="order.php?cancel_table_id=<?php echo $o['table_id']; ?>" onclick="return confirm('Are you sure you want to cancel this order?');">
                                Cancel
                            </a>
                        <?php } else { ?>
                            Completed
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

</div>

<!-- JavaScript to clone and remove food item rows -->
<script>
    function addRow() {
        let container = document.getElementById("order-container");
        let firstRow  = container.querySelector(".order-row");

        // Clone the first food item row
        let newRow = firstRow.cloneNode(true);

        // Reset item selection and quantity in the new row
        newRow.querySelector("select").selectedIndex = 0;
        newRow.querySelector("input").value = 1;

        // Change '+' button to '-' remove button
        let btn = newRow.querySelector("button");
        btn.innerText = "-";
        btn.className = "remove-btn";
        btn.onclick = function() {
            newRow.remove();
        };

        // Append the new row to the container
        container.appendChild(newRow);
    }
</script>

</body>
</html>
