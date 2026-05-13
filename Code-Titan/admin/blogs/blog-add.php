   
<?php


include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');

include('../../config/connect.php'); // recommended common connection file


/* AUTO SLUG FUNCTION */
function createSlug($string){
    $slug = strtolower($string);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');
    return $slug;
}

if (isset($_POST['submit'])) {

    $title   = mysqli_real_escape_string($conn, $_POST['title']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);
    $slug    = createSlug($title);

    /* IMAGE UPLOAD */
    $image = $_FILES['image']['name'];
    $tmp   = $_FILES['image']['tmp_name'];

    if ($image != "") {
        $image = time() . "_" . $image;
        move_uploaded_file($tmp, "../../uploads/blog-images/" . $image);
    }

    $query = "INSERT INTO blog (title, slug, details, image)
              VALUES ('$title', '$slug', '$details', '$image')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Blog Added Successfully'); window.location='blog-list.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<div class="form-container">
    <h2>Add Blog</h2>

    <form method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" required>
        </div>

        <div class="form-group">
            <label>Details</label>
            <textarea name="details" rows="5" required></textarea>
        </div>

        <div class="form-group">
            <label>Image</label>
            <input type="file" name="image" required>
        </div>

        <button type="submit" name="submit">Add Blog</button>
    </form>
</div>

