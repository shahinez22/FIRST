<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>حساب المعدل</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            direction: rtl;
            text-align: center;
            margin-top: 50px;
        }
        form {
            display: inline-block;
            border: 2px solid #ccc;
            padding: 20px;
            border-radius: 10px;
        }
        input {
            margin: 5px;
            padding: 5px;
            width: 60px;
            text-align: center;
        }
        input[type="submit"] {
            width: auto;
            cursor: pointer;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
        }
        .error { color: red; }
        .result { color: blue; font-weight: bold; }
    </style>
</head>
<body>

<h2>🧮 حساب المعدل الدراسي</h2>

<form method="POST" action="">
    <label>العلامة 1:</label>
    <input type="number" name="note1" step="0.01" required><br>

    <label>العلامة 2:</label>
    <input type="number" name="note2" step="0.01" required><br>

    <label>العلامة 3:</label>
    <input type="number" name="note3" step="0.01" required><br><br>

    <input type="submit" value="احسب المعدل">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $note1 = $_POST['note1'];
    $note2 = $_POST['note2'];
    $note3 = $_POST['note3'];

    // التحقق من أن العلامات بين 0 و20
    if (($note1 < 0 || $note1 > 20) || ($note2 < 0 || $note2 > 20) || ($note3 < 0 || $note3 > 20)) {
        echo "<p class='error'>❌ يجب أن تكون جميع العلامات بين 0 و20.</p>";
    } else {
        $moyenne = ($note1 + $note2 + $note3) / 3;
        echo "<p class='result'>✅ معدلك هو: " . number_format($moyenne, 2) . "</p>";
    }
}
?>

</body>
</html>
