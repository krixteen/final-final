<?php
include 'dbconn.php';
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM patients WHERE id = '$id'");
$p = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Patient | ABC</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="background: #f8fafc; font-family: 'Inter', sans-serif; display: flex; align-items: center; justify-content: center; height: 100vh;">
    <div style="background: white; padding: 40px; border-radius: 30px; width: 450px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border-top: 10px solid #dc143c;">
        <h2 style="color: #0f172a; margin-top: 0;">Edit Patient Profile</h2>
        <form action="update_patient.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
            
            <label style="font-size: 11px; font-weight: 800; color: #dc143c;">FULL NAME</label>
            <input type="text" name="patient_name" value="<?php echo $p['patient_name']; ?>" style="width:100%; padding:12px; border:2px solid #f1f5f9; border-radius:10px; margin-bottom:15px;" required>
            
            <label style="font-size: 11px; font-weight: 800; color: #dc143c;">CONTACT</label>
            <input type="text" name="contact_number" value="<?php echo $p['contact_number']; ?>" style="width:100%; padding:12px; border:2px solid #f1f5f9; border-radius:10px; margin-bottom:15px;" required>
            
            <label style="font-size: 11px; font-weight: 800; color: #dc143c;">ADDRESS</label>
            <textarea name="address" style="width:100%; padding:12px; border:2px solid #f1f5f9; border-radius:10px; margin-bottom:15px;" rows="3" required><?php echo $p['address']; ?></textarea>
            
            <button type="submit" style="background: #dc143c; color: white; border: none; padding: 15px; width: 100%; border-radius: 15px; font-weight: 800; cursor: pointer;">SAVE CHANGES</button>
            <a href="patients.php" style="display: block; text-align: center; margin-top: 15px; color: #64748b; text-decoration: none; font-size: 13px;">Go Back</a>
        </form>
    </div>
</body>
</html>