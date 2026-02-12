<?php
require 'header.php';
require '../config/database.php';
$db = (new Database())->getConnection();
$stmt = $db->prepare("SELECT user_type, COUNT(*) as total FROM users WHERE user_type IN ('student', 'parent') GROUP BY user_type");
$stmt->execute();
$counts = ['student' => 0, 'parent' => 0];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $counts[$row['user_type']] = $row['total'];
}
$totalStudents = $counts['student'];
$totalParents = $counts['parent'];
$stmt = $db->prepare("SELECT COUNT(*) FROM users WHERE user_type = 'tutor'");
$stmt->execute();
$totalTutors = $stmt->fetchColumn();
$stmt = $db->prepare("
    SELECT u.id, u.first_name, u.last_name, u.email, u.created_at, tp.verification_status, tp.education_level
    FROM tutor_profiles tp
    JOIN users u ON u.id = tp.user_id
    WHERE tp.verification_status = 'pending'
");
$stmt->execute();
$pendingTutors = $stmt->fetchAll(PDO::FETCH_ASSOC);
$pendingVerifications = count($pendingTutors);
$stmt = $db->prepare("SELECT COUNT(*) FROM sessions WHERE status = 'completed'");
$stmt->execute();
$completedSessions = $stmt->fetchColumn();
$stmt = $db->prepare("SELECT COUNT(*) FROM sessions WHERE status = 'pending'");
$stmt->execute();
$pendingSessions = $stmt->fetchColumn();
$stmt = $db->prepare("
    SELECT SUM(commission_amount) 
    FROM sessions 
    WHERE status = 'completed' OR status = 'confirmed'
");

$stmt->execute();
$totalCommission = $stmt->fetchColumn() ?? 0;
function timeAgo($datetime)
{
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;
    if ($diff < 60) {
        return 'Just now';
    } elseif ($diff < 3600) {
        return floor($diff / 60) . ' min ago';
    } elseif ($diff < 86400) {
        return floor($diff / 3600) . ' hours ago';
    } elseif ($diff < 604800) {
        return floor($diff / 86400) . ' days ago';
    } elseif ($diff < 2419200) {
        return floor($diff / 604800) . ' weeks ago';
    } else {
        return date("M d, Y", $timestamp); 
    }
}
?>
<style>
    .nav-link.active_dash {
        background-color: #0d6efd;
        color: #fff !important;
        font-weight: bold;
        border-radius: 0.375rem;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        transition: background-color 0.3s ease;
    }
    .nav-link.active_dash i {
        color: #fff !important;
    }
</style>
<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content py-4">
        <h4 class="text-center mb-4 text-primary">Admin Overview Dashboard</h4>
        <div class="row g-4">
            <div class="col-md-6 col-xl-4  mb-3">
                <div class="card text-white h-100 shadow"
                    style="background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%)">
                    <div class="card-body d-flex align-items-center">
                        <i class="fas fa-users fa-2x me-3"></i>
                        <div class="" style="margin-left: 20px">
                            <h6 class="mb-1 text-white"><span
                                    style="font-size: 18px;"><?php echo $totalStudents + $totalParents; ?></span>
                                Students / Parents</h6>
                            <h4 class="text-white"><?php echo $totalStudents; ?> students, <?php echo $totalParents; ?>
                                parents</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4 mb-3">
                <div class="card text-white h-100 shadow"
                    style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%)">
                    <div class="card-body d-flex align-items-center">
                        <i class="fas fa-chalkboard-teacher fa-2x me-3"></i>
                        <div style="margin-left: 20px">
                            <h6 class="mb-1">Total Tutors</h6>
                            <h4><?php echo $totalTutors; ?></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4  mb-3">
                <div class="card text-white h-100 shadow"
                    style="background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%)">
                    <div class="card-body d-flex align-items-center">
                        <i class="fas fa-user-clock fa-2x me-3"></i>
                        <div style="margin-left: 20px">
                            <h6 class="mb-1">Pending Tutor Verifications</h6>
                            <h4><?php echo $pendingVerifications; ?></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4">
                <div class="card text-white h-100 shadow"
                    style="background: linear-gradient(135deg, #56ccf2 0%, #2f80ed 100%)">
                    <div class="card-body d-flex align-items-center">
                        <i class="fas fa-check-circle fa-2x me-3"></i>
                        <div style="margin-left: 20px">
                            <h6 class="mb-1">Completed Sessions</h6>
                            <h4><?php echo $completedSessions; ?></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4">
                <div class="card text-white h-100 shadow"
                    style="background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%)">
                    <div class="card-body d-flex align-items-center">
                        <i class="fas fa-spinner fa-2x me-3 fa-spin"></i>
                        <div style="margin-left: 20px">
                            <h6 class="mb-1">Pending Sessions</h6>
                            <h4><?php echo $pendingSessions; ?></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4">
                <div class="card text-white h-100 shadow"
                    style="background: linear-gradient(135deg, #000428 0%, #004e92 100%)">
                    <div class="card-body d-flex align-items-center">
                        <i class="fas fa-coins fa-2x me-3"></i>
                        <div style="margin-left: 20px">
                            <h6 class="mb-1">Payed Commission</h6>
                            <h4>RWF <?php echo number_format($totalCommission); ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php if ($pendingVerifications > 0): ?>
            <div class="row mt-5">
                <div class="col-5">
                    <div class="card border-0 shadow">
                        <div
                            class="card-header bg-warning text-dark fw-bold d-flex align-items-center justify-content-between">
                            <span><i class="fas fa-user-clock me-2"></i> Pending Tutor Verifications</span>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Tutor</th>
                                        <th>Email</th>
                                        <th>Education</th>
                                        <th>Phone</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($pendingTutors as $index => $tutor): ?>
                                        <tr>
                                            <td><?php echo $index + 1; ?></td>
                                            <td><?php echo htmlspecialchars($tutor['first_name'] . ' ' . $tutor['last_name']); ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($tutor['email']); ?></td>
                                            <td><?php echo htmlspecialchars($tutor['education_level'] ?? 'Not specified'); ?>
                                            </td>
                                            <td><?php echo timeAgo($tutor['created_at']); ?></td>

                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="user-details.php?id=<?php echo $tutor['id']; ?>"
                                                        class="btn btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <button class="btn btn-success"
                                                        onclick="verifyTutor(<?php echo $tutor['id']; ?>, 'approved')">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                    <button class="btn btn-danger"
                                                        onclick="verifyTutor(<?php echo $tutor['id']; ?>, 'rejected')">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <script>
            function verifyTutor(tutorId, status) {
                const action = status === 'approved' ? 'approve' : 'reject';

                Swal.fire({
                    title: `${action.charAt(0).toUpperCase() + action.slice(1)} Tutor?`,
                    text: `Are you sure you want to ${action} this tutor application?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: status === 'approved' ? '#28a745' : '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: `Yes, ${action} it!`
                }).then((result) => {
                    if (result.isConfirmed) {
                        // AJAX call to update tutor verification status
                        fetch('verify-tutor.php', {

                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                tutor_id: tutorId,
                                status: status
                            })
                        })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    Swal.fire({
                                        title: 'Success!',
                                        text: `Tutor ${action}ed successfully.`,
                                        icon: 'success'
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire('Error!', data.message || 'Something went wrong.', 'error');
                                }
                            })
                            .catch(error => {
                                Swal.fire('Error!', 'Network error occurred.', 'error');
                            });
                    }
                });
            }
        </script>
        <?php require 'footer.php'; ?>