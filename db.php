<?php 

    $db_name = "moviestar";
    $db_host = "localhost";
    $db_user = "root";
    $db_pass = "";

    try {
        $conn = new PDO("mysql:dbname=" .$db_name.";host=" .$db_host, $db_user, $db_pass);

        // habilitar erros PDO
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    } catch (PDOException $e) {
        echo "Erro de conexão com banco de dados: " . $e->getMessage();
        die();
    }

    // Habilitar exibição de erros
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);