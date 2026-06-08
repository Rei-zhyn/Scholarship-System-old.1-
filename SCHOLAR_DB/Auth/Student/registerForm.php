<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');
$courses_query = "SELECT course_code, course_name FROM courses ORDER BY course_name";
$courses_result = $conn->query($courses_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration — Top Scholar</title>
    <link rel="stylesheet" href="/SCHOLAR_DB/Home/style.css">
     <style>
        
        body {
            overflow: hidden;
        }

        .form-section {
            padding: 0;
            height: calc(100vh - 58px);
            align-items: center;
            justify-content: center;
        }

        .form-card {
            padding: 20px 32px 16px;
            max-width: 780px;
            width: 100%;
            box-shadow: 0 6px 28px rgba(0,0,0,0.10);
        }

        .form-header {
            margin-bottom: 12px;
        }

        .form-header h2 {
            font-size: 20px;
            margin-bottom: 2px;
        }

        .form-header p {
            font-size: 12px;
        }

        .scholar-form {
            gap: 8px;
        }

        .form-row {
            gap: 10px;
        }

        .form-row-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 10px;
        }

        .form-row-3.row-academic {
            grid-template-columns: 160px 1fr 150px;
        }

        .form-group {
            gap: 3px;
            min-width: 0; 
        }

        .form-group label {
            font-size: 11px;
            letter-spacing: 0.2px;
        }

        .form-group input,
        .form-group select {
            padding: 7px 12px;
            font-size: 13px;
            border-radius: 6px;
            width: 100%;      
            min-width: 0;     
        }

        .form-group textarea {
            padding: 7px 12px;
            border: 1.5px solid #dde3ec;
            border-radius: 6px;
            font-size: 13px;
            font-family: 'Lato', sans-serif;
            color: var(--text-dark);
            background: #fafbfd;
            resize: none;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            height: 52px;
            width: 100%;
            min-width: 0;
        }

        .form-group textarea:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(37,99,168,0.12);
            background: var(--white);
        }

        .btn-submit {
            padding: 10px;
            font-size: 14px;
            margin-top: 4px;
        }

        .form-footer {
            margin-top: 8px;
            font-size: 12px;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 16px;
            background: transparent;
            border: 1.5px solid #dde3ec;
            border-radius: 50px;
            font-family: 'Lato', sans-serif;
            font-size: 13px;
            font-weight: 700;
            color: #64748b;
            cursor: pointer;
            text-decoration: none;
            transition: all .2s ease;
            margin-bottom: 14px;
        }

        .btn-back svg {
            width: 15px;
            height: 15px;
            fill: currentColor;
            flex-shrink: 0;
        }

        .btn-back:hover {
            border-color: #1a3a5c;
            color: #1a3a5c;
            background: #e8f0fc;
            text-decoration: none;
        }

        .alert {
            padding: 8px 14px;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .navbar {
            padding: 10px 40px;
        }

        .footer {
            display: none;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <a href="/SCHOLAR_DB/Home/index.php" class="nav-brand">
            <div class="nav-title">
                <span class="brand-name">TOP SCHOLAR</span>
                <span class="brand-sub">Scholarship Management System</span>
            </div>
        </a>
        <ul class="nav-links">
            <li><a href="/SCHOLAR_DB/Home/index.php">Home</a></li>
            
        </ul>
    </nav>

    <!-- Registration Form Section -->
    <section class="form-section">
        <div class="form-card">

            <a  class="btn-back"
                href="/SCHOLAR_DB/Admin/admin_dashboard.php"
                onclick="if (document.referrer && document.referrer !== window.location.href) { history.back(); return false; }">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/>
                </svg>
                Back
            </a>

            <div class="form-header">
                <h2>Student Registration</h2>
                <p>Create your account to get started</p>
            </div>

          <?php
if (isset($_SESSION['error'])) {
    echo '<div class="alert alert-error">' . htmlspecialchars($_SESSION['error']) . '</div>';
    unset($_SESSION['error']);
}
if (isset($_SESSION['success'])) {
    echo '<div class="alert alert-success">' . htmlspecialchars($_SESSION['success']) . '</div>';
    unset($_SESSION['success']);
    
    // Auto-open login modal after successful registration
    echo '<script>
        setTimeout(function() {
            document.getElementById("openLoginModal").click();
        }, 1500);
    </script>';
}
?>

            <form action="/SCHOLAR_DB/Auth/Student/registerProcess.php" method="POST" class="scholar-form">

                <!--Student No, Course, Year Level -->
                <div class="form-row-3">
                    <div class="form-group">
                        <label for="student_no">Student Number</label>
                        <input type="text" id="student_no" name="student_no" required placeholder="e.g., 2024-0001">
                    </div>
                    <div class="form-group">
                        <label for="course_id">Course</label>
                        <select id="course_id" name="course_id" required>
                            <option value="">Select Course</option>
                            <?php while ($course = $courses_result->fetch_assoc()): ?>
                                <option value="<?php echo htmlspecialchars($course['course_code']); ?>">
                                    <?php echo htmlspecialchars($course['course_name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="year_level">Year Level</label>
                        <select id="year_level" name="year_level" required>
                            <option value="">Select Year Level</option>
                            <option value="1">1st Year</option>
                            <option value="2">2nd Year</option>
                            <option value="3">3rd Year</option>
                            <option value="4">4th Year</option>
                        </select>
                    </div>
                </div>

                <!--Last, First, Middle Name -->
                <div class="form-row-3">
                    <div class="form-group">
                        <label for="last_name">Last Name</label>
                        <input type="text" id="last_name" name="last_name" required placeholder="Last Name">
                    </div>
                    <div class="form-group">
                        <label for="first_name">First Name</label>
                        <input type="text" id="first_name" name="first_name" required placeholder="First Name">
                    </div>
                    <div class="form-group">
                        <label for="middle_name">Middle Name</label>
                        <input type="text" id="middle_name" name="middle_name" placeholder="Optional">
                    </div>
                </div>

                <!--Email (full width) -->
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required placeholder="student@example.com">
                </div>

                <!-- Password, Confirm Password -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required placeholder="Minimum 6 characters">
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" required placeholder="Confirm your password">
                    </div>
                </div>

                <!-- GPA, Contact, Address -->
                <div class="form-row-3">
                    <div class="form-group">
                        <label for="gpa">GPA</label>
                        <input type="number" id="gpa" name="gpa" step="0.01" min="0" max="5.00" placeholder="e.g., 3.25">
                    </div>
                    <div class="form-group">
                        <label for="contact_no">Contact Number</label>
                        <input type="tel" id="contact_no" name="contact_no" placeholder="e.g., 09123456789">
                    </div>
                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" placeholder="Your complete address"></textarea>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Register Account</button>

            </form>

            <div class="form-footer">
                Already have an account? <a href="/SCHOLAR_DB/Home/index.php">Login here</a>
            </div>

        </div>
    </section>

</body>
</html>