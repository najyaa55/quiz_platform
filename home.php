<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <style>
    /* Reset and base styles */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        background: linear-gradient(120deg, #fddb92, #d1fdff);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .container {
        background-color: #ffffff;
        width: 95%;
        max-width: 500px;
        border-radius: 20px;
        padding: 30px 40px;
        text-align: center;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        transition: transform 0.3s ease;
    }

    .container:hover {
        transform: translateY(-5px);
    }

    h2 {
        color: #333;
        font-size: 28px;
        margin-bottom: 15px;
    }

    h3 {
        color: #555;
        font-size: 20px;
        margin-bottom: 25px;
    }

    ul {
        list-style: none;
        padding: 0;
        margin-bottom: 25px;
    }

    ul li {
        margin: 12px 0;
    }

    ul li a {
        display: block;
        padding: 14px;
        border-radius: 15px;
        background: #ffb6b9;
        color: #fff;
        text-decoration: none;
        font-weight: 600;
        font-size: 18px;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(255, 182, 185, 0.4);
    }

    ul li a:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(255, 182, 185, 0.5);
        background: #ff8fa3;
    }

    a.logout {
        display: inline-block;
        padding: 12px 25px;
        background: #ff6f91;
        color: #fff;
        text-decoration: none;
        border-radius: 15px;
        transition: all 0.3s ease;
        font-weight: 600;
        font-size: 16px;
        margin-top: 15px;
        box-shadow: 0 5px 15px rgba(255, 111, 145, 0.4);
    }

    a.logout:hover {
        background: #ff3d6b;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(255, 61, 107, 0.5);
    }
</style>

</head>
<body>
    <div class="container">
        <h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
        <h3>Select a Quiz:</h3>
        <ul>
            <li><a href="myquiz1.html">General Knowledge </a></li>
             <li><a href="myquiz2.html">Science & Technology </a></li>
              <li><a href="myquiz3.html">Sports </a></li>
               <li><a href="myquiz4.html">Geography</a></li>
                <li><a href="myquiz5.html">History & Culture </a></li>
            
        </ul>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</body>
</html>
