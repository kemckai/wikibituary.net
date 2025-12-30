<!-- Signup Modal -->
<div id="signupModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>
                <i class="fas fa-book-open"></i>
                Join Wikibituary
            </h2>
            <button class="close-modal" onclick="closeModal('signupModal')">&times;</button>
        </div>
        
        <div class="modal-body">
            <div class="modal-tabs">
                <button class="modal-tab active" data-tab="signup">Sign Up</button>
                <button class="modal-tab" data-tab="login">Log In</button>
            </div>
            
            <!-- Success Message -->
            <div class="success-message" id="successMessage">
                <i class="fas fa-check-circle"></i>
                <span id="successText"></span>
            </div>
            
            <!-- Sign Up Form -->
            <form id="signupForm" class="modal-form active">
                <div class="form-group">
                    <label for="accountType">I am a:</label>
                    <select id="accountType" name="account_type" required>
                        <option value="">Select account type</option>
                        <option value="individual">Individual</option>
                        <option value="funeral_home">Funeral Home Professional</option>
                    </select>
                    <div class="error-message" id="accountTypeError"></div>
                </div>
                
                <div class="form-group" id="funeralHomeGroup" style="display: none;">
                    <label for="funeralHomeName">Funeral Home Name</label>
                    <input type="text" id="funeralHomeName" name="funeral_home_name">
                    <div class="error-message" id="funeralHomeError"></div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="firstName">First Name *</label>
                        <input type="text" id="firstName" name="first_name" required>
                        <div class="error-message" id="firstNameError"></div>
                    </div>
                    <div class="form-group">
                        <label for="lastName">Last Name *</label>
                        <input type="text" id="lastName" name="last_name" required>
                        <div class="error-message" id="lastNameError"></div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" required>
                    <div class="error-message" id="emailError"></div>
                </div>
                
                <div class="form-group">
                    <label for="username">Username *</label>
                    <input type="text" id="username" name="username" required>
                    <div class="error-message" id="usernameError"></div>
                </div>
                
                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password" required>
                    <div class="password-strength">
                        <span id="strengthText">Password strength</span>
                        <div class="strength-bar">
                            <div class="strength-fill" id="strengthFill"></div>
                        </div>
                    </div>
                    <div class="error-message" id="passwordError"></div>
                </div>
                
                <div class="form-group">
                    <label for="confirmPassword">Confirm Password *</label>
                    <input type="password" id="confirmPassword" name="confirm_password" required>
                    <div class="error-message" id="confirmPasswordError"></div>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone">
                    <div class="error-message" id="phoneError"></div>
                </div>
                
                <div class="form-footer">
                    <button type="submit" class="submit-btn" id="signupSubmit">
                        Create Account
                    </button>
                    <div class="form-switch">
                        Already have an account? <a href="#" class="switch-to-login">Log In</a>
                    </div>
                </div>
            </form>
            
            <!-- Login Form -->
            <form id="loginForm" class="modal-form">
                <div class="form-group">
                    <label for="loginEmail">Email or Username *</label>
                    <input type="text" id="loginEmail" name="login_email" required>
                    <div class="error-message" id="loginEmailError"></div>
                </div>
                
                <div class="form-group">
                    <label for="loginPassword">Password *</label>
                    <input type="password" id="loginPassword" name="login_password" required>
                    <div class="error-message" id="loginPasswordError"></div>
                </div>
                
                <div class="form-group" style="display: flex; justify-content: space-between; align-items: center;">
                    <label style="margin: 0;">
                        <input type="checkbox" name="remember_me"> Remember me
                    </label>
                    <a href="#" style="color: var(--accent); text-decoration: none; font-size: 0.9rem;">
                        Forgot password?
                    </a>
                </div>
                
                <div class="form-footer">
                    <button type="submit" class="submit-btn" id="loginSubmit">
                        Log In
                    </button>
                    <div class="form-switch">
                        Don't have an account? <a href="#" class="switch-to-signup">Sign Up</a>
                    </div>
                </div>
                
                <div class="social-login">
                    <div class="social-divider">
                        <span>Or continue with</span>
                    </div>
                    <div class="social-buttons">
                        <button type="button" class="social-btn google">
                            <i class="fab fa-google"></i>
                            Google
                        </button>
                        <button type="button" class="social-btn facebook">
                            <i class="fab fa-facebook-f"></i>
                            Facebook
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>


