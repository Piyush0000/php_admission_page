<?php
// Process form submission if POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // In a real application, you would process the form data here
    // For now, we'll just display a success message
    $success_message = "Your admission application has been submitted successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DTU - Master of Business Administration Admission</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', Arial, sans-serif;
        }

        body {
            background-color: #FFFFFF;
            position: relative;
        }

        /* Top Orange Bar */
        .top-orange-bar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 10px;
            background-color: orange;
            z-index: 1000;
        }

        /* Header Section */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 36px 23.5px 0 23.5px;
            position: relative;
        }

        .logo-section {
            display: flex;
            align-items: center;
        }

        .dtu-logo {
            width: 76.746px;
            height: 76.49px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.25);
            background-color: #f0f0f0; /* Placeholder for logo */
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #333;
        }

        .university-text {
            margin-left: 16.5px;
            width: 531px;
            height: 71px;
            text-shadow: 0px 4px 12px rgba(0,0,0,0.25);
            display: flex;
            align-items: center;
            font-size: 12px;
            font-weight: bold;
            line-height: 1.2;
        }

        .university-text span:last-child {
            font-size: 14px;
        }

        .social-icons {
            display: flex;
            gap: 59px; /* Approximate spacing based on positions */
        }

        .social-icon {
            width: 50px;
            height: 50px;
            border: 1px solid #f24c05;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #f24c05;
        }

        .search-bar {
            position: absolute;
            left: 816px;
            top: 49px;
            width: 222px;
            height: 40px;
            border: 1px solid #d9d9d9;
            border-radius: 9999px;
            padding: 12px 16px;
            font-size: 16px;
            color: #b3b3b3;
        }

        /* Navigation Bar */
        .navbar {
            position: absolute;
            top: 127px;
            width: 100%;
            display: flex;
            background-color: #aed6f1;
            border: 3px solid white;
            border-radius: 10px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.25);
            z-index: 100;
        }

        .nav-tab {
            width: 240px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .nav-tab.active {
            background-color: white;
            border-bottom: 3px solid orange;
        }

        /* Main Content Layout */
        .main-layout {
            display: flex;
            margin-top: 178px;
        }

        /* Left Sidebar - Courses */
        .sidebar {
            width: 327.661px;
            height: 855px;
            background-color: #f8f8f8;
            position: fixed;
            top: 178px;
            left: 0;
        }

        .courses-header {
            width: 327.661px;
            height: 59.252px;
            font-size: 19px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 2px solid black;
        }

        .courses-container {
            padding: 23.701px;
        }

        .course-card {
            width: 260.114px;
            height: 154.054px;
            border-radius: 2.963px;
            box-shadow: 0px 2.37px 2.37px rgba(0,0,0,0.25);
            padding: 21.331px 42.661px;
            margin-bottom: 23.701px;
            background-color: #f8f8f8;
            text-align: center;
        }

        .course-card.active {
            background-color: #aed6f1;
        }

        .course-image {
            width: 198.493px;
            height: 88.877px;
            background-color: #ddd;
            margin: 0 auto 10px;
        }

        .course-title {
            font-size: 19.705px;
            font-weight: bold;
            text-align: center;
        }

        /* Main Content Area */
        .content-area {
            margin-left: 362px;
            flex: 1;
        }

        .program-description {
            width: 1013px;
            height: 149px;
            background-color: #f8f8f8;
            box-shadow: 0px 2.146px 2.146px rgba(0,0,0,0.25);
            margin-bottom: 44px;
            padding: 10px;
        }

        .section-title {
            height: 49.322px;
            font-size: 18.775px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .description-text {
            height: 97px;
            font-size: 12px;
            padding-left: 8px;
            display: flex;
            align-items: center;
        }

        .eligibility-section {
            width: 1013px;
            height: 312px;
            background-color: #f8f8f8;
            box-shadow: 0px 2.844px 2.844px rgba(0,0,0,0.25);
            margin-bottom: 44px;
        }

        .eligibility-content {
            height: 254px;
            font-size: 12px;
            padding: 10px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .admission-process {
            width: 1013px;
            height: 232px;
            background-color: #f8f8f8;
            box-shadow: 0px 2.108px 2.108px rgba(0,0,0,0.25);
            margin-bottom: 44px;
        }

        .process-content {
            height: 185px;
            font-size: 12px;
            padding: 10px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* Apply Button (Top Right) */
        .apply-button-top {
            position: absolute;
            top: 174px;
            right: 11px;
            width: 152px;
            height: 47px;
            background-color: #052963;
            border-radius: 10px;
            color: white;
            font-size: 20px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        /* Brochure Section */
        .brochure-section {
            width: 1452px;
            height: 76px;
            margin-left: -12px;
        }

        .brochure-header {
            height: 21px;
            background-color: #0988c4;
            color: white;
            font-size: 18.45px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .year-links {
            height: 18px;
            padding: 0 26px;
            display: flex;
            align-items: center;
            gap: 40px;
            background-color: white;
        }

        .year-link {
            font-size: 13px;
            font-weight: bold;
            color: black;
            cursor: pointer;
        }

        /* Apply Button Section */
        .apply-section {
            width: 100%;
            padding: 92px;
            border-top: 1px solid black;
            background-color: white;
            display: flex;
            justify-content: center;
        }

        .apply-button-bottom {
            width: 335px;
            height: 47px;
            background-color: #052963;
            color: white;
            font-size: 12.6px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        /* FAQs Section */
        .faqs-section {
            width: 100%;
            height: 125px;
            background-color: #f8f8f8;
        }

        .faqs-title {
            height: 31px;
            border-bottom: 1.375px solid black;
            padding-left: 16.5px;
            font-size: 18.45px;
            font-weight: bold;
            display: flex;
            align-items: center;
        }

        .faq-item {
            height: 31px;
            border-bottom: 0.275px solid black;
            padding-left: 10.72px;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .chevron-icon {
            width: 24px;
            height: 24px;
            margin-right: 39px;
        }

        .plus-button {
            text-align: center;
            padding: 10px;
            font-size: 10.997px;
        }

        /* Footer */
        .footer {
            width: 1422px;
            height: 75px;
            background-color: #aed6f1;
            border: 3px solid white;
            border-radius: 16px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.25);
            margin: 0 9px;
            display: flex;
            align-items: center;
            justify-content: space-around;
            padding: 0 20px;
            box-sizing: border-box;
        }

        .footer-column {
            font-size: 10px;
            font-weight: bold;
        }

        /* Bottom Orange Bar */
        .bottom-orange-bar {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 10px;
            background-color: orange;
        }

        /* Responsive adjustments */
        @media (max-width: 1200px) {
            .content-area {
                margin-left: 0;
                width: 100%;
            }
            
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }
            
            .main-layout {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Top Orange Bar -->
    <div class="top-orange-bar"></div>

    <!-- Header Section -->
    <header class="header">
        <div class="logo-section">
            <div class="dtu-logo">DTU</div>
            <div class="university-text">
                DELHI TECHNICAL UNIVERSITY<br>
                <span>(Formerly Delhi Institute of Tool Engineering)</span><br>
                Approved by AICTE, Ministry of HRD, Govt. of India & Affiliated to GGSIPU, New Delhi
            </div>
        </div>
        
        <input type="text" class="search-bar" placeholder="Search...">
        
        <div class="social-icons">
            <div class="social-icon"><i class="fab fa-facebook-f"></i></div>
            <div class="social-icon"><i class="fab fa-twitter"></i></div>
            <div class="social-icon"><i class="fab fa-instagram"></i></div>
            <div class="social-icon"><i class="fab fa-youtube"></i></div>
        </div>
    </header>

    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="nav-tab">About</div>
        <div class="nav-tab active">Admission</div>
        <div class="nav-tab">Placements</div>
        <div class="nav-tab">Student Corner</div>
        <div class="nav-tab">Hostel</div>
        <div class="nav-tab">Gallery</div>
    </nav>

    <!-- Apply Button (Top Right) -->
    <div class="apply-button-top">Apply here</div>

    <!-- Main Layout -->
    <div class="main-layout">
        <!-- Left Sidebar - Courses -->
        <aside class="sidebar">
            <div class="courses-header">COURSES OFFERED</div>
            <div class="courses-container">
                <div class="course-card active">
                    <div class="course-image">MBA Image</div>
                    <div class="course-title">MBA General</div>
                </div>
                <div class="course-card">
                    <div class="course-image">MBA-BA Image</div>
                    <div class="course-title">MBA-BA</div>
                </div>
                <div class="course-card">
                    <div class="course-image">MBA-IEV Image</div>
                    <div class="course-title">MBA-IEV</div>
                </div>
                <div class="course-card">
                    <div class="course-image">Exec MBA Image</div>
                    <div class="course-title">Executive MBA</div>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="content-area">
            <div class="program-description">
                <div class="section-title">Master of Business Administration (FULL TIME) at DSM,DTU</div>
                <div class="description-text">
                    The Master of Business Administration (MBA) program at Delhi Technical University is designed to develop future business leaders with a strong foundation in management principles. Our program combines theoretical knowledge with practical application, preparing students for leadership roles in various industries.
                </div>
            </div>

            <div class="eligibility-section">
                <div class="section-title">ELIGIBILITY CRITERIA</div>
                <div class="eligibility-content">
                    <ol style="padding-left: 20px;">
                        <li>Bachelor's degree in any discipline from a recognized university with minimum 50% marks (45% for SC/ST candidates).</li>
                        <li>Valid score in CAT/MAT/XAT/CMAT/ATMA/GMAT/KMAT or University's own entrance examination.</li>
                        <li>Minimum 2 years of work experience is preferred but not mandatory for fresh graduates.</li>
                        <li>Candidates appearing for final year examination can also apply provisionally.</li>
                        <li>Foreign nationals/NRI candidates must have a valid score in GMAT/GRE/TOEFL/IELTS as per university norms.</li>
                    </ol>
                </div>
            </div>

            <div class="admission-process">
                <div class="section-title">ADMISSION PROCESS</div>
                <div class="process-content">
                    <ul style="padding-left: 20px;">
                        <li>Fill the online application form with required details and upload necessary documents.</li>
                        <li>Submit application fee of Rs. 1,500 (Rs. 750 for SC/ST candidates) through online mode.</li>
                        <li>Appear for the entrance examination as per scheduled date and venue.</li>
                        <li>Shortlisted candidates will be called for Group Discussion and Personal Interview.</li>
                        <li>Final selection will be based on academic performance, entrance exam score, GD/PI performance, and work experience.</li>
                        <li>Selected candidates need to submit required documents and pay admission fee to confirm seat.</li>
                    </ul>
                </div>
            </div>
        </main>
    </div>

    <!-- Brochure Section -->
    <section class="brochure-section">
        <div class="brochure-header">Brochure</div>
        <div class="year-links">
            <span class="year-link">2024</span>
            <span class="year-link">2023</span>
            <span class="year-link">2022</span>
            <span class="year-link">2021</span>
        </div>
    </section>

    <!-- Apply Button Section -->
    <section class="apply-section">
        <div class="apply-button-bottom">Click here to Apply</div>
    </section>

    <!-- FAQs Section -->
    <section class="faqs-section">
        <div class="faqs-title">FAQs</div>
        <div class="faq-item">
            <span>What are the specializations offered in MBA program?</span>
            <div class="chevron-icon">▼</div>
        </div>
        <div class="faq-item">
            <span>What is the fee structure for MBA program?</span>
            <div class="chevron-icon">▼</div>
        </div>
        <div class="plus-button">+ Add a question</div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-column">
            Quick Links<br>
            About Us | Contact Us | Grievance Cell | Anti-Ragging Policy
        </div>
        <div class="footer-column">
            Explore<br>
            Courses | Placements | Research | Alumni
        </div>
        <div class="footer-column">
            Contact Info<br>
            Phone: +91-XX-XXXX-XXXX | Email: info@dtu.ac.in
        </div>
        <div class="footer-column">
            © 2024 Delhi Technical University. All Rights Reserved.
        </div>
    </footer>

    <!-- Bottom Orange Bar -->
    <div class="bottom-orange-bar"></div>

    <script>
        // Simple JavaScript for interactive elements
        document.querySelectorAll('.nav-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                document.querySelectorAll('.nav-tab').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            });
        });

        document.querySelector('.apply-button-top').addEventListener('click', function() {
            alert('Redirecting to application form...');
        });

        document.querySelector('.apply-button-bottom').addEventListener('click', function() {
            alert('Redirecting to application form...');
        });
    </script>
</body>
</html>