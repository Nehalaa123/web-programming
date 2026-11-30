<html>
<head>
<title>cricket players names</title>
</head>
<body>
<h2> Cricket Players Names</h2>
<?php
$name=["Virat kohli","Rohit Sharma","MS Dhoni","KL Rahul","Sachin Tendulkar"];
$t=$name;
echo"<h3>Display using print_r()</h3>";
print_r($name);
echo"<br><br>";

echo"<h3>Sorting using asort()</h3>";
asort($name);
print_r($name);
echo"<br><br>";

echo"<h3>Sorting using arsort()</h3>";
arsort($name);
print_r($name);

?>
</body>
</html>