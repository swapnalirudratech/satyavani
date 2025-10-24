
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
    $date = $_POST['eventdate'];
    $opentime = $_POST['opentime'];
    $closetime = $_POST['closetime'];
    $url = $_POST['url'];
    $address = $_POST['address'];
// echo $date;
// die();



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
        $insert = "INSERT INTO `event` (`name`, `content`, `category`, `tags`, `image`, `date`, `subtitle`, `opentime`, `closetime`,`url`, `address`) 
                   VALUES ('$name', '$content', '$category', '$tags', '$image_path', '$date', '$subtitle','$opentime','$closetime','$url','$address')";

        $runinsert = mysqli_query($conn, $insert);

        if ($runinsert) {
            header('Location: ../admin/pages/event.php');
            exit();
        } else {
            echo "Failed to insert the data into the database.";
        }
    } else {
        echo "Failed to upload file.";
    }
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $content = $_POST['content'];
    $category = $_POST['category'];
    $tags = $_POST['tags'];
    $subtitle = $_POST['subtitle'];
    $date = $_POST['eventdate'];
    $opentime = $_POST['opentime'];
    $closetime = $_POST['closetime'];
    $address = $_POST['address'];
    $url = $_POST['url'];

    // Check if a new image is uploaded or use the old image
    if (empty($_FILES['image']['name'])) {
        $image_path = $_POST['old_image'];
        echo "Using old image";
    } else {
        echo "Uploading new image";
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

    // Update query
    $update = "UPDATE `event` 
               SET `name` = '$name', 
                   `content` = '$content', 
                   `category` = '$category', 
                   `tags` = '$tags', 
                   `image` = '$image_path', 
                   `date` = '$date', 
                   `subtitle` = '$subtitle', 
                   `opentime` = '$opentime', 
                   `closetime` = '$closetime', 
                   `address` = '$address', 
                   `url` = '$url'
               WHERE `id` = $id";

    // Execute the query
    $result = mysqli_query($conn, $update);

    if ($result) {
        
        header('Location: ../admin/pages/event.php');
            exit();
    } else {
        header('Location: ../admin/pages/event.php');
        exit();
    }
}

?>
