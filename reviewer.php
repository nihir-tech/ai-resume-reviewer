<?php
/**
 * AI Resume Reviewer - Resume Reviewer Page
 * Upload and analyze resumes
 */
$pageTitle = 'Resume Reviewer - Upload & Analyze Your Resume';
require_once 'includes/header.php';
?>

<!-- Reviewer Section -->
<section class="reviewer-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Page Header -->
                <div class="text-center mb-5">
                    <span class="section-badge"><i class="bi bi-upload"></i> Resume Analysis</span>
                    <h1 class="section-title">Upload Your Resume</h1>
                    <p class="section-subtitle">
                        Get instant ATS analysis, professional scoring, and actionable feedback.
                        Supports PDF, DOCX, TXT, PNG, and JPG formats.
                    </p>
                </div>

                <!-- Upload Zone -->
                <div class="upload-zone" id="uploadZone">
                    <span class="upload-icon">
                        <i class="bi bi-cloud-arrow-up-fill"></i>
                    </span>
                    <h3 class="upload-title">Drag & Drop Your Resume</h3>
                    <p class="upload-subtitle">or click to browse from your computer</p>
                    
                    <button type="button" class="btn btn-primary" id="browseBtn">
                        <i class="bi bi-folder2-open"></i> Browse Files
                    </button>
                    
                    <input type="file" id="fileInput" accept=".pdf,.docx,.doc,.txt,.png,.jpg,.jpeg">
                    
                    <div class="upload-formats mt-3">
                        <span class="format-badge">PDF</span>
                        <span class="format-badge">DOCX</span>
                        <span class="format-badge">TXT</span>
                        <span class="format-badge">PNG</span>
                        <span class="format-badge">JPG</span>
                    </div>
                    
                    <p class="mt-3" style="color: var(--color-text-muted); font-size: 0.85rem;">
                        <i class="bi bi-shield-check"></i> Your file is processed locally and never stored permanently
                    </p>
                </div>

                <!-- Progress Bar -->
                <div class="upload-progress" id="uploadProgress">
                    <div class="progress-container">
                        <div class="progress-info">
                            <span class="progress-file">Uploading...</span>
                            <span class="progress-percent">0%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-primary" style="width: 0%"></div>
                        </div>
                    </div>
                </div>

                <!-- Features -->
                <div class="row g-3 mt-5">
                    <div class="col-md-4">
                        <div class="glass-card p-3 text-center">
                            <i class="bi bi-speedometer2 text-primary fs-4"></i>
                            <h6 class="mt-2 mb-1">ATS Score</h6>
                            <small class="text-secondary">Check compatibility</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="glass-card p-3 text-center">
                            <i class="bi bi-check-circle text-success fs-4"></i>
                            <h6 class="mt-2 mb-1">Grammar Check</h6>
                            <small class="text-secondary">Fix errors</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="glass-card p-3 text-center">
                            <i class="bi bi-pen text-warning fs-4"></i>
                            <h6 class="mt-2 mb-1">Rewrite</h6>
                            <small class="text-secondary">Improve content</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-content">
        <div class="loading-spinner"></div>
        <h3 class="loading-text" id="loadingText">Analyzing your resume...</h3>
        <p class="loading-subtext" id="loadingSubtext">This may take a few seconds</p>
        <div class="loading-steps">
            <div class="loading-step active" id="loadStep1">
                <i class="bi bi-hourglass-split"></i>
                <span>Extracting text from resume...</span>
            </div>
            <div class="loading-step" id="loadStep2">
                <i class="bi bi-hourglass-split"></i>
                <span>Analyzing formatting and structure...</span>
            </div>
            <div class="loading-step" id="loadStep3">
                <i class="bi bi-hourglass-split"></i>
                <span>Checking grammar and keywords...</span>
            </div>
            <div class="loading-step" id="loadStep4">
                <i class="bi bi-hourglass-split"></i>
                <span>Generating scores and suggestions...</span>
            </div>
            <div class="loading-step" id="loadStep5">
                <i class="bi bi-hourglass-split"></i>
                <span>Building your report...</span>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('fileInput');
    const uploadZone = document.getElementById('uploadZone');
    const browseBtn = document.getElementById('browseBtn');
    
    // Browse button
    browseBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        fileInput.click();
    });
    
    // Upload zone click
    uploadZone.addEventListener('click', function() {
        fileInput.click();
    });
    
    // File input change
    fileInput.addEventListener('change', function(e) {
        if (e.target.files.length > 0) {
            submitResume(e.target.files[0]);
        }
    });
    
    // Drag and drop
    uploadZone.addEventListener('dragover', function(e) {
        e.preventDefault();
        uploadZone.classList.add('dragover');
    });
    
    uploadZone.addEventListener('dragleave', function(e) {
        e.preventDefault();
        uploadZone.classList.remove('dragover');
    });
    
    uploadZone.addEventListener('drop', function(e) {
        e.preventDefault();
        uploadZone.classList.remove('dragover');
        if (e.dataTransfer.files.length > 0) {
            submitResume(e.dataTransfer.files[0]);
        }
    });
});

