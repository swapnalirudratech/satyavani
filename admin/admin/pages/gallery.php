<?php

$pageTitle = 'Gallery';
include '../include/header.php';

?>

<?php
if (isset($_POST['addcat'])) {
    $category = $_POST['category_name'];

    // Use backticks instead of single quotes for table and column names
    $insert = "INSERT INTO `category` (`name`) VALUES ('$category')";
    $runquery = mysqli_query($conn, $insert);

    if ($runquery) {
        header('Location: gallery.php');
        exit();
    } else {
        echo "Error: " . mysqli_error($conn); // Provide error feedback
    }
}

if (isset($_POST['submit'])) {

    print_r($_POST);
    print_r($_FILES);

    $currentdate = date("Y-m-d");

    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp_name, '../../../upload/gallery/' . $image);
    $category = $_POST['category'];

    $sql = "INSERT INTO `gallery`(`image`, `date`, `category`) VALUES ('$image', '$currentdate', '$category')";



    if ($conn->query($sql) === TRUE) {
        // echo "New record created successfully";
        header('location:gallery.php');
        exit();
    } else {
        // echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
ini_set('display_errors', 1);
error_reporting(E_ALL);
$getcategory = "SELECT * FROM `category`";
$runquery = mysqli_query($conn, $getcategory);
$data = mysqli_fetch_all($runquery, MYSQLI_ASSOC);
?>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- Preloader -->
        <!-- <?php
                include '../include/preloader.php';
                ?> -->

        <?php
        include '../include/navbar.php';
        ?>

        <?php
        include '../include/sidebar.php';
        ?>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <?php include '../include/Breadcrumb.php';
            // echo"<pre>";
            //   print_r($iuhiughfiu);
            //   echo"</pre>";
            ?>
            <!-- /.content-header -->

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <!-- Small boxes (Stat box) -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fa-solid fa-newspaper"></i> &emsp; Add Images
                            </h3>

                        </div><!-- /.card-header -->
                        <div class="card-body">
                            <form action="" enctype="multipart/form-data" method="post">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Select Gallery Image</label>
                                        <input type="file" name="image" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Select Category &emsp;<button class="btn btn-primary btn-sm" type="button" data-toggle="modal" data-target="#exampleModal"><i class="fa-solid fa-plus fa-xs"></i>&ensp;Add new</button></label>
                                        <select name="category" class="form-control" required>
                                            <?php

                                            // print_r($iuhiughfiu);
                                            foreach ($data as $key => $value) { ?>
                                                <option value="<?= $value['id'] ?>"><?= $value['name'] ?></option>
                                            <?php  } ?>

                                        </select>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </form>
                        </div><!-- /.card-body -->
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                Gallery List
                            </h3>
                        </div>
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th>Image</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT * FROM `gallery` ORDER BY id DESC";
                                    $result = $conn->query($sql);
                                    $i = 1;
                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {

                                    ?>

                                            <tr>
                                                <td><?= $i ?></td>
                                                <td><img src="../../../upload/gallery/<?= $row['image'] ?>" width="100px"
                                                        height="100px"></td>
                                                <td><?= $row['date'] ?></td>
                                                <td>
                                                    <button onclick="deleteData(<?= $row['id'] ?>)" class="btn btn-danger btn-sm">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>

                                    <?php
                                            $i++;
                                        }
                                    }

                                    ?>

                                </tbody>

                            </table>
                        </div>
                    </div>
                    <!-- /.row (main row) -->
                </div><!-- /.container-fluid -->
            </section>
            <!-- /.content -->
            <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form action="" method="post">
                        <div class="modal-body">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Add Category</label>
                                    <input type="text" name="category_name" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" name="addcat" class="btn btn-primary">Add Category</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <?php
        include '../include/footer.php';
        ?>
        <script>
            new SlimSelect({
                select: '#exampleInputEmail1'
            })
        </script>
        <script>
            function deleteData(id) {
                if (confirm('Are you sure you want to delete this data?')) {
                    $.ajax({
                        type: "POST",
                        url: "delete_gallery.php",
                        data: {
                            id: id
                        },
                        success: function(data) {
                            window.location.reload();
                        }
                    })
                }
            }
        </script>
</body>

</html>