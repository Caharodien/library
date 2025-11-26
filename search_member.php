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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Member</title>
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
            margin-bottom: 30px;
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
            display: flex;
            gap: 15px;
        }
        
        input[type="text"] {
            flex: 1;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1em;
            transition: border-color 0.3s;
        }
        
        input[type="text"]:focus {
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
        }
        
        button:hover {
            transform: translateY(-2px);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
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
        
        .no-results {
            text-align: center;
            padding: 40px;
            color: #666;
            font-size: 1.1em;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🔎 Search Members</h2>
        <a href="index.php" class="back-btn">← Back to Menu</a>
        
        <form method="get">
            <input type="text" name="keyword" placeholder="Enter member name" 
                   value="<?=isset($_GET['keyword']) ? x($_GET['keyword']) : ''?>" required>
            <button type="submit" name="search">🔍 Search</button>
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
                            ❌ No members found matching your search.
                        </td>
                    </tr>
                <?php } ?>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>