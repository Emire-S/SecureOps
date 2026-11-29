
<?php
$current_page = strtolower($this->uri->segment(2));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SecureOps | Cyber Security</title>

    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700&display=fallback">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/plugins/fontawesome-free/css/all.min.css">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/dist/css/adminlte.min.css">

    <!-- Existing plugins -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">

    <link rel="stylesheet" href="https://cdn.datatables.net/3.1.6/css/dataTables.bootstrap4.min.css">

    <style>

/* =========================================
   SECUREOPS CYBER SECURITY SIDEBAR
========================================= */

:root {
    --cyber-bg: #080f19;
    --cyber-sidebar: #0b1420;
    --cyber-panel: #101e2b;
    --cyber-border: #1b3545;
    --cyber-green: #00e6a0;
    --cyber-blue: #00b8e6;
    --cyber-text: #c4d2df;
}

/* Main sidebar */

.main-sidebar {
    background: var(--cyber-sidebar) !important;
    border-right: 1px solid var(--cyber-border);
    box-shadow: 5px 0 20px rgba(0,0,0,.25);
}

/* Brand */

.brand-link {
    background: #080f19 !important;
    border-bottom: 1px solid var(--cyber-border) !important;
    padding: 19px 15px !important;
    display: flex !important;
    align-items: center;
    min-height: 75px;
}

.brand-link .brand-image {
    float: none;
}

.cyber-brand-icon {
    color: var(--cyber-green);
    font-size: 27px;
    margin-right: 11px;
    text-shadow: 0 0 12px rgba(0,230,160,.6);
}

.cyber-brand-name {
    color: #f2f8fc;
    font-size: 24px;
    font-weight: 700;
    letter-spacing: 1px;
}

.cyber-brand-name span {
    color: var(--cyber-green);
}

/* Sidebar background */

.sidebar {
    background: var(--cyber-sidebar);
    padding-top: 15px;
}

/* Menu title */

.cyber-menu-title {
    color: #536d80;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
    padding: 15px 18px 10px;
    text-transform: uppercase;
}

/* Navigation */

.nav-sidebar .nav-item {
    margin: 4px 10px;
}

.nav-sidebar .nav-link {
    color: #9cafbd !important;
    border-radius: 7px !important;
    padding: 12px 13px !important;
    transition: all .25s ease;
    border: 1px solid transparent;
    position: relative;
}

/* Menu icons */

.nav-sidebar .nav-icon {
    font-size: 17px !important;
    width: 27px !important;
    margin-right: 8px !important;
    color: #668397;
    transition: .25s;
}

/* Menu text */

.nav-sidebar .nav-link p {
    font-size: 13px;
    font-weight: 600;
    letter-spacing: .3px;
}

/* Hover */

.nav-sidebar .nav-link:hover {
    background: #142638 !important;
    color: var(--cyber-green) !important;
    border-color: #1c4850;
}

.nav-sidebar .nav-link:hover .nav-icon {
    color: var(--cyber-green);
    text-shadow: 0 0 9px rgba(0,230,160,.5);
}

/* Active menu */

