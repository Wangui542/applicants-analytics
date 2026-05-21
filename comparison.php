<?php require_once 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intake Comparison</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .comparison-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 100%;
        }
        .card-title {
            font-size: 22px;
            font-weight: bold;
            color: #041e42;
            margin-bottom: 25px;
            padding-bottom: 12px;
            border-bottom: 3px solid #a01705;
        }
        .view-selector, .intake-selector, .course-selector {
            margin-bottom: 25px;
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }
        .view-selector select, .intake-selector select, .course-selector select {
            padding: 10px 18px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            background: white;
            min-width: 200px;
        }
        .btn-compare {
            background: #041e42;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-compare:hover {
            background: #a01705;
        }
        /* Back button styling - matching other buttons */
        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #041e42;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        .back-button:hover {
            background: #a01705;
            transform: translateY(-2px);
        }
        .comparison-stats {
            display: flex;
            justify-content: space-between;
            gap: 30px;
            margin: 25px 0;
        }
        .stat-box {
            flex: 1;
            text-align: center;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 10px;
        }
        .stat-box .intake-name {
            font-weight: bold;
            color: #041e42;
            margin-bottom: 10px;
            font-size: 15px;
        }
        .stat-box .number {
            font-size: 32px;
            font-weight: bold;
            color: #041e42;
        }
        .stat-box .label {
            font-size: 11px;
            color: #666;
            margin-top: 5px;
        }
        .gender-breakdown {
            display: flex;
            justify-content: center;
            gap: 25px;
            margin-top: 10px;
            padding-top: 8px;
            border-top: 1px solid #ddd;
        }
        .gender-item {
            text-align: center;
        }
        .gender-item .gender-label {
            font-size: 11px;
            color: #666;
        }
        .gender-item .gender-number {
            font-size: 18px;
            font-weight: bold;
            color: #041e42;
        }
        .county-container {
            max-height: 550px;
            overflow-y: auto;
            margin-top: 15px;
            border: 1px solid #eee;
            border-radius: 8px;
        }
        .county-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        .county-table th {
            background: #041e42;
            color: white;
            padding: 12px 8px;
            text-align: center;
            position: sticky;
            top: 0;
        }
        .county-table th:first-child {
            text-align: left;
            position: sticky;
            left: 0;
            background: #041e42;
            z-index: 2;
        }
        .county-table td {
            padding: 8px;
            border-bottom: 1px solid #eee;
            text-align: center;
        }
        .county-table td:first-child {
            text-align: left;
            font-weight: bold;
            color: #041e42;
            position: sticky;
            left: 0;
            background: white;
            z-index: 1;
        }
        .county-table tr:hover td:first-child {
            background: #f5f5f5;
        }
        .county-percent {
            color: #a01705;
            font-size: 11px;
        }
        .info-note {
            text-align: center;
            padding: 40px;
            color: #666;
            font-size: 14px;
            background: #f9f9f9;
            border-radius: 8px;
        }
        .top-courses {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 25px;
        }
        .top-course-box {
            background: #f9f9f9;
            border-radius: 8px;
            padding: 15px;
        }
        .top-course-box h4 {
            color: #041e42;
            margin-bottom: 12px;
            font-size: 15px;
        }
        .top-course-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 13px;
            border-bottom: 1px solid #eee;
        }
        .course-info-box {
            margin-bottom: 20px;
            padding: 8px 12px;
            background: #f0f0f0;
            border-radius: 6px;
            font-size: 13px;
        }
        .small-heading {
            font-size: 12px;
            font-weight: bold;
            color: #041e42;
            margin-bottom: 5px;
        }
        @media (max-width: 768px) {
            .comparison-stats {
                flex-direction: column;
            }
            .top-courses {
                grid-template-columns: 1fr;
            }
            .county-table {
                font-size: 11px;
            }
            .county-table th, .county-table td {
                padding: 5px;
            }
        }
    </style>
</head>
<body>

<div class="top-navbar">
    <div class="logo">
        <img src="logo.png" alt="Logo" onerror="this.style.display='none'">
    </div>
    <div class="nav-title">Intake Comparison</div>
    <div style="width: 50px;"></div>
