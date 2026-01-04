<?php
require('connection.php');
session_start();



$login = false;

if(isset($_POST['login']))
{  
    // Check if fields are empty
    if(empty($_POST['email']) || empty($_POST['password'])) {
        echo"
            <script>alert('Invalid Email or Password.');
                window.location.href='index.php';
            </script>";
        exit();
    }


    //$query = "SELECT * FROM `registered_users` WHERE `email` = '$_POST['email']'";
    $query = "SELECT * FROM `registered_users` WHERE `email` = '".$_POST['email']."'";
    $result = mysqli_query($con, $query);
    if($result)
    {
       if(mysqli_num_rows($result) == 1)  
       {
            $result_fetch = mysqli_fetch_assoc($result);
            if(password_verify($_POST['password'], $result_fetch['password']))
            {
                $login = true;
                session_start();
                $_SESSION['logged_in'] = true;
                $_SESSION['email'] = $result_fetch['email'];
                $_SESSION['vehicle_id'] = $result_fetch['vehicle_id']; // Store vehicle_id in session
                header("location: lot.html");
            }
            else
            {
                echo"
                <script>alert('Incorrect Password.');
                        window.location.href='index.php';
                </script>";
            }
       }
       else
       {
            echo"
                <script>alert('Email Not Registered.');
                        window.location.href='index.php';
                </script>";
       }
    }
    else
    {
        echo"
            <script>alert('Cannot Run Query');
                window.location.href='index.php';
            </script>";
    }
    
    if($login){
        echo ' <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> You are logged in
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div> ';
        }
}



if(isset($_POST['signup']))
{  
    // Check if fields are empty
    if(empty($_POST['name']) || empty($_POST['email']) || empty($_POST['vehicle_id']) || empty($_POST['password'])) {
        echo"
            <script>alert('All fields are required.');
                window.location.href='index.php';
            </script>";
        exit();
    }


    $user_exist_query = "SELECT * FROM `registered_users` WHERE `email` = '".$_POST['email']."'";
    $result = mysqli_query($con, $user_exist_query);
    if($result)
    {
        if(mysqli_num_rows($result) > 0)
        {  
            $result_fetch = mysqli_fetch_assoc($result);
            if($result_fetch['email'] === $_POST['email'])
            {
                echo"<script>
                        alert('$result_fetch[email] - Email already taken');
                        window.location.href='index.php';
                    </script>";
            }              
        }
        else
        {
            $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
            $query = "INSERT INTO `registered_users`(`name`, `email`, `vehicle_id`, `password`) VALUES ('".$_POST['name']."','".$_POST['email']."','".$_POST['vehicle_id']."','$password')";
            if(mysqli_query($con, $query))
            {
                echo"
                    <script>
                        alert('Registration Successful');
                        window.location.href='index.php';
                    </script>";
            }
            else
            {
                echo"
                    <script>  
                        alert('Cannot Run Query');
                        window.location.href='index.php';
                    </script>";
            }    
        }
    }  
    else
    {
        echo"
            <script>
                alert('Cannot Run Query');
                window.location.href='index.php';
            </script>";  
    }
} 
?>





























































