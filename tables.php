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
$tables_result = mysqli_query($conn, "SELECT * FROM `tables`");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Table Details</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #f9f9f9; }
        .nav { margin-bottom: 20px; }
        .nav a { margin-right: 15px; text-decoration: none; color: #007bff; font-weight: bold; }
        .box { background: white; padding: 20px; margin-bottom: 20px; border: 1px solid #ddd; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #eee; }
        input, button { padding: 8px; margin: 5px 0; width: 100%; }
        button { background-color: #28a745; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>

    <div class="nav">
        <a href="index.php">Home</a>
        <a href="tables.php">Tables</a>
        <a href="order.php">Orders</a>
    </div>

    <h1>Table Details</h1>

    <!-- ADD NEW TABLE FORM -->
    <div class="box">
        <h2>Add New Table</h2>
        <form method="POST" action="">
            <label>Table Name / Number (e.g., Table 4):</label>
            <input type="text" name="table_number" required>

            <label>Seating Capacity:</label>
            <input type="number" name="capacity" min="1" required>

            <button type="submit" name="add_table">Add Table</button>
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
                    <td><?php echo $row['table_id']; ?></td>
                    <td><?php echo $row['table_number']; ?></td>
                    <td><?php echo $row['capacity']; ?> Seats</td>
                    <td><?php echo $row['status']; ?></td>
                    <td>
                        <a href="tables.php?delete_id=<?php echo $row['table_id']; ?>" onclick="return confirm('Delete this table?')">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

</body>
</html>