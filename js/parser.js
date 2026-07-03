/**
 * AI Resume Reviewer - File Parser (Client-Side)
 * Extracts text from PDF, DOCX, TXT, and Images using browser APIs
 * Uses: pdf.js (PDF), mammoth.js (DOCX), FileReader (TXT), Tesseract.js (OCR)
 */

const FileParser = {
    /**
     * Extract text from any supported file
     */
    async extractText(file) {
        const ext = file.name.split('.').pop().toLowerCase();

        switch (ext) {
            case 'txt':
                return await this.extractFromTxt(file);
            case 'pdf':
                return await this.extractFromPdf(file);
            case 'docx':
                return await this.extractFromDocx(file);
            case 'png':
            case 'jpg':
            case 'jpeg':
                return await this.extractFromImage(file);
            default:
                throw new Error('Unsupported file type: ' + ext);
        }
    },

    /**
     * Extract text from TXT file
     */
    async extractFromTxt(file) {
        return new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.onload = (e) => {
                const text = e.target.result;
                if (!text || text.trim().length === 0) {
                    reject(new Error('File appears to be empty'));
                    return;
                }
                resolve({
                    success: true,
                    text: text,
                    length: text.length,
                    method: 'filereader'
                });
            };
            reader.onerror = () => reject(new Error('Failed to read file'));
            reader.readAsText(file);
        });
    },

    /**
     * Extract text from PDF using pdf.js
     */
    async extractFromPdf(file) {
        try {
            // Load pdf.js from CDN if not already loaded
            if (typeof pdfjsLib === 'undefined') {
                await this.loadScript('https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js');
                pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
            }

            const arrayBuffer = await file.arrayBuffer();
            const pdf = await pdfjsLib.getDocument({ data: arrayBuffer }).promise;

            let fullText = '';

            for (let i = 1; i <= pdf.numPages; i++) {
                const page = await pdf.getPage(i);
                const textContent = await page.getTextContent();
                const pageText = textContent.items.map(item => item.str).join(' ');
                fullText += pageText + '\n';
            }

            fullText = fullText.trim();

            if (fullText.length === 0) {
                return {
                    success: true,
                    text: '[PDF content detected but text extraction returned empty. Please try converting to TXT or use a different PDF.]',
                    length: 0,
                    method: 'pdfjs_empty',
                    warning: 'No text content found in PDF'
                };
            }

            return {
                success: true,
                text: fullText,
                length: fullText.length,
                method: 'pdfjs'
            };
        } catch (error) {
            console.error('PDF extraction error:', error);
            return {
                success: true,
                text: '[PDF extraction failed. Please convert to TXT format and try again.]',
                length: 0,
                method: 'pdfjs_error',
                warning: error.message
            };
        }
    },

    /**
     * Extract text from DOCX using mammoth.js
     */
    async extractFromDocx(file) {
        try {
            // Load mammoth.js from CDN if not already loaded
            if (typeof mammoth === 'undefined') {
                await this.loadScript('https://cdnjs.cloudflare.com/ajax/libs/mammoth/1.6.0/mammoth.browser.min.js');
            }

            const arrayBuffer = await file.arrayBuffer();
            const result = await mammoth.extractRawText({ arrayBuffer: arrayBuffer });

            let text = result.value || '';

            if (text.trim().length === 0) {
                return {
                    success: true,
                    text: '[DOCX file parsed but no text content found.]',
                    length: 0,
                    method: 'mammoth_empty',
                    warning: 'Empty DOCX content'
                };
            }

            return {
                success: true,
                text: text,
                length: text.length,
                method: 'mammoth'
            };
        } catch (error) {
            console.error('DOCX extraction error:', error);
            return {
                success: true,
                text: '[DOCX extraction failed. Please convert to TXT format and try again.]',
                length: 0,
                method: 'mammoth_error',
                warning: error.message
            };
        }
    },

    /**
     * Extract text from image using Tesseract.js OCR
     */
    async extractFromImage(file) {
        try {
            // Load Tesseract.js from CDN if not already loaded
            if (typeof Tesseract === 'undefined') {
                await this.loadScript('https://cdnjs.cloudflare.com/ajax/libs/tesseract.js/5.0.4/tesseract.min.js');
            }

            const result = await Tesseract.recognize(file, 'eng', {
                logger: m => {
                    if (m.status === 'recognizing text') {
                        const event = new CustomEvent('ocr-progress', { detail: m.progress });
                        window.dispatchEvent(event);
                    }
                }
            });

            const text = result.data.text || '';

            if (text.trim().length === 0) {
                return {
                    success: true,
                    text: '[Image processed but no text detected. The image may be too low quality or contain no readable text.]',
                    length: 0,
                    method: 'tesseract_empty',
                    warning: 'No text detected in image'
                };
            }

            return {
                success: true,
                text: text,
                length: text.length,
                method: 'tesseract'
            };
        } catch (error) {
            console.error('OCR extraction error:', error);
            return {
                success: true,
                text: '[OCR extraction failed. Please upload a text-based resume (PDF, DOCX, or TXT) for best results.]',
                length: 0,
                method: 'tesseract_error',
                warning: error.message
            };
        }
    },

    /**
     * Dynamically load a script from CDN
     */
    loadScript(src) {
        return new Promise((resolve, reject) => {
            // Check if already loaded
            const existing = document.querySelector(`script[src="${src}"]`);
            if (existing) {
                resolve();
                return;
            }

            const script = document.createElement('script');
            script.src = src;
            script.onload = resolve;
            script.onerror = () => reject(new Error('Failed to load script: ' + src));
            document.head.appendChild(script);
        });
    },

    /**
     * Get file extension
     */
    getExtension(filename) {
        return filename.split('.').pop().toLowerCase();
    },

    /**
     * Check if file type is supported
     */
    isSupported(filename) {
        const ext = this.getExtension(filename);
        return ['pdf', 'docx', 'doc', 'txt', 'png', 'jpg', 'jpeg'].includes(ext);
    },

    /**
     * Get file type category
     */
    getFileCategory(filename) {
        const ext = this.getExtension(filename);
        if (['png', 'jpg', 'jpeg'].includes(ext)) return 'image';
        if (ext === 'pdf') return 'pdf';
        if (['docx', 'doc'].includes(ext)) return 'word';
        if (ext === 'txt') return 'text';
        return 'unknown';
    }
};

if (typeof module !== 'undefined') module.exports = FileParser;
