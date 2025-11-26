<?php
include "config.php";

/* --------------------------------------
   SEARCH CONFIGURATION
   This searches the members table in library_db
---------------------------------------*/

$results = [];

if(isset($_GET['search']) && !empty($_GET['keyword'])){
    $keyword = "%".$_GET['keyword']."%";
    $stmt = mysqli_prepare($conn, "SELECT * FROM members WHERE name LIKE ?");
    mysqli_stmt_bind_param($stmt, "s", $keyword);
    mysqli_stmt_execute($stmt);
    $results = mysqli_stmt_get_result($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Members</title>
    <style>
        body { background: #667eea; padding: 20px; font-family: Arial; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 20px; }
        input[type="text"] { width: 70%; padding: 10px; margin-right: 10px; }
        button { padding: 10px 20px; background: #667eea; color: white; border: none; }
        table { width: 100%; margin-top: 20px; }
        th { background: #667eea; color: white; padding: 10px; text-align: left; }
        td { padding: 10px; border-bottom: 1px solid #ddd; }
        .no-results { text-align: center; padding: 40px; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <h2>🔎 Search Members</h2>
        <a href="index.php">← Back</a>
        
        <form method="get">
            <input type="text" name="keyword" placeholder="Enter member name" 
                   value="<?=isset($_GET['keyword']) ? x($_GET['keyword']) : ''?>" required>
            <button type="submit" name="search">Search</button>
        </form>
        
        <?php if(isset($_GET['search'])): ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Contact</th>
                </tr>
                
                <?php 
                if(mysqli_num_rows($results) > 0) {
                    while($row = mysqli_fetch_assoc($results)){ ?>
                        <tr>
                            <td><?= x($row['memberID']); ?></td>
                            <td><?= x($row['name']); ?></td>
                            <td><?= x($row['contact']); ?></td>
                        </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="3" class="no-results">
                            No members found matching your search.
                        </td>
                    </tr>
                <?php } ?>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>