<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">Manage Team Members</h2>
                    <a href="index.php?page=project_view&id=<?= $project['id'] ?>" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-1"></i> Back to Project
                    </a>
                </div>
                <p class="text-muted mt-2 mb-0">
                    Project: <?= htmlspecialchars($project['title']) ?>
                </p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Current Members -->
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-users me-2"></i>Current Team Members</h5>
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
                                        <small class="d-block text-muted"><?= ucfirst($member['role']) ?></small>
                                    </div>
                                    <div>
                                        <span class="badge bg-<?= $member['status'] === 'pending' ? 'warning' : ($member['status'] === 'accepted' ? 'success' : 'danger') ?>">
                                            <?= ucfirst($member['status']) ?>
                                        </span>
                                        
                                        <?php if ($member['user_id'] != $project['owner_id'] && ($project['owner_id'] == getCurrentUserId() || $_SESSION['user']['role'] === 'admin')): ?>
                                            <form action="index.php?page=project_invite&id=<?= $project['id'] ?>" method="post" class="d-inline">
                                                <input type="hidden" name="member_id" value="<?= $member['user_id'] ?>">
                                                <button type="submit" name="remove" class="btn btn-sm btn-danger ms-2" onclick="return confirm('Are you sure you want to remove this member?');">
                                                    <i class="fas fa-user-minus"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i> No team members yet, except you as the project owner.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Invite New Members -->
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Invite New Members</h5>
            </div>
            <div class="card-body">
                <?php if (count($availableUsers) > 0): ?>
                    <form action="index.php?page=project_invite&id=<?= $project['id'] ?>" method="post">
                        <div class="mb-3">
                            <label for="user_id" class="form-label">Select User to Invite</label>
                            <select class="form-select" id="user_id" name="user_id" required>
                                <option value="">-- Select User --</option>
                                <?php foreach ($availableUsers as $user): ?>
                                    <option value="<?= $user['id'] ?>">
                                        <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?> 
                                        (<?= htmlspecialchars($user['email']) ?>) - 
                                        <?= ucfirst($user['role']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="d-grid">
                            <button type="submit" name="invite" class="btn btn-success">
                                <i class="fas fa-paper-plane me-1"></i> Send Invitation
                            </button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i> No more users available to invite.
                    </div>
                <?php endif; ?>
                
                <div class="mt-4">
                    <h6>Invitation Process</h6>
                    <p class="small text-muted">
                        When you invite a user, they will receive a notification within the platform. They can accept or decline the invitation. 
                        If they accept, they will be added as a member to this project. If they decline, the invitation will be removed.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
