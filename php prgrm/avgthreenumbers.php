<html>
<head>
<title>avg three numbers</title>
</head>
<body>
<form method="post">
Enter Number 1 : <input type="number" name="n1"><br><br>
Enter Number 2 : <input type="number" name="n2"><br><br>
Enter Number 3 : <input type="number" name="n3"><br><br>
<input type="submit" name="submit" value="calculate">
</form>

<?php
if(isset($_POST['submit']))
{
$n1 = $_POST['n1'];
$n2 = $_POST['n2'];
$n3 = $_POST['n3'];

$total = $n1 + $n2 + $n3;
$avg = $total/3;

echo "Total : $total <br>";
echo "Average : $avg";
}
?>
</body>
</html>