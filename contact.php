<?php include 'includes/header.php'; ?>

    <!-- Contact Hero -->
    <section class="hero section-sm">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-headline">Let's Discuss Your AI Strategy</h1>
                <p class="hero-description">Ready to implement AI strategically? Have questions about our approach? Let's start the conversation.</p>
            </div>
        </div>
    </section>

    <!-- Contact Content -->
    <section class="section">
        <div class="container">
            <div class="grid-2" style="align-items: start;">
                <div class="contact-info">
                    <h2>Get In Touch</h2>
                    <p class="mb-lg">Whether you're just starting to explore AI or ready to implement your first solution, we're here to help. Every conversation starts with understanding your unique business situation.</p>
                    
                    <div class="contact-methods">
                        <div class="contact-method">
                            <div class="contact-icon">📧</div>
                            <div>
                                <h4>Email Us</h4>
                                <p><a href="mailto:<?php echo SITE_EMAIL; ?>"><?php echo SITE_EMAIL; ?></a></p>
                                <small>We respond within 4 business hours</small>
                            </div>
                        </div>
                        
                        <div class="contact-method">
                            <div class="contact-icon">📞</div>
                            <div>
                                <h4>Call Us</h4>
                                <p><a href="tel:<?php echo format_phone(SITE_PHONE); ?>"><?php echo SITE_PHONE; ?></a></p>
                                <small>Monday - Friday, 9 AM - 6 PM EST</small>
                            </div>
                        </div>
                        
                        <div class="contact-method">
                            <div class="contact-icon">🌐</div>
                            <div>
                                <h4>Connect on LinkedIn</h4>
                                <p><a href="<?php echo LINKEDIN_URL; ?>" target="_blank" rel="noopener">Follow our updates</a></p>
                                <small>Weekly AI strategy insights</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card mt-xl">
                        <h3>Prefer to Start with an Assessment?</h3>
                        <p>Not sure what you need? Our free AI Readiness Assessment will help identify the best path forward for your business.</p>
                        <a href="assessment.php" class="btn btn-primary">Take the Free Assessment</a>
                    </div>
                </div>
                
                <div class="contact-form-container">
                    <form id="contact-form" class="card" action="forms/contact-handler.php" method="POST">
                        <h2 class="card-title">Send us a Message</h2>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="first_name">First Name *</label>
                                <input type="text" id="first_name" name="first_name" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="last_name">Last Name *</label>
                                <input type="text" id="last_name" name="last_name" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="company">Company Name</label>
                            <input type="text" id="company" name="company">
                        </div>
                        
                        <div class="form-group">
                            <label for="subject">What can we help you with? *</label>
                            <select id="subject" name="subject" required>
                                <option value="">Select a topic</option>
                                <option value="ai-assessment">AI Readiness Assessment</option>
                                <option value="strategy-consultation">AI Strategy Consultation</option>
                                <option value="implementation-support">Implementation Support</option>
                                <option value="team-training">Team Training & Development</option>
                                <option value="governance-framework">Governance & Compliance</option>
                                <option value="partnership">Partnership Opportunity</option>
                                <option value="speaking">Speaking Engagement</option>
                                <option value="media">Media Inquiry</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Tell us about your situation *</label>
                            <textarea id="message" name="message" rows="5" required placeholder="What's your biggest AI challenge? What are you hoping to achieve? Any specific timeline or budget considerations?"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="timeline">Preferred timeline for follow-up</label>
                            <select id="timeline" name="timeline">
                                <option value="">Select timeline</option>
                                <option value="immediately">This week</option>
                                <option value="soon">Next 2 weeks</option>
                                <option value="flexible">Flexible</option>
                                <option value="research">Just researching for now</option>
                            </select>
                        </div>
                        
                        <!-- Honeypot for spam protection -->
                        <div style="display: none;">
                            <input type="text" name="website" tabindex="-1" autocomplete="off">
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary btn-lg">Send Message</button>
                            <p class="form-disclaimer">
                                We'll respond within 4 business hours. Your information is never shared.
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Preview -->
    <section class="section section-alt">
        <div class="container">
            <div class="text-center mb-xl">
                <h2>Common Questions</h2>
                <p>Quick answers to questions we hear most often</p>
            </div>
            
            <div class="grid-2">
                <div class="card">
                    <h4>How much does an AI consultation cost?</h4>
                    <p>Investment varies based on your company size and needs. Our free AI Readiness Assessment includes transparent pricing for recommended next steps. Most clients see 3x ROI within 12 months.</p>
                </div>
                
                <div class="card">
                    <h4>Do you work with small businesses?</h4>
                    <p>Absolutely! We specialize in companies with 1-500 employees. Our frameworks are specifically adapted to provide enterprise-grade strategy without enterprise complexity or cost.</p>
                </div>
                
                <div class="card">
                    <h4>What if we're not ready for AI implementation?</h4>
                    <p>Perfect! That's exactly why we start with strategy. About 25% of our assessments conclude "wait and focus on data foundation first." We'd rather give you honest advice than sell you something you're not ready for.</p>
                </div>
                
                <div class="card">
                    <h4>How do you ensure results?</h4>
                    <p>Every recommendation is backed by proven enterprise frameworks (TOGAF, COBIT) with specific ROI projections and measurement criteria. We focus on solving real business problems, not implementing AI for AI's sake.</p>
                </div>
            </div>
            
            <div class="text-center mt-xl">
                <p>Have more questions?</p>
                <a href="index.php#faq" class="btn btn-secondary">View All FAQs</a>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>