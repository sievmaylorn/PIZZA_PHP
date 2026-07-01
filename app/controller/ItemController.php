<?php

    require_once 'app/models/Item.php';

    class ItemController {
     
        public function index() {
           
            $views = 'app/views/itempage.php';
            include 'app/views/index.php';
        }

        public function create() {
            // Logic to create an item

            // $user_id = $_POST['user_id'] ?? "";
            // $name = $_POST['name'] ?? "";
            // $image = $_FILES['image'] ?? "";
            // echo "Send from controller: ".$user_id." - ".$name." - ".json_encode($image);

            $user_id = $_POST['user_id'] ?? "";
            $name = $_POST['name'] ?? "";  //id from itempage.php
            $image = $_FILES['image'] ?? "";

            // move upload file
            // image name pujork.png

            $uploadDir = __DIR__ . "/../assets/uploads/";

            $fileName = time() . "_" . basename($image['name']);

            $targetFile = $uploadDir . $fileName;
            // assets/uploads3:43_pujork.png

            move_uploaded_file($image['tmp_name'], $targetFile);
            // echo 'image already move to folder ✅';


            $itemModel = new Item();

            $rs = $itemModel -> create($user_id, $name, $fileName);

            if($rs) {
                echo 'Item created successfully ✅';
            } else {
                echo 'Failed to create item ❌';
            }     

        }

        public function update(){
           
            // $id = $_POST['id'] ?? "";
            // $name = $_POST['name'] ?? "";
            // $oldImage = $_POST['old_image'] ?? "";
            // $image = $_FILES['image'] ?? null;

            $id = $_POST['up_id'] ?? "";
            $name = $_POST['upname'] ?? "";
            $oldImage = $_POST['old_img'] ?? "";
            $image = $_FILES['upimage'] ?? null;

            $uploadDir = __DIR__ . "/../assets/uploads/";
            $fileName = $oldImage; // default keep old image

            // If a new image is uploaded
            if($image && $image['error'] === UPLOAD_ERR_OK) {
                // New image uploaded, process it
                $fileName = time() . "_" . basename($image['name']);
                $targetFile = $uploadDir . $fileName;

                // Optionally, delete the old image file
               if(move_uploaded_file($image['tmp_name'], $targetFile)) {
                    // Successfully moved new file, now delete old file
                    $oldPath = $uploadDir . $oldImage;
                    if(file_exists($oldPath) && !empty($oldImage)) {
                        unlink($oldPath);
                    }
               }
            }

            $itemModel = new Item();
            $rs = $itemModel->update($id, $name, $fileName);

            if($rs) {
                echo 'Item updated successfully ✅';
            } else {
                echo 'Failed to update item ❌';
            }

        }

        // Delete Item
        public function destroy() {
            // Logic to delete an item

            $id = $_POST['id'] ?? "";
            $image = $_POST['image'] ?? "";

            // echi $imageName

            $itemModel = new Item();

            $imagePath = __DIR__."/../assets/uploads/".$image; 
            // '$image;' data-image="$image" ប្រកាសនៅក្នុង function getAllData()

            unlink($imagePath);

            $rs = $itemModel->delete($id);
            if($rs) {
                echo 'Item deleted successfully ✅';
            } else {
                echo 'Failed to delete item ❌';
            }

        }


        // Get All Data
        public function getAllData(){

            $user_id = $_POST['userid'] ?? "";

            $itemModel = new Item();

            $items = $itemModel->getAllData($user_id);

            foreach($items as $i){
                $id = $i['id'];
                $name = $i['name'];
                $image = $i['image'];  // stored filename like "1692952384_pizza.png"
                $username = $i['username'];

                echo <<<HTML
                    <tr class="align-middle">
                        <td>$id</td>
                        <td>
                            <div style="width: 40px;height: 40px;" class="overflow-hidden bg-success rounded-3">
                                <img src="app/assets/uploads/$image" alt="" class="w-100 h-100 object-fit-cover">
                            </div>
                        </td>
                        <td>
                            <span class="text-success">$name</span>
                        </td>
                        <td>
                            <span class="text-secondary"> Add BY: <span class="text-dark">$username</span></span>
                        </td>
                        <td>
                            <span class="bg-secondary-subtle text-secondary px-3 rounded-3">2025-07-31</span>
                        </td>
                        <td class="text-center">
                            <button data-id="$id" data-image="$image" data-name="$name" class="btn btn-warning btn-up-item"  data-bs-toggle="modal" data-bs-target="#modalupitem">
                                <i class="bi bi-vector-pen text-light"></i>
                                Update
                            </button>
                            
                            <button data-id="$id" data-image="$image" class="btn btn-danger btn-delete-item" data-bs-toggle="modal" data-bs-target="#modaldeleteitem">
                                <i class="bi bi-trash3-fill"></i>
                                Delete
                            </button>
                        </td>
                    </tr>
                HTML;
            }  

        }
        
 
       
    }

?>