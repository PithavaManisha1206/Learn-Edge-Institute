<?php

include('../../config/connect.php'); // recommended common connection file


include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');

$query  = "SELECT * FROM blog ORDER BY bid DESC";
$result = mysqli_query($conn, $query);
?>

<div class="main-content">


<h2 style="text-align:center; margin-top:30px;">📄 Blog List</h2>

<div style="text-align:center;">
    <a href="blog-add.php" class="add-btn">➕ Add New Blog</a>
</div>

<table>
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>slug</th>
    <th>Details</th>
    <th>Image</th>
    <th>Action</th>
</tr>

<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?= $row['bid']; ?></td>

    <td><?= htmlspecialchars($row['title']); ?></td>
    <td><?= htmlspecialchars($row['slug']); ?></td>

    <td><?= substr(strip_tags($row['details']), 0, 80); ?>...</td>

    <td>
        <?php if (!empty($row['image'])) { ?>
            <img src="../../uploads/blog-images/<?= htmlspecialchars($row['image']); ?>" style="width:100px">
        <?php } else { echo "No Image"; } ?>
    </td>

    <td class="action">
        <a href="blog-edit.php?id=<?= $row['bid']; ?>">Edit</a> |
        <a href="blog-delete.php?id=<?= $row['bid']; ?>"
           onclick="return confirm('Are you sure you want to delete this blog?')">
           Delete
        </a>
    </td>
</tr>
<?php
    }
} else {
    echo "<tr><td colspan='5'>No Blogs Found</td></tr>";
}
?>
</table>
</div>


<?php require_once '../../layouts/footer.php'; ?>

