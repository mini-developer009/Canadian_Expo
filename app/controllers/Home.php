<?php

class Home extends Controller{

	function __construct(){
		$this->initialize();

		$this->data['page_controller'] = 'Home';
	}

	function index($prms){

		//video banner
		$resultRows = $this->database->execute_query("SELECT `link_url` FROM `video_links` WHERE `type` = 'home_banner'");
		$this->data["video_banner"] = array();
		if($resultRows && $resultRows->num_rows > 0){
			while ($row = $resultRows->fetch_assoc()) {
				array_push($this->data["video_banner"], $row["link_url"]);
			}
		}
		
		//banner slider
		$resultRows = $this->database->execute_query("SELECT `id`, `title`, `sub_title`, `image_url` FROM `slider` WHERE `active` = 1");
		$this->data["slider_banner"] = array();
		if($resultRows && $resultRows->num_rows > 0){
			while ($row = $resultRows->fetch_assoc()) {
				array_push($this->data["slider_banner"], $row);
			}
		}


		$this->product_group_list = array();
        $result2 = $this->database->execute_query("SELECT `id`, `name`, `card_image_name`, `banner_name`, `position_weight` FROM `product_group` WHERE `active` = 1");
        if($result2 && $result2->num_rows > 0){
            while($row = $result2->fetch_assoc()){
				$resultRow = $this->database->execute_query("SELECT `product_category`.*, user.name as user_name FROM `product_category` LEFT JOIN `user` ON `user`.`id` = `product_category`.`user_id` WHERE `active`= 1 AND `group_id`='". $row['id'] ."' ORDER BY `product_category`.`position_weight` ASC");
				$row['product_category_list'] = array();
                if($resultRow && $resultRow->num_rows > 0){
                    while($category = $resultRow->fetch_assoc()){
                        array_push($row['product_category_list'], $category);
                    }
                }
                array_push($this->product_group_list, $row);
            }
        }

		//print_r($this->product_group_list);
        
		$this->view('home', ['page_title'=>'Home', 'type'=>'home']);
	}
}

?>