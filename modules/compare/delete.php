<?php
$id = (int) $_GET['id'];
delete_compare($id);
redirect("?mod=compare&act=show");
?>
