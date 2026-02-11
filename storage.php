<?php include "includes/config.php";
$used=$conn->query("SELECT SUM(filesize) AS total FROM files WHERE user_id=".$_SESSION['user']['id'])->fetch_assoc();
?>
<div class="container">
<h3>Storage Usage</h3>
<p>Used: <?php echo round($used['total']/1024/1024,2); ?> MB</p>
<p>Limit: <?php echo $_SESSION['user']['storage_limit']; ?> MB</p>
</div>