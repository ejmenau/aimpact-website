<?php 
include 'includes/header.php';

// Get token from URL
$token = $_GET['token'] ?? '';

if (empty($token)) {
    // Redirect to assessment if no token
    header('Location: assessment-interactive.php');
    exit;
}

// Load results from JSON file
$resultsFile = "data/results/assessment-{$token}.json";

if (!file_exists($resultsFile)) {
    // Invalid token or results not found
    echo "<div class='container'><div class='card text-center' style='margin-top: 3rem;'>";
    echo "<h2>Results Not Found</h2>";
    echo "<p>The assessment results you're looking for could not be found. This might be because:</p>";
    echo "<ul style='text-align: left; max-width: 400px; margin: 0 auto;'>";
    echo "<li>The results link has expired</li>";
    echo "<li>The token is invalid</li>";
    echo "<li>The results haven't been processed yet</li>";
    echo "</ul>";
    echo "<p><a href='assessment-interactive.php' class='btn btn-primary'>Take New Assessment</a></p>";
    echo "</div></div>";
    include 'includes/footer.php';
    exit;
}

$results = json_decode(file_get_contents($resultsFile), true);
$userInfo = $results['userInfo'];
$score = $results['score'];
$readinessLevel = $results['readinessLevel'];
$category = $results['category'];
$sectionScores = $results['sectionScores'];
$recommendedService = $results['recommendedService'];
?>

    <!-- Results Hero -->
    <section class="hero results-hero">
        <div class="container">
            <div class="results-hero-content">
                <div class="results-celebration">
                    <div class="celebration-icon">🎉</div>
                    <h1>Your AI Readiness Assessment Results</h1>
                    <p class="results-subtitle">Personalized insights for <strong><?php echo htmlspecialchars($userInfo['company']); ?></strong></p>
                </div>
                
                <div class="score-display-hero">
                    <div class="score-circle">
                        <svg width="200" height="200" viewBox="0 0 200 200">
                            <circle cx="100" cy="100" r="90" fill="none" stroke="#f3f4f6" stroke-width="12"/>
                            <circle cx="100" cy="100" r="90" fill="none" stroke="#0ea5e9" stroke-width="12" 
                                    stroke-dasharray="565.48" stroke-dashoffset="<?php echo 565.48 * (1 - $score/100); ?>" 
                                    stroke-linecap="round" transform="rotate(-90 100 100)"/>
                        </svg>
                        <div class="score-content">
                            <span class="score-number"><?php echo $score; ?></span>
                            <span class="score-label">out of 100</span>
                        </div>
                    </div>
                    
                    <div class="readiness-level">
                        <span class="level-badge level-<?php echo $category; ?>">
                            <?php echo $readinessLevel; ?>
                        </span>
                        <p class="level-description"><?php echo getReadinessDescription($category); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Scores -->
    <section class="section section-scores">
        <div class="container">
            <h2 class="section-title text-center">Your Readiness Breakdown</h2>
            <p class="section-subtitle text-center">See how you scored across the five critical areas of AI readiness</p>
            
            <div class="section-scores-grid">
                <div class="section-score-card">
                    <div class="score-icon">🎯</div>
                    <h3>Strategic Alignment</h3>
                    <div class="score-bar">
                        <div class="score-fill" style="width: <?php echo $sectionScores['strategic']; ?>%"></div>
                    </div>
                    <span class="score-value"><?php echo $sectionScores['strategic']; ?>%</span>
                    <p>How well AI aligns with your business goals</p>
                </div>
                
                <div class="section-score-card">
                    <div class="score-icon">👥</div>
                    <h3>Team & Culture</h3>
                    <div class="score-bar">
                        <div class="score-fill" style="width: <?php echo $sectionScores['team']; ?>%"></div>
                    </div>
                    <span class="score-value"><?php echo $sectionScores['team']; ?>%</span>
                    <p>Your team's readiness for AI adoption</p>
                </div>
                
                <div class="section-score-card">
                    <div class="score-icon">⚙️</div>
                    <h3>Technical Infrastructure</h3>
                    <div class="score-bar">
                        <div class="score-fill" style="width: <?php echo $sectionScores['technical']; ?>%"></div>
                    </div>
                    <span class="score-value"><?php echo $sectionScores['technical']; ?>%</span>
                    <p>Your technology foundation for AI</p>
                </div>
                
                <div class="section-score-card">
                    <div class="score-icon">⚖️</div>
                    <h3>Governance & Risk</h3>
                    <div class="score-bar">
                        <div class="score-fill" style="width: <?php echo $sectionScores['governance']; ?>%"></div>
                    </div>
                    <span class="score-value"><?php echo $sectionScores['governance']; ?>%</span>
                    <p>Your risk management and compliance readiness</p>
                </div>
                
                <div class="section-score-card">
                    <div class="score-icon">💰</div>
                    <h3>Investment & ROI</h3>
                    <div class="score-bar">
                        <div class="score-fill" style="width: <?php echo $sectionScores['investment']; ?>%"></div>
                    </div>
                    <span class="score-value"><?php echo $sectionScores['investment']; ?>%</span>
                    <p>Your investment approach and success criteria</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Personalized Recommendations -->
    <section class="section section-alt recommendations-section">
        <div class="container">
            <div class="recommendations-header text-center">
                <h2>Your Personalized AI Strategy Roadmap</h2>
                <p>Based on your <?php echo $readinessLevel; ?> status, here's your customized action plan</p>
            </div>
            
            <div class="recommendations-content">
                <?php echo getPersonalizedRecommendations($category, $score, $userInfo, $results); ?>
            </div>
        </div>
    </section>

    <!-- Next Steps CTA -->
    <section class="section next-steps-section">
        <div class="container">
            <div class="next-steps-card">
                <div class="next-steps-content">
                    <h2>Ready to Take Action?</h2>
                    <p>Your assessment shows clear opportunities for AI implementation. Let's discuss your specific situation and create a detailed implementation plan.</p>
                    
                    <div class="recommended-service">
                        <div class="service-badge">Recommended for you</div>
                        <h3><?php echo $recommendedService; ?></h3>
                        <p><?php echo getServiceDescription($recommendedService); ?></p>
                    </div>
                    
                    <div class="cta-buttons">
                        <a href="contact.php?service=<?php echo urlencode($recommendedService); ?>" class="btn btn-primary btn-lg">
                            Schedule Strategy Call
                        </a>
                        <a href="#" class="btn btn-secondary" onclick="downloadPDF()">
                            Download PDF Report
                        </a>
                    </div>
                    
                    <div class="guarantee-note">
                        <p>📞 <strong>Free 20-minute strategy call</strong> - No sales pitch, just actionable insights for your business</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Additional Resources -->
    <section class="section section-alt">
        <div class="container">
            <div class="text-center mb-xl">
                <h2>Continue Your AI Journey</h2>
                <p>While you're planning your next steps, explore these valuable resources</p>
            </div>
            
            <div class="resources-grid">
                <div class="resource-card">
                    <div class="resource-icon">📖</div>
                    <h4>AI Strategy Guide</h4>
                    <p>Complete guide to implementing AI strategically in growing businesses</p>
                    <a href="#" class="resource-link download-link" data-resource="ai-guide">Download Free</a>
                </div>
                
                <div class="resource-card">
                    <div class="resource-icon">⚠️</div>
                    <h4>Common AI Mistakes</h4>
                    <p>5 costly mistakes that derail AI projects before they start</p>
                    <a href="#" class="resource-link download-link" data-resource="ai-mistakes">Download Free</a>
                </div>
                
                <div class="resource-card">
                    <div class="resource-icon">🎧</div>
                    <h4>Brainstorming Podcast</h4>
                    <p>Weekly AI insights and strategies from industry experts</p>
                    <a href="podcast.php" class="resource-link">Listen Now</a>
                </div>
                
                <div class="resource-card">
                    <div class="resource-icon">📚</div>
                    <h4>Latest AI Insights</h4>
                    <p>Stay updated with the latest AI trends and implementation strategies</p>
                    <a href="blog/index.php" class="resource-link">Read Articles</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Social Proof -->
    <section class="section">
        <div class="container">
            <div class="social-proof-content text-center">
                <h2>Join Companies That Are Implementing AI Successfully</h2>
                <p class="mb-lg">Our framework-driven approach consistently delivers results</p>
                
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
                        <span class="stat-number">3x</span>
                        <p class="stat-label">faster implementation</p>
                    </div>
                    <div class="stat-card">
                        <span class="stat-number">100%</span>
                        <p class="stat-label">achieve ROI within 12 months</p>
                    </div>
                </div>
                
                <div class="testimonial-preview">
                    <blockquote>
                        "The assessment gave us clarity we couldn't find elsewhere. Within 6 months, we had our first AI solution in production and ROI exceeded expectations."
                    </blockquote>
                    <cite>— Sarah Chen, Operations Director</cite>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Add animation to score circle on load
        document.addEventListener('DOMContentLoaded', function() {
            const circle = document.querySelector('.score-circle circle:last-child');
            const scoreNumber = document.querySelector('.score-number');
            
            if (circle && scoreNumber) {
                // Animate circle
                circle.style.strokeDashoffset = '565.48';
                setTimeout(() => {
                    circle.style.transition = 'stroke-dashoffset 2s ease-out';
                    circle.style.strokeDashoffset = '<?php echo 565.48 * (1 - $score/100); ?>';
                }, 500);
                
                // Animate score number
                let currentScore = 0;
                const targetScore = <?php echo $score; ?>;
                const increment = targetScore / 60; // 2 second animation at 30fps
                
                const updateScore = () => {
                    if (currentScore < targetScore) {
                        currentScore += increment;
                        scoreNumber.textContent = Math.round(currentScore);
                        requestAnimationFrame(updateScore);
                    } else {
                        scoreNumber.textContent = targetScore;
                    }
                };
                
                setTimeout(updateScore, 800);
            }
            
            // Animate section score bars
            setTimeout(() => {
                const scoreFills = document.querySelectorAll('.score-fill');
                scoreFills.forEach((fill, index) => {
                    setTimeout(() => {
                        fill.style.transition = 'width 1s ease-out';
                        fill.style.width = fill.style.width; // Trigger animation
                    }, index * 200);
                });
            }, 1500);
        });
        
        function downloadPDF() {
            // This would trigger PDF generation
            alert('PDF generation is being processed. You will receive an email with the download link within 24 hours.');
        }
        
        // Track results page view
        if (typeof gtag !== 'undefined') {
            gtag('event', 'assessment_results_view', {
                'event_category': 'Assessment',
                'event_label': '<?php echo $readinessLevel; ?>',
                'value': <?php echo $score; ?>
            });
        }
    </script>

