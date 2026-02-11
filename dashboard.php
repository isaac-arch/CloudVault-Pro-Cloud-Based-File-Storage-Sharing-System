<?php include "includes/config.php"; ?>
<div class="container">
<h3>My Dashboard</h3>
<a href="upload.php">Upload File</a> |
<a href="folders.php">My Folders</a> |
<a href="shared.php">Shared Files</a> |
<a href="storage.php">Storage</a>

<?php
$f=$conn->query("SELECT * FROM files WHERE user_id=".$_SESSION['user']['id']);
while($row=$f->fetch_assoc()){
echo "<div class='card'>
{$row['filename']} ({$row['downloads']} downloads)
<a href='preview.php?id={$row['id']}'>Preview</a>
</div>";
}
?>
</div>