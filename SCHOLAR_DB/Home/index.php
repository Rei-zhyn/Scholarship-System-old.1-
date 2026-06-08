<?php
session_start();
    require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');

$autoOpenModal = false;
if (isset($_SESSION['open_login_modal']) && $_SESSION['open_login_modal'] === true) {
    $autoOpenModal = true;
    unset($_SESSION['open_login_modal']);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Scholar - Scholarship Management System</title>
    <link rel="stylesheet" href="/SCHOLAR_DB/Home/style.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700;900&family=Lato:wght@300;400;700&display=swap"
        rel="stylesheet">
        

    <style>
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

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <p class="hero-sub">CITY GOVERNMENT OF BULACAN</p>
            <h1 class="hero-title">"We built the bridge.<br>You bring the determination."</h1>
            <p class="hero-quote">No Nation Can Prosper In Life Without Education</p>
            <div class="hero-buttons">
            </div>
        </div>
    </section>

    <!-- LOGIN MODAL -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" id="closeLoginModal">&times;</span>
            <?php include '../Auth/Student/StudentLoginForm.php'; ?>
        </div>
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
                
                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.textContent = 'Logging in...';
                }
                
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
                            if (cardHeader) {
                                cardHeader.insertAdjacentElement('afterend', errorDiv);
                            }
                        }
                        errorDiv.textContent = data.message;
                        
                        const passwordInput = document.querySelector('#adminModal input[name="password"]');
                        if (passwordInput) passwordInput.value = '';
                        
                        if (submitButton) {
                            submitButton.disabled = false;
                            submitButton.textContent = originalText;
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    const modalContent = document.querySelector('#adminModal .modal-content');
                    let errorDiv = document.querySelector('#adminModal .error-message');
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
                        submitButton.textContent = originalText;
                    }
                });
            }
        });
        
    </script>
</body>

</html>