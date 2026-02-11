<?php include "includes/config.php"; ?>
<form method="POST" enctype="multipart/form-data" class="container">
<h3>Upload File</h3>
<input type="file" name="file" required>
<button name="upload">Upload</button>
</form>

<?php
if(isset($_POST['upload'])){
$file=$_FILES['file'];
$path="uploads/".$file['name'];
move_uploaded_file($file['tmp_name'],$path);
$conn->query("INSERT INTO files(user_id,filename,filetype,filesize,filepath)
VALUES({$_SESSION['user']['id']},
'{$file['name']}','{$file['type']}','{$file['size']}','$path')");
echo "File uploaded";
}
?>