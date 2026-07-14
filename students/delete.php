<?php
require '../includes/auth.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) go('list.php');
$stmt = db()->prepare('SELECT id,name,admission_no FROM students WHERE id=?'); $stmt->execute([$id]); $student = $stmt->fetch();
if (!$student) go('list.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_token();
    db()->prepare('DELETE FROM students WHERE id=?')->execute([$id]);
    go('list.php');
}
$moduleTitle = 'Delete Student'; require '../includes/module-header.php';
?>
<section class="panel"><div class="panel-head"><div><p class="eyebrow">DELETE OPERATION</p><h2>Confirm deletion</h2></div></div><div style="padding:24px"><p>Delete <b><?= clean($student['name']) ?></b> (<?= clean($student['admission_no']) ?>)? Attendance and fee records for this student will also be removed.</p><form method="post"><input type="hidden" name="csrf" value="<?= token() ?>"><input type="hidden" name="id" value="<?= $id ?>"><button class="btn" style="background:#ad3d38;color:white">Yes, Delete Student</button> <a class="btn" href="list.php">Cancel</a></form></div></section>
<?php require '../includes/module-footer.php'; ?>

