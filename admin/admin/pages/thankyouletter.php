<?php

$pageTitle = 'Thank You Letter';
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
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">Thank You Letter</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">Certification</li>
                            </ol>
                        </div><!-- /.col -->
                    </div><!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>
            <!-- /.content-header -->

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <!-- Small boxes (Stat box) -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                            <i class="fa-solid fa-hands-praying"></i> &emsp; Thank You Letter
                            </h3>

                        </div><!-- /.card-header -->
                        <div class="card-body">
                            <form action="./thankyouletterpdf.php" method="post">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Select Date</label>
                                    <input type="date" name="date" placeholder="Enter Event Name" class="form-control">
                                </div>


                            </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Letter Content</label>
                                        <textarea class="form-control textarea" name="description"
                                            placeholder="Enter Certificate Description">
</textarea>
                                    </div>
                                </div>

                                <div class="card-footer">
                                    <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </form>
                        </div><!-- /.card-body -->
                    </div>
                    <!-- /.row (main row) -->
                </div><!-- /.container-fluid -->
            </section>
            <!-- /.content -->
        </div>

        <?php
        include '../include/footer.php';
        ?>
        <script>
            new SlimSelect({
                select: '#exampleInputEmail1'
            })
        </script>
</body>

</html>