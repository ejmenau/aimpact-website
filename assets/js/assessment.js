// AI Readiness Assessment Interactive Application

class AIReadinessAssessment {
    constructor() {
        this.currentStep = 1;
        this.totalSteps = 6;
        this.responses = {};
        this.userInfo = {};
        this.timeStarted = new Date();
        this.timePerStep = [90, 60, 60, 60, 60, 45]; // seconds per step
        
        this.init();
    }
    
    init() {
        this.bindEvents();
        this.loadSavedData();
        this.updateProgress();
        this.startTimeTracking();
    }
    
    bindEvents() {
        // Navigation buttons
        document.getElementById('next-btn').addEventListener('click', () => this.nextStep());
        document.getElementById('prev-btn').addEventListener('click', () => this.prevStep());
        document.getElementById('submit-btn').addEventListener('click', () => this.submitAssessment());
        
        // Auto-save on input change
        document.addEventListener('change', (e) => {
            if (e.target.matches('input, select, textarea')) {
                this.saveData();
                this.validateCurrentStep();
            }
        });
        
        // Radio button styling
        document.addEventListener('change', (e) => {
            if (e.target.type === 'radio') {
                this.updateRadioStyles(e.target);
            }
        });
        
        // Prevent accidental page leave
        window.addEventListener('beforeunload', (e) => {
            if (this.currentStep > 1 && !this.isCompleted) {
                e.preventDefault();
                e.returnValue = 'Your assessment progress will be lost. Are you sure you want to leave?';
            }
        });
    }
    
    nextStep() {
        if (!this.validateCurrentStep()) {
            this.showStepError('Please complete all required fields before continuing.');
            return;
        }
        
        this.saveData();
        
        if (this.currentStep < this.totalSteps) {
            this.currentStep++;
            this.showStep(this.currentStep);
            this.updateProgress();
            this.updateTimeEstimate();
        }
    }
    
    prevStep() {
        if (this.currentStep > 1) {
            this.currentStep--;
            this.showStep(this.currentStep);
            this.updateProgress();
            this.updateTimeEstimate();
        }
    }
    
