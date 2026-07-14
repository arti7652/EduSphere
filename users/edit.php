<?php
require '../includes/auth.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT)?:filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT); if(!$id) go('list.php');
$stmt=db()->prepare('SELECT id,name,email,role FROM users WHERE id=?'); $stmt->execute([$id]); $user=$stmt->fetch(); if(!$user) go('list.php');
if($_SERVER['REQUEST_METHOD']==='POST'){ verify_token(); $params=[trim($_POST['name']),trim($_POST['email']),$_POST['role']]; $sql='UPDATE users SET name=?,email=?,role=?'; if(!empty($_POST['password'])){$sql.=',password=?';$params[]=password_hash($_POST['password'],PASSWORD_DEFAULT);} $sql.=' WHERE id=?';$params[]=$id;db()->prepare($sql)->execute($params);if($id==$_SESSION['user']['id']){$_SESSION['user']['name']=$params[0];$_SESSION['user']['role']=$params[2];}go('list.php');}
$moduleTitle='Edit User'; require '../includes/module-header.php';
?>
<section class="panel"><div class="panel-head"><div><p class="eyebrow">UPDATE OPERATION</p><h2>Edit user account</h2></div></div><form method="post" class="form-grid" style="padding:24px"><input type="hidden" name="csrf" value="<?= token() ?>"><input type="hidden" name="id" value="<?= $id ?>"><label>Name<input name="name" value="<?= clean($user['name']) ?>" required></label><label>Email<input type="email" name="email" value="<?= clean($user['email']) ?>" required></label><label>New password <small>(optional)</small><input type="password" name="password" minlength="8"></label><label>Role<select name="role"><option value="admin" <?= $user['role']==='admin'?'selected':'' ?>>Admin</option><option value="teacher" <?= $user['role']==='teacher'?'selected':'' ?>>Teacher</option></select></label><div class="wide"><button class="btn primary">Update User</button> <a class="btn" href="list.php">Cancel</a></div></form></section>
<?php require '../includes/module-footer.php'; ?>

