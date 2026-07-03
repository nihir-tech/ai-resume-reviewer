<?php
/**
 * AI Resume Reviewer - Review Dashboard
 * Displays complete analysis results
 */
$pageTitle = 'Resume Analysis Results';
require_once 'includes/header.php';
?>

<!-- Dashboard Section -->
<section class="dashboard-section">
    <div class="container">
        <!-- Dashboard Header -->
        <div class="dashboard-header">
            <div>
                <h1 class="dashboard-title"><i class="bi bi-clipboard2-data"></i> Analysis Results</h1>
                <p class="text-secondary mb-0" id="analysisDate"></p>
            </div>
            <div class="dashboard-actions">
                <button class="btn btn-outline-light" onclick="window.print()">
                    <i class="bi bi-printer"></i> Print
                </button>
                <button class="btn btn-primary" onclick="downloadReport()">
                    <i class="bi bi-download"></i> Download Report
                </button>
                <a href="reviewer.php" class="btn btn-outline-light">
                    <i class="bi bi-arrow-left"></i> New Analysis
                </a>
            </div>
        </div>

        <!-- Overall Score -->
        <div class="row mb-4">
            <div class="col-lg-4">
                <div class="glass-card p-4 text-center" id="overallScoreCard">
                    <div class="circular-progress" id="overallProgress">
                        <svg viewBox="0 0 36 36">
                            <path class="track" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                            <path class="fill" id="overallFill" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                        </svg>
                        <div class="value">
                            <span id="overallScoreNum">0</span>
                            <span class="label">Overall Score</span>
                        </div>
                    </div>
                    <h4 id="overallLabel" class="mt-2">Loading...</h4>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="row g-3">
                    <div class="col-6 col-md-3">
                        <div class="glass-card score-card">
                            <div class="score-card-icon text-primary"><i class="bi bi-shield-check"></i></div>
                            <div class="score-card-value" id="atsScore">--</div>
                            <div class="score-card-label">ATS Score</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="glass-card score-card">
                            <div class="score-card-icon text-success"><i class="bi bi-person-check"></i></div>
                            <div class="score-card-value" id="recruiterScore">--</div>
                            <div class="score-card-label">Recruiter Score</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="glass-card score-card">
                            <div class="score-card-icon text-info"><i class="bi bi-percent"></i></div>
                            <div class="score-card-value" id="interviewProb">--%</div>
                            <div class="score-card-label">Interview Chance</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="glass-card score-card">
                            <div class="score-card-icon text-warning"><i class="bi bi-briefcase"></i></div>
                            <div class="score-card-value" id="hiringProb">--%</div>
                            <div class="score-card-label">Hiring Chance</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Score Breakdown -->
        <div class="row mb-4">
            <div class="col-lg-8">
                <div class="glass-card p-4">
                    <h5 class="mb-4"><i class="bi bi-bar-chart"></i> Score Breakdown</h5>
                    <div id="scoreBreakdown"></div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="glass-card p-4">
                    <h5 class="mb-4"><i class="bi bi-pie-chart"></i> Score Distribution</h5>
                    <div id="scorePieChart"></div>
                </div>
            </div>
        </div>

        <!-- Tabs Navigation -->
        <ul class="nav nav-pills mb-4 flex-wrap" id="analysisTabs">
            <li class="nav-item">
                <button class="nav-link active" data-tab="issues">
                    <i class="bi bi-exclamation-triangle"></i> Issues
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-tab="suggestions">
                    <i class="bi bi-lightbulb"></i> Suggestions
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-tab="rewritten">
                    <i class="bi bi-pen"></i> Rewritten
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-tab="keywords">
                    <i class="bi bi-key"></i> Keywords
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-tab="hrfeedback">
                    <i class="bi bi-person-badge"></i> HR Feedback
                </button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="tabContent">
            <!-- Issues Tab -->
            <div class="tab-pane fade show active" id="issuesTab">
                <div class="row">
                    <div class="col-lg-6">
                        <h5 class="mb-3"><i class="bi bi-x-octagon text-danger"></i> Critical Issues</h5>
                        <div id="criticalIssues"></div>
                    </div>
                    <div class="col-lg-6">
                        <h5 class="mb-3"><i class="bi bi-exclamation-circle text-warning"></i> Major Issues</h5>
                        <div id="majorIssues"></div>
                        <h5 class="mt-4 mb-3"><i class="bi bi-info-circle text-info"></i> Minor Issues</h5>
                        <div id="minorIssues"></div>
                    </div>
                </div>
            </div>

            <!-- Suggestions Tab -->
            <div class="tab-pane fade" id="suggestionsTab">
                <div id="suggestionsList"></div>
            </div>

            <!-- Rewritten Tab -->
            <div class="tab-pane fade" id="rewrittenTab">
                <div id="rewrittenContent"></div>
            </div>

            <!-- Keywords Tab -->
            <div class="tab-pane fade" id="keywordsTab">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="glass-card p-4">
                            <h5><i class="bi bi-check-circle text-success"></i> Keywords Found</h5>
                            <div id="foundKeywords" class="keywords-container mt-3"></div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="glass-card p-4">
                            <h5><i class="bi bi-x-circle text-danger"></i> Missing Keywords</h5>
                            <div id="missingKeywords" class="keywords-container mt-3"></div>
                        </div>
                    </div>
                </div>
                <div class="glass-card p-4 mt-4">
                    <h5><i class="bi bi-plus-circle text-primary"></i> Suggested Keywords to Add</h5>
                    <div id="suggestedKeywords" class="keywords-container mt-3"></div>
                </div>
            </div>

            <!-- HR Feedback Tab -->
            <div class="tab-pane fade" id="hrfeedbackTab">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="glass-card hr-feedback-card">
                            <h5 class="mb-4"><i class="bi bi-person-badge"></i> HR Manager Feedback</h5>
                            <div id="hrVerdict"></div>
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-success"><i class="bi bi-check-circle"></i> Positive Points</h6>
                                    <ul id="positivePoints" class="list-unstyled"></ul>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-danger"><i class="bi bi-x-circle"></i> Areas for Improvement</h6>
                                    <ul id="negativePoints" class="list-unstyled"></ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="glass-card p-4">
                            <h5 class="mb-3">Text Statistics</h5>
                            <div id="textStats"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Custom Styles for Dashboard -->