<?php 
include 'includes/footer.php';

// Helper functions
function getReadinessDescription($category) {
    switch($category) {
        case 'foundation':
            return 'You need to build foundational elements before implementing AI';
        case 'early_stage':
            return 'You have basic foundations and are ready for strategic planning';
        case 'implementation':
            return 'You\'re ready to move from planning to actual AI implementation';
        case 'advanced':
            return 'You\'re positioned for advanced AI scaling and governance';
        default:
            return 'Your AI readiness assessment is complete';
    }
}

function getPersonalizedRecommendations($category, $score, $userInfo, $results) {
    $company = htmlspecialchars($userInfo['company']);
    
    switch($category) {
        case 'foundation':
            return getFoundationRecommendations($company, $results);
        case 'early_stage':
            return getEarlyStageRecommendations($company, $results);
        case 'implementation':
            return getImplementationRecommendations($company, $results);
        case 'advanced':
            return getAdvancedRecommendations($company, $results);
        default:
            return getGeneralRecommendations($company, $results);
    }
}

function getFoundationRecommendations($company, $results) {
    return "
    <div class='recommendation-level'>
        <h3>Foundation Building Strategy for {$company}</h3>
        <p class='recommendation-intro'>Your assessment indicates you're in the early stages of AI readiness. This isn't bad news - it means you can avoid the costly mistakes that many companies make when they rush into AI without proper foundation.</p>
        
        <div class='recommendation-steps'>
            <div class='step-card'>
                <div class='step-number'>1</div>
                <div class='step-content'>
                    <h4>Focus on Data Foundation First</h4>
                    <span class='step-timeline'>Next 3-6 months</span>
                    <ul>
                        <li>Consolidate and clean your existing data</li>
                        <li>Implement basic analytics and reporting</li>
                        <li>Build decision-making processes around data</li>
                    </ul>
                </div>
            </div>
            
            <div class='step-card'>
                <div class='step-number'>2</div>
                <div class='step-content'>
                    <h4>Build AI Awareness</h4>
                    <span class='step-timeline'>Next 90 days</span>
                    <ul>
                        <li>Educate key team members on AI business applications</li>
                        <li>Identify 1-2 specific business problems AI could solve</li>
                        <li>Research what competitors in your industry are doing with AI</li>
                    </ul>
                </div>
            </div>
            
            <div class='step-card'>
                <div class='step-number'>3</div>
                <div class='step-content'>
                    <h4>Prepare for Future AI Implementation</h4>
                    <span class='step-timeline'>Next 12-18 months</span>
                    <ul>
                        <li>Consider upgrading technology infrastructure</li>
                        <li>Develop change management capabilities</li>
                        <li>Start budgeting for AI initiatives</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class='why-it-works'>
            <h4>Why This Approach Works</h4>
            <p>Companies that build strong foundations before implementing AI are 3x more likely to achieve positive ROI and avoid the \"pilot trap\" that wastes time and money.</p>
        </div>
    </div>";
}

