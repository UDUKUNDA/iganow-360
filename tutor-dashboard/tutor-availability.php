<?php

require_once 'header.php';
require_once '../config/database.php';
// Ensure SweetAlert2 is loaded
echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';

$database = new Database();
$conn = $database->getConnection();
$user_id = $_SESSION['user_id'];

// Get tutor_profile id
$tutor_profile_stmt = $conn->prepare("SELECT id FROM tutor_profiles WHERE user_id = ?");
$tutor_profile_stmt->execute([$user_id]);
$tutor_profile = $tutor_profile_stmt->fetch(PDO::FETCH_ASSOC);
$tutor_id = $tutor_profile ? $tutor_profile['id'] : 0;

if (!$tutor_id) {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Access Denied',
            text: 'Tutor profile not found.'
        }).then(() => {
            window.location = 'dashboard.php';
        });
    </script>";
    exit();
}

// Handle Add/Update Availability
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save') {
    $day = $_POST['day_of_week'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];

    try {
        $check = $conn->prepare("SELECT id FROM tutor_availability WHERE tutor_id = ? AND day_of_week = ?");
        $check->execute([$tutor_id, $day]);

        if ($check->rowCount() > 0) {
            $stmt = $conn->prepare("UPDATE tutor_availability 
                SET start_time = ?, end_time = ?, is_available = 1, updated_at = NOW() 
                WHERE tutor_id = ? AND day_of_week = ?");
            $stmt->execute([$start_time, $end_time, $tutor_id, $day]);
            $msg = json_encode("Availability updated!");
        } else {
            $stmt = $conn->prepare("INSERT INTO tutor_availability 
                (tutor_id, day_of_week, start_time, end_time, is_available, created_at, updated_at) 
                VALUES (?, ?, ?, ?, 1, NOW(), NOW())");
            $stmt->execute([$tutor_id, $day, $start_time, $end_time]);
            $msg = json_encode("Availability added!");
        }

        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: $msg
            }).then(() => {
                window.location = 'tutor-availability.php';
            });
        </script>";
        exit();

    } catch (PDOException $e) {
        $errorMsg = json_encode("Database error: " . $e->getMessage());
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: $errorMsg
            }).then(() => {
                window.location = 'tutor-availability.php';
            });
        </script>";
        exit();
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $day = $_GET['delete'];
    try {
        $stmt = $conn->prepare("DELETE FROM tutor_availability WHERE tutor_id = ? AND day_of_week = ?");
        $stmt->execute([$tutor_id, $day]);

        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Deleted',
                text: 'Availability removed.'
            }).then(() => {
                window.location = 'tutor-availability.php';
            });
        </script>";
        exit();
    } catch (PDOException $e) {
        $errorMsg = json_encode("Error removing availability: " . $e->getMessage());
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: $errorMsg
            }).then(() => {
                window.location = 'tutor-availability.php';
            });
        </script>";
        exit();
    }
}

// Fetch current availability
$query = $conn->prepare("SELECT * FROM tutor_availability WHERE tutor_id = ? AND is_available = 1 ORDER BY FIELD(day_of_week, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday')");
$query->execute([$tutor_id]);
$availability = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    .nav-link.active_availability {
        background-color: rgb(3, 124, 40);
        color: #fff !important;
        font-weight: bold;
        border-radius: 0.375rem;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        transition: background-color 0.3s ease;
    }
    .nav-link.active_availability i {
        color: #fff !important;
    }
</style>

<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content py-4">
        <h2 class="mb-4">Manage Your Weekly Availability</h2>
        <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#availabilityModal">
            Add Availability
        </button>

        <?php if (count($availability) > 0): ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($availability as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['day_of_week']) ?></td>
                            <td><?= htmlspecialchars($row['start_time']) ?></td>
                            <td><?= htmlspecialchars($row['end_time']) ?></td>
                            <td>
                                <button class="btn btn-sm btn-warning"
                                    onclick="editAvailability('<?= $row['day_of_week'] ?>', '<?= $row['start_time'] ?>', '<?= $row['end_time'] ?>')">Edit</button>
                                <button class="btn btn-sm btn-danger"
                                    onclick="confirmDelete('<?= $row['day_of_week'] ?>')">Delete</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">No availability set yet.</div>
        <?php endif; ?>

        <!-- Modal Form -->
        <div class="modal fade" id="availabilityModal" tabindex="-1" aria-labelledby="availabilityModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form method="POST" class="modal-content">
                    <input type="hidden" name="action" value="save">
                    <div class="modal-header">
                        <h5 class="modal-title" id="availabilityModalLabel">Set Availability</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Day of Week</label>
                            <select name="day_of_week" class="form-select" id="daySelect" required>
                                <option value="">Select Day</option>
                                <?php
                                $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                                foreach ($days as $day) {
                                    echo "<option value='$day'>$day</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Start Time</label>
                            <input type="time" name="start_time" id="startTime" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>End Time</label>
                            <input type="time" name="end_time" id="endTime" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function editAvailability(day, start, end) {
                document.getElementById('daySelect').value = day;
                document.getElementById('startTime').value = start;
                document.getElementById('endTime').value = end;
                const modal = new bootstrap.Modal(document.getElementById('availabilityModal'));
                modal.show();
            }

            function confirmDelete(day) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you want to remove availability for " + day + "?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'tutor-availability.php?delete=' + day;
                    }
                });
            }
        </script>

        <?php include 'footer.php'; ?>