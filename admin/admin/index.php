<?php

include './config/conn.php';

if ($_SESSION['loggedIn']) {
  header('Location: pages/dashboard.php');
} else {
  header('Location: pages/login.php');
}


?>