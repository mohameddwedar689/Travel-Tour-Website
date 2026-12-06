<?php
    $connection = mysqli_connect('localhost' , 'root' , '' , 'book_db');

    if(isset($_POST['send'])) 
    {
        
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        $location = $_POST['location'];
        $guests = $_POST['guests'];
        $arrivals = $_POST['arrivals'];
        $leaving = $_POST['leaving'];

        $stmt = mysqli_prepare($connection , "insert into book_form(name,email,phone,address,location,guests,arrivals,leaving) values(? , ? , ? , ? , ? , ? , ? , ?)");
        mysqli_stmt_bind_param($stmt , "ssssssss" , $name , $email , $phone , $address , $location , $guests , $arrivals , $leaving);


        mysqli_stmt_execute($stmt);

        header('location:book.php');
    }
    else
    {
        echo "something went wrong try again";
    }
?>