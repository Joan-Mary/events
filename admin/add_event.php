<?php
// Start session to track logged-in user
session_start();
// Include database connection
require '../db.php';

// Check if user is logged in and has admin role, If not, redirect to login page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$error = '';
$success = '';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get event details from form
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $event_date = $_POST['event_date'] ?? '';
    $event_time = $_POST['event_time'] ?? '';
    $location = trim($_POST['location'] ?? '');
    $category = $_POST['category'] ?? '';
    $capacity = intval($_POST['capacity'] ?? 0);

    // Validate all required fields
    if (empty($title)) {
        $error = 'Event title is required.';
    } elseif (empty($description)) {
        $error = 'Description is required.';
    } elseif (empty($event_date)) {
        $error = 'Event date is required.';
    } elseif (empty($event_time)) {
        $error = 'Event time is required.';
    } elseif (empty($location)) {
        $error = 'Location is required.';
    } elseif (empty($category)) {
        $error = 'Category is required.';
    } elseif ($capacity < 1) {
        $error = 'Capacity must be at least 1.';
    } else {
        // Insert new event into database with admin's user ID
        $sql = "INSERT INTO events (title, description, event_date, event_time, location, category, capacity, created_by)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        // Bind parameters: 6 strings (s), 2 integers (i)
        $stmt->bind_param('ssssssii', $title, $description, $event_date, $event_time, $location, $category, $capacity, $_SESSION['user_id']);

        if ($stmt->execute()) {
            $success = 'Event created successfully!';
            // Clear the form after successful creation
            $_POST = [];
        } else {
            $error = 'Failed to create event. Please try again.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Event - Event Management System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }
        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        nav {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }
        nav h1 {
            font-size: 1.8rem;
        }
        nav a {
            color: white;
            text-decoration: none;
        }
        .container {
            max-width: 700px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        .form-container {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 {
            margin-bottom: 1.5rem;
            color: #333;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #555;
        }
        input, textarea, select {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
            font-family: inherit;
        }
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }
        textarea {
            resize: vertical;
            min-height: 120px;
        }
        button {
            width: 100%;
            padding: 0.8rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 1rem;
        }
        button:hover {
            opacity: 0.9;
        }
        .alert {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 4px;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .btn-back {
            display: inline-block;
            margin-bottom: 1rem;
            color: #667eea;
            text-decoration: none;
        }
        .btn-back:hover {
            text-decoration: underline;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        .form-row .form-group {
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <h1>➕ Add Event</h1>
            <a href="dashboard.php">← Back to Dashboard</a>
        </nav>
    </header>

    <div class="container">
        <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>

        <div class="form-container">
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo $success; ?> <a href="dashboard.php">View all events</a>
                </div>
            <?php endif; ?>

            <h2>Create New Event</h2>

            <form method="POST">
                <div class="form-group">
                    <label for="title">Event Title *</label>
                    <input type="text" id="title" name="title" required value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" required><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="event_date">Date *</label>
                        <input type="date" id="event_date" name="event_date" required value="<?php echo htmlspecialchars($_POST['event_date'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="event_time">Time *</label>
                        <input type="time" id="event_time" name="event_time" required value="<?php echo htmlspecialchars($_POST['event_time'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="location">Location *</label>
                    <input type="text" id="location" name="location" required value="<?php echo htmlspecialchars($_POST['location'] ?? ''); ?>">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="category">Category *</label>
                        <select id="category" name="category" required>
                            <option value="">Select a category</option>
                            <option value="academic" <?php echo (isset($_POST['category']) && $_POST['category'] === 'academic') ? 'selected' : ''; ?>>Academic</option>
                            <option value="sports" <?php echo (isset($_POST['category']) && $_POST['category'] === 'sports') ? 'selected' : ''; ?>>Sports</option>
                            <option value="social" <?php echo (isset($_POST['category']) && $_POST['category'] === 'social') ? 'selected' : ''; ?>>Social</option>
                            <option value="cultural" <?php echo (isset($_POST['category']) && $_POST['category'] === 'cultural') ? 'selected' : ''; ?>>Cultural</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="capacity">Capacity (Max Attendees) *</label>
                        <input type="number" id="capacity" name="capacity" min="1" required value="<?php echo htmlspecialchars($_POST['capacity'] ?? ''); ?>">
                    </div>
                </div>

                <button type="submit">Create Event</button>
            </form>
        </div>
    </div>
</body>
</html>
