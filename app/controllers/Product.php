<?php

use function PHPSTORM_META\type;

class Product extends Controller{

	function __construct(){
		$this->initialize();

		$this->data['page_controller'] = 'Product';
	}
	function index($prms){
		$this->details($prms);
	}

	function details($prms){
		//Product category menu list
		$result = $this->database->execute_query("SELECT * FROM `product_category` WHERE `active` = 1");
		$this->product_category = array();
		if($result && $result->num_rows > 0){
			while($row = $result->fetch_assoc()){
				array_push($this->product_category, $row);
			}
		}

		//Product feature image banner
		$result2 = $this->database->execute_query("SELECT * FROM `product_category` WHERE `active`= 1 AND `id`='". $prms[0] ."'");
		if($result2 && $result2->num_rows > 0){
			$row = $result2->fetch_assoc();
			$this->active_name = $row['name'];
			$this->active_feature = $row['feature_image'];
		} 
		//print_r($this->inactive_feature);

		if(isset($prms[0])){
			$this->product_details = array();
			$result3 = $this->database->execute_query("SELECT `product`.*, user.name as user_name FROM `product` LEFT JOIN product_category ON product_category.id = product.category_id LEFT JOIN `user` ON user.id = product_category.user_id WHERE `product`.`active`= 1 AND product.category_id ='". $prms[0] ."'  ORDER BY `product`.`position_weight` ASC");
			if($result3 && $result3->num_rows > 0){
				while($row = $result3->fetch_assoc()){
					array_push($this->product_details, $row);
				}
			}
		}
		$this->view('product', ['page_title'=>'Product Details', 'type'=>'product_detials']);
	}

	function order_form($prms){
		$this->product_list_id = $prms[0];
		if(isset($prms[0])){
			// $result2 = $this->database->execute_query("SELECT `product`.*, user.name as user_name FROM `product` LEFT JOIN product_category ON product_category.id = product.category_id LEFT JOIN `user` ON user.id = product_category.user_id WHERE product.id ='". $prms[0] ."'");
			$result = $this->database->execute_query("SELECT * FROM `product` WHERE `id` ='". $prms[0] ."'");
			if($result && $result->num_rows > 0){
				$row = $result->fetch_assoc();
				$this->product_title = $row['title'];	
				$this->product_order_images = $row['feature_image_name'];	
			}
		}


		$this->product_order_list = array();
		$result2 = $this->database->execute_query("SELECT `id`, `title` FROM `product` WHERE `active`= 1");
		if($result2 && $result2->num_rows > 0){
			while($row = $result2->fetch_assoc()){
				array_push($this->product_order_list, $row);
			}
		}
		//print_r($this->product_order_list);

		$result3 = $this->database->execute_query("SELECT * FROM `countries` WHERE `active`= 1");
		$this->countries_list = array();
		if($result3 && $result3->num_rows > 0){
			while($row = $result3->fetch_assoc()){
				array_push($this->countries_list, $row);
			}
		}

		$this->data["site_info"]["map_iframe"] = "";
        $result4 = $this->database->execute_query("SELECT * FROM `sys_prefs` WHERE `name` = 'map_iframe'");
        if($result4 && $result4->num_rows > 0){
			$row = $result4->fetch_assoc();
			$this->data["site_info"]["map_iframe"] = $row["value"];
		}


		//product units list
		$result5 = $this->database->execute_query("SELECT * FROM `product_units`");
		$this->product_units_list = array();
		if($result5 && $result5->num_rows > 0){
			while($row = $result5->fetch_assoc()){
				array_push($this->product_units_list, $row);
			}
		}

		//order data request submit
		$this->input_error_message = null;
		if(isset($_POST['order_confirm'])){
			
			$name = trim($_POST['name']);
			$company = $_POST['company'];
			$product_id = trim($_POST['product_list']);
			$product_qty = trim($_POST['product_qty']);
			$product_units_id = trim($_POST['product_units_id']);
			
			$cities_id = trim($_POST['cities_id']);
			$email = trim($_POST['email']);
			$mobile = trim($_POST['mobile']);
			$object = $_POST['object'];
			$message = trim($_POST['message']);
			if($name == null){
				$this->input_error_message["name"] = true;
			}
			if($product_id == null){
				$this->input_error_message["product_list"] = true;
			}
			if($product_qty == null){
				$this->input_error_message["product_qty"] = true;
			}
			if($product_units_id == null){
				$this->input_error_message["product_units_id"] = true;
			}
	
			if($cities_id == null){
				$this->input_error_message["cities_id"] = true;
			}
			if($email == null){
				$this->input_error_message["email"] = true;
			}
			if($mobile == null){
				$this->input_error_message["mobile"] = true;
			}
			
			if($this->input_error_message == null){
				$result = $this->database->write("INSERT INTO `customer_order`(`name`, `company`, `product_id`, `product_qty`,`unit_id`, `cities_id`, `email`, `phone`, `object`, `message`) VALUES ('$name','$company','$product_id','$product_qty','$product_units_id','$cities_id','$email','$mobile','$object','$message')");
				if($result == true){
					$_SESSION['success_message'] = "Product ". $this->product_title ." order successfuly";
					header('Location:' . ROOT_URL. 'product/order_form/'.$this->product_list_id);
					exit();
				}else{
					$_SESSION['error_message'] = "product order not inserted please try again later!";
				}
			}
		}
		
		

		$this->view('product', ['page_title'=>'Product Order Form', 'type'=>'product_order_form']);
	}
}

?>