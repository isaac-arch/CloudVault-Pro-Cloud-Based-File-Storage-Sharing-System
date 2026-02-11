<?php include "includes/config.php"; ?>
<div class="container">
<h3>Admin Panel</h3>
<p>Total Users: <?php echo $conn->query("SELECT id FROM users")->num_rows; ?></p>
<p>Total Files: <?php echo $conn->query("SELECT id FROM files")->num_rows; ?></p>
</div>