<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-user-plus me-2"></i>Register</h4>
            </div>
            <div class="card-body">
                <form action="index.php?page=register" method="post">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="first_name" class="form-label">First Name</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" required value="<?= $_POST['first_name'] ?? '' ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="last_name" class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" required value="<?= $_POST['last_name'] ?? '' ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" class="form-control" id="username" name="username" required value="<?= $_POST['username'] ?? '' ?>">
                        </div>
                        <div class="form-text">Username must be at least 3 characters</div>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" class="form-control" id="email" name="email" required value="<?= $_POST['email'] ?? '' ?>">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="form-text">Password must be at least 6 characters</div>
                        </div>
                        <div class="col-md-6">
                            <label for="confirm_password" class="form-label">Confirm Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Role</label>
                        <div class="d-flex flex-wrap">
                            <div class="form-check me-4 mb-2">
                                <input class="form-check-input" type="radio" name="role" id="role_student" value="student" <?= (isset($_POST['role']) && $_POST['role'] === 'student') || !isset($_POST['role']) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="role_student">
                                    <i class="fas fa-user-graduate me-1"></i>Student
                                </label>
                            </div>
                            <div class="form-check me-4 mb-2">
                                <input class="form-check-input" type="radio" name="role" id="role_professional" value="professional" <?= isset($_POST['role']) && $_POST['role'] === 'professional' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="role_professional">
                                    <i class="fas fa-briefcase me-1"></i>Professional
                                </label>
                            </div>
                            
                        </div>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-user-plus me-2"></i>Register
                        </button>
                    </div>
                </form>
            </div>
            <div class="card-footer text-center">
                <p class="mb-0">Already have an account? <a href="index.php?page=login" class="text-decoration-none">Login here</a></p>
            </div>
        </div>
    </div>
</div>
