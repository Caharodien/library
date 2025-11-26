<?php
include "config.php";

/* --------------------------------------
   SEARCH CONFIGURATION
   This searches the books table in library_db
   
   To modify search behavior:
   - Change table name in $table variable
   - Modify column names in the SELECT query
   - Adjust LIKE conditions for different search fields
---------------------------------------*/

$results = [];
$searchPerformed = false;

if(isset($_GET['search']) && !empty($_GET['keyword'])){
    $searchPerformed = true;
    $keyword = "%".$_GET['keyword']."%";
    
    // Use prepared statement to prevent SQL injection
    $stmt = mysqli_prepare($conn, "SELECT * FROM books WHERE title LIKE ? OR author LIKE ? OR genre LIKE ?");
    mysqli_stmt_bind_param($stmt, "sss", $keyword, $keyword, $keyword);
    mysqli_stmt_execute($stmt);
    $results = mysqli_stmt_get_result($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Books</title>
    <style>
        body { background: #667eea; padding: 20px; font-family: Arial; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 20px; }
        input[type="text"] { width: 70%; padding: 10px; margin-right: 10px; }
        button { padding: 10px 20px; background: #667eea; color: white; border: none; }
        table { width: 100%; margin-top: 20px; }
        th { background: #667eea; color: white; padding: 10px; text-align: left; }
        td { padding: 10px; border-bottom: 1px solid #ddd; }
        .no-results { text-align: center; padding: 40px; color: #666; }
        .info { background: #e3f2fd; padding: 10px; margin: 15px 0; color: #1976d2; }
    </style>
</head>
<body>
    <div class="container">
        <h2>🔍 Search Books</h2>
        <a href="index.php">← Back</a>
        
        <form method="get">
            <input type="text" name="keyword" placeholder="Enter book title, author, or genre..." 
                   value="<?=isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''?>" required>
            <button type="submit" name="search">Search</button>
        </form>
        
        <?php if($searchPerformed): ?>
            
            <?php 
            $resultCount = mysqli_num_rows($results);
            if($resultCount > 0): 
            ?>
                <div class="info">
                    Found <?= $resultCount ?> book(s) matching "<?= htmlspecialchars($_GET['keyword']) ?>"
                </div>
            <?php endif; ?>
            
            <table>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Year</th>
                    <th>Genre</th>
                </tr>
                
                <?php 
                if($resultCount > 0) {
                    while($row = mysqli_fetch_assoc($results)){ ?>
                        <tr>
                            <td><?= htmlspecialchars($row['bookID']); ?></td>
                            <td><?= htmlspecialchars($row['title']); ?></td>
                            <td><?= htmlspecialchars($row['author']); ?></td>
                            <td><?= htmlspecialchars($row['yearPub']); ?></td>
                            <td><?= htmlspecialchars($row['genre']); ?></td>
                        </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="5" class="no-results">
                            No books found matching "<?= htmlspecialchars($_GET['keyword']) ?>"
                        </td>
                    </tr>
                <?php } ?>
            </table>
            
        <?php else: ?>
            
            <div class="no-results">
                📖 Enter a book title, author, or genre to search
            </div>
            
        <?php endif; ?>
    </div>
</body>
</html>