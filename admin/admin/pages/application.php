<?php

$pageTitle = "Applications";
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

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <!-- Small boxes (Stat box) -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class=" nav-icon fa-solid fa-users"></i>&emsp;

                                Applications
                            </h3>

                        </div><!-- /.card-header -->
                        <div class="card-body">
                            <table class="table table-bordered table-hover">
                                <tr>
                                    <th>Sr</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>City</th>
                                    <th>Message</th>
                                    <th>Created at</th>
                                    <th>status</th>

                                    <th>Action</th>






                                </tr>
                                <?php
                                $checkmail = "SELECT * FROM `application`";
                                $runcheck = mysqli_query($conn, $checkmail);
                                $counter = 1;
                                while ($fetchdata = mysqli_fetch_array($runcheck)) {




                                    ?>
                                    <tr>
                                        <td>
                                            <?= $counter++ ?>
                                        </td>
                                        <td>
                                            <?= $fetchdata['name']; ?>
                                        </td>
                                        <td>
                                            <?= $fetchdata['phone']; ?>
                                        </td>
                                        <td>
                                            <?= $fetchdata['email']; ?>
                                        </td>
                                        <td>
                                            <?= $fetchdata['city']; ?>
                                        </td>
                                        <td>
                                            <?= $fetchdata['message']; ?>
                                        </td>
                                        <td>
                                            <?= $fetchdata['created_at']; ?>
                                        </td>
                                        <td>
                                            <?php
                                            if ($fetchdata['status'] == '1') { ?>
                                                <button type="button" class="btn btn-block btn-danger btn-sm"
                                                    onclick="sendrequest('<?= $fetchdata['id'] ?>')">Pending</button>
                                            <?php } else { ?>
                                                <button type="button" class="btn btn-block btn-success btn-sm">Success</button>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <button style="background:none; border:none;"
                                                onclick="delteappllicant('<?= $fetchdata['id'] ?>')"><i
                                                    class="fa-solid fa-trash" style="color:#dc3545"></i></button>
                                        </td>
                                    </tr>
                                    <?php

                                }


                                ?>
                            </table>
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
            function sendrequest(id) {

                console.log(id);
                if (confirm("Are you sure you want to send the request?")) {
                    $.ajax({
                        url: '../../../ajax/application.php',
                        type: 'POST',
                        data: { id: id },
                        success: function (response) {
                            console.log(response);
                            if (response == 'ok') {

                                window.location.reload();
                            }
                        }

                    });


                }
            }
            function delteappllicant(id) {

                console.log(id);
                if (confirm("Are you sure you want to send the request?")) {
                    $.ajax({
                        url: '../../ajax/deleteapplication.php',
                        type: 'POST',
                        data: { id: id },
                        success: function (response) {
                            console.log(response);
                            if (response == 'ok') {

                                window.location.reload();
                            }
                        }

                    });


                }
            }
        </script>
        <script>
            <?php
            if (isset($_SESSION['allow'])) {

                ?>
              $(document).ready(function onDocumentReady() {
                   toastr.success("Appllication success");
                                });
    
                  <?php

                  unset($_SESSION['allow']);
                  ?>
      <?php
            }
            ?>
      </script>
   <script  >
                        <?php
                        if (isset($_SESSION['deleteapp'])) {

                            ?>


              $(document).ready(function onDocumentReady() {
                  toastr.success("Delete successfully");
              });

              <?php

              unset($_SESSION['deleteapp']);
                        ?>
<?php
}
?>
    </script>
    
</body>

</html>