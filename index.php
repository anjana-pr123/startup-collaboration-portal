<!DOCTYPE html>

<html>

<head>
    <title>Student Project Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="public/css/style.css">
    <style>
        /* CLIENT REQUEST SECTION */
        .client-request {
            background: #f4f6fb;
            padding: 70px 20px;
            text-align: center;
        }

        .client-request h2 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .client-request p {
            color: #555;
            max-width: 600px;
            margin: 0 auto 40px;
        }

        .request-container {
            max-width: 800px;
            margin: auto;
        }

        .request-form {
            background: white;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            text-align: left;
        }

        .request-form .form-group {
            margin-bottom: 18px;
        }

        .request-form label {
            font-weight: 500;
            display: block;
            margin-bottom: 6px;
        }

        .request-form input,
        .request-form textarea {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .success-msg {
            margin-top: 15px;
            color: green;
            font-weight: 500;
        }

        /* ===== LOGIN DROPDOWN ===== */
        .nav-dropdown {
            position: relative;
            display: inline-block;
        }

        .dropbtn {
            background: none;
            border: none;
            font-size: 16px;
            cursor: pointer;
            padding: 8px 14px;
            color: #fff;
            font-family: inherit;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background: #0d0606;
            min-width: 180px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            z-index: 999;
        }

        .dropdown-content a {
            display: block;
            padding: 12px 16px;
            text-decoration: none;
            color: #130404;
        }

        /* .dropdown-content a:hover {
    /* background: #f4f6fb; 
} */

        /* Hover effect */
        .nav-dropdown:hover .dropdown-content {
            display: block;
        }

        /* SCROLL BUTTONS */
        .scroll-btn {
            position: fixed;
            right: 25px;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: none;
            background: #4e73df;
            color: #fff;
            font-size: 18px;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            transition: 0.3s;
            z-index: 1000;
        }

        .scroll-btn:hover {
            background: #2e59d9;
        }

        .scroll-btn.up {
            bottom: 80px;
        }

        .scroll-btn.down {
            bottom: 20px;
        }

        /* FIXED HEADER */
        .main-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 80px;
            z-index: 1000;
        }

        body {
            padding-top: 80px;
            /* Adjust if header height is different */
        }
    </style>
</head>

