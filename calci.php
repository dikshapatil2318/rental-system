<!DOCTYPE html>
<html>
<head>
    <title>Simple Calculator</title>
    <style>
        .calculator {
            width: 300px;
            margin: 50px auto;
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 5px;
        }
        input[type="text"] {
            width: 100%;
            margin-bottom: 10px;
            padding: 5px;
            font-size: 16px;
        }
        input[type="button"] {
            width: 50px;
            height: 50px;
            font-size: 20px;
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <div class="calculator">
        <form method="post">
            <input type="text" name="num1" placeholder="Enter number 1" required><br>
            <input type="text" name="num2" placeholder="Enter number 2" required><br>
            <input type="submit" name="add" value="+">
            <input type="submit" name="subtract" value="-">
            <input type="submit" name="multiply" value="*">
        </form>
        <?php
        if(isset($_POST['add'])) {
            $num1 = $_POST['num1'];
            $num2 = $_POST['num2'];
            $result = $num1 + $num2;
            echo "<h3>Result: $result</h3>";
        }
        if(isset($_POST['subtract'])) {
            $num1 = $_POST['num1'];
            $num2 = $_POST['num2'];
            $result = $num1 - $num2;
            echo "<h3>Result: $result</h3>";
        }
        if(isset($_POST['multiply'])) {
            $num1 = $_POST['num1'];
            $num2 = $_POST['num2'];
            $result = $num1 * $num2;
            echo "<h3>Result: $result</h3>";
        }
        ?>
    </div>
</body>
</html>
