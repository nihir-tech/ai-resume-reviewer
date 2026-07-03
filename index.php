<?php
/**
 * AI Resume Reviewer - Home Page
 * Landing page with all marketing sections
 */
$pageTitle = 'AI Resume Reviewer - Free ATS Score & Resume Analysis';
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-bg">
        <div class="hero-particle"></div>
        <div class="hero-particle"></div>
        <div class="hero-particle"></div>
        <div class="hero-particle"></div>
        <div class="hero-particle"></div>
    </div>
    <div class="container">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-7">
                <div class="hero-content" data-aos="fade-up">
                    <div class="hero-badge">
                        <i class="bi bi-stars"></i> #1 Free Resume Analysis Tool
                    </div>
                    <h1 class="hero-title">
                        Perfect Your Resume with
                        <span class="text-gradient">AI-Powered</span>
                        Analysis
                    </h1>
                    <p class="hero-subtitle">
                        Get instant ATS compatibility score, detailed feedback from recruiters' perspective, 
                        grammar analysis, keyword optimization, and a completely rewritten resume — all for free.
                    </p>
                    <div class="hero-actions">
                        <a href="reviewer.php" class="btn btn-primary btn-lg hero-btn">
                            <i class="bi bi-upload"></i> Upload Resume Now
                        </a>
                        <a href="#how-it-works" class="btn btn-outline-light btn-lg hero-btn-secondary">
                            <i class="bi bi-play-circle"></i> See How It Works
                        </a>
                    </div>
                    <div class="hero-stats">
                        <div class="hero-stat">
                            <span class="stat-number">50K+</span>
                            <span class="stat-label">Resumes Analyzed</span>
                        </div>
                        <div class="hero-stat">
                            <span class="stat-number">92%</span>
                            <span class="stat-label">User Satisfaction</span>
                        </div>
                        <div class="hero-stat">
                            <span class="stat-number">3x</span>
                            <span class="stat-label">More Interviews</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-visual" data-aos="fade-left">
                    <div class="hero-card glass-card">
                        <div class="hero-card-header">
                            <div class="card-dots">
                                <span class="dot red"></span>
                                <span class="dot yellow"></span>
                                <span class="dot green"></span>
                            </div>
                            <span class="card-title-mini">Resume Analysis</span>
                        </div>
                        <div class="hero-card-body">
                            <div class="score-display">
                                <div class="score-circle">
                                    <svg viewBox="0 0 36 36">
                                        <path class="score-bg" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                                        <path class="score-fill" stroke-dasharray="87, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                                    </svg>
                                    <div class="score-text">
                                        <span class="score-number">87</span>
                                        <span class="score-label">ATS Score</span>
                                    </div>
                                </div>
                            </div>
                            <div class="score-bars">
                                <div class="score-bar-item">
                                    <div class="bar-label">
                                        <span>Grammar</span><span>92%</span>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar bg-success" style="width: 92%"></div>
                                    </div>
                                </div>
                                <div class="score-bar-item">
                                    <div class="bar-label">
                                        <span>Keywords</span><span>78%</span>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar bg-warning" style="width: 78%"></div>
                                    </div>
                                </div>
                                <div class="score-bar-item">
                                    <div class="bar-label">
                                        <span>Formatting</span><span>85%</span>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar bg-info" style="width: 85%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="section features-section" id="features">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-badge"><i class="bi bi-grid-3x3-gap"></i> Features</span>
            <h2 class="section-title">Everything You Need to <span class="text-gradient">Land the Job</span></h2>
            <p class="section-subtitle">
                Our comprehensive resume analysis covers every aspect that recruiters and ATS systems look for.
            </p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="feature-card glass-card" data-aos="fade-up">
                    <div class="feature-icon bg-primary-subtle">
                        <i class="bi bi-speedometer2 text-primary"></i>
                    </div>
                    <h3 class="feature-title">ATS Compatibility Score</h3>
                    <p class="feature-desc">
                        Get a detailed score from 0-100 showing how well your resume passes through Applicant Tracking Systems used by 98% of Fortune 500 companies.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card glass-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-icon bg-success-subtle">
                        <i class="bi bi-check-circle text-success"></i>
                    </div>
                    <h3 class="feature-title">Grammar & Spelling</h3>
                    <p class="feature-desc">
                        Advanced grammar and spelling analysis catches every error, ensuring your resume is polished and professional.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card glass-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-icon bg-warning-subtle">
                        <i class="bi bi-key text-warning"></i>
                    </div>
                    <h3 class="feature-title">Keyword Optimization</h3>
                    <p class="feature-desc">
                        Identify missing keywords that ATS systems look for. Get suggestions to optimize your resume for specific job roles.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card glass-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-icon bg-info-subtle">
                        <i class="bi bi-graph-up text-info"></i>
                    </div>
                    <h3 class="feature-title">Visual Dashboard</h3>
                    <p class="feature-desc">
                        Beautiful charts and graphs visualize your resume's strengths and weaknesses at a glance with color-coded scoring.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card glass-card" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-icon bg-danger-subtle">
                        <i class="bi bi-pen text-danger"></i>
                    </div>
                    <h3 class="feature-title">Resume Rewriter</h3>
                    <p class="feature-desc">
                        Get a completely rewritten version of your resume with stronger action verbs, quantified achievements, and recruiter-friendly language.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card glass-card" data-aos="fade-up" data-aos-delay="500">
                    <div class="feature-icon bg-purple-subtle">
                        <i class="bi bi-person-badge text-purple"></i>
                    </div>
                    <h3 class="feature-title">HR Feedback</h3>
                    <p class="feature-desc">
                        Receive feedback as if from an experienced HR manager — including shortlisting probability and interview chances.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="section how-it-works-section" id="how-it-works">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-badge"><i class="bi bi-lightning-charge"></i> How It Works</span>
            <h2 class="section-title">Analyze Your Resume in <span class="text-gradient">3 Simple Steps</span></h2>
            <p class="section-subtitle">
                No sign-up required. No data stored. Completely free and instant.
            </p>
        </div>
        
        <div class="row g-4 align-items-center">
            <div class="col-lg-4">
                <div class="step-card glass-card" data-aos="fade-up">
                    <div class="step-number">01</div>
                    <div class="step-icon">
                        <i class="bi bi-cloud-arrow-up"></i>
                    </div>
                    <h3 class="step-title">Upload Your Resume</h3>
                    <p class="step-desc">
                        Drag and drop or browse to upload your resume. Supports PDF, DOCX, TXT, and image formats (PNG, JPG).
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="step-card glass-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="step-number">02</div>
                    <div class="step-icon">
                        <i class="bi bi-cpu"></i>
                    </div>
                    <h3 class="step-title">AI Analysis</h3>
                    <p class="step-desc">
                        Our engine analyzes formatting, grammar, keywords, sections, and ATS compatibility in seconds.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="step-card glass-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="step-number">03</div>
                    <div class="step-icon">
                        <i class="bi bi-clipboard2-check"></i>
                    </div>
                    <h3 class="step-title">Get Detailed Report</h3>
                    <p class="step-desc">
                        Review your scores, issues, suggestions, rewritten content, and download a comprehensive report.
                    </p>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-5">
            <a href="reviewer.php" class="btn btn-primary btn-lg">
                <i class="bi bi-rocket-takeoff"></i> Start Free Analysis
            </a>
        </div>
    </div>
