<?php
/**
 * AI Resume Reviewer - Contact Page
 */
$pageTitle = 'Contact Us - AI Resume Reviewer';
require_once 'includes/header.php';
?>

<section class="contact-section">
    <div class="container">
        <div class="section-header text-center mb-5">
            <span class="section-badge"><i class="bi bi-envelope"></i> Contact</span>
            <h1 class="section-title">Get In <span class="text-gradient">Touch</span></h1>
            <p class="section-subtitle">Have questions, feedback, or suggestions? We'd love to hear from you.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="glass-card contact-form-card">
                    <h4 class="mb-4"><i class="bi bi-chat-dots"></i> Send us a Message</h4>
                    <form onsubmit="handleContactForm(event)">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" placeholder="John Doe" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" placeholder="john@example.com" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Subject</label>
                                <select class="form-control" required>
                                    <option value="">Select a topic...</option>
                                    <option>General Inquiry</option>
                                    <option>Bug Report</option>
                                    <option>Feature Request</option>
                                    <option>Feedback</option>
                                    <option>Partnership</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Message</label>
                                <textarea class="form-control" rows="5" placeholder="Write your message here..." required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-send"></i> Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="col-lg-5">
                <div class="glass-card contact-info-card">
                    <h4 class="mb-4"><i class="bi bi-info-circle"></i> Contact Info</h4>
                    
                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="bi bi-envelope"></i></div>
                        <div class="contact-info-text">
                            <h5>Email</h5>
                            <p>support@airesumereviewer.com</p>
                        </div>
                    </div>
                    
                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="bi bi-globe"></i></div>
                        <div class="contact-info-text">
                            <h5>Website</h5>
                            <p>www.airesumereviewer.com</p>
                        </div>
                    </div>
                    
                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="bi bi-clock"></i></div>
                        <div class="contact-info-text">
                            <h5>Response Time</h5>
                            <p>Within 24-48 hours</p>
                        </div>
                    </div>
                    
                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="bi bi-geo-alt"></i></div>
                        <div class="contact-info-text">
                            <h5>Location</h5>
                            <p>Available worldwide</p>
                        </div>
                    </div>
                    
                    <hr style="border-color: var(--color-border);">
                    
                    <h5 class="mb-3">Follow Us</h5>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="social-link"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="social-link"><i class="bi bi-github"></i></a>
                        <a href="#" class="social-link"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