function getEarlyStageRecommendations($company, $results) {
    return "
    <div class='recommendation-level'>
        <h3>Early Stage Strategy for {$company}</h3>
        <p class='recommendation-intro'>You have some foundational elements in place but need strategic planning before diving into AI implementation. You're positioned to avoid common mistakes and see faster results than most companies.</p>
        
        <div class='recommendation-steps'>
            <div class='step-card'>
                <div class='step-number'>1</div>
                <div class='step-content'>
                    <h4>Strategic AI Planning</h4>
                    <span class='step-timeline'>Next 60 days</span>
                    <ul>
                        <li>Map specific AI use cases to your business goals</li>
                        <li>Prioritize opportunities based on ROI potential and implementation complexity</li>
                        <li>Create 90-day quick-win roadmap</li>
                    </ul>
                </div>
            </div>
            
            <div class='step-card'>
                <div class='step-number'>2</div>
                <div class='step-content'>
                    <h4>Team Preparation</h4>
                    <span class='step-timeline'>Next 90 days</span>
                    <ul>
                        <li>Identify internal AI champion</li>
                        <li>Upskill key team members on AI applications in your industry</li>
                        <li>Define roles and responsibilities for AI initiatives</li>
                    </ul>
                </div>
            </div>
            
            <div class='step-card'>
                <div class='step-number'>3</div>
                <div class='step-content'>
                    <h4>Infrastructure Assessment</h4>
                    <span class='step-timeline'>Next 30 days</span>
                    <ul>
                        <li>Evaluate data quality and accessibility</li>
                        <li>Assess integration capabilities with existing systems</li>
                        <li>Plan any necessary technology upgrades</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class='biggest-opportunity'>
            <h4>Your Biggest Opportunity</h4>
            <p>Based on your responses, you're likely to see fastest results by focusing on operational efficiency improvements through AI automation.</p>
        </div>
    </div>";
}

