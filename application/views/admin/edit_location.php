
<div class="content-wrapper">

    <div class="container-fluid">

        <div class="card mt-4">

            <div class="card-header">
                <h2>Edit Threat Location</h2>
            </div>

            <div class="card-body">

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?php echo $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <form method="post"
                      action="<?php echo base_url('admin/edit_location/'.$location->id); ?>">

                    <div class="form-group">

                        <label>Location Name</label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               value="<?php echo html_escape($location->name); ?>"
                               required>

                    </div>

                    <div class="form-group">

                        <label>Country Code</label>

                        <input type="text"
                               name="country_code"
                               class="form-control"
                               value="<?php echo html_escape($location->country_code); ?>"
                               required>

                    </div>

                    <div class="form-group">

                        <label>Status</label>

                        <select name="status" class="form-control">

                            <option value="1"
                                <?php echo $location->status == 1 ? 'selected' : ''; ?>>
                                Active
                            </option>

                            <option value="0"
                                <?php echo $location->status == 0 ? 'selected' : ''; ?>>
                                Inactive
                            </option>

                        </select>

                    </div>

                    <button type="submit" class="btn btn-info">
                        Update Location
                    </button>

                    <a href="<?php echo base_url('admin/threat_locations'); ?>"
                       class="btn btn-secondary">
                        Cancel
                    </a>

                </form>

            </div>

        </div>

    </div>

</div>
