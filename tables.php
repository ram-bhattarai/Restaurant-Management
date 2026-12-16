<?php
require_once('connection.php');

// 1. Add a new table
if (isset($_POST['add_table'])) {
    $table_number = $_POST['table_number'];
    $capacity     = $_POST['capacity'];

    $sql = "INSERT INTO `tables` (table_number, capacity, status) VALUES ('$table_number', $capacity, 'available')";
    mysqli_query($conn, $sql);

    header("Location: tables.php");
    exit();
}

// 2. Delete a table
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM `tables` WHERE table_id = $id");

    header("Location: tables.php");
    exit();
}

// 3. Fetch all tables
$tables_result = mysqli_query($conn, "SELECT * FROM `tables` ORDER BY table_id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Table Management</title>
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
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            height: 42px;
        }

        /* Centered Submit Button */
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

        /* Tables List */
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

        /* Status Badges */
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge.available {
            background: #d4edda;
            color: #155724;
        }
        .badge.occupied {
            background: #f8d7da;
            color: #721c24;
        }

        /* Delete Button */
        .delete-link {
            display: inline-block;
            padding: 5px 10px;
            background: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 13px;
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

    <h1>Table Management</h1>

    <!-- ADD NEW TABLE FORM -->
    <div class="box">
        <h2>Add New Table</h2>
        <form method="POST" action="">
            <div class="form-group">
                <label for="table_number">Table Name / Number (e.g., Table 4):</label>
                <input type="text" name="table_number" id="table_number" required>
            </div>

            <div class="form-group">
                <label for="capacity">Seating Capacity:</label>
                <input type="number" name="capacity" id="capacity" min="1" required>
            </div>

            <div class="submit-wrapper">
                <button type="submit" name="add_table" class="submit-btn">Add Table</button>
            </div>
        </form>
    </div>

    <!-- SHOW ALL TABLES -->
    <div class="box">
        <h2>All Tables</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Table Number</th>
                <th>Capacity</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($tables_result)) { ?>
                <tr>
                    <td>#<?php echo $row['table_id']; ?></td>
                    <td><strong><?php echo $row['table_number']; ?></strong></td>
                    <td><?php echo $row['capacity']; ?> Seats</td>
                    <td>
                        <span class="badge <?php echo $row['status']; ?>">
                            <?php echo $row['status']; ?>
                        </span>
                    </td>
                    <td>
                        <a class="delete-link" href="tables.php?delete_id=<?php echo $row['table_id']; ?>" onclick="return confirm('Delete this table?')">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

</div>

</body>
</html>
