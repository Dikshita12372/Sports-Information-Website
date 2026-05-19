<?php
$conn = mysqli_connect("localhost", "root", "", "sport_contact");

// Table creation (FYIT Level)
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50),
    email VARCHAR(50),
    password VARCHAR(255)
)");

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = $_POST['password']; 

    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$pass')";
    if(mysqli_query($conn, $sql)) {
    header("Location: main.html");
    exit();
}
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration - Sportify</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f4f4; margin: 0; }
        header { background: #7d4242; color: white; padding: 20px; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .container { width: 380px; margin: 50px auto; background: white; padding: 35px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); border-top: 6px solid #7d4242; }
        h2 { text-align: center; color: #444; margin-bottom: 25px; }
        .input-box { margin-bottom: 20px; }
        label { display: block; margin-bottom: 7px; color: #555; font-size: 14px; font-weight: bold; }
        input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-size: 15px; }
        input:focus { border-color: #7d4242; outline: none; background: #fffdfd; }
        .btn { background: #7d4242; color: white; padding: 13px; border: none; width: 100%; border-radius: 6px; cursor: pointer; font-size: 16px; font-weight: bold; transition: 0.3s; }
        .btn:hover { background: #b38f63; transform: translateY(-1px); }
        .msg { text-align: center; color: #2ecc71; background: #e8f8f0; padding: 10px; border-radius: 5px; margin-bottom: 20px; font-size: 14px;}

    </style>
</head>
<body>

<header>
    <h1>Sportify Portal</h1>
</header>

<div class="container">
    <h2>Create Account</h2>
    <?php if($message!="") echo "<div class='msg'>$message</div>"; ?>
    <form method="POST">
        <div class="input-box">
            <label>What's your full name?</label>
            <input type="text" name="name" placeholder="eg.abc" required>
        </div>
        <div class="input-box">
            <label>Your email address</label>
            <input type="email" name="email" placeholder="abc@gmail.com" required>
        </div>
        <div class="input-box">
            <label>Set a strong password</label>
            <input type="password" name="password" placeholder="At least 6 characters" required>
        </div>
        <button type="submit" class="btn">Register Now</button>
    </form>
</div>
</body>
</html>