<?php
session_start();

header('Content-Type: text/html; charset=utf-8');
date_default_timezone_set("Etc/GMT+3");

// ===================================================
// MYSQL PRINCIPAL
// ===================================================
$db_host = "localhost";
$db_username = "root";
$db_password = "";
$db_name = "sistemavalencio";

global $pdoM;
try {
    $pdoM = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_username, $db_password);
    $pdoM->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão com MySQL principal: " . $e->getMessage());
}

// ===================================================
// SQL SERVER ÚNICO
// ===================================================
$sqlsrv_host = "192.168.0.249";   // 🔹 ajuste se precisar apontar pra Jataí
$sqlsrv_db   = "SATKVALENCIO";
$sqlsrv_user = "dbcliente";
$sqlsrv_pass = "Vic@2025";

global $pdoS;
try {
    $dsn = "sqlsrv:Server=$sqlsrv_host;Database=$sqlsrv_db";
    $pdoS = new PDO($dsn, $sqlsrv_user, $sqlsrv_pass);
    $pdoS->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão com SQL Server: " . $e->getMessage());
}
