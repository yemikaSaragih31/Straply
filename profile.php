<?php
require_once 'config/config.php';
requireLogin();

$conn = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = sanitize($_POST['name']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    
    $stmt = $conn->prepare("UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?");
    $stmt->bind_param("sssi", $name, $phone, $address, $_SESSION['user_id']);
    
    if ($stmt->execute()) {
        $success_message = "Profile updated successfully!";
        $_SESSION['user_name'] = $name;
    }
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $currentPassword = $_POST['current_password'];
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];
    
    $user = getSingleRow("SELECT password FROM users WHERE id = ?", [$_SESSION['user_id']]);
    
    // WARNING: Plain text password - only for development!
    if ($currentPassword === $user['password']) {
        if ($newPassword === $confirmPassword) {
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->bind_param("si", $newPassword, $_SESSION['user_id']);
            if ($stmt->execute()) {
                $password_success = "Password changed successfully!";
            }
            $stmt->close();
        } else {
            $password_error = "New passwords do not match!";
        }
    } else {
        $password_error = "Current password is incorrect!";
    }
}

$user = getSingleRow("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - STRAPLY</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="profile-section">
        <div class="container">
            <h1>My Profile</h1>
            
            <div class="profile-content">
                <!-- Profile Header with Photo -->
                <div class="profile-header">
                    <div class="profile-photo-container">
                        <?php 
                        $photoPath = $user['profile_photo'] ? 'uploads/profiles/' . $user['profile_photo'] : 'assets/images/default-avatar.png';
                        ?>
                        <img src="<?php echo $photoPath; ?>" alt="Profile Photo" class="profile-photo" id="profilePhotoPreview">
                        <label for="profilePhotoInput" class="photo-upload-btn">📷</label>
                        <input type="file" id="profilePhotoInput" accept="image/*" style="display: none;">
                    </div>
                    <div class="profile-header-info">
                        <h2><?php echo htmlspecialchars($user['name']); ?></h2>
                        <p><?php echo htmlspecialchars($user['email']); ?></p>
                        <div class="profile-stats">
                            <?php
                            $conn = getDBConnection();
                            $orderCount = getSingleRow("SELECT COUNT(*) as total FROM orders WHERE user_id = ?", [$_SESSION['user_id']]);
                            $memberSince = date('F Y', strtotime($user['created_at']));
                            $conn->close();
                            ?>
                            <div class="stat-item">
                                <span class="stat-value"><?php echo $orderCount['total']; ?></span>
                                <span class="stat-label">Orders</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value"><?php echo $memberSince; ?></span>
                                <span class="stat-label">Member Since</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="profile-tabs">
                    <button class="tab-btn active" onclick="showProfileTab('info')">Profile Info</button>
                    <button class="tab-btn" onclick="showProfileTab('password')">Change Password</button>
                    <button class="tab-btn" onclick="showProfileTab('orders')">My Orders</button>
                </div>

                <div id="tabInfo" class="tab-content active">
                    <?php if (isset($success_message)): ?>
                        <div class="alert alert-success"><?php echo $success_message; ?></div>
                    <?php endif; ?>
                    <div class="profile-card">
                        <h3>Personal Information</h3>
                        <form method="POST" class="profile-form">
                            <div class="form-group">
                                <label>Full Name</label>
                                <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                                <small>Email cannot be changed</small>
                            </div>
                            <div class="form-group">
                                <label>Phone</label>
                                <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">
                            </div>
                            <div class="form-group">
                                <label>Address</label>
                                <textarea name="address" rows="4"><?php echo htmlspecialchars($user['address']); ?></textarea>
                            </div>
                            <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
                        </form>
                    </div>
                </div>

                <div id="tabPassword" class="tab-content">
                    <?php if (isset($password_success)): ?>
                        <div class="alert alert-success"><?php echo $password_success; ?></div>
                    <?php endif; ?>
                    <?php if (isset($password_error)): ?>
                        <div class="alert alert-error"><?php echo $password_error; ?></div>
                    <?php endif; ?>
                    <div class="profile-card">
                        <h3>Change Password</h3>
                        <form method="POST" class="profile-form">
                            <div class="form-group">
                                <label>Current Password</label>
                                <input type="password" name="current_password" required>
                            </div>
                            <div class="form-group">
                                <label>New Password</label>
                                <input type="password" name="new_password" required>
                            </div>
                            <div class="form-group">
                                <label>Confirm New Password</label>
                                <input type="password" name="confirm_password" required>
                            </div>
                            <button type="submit" name="change_password" class="btn btn-primary">Change Password</button>
                        </form>
                    </div>
                </div>

                <div id="tabOrders" class="tab-content">
                    <div class="profile-card">
                        <h3>My Orders</h3>
                        <p>View all your order history and track your shipments.</p>
                        <a href="orders.php" class="btn btn-primary">View All Orders</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script>
    function showProfileTab(tab) {
        document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
        document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
        document.getElementById('tab' + tab.charAt(0).toUpperCase() + tab.slice(1)).classList.add('active');
        event.target.classList.add('active');
    }
    
    // Profile photo upload
    document.getElementById('profilePhotoInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;
        
        // Preview image
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('profilePhotoPreview').src = e.target.result;
        };
        reader.readAsDataURL(file);
        
        // Upload image
        const formData = new FormData();
        formData.append('profile_photo', file);
        
        fetch('api/upload-profile-photo.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Profile photo updated successfully!');
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            alert('Upload failed. Please try again.');
            console.error('Error:', error);
        });
    });
    </script>
</body>
</html>

