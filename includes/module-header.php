<?php $moduleTitle = $moduleTitle ?? 'Management'; ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= clean($moduleTitle) ?> · EduSphere</title><link rel="stylesheet" href="../assets/style.css"><script src="https://code.jquery.com/jquery-3.7.1.min.js"></script></head><body>
<aside class="sidebar"><a class="logo" href="../index.php"><span>ES</span><b>EduSphere</b></a><nav><a href="../index.php"><i>O</i>Overview</a><a href="../students/list.php"><i>S</i>Students</a><a href="../users/list.php"><i>U</i>Users</a><a href="../index.php?page=teachers"><i>T</i>Teachers</a><a href="../index.php?page=attendance"><i>A</i>Attendance</a><a href="../index.php?page=fees"><i>F</i>Fees</a></nav></aside>
<main class="content"><header><div><p class="eyebrow">EDUSPHERE ADMINISTRATION</p><h1><?= clean($moduleTitle) ?></h1></div><a class="btn primary" href="../index.php">← Dashboard</a></header>