    showStep(stepNumber) {
        // Hide all steps
        document.querySelectorAll('.assessment-step').forEach(step => {
            step.classList.remove('active');
        });
        
        // Show current step
        const currentStepEl = document.querySelector(`[data-step="${stepNumber}"]`);
        if (currentStepEl) {
            currentStepEl.classList.add('active');
            // Smooth scroll to top of step
            currentStepEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        
        // Update navigation buttons
        this.updateNavigation();
        
        // Track step view
        this.trackStepView(stepNumber);
    }
    
    updateNavigation() {
        const prevBtn = document.getElementById('prev-btn');
        const nextBtn = document.getElementById('next-btn');
        const submitBtn = document.getElementById('submit-btn');
        
        // Show/hide prev button
        prevBtn.style.display = this.currentStep > 1 ? 'block' : 'none';
        
        // Show appropriate forward button
        if (this.currentStep === this.totalSteps) {
            nextBtn.style.display = 'none';
            submitBtn.style.display = 'block';
        } else {
            nextBtn.style.display = 'block';
            submitBtn.style.display = 'none';
        }
    }
    
    updateProgress() {
        const progress = (this.currentStep / this.totalSteps) * 100;
        
        document.getElementById('current-step').textContent = this.currentStep;
        document.getElementById('total-steps').textContent = this.totalSteps;
        document.getElementById('progress-fill').style.width = `${progress}%`;
        
        // Add animation
        const progressFill = document.getElementById('progress-fill');
        progressFill.style.transition = 'width 0.5s ease-in-out';
    }
    
    updateTimeEstimate() {
        const remainingSteps = this.totalSteps - this.currentStep;
        const estimatedMinutes = this.timePerStep.slice(this.currentStep).reduce((sum, time) => sum + time, 0) / 60;
        
        document.getElementById('time-remaining').textContent = Math.ceil(estimatedMinutes);
    }
    
    validateCurrentStep() {
        const currentStepEl = document.querySelector(`[data-step="${this.currentStep}"]`);
        const requiredInputs = currentStepEl.querySelectorAll('input[required], select[required]');
        let isValid = true;
        
        requiredInputs.forEach(input => {
            if (input.type === 'radio') {
                const radioGroup = currentStepEl.querySelectorAll(`input[name="${input.name}"]`);
                const isGroupChecked = Array.from(radioGroup).some(radio => radio.checked);
                if (!isGroupChecked) {
                    this.markFieldInvalid(input);
                    isValid = false;
                } else {
                    this.markFieldValid(input);
                }
            } else {
                if (!input.value.trim()) {
                    this.markFieldInvalid(input);
                    isValid = false;
                } else {
                    this.markFieldValid(input);
                }
            }
        });
        
        return isValid;
    }
    
    markFieldInvalid(field) {
        if (field.type === 'radio') {
            const container = field.closest('.radio-grid, .radio-options-vertical');
            container.classList.add('field-invalid');
        } else {
            field.classList.add('field-invalid');
        }
    }
    
    markFieldValid(field) {
        if (field.type === 'radio') {
            const container = field.closest('.radio-grid, .radio-options-vertical');
            container.classList.remove('field-invalid');
        } else {
            field.classList.remove('field-invalid');
        }
    }
    
    showStepError(message) {
        // Remove existing errors
        const existingError = document.querySelector('.step-error');
        if (existingError) {
            existingError.remove();
        }
        
        // Create new error
        const errorDiv = document.createElement('div');
        errorDiv.className = 'step-error';
        errorDiv.textContent = message;
        
        const currentStepEl = document.querySelector(`[data-step="${this.currentStep}"]`);
        currentStepEl.querySelector('.step-header').appendChild(errorDiv);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            errorDiv.remove();
        }, 5000);
    }
    
    updateRadioStyles(radio) {
        // Remove selection from other options in the same group
        const radioGroup = document.querySelectorAll(`input[name="${radio.name}"]`);
        radioGroup.forEach(r => {
            r.closest('.radio-option').classList.remove('selected');
        });
        
        // Add selection to current option
        radio.closest('.radio-option').classList.add('selected');
    }
    
    saveData() {
        // Collect all form data
        const formData = new FormData();
        const allInputs = document.querySelectorAll('input, select, textarea');
        
        allInputs.forEach(input => {
            if (input.type === 'radio' && !input.checked) return;
            if (input.name && input.value) {
                formData.append(input.name, input.value);
                
                // Store in local object for easy access
                if (input.name.startsWith('q')) {
                    this.responses[input.name] = {
                        value: parseInt(input.value),
                        points: parseInt(input.dataset.points || input.value),
                        text: input.closest('.radio-option')?.querySelector('.radio-label')?.textContent || input.value
                    };
                } else {
                    this.userInfo[input.name] = input.value;
                }
            }
        });
        
        // Save to localStorage
        localStorage.setItem('aiAssessmentData', JSON.stringify({
            userInfo: this.userInfo,
            responses: this.responses,
            currentStep: this.currentStep,
            timeStarted: this.timeStarted
        }));
    }
    
    loadSavedData() {
        const saved = localStorage.getItem('aiAssessmentData');
        if (saved) {
            try {
                const data = JSON.parse(saved);
                this.userInfo = data.userInfo || {};
                this.responses = data.responses || {};
                this.timeStarted = new Date(data.timeStarted) || new Date();
                
                // Restore form values
                Object.entries(this.userInfo).forEach(([name, value]) => {
                    const input = document.querySelector(`[name="${name}"]`);
                    if (input) {
                        input.value = value;
                    }
                });
                
                Object.entries(this.responses).forEach(([name, data]) => {
                    const radio = document.querySelector(`[name="${name}"][value="${data.value}"]`);
                    if (radio) {
                        radio.checked = true;
                        this.updateRadioStyles(radio);
                    }
                });
                
                // If user was in middle of assessment, ask if they want to continue
                if (data.currentStep > 1) {
                    const shouldContinue = confirm('Would you like to continue from where you left off?');
                    if (shouldContinue) {
                        this.currentStep = data.currentStep;
                        this.showStep(this.currentStep);
                    }
                }
                
            } catch (e) {
                console.error('Error loading saved assessment data:', e);
            }
        }
    }
    
    async submitAssessment() {
        if (!this.validateCurrentStep()) {
            this.showStepError('Please complete all required fields before submitting.');
            return;
        }
        
        this.saveData();
        
        // Show loading screen
        this.showLoadingScreen();
        
        try {
            // Calculate scores
            const results = this.calculateResults();
            
            // Submit to server
            const submission = await this.submitToServer(results);
            
            if (submission.success) {
                // Clear saved data
                localStorage.removeItem('aiAssessmentData');
                this.isCompleted = true;
                
                // Redirect to results
                window.location.href = `assessment-results.php?token=${submission.token}`;
            } else {
                throw new Error(submission.message || 'Submission failed');
            }
            
        } catch (error) {
            console.error('Assessment submission error:', error);
            this.hideLoadingScreen();
            alert('There was an error submitting your assessment. Please try again or contact support.');
        }
    }
    
    calculateResults() {
        // Calculate total score
        const totalPoints = Object.values(this.responses).reduce((sum, response) => {
            return sum + (response.points || 0);
        }, 0);
        
        const score = Math.round((totalPoints / 80) * 100); // 20 questions × 4 max points = 80
        
        // Determine readiness level
        let readinessLevel, category;
        if (score <= 25) {
            readinessLevel = "Foundation Building";
            category = "foundation";
        } else if (score <= 50) {
            readinessLevel = "Early Stage Ready";
            category = "early_stage";
        } else if (score <= 75) {
            readinessLevel = "Implementation Ready";
            category = "implementation";
        } else {
            readinessLevel = "Advanced/Scaling Ready";
            category = "advanced";
        }
        
        // Calculate section scores
        const sectionScores = this.calculateSectionScores();
        
        // Determine priority level for lead qualification
        const priority = this.calculatePriorityLevel(score);
        
        // Get recommended service
        const recommendedService = this.getRecommendedService(score);
        
        return {
            score,
            readinessLevel,
            category,
            sectionScores,
            priority,
            recommendedService,
            userInfo: this.userInfo,
            responses: this.responses,
            completedAt: new Date().toISOString(),
            timeTaken: Math.round((new Date() - this.timeStarted) / 1000 / 60) // minutes
        };
    }
    
    calculateSectionScores() {
        return {
            strategic: this.calculateSectionScore(['q1', 'q2', 'q3', 'q4']),
            team: this.calculateSectionScore(['q5', 'q6', 'q7', 'q8']),
            technical: this.calculateSectionScore(['q9', 'q10', 'q11', 'q12']),
            governance: this.calculateSectionScore(['q13', 'q14', 'q15', 'q16']),
            investment: this.calculateSectionScore(['q17', 'q18', 'q19', 'q20'])
        };
    }
    
    calculateSectionScore(questionKeys) {
        const sectionTotal = questionKeys.reduce((sum, key) => {
            return sum + (this.responses[key]?.points || 0);
        }, 0);
        return Math.round((sectionTotal / (questionKeys.length * 4)) * 100);
    }
    
    calculatePriorityLevel(score) {
        let priority = "Medium";
        
        // High Priority Indicators
        if (score >= 51) priority = "High";
        if (this.responses.q17?.value >= 3) priority = "High"; // Budget $50k+
        if (this.responses.q4?.value >= 3) priority = "High";  // Clear ROI motivation
        
        // Low Priority Indicators  
        if (score <= 25 && this.responses.q17?.value <= 1) priority = "Low";
        if (this.responses.q19?.value === 0) priority = "Low"; // Unrealistic timeline
        
        return priority;
    }
    
    getRecommendedService(score) {
        if (score <= 25) return "Foundation Assessment & Strategy Session";
        if (score <= 50) return "AI Strategy & Roadmap Development";
        if (score <= 75) return "AI Pilot Implementation Planning";
        return "Enterprise AI Governance Consultation";
    }
    
    async submitToServer(results) {
        const response = await fetch('forms/assessment-interactive-handler.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(results)
        });
        
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        
        return await response.json();
    }
    
    showLoadingScreen() {
        const loadingScreen = document.getElementById('loading-screen');
        loadingScreen.style.display = 'flex';
        
        // Animate loading steps
        const steps = loadingScreen.querySelectorAll('.loading-step');
        let currentLoadingStep = 0;
        
        const animateSteps = () => {
            if (currentLoadingStep < steps.length) {
                // Remove active from previous steps
                steps.forEach(step => step.classList.remove('active'));
                // Add active to current step
                steps[currentLoadingStep].classList.add('active');
                currentLoadingStep++;
                
                setTimeout(animateSteps, 800);
            }
        };
        
        setTimeout(animateSteps, 500);
    }
    
    hideLoadingScreen() {
        const loadingScreen = document.getElementById('loading-screen');
        loadingScreen.style.display = 'none';
    }
    
    startTimeTracking() {
        // Track time spent on each step
        this.stepTimes = {};
        this.stepStartTime = new Date();
    }
    
    trackStepView(stepNumber) {
        // Record time spent on previous step
        if (this.stepStartTime && this.currentStep > 1) {
            const timeSpent = new Date() - this.stepStartTime;
            this.stepTimes[`step_${this.currentStep - 1}`] = Math.round(timeSpent / 1000);
        }
        
        this.stepStartTime = new Date();
        
        // Track step view in analytics
        if (typeof gtag !== 'undefined') {
            gtag('event', 'assessment_step_view', {
                'event_category': 'Assessment',
                'event_label': `Step ${stepNumber}`,
                'value': stepNumber
            });
        }
    }
}

// Initialize assessment when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Only initialize if we're on the assessment page
    if (document.getElementById('assessment-app')) {
        window.aiAssessment = new AIReadinessAssessment();
    }
});

// Export for use in other scripts
window.AIReadinessAssessment = AIReadinessAssessment;