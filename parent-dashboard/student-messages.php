<link href="../img/iconiganow.png" rel="icon">
<?php
require 'header.php'; // This outputs your page header, CSS, JS, etc.
require_once '../config/Database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$database = new Database();
$conn = $database->getConnection();

// Check if database connection was successful
if ($conn === null) {
    // In a production environment, you might log this error and show a generic message.
    die("Database connection failed. Please check config/database.php and database credentials.");
}


$upload_base_path = '../uploads/';

// Fetch recent partners (users with whom messages have been exchanged)
$recent_partners_query = "
    SELECT u.id, u.first_name, u.last_name, u.profile_image, u.email, u.user_type, MAX(m.created_at) AS last_message_time
    FROM users u
    JOIN messages m ON ( (m.sender_id = u.id AND m.receiver_id = ?) OR (m.receiver_id = u.id AND m.sender_id = ?) )
    WHERE u.id != ? AND m.is_deleted = 0 -- Exclude deleted messages from consideration for recent partners
    GROUP BY u.id, u.first_name, u.last_name, u.profile_image, u.email, u.user_type
    ORDER BY last_message_time DESC"; // Order by last message time for recent chats

try {
    $recent_partners_stmt = $conn->prepare($recent_partners_query);
    $recent_partners_stmt->execute([$user_id, $user_id, $user_id]);
    $recent_partners = $recent_partners_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error fetching recent partners: " . $e->getMessage());
    $recent_partners = [];
}

$chatted_user_ids = array_column($recent_partners, 'id');

// Fetch other potential chat partners (from sessions, excluding already chatted users and self)
$placeholders = '';
$other_users_params = [$user_id, $user_id, $user_id]; // Parameters for the WHERE clause (s.tutor_id = ? AND u.id != ?)

if (!empty($chatted_user_ids)) {
    $placeholders = implode(',', array_fill(0, count($chatted_user_ids), '?'));
    $other_users_query = "
        SELECT DISTINCT u.id, u.first_name, u.last_name, u.profile_image, u.email, u.user_type, NULL AS last_message_time
        FROM users u
        INNER JOIN sessions s ON (u.id = s.student_id AND s.tutor_id = ?) OR (u.id = s.tutor_id AND s.student_id = ?)
        WHERE u.id != ? AND u.id NOT IN ($placeholders)
        ORDER BY u.first_name, u.last_name";
    // Merge params: first three for sessions JOIN and WHERE u.id != ?, then the chatted IDs for NOT IN
    $other_users_params = array_merge($other_users_params, $chatted_user_ids);
} else {
    $other_users_query = "
        SELECT DISTINCT u.id, u.first_name, u.last_name, u.profile_image, u.email, u.user_type, NULL AS last_message_time
        FROM users u
        INNER JOIN sessions s ON (u.id = s.student_id AND s.tutor_id = ?) OR (u.id = s.tutor_id AND s.student_id = ?)
        WHERE u.id != ?
        ORDER BY u.first_name, u.last_name";
}

try {
    $other_users_stmt = $conn->prepare($other_users_query);
    $other_users_stmt->execute($other_users_params);
    $other_users = $other_users_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error fetching other users: " . $e->getMessage());
    $other_users = [];
}


// Merge and deduplicate all partners
$all_partners_raw = array_merge($recent_partners, $other_users);
$unique_partners = [];
$seen_ids = [];
foreach ($all_partners_raw as $partner) {
    if (!in_array($partner['id'], $seen_ids)) {
        $unique_partners[] = $partner;
        $seen_ids[] = $partner['id'];
    }
}

// Sort unique partners: first by last_message_time (descending), then by name (ascending)
usort($unique_partners, function($a, $b) {
    $timeA = $a['last_message_time'] ? strtotime($a['last_message_time']) : 0;
    $timeB = $b['last_message_time'] ? strtotime($b['last_message_time']) : 0;

    if ($timeA == $timeB) {
        return strcmp($a['first_name'], $b['first_name']);
    }
    return $timeB - $timeA; // Descending order for time (most recent first)
});


// Determine which user to chat with initially
$chat_with_id = 0;
$chat_partner_name = "Select a User";
$chat_partner_profile_image = "default-avatar.png";

