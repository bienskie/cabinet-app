<?php

require_once 'app/controllers/AuthController.php';
require_once 'app/controllers/CabinetController.php';
require_once 'app/controllers/OrderController.php';

$page = $_GET['page'] ?? 'home';

switch ($page) {

    case 'home':
        require 'app/views/home/home.php';
        break;
    case 'login':
        require 'app/views/auth/login.php';
        break;
    case 'register':
        require 'app/views/auth/register.php';
        break;

    case 'do_login':
        (new AuthController())->login();
        break;
    case 'do_register':
        (new AuthController())->register();
        break;
    case 'logout':
        (new AuthController())->logout();
        break;

    case 'manufacturer':
        require 'app/views/manufacturer/dashboard.php';
        break;

    case 'customer':
        require 'app/views/customer/dashboard.php';
        break;
    case 'customer_orders':
        require 'app/views/customer/orders.php';
        break;

    case 'create_cabinet':
        (new CabinetController())->store();
        break;
    case 'delete_cabinet':
        (new CabinetController())->delete();
        break;
    case 'add_cabinet':
        require 'app/views/manufacturer/add_cabinet.php';
        break;
    case 'edit_cabinet':
        (new CabinetController())->edit();
        break;
    case 'update_cabinet':
        (new CabinetController())->update();
        break;

    case 'order':
        (new OrderController())->store();
        break;
    case 'update_order':
        (new OrderController())->updateStatus();
        break;
}