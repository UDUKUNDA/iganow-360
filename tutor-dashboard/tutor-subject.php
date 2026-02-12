<?php
require 'header.php';
require '../config/database.php';

$database = new Database();
$pdo = $database->getConnection();

// Load SweetAlert2
echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tutor_id = $_POST['tutor_id'];
    $subject_id = $_POST['subject_id'];
    $proficiency_level = $_POST['proficiency_level'];

    if ($tutor_id && $subject_id && $proficiency_level) {
        try {
            // Prevent duplicates
            $check = $pdo->prepare("SELECT * FROM tutor_subjects WHERE tutor_id = ? AND subject_id = ?");
            $check->execute([$tutor_id, $subject_id]);

            if ($check->rowCount() > 0) {
                echo "<script>
                    Swal.fire('Warning', 'This tutor already teaches that subject!', 'warning');
                </script>";
            } else {
                $stmt = $pdo->prepare("INSERT INTO tutor_subjects (tutor_id, subject_id, proficiency_level, created_at) VALUES (?, ?, ?, NOW())");
                $stmt->execute([$tutor_id, $subject_id, $proficiency_level]);

                echo "<script>
                    Swal.fire('Success', 'Tutor subject added successfully!', 'success');
                </script>";
            }
        } catch (PDOException $e) {
            echo "<script>
                Swal.fire('Error', 'Database error: " . addslashes($e->getMessage()) . "', 'error');
            </script>";
        }
    } else {
        echo "<script>
            Swal.fire('Warning', 'Please fill in all fields.', 'warning');
        </script>";
    }
}

// Fetch tutors: join tutor_profiles -> users
$tutors = $pdo->query("
    SELECT tp.id AS tutor_id, u.first_name, u.last_name
    FROM tutor_profiles tp
    JOIN users u ON tp.user_id = u.id
    ORDER BY u.first_name ASC
")->fetchAll(PDO::FETCH_ASSOC);

// Fetch active subjects
$subjects = $pdo->query("
    SELECT id, name
    FROM subjects
    WHERE status = 'active'
    ORDER BY name ASC
")->fetchAll(PDO::FETCH_ASSOC);

// Fetch tutor_subjects with joined names
$tutorSubjects = $pdo->query("
    SELECT ts.id, ts.proficiency_level, ts.created_at,
           CONCAT(u.first_name, ' ', u.last_name) AS tutor_name,
           s.name AS subject_name
    FROM tutor_subjects ts
    JOIN tutor_profiles tp ON ts.tutor_id = tp.id
    JOIN users u ON tp.user_id = u.id
    JOIN subjects s ON ts.subject_id = s.id
    ORDER BY ts.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content py-4">
        <h4 class="mb-4">Add Tutor Subject</h4>

        <form method="POST" class="mb-5">
            <div class="form-group">
                <label for="tutor_id">Select Tutor</label>
                <select name="tutor_id" id="tutor_id" class="form-control" required>
                    <option value="">-- Choose Tutor --</option>
                    <?php foreach ($tutors as $tutor): ?>
                        <option value="<?= $tutor['tutor_id'] ?>">
                            <?= htmlspecialchars($tutor['first_name'] . ' ' . $tutor['last_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="subject_id">Select Subject</label>
                <select name="subject_id" id="subject_id" class="form-control" required>
                    <option value="">-- Choose Subject --</option>
                    <?php foreach ($subjects as $subject): ?>
                        <option value="<?= $subject['id'] ?>"><?= htmlspecialchars($subject['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="proficiency_level">Proficiency Level</label>
                <select name="proficiency_level" id="proficiency_level" class="form-control" required>
                    <option value="">-- Choose Level --</option>
                    <option value="Beginner">Beginner</option>
                    <option value="Intermediate">Intermediate</option>
                    <option value="Advanced">Advanced</option>
                    <option value="Expert">Expert</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Add Tutor Subject</button>
        </form>

        <h4 class="mb-4">Tutor Subjects List</h4>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th>#</th>
                        <th>Tutor</th>
                        <th>Subject</th>
                        <th>Proficiency Level</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($tutorSubjects): ?>
                        <?php foreach ($tutorSubjects as $index => $row): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($row['tutor_name']) ?></td>
                                <td><?= htmlspecialchars($row['subject_name']) ?></td>
                                <td><?= htmlspecialchars($row['proficiency_level']) ?></td>
                                <td><?= $row['created_at'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center">No records found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