<style>
.nav-pills .nav-link {
    background: var(--color-surface);
    border: 1px solid var(--color-border);
    color: var(--color-text-secondary);
    border-radius: var(--radius-xl);
    padding: 0.5rem 1.25rem;
    margin-right: 0.5rem;
    margin-bottom: 0.5rem;
    font-weight: 500;
    transition: var(--transition);
}
.nav-pills .nav-link:hover {
    background: var(--color-surface-hover);
    color: var(--color-text);
}
.nav-pills .nav-link.active {
    background: var(--gradient-primary);
    border-color: transparent;
    color: white;
}
.nav-pills .nav-link i {
    margin-right: 0.35rem;
}
.tab-content {
    min-height: 400px;
}
.score-bar-item {
    margin-bottom: 1rem;
}
.score-bar-item .bar-label {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.35rem;
    font-size: 0.9rem;
}
.score-bar-item .bar-label span:first-child {
    color: var(--color-text-secondary);
}
.score-bar-item .bar-label span:last-child {
    font-weight: 700;
}
.score-bar-item .progress {
    height: 8px;
}
.stat-item {
    display: flex;
    justify-content: space-between;
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--color-border);
}
.stat-item:last-child {
    border-bottom: none;
}
.stat-item .stat-label {
    color: var(--color-text-secondary);
}
.stat-item .stat-value {
    font-weight: 700;
}
.issue-list-item {
    padding: 0.75rem;
    margin-bottom: 0.5rem;
    background: var(--color-surface);
    border-radius: var(--radius-sm);
    border-left: 3px solid;
}
.issue-list-item.critical { border-left-color: var(--color-danger); }
.issue-list-item.major { border-left-color: var(--color-warning); }
.issue-list-item.minor { border-left-color: var(--color-info); }
.positive-item, .negative-item {
    padding: 0.5rem 0;
    display: flex;
    align-items: flex-start;
    gap: 0.5rem;
}
.positive-item i { color: var(--color-success); }
.negative-item i { color: var(--color-danger); }
.positive-item span, .negative-item span {
    font-size: 0.9rem;
    color: var(--color-text-secondary);
}
.hr-verdict-box {
    padding: 1.25rem;
    border-radius: var(--radius-md);
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
}
.hr-verdict-box.positive {
    background: rgba(16, 185, 129, 0.1);
    border: 1px solid rgba(16, 185, 129, 0.2);
}
.hr-verdict-box.negative {
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.2);
}
.hr-verdict-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    flex-shrink: 0;
}
.hr-verdict-box.positive .hr-verdict-icon {
    background: rgba(16, 185, 129, 0.2);
    color: var(--color-success);
}
.hr-verdict-box.negative .hr-verdict-icon {
    background: rgba(239, 68, 68, 0.2);
    color: var(--color-danger);
}
.rewritten-section {
    padding: 1.5rem;
    margin-bottom: 1rem;
    background: var(--color-surface);
    border-radius: var(--radius-md);
    border: 1px solid var(--color-border);
}
.rewritten-section h6 {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 1rem;
}
.rewritten-compare {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}
@media (max-width: 767.98px) {
    .rewritten-compare { grid-template-columns: 1fr; }
}
.rewritten-box {
    padding: 1rem;
    border-radius: var(--radius-sm);
    font-size: 0.9rem;
    line-height: 1.6;
}
.rewritten-box.original {
    background: rgba(239, 68, 68, 0.05);
    border: 1px solid rgba(239, 68, 68, 0.2);
}
.rewritten-box.improved {
    background: rgba(16, 185, 129, 0.05);
    border: 1px solid rgba(16, 185, 129, 0.2);
}
.rewritten-box small {
    font-weight: 600;
    text-transform: uppercase;
    display: block;
    margin-bottom: 0.5rem;
}
.rewritten-box.original small { color: var(--color-danger); }
.rewritten-box.improved small { color: var(--color-success); }
.rewritten-box p {
    color: var(--color-text-secondary);
    margin: 0;
    white-space: pre-line;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get analysis data
    let analysisData = null;
    
    try {
        analysisData = JSON.parse(sessionStorage.getItem('resumeAnalysis'));
    } catch(e) {}
    
    if (!analysisData) {
        // Generate default analysis for demo
        analysisData = generateDefaultAnalysis();
    }
    
    renderDashboard(analysisData);
    initTabs();
});

