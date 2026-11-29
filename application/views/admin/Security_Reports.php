
<div class="content-wrapper">

    <div class="container-fluid">

        <div class="card mt-4">

            <div class="card-header">
                <h2>Security Reports</h2>
            </div>

            <div class="card-body">

                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success">
                        <?php echo $this->session->flashdata('success'); ?>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?php echo $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <table id="example"
                       class="table table-striped table-bordered table-hover">

                    <thead>
                        <tr>
                            <th>#</th>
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

                    <?php $i = 1; ?>

                    <?php if (!empty($Security_Reports)): ?>

                        <?php foreach ($Security_Reports as $row): ?>

                            <tr>
                                <td><?php echo $i++; ?></td>

                                <td>
                                    <?php echo html_escape($row->report_title); ?>
                                </td>

                                <td>
                                    <?php echo html_escape($row->threat_type); ?>
                                </td>

                                <td>
                                    <?php echo html_escape($row->severity); ?>
                                </td>

                                <td>
                                    <?php echo html_escape($row->status); ?>
                                </td>

                                <td>
                                    <?php echo html_escape($row->reported_by); ?>
                                </td>

                                <td>
                                    <?php echo html_escape($row->date); ?>
                                </td>

                                <td>
                                    <a href="<?php echo site_url('admin/view_report/'.$row->id); ?>"
   class="btn btn-info btn-sm">
    View
</a>

<a href="<?php echo site_url('admin/edit_report/'.$row->id); ?>"
   class="btn btn-primary btn-sm">
    Edit
</a>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>

                </table>

                <div class="mt-3">
                    <p class="text-muted">
                        Showing <?php echo count($Security_Reports ?? array()); ?> entries
                    </p>
                </div>

            </div>

        </div>

    </div>

</div>
