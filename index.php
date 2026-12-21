<?php
require_once(__DIR__ . "/../include/config_db.php");
require_once(__DIR__ . "/../include/class_db.php");
$sql = new db($DBH);
$dht11 = $sql->select_dht11($dd);
$hcsr04 = $sql->select_hcsr04($dd);
$gps = $sql->select_gps($dd);
$mpu = $sql->select_mpu6050($dd);
echo "DHT11;<br>";
foreach ($dht11 as $row1) 
{
	echo $row1->dato_tid . ": " . $row1->temperatur . " °C, " . $row1->humidity . " %<br>";
}
echo "<br>HCSR04:<br>";
foreach ($hcsr04 as $row2) 
{
	echo $row2->dato_tid . ": Afstanden er: " . $row2->afstand. "cm<br>";
}
echo "<br>GPS:<br>";
foreach ($gps as $row3) 
{
	echo $row3->dato_tid . ": longitude: " . $row3->longitude. "  latitude: ".$row3->latitude. "farten er: ".$row3->fart."<br>";
}
echo "<br>MPU:<br>";
foreach ($mpu as $row4) 
{
	echo $row4->dato_tid . ": accelration:" . $row4->accelration, " drejning: ".$row4->drejning. " tiltning: " . $row4->tilt."<br>";
}
?>