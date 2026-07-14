<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/config.php';

function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8'); }
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(24)); }
function flash(string $message, string $type = 'success'): void { $_SESSION['flash'] = [$message, $type]; }
function redirect(string $url = 'index.php'): never { header("Location: $url"); exit; }
function require_login(): void { if (empty($_SESSION['user'])) redirect('index.php?page=login'); }
function count_table(string $table): int { return (int) db()->query("SELECT COUNT(*) FROM `$table`")->fetchColumn(); }

$page = $_GET['page'] ?? 'dashboard';
$action = $_POST['action'] ?? '';

if ($action) {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(403); exit('Invalid request token.'); }
    if ($action === 'login') {
        $stmt = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([trim($_POST['email'] ?? '')]);
        $user = $stmt->fetch();
        $passwordOk = $user && (password_verify($_POST['password'] ?? '', $user['password']) || ($user['password'] === '{INIT}admin123' && ($_POST['password'] ?? '') === 'admin123'));
        if ($passwordOk) {
            if (str_starts_with($user['password'], '{INIT}')) {
                db()->prepare('UPDATE users SET password=? WHERE id=?')->execute([password_hash($_POST['password'], PASSWORD_DEFAULT), $user['id']]);
            }
            $_SESSION['user'] = ['id' => $user['id'], 'name' => $user['name'], 'role' => $user['role']];
            flash('Welcome back, ' . $user['name'] . '!'); redirect();
        }
        flash('Email or password is incorrect.', 'error'); redirect('index.php?page=login');
    }
    require_login();
    if ($action === 'save_student') {
        $data = [trim($_POST['admission_no']), trim($_POST['name']), $_POST['gender'], $_POST['dob'], (int)$_POST['class_id'], trim($_POST['guardian']), trim($_POST['phone']), trim($_POST['email']), trim($_POST['address'])];
        if (!empty($_POST['id'])) {
            $data[] = (int)$_POST['id'];
            db()->prepare('UPDATE students SET admission_no=?,name=?,gender=?,dob=?,class_id=?,guardian=?,phone=?,email=?,address=? WHERE id=?')->execute($data);
            flash('Student record updated.');
        } else {
            db()->prepare('INSERT INTO students(admission_no,name,gender,dob,class_id,guardian,phone,email,address) VALUES(?,?,?,?,?,?,?,?,?)')->execute($data);
            flash('Student added successfully.');
        }
        redirect('index.php?page=students');
    }
    if ($action === 'delete_student') {
        db()->prepare('DELETE FROM students WHERE id=?')->execute([(int)$_POST['id']]); flash('Student removed.'); redirect('index.php?page=students');
    }
    if ($action === 'mark_attendance') {
        $date = $_POST['date'];
        $stmt = db()->prepare('INSERT INTO attendance(student_id,date,status) VALUES(?,?,?) ON DUPLICATE KEY UPDATE status=VALUES(status)');
        foreach ($_POST['status'] ?? [] as $studentId => $status) $stmt->execute([(int)$studentId, $date, $status]);
        flash('Attendance saved for ' . $date . '.'); redirect('index.php?page=attendance&date=' . urlencode($date));
    }
    if ($action === 'record_payment') {
        db()->prepare('INSERT INTO fees(student_id,amount,paid_on,method,reference_no) VALUES(?,?,?,?,?)')->execute([(int)$_POST['student_id'], (float)$_POST['amount'], $_POST['paid_on'], $_POST['method'], trim($_POST['reference_no'])]);
        flash('Fee payment recorded.'); redirect('index.php?page=fees');
    }
}

if ($page === 'logout') { session_destroy(); redirect('index.php?page=login'); }
if ($page !== 'login') require_login();
$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);

