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
    if(!bookExists($conn, $_POST['book'])){
        $error = "Error: Book ID does not exist!";
    }
    elseif(!memberExists($conn, $_POST['member'])){
        $error = "Error: Member ID does not exist!";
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
    if(!bookExists($conn, $_POST['book'])){
        $error = "Error: Book ID does not exist!";
    }
    elseif(!memberExists($conn, $_POST['member'])){
        $error = "Error: Member ID does not exist!";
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
<html>
<head>
    <title>Borrow Records</title>
    <style>
        body { background: #667eea; padding: 20px; font-family: Arial; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 20px; }
        .error { background: #fee; color: #c33; padding: 10px; margin-bottom: 15px; }
        input, select { width: 100%; padding: 8px; margin: 5px 0; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #667eea; color: white; border: none; }
        table { width: 100%; margin-top: 20px; }
        th { background: #667eea; color: white; padding: 10px; text-align: left; }
        td { padding: 10px; border-bottom: 1px solid #ddd; }
        a { color: #667eea; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h2>📋 Borrow Records</h2>
        <a href="index.php">← Back</a>
        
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
            
            <input name="out" type="date" value="<?=x($editData[$colDateOut]??'')?>" required>
            <input name="ret" type="date" value="<?=x($editData[$colDateRet]??'')?>">
            
            <button name="<?=$editData?'edit':'add'?>">
                <?=$editData?'Update':'Add'?>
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
                echo "<tr>
                    <td>".x($d[$colID])."</td>
                    <td>#".x($d[$colBook])." - ".htmlspecialchars($d['title'])."</td>
                    <td>#".x($d[$colMember])." - ".htmlspecialchars($d['name'])."</td>
                    <td>".x($d[$colDateOut])."</td>
                    <td>".x($d[$colDateRet]?:'Not returned')."</td>
                    <td>
                        <a href='?edit={$d[$colID]}'>Edit</a> | 
                        <a href='?del={$d[$colID]}' onclick='return confirm(\"Delete?\")'>Delete</a>
                    </td>
                </tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>