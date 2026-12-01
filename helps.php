<?php
// helps.php — How Online Education (OEDU) Helps Students, Parents & Educators
require_once __DIR__ . '/includes/db.php';

$pageTitle = 'How OEDU Helps People — Free Education Discovery & Student Support | Online Education';
$pageDesc = 'Discover how Online Education (oedu.in) helps students, parents, and educators across India with free NCERT books, 106,000+ verified schools & colleges, exam calendars, and scholarships.';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Banner -->
<div style="background: radial-gradient(circle at 90% 15%, rgba(255, 107, 0, 0.25) 0%, transparent 45%), linear-gradient(135deg, #070A10 0%, #111827 55%, #1F2937 100%); border: 1px solid rgba(255, 107, 0, 0.22); color: #FFFFFF; border-radius: var(--radius-lg); padding: 44px 32px; margin-bottom: 36px; box-shadow: var(--shadow-lg);">
    <div style="display: inline-flex; align-items: center; gap: 8px; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 1.5px; color: #FFA35B; font-weight: 800; margin-bottom: 10px;">
        <span>🤝</span> Student &amp; Public Welfare Initiative
    </div>
    <h1 style="font-size: 2.25rem; font-weight: 800; line-height: 1.25; margin-bottom: 12px;">
        How OEDU Helps People Across India
    </h1>
    <p style="font-size: 1.02rem; color: #E5E7EB; max-width: 820px; line-height: 1.65; margin-bottom: 22px;">
        Finding reliable, structured information about schools, colleges, textbooks, exams, and scholarships shouldn't be confusing or expensive. <strong style="color: #FFFFFF;">Online Education (oedu.in)</strong> brings verified educational data from across all 36 States &amp; UTs into one free, easy-to-use platform.
    </p>
    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
        <a href="search.php" class="btn btn-primary" style="padding: 10px 22px;">
            Start Exploring Institutions →
        </a>
        <a href="ncert.php" class="btn btn-outline" style="border-color: rgba(255,255,255,0.4); color: #FFF;">
            📚 Free NCERT Books (Class 1–12)
        </a>
        <a href="index.php#counseling-box" class="btn btn-outline" style="border-color: rgba(255,255,255,0.4); color: #FFF;">
            🎓 Free Admission Counseling
        </a>
    </div>
</div>

