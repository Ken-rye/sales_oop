<?php
    session_start();

    require '../classes/Products.php';

    $product_obj   = new Products;
    $product     = $product_obj->getProduct($_GET['id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Edit Product</title>
</head>
<body>
    <?php
        include "main-nav.php";
    ?>
    <main class="row justify-content-center gx-0">
        <div class="col-4">
            <h2 class="text-center mb-4">EDIT PRODUCT</h2>

            <form action="../actions/edit-product.php" method="post" enctype="multipart/form-data">
             <input type="hidden" name="id" value="<?= $product['id'] ?>">
                <div class="row justify-content-center mb-3">
                    <div class="col-6">
                        <?php
                            if ($product['photo'])
                            {
                        ?>
                            <img src="../assets/images/<?= $product['photo'] ?>" alt="<?= $product['photo'] ?>" class="d-block mx-auto edit-photo" >
                        <?php
                            }
                            else
                            {
                        ?>
                            <i class="fa-solid fa-user text-secondary d-block text-center edit-icon"></i>
                        <?php
                            }
                        ?>
    
                        <input type="file" name="photo" class="form-control mt-2" accept="image/*">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="product-name" class="form-label">Product_name</label>
                    <input type="text" name="product_name" id="product-name" class="form-control" value="<?= $product['product_name'] ?>" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">Price</label>
                    <input type="text" name="price" id="price" class="form-control" value="<?= $product['price'] ?>" required>
                </div>

                <div class="mb-4">
                    <label for="quantity" class="form-label fw-bold">Quantity</label>
                    <input type="text" name="quantity" id="quantity" class="form-control fw-bold" maxlength="15" value="<?= $product['quantity'] ?>" required>
                </div>
                
                <div class="text-end">
                    <a href="dashboard.php" class="btn btn-secondary btn-sm">Cancel</a>
                    <button type="submit" class="btn btn-warning btn-sm px-5">Save</button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>