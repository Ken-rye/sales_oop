<?php
    include "../classes/Products.php";
    
    // Create an object
    $product = new Products;

    // Call the method
    $product->store($_POST);
?>