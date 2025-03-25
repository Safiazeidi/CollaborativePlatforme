<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="mb-0"><?= htmlspecialchars($project['title']) ?></h2>
                    <div>
                        <?php if ($project['status'] === 'Not Started'): ?>
                            <span class="badge bg-secondary">Not Started</span>
                        <?php elseif ($project['status'] === 'In Progress'): ?>
                            <span class="badge bg-info">In Progress</span>
                        <?php elseif ($project['status'] === 'Completed'): ?>
                            <span class="badge bg-success">Completed</span>
                        <?php endif; ?>
                    </div>
                </div>
                <p class="text-muted mt-2 mb-0">
                    <i class="fas fa-user me-1"></i> Owner: <?= htmlspecialchars($project['owner_first_name'] . ' ' . $project['owner_last_name']) ?>
                </p>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <!-- Project Details and Actions -->
    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Project Details</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6>Description</h6>
                    <p><?= nl2br(htmlspecialchars($project['description'])) ?></p>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <h6>Start Date</h6>
                        <p><?= date('F d, Y', strtotime($project['start_date'])) ?></p>
                    </div>
                    <div class="col-md-6">
                        <h6>End Date</h6>
                        <p><?= date('F d, Y', strtotime($project['end_date'])) ?></p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <h6>Progress</h6>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar" role="progressbar" style="width: <?= $project['progress'] ?>%;" 
                                aria-valuenow="<?= $project['progress'] ?>" aria-valuemin="0" aria-valuemax="100">
                                <?= $project['progress'] ?>%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-between">
                    <div>
                        <a href="index.php?page=documents&project_id=<?= $project['id'] ?>" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-file me-1"></i> Documents
                        </a>
                        <a href="index.php?page=messages&project_id=<?= $project['id'] ?>" class="btn btn-sm btn-outline-info">
                            <i class="fas fa-comments me-1"></i> Messages
                        </a>
                    </div>
                    <?php if ($project['owner_id'] == getCurrentUserId() || $_SESSION['user']['role'] === 'admin'): ?>
                        <div>
                            <a href="index.php?page=project_edit&id=<?= $project['id'] ?>" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit me-1"></i> Edit Project
                            </a>
                            <a href="index.php?page=project_invite&id=<?= $project['id'] ?>" class="btn btn-sm btn-outline-success">
                                <i class="fas fa-user-plus me-1"></i> Manage Members
                            </a>
                            <?php if ($_SESSION['user']['role'] === 'admin' || $project['owner_id'] == getCurrentUserId()): ?>
                                <a href="#" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteProjectModal">
                                    <i class="fas fa-trash-alt me-1"></i> Delete
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Task Section -->
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-tasks me-2"></i>Tasks</h5>
                <a href="index.php?page=task_create&project_id=<?= $project['id'] ?>" class="btn btn-sm btn-light">
                    <i class="fas fa-plus me-1"></i>Add Task
                </a>
            </div>
            <div class="card-body">
                <?php if (!empty($tasks)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Assigned To</th>
                                    <th>Due Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tasks as $task): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($task['title']) ?></td>
                                        <td>
                                            <select class="form-select form-select-sm task-status-select" data-task-id="<?= $task['id'] ?>">
                                                <option value="To Do" <?= $task['status'] === 'To Do' ? 'selected' : '' ?>>To Do</option>
                                                <option value="In Progress" <?= $task['status'] === 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                                                <option value="Done" <?= $task['status'] === 'Done' ? 'selected' : '' ?>>Done</option>
                                            </select>
                                        </td>
                                        <td>
                                            <?php if ($task['assigned_to']): ?>
                                                <?= htmlspecialchars($task['assigned_name'] ?? $task['assigned_username']) ?>
                                            <?php else: ?>
                                                <span class="text-muted">Unassigned</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($task['due_date']): ?>
                                                <span class="<?= strtotime($task['due_date']) < time() && $task['status'] !== 'Done' ? 'text-danger' : '' ?>">
                                                    <?= date('M d, Y', strtotime($task['due_date'])) ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">No due date</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="index.php?page=task_edit&id=<?= $task['id'] ?>" class="btn btn-outline-secondary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <?php if ($task['created_by'] == getCurrentUserId() || $project['owner_id'] == getCurrentUserId() || $_SESSION['user']['role'] === 'admin'): ?>
                                                    <a href="index.php?page=task_delete&id=<?= $task['id'] ?>" class="btn btn-outline-danger" onclick="return confirm('Are you sure you want to delete this task?');">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <div class="mb-3">
                            <i class="fas fa-tasks fa-3x text-muted"></i>
                        </div>
                        <p class="text-muted">No tasks created yet.</p>
                        <a href="index.php?page=task_create&project_id=<?= $project['id'] ?>" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Add First Task
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="col-md-4">
        <!-- Team Members -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-users me-2"></i>Team Members</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    <?php foreach ($members as $member): ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-0"><?= htmlspecialchars($member['first_name'] . ' ' . $member['last_name']) ?></h6>
                                    <small class="text-muted"><?= htmlspecialchars($member['email']) ?></small>
                                </div>
                                <span class="badge bg-<?= $member['user_id'] == $project['owner_id'] ? 'primary' : 'secondary' ?>">
                                    <?= $member['user_id'] == $project['owner_id'] ? 'Owner' : ucfirst($member['role']) ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if ($project['owner_id'] == getCurrentUserId() || $_SESSION['user']['role'] === 'admin'): ?>
                    <div class="mt-3">
                        <a href="index.php?page=project_invite&id=<?= $project['id'] ?>" class="btn btn-sm btn-outline-success w-100">
                            <i class="fas fa-user-plus me-1"></i> Manage Members
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Task Statistics -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Task Statistics</h5>
            </div>
            <div class="card-body">
                <?php if (isset($taskStats) && $taskStats): ?>
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="h2 mb-0"><?= $taskStats['todo'] ?></div>
                            <div class="small text-secondary">To Do</div>
                        </div>
                        <div class="col-4">
                            <div class="h2 mb-0"><?= $taskStats['in_progress'] ?></div>
                            <div class="small text-info">In Progress</div>
                        </div>
                        <div class="col-4">
                            <div class="h2 mb-0"><?= $taskStats['completed'] ?></div>
                            <div class="small text-success">Completed</div>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Total Tasks</span>
                            <span><?= $taskStats['total'] ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Completion Rate</span>
                            <span>
                                <?= $taskStats['total'] > 0 ? round(($taskStats['completed'] / $taskStats['total']) * 100) : 0 ?>%
                            </span>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center py-3">
                        <p class="text-muted">No tasks created yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Recent Messages -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-comments me-2"></i>Recent Messages</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($messages)): ?>
                    <div class="messages-list">
                        <?php foreach ($messages as $message): ?>
                            <div class="message-item mb-3">
                                <div class="d-flex">
                                    <div class="message-sender me-2">
                                        <strong><?= htmlspecialchars($message['first_name'] . ' ' . $message['last_name']) ?>:</strong>
                                    </div>
                                    <div class="message-content">
                                        <?= htmlspecialchars($message['message']) ?>
                                    </div>
                                </div>
                                <div class="message-time small text-muted">
                                    <?= date('M d, H:i', strtotime($message['sent_at'])) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-3">
                        <a href="index.php?page=messages&project_id=<?= $project['id'] ?>" class="btn btn-sm btn-outline-info w-100">
                            <i class="fas fa-comments me-1"></i> View All Messages
                        </a>
                    </div>
                <?php else: ?>
                    <div class="text-center py-3">
                        <p class="text-muted">No messages yet.</p>
                        <a href="index.php?page=messages&project_id=<?= $project['id'] ?>" class="btn btn-sm btn-outline-info">
                            <i class="fas fa-comments me-1"></i> Start Discussion
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Recent Documents -->
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-file me-2"></i>Documents</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($documents)): ?>
                    <div class="list-group">
                        <?php foreach (array_slice($documents, 0, 3) as $document): ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-0"><?= htmlspecialchars($document['file_name']) ?></h6>
                                        <small class="text-muted">
                                            Uploaded by <?= htmlspecialchars($document['first_name'] . ' ' . $document['last_name']) ?>
                                        </small>
                                        <small class="d-block text-muted">
                                            <?= date('M d, Y', strtotime($document['uploaded_at'])) ?> - 
                                            <?= formatFileSize($document['file_size']) ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-3">
                        <a href="index.php?page=documents&project_id=<?= $project['id'] ?>" class="btn btn-sm btn-outline-primary w-100">
                            <i class="fas fa-file me-1"></i> Manage Documents
                        </a>
                    </div>
                <?php else: ?>
                    <div class="text-center py-3">
                        <p class="text-muted">No documents uploaded yet.</p>
                        <a href="index.php?page=document_upload&project_id=<?= $project['id'] ?>" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-upload me-1"></i> Upload Document
                        </a>
                    </div>
                <?php endif; ?>
            </div>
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
            <div class="modal-body">
                <p>Are you sure you want to delete this project? This action cannot be undone.</p>
                <p><strong>All project data, including tasks, messages, and documents will be permanently deleted.</strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="index.php?page=project_delete&id=<?= $project['id'] ?>" class="btn btn-danger">
                    <i class="fas fa-trash-alt me-1"></i> Delete Project
                </a>
            </div>
        </div>
    </div>
</div>
