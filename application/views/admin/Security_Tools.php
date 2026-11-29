
<div class="content-wrapper">
    <div class="container-fluid">
        <div class="card mt-4">

            <div class="card-header">
                <h2>Manage Security Tools</h2>
            </div>

            <div class="card-body">

                <button type="button"
                        class="btn btn-info btn-sm mb-3"
                        data-toggle="modal"
                        data-target="#myModal">
                    <i class="fas fa-plus"></i>
                    Add New Security Tool
                </button>

                
<table id="example" class="table table-striped table-bordered table-hover">

    <thead>
        <tr>
            <th>#</th>
            <th>Tool Name</th>
            <th>Category</th>
            <th>Description</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

        <?php if (!empty($security_tools)): ?>

            <?php $i = 1; ?>

            <?php foreach ($security_tools as $row): ?>

                <tr>

                    <td><?php echo $i++; ?></td>

                    <td><?php echo html_escape($row->tool_Name); ?></td>

                    <td><?php echo html_escape($row->category); ?></td>

                    <td><?php echo html_escape($row->description); ?></td>

                    <td>
                        <?php if ($row->status == 1): ?>
                            <span class="badge badge-success">Active</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Inactive</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <a href="<?php echo base_url('admin/edit_security_tool/'.$row->id); ?>"
                           class="btn btn-primary btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>

                        <a href="<?php echo base_url('admin/delete_security_tool/'.$row->id); ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Are you sure you want to delete this security tool?')">
                            <i class="fas fa-trash"></i> Delete
                        </a>
                    </td>

                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

    </tbody>

</table>


                <div class="mt-3">
                    <p class="text-muted">
                        Showing <?php echo count($security_tools ?? []); ?> entries
                    </p>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Add New Security Tool Modal -->

<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">Add New Security Tool</h4>

                <button type="button" class="close" data-dismiss="modal">
                    &times;
                </button>
            </div>

            <div class="modal-body">

                <form method="post"
                      action="<?php echo base_url('admin/Security_Tools/insert'); ?>"
                      class="database_operation_from"
                      data-url="<?php echo base_url('admin/Security_Tools/insert'); ?>">

                    <div class="form-group">
                        <label>Security Tool</label>
                        <input type="text"
                               name="tool_name"
                               required
                               class="form-control"
                               placeholder="Enter Security Tool Name">
                    </div>

                    <div class="form-group">
                        <label>Category</label>
                        <input type="text"
                               name="category"
                               required
                               class="form-control"
                               placeholder="Enter Category">
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <input type="text"
                               name="description"
                               required
                               class="form-control"
                               placeholder="Enter Description">
                    </div>
            

                 <div class="form-group mt-3">
                        <button type="submit" class="btn btn-info">
                            Add Security Tool
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
