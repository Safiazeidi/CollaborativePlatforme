<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">Project Discussion</h2>
                    <a href="index.php?page=project_view&id=<?= $project['id'] ?>" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-1"></i> Back to Project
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
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-comments me-2"></i>Team Messages</h5>
            </div>
            <div class="card-body">
                <div class="messages-container mb-4" id="messagesContainer">
                    <?php if (count($messages) > 0): ?>
                        <?php foreach ($messages as $message): ?>
                            <div class="message-item mb-3 <?= $message['sender_id'] == getCurrentUserId() ? 'message-mine' : '' ?>">
                                <div class="message-header d-flex justify-content-between">
                                    <div class="message-sender">
                                        <strong>
                                            <?= htmlspecialchars($message['first_name'] . ' ' . $message['last_name']) ?>
                                            <?= $message['sender_id'] == $project['owner_id'] ? ' <span class="badge bg-primary">Owner</span>' : '' ?>
                                        </strong>
                                    </div>
                                    <div class="message-time small text-muted">
                                        <?= date('M d, H:i', strtotime($message['sent_at'])) ?>
                                    </div>
                                </div>
                                <div class="message-content p-2 mt-1 rounded">
                                    <?= nl2br(htmlspecialchars($message['message'])) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <div class="mb-3">
                                <i class="fas fa-comments fa-3x text-muted"></i>
                            </div>
                            <p class="text-muted">No messages yet. Start the conversation!</p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <hr>
                
                <form id="messageForm">
                    <input type="hidden" id="project_id" name="project_id" value="<?= $project['id'] ?>">
                    <div class="mb-3">
                        <label for="message" class="form-label">New Message</label>
                        <textarea class="form-control" id="message" name="message" rows="3" required></textarea>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-1"></i> Send Message
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const messagesContainer = document.getElementById('messagesContainer');
    const messageForm = document.getElementById('messageForm');
    const messageInput = document.getElementById('message');
    const projectId = document.getElementById('project_id').value;
    
    // Auto-scroll to bottom of messages container
    function scrollToBottom() {
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }
    
    // Initialize scroll position
    scrollToBottom();
    
    // Send message via AJAX
    messageForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (messageInput.value.trim() === '') {
            return;
        }
        
        const formData = new FormData();
        formData.append('project_id', projectId);
        formData.append('message', messageInput.value);
        
        fetch('index.php?page=message_send', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Add the new message to the container
                const msgData = data.data;
                const messageItem = document.createElement('div');
                messageItem.className = 'message-item mb-3 message-mine';
                messageItem.innerHTML = `
                    <div class="message-header d-flex justify-content-between">
                        <div class="message-sender">
                            <strong>
                                ${msgData.first_name} ${msgData.last_name}
                                ${msgData.sender_id == <?= $project['owner_id'] ?> ? ' <span class="badge bg-primary">Owner</span>' : ''}
                            </strong>
                        </div>
                        <div class="message-time small text-muted">
                            ${new Date().toLocaleString('en-US', {month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit'})}
                        </div>
                    </div>
                    <div class="message-content p-2 mt-1 rounded">
                        ${msgData.message.replace(/\n/g, '<br>')}
                    </div>
                `;
                
                messagesContainer.appendChild(messageItem);
                scrollToBottom();
                
                // Clear the input
                messageInput.value = '';
            } else {
                alert('Error sending message. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error sending message. Please try again.');
        });
    });
    
    // Poll for new messages every 5 seconds
    let lastMessageId = <?= !empty($messages) ? end($messages)['id'] : 0 ?>;
    
    function pollNewMessages() {
        fetch(`index.php?page=messages&project_id=${projectId}&last_id=${lastMessageId}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.length > 0) {
                // Add new messages
                data.data.forEach(msgData => {
                    const messageItem = document.createElement('div');
                    messageItem.className = `message-item mb-3 ${msgData.sender_id == <?= getCurrentUserId() ?> ? 'message-mine' : ''}`;
                    messageItem.innerHTML = `
                        <div class="message-header d-flex justify-content-between">
                            <div class="message-sender">
                                <strong>
                                    ${msgData.first_name} ${msgData.last_name}
                                    ${msgData.sender_id == <?= $project['owner_id'] ?> ? ' <span class="badge bg-primary">Owner</span>' : ''}
                                </strong>
                            </div>
                            <div class="message-time small text-muted">
                                ${new Date(msgData.sent_at).toLocaleString('en-US', {month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit'})}
                            </div>
                        </div>
                        <div class="message-content p-2 mt-1 rounded">
                            ${msgData.message.replace(/\n/g, '<br>')}
                        </div>
                    `;
                    
                    messagesContainer.appendChild(messageItem);
                    lastMessageId = Math.max(lastMessageId, msgData.id);
                });
                
                scrollToBottom();
            }
        })
        .catch(error => {
            console.error('Error polling messages:', error);
        });
    }
    
    
    setInterval(pollNewMessages, 5000);
});
</script>
