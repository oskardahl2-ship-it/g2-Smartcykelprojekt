<?php
require_once(__DIR__ . "/../include/config_db.php");

class db
{	
	private PDO $db;
	
	
	// classen initaliceres med en connection der kaldes inde fra constructoren
	public function __construct(PDO $db)
	{
		$this->db = $db;
	}	
	
	private function send_response($opret)
	{
		
		try 
		{
			$opret->execute();
			$antal = $opret->rowCount();   // antal indsatte rækker

			if ($antal > 0) 
			{
				http_response_code(200);
				return json_encode(['status' => 'ok']);
			}
			else
			{
				http_response_code(500);
				return json_encode(['status' => 'error', 'rows' => 0]);
			}

		}
		catch (PDOException $e) 
		{
			error_log($e->getMessage());
			http_response_code(500);
			return json_encode(['status' => 'error', 'rows' => 0]);
		}
		
	}
	
	function insert_dht11($temp, $hum)
	{
		$opret = $this->db->prepare("insert into dht11(temperatur, humidity) values(:temp, :hum)");
		$opret->bindparam(':temp', $temp);
		$opret->bindparam(':hum', $hum);
		return $this->send_response($opret);
	}
	
	function select_dht11($dato)
	{
		$select = $this->db->prepare("select dht11.temperatur, dht11.humidity, dht11.dato_tid from dht11 where date(dht11.dato_tid) = :dato");
		$select->bindparam(':dato', $dato);
		$select->execute();
		return $select->fetchAll(PDO::FETCH_OBJ);
	}
	
	function insert_hcsr04($afstand)
	{
		//afstand i cm
		$opret = $this->db->prepare("insert into hcsr04(hcsr04.afstand) values(:afstand)");
		$opret->bindparam(':afstand', $afstand);
		return $this->send_response($opret);
	}
	
	function select_hcsr04($dato)
	{
		//afstand i cm
		$select = $this->db->prepare("select hcsr04.dato_tid, hcsr04.afstand from hcsr04 where date(hcsr04.dato_tid) = :dato");
		$select->bindparam(':dato', $dato);
		$select->execute();
		return $select->fetchAll(PDO::FETCH_OBJ);
	}
	
	function insert_gps($long, $lat, $fart)
	{
		$opret = $this->db->prepare("insert into gps(gps.longitude, gps.latitude, gps.fart) values(:long, :lat, :fart)");
		$opret->bindparam(':long', $long);
		$opret->bindparam(':lat', $lat);
		$opret->bindparam(':fart', $fart);
		return $this->send_response($opret);
	}
	
	function select_gps($dato)
	{
		$select = $this->db->prepare("select gps.longitude, gps.latitude, gps.dato_tid, gps.fart from gps where date(gps.dato_tid) = :dato");
		$select->bindparam(':dato', $dato);
		$select->execute();
		return $select->fetchAll(PDO::FETCH_OBJ);

	}
	
	function insert_mpu6050($accel,$drejning,$tilt)
	{
		$insert = "insert into mpu6050(mpu6050.accelration,mpu6050.drejning,mpu6050.tilt) values(:accel,:drejning,:tilt)";
		$opret = $this->db->prepare($insert);
		$opret->bindparam(':accel', $accel);
		$opret->bindparam(':drejning', $drejning);
		$opret->bindparam(':tilt', $tilt);
		return $this->send_response($opret);
	}
	
	function select_mpu6050($dato)
	{
		$select = $this->db->prepare("select mpu6050.tilt, mpu6050.accelration, mpu6050.drejning, mpu6050.dato_tid from mpu6050 where date(mpu6050.dato_tid) = :dato");
		$select->bindparam(':dato', $dato);
		$select->execute();
		return $select->fetchAll(PDO::FETCH_OBJ);
	}
}
?>