<?php
session_start();
require '../db.php';

// Redirect if not logged in or if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}

// Get user's RSVPs
$sql = "SELECT e.*, 
        (SELECT COUNT(*) FROM event_rsvps WHERE event_id = e.id) as rsvp_count
        FROM events e
        JOIN event_rsvps r ON e.id = r.event_id
        WHERE r.user_id = ?
        ORDER BY e.event_date ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

$rsvps = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $rsvps[] = $row;
    }
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My RSVPs - Event Management System</title>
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
        nav ul {
            list-style: none;
            display: flex;
            gap: 2rem;
            align-items: center;
        }
        nav a {
            color: white;
            text-decoration: none;
            transition: opacity 0.3s;
        }
        nav a:hover {
            opacity: 0.8;
        }
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        h2 {
            margin-bottom: 1rem;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        th {
            background: #667eea;
            color: white;
            padding: 1rem;
            text-align: left;
        }
        td {
            padding: 1rem;
            border-bottom: 1px solid #eee;
        }
        tr:hover {
            background: #f9f9f9;
        }
        .event-category {
            display: inline-block;
            background: #e0e7ff;
            color: #667eea;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
        }
        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            font-size: 0.9rem;
            transition: background 0.3s;
        }
        .btn-secondary {
            background: #e0e7ff;
            color: #667eea;
        }
        .btn-secondary:hover {
            background: #d0d7ff;
        }
        .empty-message {
            background: white;
            padding: 2rem;
            text-align: center;
            border-radius: 8px;
            color: #666;
        }
        .btn-back {
            display: inline-block;
            margin-bottom: 1.5rem;
            color: #667eea;
            text-decoration: none;
        }
        .btn-back:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <h1>🎉 My RSVPs</h1>
            <ul>
                <li><a href="../index.php">Browse Events</a></li>
                <li><strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <a href="../index.php" class="btn-back">← Back to All Events</a>

        <h2>Your RSVP History</h2>

        <?php if (empty($rsvps)): ?>
            <div class="empty-message">
                <p>You haven't RSVP'd to any events yet.</p>
                <p><a href="../index.php">Browse upcoming events</a></p>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Event Title</th>
                        <th>Date & Time</th>
                        <th>Location</th>
                        <th>Category</th>
                        <th>RSVPs</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rsvps as $rsvp): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($rsvp['title']); ?></strong></td>
                            <td><?php echo date('M d, Y • h:i A', strtotime($rsvp['event_date'] . ' ' . $rsvp['event_time'])); ?></td>
                            <td><?php echo htmlspecialchars($rsvp['location']); ?></td>
                            <td><span class="event-category"><?php echo htmlspecialchars($rsvp['category']); ?></span></td>
                            <td><?php echo $rsvp['rsvp_count']; ?> / <?php echo $rsvp['capacity']; ?></td>
                            <td>
                                <a href="../event_details.php?id=<?php echo $rsvp['id']; ?>" class="btn btn-secondary">View Details</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
