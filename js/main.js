/**
 * AI Resume Reviewer - Main JavaScript (Client-Side)
 * Handles navigation, upload, UI interactions, and analysis display
 */

document.addEventListener('DOMContentLoaded', function() {
    initNavbar();
    initScrollAnimations();
    initToastSystem();
});

/* ============================================================
   NAVIGATION
   ============================================================ */
function initNavbar() {
    const nav = document.getElementById('mainNav');
    if (!nav) return;

    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            nav.classList.add('scrolled');
        } else {
            nav.classList.remove('scrolled');
        }
    });
}

/* ============================================================
   SCROLL ANIMATIONS
   ============================================================ */
function initScrollAnimations() {
    const elements = document.querySelectorAll('[data-aos]');
    if (elements.length === 0) return;

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                const delay = entry.target.getAttribute('data-aos-delay') || 0;
                setTimeout(function() {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }, parseInt(delay));
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    elements.forEach(function(el) {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
}

/* ============================================================
   TOAST NOTIFICATION SYSTEM
   ============================================================ */
let toastContainer;

function initToastSystem() {
    toastContainer = document.getElementById('toastContainer');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toastContainer';
        toastContainer.className = 'toast-container';
        document.body.appendChild(toastContainer);
    }
}

function showToast(message, type, duration) {
    type = type || 'info';
    duration = duration || 5000;

    if (!toastContainer) initToastSystem();

    const icons = {
        success: 'bi bi-check-circle-fill',
        error: 'bi bi-x-circle-fill',
        warning: 'bi bi-exclamation-triangle-fill',
        info: 'bi bi-info-circle-fill'
    };

    const toast = document.createElement('div');
    toast.className = 'custom-toast ' + type;
    toast.innerHTML = `
        <span class="toast-icon"><i class="${icons[type] || icons.info}"></i></span>
        <span class="toast-message">${message}</span>
        <button class="toast-close" onclick="this.parentElement.remove()"><i class="bi bi-x"></i></button>
    `;

    toastContainer.appendChild(toast);

    setTimeout(function() {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(100%)';
        toast.style.transition = 'all 0.3s ease';
        setTimeout(function() { toast.remove(); }, 300);
    }, duration);
}

/* ============================================================
   LOADING SCREEN
   ============================================================ */
function showLoading(message) {
    message = message || 'Analyzing your resume...';

    let overlay = document.getElementById('loadingOverlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.id = 'loadingOverlay';
        overlay.className = 'loading-overlay';
        overlay.innerHTML = `
            <div class="loading-content">
                <div class="loading-spinner"></div>
                <h3 class="loading-text" id="loadingText">${message}</h3>
                <p class="loading-subtext" id="loadingSubtext">This may take a few seconds</p>
                <div class="loading-steps">
                    <div class="loading-step active" id="loadStep1"><i class="bi bi-hourglass-split"></i><span>Extracting text from resume...</span></div>
                    <div class="loading-step" id="loadStep2"><i class="bi bi-hourglass-split"></i><span>Analyzing formatting and structure...</span></div>
                    <div class="loading-step" id="loadStep3"><i class="bi bi-hourglass-split"></i><span>Checking grammar and keywords...</span></div>
                    <div class="loading-step" id="loadStep4"><i class="bi bi-hourglass-split"></i><span>Generating scores and suggestions...</span></div>
                    <div class="loading-step" id="loadStep5"><i class="bi bi-hourglass-split"></i><span>Building your report...</span></div>
                </div>
            </div>
        `;
        document.body.appendChild(overlay);
    }

    overlay.classList.add('active');
    animateLoadingSteps();
}

function animateLoadingSteps() {
    const steps = document.querySelectorAll('.loading-step');
    let currentStep = 0;

    function activateNextStep() {
        if (currentStep > 0) {
            steps[currentStep - 1].classList.remove('active');
            steps[currentStep - 1].classList.add('completed');
            steps[currentStep - 1].querySelector('i').className = 'bi bi-check-circle';
        }
        if (currentStep < steps.length) {
            steps[currentStep].classList.add('active');
            steps[currentStep].querySelector('i').className = 'bi bi-hourglass-split';
            currentStep++;
            setTimeout(activateNextStep, 600 + Math.random() * 500);
        }
    }
    activateNextStep();
}

function hideLoading() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) overlay.classList.remove('active');
}

/* ============================================================
   MAIN UPLOAD & ANALYSIS FLOW (Client-Side)
   ============================================================ */
function initUploadZone() {
    const uploadZone = document.getElementById('uploadZone');
    const fileInput = document.getElementById('fileInput');
    const browseBtn = document.getElementById('browseBtn');

    if (!uploadZone || !fileInput) return;

    browseBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        fileInput.click();
    });

    uploadZone.addEventListener('click', function() {
        fileInput.click();
    });

    fileInput.addEventListener('change', function(e) {
        if (e.target.files.length > 0) {
            processFile(e.target.files[0]);
        }
    });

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
            processFile(e.dataTransfer.files[0]);
        }
    });
}

