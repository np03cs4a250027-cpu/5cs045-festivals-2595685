<?php
require 'connect.php';
$stmt=$pdo->prepare('
		SELECT * FROM exam_festivals');
$stmt->execute();
$list=$stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Read</title>
</head>
<body>
	<h1> Festivals </h1>
	<br>
	<table>
		<tr>
			<th> Festival name </th>
			<th> Days </th>
			<th> City ID </th>
		</tr>

		<?php foreach($list as $row):?>
		<tr>
			<td> <?=htmlspecialchars($list['festival_name'])?> </td>
			<td> <?=htmlspecialchars($list['days'])?> </td>
			<td> <?=($list['city_id'])?> </td>
		</tr>
		<?php endforeach; ?>




		
	</table>

</body>
</html>