
document.addEventListener('DOMContentLoaded', function() {
   
    const progressBars = document.querySelectorAll('.progress-bar');
    progressBars.forEach(bar => {
        const width = bar.getAttribute('aria-valuenow') + '%';
        setTimeout(() => {
            bar.style.width = width;
        }, 200);
    });

 
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');

    if (startDateInput && endDateInput) {
        startDateInput.addEventListener('change', function() {
            if (endDateInput.value && new Date(startDateInput.value) > new Date(endDateInput.value)) {
                endDateInput.value = startDateInput.value;
            }
            endDateInput.min = startDateInput.value;
        });

        endDateInput.addEventListener('change', function() {
            if (startDateInput.value && new Date(endDateInput.value) < new Date(startDateInput.value)) {
                alert('End date cannot be before start date');
                endDateInput.value = startDateInput.value;
            }
        });

       
        if (startDateInput.value) {
            endDateInput.min = startDateInput.value;
        }
    }

   
    const memberSelect = document.getElementById('invite_member');
    const inviteForm = document.getElementById('invite_form');

    if (memberSelect && inviteForm) {
        memberSelect.addEventListener('change', function() {
            if (this.value) {
                document.getElementById('invite_button').disabled = false;
            } else {
                document.getElementById('invite_button').disabled = true;
            }
        });
    }

    
    const deleteProjectBtn = document.getElementById('delete_project_btn');
    if (deleteProjectBtn) {
        deleteProjectBtn.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this project? This action cannot be undone. All project data, including tasks, messages, and documents will be permanently deleted.')) {
                e.preventDefault();
            }
        });
    }

    
    const removeMemberBtns = document.querySelectorAll('.remove-member-btn');
    removeMemberBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to remove this member from the project?')) {
                e.preventDefault();
            }
        });
    });

    const projectSearchInput = document.getElementById('project_search');
    const projectCards = document.querySelectorAll('.project-card');

    if (projectSearchInput && projectCards.length) {
        projectSearchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            
            projectCards.forEach(card => {
                const title = card.querySelector('.card-title').textContent.toLowerCase();
                const description = card.querySelector('.card-text').textContent.toLowerCase();
                
                if (title.includes(searchTerm) || description.includes(searchTerm)) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }

    
    const statusSelect = document.getElementById('status');
    if (statusSelect) {
        statusSelect.addEventListener('change', function() {
            const progressSection = document.getElementById('progress_section');
            if (this.value === 'Completed') {
                if (progressSection) {
                    progressSection.classList.add('d-none');
                }
            } else {
                if (progressSection) {
                    progressSection.classList.remove('d-none');
                }
            }
        });
    }

    const projectMembersModal = document.getElementById('projectMembersModal');
    if (projectMembersModal) {
        const modal = new bootstrap.Modal(projectMembersModal);
        
       
        document.querySelectorAll('.view-members-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const projectId = this.getAttribute('data-project-id');
                const projectTitle = this.getAttribute('data-project-title');
                
                
                projectMembersModal.querySelector('.modal-title').textContent = 'Members of ' + projectTitle;
                
            
                const modalBody = projectMembersModal.querySelector('.modal-body');
                modalBody.innerHTML = `
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading members...</span>
                        </div>
                        <p class="mt-3">Loading project members...</p>
                    </div>
                `;
                
                
                modal.show();
                
                
                fetch(`${baseUrl}index.php?page=project_invite&id=${projectId}&ajax=1`)
                    .then(response => response.text())
                    .then(data => {
                        
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(data, 'text/html');
                        const membersList = doc.querySelector('.list-group');
                        
                        if (membersList) {
                            modalBody.innerHTML = '';
                            modalBody.appendChild(membersList.cloneNode(true));
                        } else {
                            modalBody.innerHTML = `
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i> No members found for this project.
                                </div>
                            `;
                        }
                    })
                    .catch(error => {
                        console.error('Error loading members:', error);
                        modalBody.innerHTML = `
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle me-2"></i> Error loading members. Please try again.
                            </div>
                        `;
                    });
            });
        });
    }
});
