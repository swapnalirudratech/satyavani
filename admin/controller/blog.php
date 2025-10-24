
<?php
// session_start();

// Include the database connection file
include("../admin/config/conn.php");

// Include the database connection file


if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $content = $_POST['content'];
    $category = $_POST['category'];
    $tags = $_POST['tags'];
    $subtitle = $_POST['subtitle'];


    // Ensure the uploads directory exists
    $upload_dir = '../uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $image = $_FILES['image'];
    $upload_file = $upload_dir . basename($image['name']);

    // Move the uploaded file
    if (move_uploaded_file($image['tmp_name'], $upload_file)) {
        $image_path = basename($image['name']); // Save only the file name to the database

        // Insert the data into the database
        $insert = "INSERT INTO `blogs` (`name`, `content`, `category`, `tags`, `image`, `date`, `subtitle`) 
                   VALUES ('$name', '$content', '$category', '$tags', '$image_path', NOW(), '$subtitle')";

        $runinsert = mysqli_query($conn, $insert);

        if ($runinsert) {
            header('Location: ../admin/pages/blog.php');
            exit();
        } else {
            echo "Failed to insert the data into the database.";
        }
    } else {
        echo "Failed to upload file.";
    }
}
if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $content = $_POST['content'];
    $category = $_POST['category'];
    $tags = $_POST['tags'];
    $subtitle = $_POST['subtitle'];
    $edit_id = $_POST['id'];
    echo "<pre>";
    print_r($_FILES);
    echo "</pre>";
    // die();
    // Ensure the uploads directory exists
    // $image_path ='';
    
    if (empty($_FILES['image']['name'])) {

        $image_path = $_POST['old_image'];
        echo "old image";
        // die();
    } else {
        echo "new image";
        // die();
        $upload_dir = '../uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $image = $_FILES['image'];
        $upload_file = $upload_dir . basename($image['name']);

        // Move the uploaded file
        move_uploaded_file($image['tmp_name'], $upload_file);

        $image_path = basename($image['name']); // Save only the file name to the database
    }
// echo $image_path;
// die();
    $update = "UPDATE `blogs` SET `name` = '$name', `category` = '$category', `tags` = '$tags', `subtitle` = '$subtitle', `content` = '$content', `image` = '$image_path' WHERE `blogs`.`id` = $edit_id";
    $run = mysqli_query($conn, $update);
    if ($run) {
        header('Location: ../admin/pages/blog.php');
        exit();
    } else {
        echo "Error: " . mysqli_error($conn); // Provide error feedback
    }
} else {

    echo "Failed to upload file.";
    header('Location: ../admin/pages/blog.php');
    exit();
}

?>