function generateDefaultAnalysis() {
    const scores = {
        ats: 72, recruiter: 68, grammar: 85, formatting: 78,
        keywords: 65, skills: 75, projects: 60, experience: 70,
        education: 82, achievements: 55, readability: 80, professionalism: 78
    };
    
    const overall = Math.round(
        scores.ats * 0.20 + scores.grammar * 0.12 + scores.formatting * 0.10 +
        scores.skills * 0.10 + scores.experience * 0.12 + scores.education * 0.06 +
        scores.projects * 0.06 + scores.achievements * 0.05 + scores.readability * 0.04 +
        scores.professionalism * 0.03 + scores.keywords * 0.12
    );
    
    return {
        success: true, overall_score: overall,
        overall_label: overall >= 80 ? 'Very Good' : overall >= 70 ? 'Good' : overall >= 60 ? 'Average' : 'Needs Work',
        overall_color: overall >= 80 ? 'success' : overall >= 60 ? 'warning' : 'danger',
        scores: scores,
        probabilities: { interview: 62, hiring: 28 },
        ats: {
            ats_score: scores.ats,
            issues: [
                { type: 'critical', title: 'Missing Quantified Achievements', description: 'Your resume lacks numerical data showing impact.', impact: 'ATS and recruiters look for measurable results.', fix: 'Add numbers: percentages, dollar amounts, team sizes.' },
                { type: 'major', title: 'Low Keyword Density', description: 'Your resume needs more industry-relevant keywords.', impact: 'May not match job descriptions effectively.', fix: 'Include relevant technical and soft skills keywords.' },
                { type: 'minor', title: 'Format Optimization', description: 'Minor formatting improvements can help ATS parsing.', impact: 'Slight improvement in ATS compatibility.', fix: 'Use consistent bullet points and standard date formats.' }
            ],
            ats_details: { found_sections: ['Contact', 'Experience', 'Education', 'Skills', 'Summary'], missing_sections: ['Projects'], found_keywords: ['javascript', 'python', 'react', 'node.js', 'aws', 'docker', 'git', 'sql'] }
        },
        grammar: { score: scores.grammar, issues: [{ message: 'Weak phrases like "responsible for" detected', severity: 'major' }, { message: 'Consider using more action verbs', severity: 'minor' }], issue_count: 2 },
        formatting: { score: scores.formatting, issues: ['Inconsistent bullet point styles', 'Consider adding more white space'] },
        sections: { score: 85, found: ['contact', 'summary', 'experience', 'education', 'skills'], missing: ['projects', 'certifications'] },
        skills: { score: scores.skills, found: ['javascript', 'python', 'react', 'node.js', 'aws', 'docker', 'git', 'sql'], count: 8 },
        experience: { score: scores.experience, details: ['No quantified achievements in experience'] },
        education: { score: scores.education, details: [] },
        projects: { score: scores.projects, details: ['No projects section found'] },
        achievements: { score: scores.achievements, details: ['Limited achievements mentioned'] },
        readability: { score: scores.readability, details: [] },
        professionalism: { score: scores.professionalism, details: [] },
        suggestions: [
            { category: 'Professional Summary', icon: 'bi-person-badge', current: 'No professional summary found or very brief', improved: 'Results-driven software engineer with 5+ years building scalable applications. Led teams delivering projects that increased revenue by 40%.', reason: 'A strong summary immediately communicates your value.' },
            { category: 'Work Experience', icon: 'bi-briefcase', current: 'Responsible for developing features', improved: 'Engineered 15+ features improving page load by 45% and engagement by 30%.', reason: 'Quantified achievements demonstrate real impact.' },
            { category: 'Action Verbs', icon: 'bi-lightning', current: 'Helped, Worked on, Assisted', improved: 'Architected, Spearheaded, Orchestrated, Optimized', reason: 'Strong verbs make achievements compelling.' }
        ],
        rewritten: {
            summary: { original: '[Extracted from your resume]', improved: 'Innovative software engineer with 5+ years delivering enterprise solutions. Led cross-functional teams achieving measurable business outcomes.', note: 'Customize with your specific achievements' },
            experience: { original: '[Extracted from your resume]', improved: '• Architected microservices serving 1M+ daily users at 99.99% uptime\n• Led 8 engineers to deliver $2M project ahead of schedule\n• Optimized databases reducing response time by 60%', note: 'Replace with your actual achievements' }
        },
        hr_feedback: {
            would_shortlist: true, would_interview: false,
            positive_points: ['Relevant technical skills', 'Clear work history', 'Professional formatting'],
            negative_points: ['Needs more quantified achievements', 'Could improve keyword optimization'],
            reason: 'Shows potential but needs stronger impact metrics to stand out.'
        },
        keywords: {
            found: ['javascript', 'python', 'react', 'node.js', 'aws', 'docker'],
            found_soft: ['leadership', 'communication', 'teamwork'],
            missing_technical: ['kubernetes', 'terraform', 'graphql', 'typescript'],
            missing_soft: ['problem-solving', 'mentoring', 'strategic-thinking'],
            suggested: ['kubernetes', 'terraform', 'problem-solving']
        },
        text_stats: { word_count: 425, line_count: 42, char_count: 2850, avg_words_per_line: 10.1, avg_word_length: 5.2 }
    };
}

