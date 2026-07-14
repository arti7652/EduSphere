<?php
require '../includes/auth.php';
$moduleTitle = 'User Management';
$users = db()->query('SELECT id,name,email,role FROM users ORDER BY id DESC')->fetchAll();
require '../includes/module-header.php';
?>
<div class="toolbar"><p>Manage accounts that can sign in to the system.</p><a class="btn primary" href="add.php">+ Add User</a></div><section class="panel"><div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Actions</th></tr></thead><tbody><?php foreach($users as $user): ?><tr><td><b><?= clean($user['name']) ?></b></td><td><?= clean($user['email']) ?></td><td><span class="tag"><?= clean(ucfirst($user['role'])) ?></span></td><td><a class="icon-btn" href="edit.php?id=<?= $user['id'] ?>">Edit</a> <?php if($user['id'] != $_SESSION['user']['id']): ?><a class="icon-btn danger" href="delete.php?id=<?= $user['id'] ?>">Delete</a><?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div></section>
<?php require '../includes/module-footer.php'; ?>

