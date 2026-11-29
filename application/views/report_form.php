
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SecureOps | Submit Security Report</title>

    <link rel="stylesheet"
          href="<?php echo base_url('assets/frontend/css/bootstrap.css'); ?>">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            background:
                radial-gradient(circle at 15% 15%, rgba(0,230,160,.08), transparent 35%),
                radial-gradient(circle at 85% 85%, rgba(0,184,230,.08), transparent 35%),
                #070d16;
            color: #eaf4f7;
            padding: 35px 15px;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(0,230,160,.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0,230,160,.025) 1px, transparent 1px);
            background-size: 45px 45px;
            pointer-events: none;
        }

        .page-wrapper {
            position: relative;
            z-index: 1;
            max-width: 850px;
            margin: 0 auto;
        }

        /* BRAND */

        .brand-area {
            text-align: center;
            margin-bottom: 30px;
        }

        .brand-icon {
            width: 72px;
            height: 72px;
            margin: 0 auto 12px;
            border: 1px solid rgba(0,230,160,.5);
            border-radius: 19px;
            background: rgba(0,230,160,.07);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 25px rgba(0,230,160,.12);
        }

        .brand-icon svg {
            width: 39px;
            height: 39px;
            fill: none;
            stroke: #00e6a0;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .brand-name {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: 2px;
            color: #fff;
            margin: 0;
        }

        .brand-name span {
            color: #00e6a0;
        }

        .brand-subtitle {
            color: #71899c;
            font-size: 10px;
            letter-spacing: 3px;
            margin-top: 7px;
        }

        /* MAIN CARD */

        .report-card {
            background: linear-gradient(145deg, #111e2c, #0b1420);
            border: 1px solid #234052;
            border-radius: 13px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,.4);
        }

        .card-top-line {
            height: 3px;
            background: linear-gradient(90deg, transparent, #00e6a0, #00b8e6, transparent);
        }

        .report-header {
            padding: 27px 32px;
            border-bottom: 1px solid #203747;
        }

        .report-header h2 {
            color: #f4f9fc;
            font-size: 23px;
            font-weight: 700;
            margin: 0 0 8px;
        }

        .report-header p {
            color: #8198a8;
            font-size: 13px;
            margin: 0;
        }

        .security-badge {
            display: inline-block;
            margin-top: 15px;
            padding: 7px 11px;
            background: rgba(0,230,160,.06);
            border: 1px solid rgba(0,230,160,.2);
            border-radius: 5px;
            color: #00e6a0;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .report-body {
            padding: 30px 32px;
        }

        /* ALERTS */

        .alert {
            border-radius: 6px;
            font-size: 13px;
            padding: 13px 15px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: rgba(0,230,160,.09);
            border: 1px solid rgba(0,230,160,.3);
            color: #00e6a0;
        }

        .alert-danger {
            background: rgba(255,70,90,.09);
            border: 1px solid rgba(255,70,90,.3);
            color: #ff8996;
        }

        /* FORM */

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            color: #b5c7d2;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 9px;
        }

        .form-control {
            width: 100%;
            min-height: 47px;
            background: #09131e;
            border: 1px solid #294253;
            border-radius: 6px;
            color: #eaf4f7;
            font-size: 13px;
            padding: 11px 14px;
            box-shadow: none;
            transition: .25s;
        }

        .form-control:focus {
            background: #0b1925;
            border-color: #00e6a0;
            color: #fff;
            outline: none;
            box-shadow: 0 0 0 3px rgba(0,230,160,.08);
        }

        .form-control::placeholder {
            color: #526a7b;
        }

        select.form-control {
            color: #c4d2df;
        }

        select.form-control option {
            background: #101e2b;
            color: #fff;
        }

        textarea.form-control {
            min-height: 140px;
            resize: vertical;
        }

        .form-hint {
            color: #60798a;
            font-size: 10px;
            margin-top: 7px;
        }

        /* SECTION TITLE */

        .section-title {
            color: #00e6a0;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin: 5px 0 20px;
            padding-bottom: 11px;
            border-bottom: 1px solid #203747;
        }

        /* SUBMIT BUTTON */

        .submit-button {
            width: 100%;
            height: 52px;
            margin-top: 7px;
            background: linear-gradient(90deg, #00bd83, #00e6a0);
            border: none;
            border-radius: 6px;
            color: #06140f;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.5px;
            cursor: pointer;
            transition: .25s;
        }

        .submit-button:hover {
            background: linear-gradient(90deg, #00e6a0, #49ffc3);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,230,160,.2);
        }

        /* FOOTER */

        .report-footer {
            padding: 17px 25px;
            border-top: 1px solid #203747;
            text-align: center;
            color: #60798a;
            font-size: 10px;
            letter-spacing: 1px;
        }

        .report-footer span {
            color: #00e6a0;
        }

        @media(max-width: 600px) {
            body {
                padding: 20px 12px;
            }

            .report-header,
            .report-body {
                padding: 23px 19px;
            }

            .brand-name {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

<div class="page-wrapper">

    <!-- BRAND -->
    <div class="brand-area">

        <div class="brand-icon">
            <svg viewBox="0 0 24 24">
                <path d="M12 2L20 5V11C20 16.5 16.5 20 12 22C7.5 20 4 16.5 4 11V5L12 2Z"/>
                <path d="M9 12L11 14L15.5 9.5"/>
            </svg>
        </div>

        <h1 class="brand-name">
            Secure<span>Ops</span>
        </h1>

        <div class="brand-subtitle">
            CYBER SECURITY MANAGEMENT
        </div>

    </div>


    <!-- REPORT CARD -->
    <div class="report-card">

        <div class="card-top-line"></div>

        <div class="report-header">

            <h2>Submit Security Report</h2>

            <p>
                Help us identify and report potential cybersecurity threats.
            </p>

            <div class="security-badge">
                &#128274; SECURITY REPORTING PORTAL
            </div>

        </div>


        <div class="report-body">

            <!-- SUCCESS MESSAGE -->
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success">
                    &#10003;
                    <?php echo $this->session->flashdata('success'); ?>
                </div>
            <?php endif; ?>


            <!-- ERROR MESSAGE -->
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger">
                    &#9888;
                    <?php echo $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>


            <!-- VALIDATION ERRORS -->
            <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>


            <form method="post"
                  action="<?php echo site_url('reports/submit'); ?>">

                <div class="section-title">
                    REPORTER INFORMATION
                </div>

                <!-- NAME -->
                <div class="form-group">

                    <label>FULL NAME</label>

                    <input type="text"
                           name="reported_by"
                           class="form-control"
                           placeholder="Enter your full name"
                           value="<?php echo html_escape(set_value('reported_by')); ?>"
                           required>

                </div>


                <!-- EMAIL -->
                <div class="form-group">

                    <label>EMAIL ADDRESS</label>

                    <input type="email"
                           name="reporter_email"
                           class="form-control"
                           placeholder="Enter your email address"
                           value="<?php echo html_escape(set_value('reporter_email')); ?>"
                           required>

                </div>


                <div class="section-title" style="margin-top:30px;">
                    THREAT INFORMATION
                </div>


                <!-- TITLE -->
                <div class="form-group">

                    <label>REPORT TITLE</label>

                    <input type="text"
                           name="report_title"
                           class="form-control"
                           placeholder="Briefly describe the security issue"
                           value="<?php echo html_escape(set_value('report_title')); ?>"
                           required>

                </div>


                <!-- THREAT TYPE -->
                <div class="form-group">

                    <label>THREAT TYPE</label>

                    <select name="threat_type"
                            class="form-control"
                            required>

                        <option value="">Select Threat Type</option>

                        <?php
                        $threat_types = array(
                            'Malware',
                            'Phishing',
                            'DDoS',
                            'SQL Injection',
                            'Unauthorized Access',
                            'Other'
                        );

                        foreach ($threat_types as $type):
                        ?>

                            <option value="<?php echo html_escape($type); ?>"
                                <?php echo set_select('threat_type', $type); ?>>
                                <?php echo html_escape($type); ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- SEVERITY -->
                <div class="form-group">

                    <label>SEVERITY LEVEL</label>

                    <select name="severity"
                            class="form-control"
                            required>

                        <option value="">Select Severity</option>

                        <?php
                        $severities = array(
                            'Low',
                            'Medium',
                            'High',
                            'Critical'
                        );

                        foreach ($severities as $level):
                        ?>

                            <option value="<?php echo html_escape($level); ?>"
                                <?php echo set_select('severity', $level); ?>>
                                <?php echo html_escape($level); ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                    <div class="form-hint">
                        Select the severity level that best describes the threat.
                    </div>

                </div>


                <!-- DESCRIPTION -->
                <div class="form-group">

                    <label>THREAT DESCRIPTION</label>

                    <textarea name="description"
                              class="form-control"
                              rows="6"
                              placeholder="Describe the security threat, affected systems, suspicious activity and any other relevant details..."
                              required><?php echo html_escape(set_value('description')); ?></textarea>

                    <div class="form-hint">
                        Please provide as much relevant information as possible.
                    </div>

                </div>


                <!-- SUBMIT -->
                <button type="submit" class="submit-button">
                    &#128274; &nbsp; SUBMIT SECURITY REPORT
                </button>

            </form>

        </div>


        <div class="report-footer">
            SECUREOPS &copy; <?php echo date('Y'); ?>
            <br>
            <span>CYBER SECURITY REPORTING CENTER</span>
        </div>

    </div>

</div>

</body>
</html>
