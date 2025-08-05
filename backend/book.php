<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../frontend/login.html");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = "";
$success = "";

if (!isset($_GET['event_id']) || !is_numeric($_GET['event_id'])) {
    die("Invalid event ID.");
}

$event_id = (int)$_GET['event_id'];

$stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
$stmt->execute([$event_id]);
$event = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$event) {
    die("Event not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quantity = (int)($_POST['quantity'] ?? 1);

    if ($quantity < 1) {
        $error = "Please select at least 1 ticket.";
    } elseif ($quantity > 10) {
        $error = "You cannot book more than 10 tickets at once.";
    } else {
        $now = date('Y-m-d H:i:s');

        $stmt = $pdo->prepare("INSERT INTO bookings (event_id, user_id, quantity, booking_date) VALUES (?, ?, ?, ?)");
        $stmt->execute([$event_id, $user_id, $quantity, $now]);

        $success = "Successfully booked $quantity ticket(s) for '{$event['title']}'!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Book Tickets - <?= htmlspecialchars($event['title']) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(135deg, #6a11cb, #2575fc);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 20px;
    }
    .booking-container {
      background: white;
      border-radius: 15px;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
      max-width: 600px;
      width: 100%;
      padding: 40px 35px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .booking-container:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
    }
    h2 {
      color: #2c2f4a;
      font-weight: 700;
      letter-spacing: 1.1px;
      margin-bottom: 25px;
      text-align: center;
    }
    .event-info p {
      font-size: 1rem;
      color: #444;
      margin-bottom: 8px;
    }
    .event-info p strong {
      color: #0d6efd;
    }
    .event-description {
      margin-bottom: 30px;
      line-height: 1.5;
      color: #555;
      white-space: pre-wrap;
    }
    .alert {
      border-radius: 12px;
      font-weight: 600;
      font-size: 1rem;
      padding: 12px 18px;
      margin-bottom: 25px;
      text-align: center;
    }
    form label {
      font-weight: 600;
      font-size: 1.1rem;
      color: #333;
    }
    input[type="number"] {
      border-radius: 12px;
      padding: 12px 15px;
      font-size: 1.1rem;
      border: 2px solid #ced4da;
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }
    input[type="number"]:focus {
      border-color: #0d6efd;
      box-shadow: 0 0 10px rgba(13, 110, 253, 0.4);
      outline: none;
    }
    button.btn-primary {
      background-color: #0d6efd;
      border: none;
      font-weight: 700;
      font-size: 1.2rem;
      border-radius: 15px;
      padding: 14px 0;
      width: 100%;
      transition: background-color 0.3s ease;
      box-shadow: 0 5px 12px rgba(13, 110, 253, 0.4);
    }
    button.btn-primary:hover {
      background-color: #084abe;
      box-shadow: 0 8px 20px rgba(8, 74, 190, 0.6);
    }
    .back-btn {
      display: block;
      margin-top: 30px;
      text-align: center;
      font-weight: 600;
      font-size: 1rem;
      color: #0d6efd;
      text-decoration: none;
      transition: color 0.3s ease;
    }
    .back-btn:hover {
      color: #084abe;
      text-decoration: underline;
    }

    @media (max-width: 480px) {
      .booking-container {
        padding: 30px 25px;
      }
      h2 {
        font-size: 1.7rem;
        margin-bottom: 20px;
      }
      button.btn-primary {
        font-size: 1.1rem;
        padding: 12px 0;
      }
    }
  </style>
</head>
<body>

  <div class="booking-container">
    <h2>Book Tickets for: <?= htmlspecialchars($event['title']) ?></h2>

    <div class="event-info">
      <p><strong>Date:</strong> <?= htmlspecialchars($event['event_date']) ?></p>
      <p><strong>Location:</strong> <?= htmlspecialchars($event['location']) ?></p>
    </div>

    <div class="event-description"><?= nl2br(htmlspecialchars($event['description'] ?? '')) ?></div>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" action="book.php?event_id=<?= $event_id ?>">
      <label for="quantity">Number of Tickets</label>
      <input
        type="number"
        id="quantity"
        name="quantity"
        min="1"
        max="10"
        value="1"
        required
      />
      <button type="submit" class="btn btn-primary mt-4">Book Now</button>
    </form>

    <a href="home.php" class="back-btn">← Back to Events</a>
  </div>

</body>
</html>
