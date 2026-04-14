<?php
require_once '../app/config/database.php';

class Cabinet
{

    private $db;

    public function __construct()
    {
        $this->db = (new Database())->connect();
    }

    public function all()
    {
        return $this->db->query("SELECT * FROM cabinets")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO cabinets(manufacturer_id,name,description,price,image)
             VALUES(?,?,?,?,?)"
        );
        return $stmt->execute([
            $data['manufacturer_id'],
            $data['name'],
            $data['description'],
            $data['price'],
            $data['image']
        ]);
    }

    public function delete($id)
    {

        // get image first
        $stmt = $this->db->prepare("SELECT image FROM cabinets WHERE id=?");
        $stmt->execute([$id]);
        $cabinet = $stmt->fetch(PDO::FETCH_ASSOC);

        // delete image file
        if ($cabinet && $cabinet['image']) {
            $file = __DIR__ . '/../../uploads/' . $cabinet['image'];
            if (file_exists($file)) {
                unlink($file);
            }
        }

        // delete record
        $stmt = $this->db->prepare("DELETE FROM cabinets WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM cabinets WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($data)
    {

        $stmt = $this->db->prepare(
            "UPDATE cabinets 
         SET name=?, description=?, price=?, image=? 
         WHERE id=?"
        );

        return $stmt->execute([
            $data['name'],
            $data['description'],
            $data['price'],
            $data['image'],
            $data['id']
        ]);
    }
}