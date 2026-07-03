<?php
$pageTitle = 'FAQ - AI Resume Reviewer';
require_once 'includes/header.php';
?>

<section class="faq-section">
    <div class="container">
        <div class="section-header text-center mb-5">
            <span class="section-badge"><i class="bi bi-question-circle"></i> FAQ</span>
            <h1 class="section-title">Frequently Asked <span class="text-gradient">Questions</span></h1>
            <p class="section-subtitle">Find answers to common questions about our resume analysis tool.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h4 class="mb-3"><i class="bi bi-info-circle text-primary"></i> General</h4>
                <div class="mb-4">
                    <div class="faq-item">
                        <button class="faq-question collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                            <span>What is AI Resume Reviewer?</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <div id="faq1" class="collapse" data-bs-parent="#faqAccordion">
                            <div class="faq-answer">AI Resume Reviewer is a free online tool that analyzes your resume for ATS compatibility, grammar errors, formatting issues, keyword optimization, and provides professional feedback to help you land more interviews.</div>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                            <span>Is it really free?</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <div id="faq2" class="collapse" data-bs-parent="#faqAccordion">
                            <div class="faq-answer">Yes! AI Resume Reviewer is 100% free. There are no hidden charges, no premium plans, and no sign-up required. All features are available to everyone.</div>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                            <span>Is my resume data safe?</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <div id="faq3" class="collapse" data-bs-parent="#faqAccordion">
                            <div class="faq-answer">Absolutely. Your resume is processed locally and is never stored permanently on our servers. Once the analysis is complete, your file is automatically deleted.</div>
                        </div>
                    </div>
                </div>

                <h4 class="mb-3"><i class="bi bi-gear text-primary"></i> Features</h4>
                <div class="mb-4">
                    <div class="faq-item">
                        <button class="faq-question collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                            <span>What file formats are supported?</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <div id="faq4" class="collapse" data-bs-parent="#faqAccordion">
                            <div class="faq-answer">We support PDF, DOCX, DOC, TXT, PNG, JPG, and JPEG files. The maximum file size is 5MB. For best results, we recommend using PDF or DOCX format.</div>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                            <span>What does the ATS score mean?</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <div id="faq5" class="collapse" data-bs-parent="#faqAccordion">
                            <div class="faq-answer">The ATS (Applicant Tracking System) score measures how well your resume will perform when scanned by automated systems used by 98% of Fortune 500 companies. A higher score means better chances of passing the initial screening.</div>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                            <span>How accurate is the analysis?</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <div id="faq6" class="collapse" data-bs-parent="#faqAccordion">
                            <div class="faq-answer">Our rule-based engine uses industry-standard patterns and best practices to provide accurate analysis. When AI enhancement is enabled, the analysis becomes even more sophisticated and nuanced.</div>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq7">
                            <span>Can I download the analysis report?</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <div id="faq7" class="collapse" data-bs-parent="#faqAccordion">
                            <div class="faq-answer">Yes! You can download a comprehensive HTML report of your analysis. You can also print it directly from your browser for offline reference.</div>
                        </div>
                    </div>
                </div>

                <h4 class="mb-3"><i class="bi bi-shield-check text-primary"></i> ATS &amp; Scoring</h4>
                <div class="mb-4">
                    <div class="faq-item">
                        <button class="faq-question collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq8">
                            <span>What is an ATS system?</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <div id="faq8" class="collapse" data-bs-parent="#faqAccordion">
                            <div class="faq-answer">An Applicant Tracking System (ATS) is software used by employers to manage job applications. It scans, parses, and ranks resumes before a human ever sees them. 98% of Fortune 500 companies use ATS.</div>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq9">
                            <span>What score should I aim for?</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <div id="faq9" class="collapse" data-bs-parent="#faqAccordion">
                            <div class="faq-answer">We recommend aiming for an overall score of 80+ and an ATS score of 75+. Resumes scoring above 80 are considered "Very Good" and have a significantly higher chance of passing ATS screening.</div>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq10">
                            <span>How can I improve my ATS score?</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <div id="faq10" class="collapse" data-bs-parent="#faqAccordion">
                            <div class="faq-answer">Key tips: Use standard section headers (Experience, Education, Skills), include relevant keywords from the job description, use bullet points, avoid tables/graphics, save as PDF/DOCX, and quantify your achievements with numbers.</div>
                        </div>
                    </div>
                </div>

                <h4 class="mb-3"><i class="bi bi-cpu text-primary"></i> Technical</h4>
                <div class="mb-4">
                    <div class="faq-item">
                        <button class="faq-question collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq11">
                            <span>Does this require an internet connection?</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <div id="faq11" class="collapse" data-bs-parent="#faqAccordion">
                            <div class="faq-answer">Yes, an internet connection is required to access the website and perform analysis. However, all processing happens in real-time and your data is never stored.</div>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq12">
                            <span>How does the AI enhancement work?</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <div id="faq12" class="collapse" data-bs-parent="#faqAccordion">
                            <div class="faq-answer">By default, we use a comprehensive rule-based analysis engine. If you configure an API key for Gemini, OpenRouter, or OpenAI, the tool automatically enables AI-enhanced analysis for more sophisticated insights.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
