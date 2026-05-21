<?php require_once 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gender Breakdown</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .filters-row {
            display: flex;
            gap: 30px;
            margin-bottom: 30px;
            flex-wrap: wrap;
            align-items: flex-end;
        }
        .filter-group {
            flex: 1;
            min-width: 250px;
        }
        .filter-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #041e42;
        }
    </style>
</head>
<body>

<div class="top-navbar">
    <div class="logo">
        <img src="logo.png" alt="Logo" onerror="this.style.display='none'">
    </div>
    <div class="nav-title">Gender Breakdown by Course</div>
    <div style="width: 50px;"></div>
</div>

<div class="hero-image"></div>

<div class="content">
    <a href="index.php" class="back-btn">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>

    <div class="gender-section">
        <?php
        // Get selected values from URL
        $selectedCourse = isset($_GET['course']) ? $_GET['course'] : '';
        $selectedIntake = isset($_GET['intake']) ? $_GET['intake'] : '';
        
        // Get all unique courses
        $courses = $conn->query("SELECT DISTINCT prog FROM registrations ORDER BY prog");
        
        // If no course selected, get the first one
        if(empty($selectedCourse) && $courses->num_rows > 0) {
            $first = $courses->fetch_assoc();
            $selectedCourse = $first['prog'];
        }
        
        // Complete intake list - Hardcoded
        $intakeList = [
            '2024 January',
            '2024 May', 
            '2024 September',
            '2025 January',
            '2025 May',
            '2025 September',
            '2026 January'
        ];
        ?>
        
        <!-- FILTERS ROW - Horizontal Layout -->
        <div class="filters-row">
            <!-- COURSE Selector -->
            <div class="filter-group">
                <label>
                    </i> Select Course:
                </label>
                <div class="custom-select" id="courseSelect">
                    <div class="select-trigger" onclick="toggleDropdown('courseSelect')">
                        <span id="selectedCourseDisplay">
                        </i>
                            <?php echo htmlspecialchars(substr($selectedCourse, 0, 50)); ?>
                        </span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="select-dropdown" id="courseDropdown">
                        <?php
                        $courses = $conn->query("SELECT DISTINCT prog FROM registrations ORDER BY prog");
                        while($row = $courses->fetch_assoc()):
                        ?>
                        <div class="select-option" onclick="selectCourse('<?php echo addslashes($row['prog']); ?>')">
                            <?php echo htmlspecialchars($row['prog']); ?>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
            
            <!-- INTAKE Selector - Hardcoded list -->
            <div class="filter-group">
                <label>
                    </i> Select Intake:
                </label>
                <div class="custom-select" id="intakeSelect">
                    <div class="select-trigger" onclick="toggleDropdown('intakeSelect')">
                        <span id="selectedIntakeDisplay">
                            </i>
                            <?php 
                            if(empty($selectedIntake)) {
                                echo "All Intakes";
                            } else {
                                echo htmlspecialchars($selectedIntake);
                            }
                            ?>
                        </span>
                         <i class="fas fa-chevron-down"></i>
                        
                    </div>
                    <div class="select-dropdown" id="intakeDropdown">
                        <div class="select-option" onclick="selectIntake('')">
                             All Intakes
                        </div>
                        <?php foreach($intakeList as $intake): ?>
                        <div class="select-option" onclick="selectIntake('<?php echo $intake; ?>')">
                             <?php echo $intake; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Gender Table -->
        <div class="overflow-x-auto">
            <div class="selected-info">
                </i>
        <?php echo htmlspecialchars($selectedCourse); ?>
                <?php if(!empty($selectedIntake)): ?>
                    <span style="color: #a01705;"> | Intake: <?php echo htmlspecialchars($selectedIntake); ?></span>
                <?php else: ?>
                    <span style="color: #666;"> | All Intakes

                    </span>
                   
                <?php endif; ?>
            </div>
            
            <table class="w-full">
                <thead>
                    <tr>
                        <th class="center">Male</th>
                        <th class="center">Female</th>
                        <th class="center">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Build WHERE clause based on selections
                    $whereClause = "prog = '" . $conn->real_escape_string($selectedCourse) . "'";
                    if(!empty($selectedIntake)) {
                        $whereClause .= " AND intake = '" . $conn->real_escape_string($selectedIntake) . "'";
                    }
                    
                    $result = $conn->query("
                        SELECT 
                            SUM(CASE WHEN gender = 'Male' THEN 1 ELSE 0 END) as males,
                            SUM(CASE WHEN gender = 'Female' THEN 1 ELSE 0 END) as females,
                            COUNT(*) as total
                        FROM registrations 
                        WHERE $whereClause
                    ");
                    
                    if($result && $row = $result->fetch_assoc()):
                        $males = $row['males'] ?? 0;
                        $females = $row['females'] ?? 0;
                        $total = $row['total'] ?? 0;
                    ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="center">
                            <div style="font-size: 48px; font-weight: bold; color: #a01705"><?php echo $males; ?></div>
                            <div style="color: #666; font-size: 14px;">Male Applicants</div>
                        </td>
                        <td class="center">
                            <div style="font-size: 48px; font-weight: bold; color: #a01705;"><?php echo $females; ?></div>
                            <div style="color: #666; font-size: 14px;">Female Applicants</div>
                        </td>
                        <td class="center">
                            <div style="font-size: 48px; font-weight: bold; color: #a01705"><?php echo $total; ?></div>
                            <div style="color: #666; font-size: 14px;">Total Applicants</div>
                        </td>
                    </tr>
                    <?php 
                    else:
                    ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td colspan="3" class="center" style="padding: 40px; text-align: center;">No data found for this selection</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="footer">
    <p>&copy; <?php echo date('Y'); ?> Course Application Analytics</p>
</div>

<script>
let openDropdown = null;

function toggleDropdown(dropdownId) {
    const dropdown = document.getElementById(dropdownId);
    
    if (openDropdown && openDropdown !== dropdownId) {
        document.getElementById(openDropdown).classList.remove('open');
    }
    
    dropdown.classList.toggle('open');
    
    if (dropdown.classList.contains('open')) {
        openDropdown = dropdownId;
    } else {
        openDropdown = null;
    }
}

function selectCourse(courseName) {
    let currentIntake = '<?php echo $selectedIntake; ?>';
    window.location.href = '?course=' + encodeURIComponent(courseName) + '&intake=' + encodeURIComponent(currentIntake);
}

function selectIntake(intakeName) {
    let currentCourse = '<?php echo $selectedCourse; ?>';
    window.location.href = '?course=' + encodeURIComponent(currentCourse) + '&intake=' + encodeURIComponent(intakeName);
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    if (!event.target.closest('.custom-select')) {
        if (openDropdown) {
            document.getElementById(openDropdown).classList.remove('open');
            openDropdown = null;
        }
    }
});
</script>

</body>
</html>