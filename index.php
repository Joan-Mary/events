<?php
// Start session to track if user is logged in
session_start();
// Include database connection
require 'db.php';

// Fetch all events from database with their RSVP counts
$sql = "SELECT e.*, u.name as created_by_name, 
        (SELECT COUNT(*) FROM event_rsvps WHERE event_id = e.id) as rsvp_count
        FROM events e
        JOIN users u ON e.created_by = u.id
        ORDER BY e.event_date ASC";

$result = $conn->query($sql);
$events = [];

// Store all events in an array
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $events[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Management System</title>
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
        .search-bar {
            margin-bottom: 2rem;
            display: flex;
            gap: 1rem;
        }
        .search-bar input, .search-bar select {
            padding: 0.7rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }
        .search-bar input {
            flex: 1;
        }
        .search-bar button {
            padding: 0.7rem 1.5rem;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
        }
        .search-bar button:hover {
            background: #764ba2;
        }
        .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }
        .event-card {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .event-title {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: #667eea;
        }
        .event-category {
            display: inline-block;
            background: #e0e7ff;
            color: #667eea;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            margin-bottom: 0.8rem;
        }
        .event-info {
            color: #666;
            margin: 0.5rem 0;
            font-size: 0.9rem;
        }
        .event-info strong {
            color: #333;
        }
        .rsvp-count {
            background: #f0f0f0;
            padding: 0.5rem;
            margin: 0.8rem 0;
            border-radius: 4px;
            font-size: 0.9rem;
        }
        .event-actions {
            display: flex;
            gap: 0.8rem;
            margin-top: 1rem;
        }
        .btn {
            flex: 1;
            padding: 0.6rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9rem;
            text-align: center;
            text-decoration: none;
            transition: background 0.3s;
        }
        .btn-primary {
            background: #667eea;
            color: white;
        }
        .btn-primary:hover {
            background: #5568d3;
        }
        .btn-secondary {
            background: #e0e7ff;
            color: #667eea;
        }
        .btn-secondary:hover {
            background: #d0d7ff;
        }
        .alert {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 4px;
        }
        .alert-info {
            background: #e3f2fd;
            color: #1565c0;
            border: 1px solid #90caf9;
        }
        .alert-warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <h1>🎉 Event Management</h1>
            <ul>
                <li><a href="index.php">Home</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li><a href="admin/dashboard.php">Admin Panel</a></li>
                    <?php else: ?>
                        <li><a href="student/my_rsvps.php">My RSVPs</a></li>
                    <?php endif; ?>
                    <li><strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <div class="container">
        <?php if (!isset($_SESSION['user_id'])): ?>
            <div class="alert alert-info">
                <strong>Welcome!</strong> Please <a href="login.php">log in</a> or <a href="register.php">register</a> to RSVP for events.
            </div>
        <?php endif; ?>

        <h2 style="margin-bottom: 1rem;">Upcoming Events</h2>

        <form method="GET" class="search-bar">
            <input type="text" name="search" placeholder="Search events by title..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            <select name="category">
                <option value="">All Categories</option>
                <option value="academic" <?php echo (isset($_GET['category']) && $_GET['category'] === 'academic') ? 'selected' : ''; ?>>Academic</option>
                <option value="sports" <?php echo (isset($_GET['category']) && $_GET['category'] === 'sports') ? 'selected' : ''; ?>>Sports</option>
                <option value="social" <?php echo (isset($_GET['category']) && $_GET['category'] === 'social') ? 'selected' : ''; ?>>Social</option>
                <option value="cultural" <?php echo (isset($_GET['category']) && $_GET['category'] === 'cultural') ? 'selected' : ''; ?>>Cultural</option>
            </select>
            <button type="submit">Search</button>
        </form>

        <div class="events-grid">
            <?php
            $search = isset($_GET['search']) ? $_GET['search'] : '';
            $category = isset($_GET['category']) ? $_GET['category'] : '';

            $filtered_events = array_filter($events, function($event) use ($search, $category) {
                $matches_search = empty($search) || stripos($event['title'], $search) !== false;
                $matches_category = empty($category) || $event['category'] === $category;
                return $matches_search && $matches_category;
            });

            if (empty($filtered_events)): ?>
                <div class="alert alert-warning">No events found. Try adjusting your search.</div>
            <?php else:
                foreach ($filtered_events as $event): ?>
                    <div class="event-card">
                        <h3 class="event-title"><?php echo htmlspecialchars($event['title']); ?></h3>
                        <span class="event-category"><?php echo htmlspecialchars($event['category']); ?></span>
                        
                        <p class="event-info"><strong>📅 Date:</strong> <?php echo date('M d, Y', strtotime($event['event_date'])); ?></p>
                        <p class="event-info"><strong>🕐 Time:</strong> <?php echo date('h:i A', strtotime($event['event_time'])); ?></p>
                        <p class="event-info"><strong>📍 Location:</strong> <?php echo htmlspecialchars($event['location']); ?></p>
                        <p class="event-info"><strong>👥 Capacity:</strong> <?php echo $event['capacity']; ?></p>
                        
                        <div class="rsvp-count">RSVPs: <?php echo $event['rsvp_count']; ?> / <?php echo $event['capacity']; ?></div>
                        
                        <p class="event-info"><?php echo htmlspecialchars(substr($event['description'], 0, 100)) . '...'; ?></p>

                        <div class="event-actions">
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <a href="event_details.php?id=<?php echo $event['id']; ?>" class="btn btn-secondary">View Details</a>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-primary">Login to RSVP</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach;
            endif; ?>
        </div>
    </div>
</body>
</html>
