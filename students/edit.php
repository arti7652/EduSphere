<?php
require '../includes/auth.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) go('list.php');
$stmt = db()->prepare('SELECT * FROM students WHERE id=?'); $stmt->execute([$id]); $student = $stmt->fetch();
if (!$student) go('list.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_token();
    db()->prepare('UPDATE students SET admission_no=?,name=?,gender=?,dob=?,class_id=?,guardian=?,phone=?,email=?,address=? WHERE id=?')->execute([trim($_POST['admission_no']),trim($_POST['name']),$_POST['gender'],$_POST['dob'],(int)$_POST['class_id'],trim($_POST['guardian']),trim($_POST['phone']),trim($_POST['email']),trim($_POST['address']),$id]);
    go('list.php');
}
$classes = db()->query('SELECT id,name FROM classes ORDER BY name')->fetchAll();
$moduleTitle = 'Edit Student'; require '../includes/module-header.php';
?>
<section class="panel"><div class="panel-head"><div><p class="eyebrow">UPDATE OPERATION</p><h2>Edit <?= clean($student['name']) ?></h2></div></div><form method="post" class="form-grid" style="padding:24px"><input type="hidden" name="csrf" value="<?= token() ?>"><input type="hidden" name="id" value="<?= $id ?>"><label>Admission no.<input name="admission_no" value="<?= clean($student['admission_no']) ?>" required></label><label>Full name<input name="name" value="<?= clean($student['name']) ?>" required></label><label>Gender<select name="gender"><?php foreach(['Female','Male','Other'] as $g): ?><option <?= $student['gender']===$g?'selected':'' ?>><?= $g ?></option><?php endforeach; ?></select></label><label>Date of birth<input type="date" name="dob" value="<?= clean($student['dob']) ?>" required></label><label>Class<select name="class_id"><?php foreach($classes as $class): ?><option value="<?= $class['id'] ?>" <?= $student['class_id']==$class['id']?'selected':'' ?>><?= clean($class['name']) ?></option><?php endforeach; ?></select></label><label>Guardian<input name="guardian" value="<?= clean($student['guardian']) ?>" required></label><label>Phone<input name="phone" value="<?= clean($student['phone']) ?>" required></label><label>Email<input type="email" name="email" value="<?= clean($student['email']) ?>"></label><label class="wide">Address<textarea name="address"><?= clean($student['address']) ?></textarea></label><div class="wide"><button class="btn primary">Update Student</button> <a class="btn" href="list.php">Cancel</a></div></form></section>
<?php require '../includes/module-footer.php'; ?>

