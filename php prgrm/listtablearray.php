<html>
<head>
<title>student details</title>
</head>
<body>
<center>
<h1>List S3MCA Students</h1>
<?php
$students=array("Ammu","Anu","Rahul","Jonson","Krishna");
echo "<table border='2'>";
echo"<tr>";
echo"<th>No.</th>";
echo"<th>StudentName</th>";
echo"</tr>";
for ($i = 0; $i < count($students); $i++)
{
 echo "<tr>";
 echo "<td>" . ($i + 1) . "</td>";
 echo "<td>" . $students[$i] . "</td>";
 echo "</tr>";
}
echo"</table>";
?>
</center>
</body>
</html>