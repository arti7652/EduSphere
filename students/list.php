<?php
require '../includes/auth.php';
$moduleTitle = 'Student Management';
$search = trim($_GET['q'] ?? '');
$stmt = db()->prepare('SELECT s.*, c.name class_name FROM students s LEFT JOIN classes c ON c.id=s.class_id WHERE s.name LIKE ? OR s.admission_no LIKE ? ORDER BY s.id DESC');
$stmt->execute(["%$search%", "%$search%"]);
$students = $stmt->fetchAll();
require '../includes/module-header.php';
?>
<div class="toolbar"><form class="search"><input name="q" value="<?= clean($search) ?>" placeholder="Search students..."><button>Search</button></form><a class="btn primary" href="add.php">+ Add Student</a></div>
<section class="panel"><div class="panel-head"><div><p class="eyebrow">SEPARATE CRUD FILES</p><h2><?= count($students) ?> student records</h2></div></div><div class="table-wrap"><table><thead><tr><th>Admission</th><th>Name</th><th>Class</th><th>Guardian</th><th>Phone</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($students as $student): ?><tr><td><b><?= clean($student['admission_no']) ?></b></td><td><?= clean($student['name']) ?></td><td><span class="tag"><?= clean($student['class_name']) ?></span></td><td><?= clean($student['guardian']) ?></td><td><?= clean($student['phone']) ?></td><td><a class="icon-btn" href="edit.php?id=<?= $student['id'] ?>">Edit</a> <a class="icon-btn danger" href="delete.php?id=<?= $student['id'] ?>">Delete</a></td></tr><?php endforeach; ?>
</tbody></table></div></section>
<?php require '../includes/module-footer.php'; ?>