if (isset($_GET['chat_with'])) {
    $chat_with_id = (int) $_GET['chat_with'];
    // Find the partner details for the selected chat_with_id
    foreach ($unique_partners as $partner) {
        if ($partner['id'] === $chat_with_id) {
            $chat_partner_name = htmlspecialchars($partner['first_name'] . ' ' . $partner['last_name']);
            $chat_partner_profile_image = htmlspecialchars($partner['profile_image'] ?: 'default-avatar.png');
            break;
        }
    }
} elseif (!empty($unique_partners)) {
    // If no specific chat_with is provided, default to the first user in the sorted list
    $chat_with_id = $unique_partners[0]['id'];
    $chat_partner_name = htmlspecialchars($unique_partners[0]['first_name'] . ' ' . $unique_partners[0]['last_name']);
    $chat_partner_profile_image = htmlspecialchars($unique_partners[0]['profile_image'] ?: 'default-avatar.png');
}

$messages = [];
if ($chat_with_id > 0) {
    // Fetch messages between the current user and the selected chat partner
    $messages_query = "
        SELECT m.*, u.first_name, u.last_name
        FROM messages m
        JOIN users u ON m.sender_id = u.id
        WHERE (m.sender_id = ? AND m.receiver_id = ?) OR (m.sender_id = ? AND m.receiver_id = ?)
        ORDER BY m.created_at ASC";

    try {
        $messages_stmt = $conn->prepare($messages_query);
        $messages_stmt->execute([$user_id, $chat_with_id, $chat_with_id, $user_id]);
        $messages = $messages_stmt->fetchAll(PDO::FETCH_ASSOC);

        // Mark messages as read for the current user from the other user
        $mark_read = $conn->prepare("
            UPDATE messages SET is_read = 1, read_at = NOW()
            WHERE sender_id = ? AND receiver_id = ? AND is_read = 0");
        $mark_read->execute([$chat_with_id, $user_id]);

    } catch (PDOException $e) {
        error_log("Error fetching messages or marking as read: " . $e->getMessage());
        $messages = [];
    }
}
?>

<style>
    /* Styling as provided in your original code */
    .chat-container {
        display: flex;
        height: calc(100vh - 120px); /* Adjust height based on header/footer */
        border: 1px solid #e0e0e0;
        border-radius: 12px;
        overflow: hidden;
        background-color: #fcfcfc;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }
    .chat-sidebar {
        width: 300px; /* Wider sidebar */
        border-right: 1px solid #e0e0e0;
        overflow-y: auto;
        background: #f8f9fa;
        padding: 10px 0;
        flex-shrink: 0;
    }
    .chat-sidebar .sidebar-header {
        padding: 15px 20px;
        font-size: 1.1rem;
        font-weight: bold;
        color: #343a40;
        border-bottom: 1px solid #e9ecef;
        margin-bottom: 10px;
    }
    .chat-sidebar .user-item {
        padding: 12px 20px;
        border-bottom: 1px solid #f0f0f0;
        cursor: pointer;
        display: flex;
        align-items: center;
        text-decoration: none;
        color: #343a40;
        transition: background-color 0.2s ease, color 0.2s ease;
    }
    .chat-sidebar .user-item:hover {
        background: #e9ecef;
    }
    .chat-sidebar .user-item.active {
        background: #007bff; /* Primary blue for active chat */
        color: #fff;
        font-weight: 600;
        border-color: #007bff;
    }
    .chat-sidebar .user-item.active .text-muted {
        color: rgba(255, 255, 255, 0.8) !important;
    }
    .chat-sidebar .user-item img {
        width: 48px; /* Larger profile images */
        height: 48px;
        border-radius: 50%;
        margin-right: 15px;
        object-fit: cover;
        border: 2px solid #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .chat-sidebar .user-item.active img {
        border-color: #fff;
    }
    .chat-sidebar .user-name {
        font-size: 1rem;
        font-weight: 500;
    }
    .chat-sidebar .user-type {
        font-size: 0.85rem;
        color: #6c757d;
    }
    .chat-sidebar .user-item.active .user-type {
        color: rgba(255, 255, 255, 0.7) !important;
    }
    .chat-main {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .chat-header {
        padding: 15px 20px;
        border-bottom: 1px solid #e0e0e0;
        background-color: #ffffff;
        display: flex;
        align-items: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        flex-shrink: 0;
    }
    .chat-header img {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        margin-right: 15px;
        object-fit: cover;
    }
    .chat-header h5 {
        margin: 0;
        font-family: 'Nunito', sans-serif;
        font-weight: 600;
        color: #343a40;
    }
    .chat-messages {
        flex-grow: 1;
        padding: 20px;
        overflow-y: auto;
        background: #eef1f5; /* Light background for messages */
        display: flex;
        flex-direction: column;
    }
    .chat-message {
        max-width: 70%; /* Wider messages */
        margin-bottom: 12px;
        padding: 12px 18px;
        border-radius: 20px;
        clear: both;
        word-wrap: break-word;
        position: relative;
        font-size: 0.95rem;
        line-height: 1.4;
    }
    .chat-message.sent {
        background: #007bff; /* Primary blue for sent */
        color: #fff;
        align-self: flex-end; /* Align to right */
        border-bottom-right-radius: 5px; /* Sharper corner on sender side */
    }
    .chat-message.received {
        background: #ffffff; /* White for received */
        color: #212529;
        align-self: flex-start; /* Align to left */
        border: 1px solid #e9ecef;
        border-bottom-left-radius: 5px; /* Sharper corner on receiver side */
    }
    .chat-message small {
        display: block;
        margin-top: 5px;
        font-size: 0.75rem;
        opacity: 0.8;
        text-align: right;
    }
    .chat-message.received small {
        text-align: left;
    }
    .chat-input {
        padding: 15px 20px;
        border-top: 1px solid #e0e0e0;
        background: #ffffff;
        display: flex;
        gap: 10px;
        flex-shrink: 0;
    }
    .chat-input textarea {
        flex-grow: 1;
        resize: none;
        border-radius: 25px; /* More rounded */
        padding: 12px 20px;
        border: 1px solid #ced4da;
        font-size: 1rem;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .chat-input textarea:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        outline: none;
    }
    .chat-input button {
        border-radius: 25px;
        padding: 10px 20px;
        font-weight: 500;
        transition: transform 0.2s ease;
    }
    .chat-input button:hover {
        transform: translateY(-1px);
    }
    .message-actions {
        position: absolute;
        top: 5px;
        right: 10px;
        font-size: 16px;
        cursor: pointer;
        opacity: 0; /* Hidden by default */
        transition: opacity 0.2s ease;
    }
    .chat-message:hover .message-actions {
        opacity: 1; /* Visible on message hover */
    }
    .chat-message.sent .message-actions button {
        color: rgba(255, 255, 255, 0.7);
        background: transparent;
        border: none;
    }
    .chat-message.sent .message-actions button:hover {
        color: #fff;
    }
    .chat-message.received .message-actions button {
        color: rgba(0, 0, 0, 0.4);
        background: transparent;
        border: none;
    }
    .chat-message.received .message-actions button:hover {
        color: #000;
    }
    .dropdown-menu.message-dropdown {
        min-width: 120px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .dropdown-menu.message-dropdown .dropdown-item {
        padding: 8px 15px;
        font-size: 0.9rem;
    }
    .dropdown-menu.message-dropdown .dropdown-item:hover {
        background-color: #f0f0f0;
    }
    .nav-link.active_messag {
        background-color: #ffc107; /* A distinct color for tutor panel active link, e.g., Bootstrap warning yellow */
        color: #212529 !important; /* Dark text for contrast */
        font-weight: bold;
        border-radius: 0.375rem;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        transition: background-color 0.3s ease;
    }
    .nav-link.active_messag i {
        color: #212529 !important;
    }
    @media (max-width: 768px) {
        .chat-container {
            flex-direction: column;
            height: calc(100vh - 100px); /* Adjust for smaller screens */
        }
        .chat-sidebar {
            width: 100%;
            height: 200px; /* Fixed height for sidebar on mobile */
            border-right: none;
            border-bottom: 1px solid #e0e0e0;
        }
        .chat-main {
            height: calc(100% - 200px); /* Remaining height for chat area */
        }
        .chat-message {
            max-width: 90%;
        }
        .chat-input {
            flex-wrap: wrap;
        }
        .chat-input textarea {
            width: 100%;
            margin-bottom: 10px;
        }
        .chat-input button {
            flex-grow: 1;
        }
    }
</style>

<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content py-4">
        <h3 class="mb-4 text-primary" style="font-family: 'Nunito', sans-serif;"><i class="fas fa-comments me-2"></i>Tutor Chat</h3>
        <div class="chat-container shadow-lg">
            <div class="chat-sidebar" id="chat-sidebar">
                <div class="sidebar-header">My Conversations</div>
                <?php if (empty($unique_partners)): ?>
                    <p class="p-3 text-muted text-center">No contacts to chat with yet.</p>
                <?php else: ?>
                    <?php foreach ($unique_partners as $partner):
                        $active = ($partner['id'] === $chat_with_id) ? 'active' : '';
                        $profile_img_src = $upload_base_path . ($partner['profile_image'] ?: 'default-avatar.png');
                        ?>
                        <a href="?chat_with=<?= $partner['id'] ?>" class="user-item <?= $active ?>">
                            <img src="<?= htmlspecialchars($profile_img_src) ?>" alt="Profile"
                                onerror="this.onerror=null;this.src='<?= htmlspecialchars($upload_base_path . 'default-avatar.png') ?>';">
                            <div>
                                <div class="user-name"><?= htmlspecialchars($partner['first_name'] . ' ' . $partner['last_name']) ?></div>
                                <div class="user-type text-muted"><?= htmlspecialchars(ucfirst($partner['user_type'])) ?></div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div class="chat-main">
                <div class="chat-header">
                    <img src="<?= htmlspecialchars($upload_base_path . $chat_partner_profile_image) ?>" alt="Partner Profile"
                        onerror="this.onerror=null;this.src='<?= htmlspecialchars($upload_base_path . 'default-avatar.png') ?>';">
                    <h5><?= $chat_partner_name ?></h5>
                </div>
                <div class="chat-messages" id="chat-messages">
                    <?php if ($chat_with_id === 0): ?>
                        <div class="p-3 text-center text-muted">Select a user from the left to start chatting.</div>
                    <?php elseif (empty($messages)): ?>
                        <p class="text-muted text-center">No messages yet. Say hi!</p>
                    <?php else: ?>
                        <?php foreach ($messages as $msg):
                            $sent = ($msg['sender_id'] == $user_id);
                            $cls = $sent ? 'sent' : 'received';
                            ?>
                            <div class="chat-message <?= $cls ?>" data-message-id="<?= $msg['id'] ?>">
                                <?php if ($msg['is_deleted']): ?>
                                    <em class="text-muted">This message was deleted.</em>
                                <?php else: ?>
                                    <?= nl2br(htmlspecialchars($msg['message'])) ?>
                                    <?php if (!empty($msg['attachment_url'])): ?>
                                        <?php
                                        $attachment_path = $upload_base_path . htmlspecialchars($msg['attachment_url']);
                                        $attachment_ext = strtolower(pathinfo($msg['attachment_url'], PATHINFO_EXTENSION));
                                        $is_image = in_array($attachment_ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                        ?>
                                        <div class="mt-2">
                                            <?php if ($is_image): ?>
                                                <a href="<?= $attachment_path ?>" target="_blank" class="d-inline-block">
                                                    <img src="<?= $attachment_path ?>" alt="Attachment" class="img-fluid rounded" style="max-width: 150px; height: auto; border: 1px solid rgba(0,0,0,0.1);"
                                                        onerror="this.onerror=null;this.src='https://placehold.co/150x100/e0e0e0/333333?text=Image+Error';">
                                                </a>
                                            <?php else: ?>
                                                <a href="<?= $attachment_path ?>" target="_blank" class="small <?= $sent ? 'text-white-50' : 'text-muted' ?> text-decoration-underline">
                                                    <i class="fas fa-paperclip me-1"></i> View Attachment (<?= strtoupper($attachment_ext) ?>)
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <small class="<?= $sent ? 'text-white-50' : 'text-muted' ?>"><?= date('M j, Y g:i A', strtotime($msg['created_at'])) ?></small>
                                <?php if (!$msg['is_deleted'] && $sent): ?>
                                    <div class="message-actions dropdown">
                                        <button class="btn btn-sm p-0" type="button"
                                            id="dropdownMenuButton<?= $msg['id'] ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end message-dropdown" aria-labelledby="dropdownMenuButton<?= $msg['id'] ?>">
                                            <li><a class="dropdown-item btn-delete-message text-danger" href="#" data-id="<?= $msg['id'] ?>"><i class="fas fa-trash-alt me-2"></i>Delete</a></li>
                                        </ul>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <?php if ($chat_with_id > 0): ?>
                    <form id="chat-form" class="chat-input" method="POST" enctype="multipart/form-data">
                        <textarea id="message-input" name="message" rows="2" placeholder="Type your message..." class="form-control"></textarea>
                        <input type="file" id="attachment-input" name="attachment" style="display:none;" accept="image/*,.pdf,.doc,.docx">
                        <button type="button" id="attach-btn" class="btn btn-outline-secondary" title="Attach a file"><i
                                class="fas fa-paperclip"></i></button>
                        <button type="submit" class="btn btn-primary">Send <i class="fas fa-paper-plane ms-1"></i></button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const chatMessagesContainer = document.getElementById('chat-messages');
    const messageInput = document.getElementById('message-input');
    const attachmentInput = document.getElementById('attachment-input');
    const attachBtn = document.getElementById('attach-btn');
    const chatForm = document.getElementById('chat-form');

    function scrollToBottom() {
        if (chatMessagesContainer) {
            chatMessagesContainer.scrollTop = chatMessagesContainer.scrollHeight;
        }
    }

    if (attachBtn) {
        attachBtn.addEventListener('click', () => {
            attachmentInput.click();
        });
    }

    if (chatForm) {
        chatForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const message = messageInput.value.trim();
            if (!message && !attachmentInput.files.length) {
                Swal.fire('Error', 'Please enter a message or attach a file.', 'warning');
                return;
            }

            const formData = new FormData(chatForm);
            formData.append('receiver_id', <?= json_encode($chat_with_id) ?>);
            formData.append('sender_id', <?= json_encode($user_id) ?>); // Ensure sender_id is always present

            try {
                const response = await fetch('send-message.php', { // Assuming this path is correct for sending messages
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                if (result.success) {
                    messageInput.value = ''; // Clear message input
                    attachmentInput.value = ''; // Clear file input
                    location.reload(); // Reload to show new message
                } else {
                    Swal.fire('Error', result.message || 'Failed to send message.', 'error');
                }
            } catch (err) {
                Swal.fire('Error', 'Network error: ' + err.message, 'error');
            }
        });
    }

    // --- CRUCIAL CHANGE HERE ---
    document.querySelectorAll('.btn-delete-message').forEach(btn => {
        btn.addEventListener('click', async (e) => {
            e.preventDefault();
            // Get message ID from the data-id attribute on the <a> tag
            const messageId = e.currentTarget.dataset.id; // Use currentTarget to ensure we get the element with the listener

            const confirmDelete = await Swal.fire({
                title: 'Delete this message?',
                text: "This action cannot be undone. The message will be marked as deleted.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#dc3545', // Red for delete
                cancelButtonColor: '#6c757d'
            });

            if (confirmDelete.isConfirmed) {
                try {
                    const response = await fetch('delete-message.php', { // Ensure this path is correct
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        // Send 'id' instead of 'message_id' to match PHP's expectation
                        body: JSON.stringify({ id: messageId })
                    });
                    const result = await response.json();
                    if (result.success) {
                        const msgDiv = document.querySelector(`.chat-message[data-message-id="${messageId}"]`);
                        if (msgDiv) {
                            // Update the message content to show it's deleted
                            msgDiv.innerHTML = '<em class="text-muted">This message was deleted.</em>' +
                                                '<small class="' + (msgDiv.classList.contains('sent') ? 'text-white-50' : 'text-muted') + '">' +
                                                '<?= date('M j, Y g:i A', strtotime($msg['created_at'] ?? 'now')) ?>' + // Use current time or message time if available
                                                '</small>';
                            const actionsDiv = msgDiv.querySelector('.message-actions');
                            if (actionsDiv) actionsDiv.remove(); // Remove delete options
                        }
                        Swal.fire('Deleted!', 'Your message has been marked as deleted.', 'success');
                    } else {
                        Swal.fire('Error', result.message || 'Could not delete message.', 'error');
                    }
                } catch (err) {
                    Swal.fire('Error', 'Network error: ' + err.message, 'error');
                }
            }
        });
    });

    scrollToBottom(); // Scroll to bottom on page load
</script>

<?php
require 'footer.php'; // Assumed to include necessary closing HTML tags and scripts
?>