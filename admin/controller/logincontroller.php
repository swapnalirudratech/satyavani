<?php
session_start();

// Include the database connection file
include("../admin/config/conn.php");

if (isset($_POST['login'])) {
    // Check if the necessary POST variables are set
    if (isset($_POST['username']) && isset($_POST['password'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];


        $getuser = "SELECT * FROM admin WHERE username = ?";
        $stmt = $conn->prepare($getuser);
        
        $stmt->bind_param("s", $username);

        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            if (password_verify($password, $row['password'])) {

                $_SESSION['login_failed'] = "true";
                $_SESSION['username'] = $username;

                header('location:../admin/pages/dashboard.php');
                exit();
               

            } else {

                $_SESSION['login_failed'] = "fail";

                header('location:../index.php');
                exit();
            }
        } else {

            $_SESSION['login_failed'] = "fail";

           header('location:../index.php');
                exit();
        }

        $stmt->close();

    } else {
        echo "Username or password not provided.";
    }
} else {
    echo "Login submit problem";
}

// Close the database connection when done
$conn->close();
?>