function renderDashboard(data) {
    // Date
    document.getElementById('analysisDate').textContent = 'Analyzed on ' + new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
    
    // Overall score
    const circumference = 2 * Math.PI * 15.9155;
    const fillAmount = (data.overall_score / 100) * circumference;
    document.getElementById('overallFill').style.strokeDasharray = fillAmount + ', ' + circumference;
    document.getElementById('overallFill').style.stroke = data.overall_color === 'success' ? '#10b981' : data.overall_color === 'warning' ? '#f59e0b' : '#ef4444';
    document.getElementById('overallScoreNum').textContent = data.overall_score;
    document.getElementById('overallLabel').textContent = data.overall_label;
    
    // Score cards
    document.getElementById('atsScore').textContent = data.scores.ats;
    document.getElementById('recruiterScore').textContent = data.scores.recruiter;
    document.getElementById('interviewProb').textContent = data.probabilities.interview + '%';
    document.getElementById('hiringProb').textContent = data.probabilities.hiring + '%';
    
    // Score breakdown
    const breakdown = document.getElementById('scoreBreakdown');
    const scoreLabels = { ats: 'ATS Score', grammar: 'Grammar', formatting: 'Formatting', keywords: 'Keywords', skills: 'Skills', experience: 'Experience', education: 'Education', projects: 'Projects', achievements: 'Achievements', readability: 'Readability', professionalism: 'Professionalism' };
    
    let breakdownHtml = '';
    for (const [key, label] of Object.entries(scoreLabels)) {
        const score = data.scores[key];
        const color = score >= 80 ? 'bg-success' : score >= 60 ? 'bg-warning' : 'bg-danger';
        breakdownHtml += `<div class="score-bar-item"><div class="bar-label"><span>${label}</span><span>${score}%</span></div><div class="progress"><div class="progress-bar ${color}" style="width: 0%" data-target="${score}"></div></div></div>`;
    }
    breakdown.innerHTML = breakdownHtml;
    
    // Animate progress bars
    setTimeout(function() {
        breakdown.querySelectorAll('.progress-bar').forEach(function(bar) {
            bar.style.width = bar.getAttribute('data-target') + '%';
        });
    }, 300);
    
    // Pie chart
    const pieData = [
        { label: 'ATS', value: data.scores.ats, color: '#6366f1' },
        { label: 'Grammar', value: data.scores.grammar, color: '#10b981' },
        { label: 'Skills', value: data.scores.skills, color: '#06b6d4' },
        { label: 'Experience', value: data.scores.experience, color: '#f59e0b' },
        { label: 'Other', value: Math.round((data.scores.formatting + data.scores.education + data.scores.readability) / 3), color: '#a855f7' }
    ];
    
    let total = pieData.reduce((s, d) => s + d.value, 0);
    let gradientParts = [], currentPct = 0;
    pieData.forEach(d => {
        const nextPct = currentPct + (d.value / total) * 100;
        gradientParts.push(d.color + ' ' + currentPct + '% ' + nextPct + '%');
        currentPct = nextPct;
    });
    
    document.getElementById('scorePieChart').innerHTML = `
        <div class="d-flex align-items-center gap-3">
            <div style="width:140px;height:140px;border-radius:50%;background:conic-gradient(${gradientParts.join(',')});flex-shrink:0;"></div>
            <div>${pieData.map(d => `<div class="d-flex align-items-center gap-2 mb-2"><div style="width:12px;height:12px;border-radius:3px;background:${d.color};"></div><small class="text-secondary">${d.label}: <strong>${d.value}%</strong></small></div>`).join('')}</div>
        </div>`;
    
    // Issues
    renderIssues(data.ats.issues || []);
    
    // Suggestions
    renderSuggestions(data.suggestions || []);
    
    // Rewritten
    renderRewritten(data.rewritten || {});
    
    // Keywords
    renderKeywords(data.keywords || {});
    
    // HR Feedback
    renderHRFeedback(data.hr_feedback || {}, data.text_stats || {});
}

