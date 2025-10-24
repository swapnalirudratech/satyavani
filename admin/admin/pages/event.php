<?php

$pageTitle = 'Event';
include '../include/header.php';
// session_start();

// Include the database connection file
// include("../config/conn.php");
$select = "SELECT * FROM `event`";
$runselect = mysqli_query($conn, $select);

$blogs =array();
while($fetch = mysqli_fetch_array($runselect)){

    $blogs[] =$fetch;
}
if(isset($_GET['delete_id'])){
    // echo "hello";
    // die();   

    $del_id = $_GET['delete_id'];
    $del = "DELETE FROM `event` WHERE id = $del_id";
    $run = mysqli_query($conn, $del);
 
    if($run){
        header('location:event.php');
    }else{
        header('location:event.php');
    }
}
if(isset($_GET['edit_id'])){
    // echo "hello";
    // die();
    $edit_id = $_GET['edit_id'];
    $edit = "SELECT * FROM `event` WHERE id = $edit_id";
    $runedit = mysqli_query($conn, $edit);
    $fetch = mysqli_fetch_array($runedit);
}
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
<style>
    td,th{

        text-align: center;
    }
</style>
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <?php include '../include/Breadcrumb.php' ?>
            <!-- /.content-header -->
            <div class="createblog row col-md-12">
                <div class="card col-md-8">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fa-solid fa-newspaper"></i> &emsp; Events
                        </h3>

                    </div><!-- /.card-header -->
                    <div class="card-body">
                        <form action="../../controller/event.php" method="post" enctype="multipart/form-data">
                            <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Event Name</label>
                                    <input type="text" name="name" value="<?= $fetch['name'] ?>" placeholder="Enter Event Name" class="form-control">

                                </div>


                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Event Date</label>
                                    <input type="date" name="eventdate" value="<?= $fetch['date'] ?>" placeholder="Enter Event Name" class="form-control">

                                </div>


                            </div>
                            </div>
                            <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Event Open Time</label>
                                    <input type="time" name="opentime" value="<?= $fetch['opentime'] ?>" placeholder="Enter Event Name" class="form-control">

                                </div>


                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Event Close Time</label>
                                    <input type="time" name="closetime" value="<?= $fetch['closetime'] ?>" placeholder="Enter Event Name" class="form-control">

                                </div>


                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Event Location</label>
                                    <textarea name="address" placeholder="Enter Event Name" class="form-control"><?= $fetch['address'] ?></textarea>

                                </div>


                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Registration link</label>
                                    <input type="text" name="url" value="<?= $fetch['url'] ?>" placeholder="Enter Event Name" class="form-control">

                                </div>


                            </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Subtitle</label>
                                    <textarea name="subtitle" placeholder="Enter Event Subtitle" class="form-control"><?= $fetch['subtitle'] ?></textarea>

                                </div>


                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Event Content</label>
                                    <textarea id="editor" name="content"><?= $fetch['content'] ?></textarea>
                                    <script>
                                        ClassicEditor
                                            .create(document.querySelector('#editor'))
                                            .then(editor => {
                                                console.log(editor);
                                            })
                                            .catch(error => {
                                                console.error(error);
                                            });
                                    </script>
                                </div>
                            </div>

                            <div class="card-footer">
                                <?php if(isset($_GET['edit_id'])){ ?>
                                    <button type="submit" name="update" class="btn btn-primary">Update</button>

                               <?php }else{ ?>
                                <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                            <?php  } ?>
                            </div>
                        
                    </div><!-- /.card-body -->
                </div>
                <div class="card col-md-4">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fa-solid fa-newspaper"></i> &emsp; Events
                        </h3>

                    </div><!-- /.card-header -->
                    <div class="card-body">
                        <label for="exampleInputEmail1">Category</label>
                        <div class="input-group input-group-sm">

                            <input type="text" value="<?= $fetch['category'] ?>" name="category" class="form-control">

                            <span class="input-group-append">
                                <button type="button" class="btn btn-primary btn-flat">Add +</button>
                            </span>
                        </div>
                    
                        <label for="exampleInputEmail1">Tags</label>
                        <div class="input-group input-group-sm">

                            <input type="text" name="tags" value="<?= $fetch['tags'] ?>" placeholder="Seperate tags by ' , '" class="form-control">

                            <!-- <span class="input-group-append">
                                <button type="button" class="btn btn-primary btn-flat">Add +</button>
                            </span> -->
                        </div>
                        <div class="form-group">
                            <label for="exampleInputFile">Featured Image</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" name="image"  id="exampleInputFile">
                                    <label class="custom-file-label" id="file-name" for="exampleInputFile">Choose
                                        file</label>
                                    <!-- <span id="file-name" class="mt-2 d-block"></span> -->
                                </div>
                                
                                <input type="hidden" name="id" value="<?= $fetch['id'] ?>">
                                    <input type="hidden" name="old_image" value="<?= $fetch['image'] ?>">
                                <div class="imagepreview col-md-12 mt-5" style="background-color:rgba(0, 0, 0, .03"><img id="file-preview" src="/admin/uploads/<?= $fetch['image'] ?>"  class=" p-3 col-md-12"
                                        style="max-width: 100%; <?= (isset($fetch['image']) ||  !empty($fetch['image'])) ? '' : 'display: none;' ?>" alt="File Preview">
                                </div>

                            </div>

                        </div>
                        </form>
                        <script>
                            document.getElementById('exampleInputFile').addEventListener('change', function (event) {
                                const file = event.target.files[0];
                                if (file) {
                                    const fileName = file.name;
                                    document.getElementById('file-name').textContent = `Selected file: ${fileName}`;

                                    const reader = new FileReader();
                                    reader.onload = function (e) {
                                        const img = document.getElementById('file-preview');
                                        img.src = e.target.result;
                                        img.style.display = 'block';
                                    }
                                    reader.readAsDataURL(file);
                                }
                            });
                        </script>
                    </div>
                </div>
            </div><!-- /.card-body -->
            <table id="example2" class="table table-bordered table-hover dataTable dtr-inline collapsed" aria-describedby="example2_info">
            <tr>
                <th>Sr</th>
                <th>Event Name</th>
                <th>Category</th>
                <th>Featured Image</th>
                <th>Action</th>
            </tr>
<?php

foreach($blogs as $blog){




?>
            <tr>
                <td>1</td>
                <td><?= $blog['name']?></td>
                <td><?= $blog['category']?></td>
                <td><img src="../../uploads/<?= $blog['image']?>" width="200" alt=""></td>
                <td><a href="?edit_id=<?= $blog['id']?>" class="btn btn-primary"><i class="fa-solid fa-pen-to-square"></i></a>
                <a href="?delete_id=<?= $blog['id']?>" class="btn btn-danger"><i class="fa-solid fa-trash"></i></a>
            </td>
            </tr>
            <?php   } ?>
        </table>
        </div>

    </div>
    </div>

    <?php
    include '../include/footer.php';
    ?>
</body>

</html>