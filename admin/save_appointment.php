<?php
require 'config/dbc.php';

if(isset($_POST['save'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $child_name = $_POST['child_name'];
    $child_age = $_POST['child_age'] ?? '';
    $message = $_POST['message'] ?? '';
    $created_name = "Admin"; // ya logged in user ka naam
    $created_at = date('Y-m-d H:i:s');

    // Image upload
    $image_path = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $image_name = time().'_'.$_FILES['image']['name'];
        $target = 'uploads/'.$image_name;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        $image_path = $target;
    }

    $stmt = $connection->prepare("INSERT INTO appointments (name,email,phone,child_name,child_age,message,image,created_name,created_at)
    VALUES (?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("sssssssss", $name,$email,$phone,$child_name,$child_age,$message,$image_path,$created_name,$created_at);
    
    if($stmt->execute()){
        echo "<script>alert('Appointment Added Successfully'); window.location='appointments.php';</script>";
    } else {
        echo "Error: ".$stmt->error;
    }
}
?>
