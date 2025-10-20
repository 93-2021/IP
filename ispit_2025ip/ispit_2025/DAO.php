<?php
require_once 'db.php';

class DAO {
	private $db;

	private $STUDENTPOSTOJI="SELECT * FROM student WHERE id=?";
	private $UPDATESTUDENT="UPDATE student SET ime=?, prezime=?, brIndexa=? WHERE id=?";

	public function __construct()
	{
		$this->db = DB::createInstance();
	}

	public function studentExist($id)
	{

		$statement=$this->db->prepare($this->STUDENTPOSTOJI);
		$statement->bindValue(1,$id);

		$statement->execute();

		$result=$statement->fetch();

		if($result)
		{
			return true;
		}
		else
		{
			return false;
		}

	}

	public function getStudent($id)
	{

		$statement=$this->db->prepare($this->STUDENTPOSTOJI);
		$statement->bindValue(1,$id);

		$statement->execute();

		$result=$statement->fetch();
		return $result;

	}

	public function update($id,$ime,$prezime,$brIndexa)
	{
		$statement=$this->db->prepare($this->UPDATESTUDENT);
		$statement->bindValue(1,$ime);
		$statement->bindValue(2,$prezime);
		$statement->bindValue(3,$brIndexa);
		$statement->bindValue(4,$id);
		$statement->execute();
	}




	
}
?>