async function processFile(file) {
    // Validate size (5MB)
    if (file.size > 5 * 1024 * 1024) {
        showToast('File too large. Maximum size is 5MB.', 'error');
        return;
    }

    // Validate type
    if (!FileParser.isSupported(file.name)) {
        showToast('Unsupported file type. Please upload PDF, DOCX, TXT, PNG, or JPG.', 'error');
        return;
    }

    // Update upload zone UI
    const uploadZone = document.getElementById('uploadZone');
    const fileIcon = getFileIcon(file.name);
    const fileSize = formatFileSize(file.size);

    uploadZone.innerHTML = `
        <div class="upload-icon"><i class="${fileIcon}"></i></div>
        <h3 class="upload-title">${escapeHtml(file.name)}</h3>
        <p class="upload-subtitle">${fileSize}</p>
        <div class="upload-formats"><span class="format-badge"><i class="bi bi-check-circle"></i> Ready to analyze</span></div>
    `;
    uploadZone.style.cursor = 'default';

    showLoading();

    try {
        // Step 1: Extract text
        updateLoadingStep(1);
        const extraction = await FileParser.extractText(file);

        // Step 2: Analyze
        updateLoadingStep(2);
        await delay(300);
        updateLoadingStep(3);
        await delay(300);
        updateLoadingStep(4);

        const fileType = FileParser.getExtension(file.name);
        const analysis = ResumeAnalyzer.analyze(extraction.text, fileType);

        // Add extraction info
        analysis.extraction = {
            method: extraction.method,
            text_length: extraction.length,
            warning: extraction.warning || null
        };

        // Step 5: Complete
        updateLoadingStep(5);
        await delay(400);

        // Store results and navigate
        sessionStorage.setItem('resumeAnalysis', JSON.stringify(analysis));
        sessionStorage.setItem('resumeFileName', file.name);
        sessionStorage.setItem('extractedText', extraction.text);

        window.location.href = 'review.html';

    } catch (error) {
        hideLoading();
        showToast('Analysis failed: ' + error.message, 'error');
        console.error('Analysis error:', error);
    }
}

function updateLoadingStep(step) {
    const steps = document.querySelectorAll('.loading-step');
    steps.forEach(function(s, i) {
        s.classList.remove('active', 'completed');
        s.querySelector('i').className = 'bi bi-hourglass-split';
    });

    for (let i = 0; i < step - 1 && i < steps.length; i++) {
        steps[i].classList.add('completed');
        steps[i].querySelector('i').className = 'bi bi-check-circle';
    }

    if (step - 1 < steps.length) {
        steps[step - 1].classList.add('active');
    }
}

function delay(ms) {
    return new Promise(resolve => setTimeout(resolve, ms));
}

/* ============================================================
   UTILITY FUNCTIONS
   ============================================================ */
function getFileIcon(filename) {
    const ext = filename.split('.').pop().toLowerCase();
    const icons = {
        pdf: 'bi bi-file-earmark-pdf',
        docx: 'bi bi-file-earmark-word',
        doc: 'bi bi-file-earmark-word',
        txt: 'bi bi-file-earmark-text',
        png: 'bi bi-file-earmark-image',
        jpg: 'bi bi-file-earmark-image',
        jpeg: 'bi bi-file-earmark-image'
    };
    return icons[ext] || 'bi bi-file-earmark';
}

function formatFileSize(bytes) {
    if (bytes >= 1073741824) return (bytes / 1073741824).toFixed(2) + ' GB';
    if (bytes >= 1048576) return (bytes / 1048576).toFixed(2) + ' MB';
    if (bytes >= 1024) return (bytes / 1024).toFixed(2) + ' KB';
    return bytes + ' B';
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function debounce(func, wait) {
    let timeout;
    return function() {
        const context = this;
        const args = arguments;
        clearTimeout(timeout);
        timeout = setTimeout(function() { func.apply(context, args); }, wait);
    };
}

function smoothScrollTo(elementId) {
    const element = document.getElementById(elementId);
    if (element) element.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

/* ============================================================
   DASHBOARD HELPERS (for review.html)
   ============================================================ */
function animateCircularProgress(element, targetValue) {
    const circle = element.querySelector('.fill');
    if (!circle) return;
    const radius = parseFloat(circle.getAttribute('r'));
    const circumference = 2 * Math.PI * radius;
    circle.style.strokeDasharray = '0, ' + circumference;
    setTimeout(function() {
        const fillAmount = (targetValue / 100) * circumference;
        circle.style.strokeDasharray = fillAmount + ', ' + circumference;
    }, 100);
}

function animateProgressBar(element, targetValue) {
    setTimeout(function() { element.style.width = targetValue + '%'; }, 100);
}

function animateCounter(element, targetValue, suffix) {
    suffix = suffix || '';
    let current = 0;
    const increment = targetValue / 50;
    const timer = setInterval(function() {
        current += increment;
        if (current >= targetValue) { current = targetValue; clearInterval(timer); }
        element.textContent = Math.round(current) + suffix;
    }, 30);
}
