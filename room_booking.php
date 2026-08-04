<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

require_once 'config/database.php';
require_once 'includes/send_email.php';

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $organization = trim($_POST['organization']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $activity_type = $_POST['activity_type'];
    $booking_date = $_POST['booking_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $number_of_people = (int)$_POST['number_of_people'];
    $additional_info = trim($_POST['additional_info']);

    $errors = [];

    if(empty($full_name)) $errors[] = "Full name is required";
    if(empty($phone)) $errors[] = "Phone number is required";
    if(empty($email)) $errors[] = "Email address is required (for booking confirmation)";
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Please enter a valid email address";
    if(empty($booking_date)) $errors[] = "Booking date is required";
    if(empty($start_time)) $errors[] = "Start time is required";
    if(empty($end_time)) $errors[] = "End time is required";
    if($start_time && $end_time && $start_time >= $end_time) $errors[] = "End time must be after start time";
    if($number_of_people < 1) $errors[] = "Number of people must be at least 1";

    if(empty($errors)) {
        try {
            $booking_code = 'ROOM-' . strtoupper(uniqid());

            $stmt = $pdo->prepare("
                INSERT INTO room_bookings (
                    booking_code, full_name, organization, phone, email,
                    activity_type, booking_date, start_time, end_time,
                    number_of_people, additional_info, status, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())
            ");

            $stmt->execute([
                $booking_code, $full_name, $organization, $phone, $email,
                $activity_type, $booking_date, $start_time, $end_time,
                $number_of_people, $additional_info
            ]);

            $email_sent = sendRoomBookingEmail($email, $full_name, [
                'activity_type' => $activity_type,
                'booking_date' => $booking_date,
                'start_time' => $start_time,
                'end_time' => $end_time,
                'number_of_people' => $number_of_people,
                'booking_code' => $booking_code
            ]);

            if($email_sent) {
                $_SESSION['booking_success'] = "Booking submitted successfully! Check your email for confirmation. Your booking code is: " . $booking_code;
            } else {
                $_SESSION['booking_success'] = "Booking submitted successfully! (We couldn't send the confirmation email right now, but your booking code is: " . $booking_code . ")";
            }
            header("Location: room_booking.php");
            exit();

        } catch(PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }

    if(!empty($errors)) {
        $_SESSION['booking_errors'] = $errors;
        $_SESSION['booking_data'] = $_POST;
        header("Location: room_booking.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Collaboration/Training Room - Makueni County Innovation Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #f5f5f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

        .navbar {
            background: linear-gradient(135deg, #0a3d2a, #1a5c3a);
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar-brand { display: flex; align-items: center; }
        .county-logo {
            height: 60px; width: 60px; margin-right: 12px;
            background: white; border-radius: 50%; padding: 8px;
            object-fit: contain; border: 2px solid #FFD700;
        }
        .brand-title { font-size: 1.1rem; font-weight: 700; color: white; }
        .brand-subtitle { font-size: 0.65rem; color: #FFD700; }

        .booking-header {
            background: linear-gradient(135deg, #0a3d2a, #1a5c3a);
            padding: 40px 0; color: white; text-align: center; margin-top: 70px;
        }

        .booking-card {
            background: white; border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden; margin-top: -30px; margin-bottom: 50px;
        }
        .booking-card-header {
            background: linear-gradient(135deg, #0a3d2a, #1a5c3a);
            padding: 25px; color: white;
        }
        .booking-card-body { padding: 30px; }

        .form-label { font-weight: 600; color: #1a5c3a; margin-bottom: 8px; }
        .form-control, .form-select { border-radius: 10px; border: 1px solid #ddd; padding: 12px 15px; }
        .form-control:focus, .form-select:focus {
            border-color: #1a5c3a; box-shadow: 0 0 0 0.2rem rgba(26,92,58,0.25);
        }

        .btn-submit {
            background: #1a5c3a; color: white; border-radius: 50px;
            padding: 14px 30px; font-size: 16px; font-weight: 600;
            width: 100%; transition: all 0.3s ease; border: none;
        }
        .btn-submit:hover { background: #0a3d2a; transform: translateY(-2px); }

        .info-card { background: #e8f5e9; border-radius: 16px; padding: 20px; margin-bottom: 20px; }

        .rules-list { list-style: none; padding: 0; }
        .rules-list li { padding: 8px 0; border-bottom: 1px solid #eee; }
        .rules-list li:last-child { border-bottom: none; }
        .rules-list i { color: #1a5c3a; width: 25px; }

        .alert-success { background: #d4edda; border-color: #c3e6cb; color: #155724; border-radius: 12px; }
        .alert-danger { background: #f8d7da; border-color: #f5c6cb; color: #721c24; border-radius: 12px; }

        .email-required-note {
            background: #fff3cd; border-left: 4px solid #FFD700;
            padding: 10px 15px; border-radius: 8px; margin-top: 5px;
        }

        footer { background: #0d3d2a; color: white; padding: 30px 0 15px; margin-top: 50px; }
        footer a { color: rgba(255,255,255,0.7); text-decoration: none; font-size: 0.8rem; }
        footer a:hover { color: #FFD700; }

        @media (max-width: 768px) {
            .county-logo { height: 45px; width: 45px; }
            .booking-card-body { padding: 20px; }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="assets/images/logo/makueni-logo.png" alt="Makueni County Logo" class="county-logo" onerror="this.style.display='none'">
                <div>
                    <div class="brand-title">MAKUENI COUNTY</div>
                    <div class="brand-subtitle">INNOVATION HUB</div>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav-item"><a class="nav-link" href="user/dashboard.php">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="booking-header">
        <div class="container">
            <h1><i class="fas fa-users me-2"></i>Book the Collaboration/Training Room</h1>
            <p class="lead mb-0">A shared space for workshops, meetings, and training sessions</p>
        </div>
    </div>

    <div class="container">
        <?php if(isset($_SESSION['booking_success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i> <?php echo $_SESSION['booking_success']; unset($_SESSION['booking_success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if(isset($_SESSION['booking_errors'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i> Please fix the following errors:
                <ul class="mb-0 mt-2">
                    <?php foreach($_SESSION['booking_errors'] as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['booking_errors']); ?>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-8">
                <div class="booking-card">
                    <div class="booking-card-header">
                        <h3 class="mb-0"><i class="fas fa-calendar-plus me-2"></i>Room Booking Form</h3>
                        <p class="mb-0 mt-2 opacity-75">Fill in your details to book the Collaboration/Training Room</p>
                    </div>
                    <div class="booking-card-body">
                        <div class="info-card">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h4>Shared workshop &amp; training space</h4>
                                    <p class="text-muted small mb-0">Ideal for meetings, workshops, and skills training sessions</p>
                                </div>
                                <div class="col-md-4 text-md-end">
                                    <i class="fas fa-chalkboard-teacher fa-3x text-success opacity-50"></i>
                                </div>
                            </div>
                        </div>

                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($_SESSION['booking_data']['full_name'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Organization / Group (optional)</label>
                                    <input type="text" name="organization" class="form-control" value="<?php echo htmlspecialchars($_SESSION['booking_data']['organization'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone Number *</label>
                                    <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($_SESSION['booking_data']['phone'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($_SESSION['booking_data']['email'] ?? ''); ?>" required>
                                    <div class="email-required-note">
                                        <small><i class="fas fa-envelope me-1"></i> Required for booking confirmation</small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Type of Activity</label>
                                    <select name="activity_type" class="form-select">
                                        <?php
                                        $activities = [
                                            'meeting' => 'Meeting',
                                            'workshop' => 'Workshop',
                                            'training' => 'Training Session',
                                            'seminar' => 'Seminar',
                                            'group_study' => 'Group Study',
                                            'other' => 'Other'
                                        ];
                                        $selected_activity = $_SESSION['booking_data']['activity_type'] ?? '';
                                        foreach($activities as $val => $label):
                                        ?>
                                        <option value="<?php echo $val; ?>" <?php echo ($selected_activity == $val) ? 'selected' : ''; ?>><?php echo $label; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Expected Number of People *</label>
                                    <input type="number" name="number_of_people" class="form-control" min="1" max="50" value="<?php echo htmlspecialchars($_SESSION['booking_data']['number_of_people'] ?? ''); ?>" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Booking Date *</label>
                                    <input type="date" name="booking_date" class="form-control" min="<?php echo date('Y-m-d'); ?>" value="<?php echo htmlspecialchars($_SESSION['booking_data']['booking_date'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Start Time *</label>
                                    <input type="time" name="start_time" class="form-control" value="<?php echo htmlspecialchars($_SESSION['booking_data']['start_time'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">End Time *</label>
                                    <input type="time" name="end_time" class="form-control" value="<?php echo htmlspecialchars($_SESSION['booking_data']['end_time'] ?? ''); ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Additional Information</label>
                                <textarea name="additional_info" class="form-control" rows="3" placeholder="Equipment needed, seating layout, or any other requests"><?php echo htmlspecialchars($_SESSION['booking_data']['additional_info'] ?? ''); ?></textarea>
                            </div>

                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Note:</strong> Your booking is pending until confirmed by our team. We'll reach out within 24 hours.
                            </div>

                            <button type="submit" class="btn-submit mt-2">
                                <i class="fas fa-check-circle me-2"></i> Submit Booking Request
                            </button>
                            <p class="text-center text-muted small mt-3 mb-0">
                                Already booked? <a href="room_check_status.php">Check your booking status</a>
                            </p>
                        </form>
                        <?php unset($_SESSION['booking_data']); ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="booking-card">
                    <div class="booking-card-header">
                        <h4 class="mb-0"><i class="fas fa-gavel me-2"></i>Room Guidelines</h4>
                    </div>
                    <div class="booking-card-body">
                        <ul class="rules-list">
                            <li><i class="fas fa-calendar me-2"></i> Book at least 24 hours ahead where possible</li>
                            <li><i class="fas fa-clock me-2"></i> Please arrive 10 minutes early to set up</li>
                            <li><i class="fas fa-users me-2"></i> Max 50 people</li>
                            <li><i class="fas fa-broom me-2"></i> Leave the room as you found it</li>
                            <li><i class="fas fa-calendar-times me-2"></i> Cancellation: 24hrs notice appreciated</li>
                        </ul>
                    </div>
                </div>

                <div class="booking-card">
                    <div class="booking-card-header">
                        <h4 class="mb-0"><i class="fas fa-envelope me-2"></i>Email Confirmation</h4>
                    </div>
                    <div class="booking-card-body">
                        <div class="text-center">
                            <i class="fas fa-envelope-open-text fa-3x text-success mb-3"></i>
                            <p class="small"><strong>Email is required</strong> for booking confirmation</p>
                            <p class="small">You will receive an email with your booking details and unique booking code.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h6 class="fw-bold">Makueni County Innovation Hub</h6>
                    <p class="small opacity-75">Empowering innovators, entrepreneurs, and tech enthusiasts.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="small mb-0">&copy; <?php echo date('Y'); ?> County Government of Makueni. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>