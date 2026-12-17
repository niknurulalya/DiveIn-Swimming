<?php
session_start();
require_once("connection.php");
?>

<!DOCTYPE HTML>
<html>
<head>
    <title>Borrow Tools</title>
    <script>
        function validate() {
            var toolsID = document.forms["frm1"]["txtToolsID"].value;
            var studentID = document.forms["frm1"]["txtStudentID"].value;

            if (toolsID == "" || studentID == "") {
                alert("Both TOOLS ID and STUDENT ID must be filled out!");
                return false;
            }
            return true;
        }
    </script>
</head>
<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
}
h1, h2 {
    text-align: center;
    padding: 20px;
    background-color: #6096B4;
    color: white;
    margin-bottom: 20px;
}
.form-container {
    background: white;
    max-width: 400px;
    margin: 20px auto;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
    color: black;
}
label {
    font-weight: bold;
    display: block;
    margin-top: 10px;
}
input[type="text"], select {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border-radius: 5px;
    border: 1px solid #ddd;
}
input[type="submit"] {
    width: 100%;
    padding: 10px;
    border: none;
    background-color: #6096B4;
    color: white;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 15px;
}
input[type="submit"]:hover {
    background-color: #4a7a94;
}
table {
    width: 80%;
    margin: 20px auto;
    border-collapse: collapse;
    background-color: #ffffff;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    margin-bottom: 50px;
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
</style>
<body>

<?php include 'headeradmin.php'; ?>
<h1>Borrow Tools</h1>
<div class="form-container">
    <form name="frm1" method="POST" action="borrowToolsSQL.php" onsubmit="return validate()">
        <label for="txtToolsID">TOOLS ID:</label>
        <select name="txtToolsID">
            <option value="">Select Tools ID</option>
            <?php
            $sql_tools = "SELECT * FROM tools";
            $result_tools = mysqli_query($conn, $sql_tools);
            while ($row_tools = mysqli_fetch_assoc($result_tools)) {
                echo "<option value='" . $row_tools['toolsID'] . "'>" . $row_tools['toolsID'] . " - " . $row_tools['toolsType'] . "</option>";
            }
            ?>
        </select>
        
        <label for="txtStudentID">STUDENT ID:</label>
        <input type="text" name="txtStudentID" required>
        
        <input type="submit" value="Add">
    </form>
</div>

<h2>List of Borrowed Tools</h2>
<table border="1">
    <tr>
        <th>STUDENT ID</th>
        <th>STUDENT NAME</th>
        <th>TOOLS ID</th>
        <th>TOOLS TYPE</th>
        <th>BORROW DATE</th>
        <th>STATUS</th>
        <th>ACTION</th>
    </tr>
    <?php
    $sql = "SELECT b.*, r.full_name, t.toolsType 
            FROM borrow b 
            JOIN registration r ON b.student_id = r.student_id 
            JOIN tools t ON b.toolsID = t.toolsID";
    $query = mysqli_query($conn, $sql);
    
    while ($data = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?php echo $data["student_id"]; ?></td>
            <td><?php echo $data["full_name"]; ?></td>
            <td><?php echo $data["toolsID"]; ?></td>
            <td><?php echo $data["toolsType"]; ?></td>
            <td><?php echo $data["borrowDate"]; ?></td>
            <td><?php echo $data["status"]; ?></td>
            <td><a href="changeStatusTools.php?borrowID=<?php echo $data["borrowID"]; ?>">Change Status</a></td>

		</tr>
        <?php
    }
    ?>
</table>

<?php include 'footer.php'; ?>
</body>
</html>
