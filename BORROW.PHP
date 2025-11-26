<?php
include "config.php";

/* --------------------------------------
   TABLE CONFIGURATION
   Change these only if you modify column names
---------------------------------------*/
$t = "borrow_records";
$colID = "borrowID";
$colBook = "bookID";
$colMember = "memberID";
$colDateOut = "dateBorrowed";
$colDateRet = "dateReturned";
/* --------------------------------------*/

$editData = null;
$error = null;

// VALIDATION FUNCTIONS
function bookExists($conn, $bookID) {
    $stmt = mysqli_prepare($conn, "SELECT bookID FROM books WHERE bookID=?");
    mysqli_stmt_bind_param($stmt, "i", $bookID);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_num_rows($result) > 0;
}

function memberExists($conn, $memberID) {
    $stmt = mysqli_prepare($conn, "SELECT memberID FROM members WHERE memberID=?");
    mysqli_stmt_bind_param($stmt, "i", $memberID);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_num_rows($result) > 0;
}

// ADD NEW BORROW RECORD
if(isset($_POST['add'])){
    // Validate book exists
    if(!bookExists($conn, $_POST['book'])){
        $error = "Error: Book ID {$_POST['book']} does not exist!";
    }
    // Validate member exists
    elseif(!memberExists($conn, $_POST['member'])){
        $error = "Error: Member ID {$_POST['member']} does not exist!";
    }
    else {
        $stmt = mysqli_prepare($conn, "INSERT INTO $t($colBook,$colMember,$colDateOut,$colDateRet) VALUES(?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "iiss", $_POST['book'], $_POST['member'], $_POST['out'], $_POST['ret']);
        mysqli_stmt_execute($stmt);
        header("Location: borrow.php");
        exit();
    }
}

// UPDATE BORROW RECORD
if(isset($_POST['edit'])){
    // Validate book exists
    if(!bookExists($conn, $_POST['book'])){
        $error = "Error: Book ID {$_POST['book']} does not exist!";
    }
    // Validate member exists
    elseif(!memberExists($conn, $_POST['member'])){
        $error = "Error: Member ID {$_POST['member']} does not exist!";
    }
    else {
        $stmt = mysqli_prepare($conn, "UPDATE $t SET $colBook=?, $colMember=?, $colDateOut=?, $colDateRet=? WHERE $colID=?");
        mysqli_stmt_bind_param($stmt, "iissi", $_POST['book'], $_POST['member'], $_POST['out'], $_POST['ret'], $_POST['id']);
        mysqli_stmt_execute($stmt);
        header("Location: borrow.php");
        exit();
    }
}

// FETCH DATA FOR EDITING
if(isset($_GET['edit'])){
    $stmt = mysqli_prepare($conn, "SELECT * FROM $t WHERE $colID=?");
    mysqli_stmt_bind_param($stmt, "i", $_GET['edit']);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $editData = mysqli_fetch_assoc($result);
}

// DELETE BORROW RECORD
if(isset($_GET['del'])){
    $stmt = mysqli_prepare($conn, "DELETE FROM $t WHERE $colID=?");
    mysqli_stmt_bind_param($stmt, "i", $_GET['del']);
    mysqli_stmt_execute($stmt);
    header("Location: borrow.php");
    exit();
}

// Get available books and members for dropdowns
$booksQuery = mysqli_query($conn, "SELECT bookID, title FROM books ORDER BY title");
$membersQuery = mysqli_query($conn, "SELECT memberID, name FROM members ORDER BY name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrow Records</title>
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
            max-width: 1200px;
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
        
        .error {
            background: #fee;
            color: #c33;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #c33;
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
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        input, select {
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1em;
            transition: border-color 0.3s;
        }
        
        input:focus, select:focus {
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
        <h2>📋 Borrow Records</h2>
        <a href="index.php" class="back-btn">← Back to Menu</a>
        
        <?php if($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <form method="post">
            <input type="hidden" name="id" value="<?=x($editData[$colID]??'')?>">
            
            <select name="book" required>
                <option value="">-- Select Book --</option>
                <?php 
                mysqli_data_seek($booksQuery, 0);
                while($book = mysqli_fetch_assoc($booksQuery)): 
                    $selected = ($editData && $editData[$colBook] == $book['bookID']) ? 'selected' : '';
                ?>
                    <option value="<?=$book['bookID']?>" <?=$selected?>>
                        #<?=$book['bookID']?> - <?=htmlspecialchars($book['title'])?>
                    </option>
                <?php endwhile; ?>
            </select>
            
            <select name="member" required>
                <option value="">-- Select Member --</option>
                <?php 
                mysqli_data_seek($membersQuery, 0);
                while($member = mysqli_fetch_assoc($membersQuery)): 
                    $selected = ($editData && $editData[$colMember] == $member['memberID']) ? 'selected' : '';
                ?>
                    <option value="<?=$member['memberID']?>" <?=$selected?>>
                        #<?=$member['memberID']?> - <?=htmlspecialchars($member['name'])?>
                    </option>
                <?php endwhile; ?>
            </select>
            
            <input name="out" type="date" placeholder="Date Borrowed"
                   value="<?=x($editData[$colDateOut]??'')?>" required>
            
            <input name="ret" type="date" placeholder="Date Returned"
                   value="<?=x($editData[$colDateRet]??'')?>">
            
            <button name="<?=$editData?'edit':'add'?>">
                <?=$editData?'📝 Update Record':'➕ Add Record'?>
            </button>
        </form>
        
        <table>
            <tr>
                <th>ID</th>
                <th>Book</th>
                <th>Member</th>
                <th>Date Borrowed</th>
                <th>Date Returned</th>
                <th>Actions</th>
            </tr>
            
            <?php
            $r = mysqli_query($conn, "
                SELECT br.*, b.title, m.name 
                FROM $t br
                LEFT JOIN books b ON br.$colBook = b.bookID
                LEFT JOIN members m ON br.$colMember = m.memberID
                ORDER BY br.$colID DESC
            ");
            while($d = mysqli_fetch_assoc($r)){
                echo "
                <tr>
                    <td>".x($d[$colID])."</td>
                    <td>#".x($d[$colBook])." - ".htmlspecialchars($d['title'])."</td>
                    <td>#".x($d[$colMember])." - ".htmlspecialchars($d['name'])."</td>
                    <td>".x($d[$colDateOut])."</td>
                    <td>".x($d[$colDateRet]?:'Not returned')."</td>
                    <td class='action-links'>
                        <a href='?edit={$d[$colID]}'>✏️ Edit</a> | 
                        <a href='?del={$d[$colID]}' onclick='return confirm(\"Delete this record?\")'>🗑️ Delete</a>
                    </td>
                </tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>