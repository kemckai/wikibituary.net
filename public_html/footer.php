<?php
// footer.php
?>
    <footer style="background: var(--primary); color: white; padding: 2rem 0; margin-top: 3rem;">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div>
                    <h3>Wikibituary</h3>
                    <p>Preserving life stories for future generations through beautiful digital memorials.</p>
                </div>
                <div>
                    <h3>Quick Links</h3>
                    <ul style="list-style: none;">
                        <li><a href="index.php" style="color: white; text-decoration: none;">Home</a></li>
                        <li><a href="memorials.php" style="color: white; text-decoration: none;">Recent Memorials</a></li>
                        <li><a href="funeral-homes.php" style="color: white; text-decoration: none;">Create a Memorial</a></li>
                        <li><a href="funeral-homes.php" style="color: white; text-decoration: none;">For Funeral Homes</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Support</h3>
                    <ul style="list-style: none;">
                        <li><a href="contact.php" style="color: white; text-decoration: none;">Help Center</a></li>
                        <li><a href="contact.php" style="color: white; text-decoration: none;">Contact Us</a></li>
                        <li><a href="content-removal-request.php" style="color: white; text-decoration: none;">Content Removal Request</a></li>
                        <li><a href="mailto:legal@wikibituary.com" style="color: white; text-decoration: none;">GDPR Compliance</a></li>
                        <li><a href="mailto:legal@wikibituary.com" style="color: white; text-decoration: none;">Data Retention Policy</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Legal</h3>
                    <ul style="list-style: none;">
                        <li><a href="privacy-policy.php" style="color: white; text-decoration: none;">Privacy Policy</a></li>
                        <li><a href="terms-of-service.php" style="color: white; text-decoration: none;">Terms of Service</a></li>
                        <li><a href="cookie-policy.php" style="color: white; text-decoration: none;">Cookie Policy</a></li>
                        <li><a href="dmca.php" style="color: white; text-decoration: none;">DMCA Policy</a></li>
                        <li><a href="accessibility.php" style="color: white; text-decoration: none;">Accessibility Statement</a></li>
                    </ul>
                </div>
            </div>
            <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.2);">
                <p>&copy; <?php echo date('Y'); ?> Wikibituary. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Include JavaScript -->
    <script src="assets/js/live-chat.js"></script>
    <script src="assets/js/signup-modal.js"></script>
    <script>
        // Wikibituary Business Website JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize all business functionality
            initializeForms();
            initializeModals();
            initializeReactions();
            initializeAuthButtons();
        });

        // Form handling
        function initializeForms() {
            // Contact form
            const contactForm = document.getElementById('contactForm');
            if (contactForm) {
                contactForm.addEventListener('submit', handleContactForm);
            }
        }

        function handleContactForm(e) {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData);
            
            // Simulate form submission
            console.log('Contact form submitted:', data);
            
            // Show success message
            const successMessage = document.getElementById('successMessage');
            if (successMessage) {
                successMessage.style.display = 'block';
            }
            
            // Hide error message
            const errorMessage = document.getElementById('errorMessage');
            if (errorMessage) {
                errorMessage.style.display = 'none';
            }
            
            // Reset form
            e.target.reset();
        }

        // Modal handling
        function initializeModals() {
            const modals = document.querySelectorAll('.modal');
            modals.forEach(modal => {
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) {
                        closeModal(modal.id);
                    }
                });
            });
        }

        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden';
            }
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = '';
            }
        }

        function openSubscriptionModal(plan) {
            const modal = document.getElementById('subscriptionModal');
            const planSelect = document.getElementById('subPlan');
            
            // Set the selected plan
            if (planSelect) {
                planSelect.value = plan;
            }
            
            openModal('subscriptionModal');
        }

        // Reaction buttons interaction
        function initializeReactions() {
            const reactionButtons = document.querySelectorAll('.reaction-button');
            reactionButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Add animation
                    this.style.transform = 'scale(1.2)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1)';
                    }, 200);
                    
                    // Update count (simulated)
                    const countElement = this.querySelector('.reaction-count');
                    if (countElement) {
                        const currentCount = parseInt(countElement.textContent);
                        countElement.textContent = currentCount + 1;
                    }
                });
            });
        }

        // Initialize auth buttons
        function initializeAuthButtons() {
            // The auth buttons now use data-action attributes set by PHP
            // The SignupModal class will handle the click events automatically
            console.log('Auth buttons initialized with PHP-generated data attributes');
        }
    </script>
</body>
</html>
