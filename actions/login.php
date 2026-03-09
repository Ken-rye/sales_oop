<?php
    include "../classes/Users.php";
    
    // Create an object
    $user = new Users;

    // Call the method
    $user->login($_POST);
?>