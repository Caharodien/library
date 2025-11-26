<!DOCTYPE html>
<html>
<head>
    <title>Library System</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f9;
            padding: 50px;
            text-align: center;
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
        }
        
        .menu {
            max-width: 500px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        a {
            background: #5c6bc0;
            color: white;
            padding: 20px;
            text-decoration: none;
            border-radius: 6px;
        }
        
        a:hover {
            background: #3f51b5;
        }
    </style>
</head>
<body>
    <h1> Library System</h1>
    
    <div class="menu">
        <a href="books.php"> Manage Books</a>
        <a href="members.php"> Manage Members</a>
        <a href="borrow.php"> Borrow Records</a>
        <a href="search_book.php"> Search Books</a>
        <a href="search_member.php"> Search Members</a>
    </div>
</body>
</html>