function renderIssues(issues) {
    const critical = issues.filter(i => i.type === 'critical');
    const major = issues.filter(i => i.type === 'major');
    const minor = issues.filter(i => i.type === 'minor');
    
    document.getElementById('criticalIssues').innerHTML = critical.length ? critical.map(i => `<div class="issue-list-item critical"><strong>${i.title}</strong><p class="mb-1 text-secondary">${i.description}</p><small class="text-success"><i class="bi bi-lightbulb"></i> ${i.fix}</small></div>`).join('') : '<p class="text-secondary">No critical issues found!</p>';
    
    document.getElementById('majorIssues').innerHTML = major.length ? major.map(i => `<div class="issue-list-item major"><strong>${i.title}</strong><p class="mb-1 text-secondary">${i.description}</p><small class="text-success"><i class="bi bi-lightbulb"></i> ${i.fix}</small></div>`).join('') : '<p class="text-secondary">No major issues found!</p>';
    
    document.getElementById('minorIssues').innerHTML = minor.length ? minor.map(i => `<div class="issue-list-item minor"><strong>${i.title}</strong><p class="mb-1 text-secondary">${i.description}</p><small class="text-success"><i class="bi bi-lightbulb"></i> ${i.fix}</small></div>`).join('') : '<p class="text-secondary">No minor issues found!</p>';
}

