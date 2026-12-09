<?php
include 'connection.php';

// 1. Add a new menu item
if (isset($_POST['add_item'])) {
    $item_name    = $_POST['item_name'];
    $category     = $_POST['category'];
    $price        = $_POST['price'];
    $is_available = $_POST['is_available'];

    $sql = "INSERT INTO items (item_name, category, price, is_available) 
            VALUES ('$item_name', '$category', $price, $is_available)";
    mysqli_query($conn, $sql);

    header("Location: add_items.php");
    exit();
}

// 2. Delete a menu item
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM items WHERE item_id = $id");

    header("Location: add_items.php");
    exit();
}

// 3. Fetch all menu items
$items_result = mysqli_query($conn, "SELECT * FROM items ORDER BY item_id ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Menu Items</title>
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
        <a href="add_items.php">Menu Items</a>
        <a href="tables.php">Tables</a>
        <a href="order.php">Orders</a>
    </div>

    <h1>Menu Items Management</h1>

    <!-- ADD NEW ITEM FORM -->
    <div class="box">
        <h2>Add New Item</h2>
        <form method="POST" action="">
            <label>Item Name (e.g., Chicken Burger):</label>
            <input type="text" name="item_name" required>

            <label>Category:</label>
            <select name="category" required>
                <option value="Appetizer">Appetizer</option>
                <option value="Main Course">Main Course</option>
                <option value="Beverage">Beverage</option>
                <option value="Dessert">Dessert</option>
            </select>

            <label>Price (Rs.):</label>
            <input type="number" name="price" step="0.01" min="1" required>

            <label>Availability:</label>
            <select name="is_available">
                <option value="1">Available</option>
                <option value="0">Not Available</option>
            </select>

            <button type="submit" name="add_item">Add Item</button>
        </form>
    </div>

    <!-- SHOW ALL ITEMS -->
    <div class="box">
        <h2>All Menu Items</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Item Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($items_result)) { ?>
                <tr>
                    <td><?php echo $row['item_id']; ?></td>
                    <td><?php echo $row['item_name']; ?></td>
                    <td><?php echo $row['category']; ?></td>
                    <td>Rs. <?php echo $row['price']; ?></td>
                    <td><?php echo ($row['is_available'] == 1) ? 'Available' : 'Not Available'; ?></td>
                    <td>
                        <a href="add_items.php?delete_id=<?php echo $row['item_id']; ?>" onclick="return confirm('Delete this item?')">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

</body>
</html>