<?php include "includes/config.php";
$id=$_GET['id'];
$conn->query("UPDATE files SET downloads=downloads+1 WHERE id=$id");
$f=$conn->query("SELECT * FROM files WHERE id=$id")->fetch_assoc();
?>
<div class="container">
<h3><?php echo $f['filename']; ?></h3>
<iframe src="<?php echo $f['filepath']; ?>" width="100%" height="500"></iframe>
</div>