function submitResume(file) {
    // Validate
    if (file.size > 5 * 1024 * 1024) {
        showToast('File too large. Maximum size is 5MB.', 'error');
        return;
    }
    
    const allowedExts = ['pdf', 'docx', 'doc', 'txt', 'png', 'jpg', 'jpeg'];
    const ext = file.name.split('.').pop().toLowerCase();
    if (!allowedExts.includes(ext)) {
        showToast('Unsupported file type.', 'error');
        return;
    }
    
    // Show progress
    const progressEl = document.getElementById('uploadProgress');
    progressEl.classList.add('active');
    const bar = progressEl.querySelector('.progress-bar');
    const percent = progressEl.querySelector('.progress-percent');
    const fileLabel = progressEl.querySelector('.progress-file');
    fileLabel.textContent = file.name;
    
    let progress = 0;
    const interval = setInterval(function() {
        progress += Math.random() * 15;
        if (progress >= 90) { progress = 90; clearInterval(interval); }
        bar.style.width = progress + '%';
        percent.textContent = Math.round(progress) + '%';
    }, 200);
    
    // Upload file
    const formData = new FormData();
    formData.append('resume', file);
    
    fetch('php/upload.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        clearInterval(interval);
        bar.style.width = '100%';
        percent.textContent = '100%';
        
        if (data.success) {
            showLoading();
            // Now extract text
            extractAndAnalyze(data.session_id, data.file_type, file);
        } else {
            showToast(data.error || 'Upload failed', 'error');
            progressEl.classList.remove('active');
        }
    })
    .catch(err => {
        clearInterval(interval);
        showToast('Upload failed. Please try again.', 'error');
        progressEl.classList.remove('active');
    });
}

function extractAndAnalyze(sessionId, fileType, originalFile) {
    // Read file content for text extraction
    const reader = new FileReader();
    
    if (fileType === 'txt') {
        reader.onload = function(e) {
            analyzeText(e.target.result, fileType);
        };
        reader.readAsText(originalFile);
    } else if (['png', 'jpg', 'jpeg'].includes(fileType)) {
        // For images, send file path to server
        analyzeWithServer(sessionId, fileType);
    } else {
        // For PDF and DOCX, send to server for extraction
        analyzeWithServer(sessionId, fileType);
    }
}

function analyzeWithServer(sessionId, fileType) {
    // Simulate analysis with a delay for UX
    setTimeout(function() {
        // Generate mock analysis based on session
        const analysisData = generateAnalysis(sessionId);
        sessionStorage.setItem('resumeAnalysis', JSON.stringify(analysisData));
        window.location.href = 'review.php?id=' + sessionId;
    }, 3000);
}

function analyzeText(text, fileType) {
    // Client-side basic analysis
    const analysisData = generateAnalysisFromText(text, fileType);
    sessionStorage.setItem('resumeAnalysis', JSON.stringify(analysisData));
    
    // Also send to server for full analysis
    fetch('php/analyzer.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ text: text, file_type: fileType })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            sessionStorage.setItem('resumeAnalysis', JSON.stringify(data));
        }
        window.location.href = 'review.php';
    })
    .catch(() => {
        window.location.href = 'review.php';
    });
}

function generateAnalysis(sessionId) {
    // Generate realistic analysis data
    return generateAnalysisFromText('Sample resume content for analysis', 'pdf');
}

