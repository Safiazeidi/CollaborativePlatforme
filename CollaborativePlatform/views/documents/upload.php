<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-upload me-2"></i>Upload Document</h4>
            </div>
            <div class="card-body">
                <p class="text-muted mb-4">
                    Project: <strong><?= htmlspecialchars($project['title']) ?></strong>
                </p>
                
                <form action="index.php?page=document_upload&project_id=<?= $project['id'] ?>" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="document" class="form-label">Select Document</label>
                        <input type="file" class="form-control" id="document" name="document" required>
                        <div class="form-text">
                            Allowed file types: <?= implode(', ', ALLOWED_EXTENSIONS) ?>
                        </div>
                        <div class="form-text">
                            Maximum file size: <?= formatFileSize(MAX_FILE_SIZE) ?>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload me-2"></i>Upload Document
                        </button>
                        <a href="index.php?page=documents&project_id=<?= $project['id'] ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Documents
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center mt-4">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Document Guidelines</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Allowed File Types</h6>
                        <ul class="list-unstyled">
                            <?php foreach (ALLOWED_EXTENSIONS as $ext): ?>
                                <li><i class="far fa-check-circle text-success me-2"></i><?= strtoupper($ext) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Best Practices</h6>
                        <ul class="list-unstyled">
                            <li><i class="far fa-check-circle text-success me-2"></i>Use descriptive filenames</li>
                            <li><i class="far fa-check-circle text-success me-2"></i>Keep file sizes reasonable</li>
                            <li><i class="far fa-check-circle text-success me-2"></i>Use PDF for final documents</li>
                            <li><i class="far fa-check-circle text-success me-2"></i>Use compression for large files</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // File size validation
    const fileInput = document.getElementById('document');
    const maxFileSize = <?= MAX_FILE_SIZE ?>;
    
    fileInput.addEventListener('change', function() {
        if (fileInput.files.length > 0) {
            const fileSize = fileInput.files[0].size;
            if (fileSize > maxFileSize) {
                alert('File size exceeds the limit of ' + formatFileSize(maxFileSize) + '. Please select a smaller file.');
                fileInput.value = ''; // Clear the input
            }
            
            // Check file extension
            const fileName = fileInput.files[0].name;
            const fileExt = fileName.split('.').pop().toLowerCase();
            const allowedExtensions = [<?php echo "'" . implode("', '", ALLOWED_EXTENSIONS) . "'"; ?>];
            
            if (!allowedExtensions.includes(fileExt)) {
                alert('Invalid file type. Allowed types: ' + allowedExtensions.join(', '));
                fileInput.value = ''; // Clear the input
            }
        }
    });
    

    function formatFileSize(bytes) {
        if (bytes < 1024) return bytes + ' B';
        else if (bytes < 1048576) return (bytes / 1024).toFixed(2) + ' KB';
        else return (bytes / 1048576).toFixed(2) + ' MB';
    }
});
</script>
