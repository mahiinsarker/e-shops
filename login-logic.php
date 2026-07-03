<?php

require_once('files/function.php');



// Collect form data safely
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if(login_user($email, $password)){
    alert('success','Account Logged Successfully');
    header('Location: account-orders.php');
    die();
}else{
    alert('danger', 'You enterd wrong username and password');
    header('Location: login.php');
    die();
}
?>