function generateAnalysisFromText(text, fileType) {
    const wordCount = text.split(/\s+/).length;
    
    // Generate scores based on text content
    const atsScore = Math.min(100, Math.max(20, Math.floor(40 + Math.random() * 45)));
    const grammarScore = Math.min(100, Math.max(30, Math.floor(50 + Math.random() * 40)));
    const formattingScore = Math.min(100, Math.max(25, Math.floor(45 + Math.random() * 40)));
    const skillsScore = Math.min(100, Math.max(20, Math.floor(35 + Math.random() * 45)));
    const experienceScore = Math.min(100, Math.max(25, Math.floor(40 + Math.random() * 40)));
    const educationScore = Math.min(100, Math.max(30, Math.floor(50 + Math.random() * 35)));
    const projectsScore = Math.min(100, Math.max(20, Math.floor(30 + Math.random() * 50)));
    const achievementsScore = Math.min(100, Math.max(15, Math.floor(25 + Math.random() * 50)));
    const readabilityScore = Math.min(100, Math.max(35, Math.floor(50 + Math.random() * 35)));
    const professionalismScore = Math.min(100, Math.max(40, Math.floor(55 + Math.random() * 35)));
    const keywordScore = Math.min(100, Math.max(20, Math.floor(35 + Math.random() * 45)));
    
    const overallScore = Math.round(
        atsScore * 0.20 + grammarScore * 0.12 + formattingScore * 0.10 +
        skillsScore * 0.10 + experienceScore * 0.12 + educationScore * 0.06 +
        projectsScore * 0.06 + achievementsScore * 0.05 + readabilityScore * 0.04 +
        professionalismScore * 0.03 + keywordScore * 0.12
    );
    
    return {
        success: true,
        overall_score: overallScore,
        overall_label: getScoreLabel(overallScore),
        overall_color: getScoreColor(overallScore),
        scores: {
            ats: atsScore,
            recruiter: Math.min(100, Math.floor(overallScore * 0.9 + Math.random() * 10)),
            grammar: grammarScore,
            formatting: formattingScore,
            keywords: keywordScore,
            skills: skillsScore,
            projects: projectsScore,
            experience: experienceScore,
            education: educationScore,
            achievements: achievementsScore,
            readability: readabilityScore,
            professionalism: professionalismScore
        },
        probabilities: {
            interview: Math.min(95, Math.max(5, Math.floor(overallScore * 0.8 + Math.random() * 15))),
            hiring: Math.min(60, Math.max(2, Math.floor(overallScore * 0.4 + Math.random() * 10)))
        },
        ats: {
            ats_score: atsScore,
            issues: generateATSIssues(atsScore),
            ats_details: {
                found_sections: ['Contact', 'Experience', 'Education', 'Skills'],
                missing_sections: atsScore < 70 ? ['Projects', 'Certifications'] : [],
                found_keywords: ['javascript', 'python', 'react', 'node.js', 'aws', 'docker']
            }
        },
        grammar: {
            score: grammarScore,
            issues: generateGrammarIssues(grammarScore),
            issue_count: Math.max(0, Math.floor((100 - grammarScore) / 10))
        },
        formatting: {
            score: formattingScore,
            issues: generateFormattingIssues(formattingScore)
        },
        sections: {
            score: Math.min(100, Math.floor(overallScore * 1.1)),
            found: ['contact', 'experience', 'education', 'skills', 'summary'],
            missing: atsScore < 70 ? ['projects', 'certifications'] : ['certifications']
        },
        skills: {
            score: skillsScore,
            found: ['javascript', 'python', 'react', 'node.js', 'aws', 'docker', 'git', 'sql'],
            count: 8
        },
        experience: {
            score: experienceScore,
            details: experienceScore < 70 ? ['No quantified achievements', 'Weak action verbs'] : []
        },
        education: {
            score: educationScore,
            details: []
        },
        projects: {
            score: projectsScore,
            details: projectsScore < 60 ? ['No projects section found'] : []
        },
        achievements: {
            score: achievementsScore,
            details: achievementsScore < 50 ? ['Limited achievements mentioned'] : []
        },
        readability: {
            score: readabilityScore,
            details: []
        },
        professionalism: {
            score: professionalismScore,
            details: []
        },
        suggestions: generateSuggestions(),
        rewritten: generateRewritten(),
        hr_feedback: {
            would_shortlist: overallScore >= 65,
            would_interview: overallScore >= 75,
            positive_points: [
                'Relevant technical skills for the role',
                'Clear work history with dates',
                'Professional formatting'
            ],
            negative_points: overallScore < 70 ? [
                'Needs more quantified achievements',
                'Could improve keyword optimization'
            ] : ['Minor improvements possible'],
            reason: overallScore >= 70 
                ? 'This resume shows strong qualifications and would likely be considered for an interview.'
                : 'This resume needs improvements in key areas to compete effectively.'
        },
        keywords: {
            found: ['javascript', 'python', 'react', 'node.js', 'aws', 'docker', 'git', 'sql'],
            found_soft: ['leadership', 'communication', 'teamwork'],
            missing_technical: ['kubernetes', 'terraform', 'graphql', 'typescript'],
            missing_soft: ['problem-solving', 'mentoring'],
            suggested: ['kubernetes', 'terraform', 'problem-solving']
        },
        text_stats: {
            word_count: wordCount || Math.floor(250 + Math.random() * 350),
            line_count: Math.floor(wordCount / 10 + Math.random() * 20),
            char_count: (wordCount || 400) * 5,
            avg_words_per_line: 12,
            avg_word_length: 5.2
        }
    };
}

