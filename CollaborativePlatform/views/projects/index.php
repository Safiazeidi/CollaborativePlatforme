<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-project-diagram me-2"></i>My Projects</h2>
    <a href="index.php?page=project_create" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Create New Project
    </a>
</div>

<!-- Projects List -->
<div class="row">
    <?php if (count($projects) > 0): ?>
        <?php foreach ($projects as $project): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <a href="index.php?page=project_view&id=<?= $project['id'] ?>" class="text-decoration-none">
                                <?= htmlspecialchars($project['title']) ?>
                            </a>
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text text-muted small">
                            <?= htmlspecialchars(substr($project['description'], 0, 100)) ?><?= strlen($project['description']) > 100 ? '...' : '' ?>
                        </p>
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="far fa-calendar me-1"></i> <?= date('M d, Y', strtotime($project['start_date'])) ?> - 
                                <?= date('M d, Y', strtotime($project['end_date'])) ?>
                            </small>
                        </div>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Progress</span>
                                <span class="badge bg-info"><?= $project['progress'] ?>%</span>
                            </div>
                            <div class="progress mt-1" style="height: 8px;">
                                <div class="progress-bar" role="progressbar" style="width: <?= $project['progress'] ?>%;" 
                                    aria-valuenow="<?= $project['progress'] ?>" aria-valuemin="0" aria-valuemax="100">
                                </div>
                            </div>
                        </div>
                        <div class="mb-2">
                            <?php if ($project['status'] === 'Not Started'): ?>
                                <span class="badge bg-secondary">Not Started</span>
                            <?php elseif ($project['status'] === 'In Progress'): ?>
                                <span class="badge bg-info">In Progress</span>
                            <?php elseif ($project['status'] === 'Completed'): ?>
                                <span class="badge bg-success">Completed</span>
                            <?php endif; ?>
                            
                            <?php if ($project['owner_id'] == getCurrentUserId()): ?>
                                <span class="badge bg-primary">Owner</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Member</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-footer bg-white">
                        <div class="d-flex justify-content-between">
                            <a href="index.php?page=project_view&id=<?= $project['id'] ?>" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye me-1"></i> View
                            </a>
                            <?php if ($project['owner_id'] == getCurrentUserId() || $_SESSION['user']['role'] === 'admin'): ?>
                                <div>
                                    <a href="index.php?page=project_edit&id=<?= $project['id'] ?>" class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-edit me-1"></i> Edit
                                    </a>
                                    <a href="index.php?page=project_invite&id=<?= $project['id'] ?>" class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-user-plus me-1"></i> Invite
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> You don't have any projects yet. Create your first project to get started!
            </div>
            <div class="text-center mt-4">
                <a href="index.php?page=project_create" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus me-1"></i> Create New Project
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>
