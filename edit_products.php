<?php

include_once('config.php');

if(isset($_POST['update']))
{
	$id = $_POST['id'];
	$title = $_POST['title'];
	$description = $_POST['description'];
	$price = $_POST['price'];

	$sql = "UPDATE products SET  title=:title, description=:description, price=:price WHERE id=:id";
	$prep = $connect->prepare($sql);
	$prep->bindParam(':id', $id);
	$prep->bindParam(':title', $title);
	$prep->bindParam(':description', $description);
	$prep->bindParam(':price', $price);

	$prep->execute();

	header("Location:dashboard2.php");
}


?>