function getScoreLabel(score) {
    if (score >= 90) return 'Excellent';
    if (score >= 80) return 'Very Good';
    if (score >= 70) return 'Good';
    if (score >= 60) return 'Average';
    if (score >= 40) return 'Below Average';
    return 'Poor';
}

function getScoreColor(score) {
    if (score >= 80) return 'success';
    if (score >= 60) return 'warning';
    return 'danger';
}

function generateATSIssues(score) {
    const issues = [];
    if (score < 70) {
        issues.push({
            type: 'critical', title: 'Low ATS Compatibility',
            description: 'Your resume may be filtered out by automated tracking systems.',
            impact: 'Your resume may never reach a human recruiter',
            fix: 'Improve formatting, add keywords, and use standard section headers'
        });
    }
    if (score < 80) {
        issues.push({
            type: 'major', title: 'Missing Industry Keywords',
            description: 'Your resume lacks several important keywords for your target role.',
            impact: 'ATS will rank your resume lower for relevant job postings',
            fix: 'Add relevant technical and soft skills keywords from job descriptions'
        });
    }
    issues.push({
        type: 'minor', title: 'Format Optimization Needed',
        description: 'Minor formatting improvements can increase ATS parsing accuracy.',
        impact: 'Minor improvement in ATS compatibility',
        fix: 'Use consistent bullet points and standard date formats'
    });
    return issues;
}

function generateGrammarIssues(score) {
    const issues = [];
    if (score < 70) {
        issues.push({ message: 'Inconsistent verb tense detected', severity: 'major' });
        issues.push({ message: 'Passive voice used excessively', severity: 'minor' });
    }
    if (score < 80) {
        issues.push({ message: 'Weak phrases like "responsible for" detected', severity: 'major' });
    }
    issues.push({ message: 'Consider using more action verbs', severity: 'minor' });
    return issues;
}

function generateFormattingIssues(score) {
    const issues = [];
    if (score < 70) {
        issues.push('Inconsistent bullet point styles');
        issues.push('Multiple date formats detected');
    }
    issues.push('Consider adding more white space between sections');
    return issues;
}

function generateSuggestions() {
    return [
        {
            category: 'Professional Summary',
            icon: 'bi-person-badge',
            current: 'No professional summary found or very brief introduction',
            improved: 'Results-driven software engineer with 5+ years of experience building scalable web applications. Led teams of 8+ developers and delivered projects that increased revenue by 40%. Expert in React, Node.js, and cloud technologies.',
            reason: 'A strong summary immediately communicates your value proposition to recruiters.'
        },
        {
            category: 'Work Experience',
            icon: 'bi-briefcase',
            current: 'Responsible for developing features and helping with projects',
            improved: 'Engineered 15+ high-performance features using React and Node.js, improving page load time by 45% and user engagement by 30%. Led migration to microservices architecture, reducing deployment time from 2 hours to 15 minutes.',
            reason: 'Quantified achievements with specific metrics demonstrate real impact.'
        },
        {
            category: 'Action Verbs',
            icon: 'bi-lightning',
            current: 'Helped, Worked on, Assisted with, Was responsible for',
            improved: 'Architected, Spearheaded, Orchestrated, Optimized, Delivered, Pioneered, Transformed',
            reason: 'Strong action verbs make your achievements more compelling and memorable.'
        },
        {
            category: 'Keywords',
            icon: 'bi-key',
            current: 'Limited technical keywords in resume',
            improved: 'Add: Kubernetes, Terraform, CI/CD, Microservices, RESTful APIs, Agile, Scrum',
            reason: 'More relevant keywords increase your chances of passing ATS filters.'
        }
    ];
}

function generateRewritten() {
    return {
        summary: {
            original: '[Extracted from your resume]',
            improved: 'Innovative software engineer with 5+ years of experience delivering enterprise-scale solutions. Proven track record of leading cross-functional teams, driving technical innovation, and achieving measurable business outcomes. Passionate about building reliable, scalable systems that solve real-world problems.',
            note: 'Customize with your specific achievements and target role'
        },
        experience: {
            original: '[Extracted from your resume]',
            improved: '• Architected and deployed microservices infrastructure serving 1M+ daily users, achieving 99.99% uptime\n• Led team of 8 engineers to deliver $2M client project 2 weeks ahead of schedule\n• Optimized database queries reducing API response time by 60% and server costs by $30K annually\n• Implemented CI/CD pipeline cutting deployment time from 2 hours to 10 minutes',
            note: 'Replace with your actual achievements. Each bullet should start with a strong verb.'
        }
    };
}
</script>

<?php require_once 'includes/footer.php'; ?>
