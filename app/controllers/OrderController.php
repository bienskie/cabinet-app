<?php
require_once '../app/models/Order.php';
require_once '../app/core/Auth.php';
require_once '../app/core/Controller.php';

class OrderController extends Controller
{

    public function store()
    {
        (new Order())->create([
            'customer_id' => Auth::user()['id'],
            'cabinet_id' => $_POST['cabinet_id'],
            'quantity' => $_POST['quantity']
        ]);

        $this->redirect('index.php?page=customer_orders');
    }

    public function updateStatus()
    {

        // optional: restrict to manufacturer only
        if (Auth::user()['role'] != 'manufacturer') {
            die("Access denied");
        }

        // validate inputs
        $id = $_GET['id'] ?? null;
        $status = $_GET['status'] ?? null;

        $allowedStatus = ['pending', 'approved', 'completed'];

        if (!$id || !in_array($status, $allowedStatus)) {
            die("Invalid request");
        }

        // update status
        (new Order())->updateStatus($id, $status);

        // redirect back to orders page
        header("Location: index.php?page=manufacturer");
        exit;
    }

}