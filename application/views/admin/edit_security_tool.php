
<div class="content-wrapper">

    <div class="container-fluid">

        <div class="card mt-4">

            <div class="card-header">
                <h2>Edit Security Tool</h2>
            </div>

            <div class="card-body">

                <form method="post"
                      action="<?php echo base_url('admin/edit_security_tool/'.$tool->id); ?>">

                    <!-- Security Tool Name -->
                    <div class="form-group">

                        <label>Security Tool</label>

                        <input type="text"
                               name="tool_name"
                               class="form-control"
                               value="<?php echo html_escape($tool->tool_Name); ?>"
                               placeholder="Enter Security Tool Name"
                               required>

                    </div>

                    <!-- Category -->
                    <div class="form-group">

                        <label>Category</label>

                        <input type="text"
                               name="category"
                               class="form-control"
                               value="<?php echo html_escape($tool->category); ?>"
                               placeholder="Enter Category"
                               required>

                    </div>

                    <!-- Description -->
                    <div class="form-group">

                        <label>Description</label>

                        <textarea name="description"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Enter Description"
                                  required><?php echo html_escape($tool->description); ?></textarea>

                    </div>

                    <!-- Status -->
                    <div class="form-group">

                        <label>Status</label>

                        <select name="status" class="form-control">

                            <option value="1"
                                <?php echo ($tool->status == 1) ? 'selected' : ''; ?>>
                                Active
                            </option>

                            <option value="0"
                                <?php echo ($tool->status == 0) ? 'selected' : ''; ?>>
                                Inactive
                            </option>

                        </select>

                    </div>

                    <!-- Buttons -->
                    <div class="form-group mt-4">

                        <button type="submit" class="btn btn-info">
                            <i class="fas fa-save"></i>
                            Update Security Tool
                        </button>

                        <a href="<?php echo base_url('admin/Security_Tools'); ?>"
                           class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i>
                            Back
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>
