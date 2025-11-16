<?php
    //conexion a base de datos usando PDO
    $host = 'localhost';
    $db = 'pry_crud_usuarios';
    $user = 'pry_crud_usuarios';
    $pass = 'pry_crud_usuarios';

    $charset = 'utf8mb4';
    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";

    try{
        //conexion a la base de datos
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    }catch(\Throwable $th){
        echo "Error de conexion ".$th->getMessage();
        exit;
    
    }
        

?>