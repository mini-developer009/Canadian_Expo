<?php

class Showorder extends Controller {

    function __construct(){
        $this->initialize();
        $this->data['page_controller'] = 'Showorder';
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    function index($prms){
        $this->data['error'] = '';

        // 1. Handle Logout
        if (isset($_GET['logout'])) {
            unset($_SESSION['admin_logged_in']);
            header("Location: " . ROOT_URL . "showorder");
            exit;
        }

        // 2. Handle Login Submission
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login_submit'])) {
            $email    = addslashes($_POST['email']);
            $password = md5($_POST['password']);

            $query      = "SELECT * FROM `user` WHERE `email` = '$email' AND `password` = '$password' LIMIT 1";
            $resultRows = $this->database->execute_query($query);

            if ($resultRows && $resultRows->num_rows > 0) {
                $_SESSION['admin_logged_in'] = true;
                header("Location: " . ROOT_URL . "showorder");
                exit;
            } else {
                $this->data['error'] = 'Invalid email or password.';
            }
        }

        // 3. Routing
        if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {

            /*
             * CORRECT column names from the actual DB schema:
             *   product          → title, feature_image_name  (NOT product_name / card_image_name)
             *   customer_order   → phone  (NOT mobile), no stamp column
             *   product_units    → abbreviation, name
             *   cities           → name
             *   product_category → name
             */
            $sql = "
                SELECT
                    co.id,
                    co.name,
                    co.company,
                    co.product_id,
                    co.product_qty,
                    co.unit_id,
                    co.cities_id,
                    co.email,
                    co.phone,
                    co.object,
                    co.message,
                    co.status,

                    p.title           AS linked_product_name,
                    p.feature_image_name AS linked_product_image,
                    p.price           AS linked_product_price,
                    p.description     AS linked_product_description,

                    pc.name           AS linked_category_name,
                    pu.abbreviation   AS linked_unit_abbreviation,
                    pu.name           AS linked_unit_name,
                    ci.name           AS linked_city_name

                FROM `customer_order` co
                LEFT JOIN `product`          p  ON co.product_id = p.id
                LEFT JOIN `product_category` pc ON p.category_id = pc.id
                LEFT JOIN `product_units`    pu ON co.unit_id    = pu.id
                LEFT JOIN `cities`           ci ON co.cities_id  = ci.id
                ORDER BY co.id DESC
            ";

            $resultOrders       = $this->database->execute_query($sql);
            $this->data['orders'] = array();

            if ($resultOrders && $resultOrders->num_rows > 0) {
                while ($row = $resultOrders->fetch_assoc()) {
                    array_push($this->data['orders'], $row);
                }
            }

            $this->view('showorder', [
                'page_title' => 'Order Dashboard',
                'type'       => 'dashboard',
                'admin_data' => $this->data
            ]);

        } else {
            $this->view('showorder', [
                'page_title' => 'Admin Login',
                'type'       => 'login',
                'admin_data' => $this->data
            ]);
        }
    }
}
?>