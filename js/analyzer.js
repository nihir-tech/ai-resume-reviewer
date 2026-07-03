/**
 * AI Resume Reviewer - Complete Resume Analysis Engine (Client-Side JavaScript)
 */

const ResumeAnalyzer = {
    analyze(text, fileType = 'pdf') {
        text = text.trim();
        const words = text.split(/\s+/).filter(w => w.length > 0);
        const wordCount = words.length;
        const lines = text.split('\n');
        const lineCount = lines.length;

        const atsResults = ATSEngine.analyze(text, fileType);
        const grammarResults = this.analyzeGrammar(text);
        const formattingResults = this.analyzeFormattingDetailed(text, lines, wordCount);
        const sectionResults = this.analyzeSectionsDetailed(text);
        const contactResults = this.analyzeContact(text);
        const skillsResults = this.analyzeSkills(text);
        const experienceResults = this.analyzeExperience(text);
        const educationResults = this.analyzeEducation(text);
        const projectsResults = this.analyzeProjects(text);
        const achievementsResults = this.analyzeAchievements(text);
        const readabilityResults = this.analyzeReadability(text, wordCount, lineCount);
        const professionalismResults = this.analyzeProfessionalism(text);

        const overallScore = this.calculateOverallScore(
            atsResults, grammarResults, formattingResults, sectionResults,
            skillsResults, experienceResults, educationResults,
            projectsResults, achievementsResults, readabilityResults, professionalismResults
        );

        const suggestions = this.generateSuggestions(text, sectionResults, atsResults, grammarResults, formattingResults);
        const rewritten = this.generateRewrittenContent(text, sectionResults);
        const hrFeedback = this.generateHRFeedback(atsResults, grammarResults, formattingResults, sectionResults);
        const keywords = this.extractKeywords(text);

        return {
            success: true,
            overall_score: overallScore.overall,
            overall_label: this.getScoreLabel(overallScore.overall),
            overall_color: this.getScoreColor(overallScore.overall),
            scores: {
                ats: atsResults.ats_score,
                recruiter: overallScore.recruiter,
                grammar: grammarResults.score,
                formatting: formattingResults.score,
                keywords: atsResults.keyword_score,
                skills: skillsResults.score,
                projects: projectsResults.score,
                experience: experienceResults.score,
                education: educationResults.score,
                achievements: achievementsResults.score,
                readability: readabilityResults.score,
                professionalism: professionalismResults.score
            },
            probabilities: {
                interview: this.calculateInterviewProbability(overallScore),
                hiring: this.calculateHiringProbability(overallScore)
            },
            ats: atsResults,
            grammar: grammarResults,
            formatting: formattingResults,
            sections: sectionResults,
            contact: contactResults,
            skills: skillsResults,
            experience: experienceResults,
            education: educationResults,
            projects: projectsResults,
            achievements: achievementsResults,
            readability: readabilityResults,
            professionalism: professionalismResults,
            suggestions: suggestions,
            rewritten: rewritten,
            hr_feedback: hrFeedback,
            keywords: keywords,
            text_stats: {
                word_count: wordCount,
                line_count: lineCount,
                char_count: text.length,
                avg_words_per_line: Math.round(wordCount / Math.max(lineCount, 1) * 10) / 10,
                avg_word_length: Math.round(words.reduce((sum, w) => sum + w.length, 0) / Math.max(wordCount, 1) * 10) / 10
            }
        };
    },

    getScoreLabel(score) {
        if (score >= 90) return 'Excellent';
        if (score >= 80) return 'Very Good';
        if (score >= 70) return 'Good';
        if (score >= 60) return 'Average';
        if (score >= 40) return 'Below Average';
        return 'Poor';
    },

    getScoreColor(score) {
        if (score >= 80) return 'success';
        if (score >= 60) return 'warning';
        return 'danger';
    },

    calculateOverallScore(ats, grammar, formatting, sections, skills, experience, education, projects, achievements, readability, professionalism) {
        const overall = Math.round(
            ats.ats_score * 0.20 + grammar.score * 0.12 + formatting.score * 0.10 +
            skills.score * 0.10 + experience.score * 0.12 + education.score * 0.06 +
            projects.score * 0.06 + achievements.score * 0.05 + readability.score * 0.04 +
            professionalism.score * 0.03 + ats.keyword_score * 0.12
        );

        const recruiter = Math.min(100, Math.max(0, Math.round(
            ats.ats_score * 0.15 + grammar.score * 0.15 + formatting.score * 0.10 +
            experience.score * 0.20 + skills.score * 0.15 + professionalism.score * 0.15 +
            readability.score * 0.10
        )));

        return { overall: Math.min(100, Math.max(0, overall)), recruiter };
    },

    calculateInterviewProbability(score) {
        const o = score.overall;
        if (o >= 90) return 85 + Math.floor(Math.random() * 11);
        if (o >= 80) return 70 + Math.floor(Math.random() * 16);
        if (o >= 70) return 55 + Math.floor(Math.random() * 16);
        if (o >= 60) return 35 + Math.floor(Math.random() * 21);
        if (o >= 50) return 20 + Math.floor(Math.random() * 16);
        return 5 + Math.floor(Math.random() * 16);
    },

    calculateHiringProbability(score) {
        const o = score.overall;
        if (o >= 90) return 40 + Math.floor(Math.random() * 16);
        if (o >= 80) return 25 + Math.floor(Math.random() * 16);
        if (o >= 70) return 15 + Math.floor(Math.random() * 11);
        if (o >= 60) return 8 + Math.floor(Math.random() * 8);
        if (o >= 50) return 3 + Math.floor(Math.random() * 6);
        return 1 + Math.floor(Math.random() * 3);
    },

    analyzeGrammar(text) {
        let score = 100;
        const issues = [];

        const rules = [
            [/, {2,}/g, 'Double space before comma', 'major'],
            [/; {2,}/g, 'Double space before semicolon', 'major'],
            [/{2,}/g, 'Double space before colon', 'major'],
            [/\.\s+[a-z]/g, 'Lowercase letter after period', 'minor'],
            [/(\b\w+\b)\s+\1\b/gi, 'Repeated word', 'major'],
            [/\btheir\s+are\b/gi, 'Should be "there are"', 'critical'],
            [/\byour\s+welcome\b/gi, 'Should be "you\'re welcome"', 'critical'],
            [/\bcould\s+of\b/gi, 'Should be "could have"', 'critical'],
            [/\bwould\s+of\b/gi, 'Should be "would have"', 'critical'],
            [/\bshould\s+of\b/gi, 'Should be "should have"', 'critical'],
            [/\bresponsible\s+for\b/gi, 'Weak phrase: "responsible for"', 'major'],
            [/\bhelped\s+to\b/gi, 'Weak phrase: "helped to"', 'minor'],
            [/\bworked\s+on\b/gi, 'Weak phrase: "worked on"', 'minor'],
            [/\bassisted\s+in\b/gi, 'Weak phrase: "assisted in"', 'minor'],
            [/\bwas\s+in\s+charge\s+of\b/gi, 'Weak phrase: "was in charge of"', 'major'],
            [/\btasked\s+with\b/gi, 'Weak phrase: "tasked with"', 'major']
        ];

        for (const [pattern, message, severity] of rules) {
            if (pattern.test(text)) {
                const deduction = severity === 'critical' ? 8 : severity === 'major' ? 4 : 2;
                score -= deduction;
                issues.push({ message, severity });
            }
        }

        const exclamationCount = (text.match(/!/g) || []).length;
        if (exclamationCount > 2) {
            score -= 2;
            issues.push({ message: 'Excessive exclamation marks', severity: 'minor' });
        }

        const capsWords = text.match(/\b[A-Z]{4,}\b/g) || [];
        const acronyms = ['HTML', 'CSS', 'PHP', 'JAVA', 'SQL', 'API', 'CEO', 'CTO', 'CFO', 'VP', 'HR', 'IT',
            'UI', 'UX', 'AWS', 'GCP', 'CI', 'CD', 'AGILE', 'REST', 'JSON', 'XML', 'HTTP', 'URL',
            'NASA', 'FBI', 'CIA', 'USA', 'AI', 'ML', 'DEVOPS'];
        const nonAcronyms = capsWords.filter(w => !acronyms.includes(w));
        if (nonAcronyms.length > 0) {
            score -= 3;
            issues.push({ message: 'Excessive use of ALL CAPS', severity: 'minor' });
        }

        return { score: Math.min(100, Math.max(0, score)), issues: issues.slice(0, 10), issue_count: issues.length };
    },

    analyzeFormattingDetailed(text, lines, wordCount) {
        let score = 100;
        const issues = [];

        if (wordCount > 800) {
            score -= 10;
            issues.push(`Resume is too long (${wordCount} words). Keep it under 600-700 words.`);
        } else if (wordCount < 150) {
            score -= 15;
            issues.push(`Resume is too short (${wordCount} words). Add more relevant content.`);
        }

        const bulletStyles = [];
        for (const line of lines) {
            const match = line.trim().match(/^[\-\*\•\►\▸\●\○\■\□\✓\✔\➤\»\·]/);
            if (match) bulletStyles.push(match[0]);
        }
        if (new Set(bulletStyles).size > 2) {
            score -= 5;
            issues.push('Inconsistent bullet point styles detected.');
        }

        const dateFormats = [];
        if (/\b\d{4}\s*-\s*(?:present|current|now)\b/i.test(text)) dateFormats.push('YYYY - Present');
        if (/\b(?:jan|feb|mar|apr|may|jun|jul|aug|sep|oct|nov|dec)\w*\s+\d{4}\b/i.test(text)) dateFormats.push('Month YYYY');
        if (/\b\d{4}\b/.test(text)) dateFormats.push('YYYY');
        if (dateFormats.length > 2) {
            score -= 5;
            issues.push('Multiple date formats detected.');
        }

        const hasHeaders = (text.match(/^[A-Z][A-Za-z\s]+:?\s*$/gm) || []).length;
        if (hasHeaders < 2 && wordCount > 200) {
            score -= 10;
            issues.push('Resume lacks clear section headers.');
        }

        return { score: Math.min(100, Math.max(0, score)), issues };
    },

    analyzeSectionsDetailed(text) {
        let score = 100;
        const found = [];
        const missing = [];
        const details = {};

        const sections = [
            { name: 'contact', patterns: [/@\w+/, /\(\d{3}\)/, /\d{3}[\s.-]\d{3}[\s.-]\d{4}/, /linkedin\.com/i, /github\.com/i], required: true },
            { name: 'summary', patterns: [/summary/i, /objective/i, /profile/i], required: true },
            { name: 'experience', patterns: [/experience/i, /work\s*history/i, /employment/i], required: true },
            { name: 'education', patterns: [/education/i, /academic/i, /degree/i, /university/i], required: true },
            { name: 'skills', patterns: [/skills/i, /technologies/i, /technical/i], required: true },
            { name: 'projects', patterns: [/projects/i, /portfolio/i], required: false },
            { name: 'certifications', patterns: [/certifications/i, /certified/i], required: false },
            { name: 'achievements', patterns: [/achievements/i, /awards/i, /honors/i], required: false }
        ];

        for (const section of sections) {
            const foundSection = section.patterns.some(p => p.test(text));
            if (foundSection) {
                found.push(section.name);
                details[section.name] = 'Found';
            } else {
                missing.push(section.name);
                details[section.name] = 'Missing';
                score -= section.required ? 15 : 5;
            }
        }

        return { score: Math.max(0, score), found, missing, details };
    },

    analyzeContact(text) {
        const found = [];
        const missing = [];

        if (/[\w.+-]+@[\w-]+\.[\w.-]+/.test(text)) found.push('email'); else missing.push('email');
        if (/\+?[\d\s\-\(\)]{10,}/.test(text)) found.push('phone'); else missing.push('phone');
        if (/linkedin\.com/i.test(text)) found.push('linkedin'); else missing.push('linkedin');
        if (/github\.com/i.test(text)) found.push('github'); else missing.push('github');

        return { found, missing, score: Math.max(0, 100 - missing.length * 15) };
    },

    analyzeSkills(text) {
        const score = 100;
        const found = [];

        const categories = {
            programming: ['javascript', 'python', 'java', 'php', 'ruby', 'c++', 'c#', 'swift', 'kotlin', 'typescript', 'go', 'rust'],
            web: ['html', 'css', 'react', 'angular', 'vue', 'node', 'express', 'django', 'flask', 'laravel', 'spring', 'next.js'],
            database: ['mysql', 'postgresql', 'mongodb', 'redis', 'oracle', 'sqlite', 'dynamodb', 'elasticsearch'],
            cloud: ['aws', 'azure', 'gcp', 'docker', 'kubernetes', 'terraform', 'jenkins', 'ci/cd', 'devops', 'linux', 'nginx'],
            data: ['machine learning', 'deep learning', 'nlp', 'tensorflow', 'pytorch', 'pandas', 'numpy', 'tableau'],
            tools: ['git', 'jira', 'confluence', 'figma', 'photoshop', 'excel', 'slack']
        };

        const textLower = text.toLowerCase();
        for (const skills of Object.values(categories)) {
            for (const skill of skills) {
                if (textLower.includes(skill)) found.push(skill);
            }
        }

        let adjustedScore = score;
        if (found.length < 3) adjustedScore -= 30;
        else if (found.length < 5) adjustedScore -= 15;
        else if (found.length < 8) adjustedScore -= 5;

        return { score: Math.min(100, Math.max(0, adjustedScore)), found: found.slice(0, 20), count: found.length };
    },

    analyzeExperience(text) {
        let score = 100;
        const details = [];

        if (!/(?:software|engineer|developer|manager|analyst|director|lead|senior|junior|associate)/i.test(text)) {
            score -= 20;
            details.push('No recognizable job titles found');
        }
        if (!/(?:inc|llc|ltd|corp|company|technologies|solutions|systems)/i.test(text)) {
            score -= 15;
            details.push('No company names detected');
        }
        if (!/\d{4}\s*[-–]\s*(?:\d{4}|present|current|now)/i.test(text)) {
            score -= 15;
            details.push('No date ranges found');
        }
        if (!/\d+%|\$\d+|\d+\s*(?:years?|months?|people|team|clients?|projects?)/i.test(text)) {
            score -= 20;
            details.push('No quantified achievements');
        }

        const strongVerbs = ['led', 'managed', 'developed', 'implemented', 'achieved', 'increased', 'reduced',
            'improved', 'delivered', 'launched', 'created', 'designed', 'optimized'];
        const textLower = text.toLowerCase();
        const foundVerbs = strongVerbs.filter(v => textLower.includes(v));
        if (foundVerbs.length < 3) {
            score -= 15;
            details.push('Weak action verbs');
        }

        return { score: Math.min(100, Math.max(0, score)), details };
    },

    analyzeEducation(text) {
        let score = 100;
        const details = [];

        if (!/(?:bachelor|master|phd|b\.?s\.?|m\.?s\.?|degree|diploma)/i.test(text)) { score -= 30; details.push('No degree info'); }
        if (!/(?:university|college|institute|school)/i.test(text)) { score -= 25; details.push('No university name'); }
        if (!/(?:19|20)\d{2}/.test(text)) { score -= 15; details.push('No graduation year'); }

        return { score: Math.min(100, Math.max(0, score)), details };
    },

    analyzeProjects(text) {
        let score = 100;
        const details = [];

        if (!/projects?/i.test(text)) {
            return { score: 0, details: ['No projects section found'] };
        }
        if (!/(?:built with|using|technologies|tech stack)/i.test(text)) { score -= 20; details.push('Lack tech stack info'); }
        if (!/github\.com|\.com|\.io|deployed|live/i.test(text)) { score -= 15; details.push('Lack links'); }
        if (!/\d+%|\d+\s*(?:users?|downloads?|stars?)/i.test(text)) { score -= 15; details.push('Lack impact metrics'); }

        return { score: Math.min(100, Math.max(0, score)), details };
    },

    analyzeAchievements(text) {
        const keywords = ['achieved', 'awarded', 'recognized', 'ranked', 'selected', 'won', 'received', 'honored'];
        const textLower = text.toLowerCase();
        const found = keywords.filter(k => textLower.includes(k));

        let score = 100;
        const details = [];
        if (found.length === 0) { score = 30; details.push('No achievements found'); }
        else if (found.length < 2) { score = 60; details.push('Limited achievements'); }

        return { score: Math.min(100, Math.max(0, score)), details };
    },

    analyzeReadability(text, wordCount, lineCount) {
        let score = 100;
        const details = [];

        const sentences = text.split(/[.!?]+/).filter(s => s.trim().length > 0);
        const avgWordsPerSentence = wordCount / Math.max(sentences.length, 1);
        if (avgWordsPerSentence > 25) {
            score -= 15;
            details.push(`Sentences too long (avg: ${Math.round(avgWordsPerSentence)} words)`);
        }

        const passiveVoice = (text.match(/\b(?:is|are|was|were|be|been|being)\s+\w+ed\b/gi) || []).length;
        if (passiveVoice > 3) {
            score -= 10;
            details.push(`Excessive passive voice (${passiveVoice} instances)`);
        }

        return { score: Math.min(100, Math.max(0, score)), details };
    },

    analyzeProfessionalism(text) {
        let score = 100;
        const details = [];

        const informal = ['gonna', 'wanna', 'gotta', 'kinda', 'yeah', 'yep', 'nope', 'cool', 'awesome', 'stuff'];
        const textLower = text.toLowerCase();
        const foundInformal = informal.filter(w => textLower.includes(w));
        if (foundInformal.length > 0) {
            score -= 15;
            details.push(`Informal language: ${foundInformal.join(', ')}`);
        }

        const firstPerson = (text.match(/\bI\s+(?:am|was|have|had|did|will|can|could|would|should)/gi) || []).length;
        if (firstPerson > 2) {
            score -= 10;
            details.push('Excessive first-person pronouns');
        }

        const cliches = ['think outside the box', 'team player', 'detail oriented', 'hard worker', 'self motivated', 'results driven'];
        const foundCliches = cliches.filter(c => textLower.includes(c));
        if (foundCliches.length > 2) {
            score -= 10;
            details.push(`Cliche phrases: ${foundCliches.join(', ')}`);
        }

        return { score: Math.min(100, Math.max(0, score)), details };
    },

    extractKeywords(text) {
        const textLower = text.toLowerCase();
        const technical = ['javascript', 'python', 'java', 'php', 'ruby', 'c++', 'typescript', 'swift',
            'react', 'angular', 'vue', 'node', 'express', 'django', 'flask', 'laravel',
            'html', 'css', 'sass', 'bootstrap', 'mysql', 'postgresql', 'mongodb', 'redis',
            'aws', 'azure', 'gcp', 'docker', 'kubernetes', 'linux', 'git',
            'machine learning', 'deep learning', 'tensorflow', 'pytorch',
            'rest', 'api', 'graphql', 'microservices', 'agile', 'scrum', 'devops', 'ci/cd'];
        const soft = ['leadership', 'communication', 'problem-solving', 'teamwork', 'collaboration',
            'project management', 'analytical', 'creative', 'mentoring', 'negotiation'];

        const foundTech = technical.filter(k => textLower.includes(k));
        const foundSoft = soft.filter(k => textLower.includes(k));

        return {
            found: foundTech,
            found_soft: foundSoft,
            missing_technical: technical.filter(k => !textLower.includes(k)).slice(0, 10),
            missing_soft: soft.filter(k => !textLower.includes(k)).slice(0, 5),
            suggested: [...technical.filter(k => !textLower.includes(k)).slice(0, 5), ...soft.filter(k => !textLower.includes(k)).slice(0, 3)]
        };
    },

    generateSuggestions(text, sections, ats, grammar, formatting) {
        const suggestions = [];

        if (!sections.found.includes('summary')) {
            suggestions.push({
                category: 'Professional Summary', icon: 'bi-person-badge',
                current: 'No professional summary found',
                improved: 'Results-driven professional with [X]+ years of experience in [field]. Proven track record of [achievement]. Seeking to leverage expertise in [skills] to contribute to [company/role].',
                reason: 'A strong summary immediately tells recruiters who you are and what value you bring.'
            });
        }

        const hasWeakPhrases = /responsible for|helped to|worked on|assisted in/i.test(text);
        if (hasWeakPhrases) {
            suggestions.push({
                category: 'Work Experience', icon: 'bi-briefcase',
                current: 'Responsible for managing team projects and helping to improve processes',
                improved: 'Led a cross-functional team of 8 to deliver 12 projects, resulting in 30% faster delivery and $200K cost savings',
                reason: 'Weak phrases don\'t show impact. Use strong action verbs with quantified results.'
            });
        }

        if (!sections.found.includes('skills')) {
            suggestions.push({
                category: 'Skills Section', icon: 'bi-tools',
                current: 'Skills scattered throughout or not listed',
                improved: 'Technical Skills: JavaScript, React, Node.js, Python, AWS, Docker | Soft Skills: Leadership, Agile, Collaboration',
                reason: 'A dedicated skills section helps ATS systems match your resume to job requirements.'
            });
        }

        const hasNumbers = /\d+%|\$\d+|\d+\s*(?:years?|months?|people|team)/i.test(text);
        if (!hasNumbers) {
            suggestions.push({
                category: 'Achievements', icon: 'bi-trophy',
                current: 'Managed a team and improved processes',
                improved: 'Managed a team of 12 engineers, implementing agile practices that reduced delivery time by 35% and saved $150K annually',
                reason: 'Numbers make your achievements tangible and credible.'
            });
        }

        const weakVerbs = ['helped', 'worked', 'assisted'];
        const textLower = text.toLowerCase();
        if (weakVerbs.some(v => textLower.includes(v))) {
            suggestions.push({
                category: 'Action Verbs', icon: 'bi-lightning',
                current: 'Helped the team develop features and worked on various projects',
                improved: 'Engineered 15+ features using React and Node.js, increasing user engagement by 25%',
                reason: 'Weak verbs undersell your contributions. Use specific, powerful verbs.'
            });
        }

        if (formatting && formatting.score < 70) {
            suggestions.push({
                category: 'Formatting', icon: 'bi-layout-text-window',
                current: 'Inconsistent formatting with mixed styles',
                improved: 'Use consistent bullet points, uniform date formats, clear section headers, and proper spacing',
                reason: 'Professional formatting makes your resume easier to read and more appealing.'
            });
        }

        return suggestions.slice(0, 8);
    },

    generateRewrittenContent(text, sections) {
        return {
            summary: {
                original: '[Extracted from your resume]',
                improved: 'Dynamic professional with proven expertise in delivering high-impact solutions. Demonstrated ability to lead cross-functional teams, drive innovation, and achieve measurable results. Passionate about leveraging technical skills and strategic thinking to solve complex challenges.',
                note: 'Customize this with your specific role, years of experience, and key achievements'
            },
            experience: {
                original: '[Extracted from your resume]',
                improved: '• Spearheaded [initiative] resulting in [quantified outcome]\n• Led team of [size] to deliver [project], achieving [metric] improvement\n• Implemented [solution] that reduced [process] by [percentage]\n• Collaborated with [stakeholders] to define and execute [strategy]',
                note: 'Replace bracketed items with your actual achievements. Start each bullet with a strong action verb.'
            },
            skills: {
                original: '[Extracted from your resume]',
                improved: 'Languages: JavaScript, Python, Java, SQL | Frameworks: React, Node.js, Django | Cloud: AWS, Docker, Kubernetes | Tools: Git, JIRA, Jenkins | Methodologies: Agile, Scrum, CI/CD',
                note: 'Organize skills by category for better readability and ATS parsing'
            }
        };
    },

    generateHRFeedback(ats, grammar, formatting, sections) {
        const overallScore = (ats.ats_score + grammar.score + formatting.score + sections.score) / 4;
        const wouldShortlist = overallScore >= 65;
        const wouldInterview = overallScore >= 75;

        const positivePoints = [];
        const negativePoints = [];

        if (ats.ats_score >= 70) positivePoints.push('Good ATS compatibility score');
        if (grammar.score >= 80) positivePoints.push('Well-written with few grammar errors');
        if (formatting.score >= 80) positivePoints.push('Clean and professional formatting');
        if (sections.score >= 80) positivePoints.push('Well-organized with all required sections');

        if (ats.ats_score < 60) negativePoints.push('Low ATS score - may be filtered out');
        if (grammar.score < 70) negativePoints.push('Contains grammar or spelling errors');
        if (formatting.score < 60) negativePoints.push('Formatting issues reduce readability');
        if (sections.score < 60) negativePoints.push('Missing critical resume sections');

        if (positivePoints.length === 0) positivePoints.push('Shows relevant experience and skills');
        if (negativePoints.length === 0) negativePoints.push('Minor improvements could enhance impact');

        return {
            would_shortlist: wouldShortlist,
            would_interview: wouldInterview,
            positive_points: positivePoints.slice(0, 5),
            negative_points: negativePoints.slice(0, 5),
            reason: wouldShortlist
                ? 'This resume demonstrates relevant qualifications and passes initial screening criteria.'
                : 'This resume needs improvement in several key areas before it would be considered for an interview.'
        };
    }
};

if (typeof module !== 'undefined') module.exports = ResumeAnalyzer;
