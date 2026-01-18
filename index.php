<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DTU - MBA Admission Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', Arial, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #052963 0%, #0d4a9e 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 1.2em;
            opacity: 0.9;
        }

        .logo {
            font-size: 4em;
            margin-bottom: 20px;
        }

        .content {
            padding: 40px;
        }

        .intro-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .intro-section h2 {
            color: #052963;
            font-size: 2em;
            margin-bottom: 20px;
        }

        .intro-section p {
            font-size: 1.1em;
            line-height: 1.6;
            color: #555;
            max-width: 800px;
            margin: 0 auto 30px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin: 40px 0;
        }

        .feature-card {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .feature-icon {
            font-size: 3em;
            color: #052963;
            margin-bottom: 15px;
        }

        .feature-card h3 {
            color: #052963;
            margin-bottom: 10px;
        }

        .feature-card p {
            color: #666;
            line-height: 1.5;
        }

        .cta-section {
            text-align: center;
            margin: 50px 0;
            padding: 40px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 15px;
        }

        .cta-section h2 {
            color: #052963;
            margin-bottom: 20px;
        }

        .cta-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, #052963 0%, #0d4a9e 100%);
            color: white;
        }

        .btn-secondary {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .stats-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 40px 0;
            text-align: center;
        }

        .stat-item {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
        }

        .stat-number {
            font-size: 2.5em;
            font-weight: bold;
            color: #052963;
        }

        .stat-label {
            color: #666;
            font-size: 1.1em;
        }

        .footer {
            background: #343a40;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 2em;
            }
            
            .content {
                padding: 20px;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">
                <i class="fas fa-university"></i>
            </div>
            <h1>DTU MBA Admission Portal</h1>
            <p>Delhi Technical University - School of Management</p>
        </div>

        <div class="content">
            <div class="intro-section">
                <h2>Welcome to DTU MBA Admissions</h2>
                <p>Join one of India's premier management institutions and embark on a transformative journey toward becoming a business leader. Our Master of Business Administration program combines academic rigor with practical exposure to prepare you for success in today's dynamic business environment.</p>
            </div>

            <div class="stats-section">
                <div class="stat-item">
                    <div class="stat-number">95%</div>
                    <div class="stat-label">Placement Rate</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Recruiting Companies</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">₹15L+</div>
                    <div class="stat-label">Avg. Salary Package</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">60+</div>
                    <div class="stat-label">Years Legacy</div>
                </div>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3>World-Class Curriculum</h3>
                    <p>Our MBA program features industry-relevant curriculum designed by experts and regularly updated to meet market demands.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Expert Faculty</h3>
                    <p>Learn from distinguished faculty members with extensive industry experience and academic credentials.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h3>Excellent Placements</h3>
                    <p>Access to top-tier companies through our robust placement cell with excellent industry connections.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <h3>Modern Infrastructure</h3>
                    <p>State-of-the-art facilities including smart classrooms, computer labs, and research centers.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <h3>Global Exposure</h3>
                    <p>Opportunities for international exchanges, internships, and exposure to global business practices.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <h3>Alumni Network</h3>
                    <p>Connect with our vast alumni network across various industries worldwide for career growth.</p>
                </div>
            </div>

            <div class="cta-section">
                <h2>Ready to Start Your Journey?</h2>
                <p>Take the next step toward your successful career in management. Apply now for the upcoming MBA batch.</p>
                
                <div class="cta-buttons">
                    <a href="admission_dtu.php" class="btn btn-primary">
                        <i class="fas fa-info-circle"></i> Learn More About Program
                    </a>
                    <a href="application_form.php" class="btn btn-secondary">
                        <i class="fas fa-edit"></i> Apply Now
                    </a>
                </div>
            </div>

            <div style="text-align: center; margin: 40px 0;">
                <h3>Important Dates</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
                    <div style="background: #e3f2fd; padding: 15px; border-radius: 8px;">
                        <strong>Application Start Date:</strong><br>
                        January 15, 2024
                    </div>
                    <div style="background: #e3f2fd; padding: 15px; border-radius: 8px;">
                        <strong>Last Date for Application:</strong><br>
                        March 31, 2024
                    </div>
                    <div style="background: #e3f2fd; padding: 15px; border-radius: 8px;">
                        <strong>Entrance Exam Date:</strong><br>
                        April 15, 2024
                    </div>
                    <div style="background: #e3f2fd; padding: 15px; border-radius: 8px;">
                        <strong>Result Announcement:</strong><br>
                        May 15, 2024
                    </div>
                </div>
            </div>
        </div>

        <div class="footer">
            <p>&copy; 2024 Delhi Technical University. All Rights Reserved.</p>
            <p>Contact: admissions@dtu.ac.in | Phone: +91-XX-XXXX-XXXX</p>
        </div>
    </div>
</body>
</html>