</section>

<!-- ATS Explanation Section -->
<section class="section ats-section" id="ats-explained">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="ats-content" data-aos="fade-right">
                    <span class="section-badge"><i class="bi bi-shield-check"></i> ATS Explained</span>
                    <h2 class="section-title">What is an <span class="text-gradient">ATS System</span>?</h2>
                    <p class="section-desc">
                        An Applicant Tracking System (ATS) is software used by employers to manage job applications. 
                        It scans, parses, and ranks resumes before a human ever sees them.
                    </p>
                    <div class="ats-facts">
                        <div class="ats-fact">
                            <div class="fact-icon"><i class="bi bi-building"></i></div>
                            <div class="fact-content">
                                <h4>98% of Fortune 500</h4>
                                <p>companies use ATS to filter resumes</p>
                            </div>
                        </div>
                        <div class="ats-fact">
                            <div class="fact-icon"><i class="bi bi-file-earmark-x"></i></div>
                            <div class="fact-content">
                                <h4>75% Rejected</h4>
                                <p>of resumes are rejected by ATS before reaching recruiters</p>
                            </div>
                        </div>
                        <div class="ats-fact">
                            <div class="fact-icon"><i class="bi bi-search"></i></div>
                            <div class="fact-content">
                                <h4>6 Seconds</h4>
                                <p>average time an ATS spends scanning your resume</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="ats-visual glass-card" data-aos="fade-left">
                    <h4 class="mb-4"><i class="bi bi-diagram-3"></i> ATS Scanning Process</h4>
                    <div class="ats-flow">
                        <div class="ats-flow-item">
                            <div class="flow-icon bg-primary-subtle">
                                <i class="bi bi-upload text-primary"></i>
                            </div>
                            <div class="flow-text">
                                <h5>Resume Submitted</h5>
                                <p>Your resume enters the ATS system</p>
                            </div>
                        </div>
                        <div class="ats-flow-arrow"><i class="bi bi-arrow-down"></i></div>
                        <div class="ats-flow-item">
                            <div class="flow-icon bg-warning-subtle">
                                <i class="bi bi-gear text-warning"></i>
                            </div>
                            <div class="flow-text">
                                <h5>Parsed & Indexed</h5>
                                <p>ATS extracts text and categorizes information</p>
                            </div>
                        </div>
                        <div class="ats-flow-arrow"><i class="bi bi-arrow-down"></i></div>
                        <div class="ats-flow-item">
                            <div class="flow-icon bg-info-subtle">
                                <i class="bi bi-keyword-high text-info"></i>
                            </div>
                            <div class="flow-text">
                                <h5>Keyword Match</h5>
                                <p>Compares against job description keywords</p>
                            </div>
                        </div>
                        <div class="ats-flow-arrow"><i class="bi bi-arrow-down"></i></div>
                        <div class="ats-flow-item">
                            <div class="flow-icon bg-success-subtle">
                                <i class="bi bi-clipboard2-check text-success"></i>
                            </div>
                            <div class="flow-text">
                                <h5>Scored & Ranked</h5>
                                <p>Resume gets a score and ranking position</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Resume Score Explanation -->
