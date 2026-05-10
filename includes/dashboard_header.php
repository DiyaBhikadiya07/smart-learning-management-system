<?php

include("security_headers.php");

include("auth_check.php");

include("security.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Font Awesome -->

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- CSS -->

    <link rel="stylesheet"
          href="/study_portal/assets/css/style.css">

</head>

<body>

<div class="dashboard-wrapper">

    <!-- Sidebar -->

    <aside class="sidebar">

        <div>

            <h2 class="logo">
                Study Portal
            </h2>

            <ul class="sidebar-menu">

                <?php if($_SESSION['role'] == 'admin'){ ?>

                <li>
                    <a href="/study_portal/admin/dashboard.php">
                        <i class="fa-solid fa-house"></i>
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="/study_portal/admin/manage_users.php">
                        <i class="fa-solid fa-users"></i>
                        Manage Users
                    </a>
                </li>

                <li>
                    <a href="/study_portal/admin/manage_courses.php">
                        <i class="fa-solid fa-book"></i>
                        Manage Courses
                    </a>
                </li>

                <li>
                    <a href="/study_portal/profile.php">
                        <i class="fa-solid fa-user"></i>
                        Profile
                    </a>
                </li>

                <li>
                    <a href="/study_portal/notifications.php">
                        <i class="fa-solid fa-bell"></i>
                        Notifications
                    </a>
                </li>

                <?php } ?>

                <?php if($_SESSION['role'] == 'teacher'){ ?>

                <li>
                    <a href="/study_portal/teacher/dashboard.php">
                        <i class="fa-solid fa-house"></i>
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="/study_portal/teacher/add_course.php">
                        <i class="fa-solid fa-book"></i>
                        Add Course
                    </a>
                </li>

                <li>
                    <a href="/study_portal/teacher/teacher_quizzes.php">
                        <i class="fa-solid fa-file-circle-question"></i>
                        Quizzes
                    </a>
                </li>

                <li>
                    <a href="/study_portal/teacher/upload_material.php">
                        <i class="fa-solid fa-file-arrow-up"></i>
                        Upload Materials
                    </a>
                </li>

                <li>
                    <a href="/study_portal/teacher/ai_quiz_generator.php">
                        <i class="fa-solid fa-robot"></i>
                        AI Quiz Generator
                    </a>
                </li>

                <li>
                    <a href="/study_portal/teacher/teacher_analytics.php">
                        <i class="fa-solid fa-chart-line"></i>
                        Analytics
                    </a>
                </li>

                <li>
                    <a href="/study_portal/profile.php">
                        <i class="fa-solid fa-user"></i>
                        Profile
                    </a>
                </li>

                <li>
                    <a href="/study_portal/notifications.php">
                        <i class="fa-solid fa-bell"></i>
                        Notifications
                    </a>
                </li>

                <?php } ?>

                <?php if($_SESSION['role'] == 'student'){ ?>

                <li>
                    <a href="/study_portal/student/dashboard.php">
                        <i class="fa-solid fa-house"></i>
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="/study_portal/student/courses.php">
                        <i class="fa-solid fa-book"></i>
                        Courses
                    </a>
                </li>

                <li>
                    <a href="/study_portal/student/quizzes.php">
                        <i class="fa-solid fa-file-circle-question"></i>
                        Quizzes
                    </a>
                </li>

                <li>
                    <a href="/study_portal/student/results.php">
                        <i class="fa-solid fa-chart-column"></i>
                        Results
                    </a>
                </li>

                <li>
                    <a href="/study_portal/student/my_courses.php">
                        <i class="fa-solid fa-graduation-cap"></i>
                        My Courses
                    </a>
                </li>

                <li>
                    <a href="/study_portal/student/my_progress.php">
                        <i class="fa-solid fa-chart-pie"></i>
                        My Progress
                    </a>
                </li>

                <li>
                    <a href="/study_portal/student/leaderboard.php">
                        <i class="fa-solid fa-trophy"></i>
                        Leaderboard
                    </a>
                </li>

                <li>
                    <a href="/study_portal/student/analytics.php">
                        <i class="fa-solid fa-chart-column"></i>
                        Analytics
                    </a>
                </li>

                <li>
                    <a href="/study_portal/student/ai_chatbot.php">
                        <i class="fa-solid fa-robot"></i>
                        AI Assistant
                    </a>
                </li>

                <li>
                    <a href="/study_portal/profile.php">
                        <i class="fa-solid fa-user"></i>
                        Profile
                    </a>
                </li>

                <li>
                    <a href="/study_portal/notifications.php">
                        <i class="fa-solid fa-bell"></i>
                        Notifications
                    </a>
                </li>

                <?php } ?>

            </ul>

        </div>

        <a href="/study_portal/logout.php"
           class="logout-btn">

            <i class="fa-solid fa-right-from-bracket"></i>

            Logout

        </a>

    </aside>

    <!-- Main Content -->

    <main class="main-content">

        <!-- Topbar -->

        <div class="topbar">

            <h4>
                Welcome,
                <?php echo $_SESSION['full_name']; ?>
            </h4>

            <button id="themeToggle"
                    class="btn btn-dark me-3">

                <i class="fa-solid fa-moon"></i>

            </button>

            <div class="user-role">
                <?php echo ucfirst($_SESSION['role']); ?>
            </div>

        </div>