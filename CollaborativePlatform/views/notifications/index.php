<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="mb-0"><i class="fas fa-bell me-2"></i>Notifications</h2>
                    <?php if (count($notifications) > 0): ?>
                        <form action="index.php?page=notification_read" method="post" id="markAllForm">
                            <input type="hidden" name="mark_all" value="1">
                            <button type="submit" class="btn btn-outline-secondary">
                                <i class="fas fa-check-double me-1"></i> Mark All as Read
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <?php if (count($notifications) > 0): ?>
                    <div class="list-group">
                        <?php foreach ($notifications as $notification): ?>
                            <div class="list-group-item <?= $notification['is_read'] ? '' : 'list-group-item-light' ?>">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="mb-1"><?= htmlspecialchars($notification['message']) ?></p>
                                        
                                        <?php if ($notification['related_username']): ?>
                                            <small class="d-block text-muted">
                                                From: <?= htmlspecialchars($notification['related_first_name'] . ' ' . $notification['related_last_name']) ?>
                                            </small>
                                        <?php endif; ?>
                                        
                                        <?php if ($notification['project_title']): ?>
                                            <small class="d-block text-muted">
                                                Project: <?= htmlspecialchars($notification['project_title']) ?>
                                            </small>
                                        <?php endif; ?>
                                        
                                        <small class="d-block text-muted mt-1">
                                            <i class="far fa-clock me-1"></i><?= date('M d, Y H:i', strtotime($notification['created_at'])) ?>
                                        </small>
                                        
                                        <?php if ($notification['type'] === 'project_invitation' && !$notification['is_read']): ?>
                                            <div class="mt-2">
                                                <form action="index.php?page=notification_handle" method="post" class="d-inline">
                                                    <input type="hidden" name="notification_id" value="<?= $notification['id'] ?>">
                                                    <input type="hidden" name="project_id" value="<?= $notification['project_id'] ?>">
                                                    <button type="submit" name="action" value="accept" class="btn btn-sm btn-success">
                                                        <i class="fas fa-check me-1"></i>Accept
                                                    </button>
                                                    <button type="submit" name="action" value="decline" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-times me-1"></i>Decline
                                                    </button>
                                                </form>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <?php if (!$notification['is_read']): ?>
                                        <form action="index.php?page=notification_read" method="post" class="mark-read-form">
                                            <input type="hidden" name="notification_id" value="<?= $notification['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-secondary">
                                                <i class="fas fa-check me-1"></i> Mark as Read
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <i class="fas fa-bell fa-3x text-muted"></i>
                        </div>
                        <p class="text-muted">You don't have any notifications yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle mark as read forms via AJAX
    const markReadForms = document.querySelectorAll('.mark-read-form');
    
    markReadForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(form);
            
            fetch('index.php?page=notification_read', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove the highlight and the mark as read button
                    const listItem = form.closest('.list-group-item');
                    listItem.classList.remove('list-group-item-light');
                    form.remove();
                    
                    // Update notification badge in header
                    const badge = document.querySelector('.notification-badge');
                    if (badge) {
                        const count = parseInt(badge.textContent) - 1;
                        badge.textContent = count > 0 ? count : '';
                    }
                } else {
                    alert('Error marking notification as read. Please try again.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error marking notification as read. Please try again.');
            });
        });
    });
    
    // Handle mark all as read form via AJAX
    const markAllForm = document.getElementById('markAllForm');
    
    if (markAllForm) {
        markAllForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(markAllForm);
            
            fetch('index.php?page=notification_read', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove all highlights and mark as read buttons
                    document.querySelectorAll('.list-group-item').forEach(item => {
                        item.classList.remove('list-group-item-light');
                    });
                    document.querySelectorAll('.mark-read-form').forEach(form => {
                        form.remove();
                    });
                    
                    // Update notification badge in header
                    const badge = document.querySelector('.notification-badge');
                    if (badge) {
                        badge.textContent = '';
                    }
                } else {
                    alert('Error marking all notifications as read. Please try again.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error marking all notifications as read. Please try again.');
            });
        });
    }
});
</script>
