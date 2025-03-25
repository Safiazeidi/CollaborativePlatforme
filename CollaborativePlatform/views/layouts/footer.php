    </main>

    <footer class="bg-light text-center text-muted py-3 mt-auto">
        <div class="container">
            <p class="mb-0">&copy; <?= date('Y') ?> Collaborative Project Management Platform | <a href="#">CollabPro</a></p>
        </div>
    </footer>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Main JavaScript -->
    <script src="<?= ASSETS_URL ?>js/main.js"></script>
    
    <?php
    // Include page-specific JS based on current page
    $page = isset($_GET['page']) ? $_GET['page'] : 'home';
    
    // Project-related pages
    if (in_array($page, ['projects', 'project_view', 'project_create', 'project_edit', 'project_invite'])) {
        echo '<script src="' . ASSETS_URL . 'js/projects.js"></script>';
    }
    
    // Task-related pages
    if (in_array($page, ['tasks', 'task_create', 'task_edit', 'project_view'])) {
        echo '<script src="' . ASSETS_URL . 'js/tasks.js"></script>';
    }
    ?>
</body>
</html>
