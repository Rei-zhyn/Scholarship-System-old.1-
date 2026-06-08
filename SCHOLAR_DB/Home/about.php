<?php
session_start();
    require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Top Scholar Management System</title>
    <link rel="stylesheet" href="/SCHOLAR_DB/Home/style.css">
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  
     <style>
    @import url('https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700;900&family=Lato:wght@300;400;700&display=swap');

    :root {
        --navy: #1a3a5c;
        --blue: #2563a8;
        --blue-light: #3b82c4;
        --blue-pale: #e8f0fc;
        --white: #ffffff;
        --gray-bg: #f4f6f9;
        --border: #dde3ec;
        --text-dark: #1e293b;
        --text-muted: #64748b;
        --shadow-sm: 0 2px 8px rgba(0,0,0,0.08);
        --shadow-md: 0 8px 28px rgba(0,0,0,0.11);
        --shadow-lg: 0 16px 48px rgba(0,0,0,0.14);
        --radius: 16px;
        --radius-sm: 10px;
        --transition: all .25s ease;
    }

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Lato', sans-serif;
        background: var(--gray-bg);
        color: var(--text-dark);
        min-height: 100vh;
    }

    .navbar {
        background: var(--navy);
        color: var(--white);
        padding: 16px 38px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: var(--shadow-md);
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .nav-brand {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .nav-icon {
        font-size: 28px;
    }

    .nav-title {
        display: flex;
        flex-direction: column;
        line-height: 1.1;
    }

    .brand-name {
        font-family: 'Merriweather', serif;
        font-size: 16px;
        font-weight: 900;
        color: var(--white);
        letter-spacing: 0.5px;
    }

    .brand-sub {
        font-size: 10px;
        letter-spacing: 1.8px;
        color: rgba(255,255,255,0.65);
        text-transform: uppercase;
    }

    .nav-links {
        list-style: none;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .nav-links li a {
        text-decoration: none;
        color: rgba(255,255,255,0.85);
        font-size: 14px;
        font-weight: 700;
        padding: 10px 14px;
        border-radius: 999px;
        transition: var(--transition);
    }

    .nav-links li a:hover {
        background: rgba(255,255,255,0.08);
        color: var(--white);
    }

    .nav-btn {
        background: rgba(255,255,255,0.08);
    }

    .apply-btn {
        background: var(--blue-light);
        color: var(--white) !important;
        box-shadow: 0 6px 18px rgba(59,130,196,0.35);
    }

    .apply-btn:hover {
        background: var(--blue);
    }

    .about-container {
        max-width: 1150px;
        margin: 36px auto 60px;
        padding: 0 20px;
    }

    .about-header {
        background: linear-gradient(135deg, var(--navy) 0%, var(--blue) 100%);
        color: var(--white);
        border-radius: 22px;
        padding: 44px 38px;
        box-shadow: var(--shadow-lg);
        position: relative;
        overflow: hidden;
        margin-bottom: 26px;
    }

    .about-header::before {
        content: '';
        position: absolute;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        top: -70px;
        right: -60px;
        background: rgba(255,255,255,0.06);
    }

    .about-header::after {
        content: '';
        position: absolute;
        width: 150px;
        height: 150px;
        border-radius: 50%;
        bottom: -50px;
        left: -30px;
        background: rgba(255,255,255,0.05);
    }

    .about-header h1 {
        font-family: 'Merriweather', serif;
        font-size: clamp(1.8rem, 4vw, 2.7rem);
        line-height: 1.2;
        margin-bottom: 14px;
        position: relative;
        z-index: 1;
    }

    .about-header p {
        max-width: 760px;
        font-size: 15px;
        line-height: 1.8;
        color: rgba(255,255,255,0.85);
        position: relative;
        z-index: 1;
    }

    .about-content {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .about-section {
        background: var(--white);
        border: 1.5px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        padding: 24px 22px;
        transition: var(--transition);
    }

    .about-section:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
        border-color: var(--blue-light);
    }

    .about-section h2 {
        font-family: 'Merriweather', serif;
        font-size: 18px;
        color: var(--navy);
        margin-bottom: 12px;
    }

    .about-section p {
        font-size: 14px;
        line-height: 1.8;
        color: var(--text-muted);
    }

    .footer {
        text-align: center;
        padding: 24px 20px;
        color: var(--text-muted);
        font-size: 13px;
    }

    .modal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background: rgba(0, 0, 0, 0.55);
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .modal.show {
        display: flex;
    }

    .modal-content {
        background: #fff;
        width: 100%;
        max-width: 420px;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
        position: relative;
        animation: popup 0.25s ease;
        padding: 30px 25px;
    }

    @keyframes popup {
        from {
            opacity: 0;
            transform: scale(0.92) translateY(-10px);
        }
        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }

    .close-btn {
        position: absolute;
        top: 12px;
        right: 16px;
        font-size: 28px;
        font-weight: bold;
        color: #333;
        cursor: pointer;
        line-height: 1;
    }

    .close-btn:hover {
        color: red;
    }

    .login-card {
        box-shadow: none;
        border-radius: 0;
        padding: 0;
        background: transparent;
    }

    .card-header {
        text-align: center;
        margin-bottom: 20px;
    }

    .card-header h2 {
        margin-bottom: 6px;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        margin-bottom: 6px;
        font-weight: 600;
    }

    .form-group input {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        box-sizing: border-box;
    }

    .login-btn {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 8px;
        background: #1e3a8a;
        color: white;
        font-size: 15px;
        font-weight: bold;
        cursor: pointer;
    }

    .login-btn:hover {
        background: #163172;
    }

    .card-footer {
        margin-top: 15px;
        text-align: center;
    }

    .error-message {
        background: #fee2e2;
        color: #b91c1c;
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 15px;
        text-align: center;
    }

    .success-message {
        background: #dcfce7;
        color: #166534;
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 15px;
        text-align: center;
    }

    @media (max-width: 992px) {
        .about-content {
            grid-template-columns: 1fr;
        }

        .navbar {
            padding: 16px 20px;
            flex-direction: column;
            align-items: flex-start;
            gap: 14px;
        }

        .nav-links {
            flex-wrap: wrap;
        }
    }

    @media (max-width: 640px) {
        .about-header {
            padding: 30px 22px;
        }

        .about-container {
            margin-top: 24px;
            padding: 0 16px;
        }

        .about-section {
            padding: 20px 16px;
        }

        .nav-links li a {
            padding: 8px 12px;
            font-size: 13px;
        }
    }
</style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="nav-brand">
            <span class="nav-icon">🎓</span>
            <div class="nav-title">
                <span class="brand-name">TOP SCHOLAR</span>
                <span class="brand-sub">MANAGEMENT SYSTEM</span>
            </div>
        </div>

        <ul class="nav-links">
            <li><a href="/SCHOLAR_DB/Home/index.php">Home</a></li>
            <li><a href="/SCHOLAR_DB/Home/about.php">About</a></li>
            <li><a href="#" class="nav-btn" id="openAdminModal">Admin</a></li>
            <li><a href="#" class="nav-btn" id="openLoginModal">Login</a></li>
            <li><a href="/SCHOLAR_DB/Auth/Student/registerForm.php" class="nav-btn apply-btn">Register</a></li>
        </ul>
    </nav>

    <!-- about page:edit mo na lang pati texts -->
    <div class="about-container">
        <div class="about-header">
            <h1>About Top Scholar Management System</h1>
            <p>Welcome to our Top Scholarship Management Portal, designed to streamline the entire educational funding lifecycle from application to disbursement. As administrators, our goal is to enhance transparency and efficiency by digitizing traditional, paper-based processes, ensuring that deserving students can easily discover opportunities, submit applications, and track their status online. 
            </p>
            <p>Contact us at topScholarAdministration@gmail.com</p>
        </div>
        
        <div class="about-content">
            <div class="about-section">
                <h2>Our Mission</h2>
                <p>Top Scholarship's mission is to eliminate financial barriers to educational success so that any student can pursue their dream. We’re committed to creating a world where every student can access the resources they need to learn, grow, and succeed. Our expert approach and focus on students facing financial challenges help break down barriers and open doors to education.
                </p>
            </div>
            
            <div class="about-section">
                <h2>Our Vision</h2>
                <p>A strong vision statement connects your personal history and academic goals to a future, broader impact, showing how funding enables you to overcome challenges and achieve long-term aspirations. It should be concise, forward-looking, and demonstrate resilience.
                </p>
            </div>
            
            <div class="about-section">
                <h2>What We Do</h2>
                <p>As scholarship website administrators, we manage the end-to-end digital lifecycle of financial aid programs, acting as the central hub for creating, promoting, and overseeing scholarship opportunities. We configure online application forms, establish eligibility criteria, and utilize secure dashboards to review, score, and rank applicant submissions to ensure a fair and efficient selection process. </p>
                </div>
        </div>
    </div>

    <!-- LOGIN MODAL -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" id="closeLoginModal">&times;</span>
            <?php include '../Auth/Student/StudentLoginForm.php'; ?>
        </div>
    </div>
    
    <!-- Loading Overlay -->
    <div id="loading-overlay">
        <div class="spinner"></div>
    </div>

    <!-- ADMIN LOGIN MODAL -->
    <div id="adminModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" id="closeAdminModal">&times;</span>
            <?php include '../Auth/Admin/admin_login_modal.php'; ?>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <p>&copy; <?= date('Y') ?> City Government of Bulacan — Top Scholar Management System</p>
    </footer>

   
   <script>
    const loginModal = document.getElementById('loginModal');
    const openLoginModal = document.getElementById('openLoginModal');
    const closeLoginModal = document.getElementById('closeLoginModal');

    function clearFormFields() {
        const loginInput = document.querySelector('#loginModal input[name="login"]');
        const passwordInput = document.querySelector('#loginModal input[name="password"]');
        const errorDiv = document.querySelector('#loginModal .error-message');
        
        if (loginInput) loginInput.value = '';
        if (passwordInput) passwordInput.value = '';
        if (errorDiv) errorDiv.remove();
    }

    openLoginModal.addEventListener('click', function (e) {
        e.preventDefault();
        clearFormFields(); 
        loginModal.classList.add('show');
    });

    closeLoginModal.addEventListener('click', function () {
        loginModal.classList.remove('show');
        clearFormFields(); 
    });

    window.addEventListener('click', function (e) {
        if (e.target === loginModal) {
            loginModal.classList.remove('show');
            clearFormFields();
        }
    });
    
    document.addEventListener('submit', function(e) {
        if (e.target && e.target.id === 'loginForm') {
            e.preventDefault();
            
            // Get form data manually
            const login = document.querySelector('#loginModal input[name="login"]').value;
            const password = document.querySelector('#loginModal input[name="password"]').value;
            
            const formData = new FormData();
            formData.append('login', login);
            formData.append('password', password);
            
            const submitButton = e.target.querySelector('button[type="submit"]');
            const originalButtonText = submitButton ? submitButton.textContent : 'Sign In';
            
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.textContent = 'Logging in...';
            }
            
            fetch('/SCHOLAR_DB/Auth/Student/StudentLoginProcess.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = data.redirect;
                } else {
                    const modalContent = document.querySelector('#loginModal .modal-content');
                    let errorDiv = document.querySelector('#loginModal .error-message');
                    
                    if (!errorDiv) {
                        errorDiv = document.createElement('div');
                        errorDiv.className = 'error-message';
                        const cardHeader = modalContent.querySelector('.card-header');
                        if (cardHeader) {
                            cardHeader.insertAdjacentElement('afterend', errorDiv);
                        } else {
                            modalContent.insertBefore(errorDiv, modalContent.firstChild);
                        }
                    }
                    errorDiv.textContent = data.message;
                    
                    const passwordInput = document.querySelector('#loginModal input[name="password"]');
                    if (passwordInput) passwordInput.value = '';
                    
                    if (submitButton) {
                        submitButton.disabled = false;
                        submitButton.textContent = originalButtonText;
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                const modalContent = document.querySelector('#loginModal .modal-content');
                let errorDiv = document.querySelector('#loginModal .error-message');
                
                if (!errorDiv) {
                    errorDiv = document.createElement('div');
                    errorDiv.className = 'error-message';
                    const cardHeader = modalContent.querySelector('.card-header');
                    if (cardHeader) {
                        cardHeader.insertAdjacentElement('afterend', errorDiv);
                    }
                }
                errorDiv.textContent = 'An error occurred. Please try again.';
                
                if (submitButton) {
                    submitButton.disabled = false;
                    submitButton.textContent = originalButtonText;
                }
            });
        }
    });

        // Admin Modal Elements
        const adminModal = document.getElementById('adminModal');
        const openAdminModal = document.getElementById('openAdminModal');
        const closeAdminModal = document.getElementById('closeAdminModal');

        function clearAdminFormFields() {
            const loginInput = document.querySelector('#adminModal input[name="login"]');
            const passwordInput = document.querySelector('#adminModal input[name="password"]');
            const errorDiv = document.querySelector('#adminModal .error-message');
            if (loginInput) loginInput.value = '';
            if (passwordInput) passwordInput.value = '';
            if (errorDiv) errorDiv.remove();
        }

        openAdminModal.addEventListener('click', function(e) {
            e.preventDefault();
            clearAdminFormFields();
            adminModal.classList.add('show');
        });

        closeAdminModal.addEventListener('click', function() {
            adminModal.classList.remove('show');
            clearAdminFormFields();
        });

        window.addEventListener('click', function(e) {
            if (e.target === adminModal) {
                adminModal.classList.remove('show');
                clearAdminFormFields();
            }
        });

        // Admin Login Submit
        document.addEventListener('submit', function(e) {
            if (e.target && e.target.id === 'adminLoginForm') {
                e.preventDefault();
                const login = document.querySelector('#adminModal input[name="login"]').value;
                const password = document.querySelector('#adminModal input[name="password"]').value;
                const formData = new FormData();
                formData.append('login', login);
                formData.append('password', password);
                const submitButton = e.target.querySelector('button[type="submit"]');
                const originalText = submitButton ? submitButton.textContent : 'Sign In';
                if (submitButton) { submitButton.disabled = true; submitButton.textContent = 'Logging in...'; }
                fetch('/SCHOLAR_DB/Auth/Admin/admin_login_process.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = data.redirect;
                    } else {
                        const modalContent = document.querySelector('#adminModal .modal-content');
                        let errorDiv = document.querySelector('#adminModal .error-message');
                        if (!errorDiv) {
                            errorDiv = document.createElement('div');
                            errorDiv.className = 'error-message';
                            const cardHeader = modalContent.querySelector('.card-header');
                            if (cardHeader) { cardHeader.insertAdjacentElement('afterend', errorDiv); }
                        }
                        errorDiv.textContent = data.message;
                        const passwordInput = document.querySelector('#adminModal input[name="password"]');
                        if (passwordInput) passwordInput.value = '';
                        if (submitButton) { submitButton.disabled = false; submitButton.textContent = originalText; }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    if (submitButton) { submitButton.disabled = false; submitButton.textContent = originalText; }
                });
            }
        });
    
</script>

</body>
</html>