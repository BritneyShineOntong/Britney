<?php
include 'db.php';

// PHP logic para sa Search
$search = isset($_GET['search']) ? $_GET['search'] : '';

if ($search != '') {
    // Mangita og ngalan nga naay kaparehas sa gi-type
    $result = $conn->query("SELECT * FROM student WHERE name LIKE '%$search%'");
} else {
    // Default: Ipakita tanan
    $result = $conn->query("SELECT * FROM student");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            padding: 40px 20px;
            margin: 0;
        }

        /* Grey Container Box */
        .main-container {
            background-color: #bdc3c7;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 900px;
        }

        h2 {
            color: white;
            text-align: center;
            text-transform: uppercase;
            margin-top: 0;
            letter-spacing: 1px;
        }

        /* Search Bar Style */
        .search-box {
            margin-bottom: 25px;
        }

        .search-box form {
            display: flex;
            gap: 10px;
        }

        .search-box input[type="text"] {
            flex: 1;
            padding: 12px 20px;
            border-radius: 25px;
            border: none;
            outline: none;
            font-size: 14px;
        }

        .search-box button {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        .search-box button:hover {
            background-color: #2980b9;
        }

        /* Action Buttons Area */
        .action-area {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .btn-add {
            background-color: #2ecc71;
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .btn-delete-all {
            background-color: #e74c3c;
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 14px;
        }

        /* Table Design */
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
        }

        th {
            background-color: #34495e;
            color: white;
            padding: 15px;
            text-align: left;
            font-size: 14px;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            color: #333;
            font-size: 14px;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        .link-edit { color: #f39c12; text-decoration: none; font-weight: bold; margin-right: 10px; }
        .link-delete { color: #e74c3c; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

    <div class="main-container">
        <h2>Student List</h2>

        <div class="search-box">
            <form method="GET" action="index.php">
                <input type="text" name="search" placeholder="Search by name..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">Search</button>
                <?php if($search != ''): ?>
                    <a href="index.php" style="color: white; font-size: 12px; align-self: center;">Clear</a>
                <?php endif; ?>
            </form>
        </div>
       
        <div class="action-area">
            <a href="create.php" class="btn-add">+ Add New Student</a>
            <a href="delete_all.php" class="btn-delete-all" onclick="return confirm('Are you sure you want to delete ALL records?')">Delete All</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['course']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="link-edit">Edit</a>
                            <a href="delete.php?id=<?php echo $row['id']; ?>" class="link-delete" onclick="return confirm('Delete this student?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 20px;">No students found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>