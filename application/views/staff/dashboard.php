<div class="container-lg py-5">

    <h3 class="fw-bold mb-1">Staff Dashboard</h3>
    <p class="text-muted">Overview of the giftshop</p>

    <!-- Stat Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body">
                    <h6 class="text-muted">Total Products</h6>
                    <h2 class="fw-bold"><?php echo (int) $total['all']; ?></h2>
                    <small class="text-muted"><?php echo (int) $total['active']; ?> active</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body">
                    <h6 class="text-muted">Low Stock</h6>
                    <h2 class="fw-bold text-warning"><?php echo (int) $total['low']; ?></h2>
                    <small class="text-muted"><?php echo (int) $total['out']; ?> out of stock</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body">
                    <h6 class="text-muted">Pending Reservations</h6>
                    <h2 class="fw-bold text-danger"><?php echo (int) $pending; ?></h2>
                    <small class="text-muted">awaiting receipt</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body">
                    <h6 class="text-muted">Completed</h6>
                    <h2 class="fw-bold text-success"><?php echo (int) $completed; ?></h2>
                    <small class="text-muted">fulfilled</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Manage links -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <a href="<?php echo site_url('staff/inventory'); ?>" class="text-decoration-none">
                <div class="card border-0 shadow-sm">
                    <div class="card-body d-flex align-items-center gap-3">
                        <i class="bi bi-box-seam fs-1 text-danger"></i>
                        <div><h5 class="mb-0">Manage Inventory</h5><small class="text-muted">Add, edit and organize products</small></div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="<?php echo site_url('staff/reservations'); ?>" class="text-decoration-none">
                <div class="card border-0 shadow-sm">
                    <div class="card-body d-flex align-items-center gap-3">
                        <i class="bi bi-clipboard-check fs-1 text-danger"></i>
                        <div><h5 class="mb-0">Reservations</h5><small class="text-muted">Manage reservation statuses</small></div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="<?php echo site_url('staff/reports'); ?>" class="text-decoration-none">
                <div class="card border-0 shadow-sm">
                    <div class="card-body d-flex align-items-center gap-3">
                        <i class="bi bi-bar-chart fs-1 text-danger"></i>
                        <div><h5 class="mb-0">Reports</h5><small class="text-muted">Sales and stock analytics</small></div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Recent Reservations -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Recent Reservations</h5>
            <a href="<?php echo site_url('staff/reservations'); ?>" class="btn btn-sm btn-outline-danger">View All</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr><th>Code</th><th>Customer</th><th>Date</th><th>Total</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    <?php if (empty($recent)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">No reservations yet.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($recent as $row): ?>
                        <tr>
                            <td><b><?php echo html_escape($row['reservation_code']); ?></b></td>
                            <td><?php echo html_escape($row['full_name']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                            <td>₱<?php echo number_format((float) $row['total_amount'], 2); ?></td>
                            <td><span class="badge bg-warning text-dark"><?php echo ucfirst(html_escape($row['status'])); ?></span></td>
                            <td class="text-end">
                                <a href="<?php echo site_url('staff/reservation/' . (int) $row['id']); ?>" class="btn btn-sm btn-outline-danger">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Announcements &amp; Updates</h5>
            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#addAnnouncementModal">
                Add Announcement
            </button>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Badge</th>
                        <th>Details</th>
                        <th class="text-end"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($announcements)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">No announcements yet.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($announcements as $ann): ?>
                        <tr>
                            <td><?php echo ucfirst($ann['type']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($ann['event_date'])); ?></td>
                            <td>
                                <span class="badge rounded-pill" style="background: <?php echo $ann['badge_color'] === 'gold' ? '#d4af37' : '#6d1223'; ?>; color: #fff;">
                                    <?php echo html_escape($ann['badge_text']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ( ! empty($ann['title'])): ?>
                                    <b><?php echo html_escape($ann['title']); ?></b><br>
                                <?php endif; ?>
                                <small class="text-muted"><?php echo html_escape($ann['description']); ?></small>
                            </td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#editAnn<?php echo (int) $ann['id']; ?>">Edit</button>
                                <form action="<?php echo site_url('StaffController/delete_announcement/' . (int) $ann['id']); ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this?');">
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php foreach ($announcements as $ann): ?>
    <div class="modal fade" id="editAnn<?php echo (int) $ann['id']; ?>" tabindex="-1">
        <div class="modal-dialog">
            <form action="<?php echo site_url('StaffController/update_announcement/' . (int) $ann['id']); ?>" method="post" enctype="multipart/form-data" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Announcement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-select">
                        <option value="featured" <?php echo $ann['type'] === 'featured' ? 'selected' : ''; ?>>Featured</option>
                        <option value="update" <?php echo $ann['type'] === 'update' ? 'selected' : ''; ?>>Update</option>
                    </select>

                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label">Badge</label>
                            <input type="text" name="badge_text" class="form-control" value="<?php echo html_escape($ann['badge_text']); ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Color</label>
                            <select name="badge_color" class="form-select">
                                <option value="gold" <?php echo $ann['badge_color'] === 'gold' ? 'selected' : ''; ?>>Gold</option>
                                <option value="maroon" <?php echo $ann['badge_color'] === 'maroon' ? 'selected' : ''; ?>>Maroon</option>
                            </select>
                        </div>
                    </div>

                    <label class="form-label">Date</label>
                    <input type="date" name="event_date" class="form-control" value="<?php echo html_escape($ann['event_date']); ?>" required>

                    <label class="form-label">Title (Featured only)</label>
                    <input type="text" name="title" class="form-control" value="<?php echo html_escape($ann['title']); ?>">

                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3" required><?php echo html_escape($ann['description']); ?></textarea>

                    <label class="form-label">Image (optional)</label>
                    <input type="file" name="product_image" class="form-control" accept="image/*">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Save</button>
                </div>
            </form>
        </div>
    </div>
    <?php endforeach; ?>

    <div class="modal fade" id="addAnnouncementModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="<?php echo site_url('StaffController/add_announcement'); ?>" method="post" enctype="multipart/form-data" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Add Announcement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-select">
                        <option value="featured">Featured</option>
                        <option value="update" selected>Update</option>
                    </select>

                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label">Badge</label>
                            <input type="text" name="badge_text" class="form-control" placeholder="NEW, Restock" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Color</label>
                            <select name="badge_color" class="form-select">
                                <option value="gold">Gold</option>
                                <option value="maroon">Maroon</option>
                            </select>
                        </div>
                    </div>

                    <label class="form-label">Date</label>
                    <input type="date" name="event_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>

                    <label class="form-label">Title (Featured only)</label>
                    <input type="text" name="title" class="form-control">

                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3" required></textarea>

                    <label class="form-label">Image (optional)</label>
                    <input type="file" name="product_image" class="form-control" accept="image/*">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Add</button>
                </div>
            </form>
        </div>
    </div>

</div>