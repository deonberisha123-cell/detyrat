<?php

$host = "localhost";
$user = "root";
$db = "test";
$pass = "";


//krijimi i tabeles
//  try {
//      $pdo = new PDO("mysql:host=$host;dbname=$db", $user,$pass);

//      $sql= "CREATE TABLE products (id INT (6) NOT NULL AUTO_INCREMENT PRIMARY KEY,
//      username VARCHAR(30) NOT NULL, password VARCHAR(30) NOT NULL )";

//      $pdo->exec($sql);

//      echo "Tabela u krijua me sukses";

//  }
//  catch(Expetion $e){
//      echo"Tabela nuk u krijua";
//  } 


//krijimi i kolonave
try {

$pdo = new PDO("mysql:host=localhost;dbname=test","root","");

$sql = "ALTER TABLE products ADD price VARCHAR(255)";

$pdo->exec($sql);

echo "Kolona u shtua me sukses!!!!!!!!!!!!!!!!!!!!!!!";
}
catch(PDOException $e){
    echo "ERROR";
}



?>