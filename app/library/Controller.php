<?php

class Controller
{
    public $database;
    public $data;

    private function connect_databases()
    {
        $this->database = new Database(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    }

    public function initialize($loodBasicInfo = true)
    {
       $this->connect_databases();

        //collect page nav
        // $this->data["pages"] = array();
		// $items = "SELECT `id`, `title`, `parent_id` FROM `pages` WHERE `visibility`= 1";
		// $result = $this->database->execute_query($items);
		// if($result && $result->num_rows > 0){
		// 	while ($row = $result->fetch_assoc()) {
		// 		array_push($this->data["pages"], $row);
		// 	}
		// }

        $this->data["site_info"] = array();
        $result = $this->database->execute_query("SELECT * FROM `sys_prefs` WHERE `category` = 'setup.company'");
        if($result && $result->num_rows > 0){
			while ($row = $result->fetch_assoc()) {
                $this->data["site_info"][$row["name"]] = $row["value"];
			}
		}

        $this->data["site_info"]["social_links"] = array();
        $result = $this->database->execute_query("SELECT * FROM `social_links` WHERE `active` = 1");
        if($result && $result->num_rows > 0){
			while ($row = $result->fetch_assoc()) {
                array_push($this->data["site_info"]["social_links"], $row);
			}
		}
        
        // $this->data["site_info"] = array();
        // $result = $this->database->execute_query("SELECT * FROM `sys_prefs` WHERE `category` = 'setup.company'");
        // if($result && $result->num_rows > 0){
		// 	while ($row = $result->fetch_assoc()) {
        //         $this->data["site_info"][$row["name"]] = $row["value"];
		// 	}
		// }

        // $this->data["site_info"]["social_links"] = array();
        // $result = $this->database->execute_query("SELECT * FROM `social_links` WHERE `active` = 1");
        // if($result && $result->num_rows > 0){
		// 	while ($row = $result->fetch_assoc()) {
        //         array_push($this->data["site_info"]["social_links"], $row);
		// 	}
		// }

        $this->product_group_list = array();
        $result2 = $this->database->execute_query("SELECT `id`, `name`, `card_image_name`, `banner_name`, `position_weight` FROM `product_group` WHERE `active` = 1");
        if($result2 && $result2->num_rows > 0){
            while($row = $result2->fetch_assoc()){
                $resultRow = $this->database->execute_query("SELECT `id`, `name`, `card_image_name`, `desc_sort`, `position_weight` FROM `product_category` WHERE `group_id` = ". $row['id'] ." AND `active`= 1");
                $row['product_category_list'] = array();
                if($resultRow && $resultRow->num_rows > 0){
                    while($category = $resultRow->fetch_assoc()){
                        array_push($row['product_category_list'], $category);
                    }
                }
                array_push($this->product_group_list, $row);
            }
        }
        // echo "<br> <br><br><br><br><br>";
        // print_r($this->product_group_list);
        //$this->product_category_list = array();
        





    }


    public function model($model, $parms)
    {
        require_once "app/models/" . $model . ".php";
        return new $model([$this->database_1, $this->database_2, $this->database_3], $parms);
    }

    public function view($view, $prms_in_view = [])
    {
        if (file_exists("app/views/" . $view . ".php")) {
            include_once "app/views/" . $view . ".php";
        } else {
            header('Location: errorPage/');
        }
    }

}

?>