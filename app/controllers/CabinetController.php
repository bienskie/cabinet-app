<?php
require_once '../app/models/Cabinet.php';
require_once '../app/core/Auth.php';
require_once '../app/core/Controller.php';

class CabinetController extends Controller
{

    public function store()
    {

        $imageName = time() . '_' . $_FILES['image']['name'];
        $target = __DIR__ . '/../../public/uploads/' . $imageName;

        move_uploaded_file($_FILES['image']['tmp_name'], $target);

        (new Cabinet())->create([
            'manufacturer_id' => Auth::user()['id'],
            'name' => $_POST['name'],
            'description' => $_POST['description'],
            'price' => $_POST['price'],
            'image' => $imageName
        ]);

        $this->redirect('index.php?page=manufacturer');
    }

    public function delete()
    {

        $id = $_GET['id'];

        (new Cabinet())->delete($id);

        $this->redirect('index.php?page=manufacturer');
    }

    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM cabinets WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function edit()
    {
        $id = $_GET['id'];

        $cabinet = (new Cabinet())->find($id);

        // security check
        if ($cabinet['manufacturer_id'] != Auth::user()['id']) {
            die("Unauthorized");
        }

        require '../app/views/manufacturer/edit_cabinet.php';
    }

    public function update()
    {

        $id = $_POST['id'];
        $cabinetModel = new Cabinet();
        $cabinet = $cabinetModel->find($id);

        // security check
        if ($cabinet['manufacturer_id'] != Auth::user()['id']) {
            die("Unauthorized");
        }

        $imageName = $cabinet['image']; // keep old image

        // check if new image uploaded
        if (!empty($_FILES['image']['name'])) {

            // delete old image
            $oldPath = __DIR__ . '/../../public/uploads/' . $cabinet['image'];
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }

            // new image
            $imageName = time() . '_' . preg_replace('/[^A-Za-z0-9.\-]/', '_', $_FILES['image']['name']);
            $target = __DIR__ . '/../../public/uploads/' . $imageName;

            move_uploaded_file($_FILES['image']['tmp_name'], $target);
        }

        $cabinetModel->update([
            'id' => $id,
            'name' => $_POST['name'],
            'description' => $_POST['description'],
            'price' => $_POST['price'],
            'image' => $imageName
        ]);

        $this->redirect('index.php?page=manufacturer');
    }
}