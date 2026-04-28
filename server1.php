<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
$error = array();

$db = mysqli_connect('localhost', 'root', '', 'IA-2');

// ================= LOGOUT LOGIC =================
if(isset($_GET['logout'])){
    session_unset();
    session_destroy();
    header('location: login.php');
    exit();
}

// ================= REGISTER LOGIC =================
if(isset($_POST['register'])){
    $username = mysqli_real_escape_string($db, $_POST['un']);
    $email = mysqli_real_escape_string($db, $_POST['em']);
    $password1 = mysqli_real_escape_string($db, $_POST['psw1']);
    $password2 = mysqli_real_escape_string($db, $_POST['psw2']);
    
    if(empty($username)){ array_push($error,"Username is required"); }
    if(empty($email)){ array_push($error,"Email is required"); }
    if(empty($password1)){ array_push($error,"Password is required"); }
    if(empty($password2)){ array_push($error,"Confirm password is required"); }
    if($password1 != $password2){ array_push($error,"Passwords do not match"); }

    if(count($error) == 0){
       
        $sql = "INSERT INTO user (name, email, password) VALUES ('$username', '$email', '$password1')";
        mysqli_query($db, $sql);
       
        header('location: login.php');
        exit();
    }
}

// ================= LOGIN LOGIC =================
if(isset($_POST['login'])){
    
    $username = mysqli_real_escape_string($db, $_POST['un']);
    $password = mysqli_real_escape_string($db, $_POST['psw1']);

   
    if(empty($username)){ array_push($error, "Username is required"); }
    if(empty($password)){ array_push($error, "Password is required"); }

    if(count($error) == 0){
       
        $query = "SELECT * FROM user WHERE name='$username' AND password='$password'";
        $results = mysqli_query($db, $query);

        
        if(mysqli_num_rows($results) == 1){
            $_SESSION['username'] = $username; 
            header('location: products.php'); 
            exit();
        } else {
            array_push($error, "Wrong username/password combination");
        }
    }
}