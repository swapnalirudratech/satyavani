<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index.php" class="brand-link">
        <img src="../dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3"
            style="opacity: .8">
        <span class="brand-text font-weight-light">Satyavani</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="../dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">Admin <?php echo $pageTitle ?></a>
            </div>
        </div>

        <!-- SidebarSearch Form -->
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                <li class="nav-item">
                    <a href="../pages/dashboard.php"
                        class="nav-link <?= ($pageTitle == "Dashboard" ? "active" : '') ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../pages/application.php"
                        class="nav-link <?= ($pageTitle == "Applications" ? "active" : '') ?>">
                        <i class="nav-icon fa-regular fa-images"></i>
                        <p>Applications</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../pages/thankyouletter.php" class="nav-link <?= ($pageTitle == "Thank You Letter" ? "active" : '') ?>">
                    <i class="fa-solid fa-hands-praying nav-icon"></i>
                        <p>Letter</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../pages/gallery.php" class="nav-link <?= ($pageTitle == "Gallery" ? "active" : '') ?>">
                        <i class="nav-icon fa-solid fa-users"></i>
                        <p>Gallery</p>
                    </a>
                </li>
                <li class="nav-item d-none">
                    <a href="../pages/certificate.php"
                        class="nav-link <?= ($pageTitle == "Certificate" ? "active" : '') ?>">
                        <i class="nav-icon fa-solid fa-newspaper"></i>
                        <p>Certificates</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../pages/blog.php"
                        class="nav-link <?= ($pageTitle == "Blog" ? "active" : '') ?>">
                        <i class="nav-icon fa-brands fa-blogger-b"></i>
                        <p>Blog</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../pages/event.php"
                        class="nav-link <?= ($pageTitle == "Event" ? "active" : '') ?>">
                        <i class="nav-icon fa-solid fa-calendar-days"></i>
                        <p>Event</p>
                    </a>
                </li>


            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>