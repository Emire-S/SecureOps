


<div class="content-wrapper">

    <div class="container-fluid">

        <div class="card mt-4">

            <div class="card-header">
                <h2>Manage Threat Locations</h2>
            </div>

            <div class="card-body">

                <button type="button"
                        class="btn btn-info btn-sm mb-3"
                        data-toggle="modal"
                        data-target="#myModal">

                    <i class="fas fa-plus"></i>
                    Add New Threat Location

                </button>
                
                <table id="example" class="table table-striped table-bordered table-hover">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Location Name</th>
                            <th>Country Code</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($threat_locations)): ?>

                            <?php $i = 1; ?>

                            <?php foreach ($threat_locations as $row): ?>

                                <tr>

                                    <td>
                                        <?php echo $i++; ?>
                                    </td>

                                    <td>
                                        <?php echo html_escape($row->name); ?>
                                    </td>

                                    <td>
                                        <?php echo html_escape($row->country_code); ?>
                                    </td>

                                    <td>

                                        <?php if ($row->status == 1): ?>

                                            <span class="badge badge-success">
                                                Active
                                            </span>

                                        <?php else: ?>

                                            <span class="badge badge-danger">
                                                Inactive
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <td>
<a href="<?php echo base_url('admin/edit_location/'.$row->id); ?>"
   class="btn btn-primary btn-sm">

    <i class="fas fa-edit"></i>
    Edit

</a>

                                         

                                        <a href="<?php echo base_url('admin/delete_threat_location/'.$row->id); ?>"
   class="btn btn-danger btn-sm"
   onclick="return confirm('Are you sure you want to delete this location?')">

    <i class="fas fa-trash"></i>
    Delete

</a>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" class="text-center">
                                    No threat locations found.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

                <div class="mt-3">

                    <p class="text-muted">
                        Showing <?php echo count($threat_locations ?? []); ?> entries
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- Add New Threat Location Modal -->

<div class="modal fade" id="myModal" role="dialog">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h4 class="modal-title">
                    Add New Threat Location
                </h4>

                <button type="button"
                        class="close"
                        data-dismiss="modal">

                    &times;

                </button>

            </div>

            <div class="modal-body">

                <form method="post"
                      action="<?php echo base_url('admin/threat_locations/insert'); ?>"
                      class="database_operation_from"
                      data-url="<?php echo base_url('admin/threat_locations/insert'); ?>">

                    <div class="form-group">

                        <label>Location Name</label>

                        <input type="text"
                               name="name"
                               required
                               class="form-control"
                               placeholder="Enter Location Name">

                    </div>

                    <div class="form-group">

                        <label>Country Code</label>

                        <input type="text"
                               name="country_code"
                               required
                               class="form-control"
                               placeholder="Enter Country Code (e.g., US, DE, TR)">

                    </div>

                    <div class="form-group">

                        <label>Status</label>

                        <select name="status" class="form-control">

                            <option value="1">Active</option>
                            <option value="0">Inactive</option>

                        </select>

                    </div>

                    <div class="form-group mt-3">

                        <button type="submit" class="btn btn-info">
                            Add Threat Location
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>
