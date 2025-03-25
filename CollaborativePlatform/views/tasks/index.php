<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">Project Tasks</h2>
                    <div>
                        <a href="index.php?page=project_view&id=<?= $project['id'] ?>" class="btn btn-outline-primary me-2">
                            <i class="fas fa-arrow-left me-1"></i> Back to Project
                        </a>
                        <a href="index.php?page=task_create&project_id=<?= $project['id'] ?>" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Add Task
                        </a>
                    </div>
                </div>
                <p class="text-muted mt-2 mb-0">
                    Project: <?= htmlspecialchars($project['title']) ?>
                </p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-tasks me-2"></i>Tasks List</h5>
            </div>
            <div class="card-body">
                <?php if (count($tasks) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Description</th>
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
                                        <td><?= substr(htmlspecialchars($task['description']), 0, 50) . (strlen($task['description']) > 50 ? '...' : '') ?></td>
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
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <?php if ($task['created_by'] == getCurrentUserId() || $project['owner_id'] == getCurrentUserId() || $_SESSION['user']['role'] === 'admin'): ?>
                                                    <a href="index.php?page=task_delete&id=<?= $task['id'] ?>" class="btn btn-outline-danger" onclick="return confirm('Are you sure you want to delete this task?');">
                                                        <i class="fas fa-trash-alt"></i> Delete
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
                            <i class="fas fa-plus me-1"></i> Add First Task
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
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
                    
                    <div class="progress mt-3" style="height: 20px;">
                        <div class="progress-bar" role="progressbar" style="width: <?= $project['progress'] ?>%;" 
                            aria-valuenow="<?= $project['progress'] ?>" aria-valuemin="0" aria-valuemax="100">
                            <?= $project['progress'] ?>%
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center py-3">
                        <p class="text-muted">No tasks created yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-users me-2"></i>Team Members</h5>
            </div>
            <div class="card-body">
                <?php if (count($members) > 0): ?>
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
                <?php else: ?>
                    <div class="text-center py-3">
                        <p class="text-muted">No team members yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
