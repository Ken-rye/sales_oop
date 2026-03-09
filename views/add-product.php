<?php
   session_start();

   if(!isset($_SESSION['id']))
    {
      header("location: login.php");
      exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add-product</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <!-- Fontawesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">
    <?php include "main-nav.php"; ?>

    <main class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card-shadow">
                    <div class="card-header bg-transparent border-0 pt-4">
                    <h2 class="display-6 text-center text-success"><i class="fa-solid fa-plus-circle"></i> New Product
                    </h2>
                    </div>
                    <div class="card-body p-4">
                        <form action="../actions/add-product.php" method="post">
                            <div class="mb-3">
                                <label for="product_name" class="form-label fw-bold">Product Name</label>
                                <input type="text" name="product_name" id="product_name" class="form-control" required autofocus>
                            </div>

                            <div class="mb-3">
                                <label for="price" class="form-label fw-bold">Price</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" name="price" id="price" class="form-control" step="0.01" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="quantity" class="form-label fw-bold">Quantity</label>
                                <input type="number" name="quantity" id="quantity" class="form-control" required>
                            </div>
                            
                            <div class="mb-4">
                                <label for="photo" class="form-label fw-bold">Product Photo</label>
                                <input type="file" name="photo" id="photo" class="form-control">
                            </div>
                            <div class="row">
                                <div class="col">
                                    <a href="dashboard.php" class="btn btn-outline-dander w-100">Cancel</a>
                                </div>
                                <div class="col">
                                    <button type="submit" class="btn btn-success w-100">Add Product</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>