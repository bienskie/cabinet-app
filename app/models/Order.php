<?php
require_once '../app/config/database.php';

class Order
{

    private $db;

    public function __construct()
    {
        $this->db = (new Database())->connect();
    }

    public function create($data)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO orders(customer_id,cabinet_id,quantity)
             VALUES(?,?,?)"
        );
        return $stmt->execute([
            $data['customer_id'],
            $data['cabinet_id'],
            $data['quantity']
        ]);
    }

    public function getByCustomer($customer_id)
    {
        $stmt = $this->db->prepare("
        SELECT orders.*, cabinets.name, cabinets.price, cabinets.image
        FROM orders
        JOIN cabinets ON cabinets.id = orders.cabinet_id
        WHERE orders.customer_id = ?
        ORDER BY orders.created_at DESC
    ");
        $stmt->execute([$customer_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAll()
    {
        $stmt = $this->db->query("
        SELECT 
            orders.*,
            users.name AS customer_name,
            cabinets.name AS cabinet_name,
            cabinets.price,
            cabinets.image
        FROM orders
        JOIN users ON users.id = orders.customer_id
        JOIN cabinets ON cabinets.id = orders.cabinet_id
        ORDER BY orders.created_at DESC
    ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $status)
    {
        $stmt = $this->db->prepare("UPDATE orders SET status=? WHERE id=?");
        return $stmt->execute([$status, $id]);
    }
}