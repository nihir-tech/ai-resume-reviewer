/**
 * AI Resume Reviewer - ATS Scoring Engine (Client-Side JavaScript)
 * Complete rule-based ATS compatibility analysis
 */

const ATSEngine = {
    /**
     * Main ATS analysis function
     */
    analyze(text, fileType = 'pdf') {
        text = text.trim();
        const words = text.split(/\s+/).filter(w => w.length > 0);
        const wordCount = words.length;
        const lines = text.split('\n');

        const results = {
            ats_score: 0,
            parsing_score: 0,
            formatting_score: 0,
            section_score: 0,
            keyword_score: 0,
            issues: [],
            suggestions: [],
            missing_elements: [],
            ats_details: {}
        };

        const fileScore = this.analyzeFileFormat(fileType, results);
        const parsingScore = this.analyzeParsing(text, wordCount, results);
        const formatScore = this.analyzeFormatting(text, lines, wordCount, results);
        const sectionScore = this.analyzeSections(text, results);
        const keywordScore = this.analyzeKeywords(text, results);

        const totalScore = Math.min(100, Math.max(0,
            fileScore + parsingScore + formatScore + sectionScore + keywordScore
        ));

        results.ats_score = Math.round(totalScore);
        results.parsing_score = Math.round(parsingScore * 5);
        results.formatting_score = Math.round(formatScore * 5);
        results.section_score = Math.round(sectionScore * 4);
        results.keyword_score = Math.round(keywordScore * 5);

        return results;
    },

    analyzeFileFormat(fileType, results) {
        const formatRanking = { pdf: 15, docx: 14, doc: 12, txt: 10 };

        if (!formatRanking[fileType]) {
            results.issues.push({
                type: 'critical',
                title: 'Image-based Resume',
                description: 'Your resume appears to be an image file. ATS systems cannot parse image-based resumes.',
                impact: 'ATS will reject your resume entirely',
                fix: 'Convert your resume to PDF or DOCX format'
            });
            return 5;
        }

        if (fileType === 'doc') {
            results.issues.push({
                type: 'minor',
                title: 'Legacy DOC Format',
                description: 'DOC format is older and may cause parsing issues with some ATS systems.',
                impact: 'Minor parsing issues possible',
                fix: 'Save your resume as DOCX or PDF for better compatibility'
            });
        }

        if (fileType === 'txt') {
            results.issues.push({
                type: 'minor',
                title: 'Plain Text Format',
                description: 'TXT format loses all formatting, making it harder to parse sections correctly.',
                impact: 'ATS may not recognize sections properly',
                fix: 'Convert to PDF or DOCX while maintaining structure'
            });
        }

        return formatRanking[fileType] || 5;
    },

    analyzeParsing(text, wordCount, results) {
        let score = 20;

        if (wordCount < 100) {
            score -= 8;
            results.issues.push({
                type: 'critical',
                title: 'Insufficient Content',
                description: `Your resume has only ${wordCount} words. This is far below the recommended minimum.`,
                impact: 'ATS will rank your resume very low',
                fix: 'Aim for at least 300-600 words with detailed descriptions'
            });
        } else if (wordCount < 200) {
            score -= 4;
            results.issues.push({
                type: 'major',
                title: 'Resume Too Short',
                description: `Your resume has only ${wordCount} words. It should have at least 300 words.`,
                impact: 'May be perceived as lacking experience',
                fix: 'Add more details to your experience, projects, and skills'
            });
        }

        const specialChars = (text.match(/[^\x00-\x7F]/g) || []).length;
        if (specialChars > 10) {
            score -= 3;
            results.issues.push({
                type: 'major',
                title: 'Special Characters Detected',
                description: `Your resume contains ${specialChars} special/non-ASCII characters that may confuse ATS parsers.`,
                impact: 'Text may be misread or skipped by ATS',
                fix: 'Replace special characters with standard ASCII equivalents'
            });
        }

        const excessiveSpaces = (text.match(/  +/g) || []).length;
        if (excessiveSpaces > 5) {
            score -= 2;
            results.issues.push({
                type: 'minor',
                title: 'Excessive Whitespace',
                description: 'Your resume contains multiple instances of extra spacing.',
                impact: 'Minor parsing confusion',
                fix: 'Remove extra spaces and use consistent spacing'
            });
        }

        return Math.max(0, score);
    },

    analyzeFormatting(text, lines, wordCount, results) {
        let score = 20;

        if (/\|.*\|.*\|/.test(text)) {
            score -= 4;
            results.issues.push({
                type: 'major',
                title: 'Table Formatting Detected',
                description: 'Your resume appears to contain tables. ATS systems often cannot parse table layouts correctly.',
                impact: 'Content in tables may be invisible to ATS',
                fix: 'Use standard bullet points and left-aligned text instead of tables'
            });
        }

        if (/(page\s*\d|header|footer|confidential|draft)/i.test(text)) {
            score -= 2;
            results.issues.push({
                type: 'minor',
                title: 'Headers/Footers Detected',
                description: 'Content in headers and footers is often missed by ATS parsers.',
                impact: 'Important information may be lost',
                fix: 'Keep all important content in the main body of the document'
            });
        }

        let longLines = 0;
        for (const line of lines) {
            if (line.trim().length > 120) longLines++;
        }
        if (longLines > 5) {
            score -= 2;
            results.issues.push({
                type: 'minor',
                title: 'Very Long Lines',
                description: `${longLines} lines exceed 120 characters, which may cause parsing issues.`,
                impact: 'ATS may truncate long lines',
                fix: 'Keep lines under 80 characters for optimal parsing'
            });
        }

        const bulletCount = (text.match(/^[\s]*[\-\*\•\►\▸\●\○\■\□\✓\✔\➤\»\·]\s/gm) || []).length;
        if (wordCount > 200 && bulletCount < 3) {
            score -= 3;
            results.issues.push({
                type: 'major',
                title: 'Insufficient Bullet Points',
                description: 'Your resume uses very few bullet points. ATS and recruiters prefer bulleted lists.',
                impact: 'Content appears as dense, hard-to-read paragraphs',
                fix: 'Use bullet points (•, -, or *) for achievements and responsibilities'
            });
        }

        return Math.max(0, score);
    },

    analyzeSections(text, results) {
        let score = 25;

        const requiredSections = [
            {
                patterns: [/contact/i, /email/i, /phone/i, /address/i, /linkedin/i, /@\w+\.\w+/],
                name: 'Contact Information', points: 5
            },
            {
                patterns: [/experience/i, /work\s*history/i, /employment/i, /professional\s*experience/i],
                name: 'Work Experience', points: 5
            },
            {
                patterns: [/education/i, /academic/i, /degree/i, /university/i, /college/i, /bachelor/i, /master/i],
                name: 'Education', points: 4
            },
            {
                patterns: [/skills/i, /technologies/i, /technical/i, /competencies/i],
                name: 'Skills', points: 4
            },
            {
                patterns: [/summary/i, /objective/i, /profile/i, /about/i],
                name: 'Professional Summary', points: 3
            }
        ];

        const optionalSections = [
            { patterns: [/projects/i, /portfolio/i], name: 'Projects', points: 1 },
            { patterns: [/certifications/i, /certified/i, /licenses/i], name: 'Certifications', points: 1 },
            { patterns: [/achievements/i, /accomplishments/i, /awards/i], name: 'Achievements', points: 1 }
        ];

        const foundSections = [];
        const missingSections = [];

        for (const section of requiredSections) {
            const found = section.patterns.some(p => p.test(text));
            if (found) {
                foundSections.push(section.name);
            } else {
                missingSections.push(section.name);
                score -= section.points;
                results.issues.push({
                    type: section.points >= 4 ? 'critical' : 'major',
                    title: `Missing ${section.name}`,
                    description: `Your resume does not contain a ${section.name} section.`,
                    impact: 'ATS and recruiters cannot evaluate this aspect of your profile',
                    fix: `Add a clear ${section.name} section to your resume`
                });
            }
        }

        for (const section of optionalSections) {
            const found = section.patterns.some(p => p.test(text));
            if (found) {
                foundSections.push(section.name);
                score = Math.min(25, score + section.points);
            }
        }

        results.ats_details.found_sections = foundSections;
        results.ats_details.missing_sections = missingSections;

        return Math.max(0, score);
    },

    analyzeKeywords(text, results) {
        let score = 20;

        const importantKeywords = [
            'achieved', 'developed', 'implemented', 'managed', 'led', 'created', 'designed', 'built',
            'improved', 'increased', 'reduced', 'established', 'launched', 'delivered', 'executed',
            'organized', 'coordinated', 'supervised', 'trained', 'mentored', 'analyzed', 'optimized',
            'results', 'success', 'impact', 'growth', 'efficiency', 'innovation', 'strategy',
            'leadership', 'collaboration', 'communication', 'problem-solving', 'teamwork',
            'project management', 'client', 'stakeholder', 'revenue', 'budget'
        ];

        const textLower = text.toLowerCase();
        const foundKeywords = importantKeywords.filter(kw => textLower.includes(kw));

        const hasNumbers = /\d+[%$KkMm]|\$\d+|\d+\+?\s*(years?|months?|people|team|projects?|clients?)/i.test(text);
        if (!hasNumbers) {
            score -= 5;
            results.issues.push({
                type: 'critical',
                title: 'No Quantified Achievements',
                description: 'Your resume lacks numerical data. ATS and recruiters look for measurable results.',
                impact: 'Significant reduction in ATS score and recruiter interest',
                fix: 'Add numbers: percentages, dollar amounts, team sizes, or timeframes'
            });
            results.missing_elements.push('Quantified achievements');
        }

        const actionVerbs = ['achieved', 'developed', 'implemented', 'managed', 'led', 'created',
            'designed', 'built', 'improved', 'increased', 'reduced', 'established', 'launched', 'delivered'];
        const foundVerbs = actionVerbs.filter(v => textLower.includes(v));

        if (foundVerbs.length < 3) {
            score -= 4;
            results.issues.push({
                type: 'major',
                title: 'Weak Action Verbs',
                description: 'Your resume uses limited action verbs. Strong action verbs make achievements more impactful.',
                impact: 'Content appears less dynamic and results-oriented',
                fix: 'Use powerful action verbs: Led, Achieved, Implemented, Optimized, Delivered'
            });
        }

        if (foundKeywords.length < 5) {
            score -= 5;
            results.issues.push({
                type: 'major',
                title: 'Low Keyword Density',
                description: 'Your resume contains very few industry-relevant keywords.',
                impact: 'ATS may not match your resume to job descriptions',
                fix: 'Include relevant industry keywords and technical terms'
            });
        }

        results.ats_details.found_keywords = foundKeywords.slice(0, 20);
        results.ats_details.keyword_count = foundKeywords.length;

        return Math.max(0, score);
    }
};

if (typeof module !== 'undefined') module.exports = ATSEngine;
