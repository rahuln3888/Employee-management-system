<?php $current = basename($_SERVER['PHP_SELF']); ?>
<aside class="sidebar">
    <div class="sidebar-brand">
        <span class="brand-icon">👥</span>
        <span class="brand-text">EMS</span>
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="nav-item <?= $current === 'dashboard.php' ? 'active' : '' ?>">
            <span class="nav-icon">🏠</span> Dashboard
        </a>
        <a href="employees.php" class="nav-item <?= $current === 'employees.php' ? 'active' : '' ?>">
            <span class="nav-icon">👤</span> Employees
        </a>
        <a href="departments.php" class="nav-item <?= $current === 'departments.php' ? 'active' : '' ?>">
            <span class="nav-icon">🏢</span> Departments
        </a>
        <a href="designations.php" class="nav-item <?= $current === 'designations.php' ? 'active' : '' ?>">
            <span class="nav-icon">💼</span> Designations
        </a>
        <a href="attendance.php" class="nav-item <?= $current === 'attendance.php' ? 'active' : '' ?>">
            <span class="nav-icon">🕐</span> Attendance
        </a>
        
        <a href="logout.php" class="nav-item">
            <span class="nav-icon">🔌</span> Logout
        </a>
    </nav>
</aside>