<section class="section score-explain-section" id="score-explained">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-badge"><i class="bi bi-trophy"></i> Scoring System</span>
            <h2 class="section-title">Understanding Your <span class="text-gradient">Resume Score</span></h2>
            <p class="section-subtitle">
                Our scoring system evaluates your resume across 12+ critical dimensions.
            </p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="score-range-card glass-card excellent" data-aos="zoom-in">
                    <div class="score-range">
                        <span class="range-label">90 - 100</span>
                    </div>
                    <h4>Excellent</h4>
                    <p>Top-tier resume. Highly likely to pass ATS and impress recruiters.</p>
                    <div class="score-bar-visual">
                        <div class="progress">
                            <div class="progress-bar bg-success" style="width: 95%"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="score-range-card glass-card good" data-aos="zoom-in" data-aos-delay="100">
                    <div class="score-range">
                        <span class="range-label">70 - 89</span>
                    </div>
                    <h4>Good</h4>
                    <p>Solid resume with minor improvements needed for better results.</p>
                    <div class="score-bar-visual">
                        <div class="progress">
                            <div class="progress-bar bg-info" style="width: 80%"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="score-range-card glass-card average" data-aos="zoom-in" data-aos-delay="200">
                    <div class="score-range">
                        <span class="range-label">50 - 69</span>
                    </div>
                    <h4>Average</h4>
                    <p>Needs significant improvements to compete in today's job market.</p>
                    <div class="score-bar-visual">
                        <div class="progress">
                            <div class="progress-bar bg-warning" style="width: 60%"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="score-range-card glass-card poor" data-aos="zoom-in" data-aos-delay="300">
                    <div class="score-range">
                        <span class="range-label">0 - 49</span>
                    </div>
                    <h4>Poor</h4>
                    <p>Major overhaul required. Currently unlikely to pass ATS screening.</p>
                    <div class="score-bar-visual">
                        <div class="progress">
                            <div class="progress-bar bg-danger" style="width: 30%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="section testimonials-section" id="testimonials">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-badge"><i class="bi bi-chat-quote"></i> Testimonials</span>
            <h2 class="section-title">Loved by <span class="text-gradient">Thousands</span> of Job Seekers</h2>
            <p class="section-subtitle">
                See what our users say about how AI Resume Reviewer helped them land interviews.
            </p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card glass-card" data-aos="fade-up">
                    <div class="testimonial-stars">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="testimonial-text">
                        "My resume score went from 34 to 89 after following the suggestions. I got 3 interview calls in the first week!"
                    </p>
                    <div class="testimonial-author">
                        <div class="author-avatar">SK</div>
                        <div class="author-info">
                            <h5>Sarah K.</h5>
                            <span>Software Engineer at Google</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card glass-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="testimonial-stars">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="testimonial-text">
                        "The ATS analysis opened my eyes. I had no idea my resume was being rejected by automated systems. Fixed it and landed my dream job!"
                    </p>
                    <div class="testimonial-author">
                        <div class="author-avatar">MR</div>
                        <div class="author-info">
                            <h5>Michael R.</h5>
                            <span>Product Manager at Microsoft</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card glass-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="testimonial-stars">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-half"></i>
                    </div>
                    <p class="testimonial-text">
                        "Free and incredibly detailed. The HR feedback feature is like having a professional recruiter review your resume. Absolutely amazing!"
                    </p>
                    <div class="testimonial-author">
                        <div class="author-avatar">JP</div>
                        <div class="author-info">
                            <h5>Jennifer P.</h5>
                            <span>Data Scientist at Amazon</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section cta-section" id="cta">
    <div class="cta-bg">
        <div class="cta-particle"></div>
        <div class="cta-particle"></div>
    </div>
    <div class="container">
        <div class="cta-content text-center" data-aos="zoom-in">
            <h2 class="cta-title">Ready to Get Hired?</h2>
            <p class="cta-subtitle">
                Upload your resume now and get a free, comprehensive analysis in seconds. 
                Join 50,000+ job seekers who improved their resumes with our tool.
            </p>
            <div class="cta-actions">
                <a href="reviewer.php" class="btn btn-light btn-lg cta-btn">
                    <i class="bi bi-upload"></i> Analyze My Resume — It's Free
                </a>
            </div>
            <p class="cta-note">
                <i class="bi bi-shield-check"></i> No sign-up required &bull; 
                <i class="bi bi-lock"></i> Your data is never stored &bull; 
                <i class="bi bi-lightning"></i> Instant results
            </p>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
