    </main>
    
    <footer class="site-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-main">
                    <div class="footer-brand">
                        <div class="footer-logo">
                            <svg width="120" height="40" viewBox="0 0 120 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <text x="0" y="28" font-family="Inter, sans-serif" font-weight="700" font-size="24" fill="#0EA5E9">AIMPact</text>
                            </svg>
                        </div>
                        <p class="footer-tagline">Fortune 500 AI Strategy for Growing Businesses</p>
                        
                        <div class="contact-info">
                            <div class="contact-item">
                                <span class="contact-icon">📧</span>
                                <a href="mailto:<?php echo SITE_EMAIL; ?>"><?php echo SITE_EMAIL; ?></a>
                            </div>
                            <div class="contact-item">
                                <span class="contact-icon">📞</span>
                                <a href="tel:<?php echo format_phone(SITE_PHONE); ?>"><?php echo SITE_PHONE; ?></a>
                            </div>
                            <div class="contact-item">
                                <span class="contact-icon">🌐</span>
                                <a href="<?php echo LINKEDIN_URL; ?>" target="_blank" rel="noopener">LinkedIn</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="footer-nav">
                        <div class="footer-column">
                            <h4>Services</h4>
                            <ul>
                                <li><a href="assessment.php">AI Readiness Assessment</a></li>
                                <li><a href="index.php#services">Business Alignment Audit</a></li>
                                <li><a href="index.php#services">AI Team Blueprint</a></li>
                                <li><a href="index.php#services">Pilot Strategy</a></li>
                                <li><a href="index.php#services">Governance Framework</a></li>
                            </ul>
                        </div>
                        
                        <div class="footer-column">
                            <h4>Resources</h4>
                            <ul>
                                <li><a href="blog/index.php">Blog</a></li>
                                <li><a href="podcast.php">Brainstorming Podcast</a></li>
                                <li><a href="ai-mistakes-guide.php">AI Mistakes Guide</a></li>
                                <li><a href="assessment.php">AI Readiness Assessment</a></li>
                                <li><a href="index.php#faq">FAQ</a></li>
                            </ul>
                        </div>
                        
                        <div class="footer-column">
                            <h4>Company</h4>
                            <ul>
                                <li><a href="about.php">About Us</a></li>
                                <li><a href="contact.php">Contact</a></li>
                                <li><a href="index.php#methodology">Our Process</a></li>
                                <li><a href="index.php#results">Client Results</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="footer-cta">
                    <div class="cta-content">
                        <h3>Avoid the $100K+ AI Mistakes SMBs Are Making</h3>
                        <p>Get our free strategic guide: "5 AI Mistakes Costing SMBs $100K+" plus prevention framework.</p>
                        <a href="ai-mistakes-guide.php" class="btn btn-primary">Get Free Guide</a>
                    </div>
                </div>
                
                <div class="footer-bottom">
                    <div class="footer-legal">
                        <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
                        <div class="legal-links">
                            <a href="privacy.php">Privacy Policy</a>
                            <a href="terms.php">Terms of Service</a>
                        </div>
                    </div>
                    
                    <div class="footer-certifications">
                        <div class="cert-badge">
                            <span class="cert-text">✓ TOGAF Certified</span>
                        </div>
                        <div class="cert-badge">
                            <span class="cert-text">✓ COBIT Framework</span>
                        </div>
                        <div class="cert-badge">
                            <span class="cert-text">✓ Microsoft Partner</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- JavaScript -->
    <script src="assets/js/main.js"></script>
    <script src="assets/js/forms.js"></script>
    <?php if (strpos($_SERVER['REQUEST_URI'], 'assessment-interactive') !== false): ?>
    <script src="assets/js/assessment.js"></script>
    <?php endif; ?>
    
    <!-- Analytics (replace with actual GA code) -->
    <?php if (ENVIRONMENT === 'production'): ?>
    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=GA_MEASUREMENT_ID"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'GA_MEASUREMENT_ID');
    </script>
    <?php endif; ?>
</body>
</html>