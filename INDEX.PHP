<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9; /* Light grey background */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        
        .container {
            padding: 20px 40px;
            border-radius: 8px;
            max-width: 600px;
            width: 100%;
            text-align: center;
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
            font-size: 1.8em;
        }
        
        .menu-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: center;
        }
        
        .menu-card {
            background-color: #5c6bc0; /* Primary button color */
            color: white;
            text-decoration: none;
            padding: 15px 10px;
            border-radius: 6px;
            flex-basis: calc(50% - 15px); /* Two columns layout */
            transition: background-color 0.2s;
            font-size: 1em;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 120px;
        }
        
        .menu-card:hover {
            background-color: #3f51b5; /* Darker on hover */
        }
        
        .menu-card .icon {
            font-size: 1.5em;
            margin-bottom: 5px;
        }

        .welcome {
            margin-top: 25px;
            color: #666;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1> Library System Menu</h1>
        
        <div class="menu-grid">
            <a href="books.php" class="menu-card">
                <span class="icon"></span>
                Manage Books
            </a>
            
            <a href="members.php" class="menu-card">
                <span class="icon"></span>
                Manage Members
            </a>
            
            <a href="borrow.php" class="menu-card">
                <span class="icon"></span>
                Borrow Records
            </a>
            
            <a href="search_book.php" class="menu-card">
                <span class="icon"></span>
                Search Books
            </a>
            
            <a href="search_member.php" class="menu-card">
                <span class="icon"></span>
                Search Members
            </a>
        </div>
    </div>
</body>
</html>