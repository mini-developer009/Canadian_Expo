<?php

use function PHPSTORM_META\type;

class ContactUs extends Controller{

	function __construct(){
		$this->initialize();

		$this->data['page_controller'] = 'contactUs';
	}
	function index($prms){

		$this->data["site_info"]["map_iframe"] = "";
        $result = $this->database->execute_query("SELECT * FROM `sys_prefs` WHERE `name` = 'map_iframe'");
        if($result && $result->num_rows > 0){
			$row = $result->fetch_assoc();
			$this->data["site_info"]["map_iframe"] = $row["value"];
		}
		
		$this->input_error_message = null;
		if(isset($_POST['ifno_send'])){
			$name = trim($_POST['name']);
			$email = trim($_POST['email']);
			$mobile = trim($_POST['mobile']);
			$applicanet = trim($_POST['applicanet']);
			$subject = $_POST['subject'];
			$message = trim($_POST['message']);
			if($name == null){
				$this->input_error_message["name"] = true;
			}
			if($email == null){
				$this->input_error_message["email"] = true;
			}
			if($mobile == null){
				$this->input_error_message["mobile"] = true;
			}
			if($applicanet == null){
				$this->input_error_message["applicanet"] = true;
			}
			if($message == null){
				$this->input_error_message["message"] = true;
			}
			
			if($this->input_error_message == null){
				$result = $this->database->write("INSERT INTO `contact_us`(`name`, `email`, `mobile`, `subject`, `employee_id`, `message`) VALUES ('$name','$email','$mobile','$subject','$applicanet','$message')");
				if($result == true){
					$_SESSION['success_message'] = "Contact information inserted successfuly";
					header('Location:' . ROOT_URL. 'contactUs/');
					exit();
				}else{
					$_SESSION['error_message'] = "Contact information not inserted please try again later!";
				}
			}
		}

		$this->view('contactUs', ['page_title'=>'Contact Us', 'type'=>'contact_us']);
	}
}

?>