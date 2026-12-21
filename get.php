<?php
header('Content-Type: application/json; charset=utf-8');
if (($_GET['key'] ?? '') !== '1_LANG_HEMMELIG_key') {
    http_response_code(403);
    exit('Forbidden');
}
require_once(__DIR__ . "/../include/config_db.php");
require_once(__DIR__ . "/../include/class_db.php");
$sql = new db($DBH);
function fejl()
{
	http_response_code(400);
	return json_encode(['status' => 'error', 'message' => 'Ugyldige værdier']);
}
$id = $_GET['id'] ?? '';

	if($id == 'dht11')
	{
		$temp = $_GET['temp'];
		$hum = $_GET['hum'];
		if (!is_numeric($temp) || !is_numeric($hum)) 
		{
			echo fejl();
			exit;
		}
		echo $sql->insert_dht11($temp, $hum);
	}

	elseif ($id == 'hcsr04')
	{
		$afstand = $_GET['afstand'];
		if (!is_numeric($afstand)) 
		{
			echo fejl();
			exit;
		}
		echo $sql->insert_hcsr04($afstand);
	}

	elseif ($id == 'gps')
	{
		$gps = $_GET['id'];
		$long = $_GET['long'];
		$lat = $_GET['lat'];
		$fart = $_GET['fart'];
		if (!is_numeric($long) || !is_numeric($lat) || !is_numeric($fart)) 
		{
			echo fejl();
			exit;
		}
		echo $sql->insert_gps($long, $lat, $fart);
	}
	
	elseif ($id == 'mpu6050')
	{
		$accel = $_GET['accel'];
		$drejning = $_GET['drejning'];
		$tilt = $_GET['tilt'];
		/*if ( !is_float($tilt) || !is_float($accel) || !is_float($drejning))
		{
			echo fejl();
			exit;
		} */
		echo $sql->insert_mpu6050($accel,$drejning,$tilt);
	}
else
	{
		http_response_code(400);
		echo json_encode(['status' => 'error', 'message' => 'Ukendt id']);
	}