<?php
    session_start();

    require '../classes/Products.php';

    $product       = new Products;
    $all_products  = $product->getAllProducts();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashbaord</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <!-- Fontawesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php
        include "main-nav.php";
    ?>
    <main class="row justify-content-center gx-0">
        <div class="col-8">
            <div class="d-flex justify-content-between align-items-center mb-4"></div>
            <h2 class="fw-bold display-6">Product List</h2>
            <div class="text-end mb-3">
             <a href="add-product.php" class="text-primary me-0" style="font-size: 4rem;"><i class="fa-solid fa-plus-circle"></i></a>
             </div>
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th><!-- for photo --></th>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th><!-- for action buttons --></th>
                    </tr>
                </thead>
                <tbody class="fs-4">
                    <?php
                    while ($products = $all_products->fetch_assoc())
                    {
                    ?>
                        <tr>
                            <td>
                            <?php if (isset($products['photo']) && !empty($products['photo'])) : ?>
                            <img src="../assets/images/<?= $products['photo'] ?>" alt="<?= $products['photo'] ?>" class="d-block mx-auto dashboard-photo" style="height: 100px; width:100px">
                            <?php else : ?>
                            <i class="fa-solid fa-box text-secondary d-block text-center fa-3x"></i>
                            <?php endif; ?>
                            </td>
                            <td><?= $products['id'] ?></td>
                            <td><?= $products['product_name'] ?></td>
                            <td><?= $products['price'] ?></td>
                            <td><?= $products['quantity'] ?></td>
                            <td>
                                    <a href="edit-product.php?id=<?= $products['id'] ?>" class="btn btn-outline-warning" title="Edit">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    <a href="delete-product.php?id=<?= $products['id'] ?>" class="btn btn-outline-danger" title="Delete">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </a>
                                    <a href="buy-product.php?id=<?= $products['id'] ?>" class="btn btn-outline-success" title="Buy">
                                       <i class="fa-solid fa-basket-shopping"></i>
                                    </a>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>