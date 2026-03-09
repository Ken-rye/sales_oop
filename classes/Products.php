<?php
    require_once __DIR__ . "/Database.php";

    class Products extends Database
    {
        public function store
        ($request)
        {
             $product_name = $request['product_name'];
             $price = $request
             ['price'];
             $quantity = $request
             ['quantity'];

            //  $password = password_hash($password, PASSWORD_DEFAULT);

             $sql = "INSERT INTO products (`product_name`, `price`, `quantity`) 
             VALUES ('$product_name', '$price', '$quantity')";

             if ($this->conn->query($sql))
             {
                header('location: ../views/dashboard.php');
                exit;
             }
             else
            {
                    die("Error creating products: " . $this->conn->error);
                }

        }
         
        
            public function getAllProducts()
            {
                $sql = "SELECT  id, photo, product_name, price, quantity FROM products";

                if ($result = $this ->conn->query($sql))
                {
                    return $result;
                }
                else
                {
                    die("Error retrieving all products: " . $this->conn->error);
                }
            }
            public function updateProduct($request, $files)
            {
               $id           = $request['id'];
               $product_name = $request['product_name'];
               $price        = $request['price'];
               $quantity     = $request['quantity'];
    
            // 1. まず基本情報（名前・価格・在庫）を更新
            $sql = 
            "UPDATE products 
             SET    product_name = '$product_name', 
                    price        = $price, 
                    quantity     = $quantity 
             WHERE  id = $id";

    if ($this->conn->query($sql)) {
        // 2. 画像がアップロードされている場合のみ、画像カラムを更新
        if (!empty($files['photo']['name'])) {
            $photo_name = $files['photo']['name'];
            $tmp_photo  = $files['photo']['tmp_name'];
            $destination = "../assets/images/$photo_name";

            $sql_photo = "UPDATE products SET photo = '$photo_name' WHERE id = $id";

            if ($this->conn->query($sql_photo)) {
                if (!move_uploaded_file($tmp_photo, $destination)) {
                    die('Error moving the photo to the folder.');
                }
            } else {
                die('Error updating photo: ' . $this->conn->error);
            }
        }
        
        // すべて成功したらリダイレクト
        header('location: ../views/dashboard.php');
        exit;
    } else {
        die('Error updating product: ' . $this->conn->error);
    }
}

        public function getProduct($id)
        {
            $sql = "SELECT * FROM products WHERE id = $id";

            if ($result = $this->conn->query($sql)) {
                return $result->fetch_assoc();
            } else {
                die("Error retrieving the product: " . $this->conn->error);
            }
        }
        
        public function deleteProduct($id)
        {
            $sql = "DELETE FROM products WHERE id = $id";

        if ($this->conn->query($sql)) {
            header('location: ../views/dashboard.php');
            exit;
        } else {
            die('Error deleting product: ' . $this->conn->error);
            }
            }
        }
?>