.nav-sidebar .nav-link.active {
    background: linear-gradient(90deg, #12372f, #10252c) !important;
    color: var(--cyber-green) !important;
    border: 1px solid rgba(0,230,160,.25);
    box-shadow: 0 0 15px rgba(0,230,160,.07);
}

.nav-sidebar .nav-link.active::before {
    content: "";
    position: absolute;
    left: -11px;
    top: 8px;
    bottom: 8px;
    width: 3px;
    background: var(--cyber-green);
    border-radius: 5px;
    box-shadow: 0 0 10px var(--cyber-green);
}

.nav-sidebar .nav-link.active .nav-icon {
    color: var(--cyber-green);
    text-shadow: 0 0 9px rgba(0,230,160,.5);
}

/* Sidebar bottom */

.cyber-sidebar-footer {
    margin: 25px 13px 15px;
    padding: 13px;
    border: 1px solid var(--cyber-border);
    border-radius: 7px;
    background: #0e1c29;
}

.cyber-sidebar-footer .status-dot {
    width: 8px;
    height: 8px;
    display: inline-block;
    border-radius: 50%;
    background: var(--cyber-green);
    box-shadow: 0 0 9px var(--cyber-green);
    margin-right: 7px;
}

.cyber-sidebar-footer .status-text {
    color: var(--cyber-green);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1px;
}

.cyber-sidebar-footer p {
    color: #60798b;
    font-size: 10px;
    margin: 7px 0 0;
}

/* Top navbar */

.main-header.navbar {
    background: #0c1723 !important;
    border-bottom: 1px solid var(--cyber-border) !important;
}

.main-header .nav-link {
    color: #9cafbd !important;
}

.main-header .nav-link:hover {
    color: var(--cyber-green) !important;
}

.cyber-top-status {
    color: var(--cyber-green);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
    padding: 8px 12px;
}

.cyber-top-status i {
    font-size: 8px;
    margin-right: 6px;
    text-shadow: 0 0 8px var(--cyber-green);
}

/* Content background */

.content-wrapper {
    background: #080f19 !important;
}

/* Mobile */

@media(max-width: 767px) {

    .cyber-brand-name {
        font-size: 21px;
    }

    .nav-sidebar .nav-link {
        padding: 11px !important;
    }

}

    </style>

</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    <!-- TOP NAVBAR -->
    <nav class="main-header navbar navbar-expand">

        <ul class="navbar-nav">

            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>

            <li class="nav-item d-none d-sm-inline-block">
                <a href="<?php echo site_url('admin'); ?>" class="nav-link">
                    <i class="fas fa-home mr-1"></i>
                    Control Center
                </a>
            </li>

        </ul>

        <ul class="navbar-nav ml-auto">

            <li class="nav-item">
                <span class="cyber-top-status">
                    <i class="fas fa-circle"></i>
                    ADMIN PANEL
                </span>
            </li>

            <li class="nav-item">
                <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                    <i class="fas fa-expand-arrows-alt"></i>
                </a>
            </li>

        </ul>

    </nav>


    <!-- SIDEBAR -->
    <aside class="main-sidebar elevation-4">

        <!-- BRAND -->
        <a href="<?php echo site_url('admin'); ?>" class="brand-link">

            <i class="fas fa-shield-alt cyber-brand-icon"></i>

            <span class="cyber-brand-name">
                Secure<span>Ops</span>
            </span>

        </a>


        <div class="sidebar">

            <!-- MENU -->
            <nav class="mt-2">

                <div class="cyber-menu-title">
                    SECURITY MANAGEMENT
                </div>

                <ul class="nav nav-pills nav-sidebar flex-column"
                    data-widget="treeview"
                    role="menu"
                    data-accordion="false">


                    <!-- DASHBOARD -->
                    <li class="nav-item">

                        <a href="<?php echo site_url('admin'); ?>"
                           class="nav-link <?php echo ($current_page == '') ? 'active' : ''; ?>">

                            <i class="nav-icon fas fa-chart-line"></i>

                            <p>Dashboard</p>

                        </a>

                    </li>


                    <!-- THREAT LOCATIONS -->
                    <li class="nav-item">

                        <a href="<?php echo site_url('admin/threat_locations'); ?>"
                           class="nav-link <?php echo ($current_page == 'threat_locations' || $current_page == 'edit_location') ? 'active' : ''; ?>">

                            <i class="nav-icon fas fa-globe-americas"></i>

                            <p>Threat Locations</p>

                        </a>

                    </li>


                    <!-- SECURITY TOOLS -->
                    <li class="nav-item">

                        <a href="<?php echo site_url('admin/Security_Tools'); ?>"
                           class="nav-link <?php echo ($current_page == 'security_tools' || $current_page == 'edit_security_tool') ? 'active' : ''; ?>">

                            <i class="nav-icon fas fa-user-secret"></i>

                            <p>Security Tools</p>

                        </a>

                    </li>


                    <!-- SECURITY REPORTS -->
                    <li class="nav-item">

                        <a href="<?php echo site_url('admin/Security_Reports'); ?>"
                           class="nav-link <?php echo ($current_page == 'security_reports' || $current_page == 'view_report' || $current_page == 'edit_report') ? 'active' : ''; ?>">

                            <i class="nav-icon fas fa-file-shield"></i>

                            <p>Security Reports</p>

                        </a>

                    </li>

                </ul>

            </nav>


            <!-- SIDEBAR STATUS -->
            <div class="cyber-sidebar-footer">

                <div class="status-text">
                    <span class="status-dot"></span>
                    PANEL ACTIVE
                </div>

                <p>
                    SecureOps Security Management
                </p>

            </div>

        </div>

    </aside>

</div>
