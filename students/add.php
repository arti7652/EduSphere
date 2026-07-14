<?php
require '../includes/auth.php';
$moduleTitle = 'Add Student';
$classes = db()->query('SELECT id,name FROM classes ORDER BY name')->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_token();
    try {
        db()->prepare('INSERT INTO students(admission_no,name,gender,dob,class_id,guardian,phone,email,address) VALUES(?,?,?,?,?,?,?,?,?)')->execute([trim($_POST['admission_no']),trim($_POST['name']),$_POST['gender'],$_POST['dob'],(int)$_POST['class_id'],trim($_POST['guardian']),trim($_POST['phone']),trim($_POST['email']),trim($_POST['address'])]);
        go('list.php');
    } catch (PDOException $e) { $error = 'Admission number must be unique and all required fields must be valid.'; }
}
require '../includes/module-header.php';
?>
<?php if ($error): ?><div class="alert error"><?= clean($error) ?></div><?php endif; ?>
<section class="panel"><div class="panel-head"><div><p class="eyebrow">CREATE OPERATION</p><h2>New student record</h2></div></div><form method="post" class="form-grid" style="padding:24px"><input type="hidden" name="csrf" value="<?= token() ?>"><label>Admission no.<input name="admission_no" required></label><label>Full name<input name="name" required></label><label>Gender<select name="gender"><option>Female</option><option>Male</option><option>Other</option></select></label><label>Date of birth<input type="date" name="dob" required></label><label>Class<select name="class_id"><?php foreach($classes as $class): ?><option value="<?= $class['id'] ?>"><?= clean($class['name']) ?></option><?php endforeach; ?></select></label><label>Guardian<input name="guardian" required></label><label>Phone<input name="phone" required></label><label>Email<input type="email" name="email"></label><label class="wide">Address<textarea name="address"></textarea></label><div class="wide"><button class="btn primary">Save Student</button> <a class="btn" href="list.php">Cancel</a></div></form></section>
<?php require '../includes/module-footer.php'; ?>

