<?php
require '../includes/auth.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT)?:filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT); if(!$id||$id==$_SESSION['user']['id']) go('list.php');
$stmt=db()->prepare('SELECT id,name,email FROM users WHERE id=?');$stmt->execute([$id]);$user=$stmt->fetch();if(!$user)go('list.php');
if($_SERVER['REQUEST_METHOD']==='POST'){verify_token();db()->prepare('DELETE FROM users WHERE id=?')->execute([$id]);go('list.php');}
$moduleTitle='Delete User';require '../includes/module-header.php';
?>
<section class="panel"><div class="panel-head"><div><p class="eyebrow">DELETE OPERATION</p><h2>Confirm user deletion</h2></div></div><div style="padding:24px"><p>Permanently delete <b><?= clean($user['name']) ?></b> (<?= clean($user['email']) ?>)?</p><form method="post"><input type="hidden" name="csrf" value="<?= token() ?>"><input type="hidden" name="id" value="<?= $id ?>"><button class="btn" style="background:#ad3d38;color:white">Yes, Delete User</button> <a class="btn" href="list.php">Cancel</a></form></div></section>
<?php require '../includes/module-footer.php'; ?>

