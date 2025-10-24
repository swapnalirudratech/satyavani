<?php

$pageTitle = 'Dashboard';
include '../include/header.php';

?>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- Preloader -->
        <?php
        include '../include/preloader.php';
        ?>

        <?php
        include '../include/navbar.php';
        ?>

        <?php
        include '../include/sidebar.php';
        ?>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <?php include '../include/Breadcrumb.php' ?>
            <!-- /.content-header -->
        </div>

        <?php
        include '../include/footer.php';
        ?>

</body>

</html>