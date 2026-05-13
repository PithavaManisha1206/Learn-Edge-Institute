<?php


include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');


include('../../config/connect.php'); // recommended common connection file

/* CHECK ID */
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid Blog ID");
}

$id = intval($_GET['id']); // safer

$query  = "SELECT * FROM blog WHERE bid = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    die("Blog not found");
}

$row = mysqli_fetch_assoc($result);


?>

<div class="form-container">
    <h2 style="text-align:center;">✏️ Edit Blog</h2>

    <form action="blog-update.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?= $row['bid']; ?>">
        <input type="hidden" name="old_image" value="<?= $row['image']; ?>">

        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title"
                   value="<?= htmlspecialchars($row['title']); ?>" required>
        </div>

        <div class="form-group">
            <label>Details</label>
            <textarea name="details" rows="6" required><?= htmlspecialchars($row['details']); ?></textarea>
        </div>

        <div class="form-group">
            <label>Current Image</label><br> 
            <?php if (!empty($row['image'])) { ?>
                            <img src="../../uploads/blog-images/<?= htmlspecialchars($row['image']); ?>" style="width:100px">
            <?php } else { echo "No Image"; } ?>
        </div>

        <div class="form-group">
            <label>New Image (Optional)</label>
            <input type="file" name="image">
        </div>

        <button type="submit" name="update">Update Blog</button>
    </form>
</div>
