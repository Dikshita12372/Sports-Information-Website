<?php
$conn = mysqli_connect("localhost", "root", "", "sport_contact");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

$createTable = "CREATE TABLE IF NOT EXISTS bmi_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    weight FLOAT NOT NULL,
    height FLOAT NOT NULL,
    bmi FLOAT NOT NULL,
    category VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $createTable);

$bmi = ""; $category = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $weight = $_POST['weight'];
    $height = $_POST['height'];
    $height_m = $height / 100;
    $bmi = round($weight / ($height_m * $height_m), 2);
    if ($bmi < 18.5) $category = "Underweight";
    elseif ($bmi < 24.9) $category = "Normal";
    elseif ($bmi < 29.9) $category = "Overweight";
    else $category = "Obese";

    $sql = "INSERT INTO bmi_records (name, weight, height, bmi, category) VALUES ('$name', '$weight', '$height', '$bmi', '$category')";
    mysqli_query($conn, $sql);
}
?>
<!DOCTYPE html>
<html>
<head>
<title>BMI Calculator - Sportify</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f6f9;
    margin: 0;
}

header {
    background: #7d4242;
    color: white;
    text-align: center;
    padding: 15px;
}

.container {
    width: 50%;
    margin: auto;
    margin-top: 30px;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 0 10px gray;
}

h2 {
    text-align: center;
    color: #7d4242;
}

input {
    width: 100%;
    padding: 8px;
    margin: 5px 0 15px 0;
    border-radius: 5px;
    border: 1px solid #ccc;
}

button {
    background: #7d4242;
    color: white;
    padding: 10px;
    border: none;
    width: 100%;
    border-radius: 5px;
    cursor: pointer;
}

button:hover {
    background: #b38f63;
}

.result {
    text-align: center;
    margin-top: 15px;
    font-weight: bold;
    color: #333;
}
footer {background: #715A5A;color: white;text-align: center;padding: 15px;margin-top: 40px;}
</style>
</head>

<body>

<header>
    <h1> BMI Calculator</h1>
</header>

<div class="container">

    <h2>Calculate Your BMI</h2>

    <form method="post" action="">

        <label>Your Name:</label>
        <input type="text" name="name" required>

        <label>Weight (kg):</label>
        <input type="number" name="weight" step="0.1" required>

        <label>Height (cm):</label>
        <input type="number" name="height" step="0.1" required>

        <button type="submit">Calculate BMI</button>

    </form>

    <div class="result">
        <?php
        if (!empty($bmi)) {
            echo "Your BMI: " . $bmi . "<br>";
            echo "Category: " . $category;
        }
        ?>
    </div>

</div>
<footer>
<a href="main.html">Back to Home</a>
</footer>
</body>
</html>

<?php
mysqli_close($conn);
?>
