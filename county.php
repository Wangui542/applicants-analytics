<?php require_once 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>County Breakdown</title>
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
        .main-wrapper {
            min-height: calc(100vh - 200px);
        }
    </style>
</head>
<body>

<div class="top-navbar">
    <div class="logo">
        <img src="logo.png" alt="Logo" onerror="this.style.display='none'">
    </div>
    <div class="nav-title">County Breakdown by Course</div>
    <div style="width: 50px;"></div>
</div>

<div class="hero-image"></div>

<div class="main-wrapper">
    <div class="content">
        <a href="index.php" class="back-btn">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>

        <div class="county-section">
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
            
            // Complete intake list - Hardcoded (Jan 2024 - Jan 2026)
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
                
                <!-- INTAKE Selector -->
                <div class="filter-group">
                    <label>
                        </i> Select Intake:
                    </label>
                    <div class="custom-select" id="intakeSelect">
                        <div class="select-trigger" onclick="toggleDropdown('intakeSelect')">
                            <span id="selectedIntakeDisplay">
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
            
            <!-- County Table -->
            <div class="overflow-x-auto">
                <div class="selected-info">
                    </i>
                     <?php echo htmlspecialchars($selectedCourse); ?>
                    <?php if(!empty($selectedIntake)): ?>
                        <span style="color: #a01705;"> | Intake: <?php echo htmlspecialchars($selectedIntake); ?></span>
                    <?php else: ?>
                        <span style="color: #666;"> | All Intakes</span>
                    <?php endif; ?>
                </div>
                
                <table class="w-full" style="border-collapse: collapse; width: 100%;">
                    <thead>
                        <tr style="background-color: #041e42; color: white;">
                            <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">County</th>
                            <th style="padding: 12px; text-align: center; border: 1px solid #ddd;">Applicants</th>
                            <th style="padding: 12px; text-align: center; border: 1px solid #ddd;">Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Build WHERE clause for the specific course and intake
                        $whereClause = "r.prog = '" . $conn->real_escape_string($selectedCourse) . "'";
                        if(!empty($selectedIntake)) {
                            $whereClause .= " AND r.intake = '" . $conn->real_escape_string($selectedIntake) . "'";
                        }
                        
                        // Get total for selected course
                        $totalResult = $conn->query("SELECT COUNT(*) as total FROM registrations r WHERE $whereClause");
                        $total = $totalResult->fetch_assoc()['total'];
                        
                        // LEFT JOIN to show ALL counties
                        $result = $conn->query("
                            SELECT 
                                c.county_name as county,
                                COUNT(r.county) as count
                            FROM counties c
                            LEFT JOIN registrations r 
                                ON c.county_name = r.county 
                                AND " . $whereClause . "
                            GROUP BY c.county_name
                            ORDER BY count DESC, c.county_name ASC
                        ");
                        
                        if($result && $result->num_rows > 0):
                            while($row = $result->fetch_assoc()):
                                $count = $row['count'];
                                $percentage = $total > 0 ? round(($count / $total) * 100, 1) : 0;
                        ?>
                        <tr style="border-bottom: 1px solid #ddd;">
                            <td style="padding: 10px; border: 1px solid #ddd;">
                                <i  style="color: #041e42; margin-right: 8px;"></i>
                                <?php echo htmlspecialchars($row['county']); ?>
                            </td>
                            <td style="padding: 10px; text-align: center; border: 1px solid #ddd;">
                                <strong><?php echo $count; ?></strong>
                            </td>
                            <td style="padding: 10px; text-align: center; border: 1px solid #ddd;">
                                <strong><?php echo $percentage; ?>%</strong>
                            </td>
                        </tr>
                        <?php 
                            endwhile;
                        else:
                        ?>
                        <tr>
                            <td colspan="3" style="padding: 40px; text-align: center;">No county data available</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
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