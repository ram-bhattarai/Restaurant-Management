<?php
require_once('connection.php');

// Fetch all menu items from the database
$items_result = mysqli_query($conn, "SELECT * FROM items ORDER BY item_id ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Restaurant Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #f9f9f9; }
        h1, h2 { color: #333; }
        .menu { margin-bottom: 25px; }
        .menu a { display: inline-block; padding: 12px 20px; margin-right: 10px; background: #2c3e50; color: white; text-decoration: none; border-radius: 5px; font-size: 16px; }
        .menu a:hover { background: #1a252f; }
        .box { background: white; padding: 20px; border: 1px solid #ddd; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #eee; }
    </style>
</head>
<body>

    <h1>Restaurant Management System</h1>

    <!-- Navigation Buttons -->
    <div class="menu">
        <a href="tables.php">Manage Tables</a>
        <a href="order.php">Place & View Orders</a>
        <a href="add_items.php">Manage Menu Items</a>
    </div>

    <!-- Menu Items Table -->
    <div class="box">
        <h2>Menu Items Details</h2>
        <table>
            <tr>
                <th>Item ID</th>
                <th>Item Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Availability</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($items_result)) { ?>
                <tr>
                    <td><?php echo $row['item_id']; ?></td>
                    <td><?php echo $row['item_name']; ?></td>
                    <td><?php echo $row['category']; ?></td>
                    <td>Rs. <?php echo $row['price']; ?></td>
                    <td><?php echo ($row['is_available'] == 1) ? 'Available' : 'Not Available'; ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>

</body>
</html>