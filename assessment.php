<?php include 'includes/header.php'; ?>

    <!-- Assessment Hero -->
    <section class="hero assessment-hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-headline">Discover Your AI Opportunity Score in 5 Minutes</h1>
                <p class="hero-description">Get a personalized AI readiness assessment with actionable recommendations and a detailed PDF report tailored to your business.</p>
                
                <div class="hero-benefits">
                    <div class="benefit-card">
                        <span class="benefit-icon">⚡</span>
                        <h3 class="benefit-title">5-Minute Assessment</h3>
                        <p class="benefit-description">Quick yet comprehensive evaluation</p>
                    </div>
                    <div class="benefit-card">
                        <span class="benefit-icon">🎯</span>
                        <h3 class="benefit-title">Personalized Score</h3>
                        <p class="benefit-description">AI readiness across 5 key areas</p>
                    </div>
                    <div class="benefit-card">
                        <span class="benefit-icon">📋</span>
                        <h3 class="benefit-title">Detailed PDF Report</h3>
                        <p class="benefit-description">Strategic roadmap and recommendations</p>
                    </div>
                </div>
                
                <div class="assessment-stats">
                    <div class="stat-item">
                        <span class="stat-number">500+</span>
                        <span class="stat-label">Assessments Completed</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">94%</span>
                        <span class="stat-label">Find Clear Next Steps</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">3x</span>
                        <span class="stat-label">Faster Implementation</span>
                    </div>
                </div>
                
                <div class="hero-cta" style="margin-top: 2rem; text-align: center;">
                    <a href="assessment-interactive.php" class="btn btn-accent btn-lg">
                        Start Your AI Assessment Now →
                    </a>
                    <p style="margin-top: 1rem; color: rgba(255,255,255,0.8);">Takes just 5 minutes • Instant personalized results</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive Assessment -->
    <section class="section">
        <div class="container">
            <!-- Assessment Progress -->
            <div class="assessment-progress-container">
                <div class="progress-header">
                    <h2>Your AI Readiness Assessment</h2>
                    <div class="progress-info">
                        <span class="step-counter">Step <span id="current-step">1</span> of <span id="total-steps">6</span></span>
                        <span class="time-estimate">~<span id="time-remaining">5</span> minutes remaining</span>
                    </div>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" id="progress-fill"></div>
                </div>
            </div>

            <!-- Assessment Application Container -->
            <div id="assessment-app" class="assessment-app">
                <!-- Business Info Step -->
                <div class="assessment-step active" id="step-business-info" data-step="1">
                    <div class="step-header">
                        <h3>Let's Start With Your Business Information</h3>
                        <p>This helps us personalize your assessment and recommendations.</p>
                    </div>
                    
                    <div class="step-content">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="user-name">Full Name *</label>
                                <input type="text" id="user-name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="user-email">Email Address *</label>
                                <input type="email" id="user-email" name="email" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="company-name">Company Name *</label>
                                <input type="text" id="company-name" name="company" required>
                            </div>
                            <div class="form-group">
                                <label for="job-title">Your Job Title *</label>
                                <input type="text" id="job-title" name="jobTitle" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="user-phone">Phone Number</label>
                                <input type="tel" id="user-phone" name="phone">
                            </div>
                            <div class="form-group">
                                <label for="industry">Industry *</label>
                                <input type="text" id="industry" name="industry" placeholder="e.g., Healthcare, Manufacturing, Professional Services" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="company-size">Company Size *</label>
                                <div class="radio-group">
                                    <label class="radio-option">
                                        <input type="radio" name="companySize" value="10-49 employees" required>
                                        <span class="radio-label">10-49 employees</span>
                                    </label>
                                    <label class="radio-option">
                                        <input type="radio" name="companySize" value="50-99 employees">
                                        <span class="radio-label">50-99 employees</span>
                                    </label>
                                    <label class="radio-option">
                                        <input type="radio" name="companySize" value="100-249 employees">
                                        <span class="radio-label">100-249 employees</span>
                                    </label>
                                    <label class="radio-option">
                                        <input type="radio" name="companySize" value="250-500 employees">
                                        <span class="radio-label">250-500 employees</span>
                                    </label>
                                    <label class="radio-option">
                                        <input type="radio" name="companySize" value="500+ employees">
                                        <span class="radio-label">500+ employees</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="annual-revenue">Annual Revenue *</label>
                            <div class="radio-group">
                                <label class="radio-option">
                                    <input type="radio" name="annualRevenue" value="Under $5M" required>
                                    <span class="radio-label">Under $5M</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="annualRevenue" value="$5M-$10M">
                                    <span class="radio-label">$5M-$10M</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="annualRevenue" value="$10M-$25M">
                                    <span class="radio-label">$10M-$25M</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="annualRevenue" value="$25M-$50M">
                                    <span class="radio-label">$25M-$50M</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="annualRevenue" value="$50M-$100M">
                                    <span class="radio-label">$50M-$100M</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="annualRevenue" value="$100M+">
                                    <span class="radio-label">$100M+</span>
                                    </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="assessment-form-container">
                    <form id="assessment-form" class="card" action="forms/assessment-handler.php" method="POST">
                        <h2 class="card-title">Start Your Assessment</h2>
                        
                        <!-- Company Information -->
                        <div class="form-section">
                            <h3>Company Information</h3>
                            
                            <div class="form-group">
                                <label for="company_name">Company Name *</label>
                                <input type="text" id="company_name" name="company_name" required>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="industry">Industry *</label>
                                    <select id="industry" name="industry" required>
                                        <option value="">Select Industry</option>
                                        <option value="technology">Technology</option>
                                        <option value="healthcare">Healthcare</option>
                                        <option value="finance">Financial Services</option>
                                        <option value="retail">Retail/E-commerce</option>
                                        <option value="manufacturing">Manufacturing</option>
                                        <option value="professional-services">Professional Services</option>
                                        <option value="education">Education</option>
                                        <option value="real-estate">Real Estate</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="company_size">Company Size *</label>
                                    <select id="company_size" name="company_size" required>
                                        <option value="">Select Size</option>
                                        <option value="1-10">1-10 employees</option>
                                        <option value="11-50">11-50 employees</option>
                                        <option value="51-200">51-200 employees</option>
                                        <option value="201-500">201-500 employees</option>
                                        <option value="500+">500+ employees</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="revenue_range">Annual Revenue Range</label>
                                <select id="revenue_range" name="revenue_range">
                                    <option value="">Select Range</option>
                                    <option value="under-1m">Under $1M</option>
                                    <option value="1m-5m">$1M - $5M</option>
                                    <option value="5m-25m">$5M - $25M</option>
                                    <option value="25m-50m">$25M - $50M</option>
                                    <option value="over-50m">Over $50M</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Contact Information -->
                        <div class="form-section">
                            <h3>Your Information</h3>
                            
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
                                <label for="job_title">Job Title *</label>
                                <input type="text" id="job_title" name="job_title" required>
                            </div>
                        </div>
                        
                        <!-- AI Experience -->
                        <div class="form-section">
                            <h3>Current AI Experience</h3>
                            
                            <div class="form-group">
                                <label for="ai_experience">How would you describe your company's current AI experience?</label>
                                <select id="ai_experience" name="ai_experience">
                                    <option value="">Select Experience Level</option>
                                    <option value="no-experience">No AI experience - just starting to explore</option>
                                    <option value="research-phase">Research phase - learning about AI possibilities</option>
                                    <option value="pilot-planning">Planning our first AI pilot project</option>
                                    <option value="pilot-running">Currently running AI pilot(s)</option>
                                    <option value="limited-production">Limited AI in production</option>
                                    <option value="multiple-solutions">Multiple AI solutions in use</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="biggest_challenge">What's your biggest challenge with AI implementation?</label>
                                <select id="biggest_challenge" name="biggest_challenge">
                                    <option value="">Select Challenge</option>
                                    <option value="dont-know-where-start">Don't know where to start</option>
                                    <option value="no-clear-use-case">No clear business use case</option>
                                    <option value="lack-technical-expertise">Lack of technical expertise</option>
                                    <option value="data-quality-issues">Data quality/availability issues</option>
                                    <option value="budget-constraints">Budget constraints</option>
                                    <option value="team-resistance">Team resistance to change</option>
                                    <option value="choosing-right-tools">Choosing the right tools/vendors</option>
                                    <option value="integration-challenges">Integration with existing systems</option>
                                    <option value="measuring-roi">Measuring ROI/success</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="primary_goal">What's your primary goal for AI implementation?</label>
                                <textarea id="primary_goal" name="primary_goal" rows="3" placeholder="e.g., Improve customer service efficiency, automate data entry, enhance decision making..."></textarea>
                            </div>
                        </div>
                        
                        <!-- Business Priority -->
                        <div class="form-section">
                            <h3>Business Priorities</h3>
                            
                            <div class="form-group">
                                <label for="timeline">What's your timeline for implementing AI solutions?</label>
                                <select id="timeline" name="timeline">
                                    <option value="">Select Timeline</option>
                                    <option value="immediately">Immediately (within 1-3 months)</option>
                                    <option value="short-term">Short term (3-6 months)</option>
                                    <option value="medium-term">Medium term (6-12 months)</option>
                                    <option value="long-term">Long term (1+ years)</option>
                                    <option value="exploring">Just exploring options</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="budget_range">What's your estimated budget range for AI initiatives?</label>
                                <select id="budget_range" name="budget_range">
                                    <option value="">Select Budget Range</option>
                                    <option value="under-25k">Under $25K</option>
                                    <option value="25k-100k">$25K - $100K</option>
                                    <option value="100k-250k">$100K - $250K</option>
                                    <option value="250k-500k">$250K - $500K</option>
                                    <option value="over-500k">Over $500K</option>
                                    <option value="not-determined">Not yet determined</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Honeypot for spam protection -->
                        <div style="display: none;">
                            <input type="text" name="website" tabindex="-1" autocomplete="off">
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary btn-lg">Get My AI Readiness Assessment →</button>
                            <p class="form-disclaimer">
                                By submitting this assessment, you agree to receive communication about your results and AI strategy insights. We never share your information.
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Trust Signals -->
    <section class="section section-alt">
        <div class="container">
            <div class="text-center">
                <h2>Trusted by Growing Businesses Worldwide</h2>
                <p class="mb-lg">Join companies that have successfully implemented AI with strategic frameworks</p>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <span class="stat-number">500+</span>
                        <p class="stat-label">assessments completed</p>
                    </div>
                    <div class="stat-card">
                        <span class="stat-number">94%</span>
                        <p class="stat-label">find clear next steps</p>
                    </div>
                    <div class="stat-card">
                        <span class="stat-number">4.9/5</span>
                        <p class="stat-label">average rating</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>