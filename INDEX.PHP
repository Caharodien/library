<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library System</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 50px;
            max-width: 800px;
            width: 100%;
        }
        
        h1 {
            color: #667eea;
            text-align: center;
            margin-bottom: 40px;
            font-size: 2.5em;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .menu-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            font-size: 1.1em;
        }
        
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        .menu-card .icon {
            font-size: 3em;
            margin-bottom: 15px;
            display: block;
        }
        
        .welcome {
            text-align: center;
            color: #666;
            margin-top: 30px;
            font-size: 1.1em;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📚 Library Management System</h1>
        
        <div class="menu-grid">
            <a href="books.php" class="menu-card">
                <span class="icon">📘</span>
                Manage Books
            </a>
            
            <a href="members.php" class="menu-card">
                <span class="icon">🧑</span>
                Manage Members
            </a>
            
            <a href="borrow.php" class="menu-card">
                <span class="icon">📋</span>
                Borrow Records
            </a>
            
            <a href="search_book.php" class="menu-card">
                <span class="icon">🔍</span>
                Search Books
            </a>
            
            <a href="search_member.php" class="menu-card">
                <span class="icon">🔎</span>
                Search Members
            </a>
        </div>
        
        <p class="welcome">Welcome to the Library Management System! Select an option above to get started.</p>
    </div>
</body>
</html>