<html>
<head>
<title>celsius into fahrenheit</title>
</head>
<body>
<form method ="post">
Enter Celsius : <input type = "number" name = "c"> <br><br>
<input type = "submit" name = "submit" value="calculate"> <br><br>
</form>

<?php
if(isset($_POST['submit']))
{
$c = $_POST['c'];
$f =($c * 9/5) + 32;

echo "Celsius : $c <br>";
echo "Fahrenheit : $f";
}
?>
</body>
</html>