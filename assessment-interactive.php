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
            </div>
        </div>
    </section>

    <!-- Interactive Assessment -->
    <section class="section assessment-section">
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
                <!-- Step 1: Business Information -->
                <div class="assessment-step active" id="step-business-info" data-step="1">
                    <div class="step-header">
                        <div class="step-icon">👋</div>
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
                            <div class="form-group full-width">
                                <label>Company Size *</label>
                                <div class="radio-grid">
                                    <label class="radio-option">
                                        <input type="radio" name="companySize" value="10-49 employees" required>
                                        <span class="radio-custom"></span>
                                        <span class="radio-label">10-49 employees</span>
                                    </label>
                                    <label class="radio-option">
                                        <input type="radio" name="companySize" value="50-99 employees">
                                        <span class="radio-custom"></span>
                                        <span class="radio-label">50-99 employees</span>
                                    </label>
                                    <label class="radio-option">
                                        <input type="radio" name="companySize" value="100-249 employees">
                                        <span class="radio-custom"></span>
                                        <span class="radio-label">100-249 employees</span>
                                    </label>
                                    <label class="radio-option">
                                        <input type="radio" name="companySize" value="250-500 employees">
                                        <span class="radio-custom"></span>
                                        <span class="radio-label">250-500 employees</span>
                                    </label>
                                    <label class="radio-option">
                                        <input type="radio" name="companySize" value="500+ employees">
                                        <span class="radio-custom"></span>
                                        <span class="radio-label">500+ employees</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Annual Revenue *</label>
                            <div class="radio-grid">
                                <label class="radio-option">
                                    <input type="radio" name="annualRevenue" value="Under $5M" required>
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Under $5M</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="annualRevenue" value="$5M-$10M">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">$5M-$10M</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="annualRevenue" value="$10M-$25M">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">$10M-$25M</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="annualRevenue" value="$25M-$50M">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">$25M-$50M</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="annualRevenue" value="$50M-$100M">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">$50M-$100M</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="annualRevenue" value="$100M+">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">$100M+</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Strategic Alignment -->
                <div class="assessment-step" id="step-strategic" data-step="2">
                    <div class="step-header">
                        <div class="step-icon">🎯</div>
                        <h3>Strategic Alignment</h3>
                        <p>Let's understand how AI fits into your business strategy.</p>
                    </div>
                    
                    <div class="step-content">
                        <!-- Question 1 -->
                        <div class="question-group">
                            <h4>1. What best describes your company's current relationship with AI?</h4>
                            <div class="radio-options-vertical">
                                <label class="radio-option">
                                    <input type="radio" name="q1" value="0" data-points="0">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We haven't seriously considered AI yet</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q1" value="1" data-points="1">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We're exploring AI but haven't taken action</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q1" value="2" data-points="2">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We've tried some AI tools but saw limited results</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q1" value="3" data-points="3">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We have AI pilot projects underway</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q1" value="4" data-points="4">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We have successful AI implementations running</span>
                                </label>
                            </div>
                        </div>

                        <!-- Question 2 -->
                        <div class="question-group">
                            <h4>2. What's your company's biggest business challenge right now?</h4>
                            <div class="radio-options-vertical">
                                <label class="radio-option">
                                    <input type="radio" name="q2" value="0" data-points="0">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Growing revenue and finding new customers</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q2" value="1" data-points="1">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Reducing operational costs and improving efficiency</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q2" value="2" data-points="2">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Making better data-driven decisions</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q2" value="3" data-points="3">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Scaling operations without proportional headcount growth</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q2" value="4" data-points="4">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Staying competitive with larger players in our market</span>
                                </label>
                            </div>
                        </div>

                        <!-- Question 3 -->
                        <div class="question-group">
                            <h4>3. How clearly can you connect AI to solving your business problems?</h4>
                            <div class="radio-options-vertical">
                                <label class="radio-option">
                                    <input type="radio" name="q3" value="0" data-points="0">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Not at all - AI feels like a technology looking for a problem</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q3" value="1" data-points="1">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Somewhat - we have ideas but they're not well-defined</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q3" value="2" data-points="2">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Moderately - we can see 2-3 clear use cases</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q3" value="3" data-points="3">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Very clearly - we have prioritized use cases with estimated ROI</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q3" value="4" data-points="4">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Extremely clearly - we have detailed business cases ready</span>
                                </label>
                            </div>
                        </div>

                        <!-- Question 4 -->
                        <div class="question-group">
                            <h4>4. What's your primary motivation for implementing AI?</h4>
                            <div class="radio-options-vertical">
                                <label class="radio-option">
                                    <input type="radio" name="q4" value="0" data-points="0">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Fear of being left behind by competitors</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q4" value="1" data-points="1">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Pressure from board/investors to 'do something with AI'</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q4" value="2" data-points="2">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Specific operational pain points we want to solve</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q4" value="3" data-points="3">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Clear opportunities to increase revenue or reduce costs</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q4" value="4" data-points="4">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Strategic initiative to transform our business model</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Team & Culture Readiness -->
                <div class="assessment-step" id="step-team" data-step="3">
                    <div class="step-header">
                        <div class="step-icon">👥</div>
                        <h3>Team & Culture Readiness</h3>
                        <p>Understanding your team's readiness for AI adoption.</p>
                    </div>
                    
                    <div class="step-content">
                        <!-- Question 5 -->
                        <div class="question-group">
                            <h4>5. How would you rate your team's current AI knowledge?</h4>
                            <div class="radio-options-vertical">
                                <label class="radio-option">
                                    <input type="radio" name="q5" value="0" data-points="0">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Minimal - mostly learning from news articles and LinkedIn posts</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q5" value="1" data-points="1">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Basic - some team members have taken online courses</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q5" value="2" data-points="2">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Intermediate - we have people who understand AI applications</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q5" value="3" data-points="3">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Advanced - we have team members with hands-on AI experience</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q5" value="4" data-points="4">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Expert - we have dedicated AI talent or consultants</span>
                                </label>
                            </div>
                        </div>

                        <!-- Question 6 -->
                        <div class="question-group">
                            <h4>6. Who would be your AI champion/leader?</h4>
                            <div class="radio-options-vertical">
                                <label class="radio-option">
                                    <input type="radio" name="q6" value="0" data-points="0">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">No clear champion identified yet</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q6" value="1" data-points="1">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">CEO/founder would drive it personally</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q6" value="2" data-points="2">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">CTO or technical leader would own it</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q6" value="3" data-points="3">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Operations leader would manage implementation</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q6" value="4" data-points="4">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We have (or plan to hire) dedicated AI leadership</span>
                                </label>
                            </div>
                        </div>

                        <!-- Question 7 -->
                        <div class="question-group">
                            <h4>7. How well does your company handle technology changes?</h4>
                            <div class="radio-options-vertical">
                                <label class="radio-option">
                                    <input type="radio" name="q7" value="0" data-points="0">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We struggle with any technology changes</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q7" value="1" data-points="1">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We can handle small changes but resist big ones</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q7" value="2" data-points="2">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We're moderately good at adapting to new processes</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q7" value="3" data-points="3">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We embrace change and new technologies readily</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q7" value="4" data-points="4">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We're excellent at change management and adoption</span>
                                </label>
                            </div>
                        </div>

                        <!-- Question 8 -->
                        <div class="question-group">
                            <h4>8. What's your biggest concern about AI implementation?</h4>
                            <div class="radio-options-vertical">
                                <label class="radio-option">
                                    <input type="radio" name="q8" value="0" data-points="0">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Our team won't know how to use it effectively</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q8" value="1" data-points="1">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">It will be too complex for our current capabilities</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q8" value="2" data-points="2">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">The cost will be too high for uncertain returns</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q8" value="3" data-points="3">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">It will disrupt our current operations too much</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q8" value="4" data-points="4">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We'll choose the wrong solution and waste time/money</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 4: Technical Infrastructure -->
                <div class="assessment-step" id="step-technical" data-step="4">
                    <div class="step-header">
                        <div class="step-icon">⚙️</div>
                        <h3>Technical Infrastructure</h3>
                        <p>Evaluating your technology foundation for AI.</p>
                    </div>
                    
                    <div class="step-content">
                        <!-- Question 9 -->
                        <div class="question-group">
                            <h4>9. How would you describe your current data situation?</h4>
                            <div class="radio-options-vertical">
                                <label class="radio-option">
                                    <input type="radio" name="q9" value="0" data-points="0">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Our data is mostly in spreadsheets and disconnected systems</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q9" value="1" data-points="1">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We have databases but data quality is inconsistent</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q9" value="2" data-points="2">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Our data is fairly organized but not integrated</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q9" value="3" data-points="3">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We have good data infrastructure and quality</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q9" value="4" data-points="4">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We have excellent data governance and analytics capabilities</span>
                                </label>
                            </div>
                        </div>

                        <!-- Question 10 -->
                        <div class="question-group">
                            <h4>10. How would you describe your technology stack?</h4>
                            <div class="radio-options-vertical">
                                <label class="radio-option">
                                    <input type="radio" name="q10" value="0" data-points="0">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Mostly off-the-shelf software with minimal integration</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q10" value="1" data-points="1">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Mix of cloud and on-premise solutions, some integration</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q10" value="2" data-points="2">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Primarily cloud-based with good integration between systems</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q10" value="3" data-points="3">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Modern, API-first architecture that supports new integrations</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q10" value="4" data-points="4">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Enterprise-grade architecture designed for scalability</span>
                                </label>
                            </div>
                        </div>

                        <!-- Question 11 -->
                        <div class="question-group">
                            <h4>11. How do you currently make important business decisions?</h4>
                            <div class="radio-options-vertical">
                                <label class="radio-option">
                                    <input type="radio" name="q11" value="0" data-points="0">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Mainly based on experience and intuition</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q11" value="1" data-points="1">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Mix of intuition and basic reports/spreadsheets</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q11" value="2" data-points="2">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Regular reporting with some data analysis</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q11" value="3" data-points="3">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Data-driven decisions with good analytics</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q11" value="4" data-points="4">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Advanced analytics and predictive modeling</span>
                                </label>
                            </div>
                        </div>

                        <!-- Question 12 -->
                        <div class="question-group">
                            <h4>12. How successful are you typically with technology implementations?</h4>
                            <div class="radio-options-vertical">
                                <label class="radio-option">
                                    <input type="radio" name="q12" value="0" data-points="0">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We avoid major tech changes - too risky/complex</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q12" value="1" data-points="1">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We've had mixed results with technology projects</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q12" value="2" data-points="2">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We're generally successful but it takes longer than expected</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q12" value="3" data-points="3">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We're good at planning and executing tech implementations</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q12" value="4" data-points="4">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We excel at technology adoption and change management</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 5: Governance & Risk -->
                <div class="assessment-step" id="step-governance" data-step="5">
                    <div class="step-header">
                        <div class="step-icon">⚖️</div>
                        <h3>Governance & Risk Management</h3>
                        <p>Understanding your approach to risk and compliance.</p>
                    </div>
                    
                    <div class="step-content">
                        <!-- Question 13 -->
                        <div class="question-group">
                            <h4>13. How would you describe your regulatory compliance requirements?</h4>
                            <div class="radio-options-vertical">
                                <label class="radio-option">
                                    <input type="radio" name="q13" value="0" data-points="0">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Minimal regulatory requirements</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q13" value="1" data-points="1">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Some industry standards but not heavily regulated</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q13" value="2" data-points="2">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Moderate compliance requirements (SOX, HIPAA, etc.)</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q13" value="3" data-points="3">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Highly regulated industry with strict compliance needs</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q13" value="4" data-points="4">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Extremely regulated with frequent audits and oversight</span>
                                </label>
                            </div>
                        </div>

                        <!-- Question 14 -->
                        <div class="question-group">
                            <h4>14. How do you currently handle risk management?</h4>
                            <div class="radio-options-vertical">
                                <label class="radio-option">
                                    <input type="radio" name="q14" value="0" data-points="0">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We handle issues as they come up</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q14" value="1" data-points="1">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Basic security measures and backup procedures</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q14" value="2" data-points="2">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Documented IT policies and security protocols</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q14" value="3" data-points="3">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Comprehensive risk management framework</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q14" value="4" data-points="4">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Enterprise-grade governance with regular audits</span>
                                </label>
                            </div>
                        </div>

                        <!-- Question 15 -->
                        <div class="question-group">
                            <h4>15. How do you typically evaluate new technology investments?</h4>
                            <div class="radio-options-vertical">
                                <label class="radio-option">
                                    <input type="radio" name="q15" value="0" data-points="0">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Quick decisions based on immediate needs</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q15" value="1" data-points="1">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Basic cost-benefit analysis before purchasing</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q15" value="2" data-points="2">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Structured evaluation process with multiple stakeholders</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q15" value="3" data-points="3">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Detailed ROI analysis and risk assessment</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q15" value="4" data-points="4">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Enterprise methodology with pilot testing and governance</span>
                                </label>
                            </div>
                        </div>

                        <!-- Question 16 -->
                        <div class="question-group">
                            <h4>16. Have you thought about scaling AI across your organization?</h4>
                            <div class="radio-options-vertical">
                                <label class="radio-option">
                                    <input type="radio" name="q16" value="0" data-points="0">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We haven't thought about scaling yet</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q16" value="1" data-points="1">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We'll figure out scaling when we get there</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q16" value="2" data-points="2">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We have general ideas about expanding to other areas</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q16" value="3" data-points="3">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We have a clear roadmap for scaling across departments</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q16" value="4" data-points="4">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We have enterprise-level scaling strategy and governance plans</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 6: Investment & ROI -->
                <div class="assessment-step" id="step-investment" data-step="6">
                    <div class="step-header">
                        <div class="step-icon">💰</div>
                        <h3>Investment & ROI Expectations</h3>
                        <p>Understanding your investment approach and success criteria.</p>
                    </div>
                    
                    <div class="step-content">
                        <!-- Question 17 -->
                        <div class="question-group">
                            <h4>17. What's your realistic AI budget range for the next 12 months?</h4>
                            <div class="radio-options-vertical">
                                <label class="radio-option">
                                    <input type="radio" name="q17" value="0" data-points="0">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Under $10,000</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q17" value="1" data-points="1">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">$10,000 - $25,000</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q17" value="2" data-points="2">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">$25,000 - $50,000</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q17" value="3" data-points="3">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">$50,000 - $100,000</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q17" value="4" data-points="4">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">$100,000+</span>
                                </label>
                            </div>
                        </div>

                        <!-- Question 18 -->
                        <div class="question-group">
                            <h4>18. What would you consider a successful AI implementation?</h4>
                            <div class="radio-options-vertical">
                                <label class="radio-option">
                                    <input type="radio" name="q18" value="0" data-points="0">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Any measurable improvement would be worth it</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q18" value="1" data-points="1">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">10-20% improvement in key metrics</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q18" value="2" data-points="2">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">25-50% improvement in specific processes</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q18" value="3" data-points="3">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">2x improvement in efficiency or revenue</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q18" value="4" data-points="4">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Complete transformation of how we operate</span>
                                </label>
                            </div>
                        </div>

                        <!-- Question 19 -->
                        <div class="question-group">
                            <h4>19. What's your realistic timeline for seeing AI results?</h4>
                            <div class="radio-options-vertical">
                                <label class="radio-option">
                                    <input type="radio" name="q19" value="0" data-points="0">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Within 1-3 months</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q19" value="1" data-points="1">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Within 6 months</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q19" value="2" data-points="2">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Within 12 months</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q19" value="3" data-points="3">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Within 18-24 months</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q19" value="4" data-points="4">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">We're thinking long-term (2+ years)</span>
                                </label>
                            </div>
                        </div>

                        <!-- Question 20 -->
                        <div class="question-group">
                            <h4>20. What's your biggest fear about AI investment?</h4>
                            <div class="radio-options-vertical">
                                <label class="radio-option">
                                    <input type="radio" name="q20" value="0" data-points="0">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Spending money with no results to show for it</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q20" value="1" data-points="1">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Choosing the wrong technology or approach</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q20" value="2" data-points="2">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">Our competitors will move faster and leave us behind</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q20" value="3" data-points="3">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">It will be too complex for our team to manage</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="q20" value="4" data-points="4">
                                    <span class="radio-custom"></span>
                                    <span class="radio-label">The technology will change before we can implement it</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="assessment-navigation">
                    <button type="button" id="prev-btn" class="btn btn-secondary" style="display: none;">
                        ← Previous
                    </button>
                    <button type="button" id="next-btn" class="btn btn-primary">
                        Next →
                    </button>
                    <button type="button" id="submit-btn" class="btn btn-accent btn-lg" style="display: none;">
                        Get My AI Readiness Score →
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Loading Screen -->
    <div id="loading-screen" class="loading-screen" style="display: none;">
        <div class="loading-content">
            <div class="loading-spinner"></div>
            <h3>Calculating Your AI Readiness Score...</h3>
            <p>We're analyzing your responses and preparing your personalized recommendations.</p>
            <div class="loading-steps">
                <div class="loading-step active">Analyzing strategic alignment...</div>
                <div class="loading-step">Evaluating team readiness...</div>
                <div class="loading-step">Assessing technical infrastructure...</div>
                <div class="loading-step">Calculating final score...</div>
            </div>
        </div>
    </div>

    <!-- Honeypot for spam protection -->
    <div style="display: none;">
        <input type="text" name="website" tabindex="-1" autocomplete="off">
    </div>

<?php include 'includes/footer.php'; ?>