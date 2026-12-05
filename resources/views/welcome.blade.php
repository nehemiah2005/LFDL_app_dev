<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Sign Up and Log In page | Group 1</title>
            <link rel="stylesheet" href = "style.css">
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>

<body>
        <div class="container">
            <div class="form-box <?= isActiveForm('login',$activeForm); ?>" id="login-form">
                <form action="login_register.php" method="post">
                    <h2>Login</h2>
                    <?= showError($errors['login']); ?>
                    <input type="email" name ="email" placeholder="Email" required>
                        <div class="password-field">
                            <input type="password" name="password" placeholder="Password" required>
                            <span class="toggle-password">Show</span>
                        </div>
                    <p><a href="forgot_password.php">Forgot password?</a></p>
                        <button type="submit" name="login">Login</button>
                    <p>Don't have an account? <a href="#" onclick="showForm('register-form')">Register</a></p>
                </form>
            </div>
             <div class="form-box <?= isActiveForm('register', $activeForm); ?>" id="register-form">
                <form action="login_register.php" method="post">
                    <h2>Register</h2>
                    <?= showError($errors['register']); ?>
                    <input id="name" type="text" name ="name" placeholder="Full Name">
                    <p id="name-error" style="color:red; display:none; margin-top:5px;"></p>
                    
                    <input type="hidden" id="birthday-picker" value="" name="birthday" required>
                        <div class="birthday-header">
                    <button type="button" id="year-previous" hidden>&#10094;</button>
                        <strong id="birthday-step-title">Choose a year</strong>
                    <button type="button" id="year-next">&#10095;</button>
                    <button type="button" id="birthday-back" hidden>Back</button>
            </div>
                    <div class="birthday-picker">
                    <div id="birthday-tiles" class="birthday-tiles" hidden>
            </div>
                    <p id="birthday-selected">Select your birth date</p>
            </div>
                    <input type="text" name ="address" placeholder="Address" required>
                    <input type="email" name ="email" placeholder="Email" required>
                    <input
                        id="mobile"
                        type="text"
                        name="mobile"
                        placeholder="Mobile Number"
                        inputmode="numeric"
                        required
                    >
                    <p id="mobile-error" style="color:red; display:none; margin-top:5px;"></p>
                
                    

                        <div class="password-field">
                            <input type="password" name="password" id="password" placeholder="Password" required>
                            <span class="toggle-password">Show</span>
                        </div>
                        <div class="confirm-password-field">
                            <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>
                            <span class="toggle-password">Show</span>
                        </div> 
                    <div class="password-requirements-container">
                        <p class="title">Password requirements:</p>
                        
                    <ul class="password-requirements">
                        <li class="password-rule" data-rule="length">
                            <span class="status-icon">✕</span>
                            <span>At least 8 characters</span>
                        </li>
                        <li class="password-rule" data-rule="uppercase">
                            <span class="status-icon">✕</span>
                            <span>One uppercase letter</span>
                        </li>
                        <li class="password-rule" data-rule="lowercase">
                            <span class="status-icon">✕</span>
                            <span>One lowercase letter</span>
                        </li>
                        <li class="password-rule" data-rule="number">
                            <span class="status-icon">✕</span>
                            <span>One number</span>
                        </li>
                        <li class="password-rule" data-rule="special">
                            <span class="status-icon">✕</span>
                            <span>One special character</span>
                        </li>
                    </ul>
                    </div>
                    <select name="role" required>
                        <option value="">*Select Role*</option>
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                    
                    <div class="privacy-policy-trigger">
                        <p>
                            Before verifying your account, please read and agree to the
                            <button type="button" id="open-privacy-policy">
                                Data Privacy Policy
                            </button>
                        </p>

                        <input
                            type="hidden"
                            name="privacy_agreement"
                            id="privacy-agreement"
                            value="0"
                        >
                    </div>

                    

                    <button type="submit" name="register" id="verify-account" disabled>Verify Account</button>
                    <p>Already have an account? <a href="#" onclick="showForm('login-form')">Login</a></p>
                </form>

            
<div id="privacy-modal" class="privacy-modal" hidden>
    <div class="privacy-modal-content" role="dialog" aria-modal="true">
        <button
            type="button"
            id="close-privacy-policy"
            class="privacy-close"
            aria-label="Close Data Privacy Policy"
        >
            &times;
        </button>

        <h2>Data Privacy Agreement</h2>

        <div id="privacy-policy-content" class="privacy-policy-content">
            <h3>Collection of Personal Information</h3>
            <p>
                We collect your name, birthday, address, email address,
                mobile number, password, and account role to create and
                manage your account.
            </p>

            <h3>Use of Information</h3>
            <p>
                Your information will be used for account registration,
                identity verification, authentication, communication, and
                account security.
            </p>

            <h3>Protection of Information</h3>
            <p>
                Reasonable technical and organizational measures will be
                used to protect your personal information from unauthorized
                access, disclosure, alteration, or destruction.
            </p>

            <h3>Data Retention</h3>
            <p>
                Your information will be retained only for as long as
                necessary to provide the service and comply with applicable
                legal requirements.
            </p>

            <h3>Your Rights</h3>
            <p>
                You may request access to, correction of, or deletion of
                your personal information, subject to applicable laws and
                verification requirements.
            </p>

            <p>
                By selecting “Agree,” you confirm that you have read,
                understood, and consent to this Data Privacy Agreement.
            </p>
        </div>

        <button type="button" id="agree-privacy-policy" disabled>
            Agree
        </button>
    </div>
</div>
            </div>
        </div>
        <button id="theme-toggle" aria-label="Toggle dark and light mode">🌓</button>
        <script src="script.js"></script>