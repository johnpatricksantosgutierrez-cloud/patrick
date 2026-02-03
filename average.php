<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <label>Student Name</label>
        <input type="text" name="studentname" required>
        <br>
        <label>Filipino</label>
        <input type="number" name="num1" required>
        <br>
        <label>Math</label>
        <input type="number" name="num2" required>
        <br>
        <label>Science</label>
        <input type="number" name="num3" required>
        <br>
        <label>English</label>
        <input type="number" name="num4" required>
        <br>
        <label>Computer</label>
        <input type="number" name="num5" required>
        <br>
        <button type="submit" name="submit">add</button>

    </form>
        <?php
        if(isset($_POST['submit'])){
            $num1 = $_POST["num1"];
            $num2 = $_POST['num2'];
            $num3 = $_POST['num3'];
            $num4 = $_POST['num4'];
            $num5 = $_POST['num5'];

            $totalsum = ($num1 + $num2 + $num3 + $num4 + $num5)/5;
            echo "Average is: $totalsum";
        }
        ?>
        
</body>
</html>