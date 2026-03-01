<?php

class Database
{
	private $connection;

	function __construct($db_host, $db_user, $db_password, $db_name){
		try {
			$this->connection = new mysqli($db_host, $db_user, $db_password, $db_name);
		}catch(Exception $e){
			//display custom message
			//echo $e->errorMessage();
		}

		if($this->connection->connect_error){
			echo "Database '$db_name' connection failed!";
		}else{
			// Change character set to utf8
			$this->connection->set_charset("utf8");
		}
	}

	function execute_query($sql){
		return $this->connection->query($sql);
	}

	function write($sql){
		$this->connection->query($sql);
		return $this->connection->insert_id;
	}


	function close(){
		$this->connection->close();
	}
}


?>