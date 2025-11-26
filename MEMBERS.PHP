<?php
include "config.php";

/* --------------------------------------
   TABLE CONFIGURATION
   Change these only if you modify column names
---------------------------------------*/
$t = "members";
$colID = "memberID";
$colName = "name";
$colContact = "contact";
/* --------------------------------------*/

$editData = null;

// ADD NEW MEMBER
if(isset($_POST['add'])){
    $stmt = mysqli_prepare($conn, "INSERT INTO $t($colName,$colContact) VALUES(?,?)");
    mysqli_stmt_bind_param($stmt, "ss", $_POST['name'], $_POST['contact']);
    mysqli_stmt_execute($stmt);
    header("Location: members.php");
    exit();
}

// UPDATE MEMBER
if(isset($_POST['edit'])){
    $stmt = mysqli_prepare($conn, "UPDATE $t SET $colName=?, $colContact=? WHERE $colID=?");
    mysqli_stmt_bind_param($stmt, "ssi", $_POST['name'], $_POST['contact'], $_POST['id']);
    mysqli_stmt_execute($stmt);
    header("Location: members.php");
    exit();
}

// FETCH DATA FOR EDITING
if(isset($_GET['edit'])){
    $stmt = mysqli_prepare($conn, "SELECT * FROM $t WHERE $colID=?");
    mysqli_stmt_bind_param($stmt, "i", $_GET['edit']);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $editData = mysqli_fetch_assoc($result);
}

// DELETE MEMBER
if(isset($_GET['del'])){
    $stmt = mysqli_prepare($conn, "DELETE FROM $t WHERE $colID=?");
    mysqli_stmt_bind_param($stmt, "i", $_GET['del']);
    mysqli_stmt_execute($stmt);
    header("Location: members.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Members</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        h2 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 2em;
        }
        
        .back-btn {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 30px;
            transition: background 0.3s;
        }
        
        .back-btn:hover {
            background: #764ba2;
        }
        
        form {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 40px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        input {
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1em;
            transition: border-color 0.3s;
        }
        
        input:focus {
            outline: none;
            border-color: #667eea;
        }
        
        button {
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            cursor: pointer;
            transition: transform 0.3s;
            grid-column: span 2;
        }
        
        button:hover {
            transform: translateY(-2px);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        
        a:hover {
            color: #764ba2;
        }
        
        .action-links a {
            margin: 0 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🧑 Manage Members</h2>
        <a href="index.php" class="back-btn">← Back to Menu</a>
        
        <form method="post">
            <input type="hidden" name="id" value="<?=x($editData[$colID]??'')?>">
            
            <input name="name" placeholder="Member Name" 
                   value="<?=x($editData[$colName]??'')?>" required>
            
            <input name="contact" placeholder="Contact Info" 
                   value="<?=x($editData[$colContact]??'')?>" required>
            
            <button name="<?=$editData?'edit':'add'?>">
                <?=$editData?'📝 Update Member':'➕ Add Member'?>
            </button>
        </form>
        
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Contact</th>
                <th>Actions</th>
            </tr>
            
            <?php
            $r = mysqli_query($conn, "SELECT * FROM $t ORDER BY $colID DESC");
            while($d = mysqli_fetch_assoc($r)){
                echo "
                <tr>
                    <td>".x($d[$colID])."</td>
                    <td>".x($d[$colName])."</td>
                    <td>".x($d[$colContact])."</td>
                    <td class='action-links'>
                        <a href='?edit={$d[$colID]}'>✏️ Edit</a> | 
                        <a href='?del={$d[$colID]}' onclick='return confirm(\"Delete this member?\")'>🗑️ Delete</a>
                    </td>
                </tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>