<!-- 6 Key Ways OEDU Helps -->
<section style="margin-bottom: 44px;">
    <div style="text-align: center; max-width: 720px; margin: 0 auto 28px;">
        <h2 style="font-size: 1.65rem; font-weight: 800; color: #111827; margin-bottom: 6px;">
            Built for Every Learner, Parent &amp; Educator
        </h2>
        <p style="font-size: 0.92rem; color: #6B7280;">
            Practical tools and verified directories designed to save time, prevent misinformation, and empower smarter academic decisions.
        </p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
        <!-- Card 1: School Students -->
        <div style="background: #FFFFFF; border: 1.5px solid #E5E7EB; border-top: 4px solid var(--orange); border-radius: var(--radius-md); padding: 24px; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
            <div style="font-size: 2rem; margin-bottom: 10px;">📚</div>
            <h3 style="font-size: 1.15rem; font-weight: 800; color: #111827; margin-bottom: 8px;">
                1. Free School Books &amp; Syllabi (Class 1–12)
            </h3>
            <p style="font-size: 0.88rem; color: #4B5563; line-height: 1.6; margin-bottom: 14px;">
                Students from Class 1 to 12 get instant chapter-wise PDF downloads and online readers for 75+ official NCERT textbooks (including latest NEP 2024–26 editions) along with CBSE and State Board syllabi.
            </p>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="ncert.php" style="font-size: 0.82rem; font-weight: 700; color: var(--orange-dark);">NCERT Books →</a>
                <a href="syllabus.php" style="font-size: 0.82rem; font-weight: 700; color: #111827;">Board Syllabi →</a>
            </div>
        </div>

        <!-- Card 2: College & University Aspirants -->
        <div style="background: #FFFFFF; border: 1.5px solid #E5E7EB; border-top: 4px solid #2563EB; border-radius: var(--radius-md); padding: 24px; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
            <div style="font-size: 2rem; margin-bottom: 10px;">🏛️</div>
            <h3 style="font-size: 1.15rem; font-weight: 800; color: #111827; margin-bottom: 8px;">
                2. Verified College &amp; University Discovery
            </h3>
            <p style="font-size: 0.88rem; color: #4B5563; line-height: 1.6; margin-bottom: 14px;">
                Compare 1,505+ Universities, 54,351+ Affiliated Colleges, 17,010+ Standalone Institutes, and 3,100+ BCI Law Colleges filtered by State, District, AISHE code, and affiliation—protecting students from fake institutions.
            </p>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="institution.php" style="font-size: 0.82rem; font-weight: 700; color: #2563EB;">Universities →</a>
                <a href="college.php" style="font-size: 0.82rem; font-weight: 700; color: #111827;">Colleges →</a>
                <a href="law-college.php" style="font-size: 0.82rem; font-weight: 700; color: #111827;">Law Colleges →</a>
            </div>
        </div>

        <!-- Card 3: Parents & School Admissions -->
        <div style="background: #FFFFFF; border: 1.5px solid #E5E7EB; border-top: 4px solid #10B981; border-radius: var(--radius-md); padding: 24px; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
            <div style="font-size: 2rem; margin-bottom: 10px;">🏫</div>
            <h3 style="font-size: 1.15rem; font-weight: 800; color: #111827; margin-bottom: 8px;">
                3. Empowering Parents to Find Verified Schools
            </h3>
            <p style="font-size: 0.88rem; color: #4B5563; line-height: 1.6; margin-bottom: 14px;">
                Parents can search 33,000+ CBSE Schools by district, UDISE code, and affiliation number—making it easy to verify school credentials when relocating or planning admissions.
            </p>
            <a href="school/" style="font-size: 0.82rem; font-weight: 700; color: #059669;">Browse Schools Directory →</a>
        </div>

        <!-- Card 4: Competitive Exam Aspirants -->
        <div style="background: #FFFFFF; border: 1.5px solid #E5E7EB; border-top: 4px solid #7C3AED; border-radius: var(--radius-md); padding: 24px; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
            <div style="font-size: 2rem; margin-bottom: 10px;">🎯</div>
            <h3 style="font-size: 1.15rem; font-weight: 800; color: #111827; margin-bottom: 8px;">
                4. National Exam Dates &amp; Direct Official Links
            </h3>
            <p style="font-size: 0.88rem; color: #4B5563; line-height: 1.6; margin-bottom: 14px;">
                Stay ahead of JEE Main, NEET-UG, CUET-UG, and UPSC CSE schedules with eligibility summaries and direct links to official portals (`nta.nic.in`, `upsc.gov.in`)—helping avoid phishing and misleading websites.
            </p>
            <a href="exam.php" style="font-size: 0.82rem; font-weight: 700; color: #7C3AED;">View Exam Calendar →</a>
        </div>

        <!-- Card 5: Scholarships & Financial Aid -->
        <div style="background: #FFFFFF; border: 1.5px solid #E5E7EB; border-top: 4px solid #D97706; border-radius: var(--radius-md); padding: 24px; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
            <div style="font-size: 2rem; margin-bottom: 10px;">🎓</div>
            <h3 style="font-size: 1.15rem; font-weight: 800; color: #111827; margin-bottom: 8px;">
                5. Scholarship &amp; Financial Aid Awareness
            </h3>
            <p style="font-size: 0.88rem; color: #4B5563; line-height: 1.6; margin-bottom: 14px;">
                No deserving student should drop out due to lack of awareness. OEDU highlights central, state, merit-cum-means, and National Scholarship Portal (NSP) opportunities in one place.
            </p>
            <a href="scholarship.php" style="font-size: 0.82rem; font-weight: 700; color: #B45309;">Explore Scholarships →</a>
        </div>

        <!-- Card 6: Free Guidance & Tutors -->
        <div style="background: #FFFFFF; border: 1.5px solid #E5E7EB; border-top: 4px solid #111827; border-radius: var(--radius-md); padding: 24px; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
            <div style="font-size: 2rem; margin-bottom: 10px;">🧭</div>
            <h3 style="font-size: 1.15rem; font-weight: 800; color: #111827; margin-bottom: 8px;">
                6. Free Admission Counseling &amp; Tutor Network
            </h3>
            <p style="font-size: 0.88rem; color: #4B5563; line-height: 1.6; margin-bottom: 14px;">
                Connect with verified educators and submit free admission guidance requests for B.Tech, MBBS, Law, Arts, Commerce, and PhD pathways across India.
            </p>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="tutor.php" style="font-size: 0.82rem; font-weight: 700; color: #111827;">Find Tutors →</a>
                <a href="index.php#counseling-box" style="font-size: 0.82rem; font-weight: 700; color: var(--orange-dark);">Get Counseling →</a>
            </div>
        </div>
    </div>
