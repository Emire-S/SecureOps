
<div class="content-wrapper">

    <div class="container-fluid">

        <div class="card mt-4">

            <div class="card-header">
                <h2>View Security Report</h2>
            </div>

            <div class="card-body">

                <table class="table table-bordered">

                    <tr>
                        <th>Report ID</th>
                        <td><?php echo html_escape($report->id); ?></td>
                    </tr>

                    <tr>
                        <th>Report Title</th>
                        <td><?php echo html_escape($report->report_title); ?></td>
                    </tr>

                    <tr>
                        <th>Threat Type</th>
                        <td><?php echo html_escape($report->threat_type); ?></td>
                    </tr>

                    <tr>
                        <th>Severity</th>
                        <td><?php echo html_escape($report->severity); ?></td>
                    </tr>

                    <tr>
                        <th>Description</th>
                        <td><?php echo nl2br(html_escape($report->description)); ?></td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td><?php echo html_escape($report->status); ?></td>
                    </tr>

                    <tr>
                        <th>Reported By</th>
                        <td><?php echo html_escape($report->reported_by); ?></td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td><?php echo html_escape($report->reporter_email); ?></td>
                    </tr>

                    <tr>
                        <th>Date</th>
                        <td><?php echo html_escape($report->date); ?></td>
                    </tr>

                </table>

                <a href="<?php echo site_url('security_reports'); ?>"
                   class="btn btn-secondary">
                    Back
                </a>

                <a href="<?php echo site_url('security_reports/edit/'.$report->id); ?>"
                   class="btn btn-primary">
                    Edit Report
                </a>

            </div>

        </div>

    </div>

</div>
