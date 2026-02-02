<?php
// book_appointment.php
include_once 'dbconn.php';

$message = "";
if (isset($_POST['submit_appointment'])) {
    $name = mysqli_real_escape_string($conn, $_POST['patient_name']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact_number']);
    $date = $_POST['appointment_date'];
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);

    // I-save sa table (Status is 'Pending' by default para sa admin approval)
    $sql = "INSERT INTO appointments (patient_name, contact_number, appointment_date, reason, status) 
            VALUES ('$name', '$contact', '$date', '$reason', 'Pending')";

    if (mysqli_query($conn, $sql)) {
        $message = "success";
    } else {
        $message = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Public Booking | ABC Sto. Tomas</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary: #dc143c; --bg: #f1f5f9; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg); margin: 0; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        
        .container { background: white; width: 100%; max-width: 450px; padding: 40px; border-radius: 30px; box-shadow: 0 20px 50px rgba(0,0,0,0.05); text-align: center; }
        .logo-area { margin-bottom: 25px; }
        .logo-area img { width: 60px; margin-bottom: 10px; }
        .logo-area h2 { margin: 0; font-size: 20px; font-weight: 800; color: #0f172a; }
        .logo-area p { margin: 5px 0 0; font-size: 13px; color: #64748b; }

        form { text-align: left; margin-top: 30px; }
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 8px; text-transform: uppercase; }
        .input-group input, .input-group textarea { 
            width: 100%; padding: 14px 18px; border: 2px solid #f1f5f9; border-radius: 15px; 
            font-size: 14px; font-family: inherit; transition: 0.3s; box-sizing: border-box;
        }
        .input-group input:focus, .input-group textarea:focus { border-color: var(--primary); outline: none; background: #fffcfc; }
        
        .btn-submit { 
            width: 100%; padding: 16px; background: var(--primary); color: white; border: none; 
            border-radius: 15px; font-size: 15px; font-weight: 800; cursor: pointer; transition: 0.3s; 
            box-shadow: 0 10px 20px rgba(220, 20, 60, 0.2);
        }
        .btn-submit:hover { background: #8b0000; transform: translateY(-2px); }

        .alert { padding: 15px; border-radius: 12px; margin-bottom: 20px; font-size: 13px; font-weight: 600; }
        .alert-success { background: #dcfce7; color: #16a34a; }
        .alert-error { background: #fee2e2; color: #dc2626; }
    </style>
</head>
<body>

<div class="container">
    <div class="logo-area">
        <img src="logo.png" alt="Logo">
        <h2>Book an Appointment</h2>
        <p>Sto. Tomas Animal Bite Center</p>
    </div>

    <?php if($message == "success"): ?>
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i> Request submitted! Please wait for our staff to contact you.
        </div>
    <?php elseif($message == "error"): ?>
        <div class="alert alert-error">
            <i class="fa-solid fa-circle-exclamation"></i> Something went wrong. Please try again.
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="input-group">
            <label>Full Name</label>
            <input type="text" name="patient_name" placeholder="" required>
        </div>

        <div class="input-group">
            <label>Contact Number</label>
            <input type="text" name="contact_number" placeholder="" required>
        </div>

        <div class="input-group">
            <label>Preferred Date</label>
            <input type="date" name="appointment_date" min="<?php echo date('Y-m-d'); ?>" required>
        </div>

        <div class="input-group">
            <label>Reason for Visit</label>
            <textarea name="reason" rows="3" placeholder="e.g. New Dog Bite Case, Vaccination Booster" required></textarea>
        </div>

        <button type="submit" name="submit_appointment" class="btn-submit">
            Confirm Booking Request
        </button>
    </form>
    
    <p style="margin-top: 25px; font-size: 11px; color: #94a3b8;">
        Admin? <a href="index.php" style="color: var(--primary); text-decoration: none; font-weight: 700;">Login here</a>
    </p>
</div>

</body>
</html>