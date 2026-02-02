<?php
session_start();
include 'dbconn.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

$result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Management | ABC System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; margin: 0; }
        .main-content { margin-left: 280px; padding: 40px; }
        .header-box {
            background: linear-gradient(135deg, #dc143c 0%, #8b0000 100%);
            color: white; padding: 45px; border-radius: 35px; margin-bottom: 30px;
            box-shadow: 0 15px 35px rgba(220, 20, 60, 0.25);
        }
        .table-card {
            background: white; border-radius: 35px; padding: 35px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.03); border: 1px solid #f1f5f9;
        }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; color: #94a3b8; font-size: 11px; text-transform: uppercase; padding: 15px; border-bottom: 2px solid #f1f5f9; }
        td { padding: 20px 15px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        
        .role-badge { padding: 5px 12px; border-radius: 10px; font-size: 11px; font-weight: 800; text-transform: uppercase; }
        .admin { background: #fee2e2; color: #dc143c; border: 1px solid #fecaca; }
        .staff { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }

        .btn-add {
            background: white; color: #dc143c; padding: 12px 25px; border-radius: 15px;
            text-decoration: none; font-weight: 800; float: right; border: none; cursor: pointer;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <div class="header-box">
            <button class="btn-add" onclick="document.getElementById('addUserModal').style.display='block'">
                <i class="fa-solid fa-user-plus"></i> ADD NEW ACCOUNT
            </button>
            <h1 style="margin:0; font-size: 38px; font-weight: 800;">User Management</h1>
            <p style="opacity:0.9;">System access and administrative roles.</p>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Account Name</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td style="font-weight:700; color: #0f172a;"><?php echo $row['fullname']; ?></td>
                        <td style="color: #64748b;"><?php echo $row['username']; ?></td>
                        <td>
                            <span class="role-badge <?php echo strtolower($row['role']); ?>">
                                <?php echo $row['role']; ?>
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <a href="delete_user.php?id=<?php echo $row['id']; ?>" 
                               onclick="return confirm('Delete this account?')" 
                               style="color: #94a3b8;"><i class="fa-solid fa-trash-can"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="addUserModal" style="display:none; position:fixed; z-index:100; left:0; top:0; width:100%; height:100%; background:rgba(15, 23, 42, 0.6); backdrop-filter: blur(5px);">
        <div style="background:white; margin:8% auto; padding:40px; border-radius:30px; width:400px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);">
            <h2 style="color:#dc143c; margin-top:0;">Create Account</h2>
            <form action="save_user.php" method="POST">
                <input type="text" name="fullname" placeholder="Full Name" style="width:100%; padding:12px; margin-bottom:15px; border-radius:12px; border:1px solid #e2e8f0;" required>
                <input type="text" name="username" placeholder="Username" style="width:100%; padding:12px; margin-bottom:15px; border-radius:12px; border:1px solid #e2e8f0;" required>
                <input type="password" name="password" placeholder="Password" style="width:100%; padding:12px; margin-bottom:15px; border-radius:12px; border:1px solid #e2e8f0;" required>
                <select name="role" style="width:100%; padding:12px; margin-bottom:25px; border-radius:12px; border:1px solid #e2e8f0;">
                    <option value="Staff">Staff / Nurse</option>
                    <option value="Admin">Administrator</option>
                </select>
                <button type="submit" style="background:#dc143c; color:white; width:100%; padding:15px; border:none; border-radius:15px; font-weight:800; cursor:pointer;">CREATE USER</button>
                <button type="button" onclick="document.getElementById('addUserModal').style.display='none'" style="width:100%; background:none; border:none; margin-top:15px; color: #64748b; cursor:pointer;">Cancel</button>
            </form>
        </div>
    </div>
</body>
</html>