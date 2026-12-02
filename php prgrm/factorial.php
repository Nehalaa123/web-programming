<html>
<head>
<title>factorial of number</title>
</head>
<body>
<form method ="post">
Enter Number : <input type = "number" name = "n"> <br><br>
<input type = "submit" name = "submit" value="calculate"> <br><br>
</form>

<?php
if(isset($_POST['submit']))
{
$n = $_POST['n'];
$fact = 1;

for($i=1; $i<=$n; $i++)
{
$fact = $fact * $i;
}

echo "Number : $n <br>";
echo "Factorial : $fact";
}
?>
</body>
</html>