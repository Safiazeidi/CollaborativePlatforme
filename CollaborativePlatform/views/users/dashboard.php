<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="welcome-message">Welcome, <?= htmlspecialchars($user['first_name']) ?>!</h2>
                <p class="text-muted">Dashboard overview of your projects and tasks</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Projects Summary -->
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-project-diagram me-2"></i>My Projects</h5>
                <a href="index.php?page=project_create" class="btn btn-sm btn-light">
                    <i class="fas fa-plus me-1"></i>New Project
                </a>
            </div>
            <div class="card-body">
                <?php if (count($projects) > 0): ?>
                    <div class="list-group">
                        <?php foreach ($projects as $index => $project): ?>
                            <?php if ($index < 5): ?>
                                <a href="index.php?page=project_view&id=<?= $project['id'] ?>" class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1"><?= htmlspecialchars($project['title']) ?></h6>
                                        <small>
                                            <?php if ($project['status'] === 'Not Started'): ?>
                                                <span class="badge bg-secondary">Not Started</span>
                                            <?php elseif ($project['status'] === 'In Progress'): ?>
                                                <span class="badge bg-info">In Progress</span>
                                            <?php elseif ($project['status'] === 'Completed'): ?>
                                                <span class="badge bg-success">Completed</span>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                    <div class="progress mt-2" style="height: 8px;">
                                        <div class="progress-bar" role="progressbar" style="width: <?= $project['progress'] ?>%;" 
                                            aria-valuenow="<?= $project['progress'] ?>" aria-valuemin="0" aria-valuemax="100">
                                        </div>
                                    </div>
                                    <small class="d-block mt-1">Progress: <?= $project['progress'] ?>%</small>
                                </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                    
                    <?php if (count($projects) > 5): ?>
                        <div class="text-center mt-3">
                            <a href="index.php?page=projects" class="btn btn-sm btn-outline-primary">
                                View All Projects
                            </a>
                        </div>
                    <?php endif; ?>
                    
                <?php else: ?>
                    <div class="text-center py-4">
                        <div class="mb-3">
                            <i class="fas fa-project-diagram fa-3x text-muted"></i>
                        </div>
                        <p class="text-muted">You don't have any projects yet.</p>
                        <a href="index.php?page=project_create" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Create Your First Project
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Tasks Summary -->
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-tasks me-2"></i>My Tasks</h5>
            </div>
            <div class="card-body">
                <?php if (count($tasks) > 0): ?>
                    <div class="list-group">
                        <?php foreach ($tasks as $index => $task): ?>
                            <?php if ($index < 5): ?>
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1"><?= htmlspecialchars($task['title']) ?></h6>
                                        <small>
                                            <?php if ($task['status'] === 'To Do'): ?>
                                                <span class="badge bg-secondary">To Do</span>
                                            <?php elseif ($task['status'] === 'In Progress'): ?>
                                                <span class="badge bg-info">In Progress</span>
                                            <?php elseif ($task['status'] === 'Done'): ?>
                                                <span class="badge bg-success">Done</span>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                    <p class="mb-1 text-muted small">Project: <?= htmlspecialchars($task['project_title']) ?></p>
                                    <?php if ($task['due_date']): ?>
                                        <small class="text-<?= strtotime($task['due_date']) < time() && $task['status'] !== 'Done' ? 'danger' : 'muted' ?>">
                                            <i class="far fa-calendar me-1"></i>Due: <?= date('M d, Y', strtotime($task['due_date'])) ?>
                                        </small>
                                    <?php endif; ?>
                                    <div class="mt-2">
                                        <a href="index.php?page=project_view&id=<?= $task['project_id'] ?>" class="btn btn-sm btn-outline-primary">
                                            View Project
                                        </a>
                                        <a href="index.php?page=task_edit&id=<?= $task['id'] ?>" class="btn btn-sm btn-outline-secondary">
                                            Edit Task
                                        </a>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <div class="mb-3">
                            <i class="fas fa-tasks fa-3x text-muted"></i>
                        </div>
                        <p class="text-muted">You don't have any assigned tasks.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Project Invitations -->
    <?php if (count($invitedProjects) > 0): ?>
    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="fas fa-envelope me-2"></i>Project Invitations</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    <?php foreach ($invitedProjects as $invitation): ?>
                        <div class="list-group-item">
                            <h6><?= htmlspecialchars($invitation['title']) ?></h6>
                            <p class="mb-1 small">
                                <i class="fas fa-user me-1"></i>From: <?= htmlspecialchars($invitation['owner_first_name'] . ' ' . $invitation['owner_last_name']) ?>
                            </p>
                            <form action="index.php?page=notification_handle" method="post" class="mt-2">
                                <input type="hidden" name="notification_id" value="<?= $notification['id'] ?? 0 ?>">
                                <input type="hidden" name="project_id" value="<?= $invitation['project_id'] ?>">
                                <button type="submit" name="action" value="accept" class="btn btn-sm btn-success">
                                    <i class="fas fa-check me-1"></i>Accept
                                </button>
                                <button type="submit" name="action" value="decline" class="btn btn-sm btn-danger">
                                    <i class="fas fa-times me-1"></i>Decline
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Recent Notifications -->
    <div class="col-lg-<?= count($invitedProjects) > 0 ? '6' : '12' ?> mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-bell me-2"></i>Recent Notifications</h5>
                <a href="index.php?page=notifications" class="btn btn-sm btn-light">
                    View All
                </a>
            </div>
            <div class="card-body">
                <?php if (count($notifications) > 0): ?>
                    <div class="list-group">
                        <?php foreach ($notifications as $notification): ?>
                            <div class="list-group-item <?= $notification['is_read'] ? '' : 'list-group-item-light' ?>">
                                <div class="d-flex w-100 justify-content-between">
                                    <p class="mb-1"><?= htmlspecialchars($notification['message']) ?></p>
                                    <small class="text-muted"><?= date('M d, H:i', strtotime($notification['created_at'])) ?></small>
                                </div>
                                <?php if ($notification['related_username']): ?>
                                    <small class="d-block">From: <?= htmlspecialchars($notification['related_first_name'] . ' ' . $notification['related_last_name']) ?></small>
                                <?php endif; ?>
                                <?php if ($notification['project_title']): ?>
                                    <small class="d-block">Project: <?= htmlspecialchars($notification['project_title']) ?></small>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <p class="text-muted">No notifications yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
