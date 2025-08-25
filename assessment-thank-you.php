<?php 
session_start();
include 'includes/header.php'; 
?>

    <!-- Thank You Hero -->
    <section class="hero section-sm">
        <div class="container">
            <div class="hero-content">
                <div style="font-size: 4rem; margin-bottom: 1rem;">🎉</div>
                <h1 class="hero-headline">Assessment Submitted Successfully!</h1>
                <p class="hero-description">Thank you for taking the time to complete your AI Readiness Assessment. We're already preparing your personalized results.</p>
            </div>
        </div>
    </section>

    <!-- Next Steps -->
    <section class="section">
        <div class="container">
            <div class="grid-2" style="align-items: start;">
                <div class="card">
                    <h2 class="card-title">What Happens Next</h2>
                    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                        <div style="display: flex; align-items: flex-start; gap: 1rem;">
                            <span style="background: var(--primary-blue); color: white; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.1rem;">1</span>
                            <div>
                                <strong style="color: var(--text-dark);">Assessment Review (24 hours)</strong><br>
                                <p style="color: var(--text-light); margin: 0.5rem 0 0 0;">We'll analyze your responses and calculate your AI readiness score across all 5 critical areas.</p>
                            </div>
                        </div>
                        <div style="display: flex; align-items: flex-start; gap: 1rem;">
                            <span style="background: var(--primary-blue); color: white; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.1rem;">2</span>
                            <div>
                                <strong style="color: var(--text-dark);">Calendar Invitation</strong><br>
                                <p style="color: var(--text-light); margin: 0.5rem 0 0 0;">You'll receive a calendar link to book your 30-minute strategy discussion at your convenience.</p>
                            </div>
                        </div>
                        <div style="display: flex; align-items: flex-start; gap: 1rem;">
                            <span style="background: var(--primary-blue); color: white; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.1rem;">3</span>
                            <div>
                                <strong style="color: var(--text-dark);">Strategy Discussion</strong><br>
                                <p style="color: var(--text-light); margin: 0.5rem 0 0 0;">We'll walk through your results and provide specific recommendations for your business.</p>
                            </div>
                        </div>
                        <div style="display: flex; align-items: flex-start; gap: 1rem;">
                            <span style="background: var(--primary-blue); color: white; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.1rem;">4</span>
                            <div>
                                <strong style="color: var(--text-dark);">Detailed Report</strong><br>
                                <p style="color: var(--text-light); margin: 0.5rem 0 0 0;">You'll receive a comprehensive assessment report with your roadmap and next steps.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <h2 class="card-title">While You Wait...</h2>
                    <p>Make the most of your time while we prepare your assessment. Here are some valuable resources:</p>
                    
                    <div style="display: flex; flex-direction: column; gap: 1rem; margin: 1.5rem 0;">
                        <a href="#" class="btn btn-secondary download-link" data-resource="ai-guide">
                            📖 Download: AI Strategy Guide for SMBs
                        </a>
                        <a href="#" class="btn btn-secondary download-link" data-resource="ai-mistakes">
                            ⚠️ Download: 5 AI Mistakes Costing SMBs $100K+
                        </a>
                        <a href="podcast.php" class="btn btn-secondary">
                            🎧 Listen to Our Brainstorming Podcast
                        </a>
                        <a href="blog/index.php" class="btn btn-secondary">
                            📚 Read Our AI Strategy Articles
                        </a>
                    </div>
                    
                    <div class="text-center" style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--background-light);">
                        <h4 style="margin-bottom: 1rem;">Questions?</h4>
                        <p style="margin-bottom: 1rem; color: var(--text-light);">Need immediate assistance or have questions about the assessment process?</p>
                        <a href="contact.php" class="btn btn-primary">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Social Proof -->
    <section class="section section-alt">
        <div class="container">
            <div class="text-center">
                <h2>Join Companies That Have Successfully Implemented AI</h2>
                <p class="mb-lg">Our framework-driven approach has helped businesses across industries</p>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <span class="stat-number">3x</span>
                        <p class="stat-label">faster time to AI production</p>
                    </div>
                    <div class="stat-card">
                        <span class="stat-number">60%</span>
                        <p class="stat-label">lower implementation costs</p>
                    </div>
                    <div class="stat-card">
                        <span class="stat-number">100%</span>
                        <p class="stat-label">client ROI within 12 months</p>
                    </div>
                    <div class="stat-card">
                        <span class="stat-number">0</span>
                        <p class="stat-label">failed AI projects with our methodology</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Email Confirmation Note -->
    <section class="section">
        <div class="container">
            <div class="card text-center" style="max-width: 600px; margin: 0 auto;">
                <div style="font-size: 2rem; margin-bottom: 1rem;">📧</div>
                <h3>Check Your Email</h3>
                <p>A confirmation email with additional details has been sent to your inbox. If you don't see it within a few minutes, please check your spam folder.</p>
                <p class="mb-0" style="color: var(--text-light); font-size: 0.9rem;">Email not arrived? <a href="contact.php">Contact us</a> and we'll help you out.</p>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>