if ($page === 'login') {
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login · <?= APP_NAME ?></title><link rel="stylesheet" href="assets/style.css"></head><body class="login-page">
<main class="login-card"><div class="brand-mark">ES</div><p class="eyebrow">SCHOOL ADMINISTRATION</p><h1>Welcome to EduSphere</h1><p class="muted">Manage your school community from one focused workspace.</p><?php if ($flash): ?><div class="alert <?= e($flash[1]) ?>"><?= e($flash[0]) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="action" value="login"><label>Email<input type="email" name="email" value="admin@edusphere.test" required></label><label>Password<input type="password" name="password" value="admin123" required></label><button class="btn primary full">Sign in</button></form><p class="demo-note">Demo: admin@edusphere.test / admin123</p></main></body></html><?php exit; }

$titles = ['dashboard'=>'Overview','students'=>'Students','teachers'=>'Teachers','classes'=>'Classes','attendance'=>'Attendance','fees'=>'Fee Management'];
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e($titles[$page] ?? 'EduSphere') ?> · <?= APP_NAME ?></title><link rel="stylesheet" href="assets/style.css"><script src="https://code.jquery.com/jquery-3.7.1.min.js"></script></head><body>
<aside class="sidebar"><a class="logo" href="index.php"><span>ES</span><b>EduSphere</b></a><nav><?php foreach(['dashboard'=>'Overview','students'=>'Students','teachers'=>'Teachers','classes'=>'Classes','attendance'=>'Attendance','fees'=>'Fees'] as $key=>$label): ?><a class="<?= $page===$key?'active':'' ?>" href="?page=<?= $key ?>"><i><?= strtoupper(substr($label,0,1)) ?></i><?= $label ?></a><?php endforeach; ?></nav><div class="sidebar-user"><div class="avatar"><?= e(substr($_SESSION['user']['name'],0,1)) ?></div><div><b><?= e($_SESSION['user']['name']) ?></b><small><?= e(ucfirst($_SESSION['user']['role'])) ?></small></div><a href="?page=logout" title="Logout">↗</a></div></aside>
<main class="content"><header><div><p class="eyebrow">2026–27 ACADEMIC YEAR</p><h1><?= e($titles[$page] ?? 'EduSphere') ?></h1></div><div class="header-date"><?= date('l, d M Y') ?></div></header><?php if ($flash): ?><div class="alert <?= e($flash[1]) ?>"><?= e($flash[0]) ?></div><?php endif; ?>
<?php
if ($page === 'dashboard') {
    $recent = db()->query('SELECT s.*,c.name class_name FROM students s LEFT JOIN classes c ON c.id=s.class_id ORDER BY s.id DESC LIMIT 5')->fetchAll();
    $paid = (float)db()->query("SELECT COALESCE(SUM(amount),0) FROM fees WHERE MONTH(paid_on)=MONTH(CURRENT_DATE())")->fetchColumn();
?>
<section class="hero"><div><span class="pill">ADMIN DASHBOARD</span><h2>A clear view of your<br>school community.</h2><p>Track attendance, enrollment, staff, and payments from one place.</p></div><div class="hero-stat"><small>Today's attendance</small><strong>94.6%</strong><span>↑ 2.4% from yesterday</span></div></section>
<section class="stats"><article><span>STUDENTS</span><strong><?= count_table('students') ?></strong><small>Currently enrolled</small></article><article><span>TEACHERS</span><strong><?= count_table('teachers') ?></strong><small>Academic staff</small></article><article><span>CLASSES</span><strong><?= count_table('classes') ?></strong><small>Active sections</small></article><article><span>FEES THIS MONTH</span><strong>₹<?= number_format($paid) ?></strong><small>Payments received</small></article></section>
<section class="panel"><div class="panel-head"><div><p class="eyebrow">LATEST ENROLLMENTS</p><h2>Recently added students</h2></div><a class="text-link" href="?page=students">View all →</a></div><div class="table-wrap"><table><thead><tr><th>Admission</th><th>Student</th><th>Class</th><th>Guardian</th><th>Contact</th></tr></thead><tbody><?php foreach($recent as $s): ?><tr><td><b><?= e($s['admission_no']) ?></b></td><td><?= e($s['name']) ?></td><td><span class="tag"><?= e($s['class_name']) ?></span></td><td><?= e($s['guardian']) ?></td><td><?= e($s['phone']) ?></td></tr><?php endforeach; ?></tbody></table></div></section>
<?php } elseif ($page === 'students') {
    $q = trim($_GET['q'] ?? ''); $stmt=db()->prepare('SELECT s.*,c.name class_name FROM students s LEFT JOIN classes c ON c.id=s.class_id WHERE s.name LIKE ? OR s.admission_no LIKE ? ORDER BY s.id DESC'); $stmt->execute(["%$q%","%$q%"]); $students=$stmt->fetchAll(); $classes=db()->query('SELECT * FROM classes ORDER BY name')->fetchAll();
?>
<div class="toolbar"><form class="search"><input name="page" value="students" type="hidden"><input name="q" placeholder="Search name or admission no..." value="<?= e($q) ?>"><button>Search</button></form><button class="btn primary" data-modal="student-modal">+ Add student</button></div>
<section class="panel"><div class="panel-head"><div><p class="eyebrow">STUDENT DIRECTORY</p><h2><?= count($students) ?> student records</h2></div></div><div class="table-wrap"><table><thead><tr><th>Admission</th><th>Name</th><th>Class</th><th>Guardian</th><th>Phone</th><th>Actions</th></tr></thead><tbody><?php foreach($students as $s): ?><tr><td><b><?= e($s['admission_no']) ?></b></td><td><?= e($s['name']) ?><small class="block"><?= e($s['gender']) ?></small></td><td><span class="tag"><?= e($s['class_name']) ?></span></td><td><?= e($s['guardian']) ?></td><td><?= e($s['phone']) ?></td><td><button class="icon-btn edit-student" data-student='<?= e(json_encode($s)) ?>'>Edit</button><form class="inline delete-form" method="post"><input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="action" value="delete_student"><input type="hidden" name="id" value="<?= $s['id'] ?>"><button class="icon-btn danger">Delete</button></form></td></tr><?php endforeach; ?></tbody></table></div></section>
<div class="modal" id="student-modal"><div class="modal-card"><button class="modal-close">×</button><p class="eyebrow">STUDENT RECORD</p><h2 id="student-title">Add a new student</h2><form method="post" class="form-grid"><input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="action" value="save_student"><input type="hidden" name="id"><label>Admission no.<input name="admission_no" required></label><label>Full name<input name="name" required></label><label>Gender<select name="gender"><option>Female</option><option>Male</option><option>Other</option></select></label><label>Date of birth<input type="date" name="dob" required></label><label>Class<select name="class_id" required><?php foreach($classes as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?></select></label><label>Guardian<input name="guardian" required></label><label>Phone<input name="phone" required></label><label>Email<input type="email" name="email"></label><label class="wide">Address<textarea name="address"></textarea></label><button class="btn primary wide">Save student</button></form></div></div>
<?php } elseif ($page === 'teachers') { $rows=db()->query('SELECT * FROM teachers ORDER BY name')->fetchAll(); ?>
<section class="card-grid"><?php foreach($rows as $t): ?><article class="profile-card"><div class="avatar large"><?= e(substr($t['name'],0,1)) ?></div><span class="tag"><?= e($t['department']) ?></span><h2><?= e($t['name']) ?></h2><p><?= e($t['qualification']) ?></p><hr><small><?= e($t['email']) ?></small><small><?= e($t['phone']) ?></small></article><?php endforeach; ?></section>
<?php } elseif ($page === 'classes') { $rows=db()->query('SELECT c.*,t.name teacher_name,COUNT(s.id) total FROM classes c LEFT JOIN teachers t ON t.id=c.teacher_id LEFT JOIN students s ON s.class_id=c.id GROUP BY c.id ORDER BY c.name')->fetchAll(); ?>
<section class="card-grid class-grid"><?php foreach($rows as $c): ?><article class="class-card"><p class="eyebrow">CLASS SECTION</p><h2><?= e($c['name']) ?></h2><div><strong><?= $c['total'] ?></strong><small>Students</small></div><p>Class teacher<br><b><?= e($c['teacher_name']) ?></b></p><span>Room <?= e($c['room_no']) ?></span></article><?php endforeach; ?></section>
<?php } elseif ($page === 'attendance') { $date=$_GET['date']??date('Y-m-d'); $stmt=db()->prepare('SELECT s.id,s.name,s.admission_no,c.name class_name,COALESCE(a.status,"Present") status FROM students s LEFT JOIN classes c ON c.id=s.class_id LEFT JOIN attendance a ON a.student_id=s.id AND a.date=? ORDER BY c.name,s.name'); $stmt->execute([$date]); $rows=$stmt->fetchAll(); ?>
<div class="toolbar"><form><input type="hidden" name="page" value="attendance"><input type="date" name="date" value="<?= e($date) ?>" onchange="this.form.submit()"></form></div><form method="post"><input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="action" value="mark_attendance"><input type="hidden" name="date" value="<?= e($date) ?>"><section class="panel"><div class="panel-head"><div><p class="eyebrow">DAILY ROLL CALL</p><h2>Attendance for <?= date('d M Y',strtotime($date)) ?></h2></div><button class="btn primary">Save attendance</button></div><div class="table-wrap"><table><thead><tr><th>Admission</th><th>Student</th><th>Class</th><th>Status</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= e($r['admission_no']) ?></td><td><b><?= e($r['name']) ?></b></td><td><?= e($r['class_name']) ?></td><td><select class="status-select" name="status[<?= $r['id'] ?>]"><option <?= $r['status']==='Present'?'selected':'' ?>>Present</option><option <?= $r['status']==='Absent'?'selected':'' ?>>Absent</option><option <?= $r['status']==='Late'?'selected':'' ?>>Late</option></select></td></tr><?php endforeach; ?></tbody></table></div></section></form>
<?php } elseif ($page === 'fees') { $payments=db()->query('SELECT f.*,s.name,s.admission_no FROM fees f JOIN students s ON s.id=f.student_id ORDER BY paid_on DESC,f.id DESC')->fetchAll(); $students=db()->query('SELECT id,name,admission_no FROM students ORDER BY name')->fetchAll(); ?>
<div class="toolbar"><div></div><button class="btn primary" data-modal="fee-modal">+ Record payment</button></div><section class="panel"><div class="panel-head"><div><p class="eyebrow">PAYMENT LEDGER</p><h2>Recent fee payments</h2></div></div><div class="table-wrap"><table><thead><tr><th>Date</th><th>Student</th><th>Reference</th><th>Method</th><th>Amount</th></tr></thead><tbody><?php foreach($payments as $f): ?><tr><td><?= date('d M Y',strtotime($f['paid_on'])) ?></td><td><b><?= e($f['name']) ?></b><small class="block"><?= e($f['admission_no']) ?></small></td><td><?= e($f['reference_no']) ?></td><td><span class="tag"><?= e($f['method']) ?></span></td><td><b>₹<?= number_format((float)$f['amount'],2) ?></b></td></tr><?php endforeach; ?></tbody></table></div></section><div class="modal" id="fee-modal"><div class="modal-card"><button class="modal-close">×</button><p class="eyebrow">NEW TRANSACTION</p><h2>Record fee payment</h2><form method="post" class="form-grid"><input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="action" value="record_payment"><label class="wide">Student<select name="student_id"><?php foreach($students as $s): ?><option value="<?= $s['id'] ?>"><?= e($s['name'].' · '.$s['admission_no']) ?></option><?php endforeach; ?></select></label><label>Amount<input type="number" name="amount" min="1" step=".01" required></label><label>Payment date<input type="date" name="paid_on" value="<?= date('Y-m-d') ?>" required></label><label>Method<select name="method"><option>UPI</option><option>Cash</option><option>Card</option><option>Bank Transfer</option></select></label><label>Reference no.<input name="reference_no" required></label><button class="btn primary wide">Save payment</button></form></div></div>
<?php } ?>
</main><script src="assets/app.js"></script></body></html>
