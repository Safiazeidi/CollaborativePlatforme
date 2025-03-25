<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="mb-0"><i class="fas fa-file me-2"></i>Project Documents</h2>
                    <div>
                        <a href="index.php?page=project_view&id=<?= $project['id'] ?>" class="btn btn-outline-primary me-2">
                            <i class="fas fa-arrow-left me-1"></i> Back to Project
                        </a>
                        <a href="index.php?page=document_upload&project_id=<?= $project['id'] ?>" class="btn btn-primary">
                            <i class="fas fa-upload me-1"></i> Upload Document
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
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i>Documents List</h5>
            </div>
            <div class="card-body">
                <?php if (count($documents) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>File Name</th>
                                    <th>Type</th>
                                    <th>Size</th>
                                    <th>Uploaded By</th>
                                    <th>Uploaded On</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($documents as $document): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($document['file_name']) ?></td>
                                        <td>
                                            <?php
                                                $extension = pathinfo($document['file_name'], PATHINFO_EXTENSION);
                                                $iconClass = 'fa-file';
                                                
                                                switch (strtolower($extension)) {
                                                    case 'pdf':
                                                        $iconClass = 'fa-file-pdf';
                                                        break;
                                                    case 'doc':
                                                    case 'docx':
                                                        $iconClass = 'fa-file-word';
                                                        break;
                                                    case 'xls':
                                                    case 'xlsx':
                                                        $iconClass = 'fa-file-excel';
                                                        break;
                                                    case 'ppt':
                                                    case 'pptx':
                                                        $iconClass = 'fa-file-powerpoint';
                                                        break;
                                                    case 'zip':
                                                    case 'rar':
                                                        $iconClass = 'fa-file-archive';
                                                        break;
                                                    case 'txt':
                                                        $iconClass = 'fa-file-alt';
                                                        break;
                                                }
                                            ?>
                                            <i class="far <?= $iconClass ?> me-1"></i> <?= strtoupper($extension) ?>
                                        </td>
                                        <td><?= formatFileSize($document['file_size']) ?></td>
                                        <td><?= htmlspecialchars($document['first_name'] . ' ' . $document['last_name']) ?></td>
                                        <td><?= date('M d, Y H:i', strtotime($document['uploaded_at'])) ?></td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="index.php?page=document_download&id=<?= $document['id'] ?>" class="btn btn-outline-primary">
                                                    <i class="fas fa-download"></i> Download
                                                </a>
                                                <?php if ($document['user_id'] == getCurrentUserId() || $project['owner_id'] == getCurrentUserId() || $_SESSION['user']['role'] === 'admin'): ?>
                                                    <a href="index.php?page=document_delete&id=<?= $document['id'] ?>" class="btn btn-outline-danger" onclick="return confirm('Are you sure you want to delete this document?');">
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
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <i class="fas fa-file fa-3x text-muted"></i>
                        </div>
                        <p class="text-muted">No documents uploaded yet.</p>
                        <a href="index.php?page=document_upload&project_id=<?= $project['id'] ?>" class="btn btn-primary">
                            <i class="fas fa-upload me-1"></i> Upload First Document
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card shadow-sm">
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
                        <h6>File Size Limits</h6>
                        <p>Maximum file size: <?= formatFileSize(MAX_FILE_SIZE) ?></p>
                        <p class="text-muted small">
                            Please ensure your files are within the size limit. Larger files may be compressed before uploading.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
