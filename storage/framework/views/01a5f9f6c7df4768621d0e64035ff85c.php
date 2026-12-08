<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'LINGUA English Club'); ?></title>
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
</head>
<body>
<?php if(auth()->guard()->check()): ?>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="<?php echo e(route('dashboard')); ?>"><span class="brand-mark">L</span><span>LINGUA<small>ENGLISH CLUB</small></span></a>
        <div class="nav-label">MENU UTAMA</div>
        <nav>
            <a class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">▦ <span>Dashboard</span></a>
            <?php if(auth()->user()->role === 'siswa'): ?>
                <a class="<?php echo e(request()->routeIs('student.materials*') ? 'active' : ''); ?>" href="<?php echo e(route('student.materials')); ?>">▤ <span>Materi</span></a>
                <a class="<?php echo e(request()->routeIs('student.quizzes*') ? 'active' : ''); ?>" href="<?php echo e(route('student.quizzes')); ?>">✓ <span>Quiz</span></a>
                <a class="<?php echo e(request()->routeIs('student.results') ? 'active' : ''); ?>" href="<?php echo e(route('student.results')); ?>">▥ <span>Nilai Saya</span></a>
                <a class="<?php echo e(request()->routeIs('student.announcements') ? 'active' : ''); ?>" href="<?php echo e(route('student.announcements')); ?>">◉ <span>Pengumuman</span></a>
                <a class="<?php echo e(request()->routeIs('student.feedback') ? 'active' : ''); ?>" href="<?php echo e(route('student.feedback')); ?>">✉ <span>Feedback Guru</span></a>
                <a class="<?php echo e(request()->routeIs('student.achievements') ? 'active' : ''); ?>" href="<?php echo e(route('student.achievements')); ?>">★ <span>Prestasi</span></a>
            <?php else: ?>
                <div class="nav-label nav-gap">PENGELOLAAN GURU</div>
                <a class="<?php echo e(request()->routeIs('teacher.results') ? 'active' : ''); ?>" href="<?php echo e(route('teacher.results')); ?>">▥ <span>Nilai Quiz</span></a>
                <a class="<?php echo e(request()->routeIs('teacher.progress') ? 'active' : ''); ?>" href="<?php echo e(route('teacher.progress')); ?>">◷ <span>Progress Siswa</span></a>
                <a class="<?php echo e(request()->routeIs('teacher.materials') ? 'active' : ''); ?>" href="<?php echo e(route('teacher.materials')); ?>">▤ <span>Kelola Materi</span></a>
                <a class="<?php echo e(request()->routeIs('teacher.quizzes') ? 'active' : ''); ?>" href="<?php echo e(route('teacher.quizzes')); ?>">✓ <span>Kelola Quiz</span></a>
                <a class="<?php echo e(request()->routeIs('teacher.feedback') ? 'active' : ''); ?>" href="<?php echo e(route('teacher.feedback')); ?>">✉ <span>Feedback Siswa</span></a>
                <a class="<?php echo e(request()->routeIs('teacher.admin') ? 'active' : ''); ?>" href="<?php echo e(route('teacher.admin')); ?>">⚙ <span>Admin Panel</span></a>
            <?php endif; ?>
        </nav>
        <div class="sidebar-bottom"><div class="avatar"><?php echo e(strtoupper(substr(auth()->user()->name,0,1))); ?></div><div class="user-info"><b><?php echo e(auth()->user()->name); ?></b><small><?php echo e(strtoupper(auth()->user()->role)); ?></small></div><form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button class="logout" type="submit" title="Keluar">↗</button></form></div>
    </aside>
    <main class="main-area">
        <header class="topbar"><div><span class="eyebrow">LINGUA ENGLISH CLUB</span><h1><?php echo $__env->yieldContent('heading','Dashboard'); ?></h1></div><div class="top-user"><span class="online-dot"></span><?php echo e(auth()->user()->name); ?></div></header>
        <div class="content">
            <?php if(session('success')): ?><div class="alert success"><?php echo e(session('success')); ?></div><?php endif; ?>
            <?php if($errors->any()): ?><div class="alert error"><?php echo e($errors->first()); ?></div><?php endif; ?>
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>
</div>
<?php else: ?>
    <?php echo $__env->yieldContent('guest-content'); ?>
<?php endif; ?>
</body></html>
<?php /**PATH C:\laragon\www\LINGUA_English_Club_fixed (2)\lingua_laravel\resources\views/layouts/app.blade.php ENDPATH**/ ?>