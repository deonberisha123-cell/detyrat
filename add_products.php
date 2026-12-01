
<?php

	include_once('config.php');	


	if(isset($_POST['submit']))
	{
		$title = $_POST['title'];
		$description = $_POST['description'];
		$price = $_POST['price'];

		if(empty($title) || empty($description) || empty($price))
		{
			echo "You need to fill all the fields.";
		}
		else
		{
			$sql = "SELECT title FROM products WHERE title=:title";

			$tempSQL = $connect->prepare($sql);
			$tempSQL->bindParam(':title', $title);
			$tempSQL->execute();

			if($tempSQL->rowCount() > 0)
			{
				echo "Name exists!";
				header( "refresh:2; url=register_products.php" ); 
			}
			else
			{
				$sql = "insert into products (  title, description, price) values ( :title, :description, :price)";
				$insertSql = $connect->prepare($sql);
			
	
				$insertSql->bindParam(':title', $title); 
				$insertSql->bindParam(':description', $description);
				$insertSql->bindParam(':price', $price);


				$insertSql->execute();

				echo "Data saved successfully ...";
				header( "refresh:2; url=dashboard2.php" ); 
			}
		}
	}
?>