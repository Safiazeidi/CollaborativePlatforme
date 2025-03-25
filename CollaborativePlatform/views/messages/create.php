<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">Create New Message</h2>
                    <a href="index.php?page=messages&project_id=<?= $project['id'] ?>" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-1"></i> Back to Messages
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
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-paper-plane me-2"></i>Compose Message</h5>
            </div>
            <div class="card-body">
                <form action="index.php?page=message_send" method="post">
                    <input type="hidden" name="project_id" value="<?= $project['id'] ?>">
                    
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="5" required><?= $_POST['message'] ?? '' ?></textarea>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-2"></i>Send Message
                        </button>
                        <a href="index.php?page=messages&project_id=<?= $project['id'] ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Communication Guidelines</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Tips for Effective Communication</h6>
                        <ul>
                            <li>Be clear and concise in your messages</li>
                            <li>Stay on topic and relevant to the project</li>
                            <li>Use respectful and professional language</li>
                            <li>Provide context when referencing specific tasks or issues</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Team Members</h6>
                        <p>Your message will be visible to all team members of this project:</p>
                        <ul class="list-unstyled">
                            <?php foreach ($members as $member): ?>
                                <li>
                                    <i class="fas fa-user me-1"></i> 
                                    <?= htmlspecialchars($member['first_name'] . ' ' . $member['last_name']) ?>
                                    <?= $member['user_id'] == $project['owner_id'] ? ' <span class="badge bg-primary">Owner</span>' : '' ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
