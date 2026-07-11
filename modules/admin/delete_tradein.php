<?php
if (!isset($_SESSION['user'])) {
    redirect('?mod=auth&act=login');
}

$id = (int) ($_GET['id'] ?? 0);

if ($id > 0) {
    delete_tradein_row($id);
}

redirect('?mod=admin&act=tradein&msg=deleted');
?>
