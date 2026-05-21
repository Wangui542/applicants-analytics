<?php require_once 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zetech Course Analytics</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="top-navbar">
    <div class="logo">
        <img src="logo.png" alt="Logo" onerror="this.style.display='none'">
    </div>
    <div class="nav-title">Course Application Analytics</div>
    <div style="width: 50px;"></div>
</div>

<div class="hero-image"></div>

<div class="content">
    <div class="data-container">
        <!-- Page Title on Dashboard -->
        <h1 style="color: #041e42; text-align: center; margin-bottom: 30px; font-size: 28px;">
            </i> Zetech Course Analytics
        </h1>
        
        <?php
        $total = $conn->query("SELECT COUNT(*) as total FROM registrations")->fetch_assoc()['total'];
        $male = $conn->query("SELECT COUNT(*) as male FROM registrations WHERE gender = 'Male'")->fetch_assoc()['male'];
        $female = $conn->query("SELECT COUNT(*) as female FROM registrations WHERE gender = 'Female'")->fetch_assoc()['female'];
        
        $malePercent = $total > 0 ? round(($male / $total) * 100, 1) : 0;
        $femalePercent = $total > 0 ? round(($female / $total) * 100, 1) : 0;
        ?>
        
        <div class="stats-container">
            <div class="stat-card">
                <h3>Total Applicants</h3>
                <div class="number"><?php echo $total; ?></div>
                <p style="font-size: 12px; color: #666; margin-top: 10px;">Overall applications</p>
            </div>
            <div class="stat-card">
                <h3>Male Applicants</h3>
                <div class="number male"><?php echo $male; ?></div>
                <p style="font-size: 12px; color: #666; margin-top: 10px;"><?php echo $malePercent; ?>% of total</p>
            </div>
            <div class="stat-card">
                <h3>Female Applicants</h3>
                <div class="number female"><?php echo $female; ?></div>
                <p style="font-size: 12px; color: #666; margin-top: 10px;"><?php echo $femalePercent; ?>% of total</p>
            </div>
        </div>

        <div class="menu-buttons">
            <a href="gender.php" class="menu-btn">
                </i> View by Gender
            </a>
            <a href="county.php" class="menu-btn">
                </i> View by County
            </a>
             <a href="grade.php" class="menu-btn">
            </i> View by Grades
            </a>
            <a href="comparison.php" class="menu-btn">
             </i> Compare Intakes
            </a>
        </div>
    </div>
</div>

<div class="footer">
    <p>&copy; <?php echo date('Y'); ?> Course Application Analytics</p>
</div>

</body>
</html>