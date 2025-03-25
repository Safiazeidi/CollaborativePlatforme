<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="mb-0"><i class="fas fa-project-diagram me-2"></i>Project Management</h2>
                    <a href="index.php?page=dashboard" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="index.php?page=admin_projects" method="get" class="row g-3">
                    <input type="hidden" name="page" value="admin_projects">
                    <div class="col-md-8">
                        <div class="input-group">
                            <input type="text" class="form-control" name="search" placeholder="Search by project title or description..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search me-1"></i> Search
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <?php if (isset($_GET['search']) && !empty($_GET['search'])): ?>
                            <a href="index.php?page=admin_projects" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i> Clear Search
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Projects List</h5>
            </div>
            <div class="card-body">
                <?php if (count($projects) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Owner</th>
                                    <th>Dates</th>
                                    <th>Status</th>
                                    <th>Progress</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($projects as $project): ?>
                                    <tr>
                                        <td><?= $project['id'] ?></td>
                                        <td>
                                            <a href="index.php?page=project_view&id=<?= $project['id'] ?>">
                                                <?= htmlspecialchars($project['title']) ?>
                                            </a>
                                        </td>
                                        <td><?= htmlspecialchars($project['owner_first_name'] . ' ' . $project['owner_last_name']) ?></td>
                                        <td>
                                            <small>
                                                <i class="fas fa-calendar-day me-1"></i> <?= date('M d, Y', strtotime($project['start_date'])) ?><br>
                                                <i class="fas fa-calendar-check me-1"></i> <?= date('M d, Y', strtotime($project['end_date'])) ?>
                                            </small>
                                        </td>
                                        <td>
                                            <?php if ($project['status'] === 'Not Started'): ?>
                                                <span class="badge bg-secondary">Not Started</span>
                                            <?php elseif ($project['status'] === 'In Progress'): ?>
                                                <span class="badge bg-info">In Progress</span>
                                            <?php elseif ($project['status'] === 'Completed'): ?>
                                                <span class="badge bg-success">Completed</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="progress" style="height: 6px;">
                                                <div class="progress-bar" role="progressbar" style="width: <?= $project['progress'] ?>%;" 
                                                    aria-valuenow="<?= $project['progress'] ?>" aria-valuemin="0" aria-valuemax="100">
                                                </div>
                                            </div>
                                            <small class="d-block mt-1"><?= $project['progress'] ?>%</small>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="index.php?page=project_view&id=<?= $project['id'] ?>" class="btn btn-outline-primary">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                                <button type="button" class="btn btn-outline-info view-members-btn" 
                                                        data-bs-toggle="modal" data-bs-target="#viewMembersModal"
                                                        data-id="<?= $project['id'] ?>"
                                                        data-title="<?= htmlspecialchars($project['title']) ?>">
                                                    <i class="fas fa-users"></i> Members
                                                </button>
                                                <button type="button" class="btn btn-outline-secondary edit-project-btn" 
                                                        data-bs-toggle="modal" data-bs-target="#editProjectModal"
                                                        data-id="<?= $project['id'] ?>"
                                                        data-title="<?= htmlspecialchars($project['title']) ?>"
                                                        data-description="<?= htmlspecialchars($project['description']) ?>"
                                                        data-start-date="<?= $project['start_date'] ?>"
                                                        data-end-date="<?= $project['end_date'] ?>"
                                                        data-status="<?= $project['status'] ?>">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                                <button type="button" class="btn btn-outline-danger delete-project-btn" 
                                                        data-bs-toggle="modal" data-bs-target="#deleteProjectModal"
                                                        data-id="<?= $project['id'] ?>"
                                                        data-title="<?= htmlspecialchars($project['title']) ?>">
                                                    <i class="fas fa-trash-alt"></i> Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i> No projects found.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Edit Project Modal -->
<div class="modal fade" id="editProjectModal" tabindex="-1" aria-labelledby="editProjectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editProjectModalLabel">Edit Project</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="index.php?page=admin_projects" method="post">
                <div class="modal-body">
                    <input type="hidden" id="edit_project_id" name="project_id">
                    <div class="mb-3">
                        <label for="title" class="form-label">Project Title</label>
                        <input type="text" class="form-control" id="edit_title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="3" required></textarea>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" class="form-control" id="edit_start_date" name="start_date" required>
                        </div>
                        <div class="col-md-6">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="date" class="form-control" id="edit_end_date" name="end_date" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="edit_status" name="status" required>
                            <option value="Not Started">Not Started</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Completed">Completed</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_project" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Project Modal -->
<div class="modal fade" id="deleteProjectModal" tabindex="-1" aria-labelledby="deleteProjectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteProjectModalLabel">Delete Project</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="index.php?page=admin_projects" method="post">
                <div class="modal-body">
                    <input type="hidden" id="delete_project_id" name="project_id">
                    <p>Are you sure you want to delete this project?</p>
                    <p class="mb-0">Project: <strong id="delete_project_title"></strong></p>
                    <p class="mt-3 text-danger">
                        <i class="fas fa-exclamation-triangle me-1"></i> This action cannot be undone. All project data, including tasks, messages, and documents will be permanently deleted.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="delete_project" class="btn btn-danger">
                        <i class="fas fa-trash-alt me-1"></i> Delete Project
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Project Members Modal -->
<div class="modal fade" id="viewMembersModal" tabindex="-1" aria-labelledby="viewMembersModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="viewMembersModalLabel">Project Members</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h6 id="member_project_title" class="mb-3"></h6>
                
                <div id="members_loading" class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Loading members...</p>
                </div>
                
                <div id="members_container" class="d-none">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Joined At</th>
                            </tr>
                        </thead>
                        <tbody id="members_list">
                            <!-- Members will be added here dynamically -->
                        </tbody>
                    </table>
                </div>
                
                <div id="no_members" class="alert alert-info d-none">
                    <i class="fas fa-info-circle me-2"></i> No members found for this project.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Edit project modal
    const editProjectBtns = document.querySelectorAll('.edit-project-btn');
    
    editProjectBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const projectId = this.getAttribute('data-id');
            const title = this.getAttribute('data-title');
            const description = this.getAttribute('data-description');
            const startDate = this.getAttribute('data-start-date');
            const endDate = this.getAttribute('data-end-date');
            const status = this.getAttribute('data-status');
            
            document.getElementById('edit_project_id').value = projectId;
            document.getElementById('edit_title').value = title;
            document.getElementById('edit_description').value = description;
            document.getElementById('edit_start_date').value = startDate;
            document.getElementById('edit_end_date').value = endDate;
            document.getElementById('edit_status').value = status;
        });
    });
    
    // Delete project modal
    const deleteProjectBtns = document.querySelectorAll('.delete-project-btn');
    
    deleteProjectBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const projectId = this.getAttribute('data-id');
            const projectTitle = this.getAttribute('data-title');
            
            document.getElementById('delete_project_id').value = projectId;
            document.getElementById('delete_project_title').textContent = projectTitle;
        });
    });
    
    // View members modal
    const viewMembersBtns = document.querySelectorAll('.view-members-btn');
    
    viewMembersBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const projectId = this.getAttribute('data-id');
            const projectTitle = this.getAttribute('data-title');
            
            document.getElementById('member_project_title').textContent = 'Project: ' + projectTitle;
            
            // Show loading state
            document.getElementById('members_loading').classList.remove('d-none');
            document.getElementById('members_container').classList.add('d-none');
            document.getElementById('no_members').classList.add('d-none');
            
            // Create a form to submit
            const formData = new FormData();
            formData.append('view_members', 1);
            formData.append('project_id', projectId);
            
            fetch('index.php?page=admin_projects', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(html => {
                // Get the members from the members array
                const membersTable = document.querySelector('#projectMembersModal .modal-body table');
                
                if (membersTable) {
                    // Hide loading, show members
                    document.getElementById('members_loading').classList.add('d-none');
                    document.getElementById('members_container').classList.remove('d-none');
                    
                    // Copy the members table rows to the current modal
                    const memberRows = membersTable.querySelector('tbody').rows;
                    const membersList = document.getElementById('members_list');
                    membersList.innerHTML = '';
                    
                    if (memberRows.length > 0) {
                        for (let i = 0; i < memberRows.length; i++) {
                            membersList.appendChild(memberRows[i].cloneNode(true));
                        }
                    } else {
                        document.getElementById('members_container').classList.add('d-none');
                        document.getElementById('no_members').classList.remove('d-none');
                    }
                } else {
                    // No members table found
                    document.getElementById('members_loading').classList.add('d-none');
                    document.getElementById('no_members').classList.remove('d-none');
                }
            })
            .catch(error => {
                console.error('Error loading members:', error);
                document.getElementById('members_loading').classList.add('d-none');
                document.getElementById('no_members').classList.remove('d-none');
                document.getElementById('no_members').textContent = 'Error loading members. Please try again.';
            });
        });
    });
});
</script>
