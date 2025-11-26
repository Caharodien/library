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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Books - Library System</title>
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
            margin-bottom: 30px;
            font-size: 2em;
            text-align: center;
        }
        
        .back-btn {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 30px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .back-btn:hover {
            background: #764ba2;
            transform: translateX(-5px);
        }
        
        .search-section {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 40px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        form {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        input[type="text"] {
            flex: 1;
            padding: 15px 20px;
            border: 2px solid #ddd;
            border-radius: 10px;
            font-size: 1em;
            transition: all 0.3s ease;
        }
        
        input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        button {
            padding: 15px 35px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1em;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            white-space: nowrap;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        
        button:active {
            transform: translateY(0);
        }
        
        .results-section {
            margin-top: 30px;
        }
        
        .results-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 10px 10px 0 0;
            font-weight: 600;
            font-size: 1.1em;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 0 0 10px 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            font-size: 0.95em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            color: #333;
        }
        
        tr:last-child td {
            border-bottom: none;
        }
        
        tr:hover {
            background: #f8f9fa;
            transition: background 0.2s ease;
        }
        
        .no-results {
            text-align: center;
            padding: 60px 20px;
            color: #666;
            font-size: 1.1em;
        }
        
        .no-results .icon {
            font-size: 4em;
            margin-bottom: 20px;
            display: block;
        }
        
        .search-info {
            background: #e3f2fd;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            color: #1976d2;
            border-left: 4px solid #2196f3;
        }
        
        .result-count {
            font-weight: 600;
            color: #667eea;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            
            form {
                flex-direction: column;
            }
            
            button {
                width: 100%;
            }
            
            table {
                font-size: 0.9em;
            }
            
            th, td {
                padding: 10px;
            }
        }
        
        /* Responsive table for mobile */
        @media (max-width: 600px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }
            
            thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }
            
            tr {
                margin-bottom: 15px;
                border: 1px solid #ddd;
                border-radius: 8px;
                overflow: hidden;
            }
            
            td {
                border: none;
                position: relative;
                padding-left: 50%;
                text-align: right;
            }
            
            td:before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                font-weight: 600;
                color: #667eea;
                text-align: left;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🔍 Search Books</h2>
        
        <a href="index.php" class="back-btn">← Back to Menu</a>
        
        <div class="search-section">
            <form method="get">
                <input type="text" 
                       name="keyword" 
                       placeholder="Enter book title, author, or genre..." 
                       value="<?=isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword'], ENT_QUOTES, 'UTF-8') : ''?>" 
                       required
                       autofocus>
                <button type="submit" name="search">🔍 Search</button>
            </form>
        </div>
        
        <?php if($searchPerformed): ?>
            
            <?php 
            $resultCount = mysqli_num_rows($results);
            if($resultCount > 0): 
            ?>
                <div class="search-info">
                    Found <span class="result-count"><?= $resultCount ?></span> book(s) matching "<?= htmlspecialchars($_GET['keyword'], ENT_QUOTES, 'UTF-8') ?>"
                </div>
            <?php endif; ?>
            
            <div class="results-section">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Year Published</th>
                            <th>Genre</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if($resultCount > 0) {
                            while($row = mysqli_fetch_assoc($results)){ ?>
                                <tr>
                                    <td data-label="ID"><?= htmlspecialchars($row['bookID'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td data-label="Title"><?= htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td data-label="Author"><?= htmlspecialchars($row['author'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td data-label="Year"><?= htmlspecialchars($row['yearPub'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td data-label="Genre"><?= htmlspecialchars($row['genre'], ENT_QUOTES, 'UTF-8'); ?></td>
                                </tr>
                            <?php }
                        } else { ?>
                            <tr>
                                <td colspan="5" class="no-results">
                                    <span class="icon">📚</span>
                                    <strong>No books found</strong><br>
                                    No books match your search for "<?= htmlspecialchars($_GET['keyword'], ENT_QUOTES, 'UTF-8') ?>"<br>
                                    <small>Try searching with different keywords</small>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            
        <?php else: ?>
            
            <div class="no-results">
                <span class="icon">📖</span>
                <strong>Start your search</strong><br>
                Enter a book title, author name, or genre to find books in the library
            </div>
            
        <?php endif; ?>
    </div>
</body>
</html>