</div>

<div class="hero-image"></div>

<div class="content">
    <!-- Back button styled like others -->
    <a href="index.php" class="back-button">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
    
    <div class="comparison-card">
        <div class="card-title">
        </i> Intake Comparison
        </div>
        
        <?php
        // Get selected values
        $viewMode = isset($_GET['view']) ? $_GET['view'] : 'overall';
        $intake1 = isset($_GET['intake1']) ? $_GET['intake1'] : '';
        $intake2 = isset($_GET['intake2']) ? $_GET['intake2'] : '';
        $selectedCourse = isset($_GET['course']) ? $_GET['course'] : '';
        
        // Get all available intakes
        $allIntakes = $conn->query("SELECT DISTINCT intake FROM registrations WHERE intake IS NOT NULL AND intake != '' ORDER BY intake DESC");
        $intakeOptions = [];
        while($row = $allIntakes->fetch_assoc()) {
            $intakeOptions[] = $row['intake'];
        }
        ?>
        
        <!-- View Mode Selector -->
        <div class="view-selector">
            <label style="font-weight: bold; color: #041e42;">Compare by:</label>
            <select id="viewMode" onchange="changeView()">
                <option value="overall" <?php echo $viewMode == 'overall' ? 'selected' : ''; ?>> Overall Intake (Total + Gender)</option>
                <option value="course" <?php echo $viewMode == 'course' ? 'selected' : ''; ?>> By Course</option>
                <option value="county" <?php echo $viewMode == 'county' ? 'selected' : ''; ?>> By County (Male/Female per County)</option>
            </select>
        </div>
        
        <!-- Intake Selectors -->
        <div class="intake-selector">
            <select id="intake1" onchange="updateComparison()">
    
                <?php foreach($intakeOptions as $intake): ?>
                    <option value="<?php echo htmlspecialchars($intake); ?>" <?php echo ($intake1 == $intake) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($intake); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            
            <span style="font-weight: bold; color: #a01705; font-size: 18px;">VS</span>
            
            <select id="intake2" onchange="updateComparison()">
            
                <?php foreach($intakeOptions as $intake): ?>
                    <option value="<?php echo htmlspecialchars($intake); ?>" <?php echo ($intake2 == $intake) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($intake); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            
            <button class="btn-compare" onclick="updateComparison()">
                </i> Compare
            </button>
        </div>
        
        <!-- Course Selector (shows for course and county mode) -->
        <div id="courseSelectorDiv" style="display: <?php echo ($viewMode == 'overall') ? 'none' : 'block'; ?>; margin-bottom: 20px;">
            <div class="small-heading">Select Course</div>
            <select id="courseSelect" onchange="updateComparison()" style="padding: 10px 18px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; background: white; width: 100%; max-width: 400px;">
                <option value="">-- Select a course --</option>
                <?php 
                $courses = $conn->query("SELECT DISTINCT prog FROM registrations ORDER BY prog");
                while($row = $courses->fetch_assoc()): 
                    $selected = ($selectedCourse == $row['prog']) ? 'selected' : '';
                ?>
                    <option value="<?php echo htmlspecialchars($row['prog']); ?>" <?php echo $selected; ?>>
                        <?php echo htmlspecialchars(substr($row['prog'], 0, 50)); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <?php if(!empty($intake1) && !empty($intake2)): 
            
            if($viewMode == 'overall') {
                // OVERALL MODE - Compare total applicants + gender
                $stats1 = $conn->query("
                    SELECT 
                        COUNT(*) as total,
                        SUM(CASE WHEN gender = 'Male' THEN 1 ELSE 0 END) as males,
                        SUM(CASE WHEN gender = 'Female' THEN 1 ELSE 0 END) as females
                    FROM registrations WHERE intake = '" . $conn->real_escape_string($intake1) . "'
                ")->fetch_assoc();
                
                $stats2 = $conn->query("
                    SELECT 
                        COUNT(*) as total,
                        SUM(CASE WHEN gender = 'Male' THEN 1 ELSE 0 END) as males,
                        SUM(CASE WHEN gender = 'Female' THEN 1 ELSE 0 END) as females
                    FROM registrations WHERE intake = '" . $conn->real_escape_string($intake2) . "'
                ")->fetch_assoc();
                ?>
                
                <div class="comparison-stats">
                    <div class="stat-box">
                        <div class="intake-name"><?php echo htmlspecialchars($intake1); ?></div>
                        <div class="number"><?php echo $stats1['total']; ?></div>
                        <div class="label">Total Applicants</div>
                        <div class="gender-breakdown">
                            <div class="gender-item">
                                <div class="gender-label">Male</div>
                                <div class="gender-number"><?php echo $stats1['males']; ?></div>
                            </div>
                            <div class="gender-item">
                                <div class="gender-label">Female</div>
                                <div class="gender-number"><?php echo $stats1['females']; ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="stat-box">
                        <div class="intake-name"><?php echo htmlspecialchars($intake2); ?></div>
                        <div class="number"><?php echo $stats2['total']; ?></div>
                        <div class="label">Total Applicants</div>
                        <div class="gender-breakdown">
                            <div class="gender-item">
                                <div class="gender-label">Male</div>
                                <div class="gender-number"><?php echo $stats2['males']; ?></div>
                            </div>
                            <div class="gender-item">
                                <div class="gender-label">Female</div>
                                <div class="gender-number"><?php echo $stats2['females']; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Top Courses for each intake -->
                <div class="top-courses">
                    <div class="top-course-box">
                        <h4> Top Courses: <?php echo htmlspecialchars($intake1); ?></h4>
                        <?php
                        $top1 = $conn->query("
                            SELECT prog, COUNT(*) as total 
                            FROM registrations 
                            WHERE intake = '" . $conn->real_escape_string($intake1) . "'
                            GROUP BY prog 
                            ORDER BY total DESC 
                            LIMIT 5
                        ");
                        $rank = 1;
                        while($row = $top1->fetch_assoc()):
                        ?>
                        <div class="top-course-item">
                            <span><?php echo $rank++; ?>. <?php echo htmlspecialchars(substr($row['prog'], 0, 35)); ?></span>
                            <span style="font-weight: bold; color: #041e42;"><?php echo $row['total']; ?></span>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    <div class="top-course-box">
                        <h4> Top Courses: <?php echo htmlspecialchars($intake2); ?></h4>
                        <?php
                        $top2 = $conn->query("
                            SELECT prog, COUNT(*) as total 
                            FROM registrations 
                            WHERE intake = '" . $conn->real_escape_string($intake2) . "'
                            GROUP BY prog 
                            ORDER BY total DESC 
                            LIMIT 5
                        ");
                        $rank = 1;
                        while($row = $top2->fetch_assoc()):
                        ?>
                        <div class="top-course-item">
                            <span><?php echo $rank++; ?>. <?php echo htmlspecialchars(substr($row['prog'], 0, 35)); ?></span>
                            <span style="font-weight: bold; color: #041e42;"><?php echo $row['total']; ?></span>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
                
            <?php } elseif($viewMode == 'course' && !empty($selectedCourse)) {
                // COURSE MODE - Compare specific course across intakes
                $stats1 = $conn->query("
                    SELECT 
                        COUNT(*) as total,
                        SUM(CASE WHEN gender = 'Male' THEN 1 ELSE 0 END) as males,
                        SUM(CASE WHEN gender = 'Female' THEN 1 ELSE 0 END) as females
                    FROM registrations 
                    WHERE intake = '" . $conn->real_escape_string($intake1) . "'
                    AND prog = '" . $conn->real_escape_string($selectedCourse) . "'
                ")->fetch_assoc();
                
                $stats2 = $conn->query("
                    SELECT 
                        COUNT(*) as total,
                        SUM(CASE WHEN gender = 'Male' THEN 1 ELSE 0 END) as males,
                        SUM(CASE WHEN gender = 'Female' THEN 1 ELSE 0 END) as females
                    FROM registrations 
                    WHERE intake = '" . $conn->real_escape_string($intake2) . "'
                    AND prog = '" . $conn->real_escape_string($selectedCourse) . "'
                ")->fetch_assoc();
                ?>
                
                <div class="course-info-box">
                    </i> 
                    <strong><?php echo htmlspecialchars($selectedCourse); ?></strong>
                </div>
                
                <div class="comparison-stats">
                    <div class="stat-box">
                        <div class="intake-name"><?php echo htmlspecialchars($intake1); ?></div>
                        <div class="number"><?php echo $stats1['total']; ?></div>
                        <div class="label">Total Applicants</div>
                        <div class="gender-breakdown">
                            <div class="gender-item">
                                <div class="gender-label">Male</div>
                                <div class="gender-number"><?php echo $stats1['males']; ?></div>
                            </div>
                            <div class="gender-item">
                                <div class="gender-label">Female</div>
                                <div class="gender-number"><?php echo $stats1['females']; ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="stat-box">
                        <div class="intake-name"><?php echo htmlspecialchars($intake2); ?></div>
                        <div class="number"><?php echo $stats2['total']; ?></div>
                        <div class="label">Total Applicants</div>
                        <div class="gender-breakdown">
                            <div class="gender-item">
                                <div class="gender-label">Male</div>
                                <div class="gender-number"><?php echo $stats2['males']; ?></div>
                            </div>
                            <div class="gender-item">
                                <div class="gender-label">Female</div>
                                <div class="gender-number"><?php echo $stats2['females']; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                
            <?php } elseif($viewMode == 'county' && !empty($selectedCourse)) {
                // COUNTY MODE - Show Male/Female breakdown per county
                ?>
                
                <div class="course-info-box">
                    </i> 
                    <strong><?php echo htmlspecialchars($selectedCourse); ?></strong>
                </div>
                
                <div class="county-container">
                    <table class="county-table">
                        <thead>
                            <tr>
                                <th rowspan="2" style="position: sticky; left: 0; background: #041e42; z-index: 2;">County</th>
                                <th colspan="3" style="text-align: center; position: sticky; top: 0; background: #041e42; z-index: 1;"><?php echo htmlspecialchars($intake1); ?></th>
                                <th colspan="3" style="text-align: center; position: sticky; top: 0; background: #041e42; z-index: 1;"><?php echo htmlspecialchars($intake2); ?></th>
                            </tr>
                            <tr>
                                <th style="position: sticky; top: 40px; left: 0; background: #041e42; z-index: 2;">Male</th>
                                <th style="position: sticky; top: 40px; background: #041e42; z-index: 1;">Female</th>
                                <th style="position: sticky; top: 40px; background: #041e42; z-index: 1;">Total</th>
                                <th style="position: sticky; top: 40px; background: #041e42; z-index: 1;">Male</th>
                                <th style="position: sticky; top: 40px; background: #041e42; z-index: 1;">Female</th>
                                <th style="position: sticky; top: 40px; background: #041e42; z-index: 1;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $countiesList = $conn->query("SELECT county_name FROM counties ORDER BY county_name");
                            while($county = $countiesList->fetch_assoc()):
                                $countyName = $county['county_name'];
                                
                                $c1_male = $conn->query("
                                    SELECT COUNT(*) as count FROM registrations 
                                    WHERE intake = '" . $conn->real_escape_string($intake1) . "'
                                    AND prog = '" . $conn->real_escape_string($selectedCourse) . "'
                                    AND county = '" . $conn->real_escape_string($countyName) . "'
                                    AND gender = 'Male'
                                ")->fetch_assoc()['count'];
                                
                                $c1_female = $conn->query("
                                    SELECT COUNT(*) as count FROM registrations 
                                    WHERE intake = '" . $conn->real_escape_string($intake1) . "'
                                    AND prog = '" . $conn->real_escape_string($selectedCourse) . "'
                                    AND county = '" . $conn->real_escape_string($countyName) . "'
                                    AND gender = 'Female'
                                ")->fetch_assoc()['count'];
                                
                                $c1_total = $c1_male + $c1_female;
                                
                                $c2_male = $conn->query("
                                    SELECT COUNT(*) as count FROM registrations 
                                    WHERE intake = '" . $conn->real_escape_string($intake2) . "'
                                    AND prog = '" . $conn->real_escape_string($selectedCourse) . "'
                                    AND county = '" . $conn->real_escape_string($countyName) . "'
                                    AND gender = 'Male'
                                ")->fetch_assoc()['count'];
                                
                                $c2_female = $conn->query("
                                    SELECT COUNT(*) as count FROM registrations 
                                    WHERE intake = '" . $conn->real_escape_string($intake2) . "'
                                    AND prog = '" . $conn->real_escape_string($selectedCourse) . "'
                                    AND county = '" . $conn->real_escape_string($countyName) . "'
                                    AND gender = 'Female'
                                ")->fetch_assoc()['count'];
                                
                                $c2_total = $c2_male + $c2_female;
                                
                                $percent1_male = $c1_total > 0 ? round(($c1_male / $c1_total) * 100, 1) : 0;
                                $percent1_female = $c1_total > 0 ? round(($c1_female / $c1_total) * 100, 1) : 0;
                                $percent2_male = $c2_total > 0 ? round(($c2_male / $c2_total) * 100, 1) : 0;
                                $percent2_female = $c2_total > 0 ? round(($c2_female / $c2_total) * 100, 1) : 0;
                            ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($countyName); ?></strong></td>
                                <td><?php echo $c1_male; ?><br><span class="county-percent"><?php echo $percent1_male; ?>%</span></td>
                                <td><?php echo $c1_female; ?><br><span class="county-percent"><?php echo $percent1_female; ?>%</span></td>
                                <td><strong><?php echo $c1_total; ?></strong></td>
                                <td><?php echo $c2_male; ?><br><span class="county-percent"><?php echo $percent2_male; ?>%</span></td>
                                <td><?php echo $c2_female; ?><br><span class="county-percent"><?php echo $percent2_female; ?>%</span></td>
                                <td><strong><?php echo $c2_total; ?></strong></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                
            <?php } else { ?>
                <div class="info-note">
                    <i class="fas fa-info-circle"></i> Please select a course to compare
                </div>
            <?php } ?>
            
        <?php else: ?>
            <div class="info-note">
            
                <p>Select two intakes above to compare application trends</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="footer">
    <p>&copy; <?php echo date('Y'); ?> Zetech University - Course Application Analytics</p>
</div>

<script>
function changeView() {
    let viewMode = document.getElementById('viewMode').value;
    let intake1 = document.getElementById('intake1').value;
    let intake2 = document.getElementById('intake2').value;
    let course = document.getElementById('courseSelect') ? document.getElementById('courseSelect').value : '';
    
    let url = 'comparison.php?view=' + viewMode;
    if(intake1) url += '&intake1=' + encodeURIComponent(intake1);
    if(intake2) url += '&intake2=' + encodeURIComponent(intake2);
    if(course) url += '&course=' + encodeURIComponent(course);
    
    window.location.href = url;
}

function updateComparison() {
    let viewMode = document.getElementById('viewMode').value;
    let intake1 = document.getElementById('intake1').value;
    let intake2 = document.getElementById('intake2').value;
    let course = document.getElementById('courseSelect') ? document.getElementById('courseSelect').value : '';
    
    let url = 'comparison.php?view=' + viewMode;
    if(intake1) url += '&intake1=' + encodeURIComponent(intake1);
    if(intake2) url += '&intake2=' + encodeURIComponent(intake2);
    if(course) url += '&course=' + encodeURIComponent(course);
    
    window.location.href = url;
}

document.addEventListener('DOMContentLoaded', function() {
    let viewMode = document.getElementById('viewMode');
    if(viewMode) {
        function toggleCourseSelector() {
            let courseDiv = document.getElementById('courseSelectorDiv');
            if(courseDiv) {
                courseDiv.style.display = (viewMode.value === 'overall') ? 'none' : 'block';
            }
        }
        viewMode.addEventListener('change', toggleCourseSelector);
        toggleCourseSelector();
    }
});
</script>

</body>
</html>