<body>

    <header class="main-header">
        <div class="logo">Collaboration Portal</div>
        <nav>
            <div class="nav-dropdown">
                <button class="dropbtn">Login ▾</button>
                <div class="dropdown-content">
                    <a href="views/student/login.php">Student Login</a>
                    <a href="views/admin/login.php">Admin Login</a>
                </div>
            </div>

            <a href="#client-request">Client Request</a>
            <a href="#contact-us">Contact Us</a>

        </nav>

    </header>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-content">
            <h1>Real Client Projects for Real Students</h1>
            <p>
                A smart platform that connects industry projects with talented students.
                Gain real-world experience before you graduate.
            </p>

            <div class="hero-buttons">
                <a href="views/student/register.php" class="btn btn-light">Join as Student</a>
                <a href="#client-request" class="btn">Request Project</a>

            </div>
        </div>
    </section>

    <!-- FEATURES -->
    <section class="features">
        <h2>Why Use This Portal?</h2>

        <div class="feature-grid">
            <div class="feature-card">
                <h3>🎯 Real Industry Projects</h3>
                <p>Work on live client problems instead of fake mini projects.</p>
            </div>

            <div class="feature-card">
                <h3>👨‍🎓 Student Focused</h3>
                <p>Designed specially for college students and academic projects.</p>
            </div>

            <div class="feature-card">
                <h3>🛡️ Verified by Admin</h3>
                <p>All projects are manually verified for authenticity.</p>
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS -->
    <section class="steps">
        <h2>How It Works</h2>

        <div class="step-grid">
            <div class="step-card">
                <span>1</span>
                <h3>Admin Adds Project</h3>
                <p>Admin verifies client and posts genuine project.</p>
            </div>

            <div class="step-card">
                <span>2</span>
                <h3>Students Apply</h3>
                <p>Students browse and apply for suitable projects.</p>
            </div>

            <div class="step-card">
                <span>3</span>
                <h3>Team Selection</h3>
                <p>Admin selects best students and assigns leader.</p>
            </div>
        </div>
    </section>

    <!-- CALL TO ACTION -->
    <section class="cta">
        <h2>Start Building Your Career Today</h2>
        <p>Join hundreds of students gaining real project experience.</p>
        <a href="views/student/register.php" class="btn">Get Started Now</a>
    </section>
    <!-- CLIENT REQUEST FORM -->
    <section class="client-request" id="client-request">
        <h2>Request a Project</h2>
        <p>
            Are you a client or organization with a real project idea?
            Submit your requirement and our admin team will verify it.
        </p>

        <div class="request-container">
            <?php if (isset($_GET['request']) && $_GET['request'] === 'success'): ?>
                <div class="success-msg" style="
                    margin-bottom: 15px;
                    padding: 12px 14px;
                    border-radius: 10px;
                    background: #ecfdf5;
                    color: #065f46;
                    border: 1px solid #a7f3d0;
                    font-weight: 600;">
                    ✅ Request submitted successfully. Admin will contact you.
                </div>
            <?php endif; ?>
            <form method="POST" action="controllers/ClientRequestController.php" class="request-form">
                <div class="form-group">
                    <label>Project Name</label>
                    <input type="text" name="client_name" required>
                </div>

                <div class="form-group">
                    <label>Company / Individual</label>
                    <input type="text" name="company">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" id="email" required>
                </div>

                <div class="form-group">
                    <label>Confirm Email</label>
                    <input type="email" name="confirm_email" id="confirm_email" required>
                </div>

                <div id="emailError" style="
                    display:none;
                    margin-top:-10px;
                    margin-bottom:12px;
                    color:#dc2626;
                    font-size:14px;
                    font-weight:500;">
                    ❌ Email addresses do not match
                </div>

                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" required>
                </div>

                <div class="form-group">
                    <label>Project Requirement</label>
                    <textarea name="requirement" rows="4" required></textarea>
                </div>

                <div class="form-group">
                    <label>Required Skills</label>
                    <input type="text" name="skills" placeholder="PHP, MySQL, JS...">
                </div>

                <div class="form-group">
                    <label>Budget</label>
                    <input type="number" name="budget" required>
                </div>

                <div class="form-group">
                    <label>Deadline</label>
                    <input type="date" name="deadline" required>
                </div>

                <button class="btn" name="submit_request" type="submit">
                    Submit Request
                </button>




            </form>
        </div>
    </section>
    <!-- CONTACT US SECTION -->
    <section class="client-request" id="contact-us">
        <h2>Contact Us</h2>
        <p>
            Have questions or need help? Reach out to us anytime.
            Our team is happy to assist you.
        </p>

        <div class="request-container">
            <div class="request-form" style="text-align:center">

                <p><strong>📧 Email:</strong> group3final@gmail.com</p>
                <p><strong>📞 Phone:</strong> +91 00000 00000</p>

                <hr style="margin:25px 0">

                <p><strong>Follow us on</strong></p>

                <div style="font-size:26px; margin-top:10px">
                    <a href="https://instagram.com" target="_blank" style="margin:0 10px;">
                        <i class="fab fa-instagram"></i>
                    </a>

                    <a href="https://facebook.com" target="_blank" style="margin:0 10px;">
                        <i class="fab fa-facebook"></i>
                    </a>

                    <a href="https://linkedin.com" target="_blank" style="margin:0 10px;">
                        <i class="fab fa-linkedin"></i>
                    </a>

                    <a href="https://twitter.com" target="_blank" style="margin:0 10px;">
                        <i class="fab fa-x-twitter"></i>
                    </a>
                </div>


            </div>
        </div>
    </section>

    <footer>
        <p>© 2026 Student Project Portal | Final Year Project</p>
    </footer>

    <!-- SCROLL ARROWS -->
    <button id="scrollTopBtn" class="scroll-btn up">
        <i class="fas fa-arrow-up"></i>
    </button>

    <button id="scrollBottomBtn" class="scroll-btn down">
        <i class="fas fa-arrow-down"></i>
    </button>

    <script>
        // Wait until page fully loads
        document.addEventListener("DOMContentLoaded", function() {

            const scrollTopBtn = document.getElementById("scrollTopBtn");
            const scrollBottomBtn = document.getElementById("scrollBottomBtn");

            // Scroll to Top
            scrollTopBtn.addEventListener("click", function() {
                window.scrollTo({
                    top: 0,
                    behavior: "smooth"
                });
            });

            // Scroll to Bottom
            scrollBottomBtn.addEventListener("click", function() {
                window.scrollTo({
                    top: document.documentElement.scrollHeight,
                    behavior: "smooth"
                });
            });

        });
    </script>
    <script>
        document.querySelector(".request-form").addEventListener("submit", function(e) {
            const email = document.getElementById("email").value.trim();
            const confirmEmail = document.getElementById("confirm_email").value.trim();
            const errorBox = document.getElementById("emailError");

            if (email !== confirmEmail) {
                e.preventDefault();
                errorBox.style.display = "block";
                document.getElementById("confirm_email").focus();
            } else {
                errorBox.style.display = "none";
            }
        });
    </script>
</body>

</html>