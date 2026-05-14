CREATE TABLE problems (
    id INT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    statement TEXT NOT NULL,
    need TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO problems (id, title, statement, need)
VALUES
(1, 'Smart Clinical Decision Support for Antimicrobial Resistance (AMR) Stewardship',
 'Indian ID specialists often face a deluge of patient data, rapidly evolving antimicrobial resistance patterns, and complex national/local guidelines, making optimal antibiotic prescribing challenging and time-consuming. This leads to sub-optimal patient outcomes and fuels AMR.',
 'Develop an AI-powered clinical decision support tool that integrates real-time local antibiograms, patient-specific data (allergies, renal function, co-morbidities), and national/institutional guidelines to provide quick, evidence-based recommendations for appropriate antimicrobial therapy, thereby improving patient care and combating AMR.'),

(2, 'Virtual Mentor/Digital Twin for Remote ID Training & Case Management',
 'Many general physicians and junior doctors in rural or underserved areas of India lack immediate access to experienced ID specialists for complex case discussions, training, and guidance, leading to delayed diagnoses and sub-optimal management of infectious diseases.',
 'Create a virtual mentor or "digital twin" platform that simulates an experienced ID physician, offering interactive case-based learning, diagnostic pathways, treatment protocols, and even basic "consultation" support for general practitioners managing ID cases remotely.'),

(3, 'Real-Time Outbreak & AMR Surveillance Dashboard (District/State Level)',
 'Current infectious disease surveillance systems in India often suffer from data silos, delayed reporting, and lack real-time analytical capabilities, hindering rapid identification of outbreak clusters and emerging AMR trends at regional levels.',
 'Design an integrated, real-time dashboard that aggregates anonymous data from multiple sources (hospitals, labs, public health units) to visualize disease incidence, geographical spread, and antimicrobial resistance patterns, providing early warning for potential outbreaks and informing public health interventions.'),

(4, 'Automated Infection Control Compliance Monitor for Hospitals',
 'Maintaining consistent infection control practices (hand hygiene, PPE use, waste management) across all hospital departments is a perpetual challenge in Indian hospitals, often relying on manual audits which are labor-intensive and infrequent.',
 'Develop a non-intrusive, automated system (e.g., using computer vision, IoT sensors, or AI analytics of existing data streams) to monitor and provide real-time feedback on infection control compliance, identifying high-risk areas or practices to improve patient safety.'),

(5, 'AI-Driven Tool for Rapid Identification of Relevant Clinical Guidelines & Journal Articles',
 'ID specialists and researchers are overwhelmed by the sheer volume of new research and guideline updates, making it difficult to stay current with the latest evidence and translate it into practice efficiently.',
 'Build an intelligent search and summarization tool that uses natural language processing (NLP) to quickly identify the most relevant clinical guidelines, journal publications, and evidence summaries based on a user''s specific clinical query or research interest, significantly reducing information overload.'),

(6, 'Confidential & Smart Triage Tool for Sensitive Exposures (e.g., Sexual Exposure, Animal Bites)',
 'Individuals in India often face stigma, lack of privacy, or accessibility issues when seeking immediate, confidential guidance following sensitive exposures (e.g., unprotected sexual contact, animal bites), leading to delayed or inadequate post-exposure prophylaxis.',
 'Create a confidential, user-friendly mobile application or web portal that provides an empathetic, interactive triage process, offering immediate risk assessment, evidence-based recommendations for post-exposure management, and guidance on where to seek professional help discreetly, respecting user privacy.'),

(7, 'Modular, HIPAA-Compliant Electronic Health Record (EHR) Module for ID Specialists',
 'Existing generic EHR systems in India often lack the specific functionalities, templates, and data capture capabilities required by ID specialists for comprehensive patient management (e.g., detailed travel history, vaccination status, drug susceptibility testing results, long-term follow-up for chronic infections).',
 'Develop a modular, interoperable, and HIPAA-compliant EHR add-on or module specifically tailored for ID specialists, allowing for efficient capture, retrieval, and analysis of infectious disease-specific patient data, which can integrate with existing hospital systems.'),

(8, 'Interactive Public Education App for TB/HIV/AMR/Vaccination Awareness',
 'Low public awareness, misinformation, and stigma surrounding diseases like TB, HIV, and AMR, as well as vaccine hesitancy, are significant public health challenges across India, hindering prevention and treatment efforts.',
 'Design an engaging, gamified, and culturally sensitive mobile application that provides accurate, easy-to-understand information on common infectious diseases, promotes vaccination, addresses myths, and encourages healthy behaviors, empowering individuals and communities through education.'),

(9, 'AI-Supported Mentorship Bot for NABH Hospital Accreditation in Infection Control',
 'Hospitals in India, particularly smaller or mid-sized ones, struggle with the complex and labor-intensive process of achieving NABH (National Accreditation Board for Hospitals & Healthcare Providers) accreditation, especially concerning infection control standards, often lacking continuous guidance.',
 'Develop an AI-supported mentorship bot or platform that guides hospital staff through each stage of NABH accreditation requirements specific to infection control, providing checklist management, document templates, interpretation of standards, and audit preparation assistance.'),

(10, 'Automated Fever Follow-up and Symptom Monitoring Tool for Patients',
 'Patients with resolving fevers or mild infections often struggle with knowing when to seek re-consultation if symptoms worsen or persist, especially when their physician is unavailable. This can lead to complications or unnecessary re-visits.',
 'Create a patient-centric tool (app or chatbot) that enables automated, guided symptom tracking and fever follow-up. It should use clear, simple questions to assess symptom progression, provide evidence-based advice on self-care, and intelligently alert patients or caregivers when professional medical attention is recommended, reducing anxiety and improving continuity of care.');
