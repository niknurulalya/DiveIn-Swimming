<!DOCTYPE HTML>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Registration Information</title>
    <?php
    require_once("connection.php");
    ?>
    <style>
        h1 {
            background-color: #6096B4;
            color: #fff;
            text-align: center;
            padding: 15px 0;
            margin-bottom: 40px;
        }

        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 0 auto;
        }

      
        label {
            font-size: 1.1rem;
            margin-bottom: 10px;
            display: block;
            color: #000; 
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0 15px 0;
            border-radius: 4px;
            border: 1px solid #ddd;
        }

        input[type="submit"] {
            background-color: #295F98;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #1e4a7f;
        }

        input[type="button"] {
            background-color: #ccc;
            color: #333;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        input[type="button"]:hover {
            background-color: #999;
        }

        @media screen and (max-width: 600px) {
            form {
                padding: 15px;
                width: 90%;
            }

            input[type="text"],
            input[type="email"],
            input[type="tel"],
            input[type="number"] {
                padding: 8px;
            }

            input[type="submit"],
            input[type="button"] {
                width: 100%;
                padding: 12px;
            }
        }
    </style>
</head>
<body>
    <?php include 'headeradmin.php'; ?>
    <?php
    if (isset($_POST["smtUpdate"])) {
        
        $regID = $_POST["txtRegID"];
        $studName = $_POST["txtStudName"];
        $studEmail = $_POST["txtStudEmail"];
        $studPhone = $_POST["txtStudPhone"];
        $studGender = $_POST["radGender"];
        $studAge = $_POST["txtAge"];
        $swimStyle = $_POST["txtSwimStyle"];
        $studSchedule = $_POST["txtSchedule"];
        $studNotes = $_POST["txtNotes"];

       
        $sql = "UPDATE registration SET 
                studName='$studName', studEmail='$studEmail', studPhone='$studPhone', 
                studGender='$studGender', studAge='$studAge', swimStyle='$swimStyle',
                studSchedule='$studSchedule', studNotes='$studNotes' WHERE studID='$regID'";

        $query = mysqli_query($conn, $sql);

        if ($query) {
            header("Location: displayRegister.php");
        } else {
            echo "Failed to update registration details";
        }
    } else {
        
        $regID = $_GET["id"];
        $sql = "SELECT * FROM registration WHERE studID = '$regID'";
        $query = mysqli_query($conn, $sql);
        $data = mysqli_fetch_assoc($query);
    ?>
    <h1>Edit Registration Information</h1>
    <form name="frmEditRegister" method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
        <label for="txtRegID">Registration ID:</label>
        <input type="text" name="txtRegID" value="<?php echo $data["studID"]; ?>" readonly><br>

        <label for="txtStudName">Name:</label>
        <input type="text" name="txtStudName" value="<?php echo $data["studName"]; ?>"><br>

        <label for="txtStudEmail">Email:</label>
        <input type="email" name="txtStudEmail" value="<?php echo $data["studEmail"]; ?>"><br>

        <label for="txtStudPhone">Phone:</label>
        <input type="tel" name="txtStudPhone" value="<?php echo $data["studPhone"]; ?>"><br>

        <label for="radGender">Gender:</label>
        <input type="radio" name="radGender" value="M" <?php if ($data["studGender"] == "M") echo "checked"; ?>> Male
        <input type="radio" name="radGender" value="F" <?php if ($data["studGender"] == "F") echo "checked"; ?>> Female<br>

        <label for="txtAge">Age:</label>
        <input type="number" name="txtAge" value="<?php echo $data["studAge"]; ?>"><br>

        <label for="txtSwimStyle">Swim Style:</label>
        <input type="text" name="txtSwimStyle" value="<?php echo $data["swimStyle"]; ?>"><br>

        <label for="txtSchedule">Schedule:</label>
        <input type="text" name="txtSchedule" value="<?php echo $data["studSchedule"]; ?>"><br>

        <label for="txtNotes">Notes:</label>
        <input type="text" name="txtNotes" value="<?php echo $data["studNotes"]; ?>"><br>

        <input type="submit" name="smtUpdate" value="Update">
        <input type="button" onclick="history.back()" value="Cancel">
    </form>

    <?php
    }
    ?>
    <?php include 'footer.php'; ?>
</body>
</html>
