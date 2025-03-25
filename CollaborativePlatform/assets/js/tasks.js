

document.addEventListener('DOMContentLoaded', function() {
   
    const taskStatusSelects = document.querySelectorAll('.task-status-select');
    
    taskStatusSelects.forEach(select => {
        select.addEventListener('change', function() {
            const taskId = this.getAttribute('data-task-id');
            const newStatus = this.value;
            
          
            const originalHtml = this.parentElement.innerHTML;
            this.parentElement.innerHTML = '<div class="spinner-border spinner-border-sm text-primary" role="status"><span class="visually-hidden">Loading...</span></div>';
            
            
            const formData = new FormData();
            formData.append('task_id', taskId);
            formData.append('status', newStatus);
            
            // Send AJAX request
            fetch(`${baseUrl}index.php?page=task_update_status`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                   
                    if (data.progress !== undefined) {
                        const progressBars = document.querySelectorAll('.progress-bar');
                        progressBars.forEach(bar => {
                            bar.style.width = data.progress + '%';
                            bar.setAttribute('aria-valuenow', data.progress);
                            bar.textContent = data.progress + '%';
                        });
                       
                        const progressTexts = document.querySelectorAll('.progress-text');
                        progressTexts.forEach(text => {
                            text.textContent = data.progress + '%';
                        });
                    }
                    
                    
                    const alertsContainer = document.querySelector('.alerts-container');
                    if (alertsContainer) {
                        const alert = document.createElement('div');
                        alert.className = 'alert alert-success alert-dismissible fade show';
                        alert.innerHTML = `
                            <i class="fas fa-check-circle me-2"></i> Task status updated successfully.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        `;
                        alertsContainer.appendChild(alert);
                        
                       
                        setTimeout(() => {
                            const bsAlert = new bootstrap.Alert(alert);
                            bsAlert.close();
                        }, 3000);
                    }
                    
                    
                    this.parentElement.innerHTML = originalHtml;
                    document.querySelector(`.task-status-select[data-task-id="${taskId}"]`).value = newStatus;
                    
                  
                    const statsContainer = document.querySelector('.task-stats');
                    if (statsContainer) {
                        fetch(`${baseUrl}index.php?page=project_view&id=${document.querySelector('input[name="project_id"]').value}&ajax=1`)
                            .then(response => response.text())
                            .then(html => {
                                const parser = new DOMParser();
                                const doc = parser.parseFromString(html, 'text/html');
                                const newStats = doc.querySelector('.task-stats');
                                if (newStats) {
                                    statsContainer.innerHTML = newStats.innerHTML;
                                }
                            });
                    }
                } else {
                    
                    alert('Error updating task status: ' + data.message);
                    this.parentElement.innerHTML = originalHtml;
                    document.querySelector(`.task-status-select[data-task-id="${taskId}"]`).value = newStatus;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while updating the task status.');
                this.parentElement.innerHTML = originalHtml;
            });
        });
    });
    
   
    const dueDateInput = document.getElementById('due_date');
    if (dueDateInput) {
        const today = new Date().toISOString().split('T')[0];
        
        
        if (window.location.href.includes('task_create')) {
            dueDateInput.min = today;
        }
    }
    
 
    const assigneeFilter = document.getElementById('assignee_filter');
    const taskItems = document.querySelectorAll('.task-item');
    
    if (assigneeFilter && taskItems.length > 0) {
        assigneeFilter.addEventListener('change', function() {
            const selectedAssignee = this.value;
            
            taskItems.forEach(item => {
                const assignee = item.getAttribute('data-assignee');
                
                if (selectedAssignee === 'all' || assignee === selectedAssignee) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }
   
    const statusFilter = document.getElementById('status_filter');
    
    if (statusFilter && taskItems.length > 0) {
        statusFilter.addEventListener('change', function() {
            const selectedStatus = this.value;
            
            taskItems.forEach(item => {
                const status = item.getAttribute('data-status');
                
                if (selectedStatus === 'all' || status === selectedStatus) {
                    item.style.display = item.style.display === 'none' && assigneeFilter && assigneeFilter.value !== 'all' && item.getAttribute('data-assignee') !== assigneeFilter.value ? 'none' : '';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }
    
   
    const taskDescription = document.getElementById('description');
    const charCounter = document.getElementById('char_counter');
    
    if (taskDescription && charCounter) {
        const maxLength = 500;
        
        taskDescription.addEventListener('input', function() {
            const currentLength = this.value.length;
            charCounter.textContent = `${currentLength}/${maxLength}`;
            
            if (currentLength > maxLength) {
                charCounter.classList.add('text-danger');
            } else {
                charCounter.classList.remove('text-danger');
            }
        });
        
       
        taskDescription.dispatchEvent(new Event('input'));
    }
    
    
    const taskColumns = document.querySelectorAll('.task-column');
    const draggableTasks = document.querySelectorAll('.draggable-task');
    
    if (taskColumns.length > 0 && draggableTasks.length > 0) {
        draggableTasks.forEach(task => {
            task.addEventListener('dragstart', function(e) {
                e.dataTransfer.setData('text/plain', this.id);
                this.classList.add('dragging');
            });
            
            task.addEventListener('dragend', function() {
                this.classList.remove('dragging');
            });
        });
        
        taskColumns.forEach(column => {
            column.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.classList.add('task-column-dragover');
            });
            
            column.addEventListener('dragleave', function() {
                this.classList.remove('task-column-dragover');
            });
            
            column.addEventListener('drop', function(e) {
                e.preventDefault();
                this.classList.remove('task-column-dragover');
                
                const taskId = e.dataTransfer.getData('text/plain');
                const task = document.getElementById(taskId);
                const newStatus = this.getAttribute('data-status');
                
                
                this.querySelector('.tasks-container').appendChild(task);
                
                const formData = new FormData();
                formData.append('task_id', task.getAttribute('data-task-id'));
                formData.append('status', newStatus);
                
                fetch(`${baseUrl}index.php?page=task_update_status`, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        alert('Error updating task status: ' + data.message);
                       
                        document.querySelector(`.task-column[data-status="${task.getAttribute('data-status')}"] .tasks-container`).appendChild(task);
                    } else {
                      
                        task.setAttribute('data-status', newStatus);
                        
                      
                        if (data.progress !== undefined) {
                            updateProgress(data.progress);
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while updating the task status.');
        
                    document.querySelector(`.task-column[data-status="${task.getAttribute('data-status')}"] .tasks-container`).appendChild(task);
                });
            });
        });
    }
    
   
    function updateProgress(progress) {
        const progressBars = document.querySelectorAll('.progress-bar');
        progressBars.forEach(bar => {
            bar.style.width = progress + '%';
            bar.setAttribute('aria-valuenow', progress);
            bar.textContent = progress + '%';
        });
        
        const progressTexts = document.querySelectorAll('.progress-text');
        progressTexts.forEach(text => {
            text.textContent = progress + '%';
        });
    }
});
