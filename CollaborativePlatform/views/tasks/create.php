<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-plus me-2"></i>Add New Task</h4>
            </div>
            <div class="card-body">
                <p class="text-muted mb-4">
                    Project: <strong><?= htmlspecialchars($project['title']) ?></strong>
                </p>
                
                <form action="index.php?page=task_create&project_id=<?= $project['id'] ?>" method="post">
                    <div class="mb-3">
                        <label for="title" class="form-label">Task Title</label>
                        <input type="text" class="form-control" id="title" name="title" required value="<?= $_POST['title'] ?? '' ?>">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"><?= $_POST['description'] ?? '' ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="assigned_to" class="form-label">Assign To</label>
                        <select class="form-select" id="assigned_to" name="assigned_to">
                            <option value="">-- Unassigned --</option>
                            <?php foreach ($members as $member): ?>
                                <option value="<?= $member['user_id'] ?>" <?= (isset($_POST['assigned_to']) && $_POST['assigned_to'] == $member['user_id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($member['first_name'] . ' ' . $member['last_name']) ?>
                                    <?= $member['user_id'] == $project['owner_id'] ? ' (Owner)' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="To Do" <?= (isset($_POST['status']) && $_POST['status'] === 'To Do') || !isset($_POST['status']) ? 'selected' : '' ?>>To Do</option>
                                <option value="In Progress" <?= isset($_POST['status']) && $_POST['status'] === 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                                <option value="Done" <?= isset($_POST['status']) && $_POST['status'] === 'Done' ? 'selected' : '' ?>>Done</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="due_date" class="form-label">Due Date</label>
                            <input type="date" class="form-control" id="due_date" name="due_date" 
                                   value="<?= $_POST['due_date'] ?? date('Y-m-d', strtotime('+1 week')) ?>">
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Create Task
                        </button>
                        <a href="index.php?page=project_view&id=<?= $project['id'] ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Project
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set minimum date for due_date to be today
    const dueDateInput = document.getElementById('due_date');
    const today = new Date().toISOString().split('T')[0];
    
    dueDateInput.min = today;
});
</script>
