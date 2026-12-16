<?php
require_once('connection.php');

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

// 2. Update an existing menu item
if (isset($_POST['update_item'])) {
    $item_id      = $_POST['item_id'];
    $item_name    = $_POST['item_name'];
    $category     = $_POST['category'];
    $price        = $_POST['price'];
    $is_available = $_POST['is_available'];

    $sql = "UPDATE items 
            SET item_name = '$item_name', 
                category = '$category', 
                price = $price, 
                is_available = $is_available 
            WHERE item_id = $item_id";
    mysqli_query($conn, $sql);

    header("Location: add_items.php");
    exit();
}

// 3. Delete a menu item
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM items WHERE item_id = $id");

    header("Location: add_items.php");
    exit();
}

// 4. Fetch single item data if Edit button was clicked
$edit_item = null;
if (isset($_GET['edit_id'])) {
    $edit_id   = $_GET['edit_id'];
    $edit_res  = mysqli_query($conn, "SELECT * FROM items WHERE item_id = $edit_id");
    $edit_item = mysqli_fetch_assoc($edit_res);
}

// 5. Fetch all menu items
$items_result = mysqli_query($conn, "SELECT * FROM items ORDER BY item_id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Menu Items</title>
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

        /* Form fields */
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
            color: #2c3e50;
        }
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            height: 42px;
        }

        /* Centered Submit & Cancel Buttons */
        .submit-wrapper {
            text-align: center;
            margin-top: 20px;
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
        .update-btn {
            background-color: #007bff;
        }
        .update-btn:hover {
            background-color: #0069d9;
        }
        .cancel-btn {
            display: inline-block;
            margin-left: 10px;
            padding: 12px 25px;
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            border-radius: 5px;
        }
        .cancel-btn:hover {
            background-color: #5a6268;
        }

        /* Menu Items Table */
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

        /* Action Buttons (Edit & Delete) */
        .edit-link, .delete-link {
            display: inline-block;
            padding: 5px 10px;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 13px;
            margin: 2px;
        }
        .edit-link {
            background: #f0ad4e;
        }
        .edit-link:hover {
            background: #ec971f;
        }
        .delete-link {
            background: #dc3545;
        }
        .delete-link:hover {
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

    <h1>Menu Items Management</h1>

    <!-- ADD OR EDIT ITEM FORM -->
    <div class="box">
        <h2><?php echo $edit_item ? 'Edit Menu Item' : 'Add New Item'; ?></h2>
        <form method="POST" action="add_items.php">
            
            <!-- Hidden ID field when editing -->
            <?php if ($edit_item) { ?>
                <input type="hidden" name="item_id" value="<?php echo $edit_item['item_id']; ?>">
            <?php } ?>

            <div class="form-group">
                <label for="item_name">Item Name (e.g., Chicken Burger):</label>
                <input type="text" name="item_name" id="item_name" 
                       value="<?php echo $edit_item ? $edit_item['item_name'] : ''; ?>" required>
            </div>

            <div class="form-group">
                <label for="category">Category:</label>
                <select name="category" id="category" required>
                    <option value="Appetizer" <?php if ($edit_item && $edit_item['category'] == 'Appetizer') echo 'selected'; ?>>Appetizer</option>
                    <option value="Main Course" <?php if ($edit_item && $edit_item['category'] == 'Main Course') echo 'selected'; ?>>Main Course</option>
                    <option value="Beverage" <?php if ($edit_item && $edit_item['category'] == 'Beverage') echo 'selected'; ?>>Beverage</option>
                    <option value="Dessert" <?php if ($edit_item && $edit_item['category'] == 'Dessert') echo 'selected'; ?>>Dessert</option>
                </select>
            </div>

            <div class="form-group">
                <label for="price">Price (Rs.):</label>
                <input type="number" name="price" id="price" step="0.01" min="1" 
                       value="<?php echo $edit_item ? $edit_item['price'] : ''; ?>" required>
            </div>

            <div class="form-group">
                <label for="is_available">Availability:</label>
                <select name="is_available" id="is_available">
                    <option value="1" <?php if ($edit_item && $edit_item['is_available'] == 1) echo 'selected'; ?>>Available</option>
                    <option value="0" <?php if ($edit_item && $edit_item['is_available'] == 0) echo 'selected'; ?>>Not Available</option>
                </select>
            </div>

            <div class="submit-wrapper">
                <?php if ($edit_item) { ?>
                    <button type="submit" name="update_item" class="submit-btn update-btn">Update Item</button>
                    <a href="add_items.php" class="cancel-btn">Cancel</a>
                <?php } else { ?>
                    <button type="submit" name="add_item" class="submit-btn">Add Item</button>
                <?php } ?>
            </div>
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
                    <td>#<?php echo $row['item_id']; ?></td>
                    <td><?php echo $row['item_name']; ?></td>
                    <td><?php echo $row['category']; ?></td>
                    <td>Rs. <?php echo number_format($row['price'], 2); ?></td>
                    <td><?php echo ($row['is_available'] == 1) ? 'Available' : 'Not Available'; ?></td>
                    <td>
                        <a class="edit-link" href="add_items.php?edit_id=<?php echo $row['item_id']; ?>">Edit</a>
                        <a class="delete-link" href="add_items.php?delete_id=<?php echo $row['item_id']; ?>" onclick="return confirm('Delete this item?')">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

</div>

</body>
</html>