function getImplementationRecommendations($company, $results) {
    return "
    <div class='recommendation-level'>
        <h3>Implementation Strategy for {$company}</h3>
        <p class='recommendation-intro'>You have strong foundations and clear business focus. You're ready to move beyond planning to actual AI implementation - but the approach you choose will determine your success.</p>
        
        <div class='recommendation-steps'>
            <div class='step-card'>
                <div class='step-number'>1</div>
                <div class='step-content'>
                    <h4>Pilot Project Selection</h4>
                    <span class='step-timeline'>Next 30 days</span>
                    <ul>
                        <li>Choose first AI implementation based on highest ROI potential</li>
                        <li>Design pilot with clear success metrics and scaling plan</li>
                        <li>Establish governance framework for responsible AI use</li>
                    </ul>
                </div>
            </div>
            
            <div class='step-card'>
                <div class='step-number'>2</div>
                <div class='step-content'>
                    <h4>Partner Selection</h4>
                    <span class='step-timeline'>Next 45 days</span>
                    <ul>
                        <li>Evaluate AI vendors/solutions for your specific use case</li>
                        <li>Avoid the \"one-size-fits-all\" trap that causes pilot failures</li>
                        <li>Plan integration strategy with existing systems</li>
                    </ul>
                </div>
            </div>
            
            <div class='step-card'>
                <div class='step-number'>3</div>
                <div class='step-content'>
                    <h4>Scaling Preparation</h4>
                    <span class='step-timeline'>Next 90 days</span>
                    <ul>
                        <li>Design processes for rolling successful pilots to full implementation</li>
                        <li>Prepare team for change management and adoption</li>
                        <li>Create framework for evaluating additional AI opportunities</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class='biggest-risk'>
            <h4>Your Biggest Risk to Avoid</h4>
            <p>Companies at your stage often choose AI solutions that work in isolation but don't scale across the business. Our enterprise-grade methodology prevents this common failure pattern.</p>
        </div>
    </div>";
}

