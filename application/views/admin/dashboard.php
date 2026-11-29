
<style>
/* ======================================
   SECUREOPS CYBER SECURITY DASHBOARD
====================================== */

.secureops-dashboard {
    background: #080e18;
    min-height: calc(100vh - 57px);
    color: #d8e5ef;
    padding-bottom: 30px;
    font-family: 'Segoe UI', sans-serif;
}

.secureops-dashboard .content-header {
    padding: 25px 0 15px;
}

.secureops-dashboard h1,
.secureops-dashboard h2,
.secureops-dashboard h3,
.secureops-dashboard h4 {
    color: #f1f7fb;
}

.secureops-dashboard .dashboard-title {
    font-size: 27px;
    font-weight: 700;
    letter-spacing: 1px;
}

.secureops-dashboard .dashboard-subtitle {
    color: #7f96a9;
    font-size: 13px;
    margin-top: 7px;
}

.secureops-dashboard .breadcrumb {
    background: transparent;
}

.secureops-dashboard .breadcrumb a {
    color: #00e6a0;
}

.secureops-dashboard .breadcrumb-item.active {
    color: #8297a9;
}

/* Top line */

.secureops-dashboard .cyber-line {
    height: 2px;
    background: linear-gradient(90deg, #00e6a0, #00b8d4, transparent);
    margin-bottom: 25px;
}

/* Main statistic cards */

.secureops-dashboard .cyber-card {
    background: linear-gradient(145deg, #111e2d, #0b1420);
    border: 1px solid #1d3545;
    border-radius: 10px;
    min-height: 145px;
    margin-bottom: 20px;
    padding: 20px;
    position: relative;
    overflow: hidden;
    transition: all .25s ease;
    box-shadow: 0 5px 18px rgba(0,0,0,.22);
}

.secureops-dashboard .cyber-card:hover {
    transform: translateY(-5px);
    border-color: #00e6a0;
    box-shadow: 0 8px 25px rgba(0,230,160,.10);
}

.secureops-dashboard .cyber-card::after {
    content: "";
    position: absolute;
    width: 110px;
    height: 110px;
    right: -35px;
    top: -35px;
    border-radius: 50%;
    background: rgba(0,230,160,.045);
}

.secureops-dashboard .cyber-card .card-label {
    color: #8ca4b6;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 600;
}

.secureops-dashboard .cyber-card .card-number {
    color: #ffffff;
    font-size: 35px;
    font-weight: 700;
    margin-top: 12px;
    line-height: 1.2;
}

.secureops-dashboard .cyber-card .card-icon {
    position: absolute;
    right: 20px;
    bottom: 20px;
    font-size: 38px;
    opacity: .25;
}

.secureops-dashboard .cyber-card .card-bottom {
    color: #7791a3;
    font-size: 11px;
    margin-top: 8px;
}

/* Card accent colors */

.secureops-dashboard .accent-green {
    border-top: 3px solid #00e6a0;
}

.secureops-dashboard .accent-green .card-number,
.secureops-dashboard .accent-green .card-icon {
    color: #00e6a0;
}

.secureops-dashboard .accent-blue {
    border-top: 3px solid #00b8e6;
}

.secureops-dashboard .accent-blue .card-number,
.secureops-dashboard .accent-blue .card-icon {
    color: #00b8e6;
}

.secureops-dashboard .accent-red {
    border-top: 3px solid #ff496c;
}

.secureops-dashboard .accent-red .card-number,
.secureops-dashboard .accent-red .card-icon {
    color: #ff496c;
}

.secureops-dashboard .accent-orange {
    border-top: 3px solid #ffb547;
}

.secureops-dashboard .accent-orange .card-number,
.secureops-dashboard .accent-orange .card-icon {
    color: #ffb547;
}

/* Secondary information cards */

.secureops-dashboard .cyber-info {
    background: #101c29;
    border: 1px solid #20394a;
    border-radius: 9px;
    padding: 18px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    transition: .25s;
}

.secureops-dashboard .cyber-info:hover {
    border-color: #00e6a0;
    background: #132434;
}

.secureops-dashboard .cyber-info-icon {
    width: 52px;
    height: 52px;
    border-radius: 9px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 22px;
    margin-right: 16px;
    flex-shrink: 0;
}

.secureops-dashboard .location-icon {
    background: rgba(0,184,230,.12);
    color: #00b8e6;
}

.secureops-dashboard .tools-icon {
    background: rgba(0,230,160,.12);
    color: #00e6a0;
}

.secureops-dashboard .cyber-info-label {
    color: #8ca4b6;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: .8px;
}

.secureops-dashboard .cyber-info-number {
    font-size: 25px;
    font-weight: 700;
    color: #ffffff;
    margin: 3px 0;
}

.secureops-dashboard .cyber-info a {
    color: #00e6a0;
    font-size: 11px;
    text-decoration: none;
}

.secureops-dashboard .cyber-info a:hover {
    color: #ffffff;
}

/* Report table */

.secureops-dashboard .cyber-panel {
    background: #101b28;
    border: 1px solid #203747;
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 22px;
    box-shadow: 0 5px 18px rgba(0,0,0,.18);
}

.secureops-dashboard .cyber-panel-header {
    padding: 18px 20px;
    border-bottom: 1px solid #203747;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.secureops-dashboard .cyber-panel-title {
    font-size: 15px;
    font-weight: 700;
    color: #eaf4fa;
    letter-spacing: .5px;
}

.secureops-dashboard .cyber-panel-title i {
    color: #00e6a0;
    margin-right: 8px;
}

.secureops-dashboard .cyber-table {
    width: 100%;
    color: #c3d2df;
    margin: 0;
}

.secureops-dashboard .cyber-table thead th {
    background: #142333;
    color: #7e9bad;
    border: none;
    border-bottom: 1px solid #263e50;
    padding: 14px 12px;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: .7px;
    white-space: nowrap;
}

.secureops-dashboard .cyber-table tbody td {
    border-top: 1px solid #1c3040;
    padding: 14px 12px;
    vertical-align: middle;
    font-size: 12px;
}

.secureops-dashboard .cyber-table tbody tr {
    transition: .2s;
}

.secureops-dashboard .cyber-table tbody tr:hover {
    background: #172839;
}

.secureops-dashboard .report-id {
    color: #00e6a0;
    font-weight: 700;
}

.secureops-dashboard .report-name {
    color: #e7f1f7;
    font-weight: 600;
}

/* Status labels */

.secureops-dashboard .cyber-badge {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 4px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .4px;
    text-transform: uppercase;
}

.secureops-dashboard .badge-critical {
    background: rgba(255,73,108,.14);
    color: #ff617c;
    border: 1px solid rgba(255,73,108,.3);
}

.secureops-dashboard .badge-high {
    background: rgba(255,181,71,.13);
    color: #ffbd60;
    border: 1px solid rgba(255,181,71,.3);
}

.secureops-dashboard .badge-medium {
    background: rgba(0,184,230,.13);
    color: #41c9ed;
    border: 1px solid rgba(0,184,230,.3);
}

.secureops-dashboard .badge-low {
    background: rgba(0,230,160,.12);
    color: #00e6a0;
    border: 1px solid rgba(0,230,160,.25);
}

.secureops-dashboard .badge-pending {
    background: rgba(255,181,71,.13);
    color: #ffbd60;
}

.secureops-dashboard .badge-review {
    background: rgba(0,184,230,.13);
    color: #41c9ed;
}

.secureops-dashboard .badge-resolved {
    background: rgba(0,230,160,.12);
    color: #00e6a0;
}

.secureops-dashboard .badge-rejected {
    background: rgba(255,73,108,.14);
    color: #ff617c;
}

/* Buttons */

.secureops-dashboard .cyber-btn {
    background: rgba(0,230,160,.10);
    border: 1px solid rgba(0,230,160,.45);
    color: #00e6a0;
    border-radius: 5px;
    padding: 7px 12px;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    transition: .2s;
}

.secureops-dashboard .cyber-btn:hover {
    background: #00e6a0;
    color: #07111b;
}

.secureops-dashboard .empty-state {
    text-align: center;
    padding: 35px 15px;
    color: #71899b;
}

.secureops-dashboard .empty-state i {
    font-size: 32px;
    color: #00b8a0;
    display: block;
    margin-bottom: 12px;
}

/* Bottom security footer */

.secureops-dashboard .security-footer {
    border: 1px solid #203747;
    border-radius: 8px;
    background: #0e1a27;
    padding: 17px 20px;
    color: #8097a8;
    font-size: 12px;
}

.secureops-dashboard .security-footer i {
    color: #00e6a0;
    margin-right: 7px;
}

@media(max-width: 767px) {
    .secureops-dashboard .dashboard-title {
        font-size: 21px;
    }

    .secureops-dashboard .cyber-card {
        min-height: 130px;
        padding: 15px;
    }

    .secureops-dashboard .cyber-card .card-number {
        font-size: 29px;
    }

    .secureops-dashboard .cyber-card .card-icon {
        font-size: 28px;
    }

    .secureops-dashboard .cyber-panel-header {
        flex-wrap: wrap;
        gap: 12px;
    }
}
</style>


<div class="content-wrapper secureops-dashboard">

    <!-- Dashboard Header -->
    <div class="content-header">
        <div class="container-fluid">

            <div class="row align-items-center">

                <div class="col-md-8">
                    <h1 class="dashboard-title">
                        <i class="fas fa-shield-alt" style="color:#00e6a0;"></i>
                        SECUREOPS
                        <span style="color:#00b8e6;">CONTROL CENTER</span>
                    </h1>

                    <p class="dashboard-subtitle">
                        Cyber Security Management & Threat Monitoring Platform
                    </p>
                </div>

                <div class="col-md-4">
                    <ol class="breadcrumb float-md-right">
                        <li class="breadcrumb-item">
                            <a href="<?php echo site_url('admin'); ?>">Home</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Security Dashboard
                        </li>
                    </ol>
                </div>

            </div>

            <div class="cyber-line"></div>

        </div>
    </div>


    <section class="content">
        <div class="container-fluid">

            <!-- Main Statistics -->
            <div class="row">

                <div class="col-xl-3 col-md-6 col-6">
                    <div class="cyber-card accent-green">

                        <div class="card-label">Total Security Reports</div>

                        <div class="card-number">
                            <?php echo isset($total_reports) ? (int)$total_reports : 0; ?>
                        </div>

                        <div class="card-bottom">
                            <i class="fas fa-database"></i>
                            Registered reports
                        </div>

                        <i class="fas fa-file-shield card-icon"></i>

                    </div>
                </div>


                <div class="col-xl-3 col-md-6 col-6">
                    <div class="cyber-card accent-orange">

                        <div class="card-label">Pending Reports</div>

                        <div class="card-number">
                            <?php echo isset($pending_reports) ? (int)$pending_reports : 0; ?>
                        </div>

                        <div class="card-bottom">
                            <i class="fas fa-clock"></i>
                            Awaiting investigation
                        </div>

                        <i class="fas fa-hourglass-half card-icon"></i>

                    </div>
                </div>


                <div class="col-xl-3 col-md-6 col-6">
                    <div class="cyber-card accent-red">

                        <div class="card-label">High / Critical Threats</div>

                        <div class="card-number">
                            <?php echo isset($critical_threats) ? (int)$critical_threats : 0; ?>
                        </div>

                        <div class="card-bottom">
                            <i class="fas fa-exclamation-triangle"></i>
                            Threat priority
                        </div>

                        <i class="fas fa-radiation card-icon"></i>

                    </div>
                </div>


                <div class="col-xl-3 col-md-6 col-6">
                    <div class="cyber-card accent-blue">

                        <div class="card-label">Resolved Reports</div>

                        <div class="card-number">
                            <?php echo isset($resolved_reports) ? (int)$resolved_reports : 0; ?>
                        </div>

                        <div class="card-bottom">
                            <i class="fas fa-check-circle"></i>
                            Successfully resolved
                        </div>

                        <i class="fas fa-shield-alt card-icon"></i>

                    </div>
                </div>

            </div>


            <!-- Secondary Statistics -->
            <div class="row">

                <div class="col-md-6">

                    <div class="cyber-info">

                        <div class="cyber-info-icon location-icon">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>

                        <div>
                            <div class="cyber-info-label">
                                Threat Locations
                            </div>

                            <div class="cyber-info-number">
                                <?php echo isset($total_locations) ? (int)$total_locations : 0; ?>
                            </div>

                            <a href="<?php echo site_url('admin/threat_locations'); ?>">
                                MANAGE LOCATIONS
                                <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>

                    </div>

                </div>


                <div class="col-md-6">

                    <div class="cyber-info">

                        <div class="cyber-info-icon tools-icon">
                            <i class="fas fa-toolbox"></i>
                        </div>

                        <div>
                            <div class="cyber-info-label">
                                Security Tools
                            </div>

                            <div class="cyber-info-number">
                                <?php echo isset($total_tools) ? (int)$total_tools : 0; ?>
                            </div>

                            <a href="<?php echo site_url('admin/Security_Tools'); ?>">
                                MANAGE SECURITY TOOLS
                                <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>

                    </div>

                </div>

            </div>


            <!-- Recent Security Reports -->
            <div class="row">

                <div class="col-12">

                    <div class="cyber-panel">

                        <div class="cyber-panel-header">

                            <div class="cyber-panel-title">
                                <i class="fas fa-crosshairs"></i>
                                SECURITY REPORT OVERVIEW
                            </div>

                            <a href="<?php echo site_url('admin/Security_Reports'); ?>"
                               class="cyber-btn">
                                VIEW ALL REPORTS
                                <i class="fas fa-arrow-right ml-1"></i>
                            </a>

                        </div>


                        <div class="table-responsive">

                            <table class="cyber-table">

                                <thead>
                                    <tr>
                                        <th>Report ID</th>
                                        <th>Report Title</th>
                                        <th>Threat Type</th>
                                        <th>Severity</th>
                                        <th>Status</th>
                                        <th>Reported By</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>


                                <tbody>

                                <?php if (!empty($recent_reports)): ?>

                                    <?php foreach ($recent_reports as $report): ?>

                                        <?php
                                        $severity = strtolower(trim($report->severity));
                                        $status = strtolower(trim($report->status));

                                        $severity_class = 'badge-low';

                                        if ($severity == 'critical') {
                                            $severity_class = 'badge-critical';
                                        } elseif ($severity == 'high') {
                                            $severity_class = 'badge-high';
                                        } elseif ($severity == 'medium') {
                                            $severity_class = 'badge-medium';
                                        }

                                        $status_class = 'badge-pending';

                                        if ($status == 'resolved') {
                                            $status_class = 'badge-resolved';
                                        } elseif ($status == 'rejected') {
                                            $status_class = 'badge-rejected';
                                        } elseif ($status == 'under review') {
                                            $status_class = 'badge-review';
                                        }
                                        ?>

                                        <tr>

                                            <td class="report-id">
                                                #<?php echo (int)$report->id; ?>
                                            </td>

                                            <td class="report-name">
                                                <?php echo html_escape($report->report_title); ?>
                                            </td>

                                            <td>
                                                <?php echo html_escape($report->threat_type); ?>
                                            </td>

                                            <td>
                                                <span class="cyber-badge <?php echo $severity_class; ?>">
                                                    <?php echo html_escape($report->severity); ?>
                                                </span>
                                            </td>

                                            <td>
                                                <span class="cyber-badge <?php echo $status_class; ?>">
                                                    <?php echo html_escape($report->status); ?>
                                                </span>
                                            </td>

                                            <td>
                                                <?php echo html_escape($report->reported_by); ?>
                                            </td>

                                            <td>
                                                <?php echo html_escape($report->date); ?>
                                            </td>

                                            <td>
                                                <a href="<?php echo site_url('admin/view_report/'.$report->id); ?>"
                                                   class="cyber-btn">
                                                    <i class="fas fa-eye"></i>
                                                    VIEW
                                                </a>
                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="8">
                                            <div class="empty-state">
                                                <i class="fas fa-shield-alt"></i>
                                                No security reports found.
                                            </div>
                                        </td>
                                    </tr>

                                <?php endif; ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>


            <!-- Footer -->
            <div class="security-footer">
                <i class="fas fa-lock"></i>
                SECUREOPS SECURITY MANAGEMENT SYSTEM

                <span class="float-right">
                    <i class="fas fa-shield-alt"></i>
                    ADMIN CONTROL PANEL
                </span>
            </div>

        </div>
    </section>

</div>
