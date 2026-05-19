   
   <?php
$conn = mysqli_connect("localhost", "root", "", "sport_contact");


mysqli_query($conn, "CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    message TEXT
)");

if(isset($_POST['post_comment'])) {
    $username = $_POST['username'];
    $message = $_POST['message'];
    $query = "INSERT INTO comments (username,message) VALUES ('$username','$message')";
    mysqli_query($conn,$query);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Community Hub - Sportify</title>
    <style>
        body { font-family: 'Arial', sans-serif; background: #f0f2f5; margin: 0; }
        header { background: #7d4242; color: white; padding: 15px; text-align: center; }
        .main-wrapper { max-width: 600px; margin: 20px auto; padding: 10px; }
        .comment-form { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px; }
        textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; resize: none; box-sizing: border-box; margin-top: 10px; }
        .user-input { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .post-btn { background: #7d4242; color: white; border: none; padding: 10px 20px; border-radius: 20px; cursor: pointer; margin-top: 10px; float: right; }
        .post-btn:hover { background: #b38f63; }
        .chat-bubble { background: white; padding: 15px; border-radius: 15px; margin-bottom: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-left: 4px solid #b38f63; }
        .chat-name { font-weight: bold; color: #7d4242; font-size: 14px; }
        .chat-text { color: #444; margin-top: 5px; }
        .clearfix::after { content: ""; clear: both; display: table; }
        footer {
background: #715A5A;
color: white;
text-align: center;
padding: 15px;
margin-top: 40px;
}

    </style>
</head>
<body>

<header><h1>Community Talk</h1></header>

<div class="main-wrapper">
    <div class="comment-form clearfix">
        <form method="POST">
            <input type="text" name="username" class="user-input" placeholder="Your Name..." required>
            <textarea name="message" rows="3" placeholder="What's on your mind about sports?" required></textarea>
            <button type="submit" name="post_comment" class="post-btn">Share Thoughts</button>
        </form>
    </div>

    <h3 style="color: #666;">Recent Discussions</h3>
    
    <?php
    $data = mysqli_query($conn, "SELECT * FROM comments ORDER BY id DESC");
    while($row = mysqli_fetch_assoc($data)) { ?>
        <div class="chat-bubble">
            <div class="chat-name">@<?php echo htmlspecialchars($row['username']); ?></div>
            <div class="chat-text"><?php echo htmlspecialchars($row['message']); ?></div>
        </div>
    <?php } ?>
</div>
<footer>
<a href="main.html">Back to Home</a>
</footer>
</body>
</html>