function getAdvancedRecommendations($company, $results) {
    return "
    <div class='recommendation-level'>
        <h3>Advanced Scaling Strategy for {$company}</h3>
        <p class='recommendation-intro'>You're in the top 10% of companies in terms of AI readiness. Your focus should be on strategic scaling, governance, and maintaining competitive advantage as AI becomes mainstream.</p>
        
        <div class='recommendation-steps'>
            <div class='step-card'>
                <div class='step-number'>1</div>
                <div class='step-content'>
                    <h4>Enterprise AI Governance</h4>
                    <span class='step-timeline'>Next 60 days</span>
                    <ul>
                        <li>Implement comprehensive AI governance framework</li>
                        <li>Prepare for upcoming AI regulations (EU AI Act, etc.)</li>
                        <li>Establish AI Center of Excellence</li>
                    </ul>
                </div>
            </div>
            
            <div class='step-card'>
                <div class='step-number'>2</div>
                <div class='step-content'>
                    <h4>Strategic Scaling</h4>
                    <span class='step-timeline'>Next 90 days</span>
                    <ul>
                        <li>Expand successful AI implementations across departments</li>
                        <li>Build internal AI capabilities and expertise</li>
                        <li>Create competitive moats through AI-driven business models</li>
                    </ul>
                </div>
            </div>
            
            <div class='step-card'>
                <div class='step-number'>3</div>
                <div class='step-content'>
                    <h4>Innovation Pipeline</h4>
                    <span class='step-timeline'>Ongoing</span>
                    <ul>
                        <li>Stay ahead of AI developments in your industry</li>
                        <li>Experiment with emerging AI capabilities</li>
                        <li>Build partnerships with AI technology providers</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class='biggest-opportunity'>
            <h4>Your Biggest Opportunity</h4>
            <p>You're positioned to become an industry leader in AI adoption. Focus on sustainable competitive advantages and building AI into your core business strategy.</p>
        </div>
    </div>";
}

function getGeneralRecommendations($company, $results) {
    return "
    <div class='recommendation-level'>
        <h3>AI Strategy Recommendations for {$company}</h3>
        <p class='recommendation-intro'>Based on your assessment, here are the key areas to focus on for successful AI implementation.</p>
        
        <div class='recommendation-steps'>
            <div class='step-card'>
                <div class='step-number'>1</div>
                <div class='step-content'>
                    <h4>Strategic Planning</h4>
                    <span class='step-timeline'>Next 30-60 days</span>
                    <ul>
                        <li>Define clear AI objectives aligned with business goals</li>
                        <li>Identify high-value use cases for implementation</li>
                        <li>Create implementation roadmap with milestones</li>
                    </ul>
                </div>
            </div>
            
            <div class='step-card'>
                <div class='step-number'>2</div>
                <div class='step-content'>
                    <h4>Foundation Building</h4>
                    <span class='step-timeline'>Next 60-90 days</span>
                    <ul>
                        <li>Assess and improve data quality and accessibility</li>
                        <li>Evaluate technology infrastructure requirements</li>
                        <li>Build team capabilities and AI literacy</li>
                    </ul>
                </div>
            </div>
            
            <div class='step-card'>
                <div class='step-number'>3</div>
                <div class='step-content'>
                    <h4>Implementation & Scaling</h4>
                    <span class='step-timeline'>Next 3-12 months</span>
                    <ul>
                        <li>Start with pilot projects to prove value</li>
                        <li>Establish governance and risk management</li>
                        <li>Scale successful implementations</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>";
}

function getServiceDescription($service) {
    switch($service) {
        case 'Foundation Assessment & Strategy Session':
            return 'A comprehensive 4-week engagement to build your AI foundation and create a strategic roadmap.';
        case 'AI Strategy & Roadmap Development':
            return 'Strategic planning session to align AI initiatives with your business goals and create an implementation plan.';
        case 'AI Pilot Implementation Planning':
            return 'Complete planning and architecture for your first AI pilot project with scaling strategy.';
        case 'Enterprise AI Governance Consultation':
            return 'Advanced governance framework and compliance strategy for scaling AI across your organization.';
        default:
            return 'Customized AI strategy consultation based on your specific needs and readiness level.';
    }
}
?>