<?php
require 'connect.php';
$name ='';
$days='';
$city_id='';

if($_SERVER['REQUEST_METHOD']=="POST"){
	$name=trim($_POST['festival_name']?? '');
	$days=trim($_POST['days']?? '');
	$city_id=trim($_POST['city_id']?? '');

	$stmt=$pdo->prepare('
		INSERT INTO exam_festivals (festival_name,days,city_id) VALUES (?,?,?)');
		$stmt->execute([$name,$days,$city_id]);
		header('Location:index.php');
		exit;
	}

	$stmt=$pdo->prepare('
		SELECT festival_name,days,exam_cities.city_name
		FROM exam_festivals
		JOIN exam_cities
		ON exam_festivals.city_id=exam_cities.city_id');
	$stmt->execute();
	$list=$stmt->fetchAll();
?>



<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Read</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<h1> Festivals </h1>
	<br>

	<form method="post">
		Festival name : <input type="text" name="festival_name" value="<?=htmlspecialchars($name)?>">
		<br>
		Days : <input type="number" name="days" value="<?=htmlspecialchars($days)?>">
		<br>
		City_id : <input type="number" name="city_id" value="<?=htmlspecialchars($city_id)?>">
		<br>
		<button type="submit"> Add </button>

	</form>

	<br><br><br>
	<table border="1">

		<tr>
			<th> Festival name </th>
			<th> Days </th>
			<th> City Name </th>
		</tr>

		<?php foreach($list as $row):?>
		<tr>
			<td> <?=htmlspecialchars($row['festival_name'])?> </td>
			<td> <?=$row['days']?> </td>
			<td> <?=$row['city_name']?> </td>
		</tr>
		<?php endforeach; ?>

	</table>

</body>
</html>