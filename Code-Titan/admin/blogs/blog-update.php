<?php

include('../../config/connect.php'); // recommended common connection file


/* SLUG FUNCTION */
function createSlug($string){
    $slug = strtolower($string);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    return trim($slug, '-');
}

if (isset($_POST['update'])) {

    $id      = $_POST['id'];
    $title   = mysqli_real_escape_string($conn, $_POST['title']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);
    $slug    = createSlug($title);
    $oldImg  = $_POST['old_image'];

    $image = $_FILES['image']['name'];
    $tmp   = $_FILES['image']['tmp_name'];

    if ($image != "") {
        $image = time()."_".$image;
        move_uploaded_file($tmp, "../../uploads/blog-images/" . $image);

        if ($oldImg && file_exists("../../uploads/blog-images/".$oldImg)) {
            unlink("website/images/".$oldImg);
        }
    } else {
        $image = $oldImg;
    }

    $query = "UPDATE blog SET 
              title='$title',
              slug='$slug',
              details='$details',
              image='$image'
              WHERE bid='$id'";

    if (mysqli_query($conn, $query)) {
        header("Location: blog.php");
        exit;
    } else {
        echo "Error: ".mysqli_error($conn);
    }
}
