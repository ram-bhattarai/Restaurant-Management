<?php
require_once('connection.php');

// 1. Place a new order
if (isset($_POST['submit_order'])) {
    $table_id = $_POST['table_id'];
    $item_id  = $_POST['item_id'];
    $quantity = $_POST['quantity'];

    // Get item price
    $item_query  = mysqli_query($conn, "SELECT price FROM items WHERE item_id = $item_id");
    $item_data   = mysqli_fetch_assoc($item_query);
    $total_price = $item_data['price'] * $quantity;

    // Insert order
    $sql = "INSERT INTO orders (table_id, item_id, quantity, total_price) 
            VALUES ($table_id, $item_id, $quantity, $total_price)";
    mysqli_query($conn, $sql);

    // Update table status to occupied
    mysqli_query($conn, "UPDATE `tables` SET status = 'occupied' WHERE table_id = $table_id");

    header("Location: order.php");
    exit();
}

// 2. Mark order as paid and free the table
if (isset($_GET['pay_id'])) {
    $order_id = $_GET['pay_id'];
    $table_id = $_GET['table_id'];

    mysqli_query($conn, "UPDATE orders SET order_status = 'paid' WHERE order_id = $order_id");
    mysqli_query($conn, "UPDATE `tables` SET status = 'available' WHERE table_id = $table_id");

    header("Location: order.php");
    exit();
}

// 3. Fetch data for dropdowns and order list
$tables_result = mysqli_query($conn, "SELECT * FROM `tables`");
$items_result  = mysqli_query($conn, "SELECT * FROM items");
$orders_result = mysqli_query($conn, "
    SELECT orders.*, `tables`.table_number, items.item_name 
    FROM orders 
    JOIN `tables` ON orders.table_id = `tables`.table_id 
    JOIN items ON orders.item_id = items.item_id
    ORDER BY orders.order_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Place & View Orders</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #f9f9f9; }
        .nav { margin-bottom: 20px; }
        .nav a { margin-right: 15px; text-decoration: none; color: #007bff; font-weight: bold; }
        .box { background: white; padding: 20px; margin-bottom: 20px; border: 1px solid #ddd; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #eee; }
        input, select, button { padding: 8px; margin: 5px 0; width: 100%; }
        button { background-color: #28a745; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>

    <div class="nav">
        <a href="index.php">Home</a>
        <a href="tables.php">Tables</a>
        <a href="order.php">Orders</a>
    </div>

    <h1>Orders Management</h1>

    <!-- PLACE ORDER FORM -->
    <div class="box">
        <h2>Place New Order</h2>
        <form method="POST" action="">
            <label>Select Table:</label>
            <select name="table_id" required>
                <option value="">-- Choose Table --</option>
                <?php while ($t = mysqli_fetch_assoc($tables_result)) { ?>
                    <option value="<?php echo $t['table_id']; ?>">
                        <?php echo $t['table_number']; ?> (<?php echo $t['status']; ?>)
                    </option>
                <?php } ?>
            </select>

            <label>Select Food Item:</label>
            <select name="item_id" required>
                <option value="">-- Choose Item --</option>
                <?php while ($i = mysqli_fetch_assoc($items_result)) { ?>
                    <option value="<?php echo $i['item_id']; ?>">
                        <?php echo $i['item_name']; ?> - Rs. <?php echo $i['price']; ?>
                    </option>
                <?php } ?>
            </select>

            <label>Quantity:</label>
            <input type="number" name="quantity" value="1" min="1" required>

            <button type="submit" name="submit_order">Place Order</button>
        </form>
    </div>

    <!-- SHOW ALL ORDERS -->
    <div class="box">
        <h2>All Orders</h2>
        <table>
            <tr>
                <th>Order ID</th>
                <th>Table</th>
                <th>Item</th>
                <th>Quantity</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php while ($o = mysqli_fetch_assoc($orders_result)) { ?>
                <tr>
                    <td><?php echo $o['order_id']; ?></td>
                    <td><?php echo $o['table_number']; ?></td>
                    <td><?php echo $o['item_name']; ?></td>
                    <td><?php echo $o['quantity']; ?></td>
                    <td>Rs. <?php echo $o['total_price']; ?></td>
                    <td><?php echo $o['order_status']; ?></td>
                    <td>
                        <?php if ($o['order_status'] != 'paid') { ?>
                            <a href="order.php?pay_id=<?php echo $o['order_id']; ?>&table_id=<?php echo $o['table_id']; ?>">
                                Mark as Paid
                            </a>
                        <?php } else { ?>
                            Completed
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

</body>
</html>