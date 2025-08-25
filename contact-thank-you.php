<?php 
session_start();
include 'includes/header.php'; 
?>

    <!-- Thank You Hero -->
    <section class="hero section-sm">
        <div class="container">
            <div class="hero-content">
                <div style="font-size: 4rem; margin-bottom: 1rem;">✉️</div>
                <h1 class="hero-headline">Message Sent Successfully!</h1>
                <p class="hero-description">Thank you for reaching out. We've received your message and will respond within 4 business hours.</p>
            </div>
        </div>
    </section>

    <!-- Next Steps -->
    <section class="section">
        <div class="container">
            <div class="text-center mb-xl">
                <h2>What Happens Next</h2>
            </div>
            
            <div class="grid-3">
                <div class="card text-center">
                    <div style="font-size: 2.5rem; margin-bottom: 1rem;">👀</div>
                    <h4>We Review Your Message</h4>
                    <p>Our team will carefully review your message and research your business situation to provide the most relevant response.</p>
                </div>
                
                <div class="card text-center">
                    <div style="font-size: 2.5rem; margin-bottom: 1rem;">🎯</div>
                    <h4>We Prepare Our Response</h4>
                    <p>Based on your inquiry, we'll prepare specific insights, resources, or next steps tailored to your AI strategy needs.</p>
                </div>
                
                <div class="card text-center">
                    <div style="font-size: 2.5rem; margin-bottom: 1rem;">📞</div>
                    <h4>We Get Back to You</h4>
                    <p>Expect a personalized response within 4 business hours, including specific recommendations for your situation.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- While You Wait -->
    <section class="section section-alt">
        <div class="container">
            <div class="text-center mb-xl">
                <h2>While You Wait...</h2>
                <p>Make the most of your time with these valuable AI strategy resources</p>
            </div>
            
            <div class="grid-2">
                <div class="card">
                    <h3>📖 Free Resources</h3>
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <a href="#" class="btn btn-secondary download-link" data-resource="ai-guide">
                            Download: AI Strategy Guide for SMBs
                        </a>
                        <a href="#" class="btn btn-secondary download-link" data-resource="ai-mistakes">
                            Download: 5 AI Mistakes Costing SMBs $100K+
                        </a>
                        <a href="blog/index.php" class="btn btn-secondary">
                            Read Our Latest AI Insights
                        </a>
                        <a href="podcast.php" class="btn btn-secondary">
                            Listen to Brainstorming Podcast
                        </a>
                    </div>
                </div>
                
                <div class="card">
                    <h3>🚀 Ready to Get Started?</h3>
                    <p>If you haven't already, consider taking our comprehensive AI Readiness Assessment. It's the fastest way to understand exactly where your business stands and what opportunities you're missing.</p>
                    <a href="assessment.php" class="btn btn-primary">Take Free Assessment</a>
                    <p style="margin-top: 1rem; color: var(--text-light); font-size: 0.9rem;">30-minute assessment • Detailed readiness score • Personalized roadmap</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Social Proof -->
    <section class="section">
        <div class="container">
            <div class="text-center">
                <h2>Join Growing Businesses Implementing AI Successfully</h2>
                <p class="mb-lg">Our framework-driven approach consistently delivers results</p>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <span class="stat-number">4.9/5</span>
                        <p class="stat-label">client satisfaction rating</p>
                    </div>
                    <div class="stat-card">
                        <span class="stat-number">< 4hrs</span>
                        <p class="stat-label">average response time</p>
                    </div>
                    <div class="stat-card">
                        <span class="stat-number">100%</span>
                        <p class="stat-label">of clients achieve ROI within 12 months</p>
                    </div>
                    <div class="stat-card">
                        <span class="stat-number">0</span>
                        <p class="stat-label">failed projects with our methodology</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Email Confirmation -->
    <section class="section">
        <div class="container">
            <div class="card text-center" style="max-width: 600px; margin: 0 auto;">
                <div style="font-size: 2rem; margin-bottom: 1rem;">📧</div>
                <h3>Confirmation Email Sent</h3>
                <p>A confirmation email with additional details has been sent to your inbox. If you don't see it within a few minutes, please check your spam folder.</p>
                
                <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--background-light);">
                    <h4 style="margin-bottom: 1rem;">Need Immediate Help?</h4>
                    <p style="margin-bottom: 1rem; color: var(--text-light);">If you have urgent questions or need immediate assistance:</p>
                    <div style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
                        <a href="mailto:<?php echo SITE_EMAIL; ?>" class="btn btn-secondary btn-sm">
                            Email: <?php echo SITE_EMAIL; ?>
                        </a>
                        <a href="tel:<?php echo format_phone(SITE_PHONE); ?>" class="btn btn-secondary btn-sm">
                            Call: <?php echo SITE_PHONE; ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>