function renderSuggestions(suggestions) {
    document.getElementById('suggestionsList').innerHTML = suggestions.map(s => `
        <div class="glass-card suggestion-card">
            <div class="suggestion-header">
                <div class="suggestion-icon"><i class="bi ${s.icon}"></i></div>
                <span class="suggestion-title">${s.category}</span>
            </div>
            <div class="suggestion-comparison">
                <div class="rewritten-box original"><small>Current Version</small><p>${s.current}</p></div>
                <div class="rewritten-box improved"><small>Suggested Version</small><p>${s.improved}</p></div>
            </div>
            <div class="suggestion-reason"><i class="bi bi-info-circle"></i> ${s.reason}</div>
        </div>`).join('');
}

function renderRewritten(rewritten) {
    let html = '';
    for (const [key, section] of Object.entries(rewritten)) {
        html += `<div class="rewritten-section">
            <h6><i class="bi bi-pen"></i> ${key.charAt(0).toUpperCase() + key.slice(1)}</h6>
            <div class="rewritten-compare">
                <div class="rewritten-box original"><small>Your Version</small><p>${section.original}</p></div>
                <div class="rewritten-box improved"><small>Improved Version</small><p>${section.improved}</p></div>
            </div>
            ${section.note ? `<small class="text-secondary d-block mt-2"><i class="bi bi-info-circle"></i> ${section.note}</small>` : ''}
        </div>`;
    }
    document.getElementById('rewrittenContent').innerHTML = html || '<p class="text-secondary">No rewritten content available.</p>';
}

function renderKeywords(keywords) {
    document.getElementById('foundKeywords').innerHTML = (keywords.found || []).map(k => `<span class="keyword-tag present"><i class="bi bi-check"></i> ${k}</span>`).join('') || '<p class="text-secondary">No keywords detected.</p>';
    
    document.getElementById('missingKeywords').innerHTML = (keywords.missing_technical || []).concat(keywords.missing_soft || []).map(k => `<span class="keyword-tag missing"><i class="bi bi-x"></i> ${k}</span>`).join('') || '<p class="text-secondary">No missing keywords!</p>';
    
    document.getElementById('suggestedKeywords').innerHTML = (keywords.suggested || []).map(k => `<span class="keyword-tag suggested"><i class="bi bi-plus"></i> ${k}</span>`).join('') || '<p class="text-secondary">No suggestions.</p>';
}

function renderHRFeedback(hr, stats) {
    document.getElementById('hrVerdict').innerHTML = `
        <div class="hr-verdict-box ${hr.would_shortlist ? 'positive' : 'negative'}">
            <div class="hr-verdict-icon"><i class="bi ${hr.would_shortlist ? 'bi-check-circle' : 'bi-x-circle'}"></i></div>
            <div><h5>${hr.would_shortlist ? 'Would Shortlist' : 'Would Not Shortlist'}</h5><p>${hr.reason}</p></div>
        </div>
        <div class="hr-verdict-box ${hr.would_interview ? 'positive' : 'negative'}">
            <div class="hr-verdict-icon"><i class="bi ${hr.would_interview ? 'bi-check-circle' : 'bi-x-circle'}"></i></div>
            <div><h5>${hr.would_interview ? 'Would Interview' : 'Would Not Interview'}</h5><p>${hr.would_interview ? 'This resume meets the threshold for an interview call.' : 'This resume needs improvement before an interview would be offered.'}</p></div>
        </div>`;
    
    document.getElementById('positivePoints').innerHTML = (hr.positive_points || []).map(p => `<li class="positive-item"><i class="bi bi-check-circle-fill"></i><span>${p}</span></li>`).join('');
    document.getElementById('negativePoints').innerHTML = (hr.negative_points || []).map(p => `<li class="negative-item"><i class="bi bi-x-circle-fill"></i><span>${p}</span></li>`).join('');
    
    document.getElementById('textStats').innerHTML = `
        <div class="stat-item"><span class="stat-label">Words</span><span class="stat-value">${stats.word_count || 0}</span></div>
        <div class="stat-item"><span class="stat-label">Lines</span><span class="stat-value">${stats.line_count || 0}</span></div>
        <div class="stat-item"><span class="stat-label">Characters</span><span class="stat-value">${stats.char_count || 0}</span></div>
        <div class="stat-item"><span class="stat-label">Avg Words/Line</span><span class="stat-value">${stats.avg_words_per_line || 0}</span></div>
        <div class="stat-item"><span class="stat-label">Avg Word Length</span><span class="stat-value">${stats.avg_word_length || 0}</span></div>`;
}

