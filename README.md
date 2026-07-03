# AI Resume Reviewer

A free, client-side resume analysis tool that provides ATS scoring, grammar checking, keyword optimization, and professional feedback — all running entirely in your browser.

## Features

- **ATS Compatibility Score** (0-100) — Check how well your resume passes Applicant Tracking Systems
- **Grammar & Spelling Check** — Identify and fix writing errors
- **Keyword Optimization** — Find missing industry keywords
- **Resume Rewriter** — Get improved versions of your content
- **HR Feedback** — Know if you'd be shortlisted or interviewed
- **Visual Dashboard** — Charts, progress bars, and color-coded scoring
- **Report Download** — Save your analysis as HTML

## Supported Formats

- PDF (via pdf.js)
- DOCX (via mammoth.js)
- TXT (native)
- PNG/JPG (via Tesseract.js OCR)

## How It Works

1. Upload your resume (drag & drop or browse)
2. Text is extracted client-side using browser APIs
3. Analysis runs entirely in JavaScript — no server needed
4. View your scores, issues, suggestions, and rewritten content
5. Download or print your report

## Tech Stack

- HTML5, CSS3, Bootstrap 5
- Vanilla JavaScript (no frameworks)
- pdf.js (PDF parsing)
- mammoth.js (DOCX parsing)
- Tesseract.js (OCR for images)

## Privacy

All processing happens in your browser. Your resume data **never** leaves your device and is **never** stored on any server.

## Deployment

### GitHub Pages

1. Fork or clone this repository
2. Go to Settings → Pages
3. Select "Deploy from a branch"
4. Choose `main` branch and `/ (root)` folder
5. Your site will be live at `https://username.github.io/ai-resume-reviewer/`

### Local Development

Simply open `index.html` in a modern browser. No build step required.

## License

MIT License
