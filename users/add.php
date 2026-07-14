<?php
require '../includes/auth.php';
$error='';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_token();
    if (strlen($_POST['password'] ?? '') < 8) $error='Password must contain at least 8 characters.';
    else try { db()->prepare('INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)')->execute([trim($_POST['name']),trim($_POST['email']),password_hash($_POST['password'],PASSWORD_DEFAULT),$_POST['role']]); go('list.php'); } catch(PDOException $e) { $error='That email address is already registered.'; }
}
$moduleTitle='Add User'; require '../includes/module-header.php';
?>
<?php if($error): ?><div class="alert error"><?= clean($error) ?></div><?php endif; ?><section class="panel"><div class="panel-head"><div><p class="eyebrow">CREATE OPERATION</p><h2>New system user</h2></div></div><form method="post" class="form-grid" style="padding:24px"><input type="hidden" name="csrf" value="<?= token() ?>"><label>Name<input name="name" required></label><label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" minlength="8" required></label><label>Role<select name="role"><option value="admin">Admin</option><option value="teacher">Teacher</option></select></label><div class="wide"><button class="btn primary">Save User</button> <a class="btn" href="list.php">Cancel</a></div></form></section>
<?php require '../includes/module-footer.php'; ?>

