<?php
require 'header.php';
require_once '../config/database.php';

$db = new Database();
$conn = $db->getConnection();

// Fetch tutors (users with user_type 'tutor' and status 1)
$stmt = $conn->prepare("SELECT id, first_name, last_name FROM users WHERE user_type = 'tutor' AND status = 1");
$stmt->execute();
$tutors = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch subject categories and subjects
$stmt = $conn->prepare("
    SELECT sc.id AS category_id, sc.name AS category_name, s.id AS subject_id, s.name AS subject_name
    FROM subject_categories sc
    LEFT JOIN subjects s ON s.category_id = sc.id AND s.status = 1
    WHERE sc.status = 1
    ORDER BY sc.sort_order, s.name
");
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$categories = [];
foreach ($rows as $row) {
    $catId = $row['category_id'];
    if (!isset($categories[$catId])) {
        $categories[$catId] = [
            'name' => $row['category_name'],
            'subjects' => []
        ];
    }
    if ($row['subject_id']) {
        $categories[$catId]['subjects'][] = [
            'id' => $row['subject_id'],
            'name' => $row['subject_name']
        ];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tutor_id'])) {
    $user_id = $_POST['tutor_id'];
    $subjects = $_POST['subjects'] ?? [];

    // Get tutor_profile id
    $stmt = $conn->prepare("SELECT id FROM tutor_profiles WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $tutor_profile_id = $stmt->fetchColumn();

    if (!$tutor_profile_id) {
        echo '<div class="alert alert-danger">Tutor profile not found for this user.</div>';
    } else {
        // Delete old assignments
        $del = $conn->prepare("DELETE FROM tutor_subjects WHERE tutor_id = ?");
        $del->execute([$tutor_profile_id]);

        $insert = $conn->prepare("INSERT INTO tutor_subjects (tutor_id, subject_id, proficiency_level, created_at) VALUES (?, ?, ?, NOW())");

        foreach ($subjects as $subject_id => $data) {
            if (!isset($data['checked']) || $data['checked'] != '1') {
                continue; // subject not checked
            }
            $proficiency = trim($data['proficiency'] ?? '');
            if ($proficiency === '') {
                continue; // no proficiency given
            }
            $insert->execute([$tutor_profile_id, $subject_id, $proficiency]);
        }
        echo '<div class="alert alert-success">Subjects assigned successfully to tutor.</div>';
    }
}


// Fetch all tutor subject assignments
$stmt = $conn->prepare("
    SELECT ts.tutor_id, ts.subject_id, ts.proficiency_level, u.first_name, u.last_name, s.name AS subject_name
    FROM tutor_subjects ts
    JOIN tutor_profiles tp ON ts.tutor_id = tp.id
    JOIN users u ON tp.user_id = u.id
    JOIN subjects s ON ts.subject_id = s.id
    ORDER BY u.first_name, u.last_name, s.name
");
$stmt->execute();
$assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);

$tutorAssignments = [];
foreach ($assignments as $a) {
    $tutorId = $a['tutor_id'];
    $tutorName = $a['first_name'] . ' ' . $a['last_name'];
    if (!isset($tutorAssignments[$tutorId])) {
        $tutorAssignments[$tutorId] = [
            'name' => $tutorName,
            'subjects' => []
        ];
    }
    $tutorAssignments[$tutorId]['subjects'][] = [
        'name' => $a['subject_name'],
        'proficiency' => $a['proficiency_level']
    ];
}
?>

<style>
    .modal-body {
        max-height: 70vh; /* Limit height */
        overflow-y: auto; /* Add scrolling */
    }
</style>

<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content py-4">
        <h2 class="mb-4">Assign Subjects to Tutor</h2>
        <button type="button" class="btn btn-primary mb-4" data-bs-toggle="modal" data-bs-target="#assignModal">
            Assign Subjects to Tutor
        </button>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-secondary">
                    <tr>
                        <th>Tutor Name</th>
                        <th>Assigned Subjects & Proficiency</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($tutorAssignments) === 0): ?>
                        <tr>
                            <td colspan="2" class="text-center">No tutor subject assignments found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($tutorAssignments as $tutor): ?>
                            <tr>
                                <td><?= htmlspecialchars($tutor['name']) ?></td>
                                <td>
                                    <ul class="list-unstyled mb-0">
                                        <?php foreach ($tutor['subjects'] as $sub): ?>
                                            <li>
                                                <strong><?= htmlspecialchars($sub['name']) ?></strong>
                                                — <em><?= htmlspecialchars($sub['proficiency']) ?></em>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="modal fade" id="assignModal" tabindex="-1" aria-labelledby="assignModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content">
                    <form method="post" id="assignForm">
                        <div class="modal-header">
                            <h5 class="modal-title" id="assignModalLabel">Assign Subjects to Tutor</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="tutor_id_modal" class="form-label">Select Tutor</label>
                                <select name="tutor_id" id="tutor_id_modal" class="form-select" required>
                                    <option value="">-- Select Tutor --</option>
                                    <?php foreach ($tutors as $tutor): ?>
                                        <option value="<?= htmlspecialchars($tutor['id']) ?>">
                                            <?= htmlspecialchars($tutor['first_name'] . ' ' . $tutor['last_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <?php foreach ($categories as $catId => $category): ?>
                                <fieldset class="border rounded p-3 mb-3">
                                    <legend class="float-none w-auto px-2"><?= htmlspecialchars($category['name']) ?></legend>
                                    <?php if (count($category['subjects']) > 0): ?>
                                        <div class="row">
                                            <?php foreach ($category['subjects'] as $subject): ?>
                                                <div class="col-md-6 mb-2">
                                                    <div class="form-check">
                                                        <input
                                                            class="form-check-input subject-checkbox"
                                                            type="checkbox"
                                                            id="subject_<?= $subject['id'] ?>"
                                                            data-subject-id="<?= $subject['id'] ?>"
                                                            name="subjects[<?= $subject['id'] ?>][checked]"
                                                            value="1"
                                                        >
                                                        <label class="form-check-label" for="subject_<?= $subject['id'] ?>">
                                                            <?= htmlspecialchars($subject['name']) ?>
                                                        </label>
                                                    </div>
                                                    <input
                                                        type="text"
                                                        name="subjects[<?= $subject['id'] ?>][proficiency]"
                                                        class="form-control mt-1 subject-proficiency"
                                                        placeholder="Proficiency (e.g. Beginner)"
                                                        disabled
                                                    >
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <p class="text-muted">No active subjects in this category.</p>
                                    <?php endif; ?>
                                </fieldset>
                            <?php endforeach; ?>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success">Save Assignments</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script>
            document.querySelectorAll('.subject-checkbox').forEach(cb => {
                cb.addEventListener('change', e => {
                    const subjId = e.target.dataset.subjectId;
                    const profInput = document.querySelector('input[name="subjects[' + subjId + '][proficiency]"]');
                    if (e.target.checked) {
                        profInput.disabled = false;
                        profInput.required = true;
                        profInput.focus();
                    } else {
                        profInput.disabled = true;
                        profInput.required = false;
                        profInput.value = '';
                    }
                });
            });
        </script>

<?php require 'footer.php'; ?>
