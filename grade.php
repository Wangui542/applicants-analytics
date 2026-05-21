<?php require_once 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grade Breakdown</title>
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
    <div class="nav-title">Grade Breakdown by Course</div>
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
            // Auto-detect the grade column name
            $columns = $conn->query("SHOW COLUMNS FROM registrations");
            $gradeColumn = 'mean_grade'; // default
            while($col = $columns->fetch_assoc()) {
                $colName = strtolower($col['Field']);
                if(strpos($colName, 'grade') !== false || strpos($colName, 'mean') !== false) {
                    $gradeColumn = $col['Field'];
                    break;
                }
            }
            
            // Get selected values from URL
            $selectedCourse = isset($_GET['course']) ? $_GET['course'] : '';
            $selectedIntake = isset($_GET['intake']) ? $_GET['intake'] : '';
            
            // Get all unique courses
            $courses = $conn->query("SELECT DISTINCT prog FROM registrations ORDER BY prog");
            
            // If no course selected, set to empty (All Courses)
            if(empty($selectedCourse)) {
                $selectedCourse = '';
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
            
            // All possible grades in order
            $allGrades = ['A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'C-', 'D+', 'D', 'E'];
            ?>
            
            <!-- FILTERS ROW - Horizontal Layout -->
            <div class="filters-row">
                <!-- COURSE Selector with "All Courses" option -->
                <div class="filter-group">
                    <label>
                        </i> Select Course:
                    </label>
                    <div class="custom-select" id="courseSelect">
                        <div class="select-trigger" onclick="toggleDropdown('courseSelect')">
                            <span id="selectedCourseDisplay">
                                <?php 
                                if(empty($selectedCourse)) {
                                    echo "All Courses (Total Overview)";
                                } else {
                                    echo htmlspecialchars(substr($selectedCourse, 0, 50));
                                }
                                ?>
                            </span>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="select-dropdown" id="courseDropdown">
                            <!-- All Courses option -->
                            <div class="select-option" onclick="selectCourse('')" style="font-weight: bold; background-color: #f0f0f0;">
                                 All Courses (Total Overview)
                            </div>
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
            
            <!-- Grade Table -->
            <div class="overflow-x-auto">
                <div class="selected-info">
                </i>
                    <?php if(empty($selectedCourse)): ?>
                        <strong>ALL COURSES (Total Overview)</strong>
                    <?php else: ?>
                        <strong><?php echo htmlspecialchars($selectedCourse); ?></strong>
                    <?php endif; ?>
                    <?php if(!empty($selectedIntake)): ?>
                        <span style="color: #a01705;"> | Intake: <?php echo htmlspecialchars($selectedIntake); ?></span>
                    <?php else: ?>
                        <span style="color: #666;"> | All Intakes</span>
                    <?php endif; ?>
                </div>
                
                <table class="w-full" style="border-collapse: collapse; width: 100%;">
                    <thead>
                        <tr style="background-color: #041e42; color: white;">
                            <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">Grade</th>
                            <th style="padding: 12px; text-align: center; border: 1px solid #ddd;">Applicants</th>
                            <th style="padding: 12px; text-align: center; border: 1px solid #ddd;">Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Escape the column name with backticks
                        $gradeColumnSafe = "`" . str_replace("`", "``", $gradeColumn) . "`";
                        
                        // Build WHERE clause based on selections
                        $whereClause = "";
                        if(!empty($selectedCourse)) {
                            $whereClause = "prog = '" . $conn->real_escape_string($selectedCourse) . "'";
                        }
                        if(!empty($selectedIntake)) {
                            if(!empty($whereClause)) {
                                $whereClause .= " AND intake = '" . $conn->real_escape_string($selectedIntake) . "'";
                            } else {
                                $whereClause = "intake = '" . $conn->real_escape_string($selectedIntake) . "'";
                            }
                        }
                        
                        $wherePrefix = !empty($whereClause) ? "WHERE $whereClause" : "";
                        
                        // Get total for selected filters
                        $totalQuery = "SELECT COUNT(*) as total FROM registrations $wherePrefix";
                        $totalResult = $conn->query($totalQuery);
                        $total = $totalResult->fetch_assoc()['total'];
                        
                        // Get actual grade counts from database
                        $gradeCounts = [];
                        $gradeQuery = "SELECT $gradeColumnSafe as grade_value, COUNT(*) as count 
                                      FROM registrations $wherePrefix 
                                      GROUP BY $gradeColumnSafe";
                        $result = $conn->query($gradeQuery);
                        if($result) {
                            while($row = $result->fetch_assoc()) {
                                $gradeCounts[$row['grade_value']] = $row['count'];
                            }
                        }
                        
                        // Loop through all possible grades
                        foreach($allGrades as $grade):
                            $count = isset($gradeCounts[$grade]) ? $gradeCounts[$grade] : 0;
                            $percentage = $total > 0 ? round(($count / $total) * 100, 1) : 0;
                        ?>
                        <tr style="border-bottom: 1px solid #ddd;">
                            <td style="padding: 10px; border: 1px solid #ddd;">
                                <span style="font-weight: bold; color: #000;"><?php echo $grade; ?></span>
                            </td>
                            <td style="padding: 10px; text-align: center; border: 1px solid #ddd;">
                                <strong><?php echo $count; ?></strong>
                            </td>
                            <td style="padding: 10px; text-align: center; border: 1px solid #ddd;">
                                <strong><?php echo $percentage; ?>%</strong>
                            </td>
                        </tr>
                        <?php endforeach; ?>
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