function initTabs() {
    document.querySelectorAll('[data-tab]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelectorAll('[data-tab]').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-pane').forEach(t => { t.classList.remove('show', 'active'); });
            
            this.classList.add('active');
            const tabId = this.getAttribute('data-tab') + 'Tab';
            document.getElementById(tabId).classList.add('show', 'active');
        });
    });
}

function downloadReport() {
    const data = JSON.parse(sessionStorage.getItem('resumeAnalysis')) || generateDefaultAnalysis();
    
    let reportHtml = `<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Resume Analysis Report</title>
    <style>body{font-family:Arial,sans-serif;max-width:800px;margin:0 auto;padding:20px;color:#333}
    h1{color:#6366f1;border-bottom:2px solid #6366f1;padding-bottom:10px}
    h2{color:#555;margin-top:30px}
    .score-box{display:inline-block;padding:15px 25px;border-radius:10px;margin:5px;font-size:1.2em;font-weight:bold}
    .good{background:#d4edda;color:#155724}.avg{background:#fff3cd;color:#856404}.poor{background:#f8d7da;color:#721c24}
    table{width:100%;border-collapse:collapse;margin:15px 0}th,td{padding:10px;border:1px solid #ddd;text-align:left}
    th{background:#f5f5f5}.issue{padding:10px;margin:5px 0;border-left:3px solid}
    .critical{border-color:#dc3545;background:#f8d7da}.major{border-color:#ffc107;background:#fff3cd}
    .minor{border-color:#17a2b8;background:#d1ecf1}.keyword{display:inline-block;padding:5px 12px;margin:3px;
    border-radius:20px;font-size:0.85em}.found{background:#d4edda;color:#155724}.missing{background:#f8d7da;color:#721c24}
    </style></head><body>
    <h1>Resume Analysis Report</h1>
    <p>Generated on ${new Date().toLocaleDateString()}</p>
    <h2>Overall Score: ${data.overall_score}/100 (${data.overall_label})</h2>
    <div>
        <div class="score-box ${data.scores.ats >= 70 ? 'good' : data.scores.ats >= 50 ? 'avg' : 'poor'}">ATS: ${data.scores.ats}%</div>
        <div class="score-box ${data.scores.grammar >= 70 ? 'good' : data.scores.grammar >= 50 ? 'avg' : 'poor'}">Grammar: ${data.scores.grammar}%</div>
        <div class="score-box ${data.scores.skills >= 70 ? 'good' : data.scores.skills >= 50 ? 'avg' : 'poor'}">Skills: ${data.scores.skills}%</div>
        <div class="score-box ${data.scores.experience >= 70 ? 'good' : data.scores.experience >= 50 ? 'avg' : 'poor'}">Experience: ${data.scores.experience}%</div>
    </div>
    <h2>Issues Found</h2>
    ${(data.ats.issues || []).map(i => `<div class="issue ${i.type}"><strong>${i.title}</strong><p>${i.description}</p><em>Fix: ${i.fix}</em></div>`).join('')}
    <h2>Suggestions</h2>
    ${(data.suggestions || []).map(s => `<div style="margin:10px 0;padding:15px;border:1px solid #ddd;border-radius:8px"><strong>${s.category}</strong><p><em>Current:</em> ${s.current}</p><p><em>Suggested:</em> ${s.improved}</p></div>`).join('')}
    <h2>HR Feedback</h2>
    <p><strong>Shortlist:</strong> ${data.hr_feedback.would_shortlist ? 'Yes' : 'No'}</p>
    <p><strong>Interview:</strong> ${data.hr_feedback.would_interview ? 'Yes' : 'No'}</p>
    <p>${data.hr_feedback.reason}</p>
    <h2>Keywords</h2>
    <p><strong>Found:</strong> ${(data.keywords.found || []).map(k => `<span class="keyword found">${k}</span>`).join(' ')}</p>
    <p><strong>Missing:</strong> ${(data.keywords.missing_technical || []).map(k => `<span class="keyword missing">${k}</span>`).join(' ')}</p>
    </body></html>`;
    
    const blob = new Blob([reportHtml], { type: 'text/html' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'resume-analysis-report.html';
    a.click();
    URL.revokeObjectURL(url);
    showToast('Report downloaded successfully!', 'success');
}
</script>

<?php require_once 'includes/footer.php'; ?>