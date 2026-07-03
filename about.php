<?php
/**
 * AI Resume Reviewer - About Page
 */
$pageTitle = 'About Us - AI Resume Reviewer';
require_once 'includes/header.php';
?>

<section class="about-hero">
    <div class="container">
        <span class="section-badge"><i class="bi bi-info-circle"></i> About Us</span>
        <h1 class="section-title">Helping Job Seekers <span class="text-gradient">Land Their Dream Jobs</span></h1>
        <p class="section-subtitle mx-auto" style="max-width: 700px;">
            We built AI Resume Reviewer to give everyone access to professional resume analysis — completely free.
        </p>
    </div>
</section>

<section class="about-content">
    <div class="container">
        <!-- Mission -->
        <div class="row align-items-center g-5 mb-5">
            <div class="col-lg-6">
                <span class="section-badge"><i class="bi bi-bullseye"></i> Our Mission</span>
                <h2 class="section-title">Making Job Applications <span class="text-gradient">Fair for Everyone</span></h2>
                <p class="text-secondary">
                    Every year, millions of qualified candidates are rejected by automated systems — not because they lack skills, 
                    but because their resumes aren't optimized for ATS. We're changing that.
                </p>
                <p class="text-secondary">
                    AI Resume Reviewer gives you the same analysis that recruiters and ATS systems use, so you can 
                    optimize your resume before it ever reaches a hiring manager.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="glass-card p-4">
                    <div class="row text-center g-3">
                        <div class="col-6">
                            <div class="score-card-icon text-primary"><i class="bi bi-file-earmark-text"></i></div>
                            <h3 class="mb-0">50K+</h3>
                            <small class="text-secondary">Resumes Analyzed</small>
                        </div>
                        <div class="col-6">
                            <div class="score-card-icon text-success"><i class="bi bi-people"></i></div>
                            <h3 class="mb-0">25K+</h3>
                            <small class="text-secondary">Happy Users</small>
                        </div>
                        <div class="col-6">
                            <div class="score-card-icon text-warning"><i class="bi bi-star"></i></div>
                            <h3 class="mb-0">4.8/5</h3>
                            <small class="text-secondary">User Rating</small>
                        </div>
                        <div class="col-6">
                            <div class="score-card-icon text-info"><i class="bi bi-shield-check"></i></div>
                            <h3 class="mb-0">100%</h3>
                            <small class="text-secondary">Free to Use</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features -->
        <div class="section-header text-center mb-5">
            <h2 class="section-title">Why Choose <span class="text-gradient">AI Resume Reviewer</span>?</h2>
        </div>
        
        <div class="row g-4 mb-5">
            <div class="col-lg-4 col-md-6">
                <div class="glass-card about-card">
                    <div class="about-card-icon"><i class="bi bi-shield-check"></i></div>
                    <h4>100% Free</h4>
                    <p class="text-secondary mb-0">No hidden charges, no premium plans. Every feature is completely free forever.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="glass-card about-card">
                    <div class="about-card-icon"><i class="bi bi-lock"></i></div>
                    <h4>Privacy First</h4>
                    <p class="text-secondary mb-0">Your resume is processed locally and never stored permanently. Your data stays yours.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="glass-card about-card">
                    <div class="about-card-icon"><i class="bi bi-lightning"></i></div>
                    <h4>Instant Results</h4>
                    <p class="text-secondary mb-0">Get comprehensive analysis in seconds. No waiting, no email required.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="glass-card about-card">
                    <div class="about-card-icon"><i class="bi bi-graph-up"></i></div>
                    <h4>Comprehensive Analysis</h4>
                    <p class="text-secondary mb-0">ATS scoring, grammar check, keyword optimization, and recruiter feedback — all in one place.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="glass-card about-card">
                    <div class="about-card-icon"><i class="bi bi-pen"></i></div>
                    <h4>Smart Rewriting</h4>
                    <p class="text-secondary mb-0">Get AI-powered suggestions to rewrite your resume with stronger language and quantified achievements.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="glass-card about-card">
                    <div class="about-card-icon"><i class="bi bi-phone"></i></div>
                    <h4>Works Everywhere</h4>
                    <p class="text-secondary mb-0">Fully responsive design works perfectly on desktop, tablet, and mobile devices.</p>
                </div>
            </div>
        </div>

        <!-- Technology -->
        <div class="glass-card p-5 text-center">
            <h3 class="mb-3">Powered by Advanced Technology</h3>
            <p class="text-secondary mb-4" style="max-width: 600px; margin: 0 auto;">
                Our rule-based analysis engine works without any AI API. When you connect Gemini, OpenRouter, or OpenAI, 
                it automatically enhances with AI-powered insights.
            </p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <span class="badge bg-primary-subtle text-primary px-3 py-2">Rule-Based Engine</span>
                <span class="badge bg-success-subtle text-success px-3 py-2">Optional AI Enhancement</span>
                <span class="badge bg-warning-subtle text-warning px-3 py-2">Multi-Format Support</span>
                <span class="badge bg-info-subtle text-info px-3 py-2">Real-Time Analysis</span>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
