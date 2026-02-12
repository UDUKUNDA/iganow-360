<?php
// debug_school.php - Debugging tool
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

echo "<h2>Debug School Form Submission</h2>";
echo "<hr>";

// Test database connection
echo "<h3>1. Testing Database Connection</h3>";
try {
    require '../config/database.php';
    $db = (new Database())->getConnection();
    echo "✅ Database connection successful!<br>";
    
    // Test if schools table exists
    $result = $db->query("SHOW TABLES LIKE 'schools'");
    if ($result->rowCount() > 0) {
        echo "✅ Schools table exists<br>";
        
        // Show table structure
        $stmt = $db->query("DESCRIBE schools");
        echo "<h4>Schools Table Structure:</h4>";
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . $row['Field'] . "</td>";
            echo "<td>" . $row['Type'] . "</td>";
            echo "<td>" . $row['Null'] . "</td>";
            echo "<td>" . $row['Key'] . "</td>";
            echo "<td>" . $row['Default'] . "</td>";
            echo "<td>" . $row['Extra'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "❌ Schools table does NOT exist<br>";
    }
} catch (PDOException $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "<br>";
}

echo "<hr>";

// Test file upload permissions
echo "<h3>2. Testing Uploads Directory</h3>";
$uploadDir = '../uploads/schools/';
if (is_dir($uploadDir)) {
    echo "✅ Uploads directory exists: $uploadDir<br>";
    
    // Check permissions
    if (is_writable($uploadDir)) {
        echo "✅ Uploads directory is writable<br>";
    } else {
        echo "❌ Uploads directory is NOT writable<br>";
        echo "Run: chmod 755 $uploadDir<br>";
    }
} else {
    echo "❌ Uploads directory does NOT exist<br>";
    if (mkdir($uploadDir, 0755, true)) {
        echo "✅ Created uploads directory<br>";
    } else {
        echo "❌ Failed to create uploads directory<br>";
    }
}

echo "<hr>";

// Test session
echo "<h3>3. Testing Session</h3>";
echo "Session ID: " . session_id() . "<br>";
echo "Session Status: " . session_status() . "<br>";
if (isset($_SESSION)) {
    echo "✅ Session is active<br>";
    echo "Session data: ";
    print_r($_SESSION);
} else {
    echo "❌ Session is not active<br>";
}

echo "<hr>";

// Test POST data
echo "<h3>4. Testing POST Data</h3>";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "✅ POST request detected<br>";
    echo "POST data: ";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    echo "FILES data: ";
    echo "<pre>";
    print_r($_FILES);
    echo "</pre>";
} else {
    echo "No POST data (this is normal for GET request)<br>";
}

echo "<hr>";

// Test form to submit
echo "<h3>5. Test Form</h3>";
?>
<form action="debug_school.php" method="POST" enctype="multipart/form-data">
    <div>
        <label>School Name:</label>
        <input type="text" name="name" value="Test School" required>
    </div>
    <div>
        <label>Location:</label>
        <input type="text" name="location" value="Test Location" required>
    </div>
    <div>
        <label>Description:</label>
        <textarea name="description">Test Description</textarea>
    </div>
    <div>
        <label>Test File Upload:</label>
        <input type="file" name="logo">
    </div>
    <div>
        <input type="checkbox" name="is_active" checked> Active
    </div>
    <div>
        <input type="submit" name="test_add_school" value="Test Add School">
    </div>
</form>

<?php
// Process test form
if (isset($_POST['test_add_school'])) {
    echo "<hr><h3>6. Processing Test Form</h3>";
    
    $name = $_POST['name'];
    $location = $_POST['location'];
    
    echo "Name: $name<br>";
    echo "Location: $location<br>";
    
    // Try to insert into database
    try {
        $stmt = $db->prepare("INSERT INTO schools (name, location, created_at) VALUES (?, ?, NOW())");
        $result = $stmt->execute([$name, $location]);
        
        if ($result) {
            echo "✅ Test school inserted successfully!<br>";
            echo "Last Insert ID: " . $db->lastInsertId() . "<br>";
        } else {
            echo "❌ Failed to insert test school<br>";
        }
    } catch (PDOException $e) {
        echo "❌ Database error: " . $e->getMessage() . "<br>";
    }
}
?>