<?php
$conn = mysqli_connect("localhost", "root", "", "sport_contact");
if (!$conn) { die("Database connection failed"); }
$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $rating = $_POST['rating'];
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $sql = "INSERT INTO feedback (name, email, rating, message) VALUES ('$name', '$email', '$rating', '$message')";
    if (mysqli_query($conn, $sql)) { $msg = "Thank you! Your feedback has been sent successfully."; }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Us - Sportify</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f4f4; margin: 0; }
        header { background: #7d4242; color: white; padding: 20px; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        
        .container { 
            width: 400px; 
            margin: 40px auto; 
            background: white; 
            padding: 30px; 
            border-radius: 10px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
        }

        h2 { text-align: center; color: #7d4242; margin-top: 0; }
        
        .info { text-align: center; margin-bottom: 20px; color: #555; font-size: 14px; line-height: 1.6; }

        label { font-weight: bold; display: block; margin-bottom: 5px; color: #333; }
        
        input, textarea, select { 
            width: 100%; 
            padding: 12px; 
            margin-bottom: 15px; 
            border: 1px solid #ddd; 
            border-radius: 6px; 
            box-sizing: border-box; 
            font-size: 14px;
        }

        input:focus, textarea:focus, select:focus { border-color: #7d4242; outline: none; background: #fffdfd; }

        .btn { 
            background: #7d4242; 
            color: white; 
            padding: 13px; 
            border: none; 
            width: 100%; 
            border-radius: 6px; 
            cursor: pointer; 
            font-size: 16px; 
            font-weight: bold; 
            transition: 0.3s; 
        }
        
        .btn:hover { background: #b38f63; transform: translateY(-1px); }

        .success { 
            text-align: center; 
            color: #2ecc71; 
            background: #e8f8f0; 
            padding: 10px; 
            border-radius: 5px; 
            margin-bottom: 20px; 
            font-weight: bold;
        }

        footer {background: #715A5A;color: white;text-align: center;padding: 15px;margin-top: 40px;}
    </style>
</head>
<body>

<header>
    <h1>Contact</h1>
</header>

<div class="container">
    <h2>Contact Us</h2>

    <div class="info">
        <p>📧 <b>Email:</b> sportify@sports.com<br>
        📞 <b>Phone:</b> +91 9632541087</p>
    </div>

    <?php if ($msg != "") echo "<div class='success'>$msg</div>"; ?>

    <form method="post">
        <label>Full Name</label>
        <input type="text" name="name" placeholder="Enter your name" required>

        <label>Email ID</label>
        <input type="email" name="email" placeholder="Enter your email" required>

        <label>Rate Our Service</label>
        <select name="rating" required>
            <option value="" disabled selected>Select Rating</option>
            <option value="Excellent">Excellent⭐⭐⭐</option>
            <option value="Good">Good⭐⭐</option>
            <option value="Average">Average⭐</option>
            <option value="Poor">Poor😔</option>
        </select>

        <label>Message</label>
        <textarea name="message" rows="4" placeholder="How can we help you?" required></textarea>

        <button type="submit" class="btn">Submit Feedback</button>
    </form>
</div>
<footer>
<a href="main.html">Back to Home</a>
</footer>
</body>
</html>