<?php
require_once __DIR__ . '/../PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/SMTP.php';
require_once __DIR__ . '/../PHPMailer/Exception.php';
require_once __DIR__ . '/../config/mail_config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function sendPasswordResetEmail($to_email, $to_name, $reset_link) {
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_ENCRYPTION;
        $mail->Port       = SMTP_PORT;
        
        // Recipients
        $mail->setFrom(FROM_EMAIL, FROM_NAME);
        $mail->addAddress($to_email, $to_name);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Password Reset - Makueni County Innovation Hub';
        $mail->Body    = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #1a5c3a; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .button { 
                    display: inline-block; 
                    padding: 12px 25px; 
                    background: #1a5c3a; 
                    color: white; 
                    text-decoration: none; 
                    border-radius: 5px; 
                    margin: 20px 0;
                }
                .footer { font-size: 12px; color: #666; text-align: center; padding: 15px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>MAKUENI COUNTY INNOVATION HUB</h2>
                    <p>Password Reset Request</p>
                </div>
                <div class='content'>
                    <p>Dear <strong>" . htmlspecialchars($to_name) . "</strong>,</p>
                    <p>We received a request to reset your password. Click the button below to create a new password:</p>
                    <p style='text-align: center;'>
                        <a href='" . $reset_link . "' class='button'>Reset Password</a>
                    </p>
                    <p>Or copy and paste this link into your browser:</p>
                    <p><a href='" . $reset_link . "'>" . $reset_link . "</a></p>
                    <p><strong>This link will expire in 1 hour.</strong></p>
                    <p>If you did not request a password reset, please ignore this email.</p>
                    <p>For security reasons, do not share this link with anyone.</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " Makueni County Innovation Hub. All rights reserved.</p>
                    <p>This is an automated message, please do not reply directly to this email.</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        $mail->AltBody = "Password Reset\n\nDear $to_name,\n\nClick the link below to reset your password:\n$reset_link\n\nThis link will expire in 1 hour.\n\nIf you did not request this, please ignore this email.\n\nRegards,\nMakueni County Innovation Hub";
        
        $mail->send();
        return true;
        
    } catch (Exception $e) {
        error_log("Email Error: " . $mail->ErrorInfo);
        return false;
    }
}

/**
 * Sends a Greenpark event booking confirmation email.
 * $details expects: event_name, event_date, start_time, end_time, number_of_people, booking_code
 */
