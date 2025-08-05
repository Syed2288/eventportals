<?php
session_start();
require 'db.php';

// Check if logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../frontend/login.html");
    exit();
}

$stmt = $pdo->query("SELECT * FROM events ORDER BY event_date ASC");
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Events - Event Portal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: #2c4275ff;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding: 40px 15px;
      min-height: 100vh;
    }
    .container {
      max-width: 900px;
      margin: auto;
      background: white;
      padding: 35px 40px;
      border-radius: 15px;
      box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }
    h1 {
      font-weight: 800;
      letter-spacing: 1.3px;
      margin-bottom: 35px;
      text-align: center;
      color: #24315f;
    }
    .list-group-item {
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(36, 49, 95, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      padding: 25px 30px;
      margin-bottom: 25px;
      background: #fff;
    }
    .list-group-item:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 30px rgba(36, 49, 95, 0.15);
    }
    .list-group-item h4 {
      font-size: 1.6rem;
      font-weight: 700;
      margin-bottom: 12px;
      color: #0d6efd;
    }
    .list-group-item p {
      color: #555;
      font-size: 1rem;
      margin-bottom: 8px;
      line-height: 1.4;
    }
    .list-group-item p strong {
      color: #1a1a1a;
    }
    .btn-primary {
      background-color: #0d6efd;
      border: none;
      border-radius: 12px;
      font-weight: 700;
      padding: 12px 24px;
      font-size: 1.1rem;
      box-shadow: 0 5px 15px rgba(13, 110, 253, 0.4);
      transition: background-color 0.3s ease, box-shadow 0.3s ease;
    }
    .btn-primary:hover {
      background-color: #084abe;
      box-shadow: 0 8px 22px rgba(8, 74, 190, 0.6);
    }
    .logout-btn {
      display: block;
      max-width: 160px;
      margin: 30px auto 0;
      font-weight: 700;
      font-size: 1.05rem;
      border-radius: 12px;
      padding: 10px 0;
      box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
      transition: background-color 0.3s ease, box-shadow 0.3s ease;
    }
    .logout-btn:hover {
      background-color: #b02a37;
      box-shadow: 0 8px 22px rgba(176, 42, 55, 0.7);
    }
    @media (max-width: 576px) {
      body {
        padding: 25px 10px;
      }
      .container {
        padding: 25px 20px;
      }
      .list-group-item {
        padding: 20px 20px;
      }
      .list-group-item h4 {
        font-size: 1.3rem;
      }
      .btn-primary {
        font-size: 1rem;
        padding: 10px 18px;
      }
      .logout-btn {
        max-width: 100%;
        font-size: 1rem;
        padding: 9px 0;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <h1>Upcoming Events</h1>

    <?php if (!$events): ?>
      <p class="text-center fs-5 text-muted">No upcoming events found.</p>
    <?php else: ?>
      <div class="list-group">
        <?php foreach ($events as $event): ?>
          <div class="list-group-item">
            <h4><?= htmlspecialchars($event['title']) ?></h4>
            <p><strong>Date:</strong> <?= htmlspecialchars($event['event_date']) ?></p>
            <p><strong>Location:</strong> <?= htmlspecialchars($event['location']) ?></p>
            <p><?= nl2br(htmlspecialchars($event['description'] ?? '')) ?></p>
            <a href="book.php?event_id=<?= $event['id'] ?>" class="btn btn-primary">Book Tickets</a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- ✅ Fixed Logout Button -->
    <a href="../backend/logout.php" class="btn btn-danger logout-btn">Logout</a>
  </div>

</body>
</html>
