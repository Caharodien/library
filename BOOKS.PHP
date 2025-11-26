<?php
include "config.php";

/* --------------------------------------
   TABLE CONFIGURATION
   Change these only if you modify column names in the database
---------------------------------------*/
$t      = "books";
$colID  = "bookID";
$colTitle = "title";
$colAuthor = "author";
$colYear = "yearPub";
$colGenre = "genre";
/* --------------------------------------*/

$editData = null;

// ADD NEW BOOK
if(isset($_POST['add'])){
    $stmt = mysqli_prepare($conn, "INSERT INTO $t($colTitle,$colAuthor,$colYear,$colGenre) VALUES(?,?,?,?)");
    mysqli_stmt_bind_param($stmt, "ssss", $_POST['title'], $_POST['author'], $_POST['year'], $_POST['genre']);
    mysqli_stmt_execute($stmt);
    header("Location: books.php");
    exit();
}

// UPDATE BOOK
if(isset($_POST['edit'])){
    $stmt = mysqli_prepare($conn, "UPDATE $t SET $colTitle=?, $colAuthor=?, $colYear=?, $colGenre=? WHERE $colID=?");
    mysqli_stmt_bind_param($stmt, "ssssi", $_POST['title'], $_POST['author'], $_POST['year'], $_POST['genre'], $_POST['id']);
    mysqli_stmt_execute($stmt);
    header("Location: books.php");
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

// DELETE BOOK
if(isset($_GET['del'])){
    $stmt = mysqli_prepare($conn, "DELETE FROM $t WHERE $colID=?");
    mysqli_stmt_bind_param($stmt, "i", $_GET['del']);
    mysqli_stmt_execute($stmt);
    header("Location: books.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Books</title>
    <style>
        body { background: #667eea; padding: 20px; font-family: Arial; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 20px; }
        input { width: 100%; padding: 8px; margin: 5px 0; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #667eea; color: white; border: none; }
        table { width: 100%; margin-top: 20px; }
        th { background: #667eea; color: white; padding: 10px; text-align: left; }
        td { padding: 10px; border-bottom: 1px solid #ddd; }
        a { color: #667eea; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h2>📘 Manage Books</h2>
        <a href="index.php">← Back</a>
        
        <form method="post">
            <input type="hidden" name="id" value="<?=x($editData[$colID]??'')?>">
            <input name="title" placeholder="Book Title" value="<?=x($editData[$colTitle]??'')?>" required>
            <input name="author" placeholder="Author" value="<?=x($editData[$colAuthor]??'')?>" required>
            <input name="year" placeholder="Year" type="number" value="<?=x($editData[$colYear]??'')?>" required>
            <input name="genre" placeholder="Genre" value="<?=x($editData[$colGenre]??'')?>" required>
            <button name="<?=$editData?'edit':'add'?>"><?=$editData?'Update':'Add'?></button>
        </form>
        
        <table>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Author</th>
                <th>Year</th>
                <th>Genre</th>
                <th>Actions</th>
            </tr>
            <?php
            $r = mysqli_query($conn, "SELECT * FROM $t ORDER BY $colID DESC");
            while($d = mysqli_fetch_assoc($r)){
                echo "<tr>
                    <td>".x($d[$colID])."</td>
                    <td>".x($d[$colTitle])."</td>
                    <td>".x($d[$colAuthor])."</td>
                    <td>".x($d[$colYear])."</td>
                    <td>".x($d[$colGenre])."</td>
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