</section>

<!-- How It Works in 3 Steps -->
<section style="background: #F8FAFC; border: 1.5px solid #E2E8F0; border-radius: var(--radius-lg); padding: 32px 24px; margin-bottom: 40px;">
    <div style="text-align: center; margin-bottom: 24px;">
        <h2 style="font-size: 1.5rem; font-weight: 800; color: #111827; margin-bottom: 4px;">
            How It Works in 3 Simple Steps
        </h2>
        <p style="font-size: 0.88rem; color: #6B7280;">
            Zero registration barriers for browsing — open to everyone across India.
        </p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px;">
        <div style="background: #FFFFFF; border: 1px solid #E5E7EB; border-radius: 10px; padding: 20px; text-align: center;">
            <div style="width: 36px; height: 36px; border-radius: 999px; background: var(--orange); color: #FFF; font-weight: 800; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 10px;">1</div>
            <h3 style="font-size: 1rem; font-weight: 800; color: #111827; margin-bottom: 6px;">Search by State or Keyword</h3>
            <p style="font-size: 0.84rem; color: #4B5563; line-height: 1.5;">Filter schools, colleges, universities, or books by your State, District, Class, or Subject.</p>
        </div>
        <div style="background: #FFFFFF; border: 1px solid #E5E7EB; border-radius: 10px; padding: 20px; text-align: center;">
            <div style="width: 36px; height: 36px; border-radius: 999px; background: #111827; color: #FFF; font-weight: 800; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 10px;">2</div>
            <h3 style="font-size: 1rem; font-weight: 800; color: #111827; margin-bottom: 6px;">Verify Credentials &amp; Details</h3>
            <p style="font-size: 0.84rem; color: #4B5563; line-height: 1.5;">Check AISHE codes, affiliation numbers, UDISE codes, chapters, and exam eligibility.</p>
        </div>
        <div style="background: #FFFFFF; border: 1px solid #E5E7EB; border-radius: 10px; padding: 20px; text-align: center;">
            <div style="width: 36px; height: 36px; border-radius: 999px; background: #16A34A; color: #FFF; font-weight: 800; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 10px;">3</div>
            <h3 style="font-size: 1rem; font-weight: 800; color: #111827; margin-bottom: 6px;">Access Official Portals or Enquire</h3>
            <p style="font-size: 0.84rem; color: #4B5563; line-height: 1.5;">Download official PDFs, visit authentic institutional portals, or request free counseling.</p>
        </div>
    </div>
</section>

<!-- Independence & Data Transparency Note -->
<div style="background: #FFFBEB; border: 1.5px solid #FDE68A; border-radius: var(--radius-md); padding: 20px 24px; margin-bottom: 32px; display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap;">
    <div style="flex: 1; min-width: 260px;">
        <strong style="color: #92400E; font-size: 0.95rem; display: block; margin-bottom: 4px;">Independent Public Platform</strong>
        <span style="font-size: 0.85rem; color: #78350F; line-height: 1.5; display: block;">
            OEDU is an independent platform not affiliated with any Central, State, or UT Government department. All data is compiled from open data sources, official websites, and authentic public records.
        </span>
    </div>
    <a href="disclaimer.php" class="btn btn-outline" style="border-color: #D97706; color: #92400E; font-size: 0.84rem;">
        Read Disclaimer →
    </a>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
