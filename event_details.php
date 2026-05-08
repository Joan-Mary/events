<?php
session_start();
require 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$event_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$error = '';
$success = '';

// Get event details
$sql = "SELECT e.*, u.name as created_by_name,
        (SELECT COUNT(*) FROM event_rsvps WHERE event_id = e.id) as rsvp_count,
        EXISTS(SELECT 1 FROM event_rsvps WHERE event_id = e.id AND user_id = ?) as already_rsvp
        FROM events e
        JOIN users u ON e.created_by = u.id
        WHERE e.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param('ii', $_SESSION['user_id'], $event_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: index.php');
    exit;
}

$event = $result->fetch_assoc();
$stmt->close();

// Handle RSVP submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$event['already_rsvp']) {
        $insert_sql = "INSERT INTO event_rsvps (event_id, user_id) VALUES (?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param('ii', $event_id, $_SESSION['user_id']);

        if ($insert_stmt->execute()) {
            $success = 'You have successfully RSVP\'d to this event!';
            $event['already_rsvp'] = true;
            $event['rsvp_count']++;
        } else {
            $error = 'Failed to RSVP. Please try again.';
        }
        $insert_stmt->close();
    } else {
        $error = 'You have already RSVP\'d to this event.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($event['title']); ?> - Event Management</title>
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
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        nav h1 {
            font-size: 1.5rem;
        }
        nav a {
            color: white;
            text-decoration: none;
        }
        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 2rem;
            background: white;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #667eea;
            margin-bottom: 0.5rem;
        }
        .event-category {
            display: inline-block;
            background: #e0e7ff;
            color: #667eea;
            padding: 0.4rem 1rem;
            border-radius: 20px;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
        .event-info {
            background: #f9f9f9;
            padding: 1rem;
            border-radius: 4px;
            margin: 1rem 0;
            border-left: 4px solid #667eea;
        }
        .event-info p {
            margin: 0.5rem 0;
        }
        .event-info strong {
            color: #333;
        }
        .description {
            margin: 1.5rem 0;
            line-height: 1.6;
        }
        .rsvp-info {
            background: #e3f2fd;
            padding: 1rem;
            border-radius: 4px;
            margin: 1rem 0;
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
        .btn-group {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }
        .btn {
            flex: 1;
            padding: 0.8rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            text-decoration: none;
            text-align: center;
            transition: background 0.3s;
        }
        .btn-primary {
            background: #667eea;
            color: white;
        }
        .btn-primary:hover:not(:disabled) {
            background: #5568d3;
        }
        .btn-primary:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        .btn-secondary {
            background: #e0e7ff;
            color: #667eea;
        }
        .btn-secondary:hover {
            background: #d0d7ff;
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <h1>🎉 Event Details</h1>
            <a href="index.php">← Back to Events</a>
        </nav>
    </header>

    <div class="container">
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <h1><?php echo htmlspecialchars($event['title']); ?></h1>
        <span class="event-category"><?php echo htmlspecialchars($event['category']); ?></span>

        <div class="event-info">
            <p><strong>📅 Date:</strong> <?php echo date('F d, Y', strtotime($event['event_date'])); ?></p>
            <p><strong>🕐 Time:</strong> <?php echo date('h:i A', strtotime($event['event_time'])); ?></p>
            <p><strong>📍 Location:</strong> <?php echo htmlspecialchars($event['location']); ?></p>
            <p><strong>👥 Capacity:</strong> <?php echo $event['capacity']; ?> attendees</p>
            <p><strong>🎯 Current RSVPs:</strong> <?php echo $event['rsvp_count']; ?> / <?php echo $event['capacity']; ?></p>
            <p><strong>📋 Organized by:</strong> <?php echo htmlspecialchars($event['created_by_name']); ?></p>
        </div>

        <div class="description">
            <h3>Description</h3>
            <p><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
        </div>

        <div class="rsvp-info">
            <?php if ($event['already_rsvp']): ?>
                ✅ <strong>You have already RSVP'd to this event</strong>
            <?php elseif ($event['rsvp_count'] >= $event['capacity']): ?>
                ⚠️ <strong>This event is at full capacity</strong>
            <?php else: ?>
                <strong>RSVP to confirm your attendance</strong>
            <?php endif; ?>
        </div>

        <div class="btn-group">
            <?php if (!$event['already_rsvp'] && $event['rsvp_count'] < $event['capacity']): ?>
                <form method="POST" style="flex: 1;">
                    <button type="submit" class="btn btn-primary">RSVP to Event</button>
                </form>
            <?php else: ?>
                <button class="btn btn-primary" disabled>
                    <?php echo $event['already_rsvp'] ? 'Already RSVP\'d' : 'Event Full'; ?>
                </button>
            <?php endif; ?>
            <a href="index.php" class="btn btn-secondary">Back to Events</a>
        </div>
    </div>
</body>
</html>
