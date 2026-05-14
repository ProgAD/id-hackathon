<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ID Hackathon 2025 - Registration</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: #020617;
            color: #f1f5f9;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* Background effects */
        body::before {
            content: '';
            position: fixed;
            top: -200px;
            left: -200px;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            z-index: -1;
        }

        body::after {
            content: '';
            position: fixed;
            bottom: -200px;
            right: -200px;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            z-index: -1;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Header */
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 40px;
            padding: 20px 0;
            flex-wrap: wrap;
            gap: 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #06b6d4, #2563eb);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 900;
            color: #020617;
            position: relative;
            overflow: hidden;
        }

        .logo-icon::before {
            content: '';
            position: absolute;
            inset: 1px;
            background: #020617;
            border-radius: 14px;
        }

        .logo-icon span {
            position: relative;
            z-index: 1;
            background: linear-gradient(135deg, #06b6d4, #2563eb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hackathon-name {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #06b6d4, #2563eb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Cards */
        .card {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            position: relative;
        }

        .card:hover {
            border-color: rgba(6, 182, 212, 0.3);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
        }

        .card-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #f1f5f9;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title::before {
            content: '';
            width: 4px;
            height: 24px;
            background: linear-gradient(135deg, #06b6d4, #2563eb);
            border-radius: 2px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 640px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #cbd5e1;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 16px;
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: #f1f5f9;
            font-size: 16px;
            transition: all 0.3s ease;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #06b6d4;
            background: rgba(30, 41, 59, 0.7);
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.1);
        }

        input::placeholder {
            color: #64748b;
        }

        select option {
            background: #1e293b;
            color: #f1f5f9;
        }

        .member-section {
            display: none;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.5s ease;
        }

        .member-section.show {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }

        .submit-btn {
            background: linear-gradient(135deg, #06b6d4, #2563eb);
            color: #020617;
            border: none;
            padding: 16px 40px;
            border-radius: 15px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 20px;
            position: relative;
            overflow: hidden;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(6, 182, 212, 0.3);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(5px);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: #1e293b;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 30px;
            max-width: 400px;
            width: 90%;
            text-align: center;
            position: relative;
            animation: modalSlideIn 0.3s ease;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal h3 {
            font-size: 20px;
            margin-bottom: 15px;
            color: #f1f5f9;
        }

        .modal p {
            color: #cbd5e1;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .modal-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .btn-yes, .btn-cancel {
            padding: 10px 25px;
            border-radius: 10px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-yes {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .btn-yes:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
        }

        .btn-cancel {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .btn-cancel:hover {
            background: rgba(239, 68, 68, 0.2);
        }

        .success-message {
            color: #10b981;
            font-weight: 600;
            font-size: 18px;
        }

        @media (max-width: 640px) {
            .container {
                padding: 15px;
            }

            .header {
                flex-direction: column;
                text-align: center;
            }

            .hackathon-name {
                font-size: 24px;
            }

            .card {
                padding: 20px;
            }

            .card-title {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo">
                <div class="logo-icon">
                    <span>I</span>
                </div>
            </div>
            <h1 class="hackathon-name">ID HACKATHON 2025</h1>
        </div>

        <!-- Registration Form -->
        <form id="registrationForm" method="POST" action="actions/auth/participant-registration.php">
            <!-- Team Details Card -->
            <div class="card">
                <h2 class="card-title">Team Details</h2>
                <div class="form-group">
                    <label for="teamName">Team Name</label>
                    <input type="text" id="teamName" name="teamName" required placeholder="Enter your team name">
                </div>
                <div class="form-group">
                    <label for="teamSize">Number of Team Members</label>
                    <select id="teamSize" name="teamSize" required onchange="updateMemberSections()">
                        <option value="">Select team size</option>
                        <option value="3">3 Members</option>
                        <option value="4">4 Members</option>
                        <option value="5">5 Members</option>
                    </select>
                </div>
            </div>

            <!-- Team Leader Card -->
            <div class="card">
                <h2 class="card-title">Team Leader Details</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label for="leaderName">Name</label>
                        <input type="text" id="leaderName" name="leaderName" required placeholder="Full name">
                    </div>
                    <div class="form-group">
                        <label for="leaderEmail">Email</label>
                        <input type="email" id="leaderEmail" name="leaderEmail" required placeholder="email@example.com">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="leaderPhone">Phone Number</label>
                        <input type="tel" id="leaderPhone" name="leaderPhone" required placeholder="10-digit mobile number">
                    </div>
                    <div class="form-group">
                        <label for="leaderCollege">College Name</label>
                        <input type="text" id="leaderCollege" name="leaderCollege" required placeholder="College/University name">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="leaderYear">Year</label>
                        <select id="leaderYear" name="leaderYear" required>
                            <option value="">Select year</option>
                            <option value="1">1st Year</option>
                            <option value="2">2nd Year</option>
                            <option value="3">3rd Year</option>
                            <option value="4">4th Year</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="leaderDepartment">Department</label>
                        <select id="leaderDepartment" name="leaderDepartment" required onchange="toggleOtherDepartment('leader')">
                            <option value="">Select department</option>
                            <option value="AI&DS">AI & Data Science</option>
                            <option value="CSE">Computer Science Engineering</option>
                            <option value="AI&ML">AI & Machine Learning</option>
                            <option value="CCE">Computer & Communication Engineering</option>
                            <option value="CSBS">Computer Science & Business Systems</option>
                            <option value="ECE">Electronics & Communication Engineering</option>
                            <option value="VLSI">VLSI Design</option>
                            <option value="BIOTECH">Biotechnology</option>
                            <option value="MECH">Mechanical Engineering</option>
                            <option value="other">Other</option>
                        </select>
                        <input type="text" id="leaderDepartmentOther" name="leaderDepartmentOther" placeholder="Please specify your department" style="display: none; margin-top: 10px;">
                    </div>
                </div>
            </div>

            <!-- Team Member 2 -->
            <div class="card member-section" id="member2">
                <h2 class="card-title">Team Member 2 Details</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label for="member2Name">Name</label>
                        <input type="text" id="member2Name" name="member2Name" placeholder="Full name">
                    </div>
                    <div class="form-group">
                        <label for="member2Email">Email</label>
                        <input type="email" id="member2Email" name="member2Email" placeholder="email@example.com">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="member2Phone">Phone Number</label>
                        <input type="tel" id="member2Phone" name="member2Phone" placeholder="10-digit mobile number">
                    </div>
                    <div class="form-group">
                        <label for="member2College">College Name</label>
                        <input type="text" id="member2College" name="member2College" placeholder="College/University name">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="member2Year">Year</label>
                        <select id="member2Year" name="member2Year">
                            <option value="">Select year</option>
                            <option value="1">1st Year</option>
                            <option value="2">2nd Year</option>
                            <option value="3">3rd Year</option>
                            <option value="4">4th Year</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="member2Department">Department</label>
                        <select id="member2Department" name="member2Department" onchange="toggleOtherDepartment('member2')">
                            <option value="">Select department</option>
                            <option value="AI&DS">AI & Data Science</option>
                            <option value="CSE">Computer Science Engineering</option>
                            <option value="AI&ML">AI & Machine Learning</option>
                            <option value="CCE">Computer & Communication Engineering</option>
                            <option value="CSBS">Computer Science & Business Systems</option>
                            <option value="ECE">Electronics & Communication Engineering</option>
                            <option value="VLSI">VLSI Design</option>
                            <option value="BIOTECH">Biotechnology</option>
                            <option value="MECH">Mechanical Engineering</option>
                            <option value="other">Other</option>
                        </select>
                        <input type="text" id="member2DepartmentOther" name="member2DepartmentOther" placeholder="Please specify your department" style="display: none; margin-top: 10px;">
                    </div>
                </div>
            </div>

            <!-- Team Member 3 -->
            <div class="card member-section" id="member3">
                <h2 class="card-title">Team Member 3 Details</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label for="member3Name">Name</label>
                        <input type="text" id="member3Name" name="member3Name" placeholder="Full name">
                    </div>
                    <div class="form-group">
                        <label for="member3Email">Email</label>
                        <input type="email" id="member3Email" name="member3Email" placeholder="email@example.com">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="member3Phone">Phone Number</label>
                        <input type="tel" id="member3Phone" name="member3Phone" placeholder="10-digit mobile number">
                    </div>
                    <div class="form-group">
                        <label for="member3College">College Name</label>
                        <input type="text" id="member3College" name="member3College" placeholder="College/University name">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="member3Year">Year</label>
                        <select id="member3Year" name="member3Year">
                            <option value="">Select year</option>
                            <option value="1">1st Year</option>
                            <option value="2">2nd Year</option>
                            <option value="3">3rd Year</option>
                            <option value="4">4th Year</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="member3Department">Department</label>
                        <select id="member3Department" name="member3Department" onchange="toggleOtherDepartment('member3')">
                            <option value="">Select department</option>
                            <option value="AI&DS">AI & Data Science</option>
                            <option value="CSE">Computer Science Engineering</option>
                            <option value="AI&ML">AI & Machine Learning</option>
                            <option value="CCE">Computer & Communication Engineering</option>
                            <option value="CSBS">Computer Science & Business Systems</option>
                            <option value="ECE">Electronics & Communication Engineering</option>
                            <option value="VLSI">VLSI Design</option>
                            <option value="BIOTECH">Biotechnology</option>
                            <option value="MECH">Mechanical Engineering</option>
                            <option value="other">Other</option>
                        </select>
                        <input type="text" id="member3DepartmentOther" name="member3DepartmentOther" placeholder="Please specify your department" style="display: none; margin-top: 10px;">
                    </div>
                </div>
            </div>

            <!-- Team Member 4 -->
            <div class="card member-section" id="member4">
                <h2 class="card-title">Team Member 4 Details</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label for="member4Name">Name</label>
                        <input type="text" id="member4Name" name="member4Name" placeholder="Full name">
                    </div>
                    <div class="form-group">
                        <label for="member4Email">Email</label>
                        <input type="email" id="member4Email" name="member4Email" placeholder="email@example.com">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="member4Phone">Phone Number</label>
                        <input type="tel" id="member4Phone" name="member4Phone" placeholder="10-digit mobile number">
                    </div>
                    <div class="form-group">
                        <label for="member4College">College Name</label>
                        <input type="text" id="member4College" name="member4College" placeholder="College/University name">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="member4Year">Year</label>
                        <select id="member4Year" name="member4Year">
                            <option value="">Select year</option>
                            <option value="1">1st Year</option>
                            <option value="2">2nd Year</option>
                            <option value="3">3rd Year</option>
                            <option value="4">4th Year</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="member4Department">Department</label>
                        <select id="member4Department" name="member4Department" onchange="toggleOtherDepartment('member4')">
                            <option value="">Select department</option>
                            <option value="AI&DS">AI & Data Science</option>
                            <option value="CSE">Computer Science Engineering</option>
                            <option value="AI&ML">AI & Machine Learning</option>
                            <option value="CCE">Computer & Communication Engineering</option>
                            <option value="CSBS">Computer Science & Business Systems</option>
                            <option value="ECE">Electronics & Communication Engineering</option>
                            <option value="VLSI">VLSI Design</option>
                            <option value="BIOTECH">Biotechnology</option>
                            <option value="MECH">Mechanical Engineering</option>
                            <option value="other">Other</option>
                        </select>
                        <input type="text" id="member4DepartmentOther" name="member4DepartmentOther" placeholder="Please specify your department" style="display: none; margin-top: 10px;">
                    </div>
                </div>
            </div>

            <!-- Team Member 5 -->
            <div class="card member-section" id="member5">
                <h2 class="card-title">Team Member 5 Details</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label for="member5Name">Name</label>
                        <input type="text" id="member5Name" name="member5Name" placeholder="Full name">
                    </div>
                    <div class="form-group">
                        <label for="member5Email">Email</label>
                        <input type="email" id="member5Email" name="member5Email" placeholder="email@example.com">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="member5Phone">Phone Number</label>
                        <input type="tel" id="member5Phone" name="member5Phone" placeholder="10-digit mobile number">
                    </div>
                    <div class="form-group">
                        <label for="member5College">College Name</label>
                        <input type="text" id="member5College" name="member5College" placeholder="College/University name">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="member5Year">Year</label>
                        <select id="member5Year" name="member5Year">
                            <option value="">Select year</option>
                            <option value="1">1st Year</option>
                            <option value="2">2nd Year</option>
                            <option value="3">3rd Year</option>
                            <option value="4">4th Year</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="member5Department">Department</label>
                        <select id="member5Department" name="member5Department" onchange="toggleOtherDepartment('member5')">
                            <option value="">Select department</option>
                            <option value="AI&DS">AI & Data Science</option>
                            <option value="CSE">Computer Science Engineering</option>
                            <option value="AI&ML">AI & Machine Learning</option>
                            <option value="CCE">Computer & Communication Engineering</option>
                            <option value="CSBS">Computer Science & Business Systems</option>
                            <option value="ECE">Electronics & Communication Engineering</option>
                            <option value="VLSI">VLSI Design</option>
                            <option value="BIOTECH">Biotechnology</option>
                            <option value="MECH">Mechanical Engineering</option>
                            <option value="other">Other</option>
                        </select>
                        <input type="text" id="member5DepartmentOther" name="member5DepartmentOther" placeholder="Please specify your department" style="display: none; margin-top: 10px;">
                    </div>
                </div>
            </div>

            <!-- Password Section -->
            <div class="card">
                <h2 class="card-title">Set Account Password</h2>
                <p style="color: #cbd5e1; margin-bottom: 20px; font-size: 14px;">Create a password for your team account. You'll use this to access your registration dashboard.</p>
                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required placeholder="Enter password (minimum 4 characters)" minlength="4">
                    </div>
                    <div class="form-group">
                        <label for="confirmPassword">Confirm Password</label>
                        <input type="password" id="confirmPassword" name="confirmPassword" required placeholder="Confirm your password" minlength="4">
                    </div>
                </div>
                <div id="passwordError" style="color: #ef4444; font-size: 14px; margin-top: 10px; display: none;">
                    Passwords do not match. Please try again.
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="submit-btn">
                Submit Registration
            </button>
            <!-- onclick="showConfirmation() -->
        </form>
    </div>

    <!-- Confirmation Modal -->
    <!-- <div id="confirmModal" class="modal">
        <div class="modal-content">
            <h3>Confirm Registration</h3>
            <p>Are you sure all the details entered are correct? Please double-check before submitting.</p>
            <div class="modal-buttons">
                <button class="btn-yes" onclick="submitRegistration()">Yes, Submit</button>
                <button class="btn-cancel" onclick="hideModal()">Cancel</button>
            </div>
        </div>
    </div> -->

    <!-- Success Modal -->
    <!-- <div id="successModal" class="modal">
        <div class="modal-content">
            <h3 class="success-message">🎉 Registration Successful!</h3>
            <p>Your team has been successfully registered for ID Hackathon 2025. You will receive a confirmation email shortly.</p>
            <div class="modal-buttons">
                <button class="btn-yes" onclick="hideModal()">Great!</button>
            </div>
        </div>
    </div> -->

    <script>
        function validatePasswords() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const errorDiv = document.getElementById('passwordError');
            
            if (password !== confirmPassword) {
                errorDiv.style.display = 'block';
                return false;
            } else {
                errorDiv.style.display = 'none';
                return true;
            }
        }

        // Add event listeners for password validation
        document.getElementById('confirmPassword').addEventListener('input', validatePasswords);
        document.getElementById('password').addEventListener('input', validatePasswords);

        function toggleOtherDepartment(memberType) {
            console.log("toggle working");
            const departmentSelect = document.getElementById(`${memberType}Department`);
            const otherInput = document.getElementById(`${memberType}DepartmentOther`);
            if (departmentSelect.value === 'other') {
                otherInput.style.display = 'block';
                otherInput.setAttribute('required', 'true');
                otherInput.focus();
            } else {
                otherInput.style.display = 'none';
                otherInput.removeAttribute('required');
                otherInput.value = '';
            }
        }

        function updateMemberSections() {
            const teamSize = parseInt(document.getElementById('teamSize').value);
            const memberSections = document.querySelectorAll('.member-section');
            
            // Hide all member sections first
            memberSections.forEach(section => {
                section.classList.remove('show');
                // Clear required attributes
                const inputs = section.querySelectorAll('input, select');
                inputs.forEach(input => {
                    input.removeAttribute('required');
                });
            });
            
            // Show and make required the appropriate number of member sections
            for (let i = 2; i <= teamSize; i++) {
                const section = document.getElementById(`member${i}`);
                if (section) {
                    setTimeout(() => {
                        section.classList.add('show');
                        // Add required attributes to visible sections
                        const inputs = section.querySelectorAll('input, select');
                        inputs.forEach(input => {
                            if (input.type !== 'email') {
                                input.setAttribute('required', 'true');
                            }
                        });
                    }, (i-2) * 100); // Stagger the animations
                }
            }
        }

        // function showConfirmation() {
        //     // Basic form validation
        //     const form = document.getElementById('registrationForm');
        //     const teamSize = parseInt(document.getElementById('teamSize').value);
            
        //     if (!form.checkValidity()) {
        //         form.reportValidity();
        //         return;
        //     }

        //     // Validate passwords match
        //     if (!validatePasswords()) {
        //         document.getElementById('confirmPassword').focus();
        //         return;
        //     }

        //     // Check password length
        //     const password = document.getElementById('password').value;
        //     if (password.length < 4) {
        //         alert('Password must be at least 4 characters long.');
        //         document.getElementById('password').focus();
        //         return;
        //     }

        //     // Check if member sections are properly filled based on team size
        //     for (let i = 2; i <= teamSize; i++) {
        //         const nameField = document.getElementById(`member${i}Name`);
        //         const emailField = document.getElementById(`member${i}Email`);
        //         const phoneField = document.getElementById(`member${i}Phone`);
        //         const collegeField = document.getElementById(`member${i}College`);
        //         const yearField = document.getElementById(`member${i}Year`);
        //         const deptField = document.getElementById(`member${i}Department`);
                
        //         if (!nameField.value || !emailField.value || !phoneField.value || 
        //             !collegeField.value || !yearField.value || !deptField.value) {
        //             alert(`Please fill all details for Team Member ${i}`);
        //             nameField.focus();
        //             return;
        //         }
                
        //         // Check if "Other" department field is filled
        //         if (deptField.value === 'Other') {
        //             const otherField = document.getElementById(`member${i}DepartmentOther`);
        //             if (!otherField.value.trim()) {
        //                 alert(`Please specify the department for Team Member ${i}`);
        //                 otherField.focus();
        //                 return;
        //             }
        //         }
        //     }

        //     // Check leader's "Other" department field
        //     const leaderDept = document.getElementById('leaderDepartment');
        //     if (leaderDept.value === 'Other') {
        //         const leaderOtherField = document.getElementById('leaderDepartmentOther');
        //         if (!leaderOtherField.value.trim()) {
        //             alert('Please specify your department in the Team Leader section');
        //             leaderOtherField.focus();
        //             return;
        //         }
        //     }

        //     document.getElementById('confirmModal').style.display = 'flex';
        // }

        function hideModal() {
            document.getElementById('confirmModal').style.display = 'none';
            document.getElementById('successModal').style.display = 'none';
        }

        // function submitRegistration() {
        //     document.getElementById('confirmModal').style.display = 'none';
            
        //     // Simulate form submission delay
        //     setTimeout(() => {
        //         document.getElementById('successModal').style.display = 'flex';
        //         // Optionally reset form
        //         // document.getElementById('registrationForm').reset();
        //         // updateMemberSections();
        //     }, 500);
        // }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const confirmModal = document.getElementById('confirmModal');
            const successModal = document.getElementById('successModal');
            if (event.target === confirmModal || event.target === successModal) {
                hideModal();
            }
        }

        // Add some entrance animations on load
        window.addEventListener('load', function() {
            const cards = document.querySelectorAll('.card');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    card.style.transition = 'all 0.6s ease';
                    
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 100);
                }, index * 150);
            });
        });
    </script>
</body>
</html>