function sendEventBookingEmail($to_email, $to_name, $details) {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_ENCRYPTION;
        $mail->Port       = SMTP_PORT;

        $mail->setFrom(FROM_EMAIL, FROM_NAME);
        $mail->addAddress($to_email, $to_name);

        $event_date_fmt = date('F d, Y', strtotime($details['event_date']));
        $time_fmt = date('g:i A', strtotime($details['start_time'])) . ' - ' . date('g:i A', strtotime($details['end_time']));

        $mail->isHTML(true);
        $mail->Subject = 'Booking Confirmation: ' . $details['event_name'] . ' at Greenpark';
        $mail->Body = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #1a5c3a; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .details-table { width: 100%; border-collapse: collapse; margin: 15px 0; }
                .details-table td { padding: 8px 0; border-bottom: 1px solid #eee; }
                .details-table td:first-child { font-weight: bold; color: #1a5c3a; width: 40%; }
                .code-box { background: #e8f5e9; border-radius: 8px; padding: 12px; text-align: center; font-size: 18px; font-weight: bold; color: #1a5c3a; margin: 15px 0; }
                .footer { font-size: 12px; color: #666; text-align: center; padding: 15px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>MAKUENI COUNTY INNOVATION HUB</h2>
                    <p>Event Booking Received</p>
                </div>
                <div class='content'>
                    <p>Dear <strong>" . htmlspecialchars($to_name) . "</strong>,</p>
                    <p>Your event booking request has been received successfully.</p>
                    <table class='details-table'>
                        <tr><td>Event</td><td>" . htmlspecialchars($details['event_name']) . "</td></tr>
                        <tr><td>Date</td><td>" . $event_date_fmt . "</td></tr>
                        <tr><td>Time</td><td>" . $time_fmt . "</td></tr>
                        <tr><td>Venue</td><td>Greenpark, Makueni County</td></tr>
                        <tr><td>Expected Guests</td><td>" . (int)$details['number_of_people'] . " people</td></tr>
                    </table>
                    <div class='code-box'>Booking Code: " . htmlspecialchars($details['booking_code']) . "</div>
                    <p><strong>What happens next?</strong></p>
                    <ol>
                        <li>We will review your booking request</li>
                        <li>You will receive a confirmation call within 24 hours</li>
                        <li>Once confirmed, your event will be added to our calendar</li>
                    </ol>
                    <p>Best regards,<br>Greenpark Events Team<br>Makueni County Innovation Hub<br>0795717885 | info@makueni.go.ke</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " Makueni County Innovation Hub. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";

        $mail->AltBody = "Event Booking Received\n\nDear " . $to_name . ",\n\nEvent: " . $details['event_name'] . "\nDate: " . $event_date_fmt . "\nTime: " . $time_fmt . "\nVenue: Greenpark, Makueni County\nBooking Code: " . $details['booking_code'] . "\n\nWe will contact you within 24 hours to confirm.\n\nGreenpark Events Team\nMakueni County Innovation Hub";

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log("Event Booking Email Error: " . $mail->ErrorInfo);
        return false;
    }
}

/**
 * Sends an AJIRY studio booking confirmation email.
 * $details expects: full_name, id_number, phone_number, services, preferred_date, booking_code
 */
function sendAjiryBookingEmail($to_email, $to_name, $details) {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_ENCRYPTION;
        $mail->Port       = SMTP_PORT;

        $mail->setFrom(FROM_EMAIL, FROM_NAME);
        $mail->addAddress($to_email, $to_name);

        $date_fmt = date('l, F d, Y', strtotime($details['preferred_date']));

        $mail->isHTML(true);
        $mail->Subject = 'AJIRY Studio Booking Confirmation - ' . $details['booking_code'];
        $mail->Body = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #1a5c3a; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .details-table { width: 100%; border-collapse: collapse; margin: 15px 0; }
                .details-table td { padding: 8px 0; border-bottom: 1px solid #eee; }
                .details-table td:first-child { font-weight: bold; color: #1a5c3a; width: 40%; }
                .code-box { background: #e8f5e9; border-radius: 8px; padding: 12px; text-align: center; font-size: 18px; font-weight: bold; color: #1a5c3a; margin: 15px 0; }
                ul { padding-left: 20px; }
                .footer { font-size: 12px; color: #666; text-align: center; padding: 15px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>MAKUENI COUNTY INNOVATION HUB</h2>
                    <p>AJIRY Studio Booking Confirmation</p>
                </div>
                <div class='content'>
                    <p>Dear <strong>" . htmlspecialchars($to_name) . "</strong>,</p>
                    <p>Thank you for booking AJIRY Studio!</p>
                    <table class='details-table'>
                        <tr><td>Full Name</td><td>" . htmlspecialchars($details['full_name']) . "</td></tr>
                        <tr><td>ID Number</td><td>" . htmlspecialchars($details['id_number']) . "</td></tr>
                        <tr><td>Phone</td><td>" . htmlspecialchars($details['phone_number']) . "</td></tr>
                        <tr><td>Selected Services</td><td>" . htmlspecialchars($details['services']) . "</td></tr>
                        <tr><td>Preferred Date</td><td>" . $date_fmt . "</td></tr>
                    </table>
                    <div class='code-box'>Booking Code: " . htmlspecialchars($details['booking_code']) . "</div>
                    <p><strong>Important information:</strong></p>
                    <ul>
                        <li>Maximum 3 people TOTAL per session (including staff)</li>
                        <li>Session duration: 2 hours</li>
                        <li>Please arrive 15 minutes early</li>
                        <li>Valid ID required for entry</li>
                        <li>FREE booking - No payment required</li>
                        <li>Cancellation requires 24 hours notice</li>
                    </ul>
                    <p>We will contact you within 24 hours to confirm your booking.</p>
                    <p>Best regards,<br>AJIRY Studio Team<br>Makueni County Innovation Hub<br>info@makueni.go.ke | 0795717885</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " Makueni County Innovation Hub. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";

        $mail->AltBody = "AJIRY Studio Booking Confirmation\n\nDear " . $to_name . ",\n\nBooking Code: " . $details['booking_code'] . "\nServices: " . $details['services'] . "\nPreferred Date: " . $date_fmt . "\n\nWe will contact you within 24 hours to confirm.\n\nAJIRY Studio Team\nMakueni County Innovation Hub";

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log("AJIRY Booking Email Error: " . $mail->ErrorInfo);
        return false;
    }
}
/**
 * Sends a Collaboration/Training Room booking confirmation email.
 * $details expects: activity_type, booking_date, start_time, end_time, number_of_people, booking_code
 */
function sendRoomBookingEmail($to_email, $to_name, $details) {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_ENCRYPTION;
        $mail->Port       = SMTP_PORT;

        $mail->setFrom(FROM_EMAIL, FROM_NAME);
        $mail->addAddress($to_email, $to_name);

        $date_fmt = date('F d, Y', strtotime($details['booking_date']));
        $time_fmt = date('g:i A', strtotime($details['start_time'])) . ' - ' . date('g:i A', strtotime($details['end_time']));

        $mail->isHTML(true);
        $mail->Subject = 'Collaboration Room Booking Confirmation - ' . $details['booking_code'];
        $mail->Body = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #1a5c3a; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .details-table { width: 100%; border-collapse: collapse; margin: 15px 0; }
                .details-table td { padding: 8px 0; border-bottom: 1px solid #eee; }
                .details-table td:first-child { font-weight: bold; color: #1a5c3a; width: 40%; }
                .code-box { background: #e8f5e9; border-radius: 8px; padding: 12px; text-align: center; font-size: 18px; font-weight: bold; color: #1a5c3a; margin: 15px 0; }
                .footer { font-size: 12px; color: #666; text-align: center; padding: 15px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>MAKUENI COUNTY INNOVATION HUB</h2>
                    <p>Collaboration/Training Room Booking Received</p>
                </div>
                <div class='content'>
                    <p>Dear <strong>" . htmlspecialchars($to_name) . "</strong>,</p>
                    <p>Your booking request for the Collaboration/Training Room has been received.</p>
                    <table class='details-table'>
                        <tr><td>Activity</td><td>" . htmlspecialchars(ucfirst(str_replace('_', ' ', $details['activity_type']))) . "</td></tr>
                        <tr><td>Date</td><td>" . $date_fmt . "</td></tr>
                        <tr><td>Time</td><td>" . $time_fmt . "</td></tr>
                        <tr><td>Expected Attendees</td><td>" . (int)$details['number_of_people'] . " people</td></tr>
                    </table>
                    <div class='code-box'>Booking Code: " . htmlspecialchars($details['booking_code']) . "</div>
                    <p><strong>What happens next?</strong></p>
                    <ol>
                        <li>We will review your booking request</li>
                        <li>You will receive a confirmation call within 24 hours</li>
                        <li>Please arrive 10 minutes early to set up</li>
                    </ol>
                    <p>Best regards,<br>Makueni County Innovation Hub<br>0795717885 | info@makueni.go.ke</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " Makueni County Innovation Hub. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";

        $mail->AltBody = "Collaboration Room Booking Received\n\nDear " . $to_name . ",\n\nActivity: " . $details['activity_type'] . "\nDate: " . $date_fmt . "\nTime: " . $time_fmt . "\nBooking Code: " . $details['booking_code'] . "\n\nWe will contact you within 24 hours to confirm.\n\nMakueni County Innovation Hub";

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log("Room Booking Email Error: " . $mail->ErrorInfo);
        return false;
    }
}
?>