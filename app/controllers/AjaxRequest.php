<?php

    class AjaxRequest extends Controller{

        function __construct(){
            $this->initialize(false);
        }

        function index($prms){

        }
        
        function getStatesList(){
            if(!empty($_GET['country_id'])){
                $result = $this->database->execute_query("SELECT * FROM `states` WHERE `active`= 1 AND `country_id`='". $_GET['country_id'] ."'");
                if($result && $result->num_rows > 0){
                    echo '<option value="" selected>---Please Choose States---</option>';
                    while($row = $result->fetch_assoc()){

                        echo '<option value="'. $row['id'] .'">'. $row['name'] .'</option>';

                    }
                }
            }
        }


        function getCityList(){
            if(!empty($_GET['states_id'])){
                $result = $this->database->execute_query("SELECT * FROM `cities` WHERE `active`= 1 AND `state_id`= '". $_GET['states_id'] ."'");
                if($result && $result->num_rows > 0){
                    echo '<option value="" selected>---Please Choose City---</option>';
                    while($row = $result->fetch_assoc()){
                        echo '<option value="'. $row['id'] .'">'. $row['name'] .'</option>';

                    }
                }
            }
        }
    }

?>