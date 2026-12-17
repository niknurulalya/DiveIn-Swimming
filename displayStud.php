<!DOCTYPE HTML>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List of User</title>

    <?php
    require_once("connection.php");
    ?>

    <style>
        h1 {
            text-align: center;
            padding: 20px;
            background-color: #6096B4; 
            color: white;
        }

        form {
            margin: 20px;
            text-align: center;
        }

        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: #ffffff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }

        th {
            background-color: #6096B4;
            color: black;  
        }

        td {
            color: black; 
        }

        td a {
            text-decoration: none;
            color: #6096B4;
            padding: 5px 10px;
            border-radius: 3px;
            background-color: #f1f1f1;
        }

        td a:hover {
            background-color: #ddd;
        }

        input[type="text"] {
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ddd;
            width: 200px;
        }

        input[type="submit"] {
            padding: 8px 16px;
            border: none;
            background-color: #6096B4; 
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #4a7a94;
        }
    </style>
</head>
<body>

    <?php include 'headeradmin.php'; ?>

    <h1>LIST OF USERS</h1>
   
    <form method="POST" action="">
        <table>
            <tr>
                <td>NAME:</td>
                <td><input type="text" name="txtName" value="<?php echo isset($_POST['txtName']) ? $_POST['txtName'] : ''; ?>"></td>
            </tr>
            <tr>
                <td colspan="2"><input type="submit" value="Search" name="smtSearch"></td>
            </tr>
        </table>
    </form>
    
    <table>
        <tr>
            <th>ID</th>
            <th>NAME</th>
            <th>EMAIL</th>
            <th>USERNAME</th>
            <th>PHONE</th>
            <th>ROLE</th>
            <th>ACTIONS</th>
        </tr>
        
        <?php
        
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['smtSearch'])) {
            $name = mysqli_real_escape_string($conn, $_POST['txtName']); 
            $sql = "SELECT * FROM signup WHERE name LIKE '%$name%'";
        } else {
            
            $sql = "SELECT * FROM signup";
        }

       
        $query = mysqli_query($conn, $sql);

        
        if (mysqli_num_rows($query) > 0) {
            
            while ($data = mysqli_fetch_assoc($query)) {
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($data['id']); ?></td>
                    <td><?php echo htmlspecialchars($data['name']); ?></td>
                    <td><?php echo htmlspecialchars($data['email']); ?></td>
                    <td><?php echo htmlspecialchars($data['username']); ?></td>
                    <td><?php echo htmlspecialchars($data['phone']); ?></td>
                    <td><?php echo htmlspecialchars($data['role']); ?></td>
                    <td>
                        <a href="editStud.php?id=<?php echo $data['id']; ?>">EDIT</a>
                        <a href="deleteStud.php?id=<?php echo $data['id']; ?>">DELETE</a>
                    </td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='7'>No records found.</td></tr>";
        }

       
        mysqli_close($conn);
        ?>
    </table>

    <?php include 'footer.php'; ?>

</body>
</html>
