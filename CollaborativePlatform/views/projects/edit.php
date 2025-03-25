<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Project</h4>
            </div>
            <div class="card-body">
                <form action="index.php?page=project_edit&id=<?= $project['id'] ?>" method="post">
                    <div class="mb-3">
                        <label for="title" class="form-label">Project Title</label>
                        <input type="text" class="form-control" id="title" name="title" required 
                            value="<?= isset($_POST['title']) ? htmlspecialchars($_POST['title']) : htmlspecialchars($project['title']) ?>">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required><?= isset($_POST['description']) ? htmlspecialchars($_POST['description']) : htmlspecialchars($project['description']) ?></textarea>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" required 
                                value="<?= isset($_POST['start_date']) ? $_POST['start_date'] : $project['start_date'] ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" required 
                                value="<?= isset($_POST['end_date']) ? $_POST['end_date'] : $project['end_date'] ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Not Started" <?= (isset($_POST['status']) && $_POST['status'] === 'Not Started') || $project['status'] === 'Not Started' ? 'selected' : '' ?>>
                                Not Started
                            </option>
                            <option value="In Progress" <?= (isset($_POST['status']) && $_POST['status'] === 'In Progress') || $project['status'] === 'In Progress' ? 'selected' : '' ?>>
                                In Progress
                            </option>
                            <option value="Completed" <?= (isset($_POST['status']) && $_POST['status'] === 'Completed') || $project['status'] === 'Completed' ? 'selected' : '' ?>>
                                Completed
                            </option>
                        </select>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Project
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
    // Set minimum date for end_date to be the start_date
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    
    startDateInput.addEventListener('change', function() {
        endDateInput.min = startDateInput.value;
        
        // If end date is before start date, update it
        if (endDateInput.value < startDateInput.value) {
            endDateInput.value = startDateInput.value;
        }
    });
    
    // Set initial min date
    endDateInput.min = startDateInput.value;
});
</script>
