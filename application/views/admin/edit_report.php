
<div class="content-wrapper">
    <div class="container-fluid">
        <div class="card mt-4">

            <div class="card-header">
                <h2>Edit Security Report</h2>
            </div>

            <div class="card-body">

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?php echo $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <form method="post"
                      action="<?php echo site_url('security_reports/edit/'.$report->id); ?>">

                    <div class="form-group mb-3">
                        <label>Report Title</label>
                        <input type="text"
                               name="report_title"
                               class="form-control"
                               value="<?php echo html_escape($report->report_title); ?>"
                               required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Threat Type</label>
                        <input type="text"
                               name="threat_type"
                               class="form-control"
                               value="<?php echo html_escape($report->threat_type); ?>"
                               required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Severity</label>
                        <select name="severity" class="form-control" required>
                            <option value="Low" <?php echo $report->severity == 'Low' ? 'selected' : ''; ?>>Low</option>
                            <option value="Medium" <?php echo $report->severity == 'Medium' ? 'selected' : ''; ?>>Medium</option>
                            <option value="High" <?php echo $report->severity == 'High' ? 'selected' : ''; ?>>High</option>
                            <option value="Critical" <?php echo $report->severity == 'Critical' ? 'selected' : ''; ?>>Critical</option>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label>Description</label>
                        <textarea name="description"
                                  class="form-control"
                                  rows="5"
                                  required><?php echo html_escape($report->description); ?></textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label>Report Status</label>
                        <select name="status" class="form-control" required>
                            <option value="pending" <?php echo $report->status == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="under review" <?php echo $report->status == 'under review' ? 'selected' : ''; ?>>Under Review</option>
                            <option value="resolved" <?php echo $report->status == 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                            <option value="rejected" <?php echo $report->status == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success">
                        Update Report
                    </button>

                    <a href="<?php echo site_url('security_reports'); ?>"
                       class="btn btn-secondary">
                        Cancel
                    </a>

                </form>

            </div>
        </div>
    </div>
</div>
