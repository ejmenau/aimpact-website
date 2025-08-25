<?php include 'includes/header.php'; ?>

    <!-- Lead Magnet Hero -->
    <section class="hero lead-magnet-hero">
        <div class="container">
            <div class="lead-magnet-content">
                <div class="content-preview">
                    <div class="guide-badge">FREE STRATEGIC GUIDE</div>
                    <h1 class="guide-title">5 AI Mistakes Costing SMBs $100K+</h1>
                    <p class="guide-subtitle">The Strategic Guide to Avoiding Costly AI Implementation Failures</p>
                    <p class="guide-description">How growing businesses can implement AI with Fortune 500 success rates by avoiding these critical mistakes</p>
                    
                    <div class="guide-stats">
                        <div class="stat-highlight">
                            <span class="stat-number">87%</span>
                            <span class="stat-text">of AI pilots fail to scale</span>
                        </div>
                        <div class="stat-highlight">
                            <span class="stat-number">$165K</span>
                            <span class="stat-text">average cost of failed AI project</span>
                        </div>
                        <div class="stat-highlight">
                            <span class="stat-number">5x</span>
                            <span class="stat-text">higher success rate with proper framework</span>
                        </div>
                    </div>
                </div>
                
                <div class="lead-form-container">
                    <div class="lead-form-card">
                        <h2>Get Instant Access</h2>
                        <p>Download the complete guide and avoid costly mistakes that have cost SMBs millions.</p>
                        
                        <form id="lead-magnet-form" class="lead-form" action="forms/lead-magnet-handler.php" method="POST">
                            <input type="hidden" name="resource" value="ai-mistakes">
                            
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input type="text" id="name" name="name" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Business Email *</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="company">Company Name *</label>
                                <input type="text" id="company" name="company" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="job_title">Your Role *</label>
                                <select id="job_title" name="job_title" required>
                                    <option value="">Select your role</option>
                                    <option value="CEO/Founder">CEO/Founder</option>
                                    <option value="CTO/Technology Leader">CTO/Technology Leader</option>
                                    <option value="Operations Manager">Operations Manager</option>
                                    <option value="Business Development">Business Development</option>
                                    <option value="Strategy/Consulting">Strategy/Consulting</option>
                                    <option value="Other Executive">Other Executive</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="company_size">Company Size</label>
                                <select id="company_size" name="company_size">
                                    <option value="">Select size</option>
                                    <option value="1-10 employees">1-10 employees</option>
                                    <option value="11-50 employees">11-50 employees</option>
                                    <option value="51-200 employees">51-200 employees</option>
                                    <option value="201-500 employees">201-500 employees</option>
                                    <option value="500+ employees">500+ employees</option>
                                </select>
                            </div>
                            
                            <!-- Honeypot for spam protection -->
                            <div style="display: none;">
                                <input type="text" name="website" tabindex="-1" autocomplete="off">
                            </div>
                            
                            <button type="submit" class="btn btn-accent btn-lg">
                                Get Free Guide Now →
                            </button>
                            
                            <p class="form-disclaimer">
                                We'll email you the guide link. No spam, ever. Unsubscribe with one click.
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Preview Section -->
    <section class="section content-preview-section">
        <div class="container">
            <div class="content-preview-header text-center">
                <h2>What You'll Learn</h2>
                <p>Inside this comprehensive guide, you'll discover the exact mistakes that are costing SMBs between $75K-$300K per failed AI project</p>
            </div>
            
            <div class="preview-grid">
                <div class="preview-card">
                    <div class="preview-number">1</div>
                    <h3>Starting with Technology Instead of Business Strategy</h3>
                    <p class="preview-snippet">"We need AI" becomes the starting point instead of "We need to solve [specific business problem]." Companies choose AI solutions based on vendor demos...</p>
                    <div class="cost-highlight">
                        <span class="cost-label">Hidden costs:</span>
                        <span class="cost-amount">$50K-$150K in wrong solutions + market share loss</span>
                    </div>
                </div>
                
                <div class="preview-card">
                    <div class="preview-number">2</div>
                    <h3>Ignoring Data Foundation Requirements</h3>
                    <p class="preview-snippet">Rushing into AI without ensuring data quality, accessibility, and governance. A 75-employee firm spent $89,000 on a model that was wrong 60% of the time...</p>
                    <div class="cost-highlight">
                        <span class="cost-label">Hidden costs:</span>
                        <span class="cost-amount">$30K-$120K in model failures + cleanup projects</span>
                    </div>
                </div>
                
                <div class="preview-card">
                    <div class="preview-number">3</div>
                    <h3>Choosing One-Size-Fits-All Solutions</h3>
                    <p class="preview-snippet">Selecting AI based on what works for other companies rather than your specific requirements. An e-commerce company lost $33K in customers...</p>
                    <div class="cost-highlight">
                        <span class="cost-label">Hidden costs:</span>
                        <span class="cost-amount">$40K-$200K in replacements + lost customers</span>
                    </div>
                </div>
                
                <div class="preview-card">
                    <div class="preview-number">4</div>
                    <h3>Underestimating Change Management</h3>
                    <p class="preview-snippet">A distribution company's $95K AI system was ignored by staff 70% of the time. Technical success means nothing without user adoption...</p>
                    <div class="cost-highlight">
                        <span class="cost-label">Hidden costs:</span>
                        <span class="cost-amount">40-70% of AI value lost + team resistance</span>
                    </div>
                </div>
                
                <div class="preview-card">
                    <div class="preview-number">5</div>
                    <h3>Lack of Governance and Scaling Framework</h3>
                    <p class="preview-snippet">Implementing AI as isolated experiments without scaling plans. A financial services firm ended up with 4 AI systems that couldn't communicate...</p>
                    <div class="cost-highlight">
                        <span class="cost-label">Hidden costs:</span>
                        <span class="cost-amount">$50K-$500K in integration + compliance issues</span>
                    </div>
                </div>
                
                <div class="bonus-preview-card">
                    <div class="bonus-badge">BONUS</div>
                    <h3>The Enterprise Solution for SMBs</h3>
                    <p class="preview-snippet">How to adapt Fortune 500 frameworks (TOGAF, COBIT, Microsoft AI Readiness) for growing businesses and achieve 89% success rates...</p>
                    <div class="value-highlight">
                        <span class="value-label">ROI Impact:</span>
                        <span class="value-amount">3:1 to 10:1 return on prevention investment</span>
                    </div>
                </div>
            </div>
            
            <div class="cta-section-preview">
                <h3>Plus: Ready-to-Use Implementation Framework</h3>
                <div class="framework-preview">
                    <div class="framework-phase">
                        <strong>Phase 1:</strong> Strategic Foundation (Months 1-2)
                    </div>
                    <div class="framework-phase">
                        <strong>Phase 2:</strong> Foundation Building (Months 3-4)
                    </div>
                    <div class="framework-phase">
                        <strong>Phase 3:</strong> Strategic Implementation (Months 5-6)
                    </div>
                </div>
                <p><strong>Including:</strong> 25-point prevention checklist, cost-benefit calculator, and vendor evaluation framework</p>
            </div>
        </div>
    </section>

    <!-- Social Proof Section -->
    <section class="section section-alt social-proof-section">
        <div class="container">
            <div class="text-center">
                <h2>Trusted by Growing Businesses Worldwide</h2>
                <p class="mb-lg">Join 500+ companies that have downloaded our strategic guides</p>
                
                <div class="testimonial-grid">
                    <div class="testimonial-card">
                        <blockquote>"This guide saved us from making a $150K mistake. The data foundation section alone was worth the read."</blockquote>
                        <cite>— Sarah Chen, COO, Manufacturing Company</cite>
                    </div>
                    
                    <div class="testimonial-card">
                        <blockquote>"Finally, someone who explains AI strategy in business terms instead of technical jargon. Actionable and practical."</blockquote>
                        <cite>— Mike Rodriguez, CEO, Professional Services</cite>
                    </div>
                    
                    <div class="testimonial-card">
                        <blockquote>"The framework helped us go from confused about AI to having a clear 6-month implementation plan."</blockquote>
                        <cite>— Jennifer Liu, VP Operations, E-commerce</cite>
                    </div>
                </div>
                
                <div class="stats-row">
                    <div class="stat-item">
                        <span class="stat-number">500+</span>
                        <span class="stat-label">Downloads</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">4.9/5</span>
                        <span class="stat-label">Average Rating</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">87%</span>
                        <span class="stat-label">Implement Within 6 Months</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Urgency Section -->
    <section class="section urgency-section">
        <div class="container">
            <div class="urgency-card">
                <h2>The Cost of Waiting</h2>
                <p>Every month you delay AI strategy planning, competitors gain ground and mistakes become more expensive.</p>
                
                <div class="urgency-stats">
                    <div class="urgency-stat">
                        <span class="urgency-icon">📈</span>
                        <div>
                            <strong>Market Pressure Increasing</strong>
                            <p>73% of SMBs plan AI implementation within 12 months</p>
                        </div>
                    </div>
                    <div class="urgency-stat">
                        <span class="urgency-icon">⚖️</span>
                        <div>
                            <strong>Regulations Tightening</strong>
                            <p>EU AI Act active 2024, US federal regulations coming 2025-2027</p>
                        </div>
                    </div>
                    <div class="urgency-stat">
                        <span class="urgency-icon">💰</span>
                        <div>
                            <strong>Costs Escalating</strong>
                            <p>Late adopters pay 2-3x more for AI talent and implementation</p>
                        </div>
                    </div>
                </div>
                
                <div class="final-cta">
                    <a href="#lead-magnet-form" class="btn btn-accent btn-lg">
                        Get Your Free Guide Now
                    </a>
                    <p>Start your AI journey with proven frameworks, not expensive experiments.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Trust Signals Footer -->
    <section class="section">
        <div class="container">
            <div class="trust-signals">
                <div class="trust-signal">
                    <div class="trust-icon">🏆</div>
                    <h4>Enterprise Frameworks</h4>
                    <p>Based on TOGAF, COBIT, and Microsoft AI methodologies</p>
                </div>
                <div class="trust-signal">
                    <div class="trust-icon">📊</div>
                    <h4>Research-Backed</h4>
                    <p>Data from MIT, BCG, and 200+ SMB implementations</p>
                </div>
                <div class="trust-signal">
                    <div class="trust-icon">🎯</div>
                    <h4>SMB-Focused</h4>
                    <p>Specifically adapted for companies with 1-500 employees</p>
                </div>
                <div class="trust-signal">
                    <div class="trust-icon">🚀</div>
                    <h4>Immediately Actionable</h4>
                    <p>Ready-to-use checklists, frameworks, and implementation guides</p>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Smooth scroll to form
        document.querySelectorAll('a[href="#lead-magnet-form"]').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                document.getElementById('lead-magnet-form').scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                
                // Focus on first input
                setTimeout(() => {
                    document.getElementById('name').focus();
                }, 500);
            });
        });
        
        // Track page view
        if (typeof gtag !== 'undefined') {
            gtag('event', 'lead_magnet_view', {
                'event_category': 'Lead Magnet',
                'event_label': 'AI Mistakes Guide',
                'value': 1
            });
        }
    </script>

<?php include 'includes/footer.php'; ?>