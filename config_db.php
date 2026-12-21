<?php
// DATABASER

class dbh
{
	//Variabelest
	private $hostpdo;
	private $dbpdo;
	private $dbuserpdo;
	private $dbpasswordpdo;
	
		//PDO database

	function connect()
	{
		$this->hostpdo = '192.168.10.3';
		$this->dbpdo = 'scs';
		$this->dbuserpdo = 'Gruppe2';
		$this-> dbpasswordpdo = 'Gruppe2projekt';
		$DBH = new PDO(
						"mysql:host=" . $this->hostpdo . ";dbname=" . $this->dbpdo . ";charset=utf8mb4",
						$this->dbuserpdo,
						$this->dbpasswordpdo
						);
		$DBH->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		$DBH->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
		return $DBH;
	}
}
try
{
	$con = new dbh();
	$DBH = $con->connect();
}
catch (PDOException $e)
{
    error_log($e->getMessage());
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['status' => 'error', 'message' => 'Databasefejl']);
    exit;
}
$dd=date('Y-m-d');
?>