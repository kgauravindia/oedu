<?php
// database/update_all_ncert_books.php — Master catalog update for all NCERT books (Classes 1 to 12)
require_once dirname(__DIR__) . '/includes/db.php';
require_once __DIR__ . '/create_books_table.php';
require_once __DIR__ . '/create_chapters_table.php';

echo "Updating all NCERT Textbooks for Classes 1 to 12...\n";

// 1. Ensure all required subjects exist in `subject` table
$requiredSubjects = [
    ['Mathematics', 'mathematics'],
    ['Physics', 'physics'],
    ['Chemistry', 'chemistry'],
    ['Biology', 'biology'],
    ['Science', 'science'],
    ['Social Science', 'social-science'],
    ['History', 'history'],
    ['Geography', 'geography'],
    ['Political Science', 'political-science'],
    ['Economics', 'economics'],
    ['Business Studies', 'business-studies'],
    ['Accountancy', 'accountancy'],
    ['Sociology', 'sociology'],
    ['Psychology', 'psychology'],
    ['Computer Science', 'computer-science'],
    ['Informatics Practices', 'informatics-practices'],
    ['English', 'english'],
    ['Hindi', 'hindi'],
    ['Sanskrit', 'sanskrit'],
    ['Environmental Studies (EVS)', 'evs']
];

$stmtSubChk = $pdo->prepare("SELECT id FROM subject WHERE slug = ? OR name = ?");
$stmtSubIns = $pdo->prepare("INSERT INTO subject (name, slug, created_at, updated_at) VALUES (?, ?, NOW(), NOW())");

foreach ($requiredSubjects as $s) {
    $stmtSubChk->execute([$s[1], $s[0]]);
    if (!$stmtSubChk->fetch()) {
        $stmtSubIns->execute([$s[0], $s[1]]);
    }
}

// Fetch subject mapping
$subjectMap = $pdo->query("SELECT slug, id FROM subject")->fetchAll(PDO::FETCH_KEY_PAIR);
$subjectNameMap = $pdo->query("SELECT id, name FROM subject")->fetchAll(PDO::FETCH_KEY_PAIR);

// 2. Comprehensive Master Catalog of Textbooks (Classes 1 to 12)
$catalog = [
    // ==========================================
    // CLASS 12
    // ==========================================
    [
        'class' => 'Class 12', 'numeric' => 12, 'sub_slug' => 'mathematics',
        'title' => 'NCERT Class 12 Mathematics Part 1 & 2',
        'title_hi' => 'एनसीईआरटी कक्षा 12 गणित (भाग 1 एवं 2)',
        'slug' => 'ncert-class-12-mathematics',
        'code' => 'lemh1',
        'portal' => 'https://ncert.nic.in/textbook.php?lemh1=0-6',
        'zip' => 'https://ncert.nic.in/textbook/pdf/lemh1dd.zip',
        'desc' => 'Comprehensive NCERT Class 12 Mathematics textbook covering Relations and Functions, Inverse Trigonometric Functions, Matrices, Determinants, Calculus (Continuity, Differentiability, Applications of Derivatives, Integrals, Differential Equations), Vectors, 3D Geometry, Linear Programming, and Probability. Essential for CBSE Boards, JEE Main, and CUET.',
        'chapters' => [
            ['no' => 1, 'title' => 'Relations and Functions', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lemh101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lemh1=1-6'],
            ['no' => 2, 'title' => 'Inverse Trigonometric Functions', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lemh102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lemh1=2-6'],
            ['no' => 3, 'title' => 'Matrices', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lemh103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lemh1=3-6'],
            ['no' => 4, 'title' => 'Determinants', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lemh104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lemh1=4-6'],
            ['no' => 5, 'title' => 'Continuity and Differentiability', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lemh105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lemh1=5-6'],
            ['no' => 6, 'title' => 'Application of Derivatives', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lemh106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lemh1=6-6'],
            ['no' => 7, 'title' => 'Integrals (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lemh201.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lemh2=1-7'],
            ['no' => 8, 'title' => 'Application of Integrals (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lemh202.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lemh2=2-7'],
            ['no' => 9, 'title' => 'Differential Equations (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lemh203.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lemh2=3-7'],
            ['no' => 10, 'title' => 'Vector Algebra (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lemh204.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lemh2=4-7'],
            ['no' => 11, 'title' => 'Three Dimensional Geometry (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lemh205.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lemh2=5-7'],
            ['no' => 12, 'title' => 'Linear Programming (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lemh206.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lemh2=6-7'],
            ['no' => 13, 'title' => 'Probability (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lemh207.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lemh2=7-7'],
        ]
    ],
    [
        'class' => 'Class 12', 'numeric' => 12, 'sub_slug' => 'physics',
        'title' => 'NCERT Class 12 Physics Part 1 & 2',
        'title_hi' => 'एनसीईआरटी कक्षा 12 भौतिकी (भाग 1 एवं 2)',
        'slug' => 'ncert-class-12-physics',
        'code' => 'leph1',
        'portal' => 'https://ncert.nic.in/textbook.php?leph1=0-8',
        'zip' => 'https://ncert.nic.in/textbook/pdf/leph1dd.zip',
        'desc' => 'Complete NCERT Class 12 Physics textbook covering Electrostatics, Current Electricity, Magnetism, Electromagnetic Induction, Optics, Dual Nature, Atoms, Nuclei, and Semiconductors. Core preparation book for CBSE Boards, NEET-UG, and JEE Main.',
        'chapters' => [
            ['no' => 1, 'title' => 'Electric Charges and Fields', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leph101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leph1=1-8'],
            ['no' => 2, 'title' => 'Electrostatic Potential and Capacitance', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leph102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leph1=2-8'],
            ['no' => 3, 'title' => 'Current Electricity', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leph103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leph1=3-8'],
            ['no' => 4, 'title' => 'Moving Charges and Magnetism', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leph104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leph1=4-8'],
            ['no' => 5, 'title' => 'Magnetism and Matter', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leph105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leph1=5-8'],
            ['no' => 6, 'title' => 'Electromagnetic Induction', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leph106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leph1=6-8'],
            ['no' => 7, 'title' => 'Alternating Current', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leph107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leph1=7-8'],
            ['no' => 8, 'title' => 'Electromagnetic Waves', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leph108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leph1=8-8'],
            ['no' => 9, 'title' => 'Ray Optics and Optical Instruments (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leph201.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leph2=1-6'],
            ['no' => 10, 'title' => 'Wave Optics (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leph202.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leph2=2-6'],
            ['no' => 11, 'title' => 'Dual Nature of Radiation and Matter (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leph203.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leph2=3-6'],
            ['no' => 12, 'title' => 'Atoms (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leph204.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leph2=4-6'],
            ['no' => 13, 'title' => 'Nuclei (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leph205.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leph2=5-6'],
            ['no' => 14, 'title' => 'Semiconductor Electronics: Materials, Devices & Circuits (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leph206.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leph2=6-6'],
        ]
    ],
    [
        'class' => 'Class 12', 'numeric' => 12, 'sub_slug' => 'chemistry',
        'title' => 'NCERT Class 12 Chemistry Part 1 & 2',
        'title_hi' => 'एनसीईआरटी कक्षा 12 रसायन विज्ञान (भाग 1 एवं 2)',
        'slug' => 'ncert-class-12-chemistry',
        'code' => 'lech1',
        'portal' => 'https://ncert.nic.in/textbook.php?lech1=0-5',
        'zip' => 'https://ncert.nic.in/textbook/pdf/lech1dd.zip',
        'desc' => 'Updated rationalized NCERT Class 12 Chemistry textbook covering Solutions, Electrochemistry, Kinetics, d & f Block, Coordination Compounds, Organic Chemistry (Haloalkanes, Alcohols, Aldehydes, Amines), and Biomolecules. Essential for NEET-UG and JEE Main.',
        'chapters' => [
            ['no' => 1, 'title' => 'Solutions', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lech101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lech1=1-5'],
            ['no' => 2, 'title' => 'Electrochemistry', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lech102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lech1=2-5'],
            ['no' => 3, 'title' => 'Chemical Kinetics', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lech103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lech1=3-5'],
            ['no' => 4, 'title' => 'The d- and f-Block Elements', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lech104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lech1=4-5'],
            ['no' => 5, 'title' => 'Coordination Compounds', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lech105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lech1=5-5'],
            ['no' => 6, 'title' => 'Haloalkanes and Haloarenes (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lech201.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lech2=1-5'],
            ['no' => 7, 'title' => 'Alcohols, Phenols and Ethers (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lech202.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lech2=2-5'],
            ['no' => 8, 'title' => 'Aldehydes, Ketones and Carboxylic Acids (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lech203.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lech2=3-5'],
            ['no' => 9, 'title' => 'Amines (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lech204.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lech2=4-5'],
            ['no' => 10, 'title' => 'Biomolecules (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lech205.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lech2=5-5'],
        ]
    ],
    [
        'class' => 'Class 12', 'numeric' => 12, 'sub_slug' => 'biology',
        'title' => 'NCERT Class 12 Biology',
        'title_hi' => 'एनसीईआरटी कक्षा 12 जीव विज्ञान',
        'slug' => 'ncert-class-12-biology',
        'code' => 'lebo1',
        'portal' => 'https://ncert.nic.in/textbook.php?lebo1=0-13',
        'zip' => 'https://ncert.nic.in/textbook/pdf/lebo1dd.zip',
        'desc' => 'Complete NCERT Class 12 Biology textbook. Over 90% of questions in NEET-UG are framed directly from this textbook. Covers Reproduction, Genetics & Evolution, Biology in Human Welfare, Biotechnology, and Ecology.',
        'chapters' => [
            ['no' => 1, 'title' => 'Sexual Reproduction in Flowering Plants', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lebo101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lebo1=1-13'],
            ['no' => 2, 'title' => 'Human Reproduction', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lebo102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lebo1=2-13'],
            ['no' => 3, 'title' => 'Reproductive Health', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lebo103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lebo1=3-13'],
            ['no' => 4, 'title' => 'Principles of Inheritance and Variation', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lebo104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lebo1=4-13'],
            ['no' => 5, 'title' => 'Molecular Basis of Inheritance', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lebo105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lebo1=5-13'],
            ['no' => 6, 'title' => 'Evolution', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lebo106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lebo1=6-13'],
            ['no' => 7, 'title' => 'Human Health and Disease', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lebo107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lebo1=7-13'],
            ['no' => 8, 'title' => 'Microbes in Human Welfare', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lebo108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lebo1=8-13'],
            ['no' => 9, 'title' => 'Biotechnology: Principles and Processes', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lebo109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lebo1=9-13'],
            ['no' => 10, 'title' => 'Biotechnology and its Applications', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lebo110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lebo1=10-13'],
            ['no' => 11, 'title' => 'Organisms and Populations', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lebo111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lebo1=11-13'],
            ['no' => 12, 'title' => 'Ecosystem', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lebo112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lebo1=12-13'],
            ['no' => 13, 'title' => 'Biodiversity and Conservation', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lebo113.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lebo1=13-13'],
        ]
    ],
    [
        'class' => 'Class 12', 'numeric' => 12, 'sub_slug' => 'english',
        'title' => 'NCERT Class 12 English: Flamingo & Vistas',
        'title_hi' => 'एनसीईआरटी कक्षा 12 अंग्रेजी (फ्लेमिंगो एवं विस्टास)',
        'slug' => 'ncert-class-12-english',
        'code' => 'lefl1',
        'portal' => 'https://ncert.nic.in/textbook.php?lefl1=0-13',
        'zip' => 'https://ncert.nic.in/textbook/pdf/lefl1dd.zip',
        'desc' => 'Class 12 CBSE English Core textbook series comprising Flamingo (prose and poetry) and Vistas (supplementary reader). Core curriculum for board exams and CUET English language test.',
        'chapters' => [
            ['no' => 1, 'title' => 'The Last Lesson (Prose)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lefl101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lefl1=1-13'],
            ['no' => 2, 'title' => 'Lost Spring (Prose)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lefl102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lefl1=2-13'],
            ['no' => 3, 'title' => 'Deep Water (Prose)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lefl103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lefl1=3-13'],
            ['no' => 4, 'title' => 'The Rattrap (Prose)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lefl104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lefl1=4-13'],
            ['no' => 5, 'title' => 'Indigo (Prose)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lefl105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lefl1=5-13'],
            ['no' => 6, 'title' => 'Poets and Pancakes (Prose)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lefl106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lefl1=6-13'],
            ['no' => 7, 'title' => 'The Interview (Prose)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lefl107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lefl1=7-13'],
            ['no' => 8, 'title' => 'Going Places (Prose)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lefl108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lefl1=8-13'],
            ['no' => 9, 'title' => 'My Mother at Sixty-six (Poem)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lefl109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lefl1=9-13'],
            ['no' => 10, 'title' => 'Keeping Quiet (Poem)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lefl110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lefl1=10-13'],
            ['no' => 11, 'title' => 'A Thing of Beauty (Poem)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lefl111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lefl1=11-13'],
            ['no' => 12, 'title' => 'A Roadside Stand (Poem)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lefl112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lefl1=12-13'],
            ['no' => 13, 'title' => 'Aunt Jennifer\'s Tigers (Poem)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lefl113.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lefl1=13-13'],
            ['no' => 14, 'title' => 'The Third Level (Vistas)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/levs101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?levs1=1-6'],
            ['no' => 15, 'title' => 'The Tiger King (Vistas)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/levs102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?levs1=2-6'],
            ['no' => 16, 'title' => 'Journey to the end of the Earth (Vistas)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/levs103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?levs1=3-6'],
        ]
    ],
    [
        'class' => 'Class 12', 'numeric' => 12, 'sub_slug' => 'hindi',
        'title' => 'NCERT Class 12 Hindi: Aroh & Vitan (आरोह एवं वितान भाग-2)',
        'title_hi' => 'एनसीईआरटी कक्षा 12 हिन्दी (आरोह एवं वितान)',
        'slug' => 'ncert-class-12-hindi',
        'code' => 'lhas1',
        'portal' => 'https://ncert.nic.in/textbook.php?lhas1=0-14',
        'zip' => 'https://ncert.nic.in/textbook/pdf/lhas1dd.zip',
        'desc' => 'Official Class 12 Hindi Core textbooks comprising Aroh Part 2 (Kavya Khand & Gadya Khand) and Vitan Part 2 supplementary reader.',
        'chapters' => [
            ['no' => 1, 'title' => 'आत्मपरिचय, एक गीत - हरिवंश राय बच्चन', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lhas101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lhas1=1-14'],
            ['no' => 2, 'title' => 'पतंग - आलोक धन्वा', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lhas102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lhas1=2-14'],
            ['no' => 3, 'title' => 'कविता के बहाने, बात सीधी थी पर - कुँवर नारायण', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lhas103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lhas1=3-14'],
            ['no' => 4, 'title' => 'कैमरे में बंद अपाहिज - रघुवीर सहाय', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lhas104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lhas1=4-14'],
            ['no' => 5, 'title' => 'उषा - शमशेर बहादुर सिंह', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lhas105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lhas1=5-14'],
            ['no' => 6, 'title' => 'बादल राग - सूर्यकांत त्रिपाठी निराला', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lhas106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lhas1=6-14'],
            ['no' => 7, 'title' => 'कवितावली एवं लक्ष्मण मूर्छा - तुलसीदास', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lhas107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lhas1=7-14'],
            ['no' => 8, 'title' => 'रुबाइयाँ एवं गज़ल - फ़िराक़ गोरखपुरी', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lhas108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lhas1=8-14'],
            ['no' => 9, 'title' => 'भक्तिन - महादेवी वर्मा', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lhas109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lhas1=9-14'],
            ['no' => 10, 'title' => 'बाज़ार दर्शन - जैनेंद्र कुमार', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lhas110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lhas1=10-14'],
            ['no' => 11, 'title' => 'काले मेघा पानी दे - धर्मवीर भारती', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lhas111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lhas1=11-14'],
            ['no' => 12, 'title' => 'पहलवान की ढोलक - फणीश्वर नाथ रेणु', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lhas112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lhas1=12-14'],
            ['no' => 13, 'title' => 'सिल्वर वैडिंग (वितान भाग-2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lhvt101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lhvt1=1-3'],
            ['no' => 14, 'title' => 'जूझ - आनंद यादव (वितान भाग-2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lhvt102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lhvt1=2-3'],
        ]
    ],
    [
        'class' => 'Class 12', 'numeric' => 12, 'sub_slug' => 'economics',
        'title' => 'NCERT Class 12 Economics: Macroeconomics & Microeconomics',
        'title_hi' => 'एनसीईआरटी कक्षा 12 अर्थशास्त्र',
        'slug' => 'ncert-class-12-economics',
        'code' => 'leec1',
        'portal' => 'https://ncert.nic.in/textbook.php?leec1=0-6',
        'zip' => 'https://ncert.nic.in/textbook/pdf/leec1dd.zip',
        'desc' => 'Class 12 Economics covering Introductory Macroeconomics (National Income, Money, Banking, Government Budget) and Microeconomics (Consumer Behaviour, Production, Market Equilibrium).',
        'chapters' => [
            ['no' => 1, 'title' => 'Introduction to Macroeconomics', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leec101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leec1=1-6'],
            ['no' => 2, 'title' => 'National Income Accounting', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leec102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leec1=2-6'],
            ['no' => 3, 'title' => 'Money and Banking', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leec103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leec1=3-6'],
            ['no' => 4, 'title' => 'Determination of Income and Employment', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leec104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leec1=4-6'],
            ['no' => 5, 'title' => 'Government Budget and the Economy', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leec105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leec1=5-6'],
            ['no' => 6, 'title' => 'Open Economy Macroeconomics', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leec106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leec1=6-6'],
            ['no' => 7, 'title' => 'Introduction to Microeconomics', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leec201.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leec2=1-6'],
            ['no' => 8, 'title' => 'Theory of Consumer Behaviour', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leec202.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leec2=2-6'],
            ['no' => 9, 'title' => 'Production and Costs', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leec203.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leec2=3-6'],
            ['no' => 10, 'title' => 'The Theory of the Firm under Perfect Competition', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leec204.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leec2=4-6'],
            ['no' => 11, 'title' => 'Market Equilibrium', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leec205.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leec2=5-6'],
            ['no' => 12, 'title' => 'Non-Competitive Markets', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leec206.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leec2=6-6'],
        ]
    ],
    [
        'class' => 'Class 12', 'numeric' => 12, 'sub_slug' => 'business-studies',
        'title' => 'NCERT Class 12 Business Studies Part 1 & 2',
        'title_hi' => 'एनसीईआरटी कक्षा 12 व्यवसाय अध्ययन',
        'slug' => 'ncert-class-12-business-studies',
        'code' => 'lebs1',
        'portal' => 'https://ncert.nic.in/textbook.php?lebs1=0-8',
        'zip' => 'https://ncert.nic.in/textbook/pdf/lebs1dd.zip',
        'desc' => 'Business Studies textbook covering Principles and Functions of Management and Business Finance & Marketing.',
        'chapters' => [
            ['no' => 1, 'title' => 'Nature and Significance of Management', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lebs101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lebs1=1-8'],
            ['no' => 2, 'title' => 'Principles of Management', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lebs102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lebs1=2-8'],
            ['no' => 3, 'title' => 'Business Environment', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lebs103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lebs1=3-8'],
            ['no' => 4, 'title' => 'Planning', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lebs104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lebs1=4-8'],
            ['no' => 5, 'title' => 'Organising', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lebs105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lebs1=5-8'],
            ['no' => 6, 'title' => 'Staffing', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lebs106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lebs1=6-8'],
            ['no' => 7, 'title' => 'Directing', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lebs107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lebs1=7-8'],
            ['no' => 8, 'title' => 'Controlling', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lebs108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lebs1=8-8'],
            ['no' => 9, 'title' => 'Financial Management', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lebs201.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lebs2=1-4'],
            ['no' => 10, 'title' => 'Financial Markets', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lebs202.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lebs2=2-4'],
            ['no' => 11, 'title' => 'Marketing Management', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lebs203.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lebs2=3-4'],
            ['no' => 12, 'title' => 'Consumer Protection', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lebs204.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lebs2=4-4'],
        ]
    ],
    [
        'class' => 'Class 12', 'numeric' => 12, 'sub_slug' => 'accountancy',
        'title' => 'NCERT Class 12 Accountancy Part 1 & 2',
        'title_hi' => 'एनसीईआरटी कक्षा 12 लेखाशास्त्र',
        'slug' => 'ncert-class-12-accountancy',
        'code' => 'leac1',
        'portal' => 'https://ncert.nic.in/textbook.php?leac1=0-4',
        'zip' => 'https://ncert.nic.in/textbook/pdf/leac1dd.zip',
        'desc' => 'NCERT Class 12 Accountancy covering Partnership Accounts, Company Accounts, and Financial Statement Analysis.',
        'chapters' => [
            ['no' => 1, 'title' => 'Accounting for Partnership: Basic Concepts', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leac101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leac1=1-4'],
            ['no' => 2, 'title' => 'Admission of a Partner', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leac102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leac1=2-4'],
            ['no' => 3, 'title' => 'Retirement/Death of a Partner', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leac103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leac1=3-4'],
            ['no' => 4, 'title' => 'Dissolution of Partnership Firm', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leac104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leac1=4-4'],
            ['no' => 5, 'title' => 'Accounting for Share Capital', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leac201.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leac2=1-6'],
            ['no' => 6, 'title' => 'Issue and Redemption of Debentures', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leac202.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leac2=2-6'],
            ['no' => 7, 'title' => 'Financial Statements of a Company', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leac203.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leac2=3-6'],
            ['no' => 8, 'title' => 'Analysis of Financial Statements', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leac204.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leac2=4-6'],
            ['no' => 9, 'title' => 'Accounting Ratios', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leac205.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leac2=5-6'],
            ['no' => 10, 'title' => 'Cash Flow Statement', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leac206.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leac2=6-6'],
        ]
    ],
    [
        'class' => 'Class 12', 'numeric' => 12, 'sub_slug' => 'history',
        'title' => 'NCERT Class 12 History: Themes in Indian History Part 1, 2 & 3',
        'title_hi' => 'एनसीईआरटी कक्षा 12 इतिहास (भारतीय इतिहास के कुछ विषय)',
        'slug' => 'ncert-class-12-history',
        'code' => 'lehs1',
        'portal' => 'https://ncert.nic.in/textbook.php?lehs1=0-4',
        'zip' => 'https://ncert.nic.in/textbook/pdf/lehs1dd.zip',
        'desc' => 'Class 12 History covering Ancient India (Harappa, Early States), Medieval India (Travellers, Bhakti-Sufi, Vijayanagara), and Modern India (Colonialism, 1857 Revolt, Mahatma Gandhi, Constitution).',
        'chapters' => [
            ['no' => 1, 'title' => 'Bricks, Beads and Bones (Harappan Civilisation)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lehs101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lehs1=1-4'],
            ['no' => 2, 'title' => 'Kings, Farmers and Towns (Early States & Economies)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lehs102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lehs1=2-4'],
            ['no' => 3, 'title' => 'Kinship, Caste and Class (Early Societies)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lehs103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lehs1=3-4'],
            ['no' => 4, 'title' => 'Thinkers, Beliefs and Buildings (Cultural Developments)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lehs104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lehs1=4-4'],
            ['no' => 5, 'title' => 'Through the Eyes of Travellers (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lehs201.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lehs2=1-4'],
            ['no' => 6, 'title' => 'Bhakti-Sufi Traditions (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lehs202.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lehs2=2-4'],
            ['no' => 7, 'title' => 'An Imperial Capital: Vijayanagara (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lehs203.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lehs2=3-4'],
            ['no' => 8, 'title' => 'Peasants, Zamindars and the State (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lehs204.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lehs2=4-4'],
            ['no' => 9, 'title' => 'Colonialism and the Countryside (Part 3)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lehs301.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lehs3=1-4'],
            ['no' => 10, 'title' => 'Rebels and the Raj (1857 Revolt) (Part 3)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lehs302.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lehs3=2-4'],
            ['no' => 11, 'title' => 'Mahatma Gandhi and the Nationalist Movement (Part 3)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lehs303.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lehs3=3-4'],
            ['no' => 12, 'title' => 'Framing the Constitution (Part 3)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lehs304.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lehs3=4-4'],
        ]
    ],
    [
        'class' => 'Class 12', 'numeric' => 12, 'sub_slug' => 'political-science',
        'title' => 'NCERT Class 12 Political Science: Contemporary World & Indian Politics',
        'title_hi' => 'एनसीईआरटी कक्षा 12 राजनीति विज्ञान',
        'slug' => 'ncert-class-12-political-science',
        'code' => 'leps1',
        'portal' => 'https://ncert.nic.in/textbook.php?leps1=0-7',
        'zip' => 'https://ncert.nic.in/textbook/pdf/leps1dd.zip',
        'desc' => 'Class 12 Political Science textbook covering Contemporary World Politics and Politics in India Since Independence.',
        'chapters' => [
            ['no' => 1, 'title' => 'The End of Bipolarity', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leps101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leps1=1-7'],
            ['no' => 2, 'title' => 'Contemporary Centres of Power', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leps102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leps1=2-7'],
            ['no' => 3, 'title' => 'Contemporary South Asia', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leps103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leps1=3-7'],
            ['no' => 4, 'title' => 'International Organisations', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leps104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leps1=4-7'],
            ['no' => 5, 'title' => 'Security in the Contemporary World', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leps105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leps1=5-7'],
            ['no' => 6, 'title' => 'Environment and Natural Resources', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leps106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leps1=6-7'],
            ['no' => 7, 'title' => 'Globalisation', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leps107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leps1=7-7'],
            ['no' => 8, 'title' => 'Challenges of Nation-Building (India)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leps201.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leps2=1-8'],
            ['no' => 9, 'title' => 'Era of One-Party Dominance (India)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leps202.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leps2=2-8'],
            ['no' => 10, 'title' => 'Politics of Planned Development (India)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leps203.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leps2=3-8'],
            ['no' => 11, 'title' => 'India\'s External Relations', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leps204.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leps2=4-8'],
            ['no' => 12, 'title' => 'Challenges to and Restoration of the Congress System', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leps205.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leps2=5-8'],
            ['no' => 13, 'title' => 'The Crisis of Democratic Order', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leps206.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leps2=6-8'],
            ['no' => 14, 'title' => 'Regional Aspirations', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leps207.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leps2=7-8'],
            ['no' => 15, 'title' => 'Recent Developments in Indian Politics', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leps208.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leps2=8-8'],
        ]
    ],
    [
        'class' => 'Class 12', 'numeric' => 12, 'sub_slug' => 'geography',
        'title' => 'NCERT Class 12 Geography: Human Geography & India',
        'title_hi' => 'एनसीईआरटी कक्षा 12 भूगोल (मानव भूगोल के मूल सिद्धांत एवं भारत)',
        'slug' => 'ncert-class-12-geography',
        'code' => 'legy1',
        'portal' => 'https://ncert.nic.in/textbook.php?legy1=0-8',
        'zip' => 'https://ncert.nic.in/textbook/pdf/legy1dd.zip',
        'desc' => 'Class 12 Geography series: Fundamentals of Human Geography and India: People and Economy.',
        'chapters' => [
            ['no' => 1, 'title' => 'Human Geography: Nature and Scope', 'pdf' => 'https://ncert.nic.in/textbook/pdf/legy101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?legy1=1-8'],
            ['no' => 2, 'title' => 'The World Population: Distribution, Density and Growth', 'pdf' => 'https://ncert.nic.in/textbook/pdf/legy102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?legy1=2-8'],
            ['no' => 3, 'title' => 'Human Development', 'pdf' => 'https://ncert.nic.in/textbook/pdf/legy103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?legy1=3-8'],
            ['no' => 4, 'title' => 'Primary Activities', 'pdf' => 'https://ncert.nic.in/textbook/pdf/legy104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?legy1=4-8'],
            ['no' => 5, 'title' => 'Secondary Activities', 'pdf' => 'https://ncert.nic.in/textbook/pdf/legy105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?legy1=5-8'],
            ['no' => 6, 'title' => 'Tertiary and Quaternary Activities', 'pdf' => 'https://ncert.nic.in/textbook/pdf/legy106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?legy1=6-8'],
            ['no' => 7, 'title' => 'Transport and Communication', 'pdf' => 'https://ncert.nic.in/textbook/pdf/legy107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?legy1=7-8'],
            ['no' => 8, 'title' => 'International Trade', 'pdf' => 'https://ncert.nic.in/textbook/pdf/legy108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?legy1=8-8'],
            ['no' => 9, 'title' => 'Population: Distribution, Density, Growth (India)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/legy201.pdf', 'read' => 'https://ncert.nic.in/textbook.php?legy2=1-9'],
            ['no' => 10, 'title' => 'Human Settlements (India)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/legy202.pdf', 'read' => 'https://ncert.nic.in/textbook.php?legy2=2-9'],
            ['no' => 11, 'title' => 'Land Resources and Agriculture (India)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/legy203.pdf', 'read' => 'https://ncert.nic.in/textbook.php?legy2=3-9'],
            ['no' => 12, 'title' => 'Water Resources (India)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/legy204.pdf', 'read' => 'https://ncert.nic.in/textbook.php?legy2=4-9'],
            ['no' => 13, 'title' => 'Mineral and Energy Resources (India)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/legy205.pdf', 'read' => 'https://ncert.nic.in/textbook.php?legy2=5-9'],
        ]
    ],
    [
        'class' => 'Class 12', 'numeric' => 12, 'sub_slug' => 'computer-science',
        'title' => 'NCERT Class 12 Computer Science (Python)',
        'title_hi' => 'एनसीईआरटी कक्षा 12 कंप्यूटर विज्ञान (पायथन)',
        'slug' => 'ncert-class-12-computer-science',
        'code' => 'lecs1',
        'portal' => 'https://ncert.nic.in/textbook.php?lecs1=0-13',
        'zip' => 'https://ncert.nic.in/textbook/pdf/lecs1dd.zip',
        'desc' => 'Class 12 Computer Science covering Python programming, data structures (stacks, queues), computer networks, SQL, and cyber law.',
        'chapters' => [
            ['no' => 1, 'title' => 'Python Revision Tour', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lecs101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lecs1=1-13'],
            ['no' => 2, 'title' => 'Functions in Python', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lecs102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lecs1=2-13'],
            ['no' => 3, 'title' => 'File Handling', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lecs103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lecs1=3-13'],
            ['no' => 4, 'title' => 'Using Python Libraries', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lecs104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lecs1=4-13'],
            ['no' => 5, 'title' => 'Recursion', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lecs105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lecs1=5-13'],
            ['no' => 6, 'title' => 'Idea of Algorithmic Efficiency', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lecs106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lecs1=6-13'],
            ['no' => 7, 'title' => 'Data Visualisation using Pyplot', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lecs107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lecs1=7-13'],
            ['no' => 8, 'title' => 'Data Structures: Linear Lists & Stacks', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lecs108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lecs1=8-13'],
            ['no' => 9, 'title' => 'Computer Networks', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lecs109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lecs1=9-13'],
            ['no' => 10, 'title' => 'Database Concepts and SQL', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lecs110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lecs1=10-13'],
            ['no' => 11, 'title' => 'Interface Python with SQL', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lecs111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lecs1=11-13'],
            ['no' => 12, 'title' => 'Society, Law and Ethics', 'pdf' => 'https://ncert.nic.in/textbook/pdf/lecs112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?lecs1=12-13'],
        ]
    ],

    // ==========================================
    // CLASS 11
    // ==========================================
    [
        'class' => 'Class 11', 'numeric' => 11, 'sub_slug' => 'mathematics',
        'title' => 'NCERT Class 11 Mathematics',
        'title_hi' => 'एनसीईआरटी कक्षा 11 गणित',
        'slug' => 'ncert-class-11-mathematics',
        'code' => 'kemh1',
        'portal' => 'https://ncert.nic.in/textbook.php?kemh1=0-14',
        'zip' => 'https://ncert.nic.in/textbook/pdf/kemh1dd.zip',
        'desc' => 'Foundational mathematics curriculum for senior secondary covering Sets, Functions, Trigonometry, Algebra, Coordinate Geometry, Calculus, Statistics, and Probability.',
        'chapters' => [
            ['no' => 1, 'title' => 'Sets', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kemh101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kemh1=1-14'],
            ['no' => 2, 'title' => 'Relations and Functions', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kemh102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kemh1=2-14'],
            ['no' => 3, 'title' => 'Trigonometric Functions', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kemh103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kemh1=3-14'],
            ['no' => 4, 'title' => 'Complex Numbers and Quadratic Equations', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kemh104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kemh1=4-14'],
            ['no' => 5, 'title' => 'Linear Inequalities', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kemh105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kemh1=5-14'],
            ['no' => 6, 'title' => 'Permutations and Combinations', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kemh106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kemh1=6-14'],
            ['no' => 7, 'title' => 'Binomial Theorem', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kemh107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kemh1=7-14'],
            ['no' => 8, 'title' => 'Sequences and Series', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kemh108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kemh1=8-14'],
            ['no' => 9, 'title' => 'Straight Lines', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kemh109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kemh1=9-14'],
            ['no' => 10, 'title' => 'Conic Sections', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kemh110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kemh1=10-14'],
            ['no' => 11, 'title' => 'Introduction to Three Dimensional Geometry', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kemh111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kemh1=11-14'],
            ['no' => 12, 'title' => 'Limits and Derivatives', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kemh112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kemh1=12-14'],
            ['no' => 13, 'title' => 'Statistics', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kemh113.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kemh1=13-14'],
            ['no' => 14, 'title' => 'Probability', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kemh114.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kemh1=14-14'],
        ]
    ],
    [
        'class' => 'Class 11', 'numeric' => 11, 'sub_slug' => 'physics',
        'title' => 'NCERT Class 11 Physics Part 1 & 2',
        'title_hi' => 'एनसीईआरटी कक्षा 11 भौतिकी (भाग 1 एवं 2)',
        'slug' => 'ncert-class-11-physics',
        'code' => 'keph1',
        'portal' => 'https://ncert.nic.in/textbook.php?keph1=0-7',
        'zip' => 'https://ncert.nic.in/textbook/pdf/keph1dd.zip',
        'desc' => 'Foundational physics textbook covering Kinematics, Laws of Motion, Work Energy, Rotational Motion, Gravitation, Solids, Fluids, Thermodynamics, and Waves.',
        'chapters' => [
            ['no' => 1, 'title' => 'Units and Measurements', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keph101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keph1=1-7'],
            ['no' => 2, 'title' => 'Motion in a Straight Line', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keph102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keph1=2-7'],
            ['no' => 3, 'title' => 'Motion in a Plane', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keph103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keph1=3-7'],
            ['no' => 4, 'title' => 'Laws of Motion', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keph104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keph1=4-7'],
            ['no' => 5, 'title' => 'Work, Energy and Power', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keph105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keph1=5-7'],
            ['no' => 6, 'title' => 'System of Particles and Rotational Motion', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keph106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keph1=6-7'],
            ['no' => 7, 'title' => 'Gravitation', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keph107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keph1=7-7'],
            ['no' => 8, 'title' => 'Mechanical Properties of Solids (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keph201.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keph2=1-7'],
            ['no' => 9, 'title' => 'Mechanical Properties of Fluids (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keph202.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keph2=2-7'],
            ['no' => 10, 'title' => 'Thermal Properties of Matter (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keph203.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keph2=3-7'],
            ['no' => 11, 'title' => 'Thermodynamics (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keph204.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keph2=4-7'],
            ['no' => 12, 'title' => 'Kinetic Theory (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keph205.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keph2=5-7'],
            ['no' => 13, 'title' => 'Oscillations (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keph206.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keph2=6-7'],
            ['no' => 14, 'title' => 'Waves (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keph207.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keph2=7-7'],
        ]
    ],
    [
        'class' => 'Class 11', 'numeric' => 11, 'sub_slug' => 'chemistry',
        'title' => 'NCERT Class 11 Chemistry Part 1 & 2',
        'title_hi' => 'एनसीईआरटी कक्षा 11 रसायन विज्ञान (भाग 1 एवं 2)',
        'slug' => 'ncert-class-11-chemistry',
        'code' => 'kech1',
        'portal' => 'https://ncert.nic.in/textbook.php?kech1=0-6',
        'zip' => 'https://ncert.nic.in/textbook/pdf/kech1dd.zip',
        'desc' => 'Foundational chemistry covering Atomic Structure, Periodic Classification, Chemical Bonding, Thermodynamics, Equilibrium, Redox, and Organic Chemistry fundamentals.',
        'chapters' => [
            ['no' => 1, 'title' => 'Some Basic Concepts of Chemistry', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kech101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kech1=1-6'],
            ['no' => 2, 'title' => 'Structure of Atom', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kech102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kech1=2-6'],
            ['no' => 3, 'title' => 'Classification of Elements and Periodicity in Properties', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kech103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kech1=3-6'],
            ['no' => 4, 'title' => 'Chemical Bonding and Molecular Structure', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kech104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kech1=4-6'],
            ['no' => 5, 'title' => 'Thermodynamics', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kech105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kech1=5-6'],
            ['no' => 6, 'title' => 'Equilibrium', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kech106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kech1=6-6'],
            ['no' => 7, 'title' => 'Redox Reactions (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kech201.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kech2=1-3'],
            ['no' => 8, 'title' => 'Organic Chemistry: Some Basic Principles and Techniques (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kech202.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kech2=2-3'],
            ['no' => 9, 'title' => 'Hydrocarbons (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kech203.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kech2=3-3'],
        ]
    ],
    [
        'class' => 'Class 11', 'numeric' => 11, 'sub_slug' => 'biology',
        'title' => 'NCERT Class 11 Biology',
        'title_hi' => 'एनसीईआरटी कक्षा 11 जीव विज्ञान',
        'slug' => 'ncert-class-11-biology',
        'code' => 'kebo1',
        'portal' => 'https://ncert.nic.in/textbook.php?kebo1=0-19',
        'zip' => 'https://ncert.nic.in/textbook/pdf/kebo1dd.zip',
        'desc' => 'Comprehensive NCERT Class 11 Biology textbook. Primary foundation for medical entrance exams like NEET-UG. Covers Diversity, Structural Organisation, Cell Biology, Plant Physiology, and Human Physiology.',
        'chapters' => [
            ['no' => 1, 'title' => 'The Living World', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebo101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebo1=1-19'],
            ['no' => 2, 'title' => 'Biological Classification', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebo102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebo1=2-19'],
            ['no' => 3, 'title' => 'Plant Kingdom', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebo103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebo1=3-19'],
            ['no' => 4, 'title' => 'Animal Kingdom', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebo104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebo1=4-19'],
            ['no' => 5, 'title' => 'Morphology of Flowering Plants', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebo105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebo1=5-19'],
            ['no' => 6, 'title' => 'Anatomy of Flowering Plants', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebo106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebo1=6-19'],
            ['no' => 7, 'title' => 'Structural Organisation in Animals', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebo107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebo1=7-19'],
            ['no' => 8, 'title' => 'Cell: The Unit of Life', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebo108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebo1=8-19'],
            ['no' => 9, 'title' => 'Biomolecules', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebo109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebo1=9-19'],
            ['no' => 10, 'title' => 'Cell Cycle and Cell Division', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebo110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebo1=10-19'],
            ['no' => 11, 'title' => 'Photosynthesis in Higher Plants', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebo111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebo1=11-19'],
            ['no' => 12, 'title' => 'Respiration in Plants', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebo112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebo1=12-19'],
            ['no' => 13, 'title' => 'Plant Growth and Development', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebo113.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebo1=13-19'],
            ['no' => 14, 'title' => 'Breathing and Exchange of Gases', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebo114.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebo1=14-19'],
            ['no' => 15, 'title' => 'Body Fluids and Circulation', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebo115.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebo1=15-19'],
            ['no' => 16, 'title' => 'Excretory Products and their Elimination', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebo116.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebo1=16-19'],
            ['no' => 17, 'title' => 'Locomotion and Movement', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebo117.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebo1=17-19'],
            ['no' => 18, 'title' => 'Neural Control and Coordination', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebo118.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebo1=18-19'],
            ['no' => 19, 'title' => 'Chemical Coordination and Integration', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebo119.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebo1=19-19'],
        ]
    ],
    [
        'class' => 'Class 11', 'numeric' => 11, 'sub_slug' => 'english',
        'title' => 'NCERT Class 11 English: Hornbill & Snapshots',
        'title_hi' => 'एनसीईआरटी कक्षा 11 अंग्रेजी (हॉर्नबिल एवं स्नैपशॉट्स)',
        'slug' => 'ncert-class-11-english',
        'code' => 'kehb1',
        'portal' => 'https://ncert.nic.in/textbook.php?kehb1=0-9',
        'zip' => 'https://ncert.nic.in/textbook/pdf/kehb1dd.zip',
        'desc' => 'Class 11 English textbook Hornbill (prose and poetry) and supplementary reader Snapshots.',
        'chapters' => [
            ['no' => 1, 'title' => 'The Portrait of a Lady', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kehb101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kehb1=1-9'],
            ['no' => 2, 'title' => 'We\'re Not Afraid to Die... If We Can All Be Together', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kehb102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kehb1=2-9'],
            ['no' => 3, 'title' => 'Discovering Tut: the Saga Continues', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kehb103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kehb1=3-9'],
            ['no' => 4, 'title' => 'The Laburnum Top (Poem)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kehb104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kehb1=4-9'],
            ['no' => 5, 'title' => 'The Voice of the Rain (Poem)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kehb105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kehb1=5-9'],
            ['no' => 6, 'title' => 'Childhood (Poem)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kehb106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kehb1=6-9'],
            ['no' => 7, 'title' => 'The Adventure', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kehb107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kehb1=7-9'],
            ['no' => 8, 'title' => 'Silk Road', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kehb108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kehb1=8-9'],
            ['no' => 9, 'title' => 'Father to Son (Poem)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kehb109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kehb1=9-9'],
            ['no' => 10, 'title' => 'The Summer of the Beautiful White Horse (Snapshots)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kesn101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kesn1=1-5'],
            ['no' => 11, 'title' => 'The Address (Snapshots)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kesn102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kesn1=2-5'],
            ['no' => 12, 'title' => 'Mother\'s Day (Snapshots)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kesn103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kesn1=3-5'],
            ['no' => 13, 'title' => 'Birth (Snapshots)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kesn104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kesn1=4-5'],
            ['no' => 14, 'title' => 'The Tale of Melon City (Snapshots)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kesn105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kesn1=5-5'],
        ]
    ],
    [
        'class' => 'Class 11', 'numeric' => 11, 'sub_slug' => 'economics',
        'title' => 'NCERT Class 11 Economics: Statistics & Indian Economic Development',
        'title_hi' => 'एनसीईआरटी कक्षा 11 अर्थशास्त्र (सांख्यिकी एवं भारतीय अर्थव्यवस्था का विकास)',
        'slug' => 'ncert-class-11-economics',
        'code' => 'keec1',
        'portal' => 'https://ncert.nic.in/textbook.php?keec1=0-8',
        'zip' => 'https://ncert.nic.in/textbook/pdf/keec1dd.zip',
        'desc' => 'Class 11 Economics covering Statistics for Economics and Indian Economic Development from independence to economic reforms.',
        'chapters' => [
            ['no' => 1, 'title' => 'Introduction to Statistics', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keec101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keec1=1-8'],
            ['no' => 2, 'title' => 'Collection of Data', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keec102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keec1=2-8'],
            ['no' => 3, 'title' => 'Organisation of Data', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keec103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keec1=3-8'],
            ['no' => 4, 'title' => 'Presentation of Data', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keec104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keec1=4-8'],
            ['no' => 5, 'title' => 'Measures of Central Tendency', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keec105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keec1=5-8'],
            ['no' => 6, 'title' => 'Correlation', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keec106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keec1=6-8'],
            ['no' => 7, 'title' => 'Index Numbers', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keec107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keec1=7-8'],
            ['no' => 8, 'title' => 'Indian Economy on the Eve of Independence', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keec201.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keec2=1-8'],
            ['no' => 9, 'title' => 'Indian Economy 1950–1990', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keec202.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keec2=2-8'],
            ['no' => 10, 'title' => 'Liberalisation, Privatisation and Globalisation: An Appraisal', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keec203.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keec2=3-8'],
            ['no' => 11, 'title' => 'Human Capital Formation in India', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keec204.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keec2=4-8'],
            ['no' => 12, 'title' => 'Rural Development & Employment', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keec205.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keec2=5-8'],
        ]
    ],
    [
        'class' => 'Class 11', 'numeric' => 11, 'sub_slug' => 'business-studies',
        'title' => 'NCERT Class 11 Business Studies',
        'title_hi' => 'एनसीईआरटी कक्षा 11 व्यवसाय अध्ययन',
        'slug' => 'ncert-class-11-business-studies',
        'code' => 'kebs1',
        'portal' => 'https://ncert.nic.in/textbook.php?kebs1=0-10',
        'zip' => 'https://ncert.nic.in/textbook/pdf/kebs1dd.zip',
        'desc' => 'Foundational Business Studies textbook covering Evolution of Business, Forms of Business Organisation, Private & Public Enterprises, Business Services, and Trade.',
        'chapters' => [
            ['no' => 1, 'title' => 'Evolution and Fundamentals of Business', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebs101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebs1=1-10'],
            ['no' => 2, 'title' => 'Forms of Business Organisation', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebs102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebs1=2-10'],
            ['no' => 3, 'title' => 'Private, Public and Global Enterprises', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebs103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebs1=3-10'],
            ['no' => 4, 'title' => 'Business Services', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebs104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebs1=4-10'],
            ['no' => 5, 'title' => 'Emerging Modes of Business', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebs105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebs1=5-10'],
            ['no' => 6, 'title' => 'Social Responsibilities of Business and Business Ethics', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebs106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebs1=6-10'],
            ['no' => 7, 'title' => 'Sources of Business Finance', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebs107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebs1=7-10'],
            ['no' => 8, 'title' => 'Small Business and Enterprises', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebs108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebs1=8-10'],
            ['no' => 9, 'title' => 'Internal Trade', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebs109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebs1=9-10'],
            ['no' => 10, 'title' => 'International Business', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kebs110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kebs1=10-10'],
        ]
    ],

    // ==========================================
    // CLASS 10
    // ==========================================
    [
        'class' => 'Class 10', 'numeric' => 10, 'sub_slug' => 'mathematics',
        'title' => 'NCERT Class 10 Mathematics',
        'title_hi' => 'एनसीईआरटी कक्षा 10 गणित',
        'slug' => 'ncert-class-10-mathematics',
        'code' => 'jemh1',
        'portal' => 'https://ncert.nic.in/textbook.php?jemh1=0-14',
        'zip' => 'https://ncert.nic.in/textbook/pdf/jemh1dd.zip',
        'desc' => 'Official Class 10 Mathematics textbook prescribed by CBSE and State Boards for the 10th Board Examinations. Covers Real Numbers, Polynomials, Linear Equations, Quadratic Equations, AP, Triangles, Coordinate Geometry, Trigonometry, Circles, Mensuration, Statistics, and Probability.',
        'chapters' => [
            ['no' => 1, 'title' => 'Real Numbers', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jemh101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jemh1=1-14'],
            ['no' => 2, 'title' => 'Polynomials', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jemh102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jemh1=2-14'],
            ['no' => 3, 'title' => 'Pair of Linear Equations in Two Variables', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jemh103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jemh1=3-14'],
            ['no' => 4, 'title' => 'Quadratic Equations', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jemh104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jemh1=4-14'],
            ['no' => 5, 'title' => 'Arithmetic Progressions', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jemh105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jemh1=5-14'],
            ['no' => 6, 'title' => 'Triangles', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jemh106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jemh1=6-14'],
            ['no' => 7, 'title' => 'Coordinate Geometry', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jemh107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jemh1=7-14'],
            ['no' => 8, 'title' => 'Introduction to Trigonometry', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jemh108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jemh1=8-14'],
            ['no' => 9, 'title' => 'Some Applications of Trigonometry', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jemh109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jemh1=9-14'],
            ['no' => 10, 'title' => 'Circles', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jemh110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jemh1=10-14'],
            ['no' => 11, 'title' => 'Areas Related to Circles', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jemh111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jemh1=11-14'],
            ['no' => 12, 'title' => 'Surface Areas and Volumes', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jemh112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jemh1=12-14'],
            ['no' => 13, 'title' => 'Statistics', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jemh113.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jemh1=13-14'],
            ['no' => 14, 'title' => 'Probability', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jemh114.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jemh1=14-14'],
        ]
    ],
    [
        'class' => 'Class 10', 'numeric' => 10, 'sub_slug' => 'science',
        'title' => 'NCERT Class 10 Science (Physics, Chemistry & Biology)',
        'title_hi' => 'एनसीईआरटी कक्षा 10 विज्ञान',
        'slug' => 'ncert-class-10-science',
        'code' => 'jesc1',
        'portal' => 'https://ncert.nic.in/textbook.php?jesc1=0-13',
        'zip' => 'https://ncert.nic.in/textbook/pdf/jesc1dd.zip',
        'desc' => 'Class 10 Science covering Chemical Reactions, Acids/Bases, Carbon Compounds, Life Processes, Control/Coordination, Reproduction, Heredity, Light, Electricity, Magnetism, and Environment.',
        'chapters' => [
            ['no' => 1, 'title' => 'Chemical Reactions and Equations', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jesc101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jesc1=1-13'],
            ['no' => 2, 'title' => 'Acids, Bases and Salts', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jesc102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jesc1=2-13'],
            ['no' => 3, 'title' => 'Metals and Non-metals', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jesc103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jesc1=3-13'],
            ['no' => 4, 'title' => 'Carbon and its Compounds', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jesc104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jesc1=4-13'],
            ['no' => 5, 'title' => 'Life Processes', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jesc105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jesc1=5-13'],
            ['no' => 6, 'title' => 'Control and Coordination', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jesc106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jesc1=6-13'],
            ['no' => 7, 'title' => 'How do Organisms Reproduce?', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jesc107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jesc1=7-13'],
            ['no' => 8, 'title' => 'Heredity', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jesc108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jesc1=8-13'],
            ['no' => 9, 'title' => 'Light - Reflection and Refraction', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jesc109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jesc1=9-13'],
            ['no' => 10, 'title' => 'The Human Eye and the Colourful World', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jesc110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jesc1=10-13'],
            ['no' => 11, 'title' => 'Electricity', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jesc111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jesc1=11-13'],
            ['no' => 12, 'title' => 'Magnetic Effects of Electric Current', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jesc112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jesc1=12-13'],
            ['no' => 13, 'title' => 'Our Environment', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jesc113.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jesc1=13-13'],
        ]
    ],
    [
        'class' => 'Class 10', 'numeric' => 10, 'sub_slug' => 'social-science',
        'title' => 'NCERT Class 10 Social Science: History, Geography, Civics & Economics',
        'title_hi' => 'एनसीईआरटी कक्षा 10 सामाजिक विज्ञान',
        'slug' => 'ncert-class-10-social-science',
        'code' => 'jess1',
        'portal' => 'https://ncert.nic.in/textbook.php?jess1=0-5',
        'zip' => 'https://ncert.nic.in/textbook/pdf/jess1dd.zip',
        'desc' => 'Complete Class 10 Social Science: India and the Contemporary World-II (History), Contemporary India-II (Geography), Democratic Politics-II (Civics), and Understanding Economic Development (Economics).',
        'chapters' => [
            ['no' => 1, 'title' => 'Rise of Nationalism in Europe (History)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jess101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jess1=1-5'],
            ['no' => 2, 'title' => 'Nationalism in India (History)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jess102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jess1=2-5'],
            ['no' => 3, 'title' => 'The Making of a Global World (History)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jess103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jess1=3-5'],
            ['no' => 4, 'title' => 'The Age of Industrialisation (History)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jess104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jess1=4-5'],
            ['no' => 5, 'title' => 'Print Culture and the Modern World (History)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jess105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jess1=5-5'],
            ['no' => 6, 'title' => 'Resources and Development (Geography)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jess201.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jess2=1-7'],
            ['no' => 7, 'title' => 'Forest and Wildlife Resources (Geography)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jess202.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jess2=2-7'],
            ['no' => 8, 'title' => 'Water Resources (Geography)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jess203.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jess2=3-7'],
            ['no' => 9, 'title' => 'Agriculture (Geography)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jess204.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jess2=4-7'],
            ['no' => 10, 'title' => 'Minerals and Energy Resources (Geography)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jess205.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jess2=5-7'],
            ['no' => 11, 'title' => 'Manufacturing Industries (Geography)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jess206.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jess2=6-7'],
            ['no' => 12, 'title' => 'Power Sharing (Civics)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jess301.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jess3=1-5'],
            ['no' => 13, 'title' => 'Federalism (Civics)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jess302.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jess3=2-5'],
            ['no' => 14, 'title' => 'Gender, Religion and Caste (Civics)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jess303.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jess3=3-5'],
            ['no' => 15, 'title' => 'Political Parties (Civics)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jess304.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jess3=4-5'],
            ['no' => 16, 'title' => 'Development (Economics)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jess401.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jess4=1-5'],
            ['no' => 17, 'title' => 'Sectors of the Indian Economy (Economics)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jess402.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jess4=2-5'],
            ['no' => 18, 'title' => 'Money and Credit (Economics)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jess403.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jess4=3-5'],
        ]
    ],
    [
        'class' => 'Class 10', 'numeric' => 10, 'sub_slug' => 'english',
        'title' => 'NCERT Class 10 English: First Flight & Footprints Without Feet',
        'title_hi' => 'एनसीईआरटी कक्षा 10 अंग्रेजी (फर्स्ट फ्लाइट एवं फुटप्रिंट्स)',
        'slug' => 'ncert-class-10-english',
        'code' => 'jeff1',
        'portal' => 'https://ncert.nic.in/textbook.php?jeff1=0-9',
        'zip' => 'https://ncert.nic.in/textbook/pdf/jeff1dd.zip',
        'desc' => 'Class 10 English textbook series First Flight and supplementary reader Footprints without Feet.',
        'chapters' => [
            ['no' => 1, 'title' => 'A Letter to God', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jeff101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jeff1=1-9'],
            ['no' => 2, 'title' => 'Nelson Mandela: Long Walk to Freedom', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jeff102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jeff1=2-9'],
            ['no' => 3, 'title' => 'Two Stories about Flying', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jeff103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jeff1=3-9'],
            ['no' => 4, 'title' => 'From the Diary of Anne Frank', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jeff104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jeff1=4-9'],
            ['no' => 5, 'title' => 'Glimpses of India', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jeff105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jeff1=5-9'],
            ['no' => 6, 'title' => 'Mijbil the Otter', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jeff106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jeff1=6-9'],
            ['no' => 7, 'title' => 'Madam Rides the Bus', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jeff107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jeff1=7-9'],
            ['no' => 8, 'title' => 'The Sermon at Benares', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jeff108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jeff1=8-9'],
            ['no' => 9, 'title' => 'The Proposal (Play)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jeff109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jeff1=9-9'],
            ['no' => 10, 'title' => 'A Triumph of Surgery (Footprints)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jefp101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jefp1=1-9'],
            ['no' => 11, 'title' => 'The Thief\'s Story (Footprints)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jefp102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jefp1=2-9'],
            ['no' => 12, 'title' => 'The Midnight Visitor (Footprints)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jefp103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jefp1=3-9'],
            ['no' => 13, 'title' => 'A Question of Trust (Footprints)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jefp104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jefp1=4-9'],
            ['no' => 14, 'title' => 'Footprints without Feet (Footprints)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jefp105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jefp1=5-9'],
            ['no' => 15, 'title' => 'Bholi (Footprints)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jefp108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jefp1=8-9'],
        ]
    ],
    [
        'class' => 'Class 10', 'numeric' => 10, 'sub_slug' => 'hindi',
        'title' => 'NCERT Class 10 Hindi: Kshitij Part-2 & Kritika Part-2 (क्षितिज एवं कृतिका भाग-2)',
        'title_hi' => 'एनसीईआरटी कक्षा 10 हिन्दी (क्षितिज एवं कृतिका)',
        'slug' => 'ncert-class-10-hindi',
        'code' => 'jhks1',
        'portal' => 'https://ncert.nic.in/textbook.php?jhks1=0-12',
        'zip' => 'https://ncert.nic.in/textbook/pdf/jhks1dd.zip',
        'desc' => 'Class 10 Hindi Course-A textbook Kshitij Part-2 and supplementary reader Kritika Part-2.',
        'chapters' => [
            ['no' => 1, 'title' => 'सूरदास के पद', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jhks101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jhks1=1-12'],
            ['no' => 2, 'title' => 'राम-लक्ष्मण-परशुराम संवाद - तुलसीदास', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jhks102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jhks1=2-12'],
            ['no' => 3, 'title' => 'आत्मकथ्य - जयशंकर प्रसाद', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jhks103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jhks1=3-12'],
            ['no' => 4, 'title' => 'उत्साह एवं अट नहीं रही है - निराला', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jhks104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jhks1=4-12'],
            ['no' => 5, 'title' => 'यह दंतुरित मुस्कान एवं फसल - नागार्जुन', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jhks105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jhks1=5-12'],
            ['no' => 6, 'title' => 'संगतकार - मंगलेश डबराल', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jhks106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jhks1=6-12'],
            ['no' => 7, 'title' => 'नेताजी का चश्मा - स्वयं प्रकाश', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jhks107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jhks1=7-12'],
            ['no' => 8, 'title' => 'बालगोबिन भगत - रामवृक्ष बेनीपुरी', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jhks108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jhks1=8-12'],
            ['no' => 9, 'title' => 'लखनवी अंदाज़ - यशपाल', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jhks109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jhks1=9-12'],
            ['no' => 10, 'title' => 'एक कहानी यह भी - मन्नू भंडारी', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jhks110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jhks1=10-12'],
            ['no' => 11, 'title' => 'माता का अँचल (कृतिका भाग-2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jhkr101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jhkr1=1-3'],
            ['no' => 12, 'title' => 'साना-साना हाथ जोड़ि (कृतिका भाग-2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/jhkr102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?jhkr1=2-3'],
        ]
    ],

    // ==========================================
    // CLASS 9
    // ==========================================
    [
        'class' => 'Class 9', 'numeric' => 9, 'sub_slug' => 'mathematics',
        'title' => 'NCERT Class 9 Mathematics',
        'title_hi' => 'एनसीईआरटी कक्षा 9 गणित',
        'slug' => 'ncert-class-9-mathematics',
        'code' => 'iemh1',
        'portal' => 'https://ncert.nic.in/textbook.php?iemh1=0-12',
        'zip' => 'https://ncert.nic.in/textbook/pdf/iemh1dd.zip',
        'desc' => 'Foundational secondary mathematics covering Number Systems, Polynomials, Coordinate Geometry, Linear Equations, Euclid Geometry, Lines/Angles, Triangles, Quadrilaterals, Circles, Heron\'s Formula, Surface Areas & Volumes, and Statistics.',
        'chapters' => [
            ['no' => 1, 'title' => 'Number Systems', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iemh101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iemh1=1-12'],
            ['no' => 2, 'title' => 'Polynomials', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iemh102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iemh1=2-12'],
            ['no' => 3, 'title' => 'Coordinate Geometry', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iemh103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iemh1=3-12'],
            ['no' => 4, 'title' => 'Linear Equations in Two Variables', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iemh104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iemh1=4-12'],
            ['no' => 5, 'title' => 'Introduction to Euclid\'s Geometry', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iemh105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iemh1=5-12'],
            ['no' => 6, 'title' => 'Lines and Angles', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iemh106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iemh1=6-12'],
            ['no' => 7, 'title' => 'Triangles', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iemh107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iemh1=7-12'],
            ['no' => 8, 'title' => 'Quadrilaterals', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iemh108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iemh1=8-12'],
            ['no' => 9, 'title' => 'Circles', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iemh109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iemh1=9-12'],
            ['no' => 10, 'title' => 'Heron\'s Formula', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iemh110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iemh1=10-12'],
            ['no' => 11, 'title' => 'Surface Areas and Volumes', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iemh111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iemh1=11-12'],
            ['no' => 12, 'title' => 'Statistics', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iemh112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iemh1=12-12'],
        ]
    ],
    [
        'class' => 'Class 9', 'numeric' => 9, 'sub_slug' => 'science',
        'title' => 'NCERT Class 9 Science (Physics, Chemistry & Biology)',
        'title_hi' => 'एनसीईआरटी कक्षा 9 विज्ञान',
        'slug' => 'ncert-class-9-science',
        'code' => 'iesc1',
        'portal' => 'https://ncert.nic.in/textbook.php?iesc1=0-12',
        'zip' => 'https://ncert.nic.in/textbook/pdf/iesc1dd.zip',
        'desc' => 'Foundational Science covering Matter, Atoms, Molecules, Cell Structure, Tissues, Motion, Forces, Gravitation, Work & Energy, Sound, and Food Resources.',
        'chapters' => [
            ['no' => 1, 'title' => 'Matter in Our Surroundings', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iesc101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iesc1=1-12'],
            ['no' => 2, 'title' => 'Is Matter Around Us Pure?', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iesc102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iesc1=2-12'],
            ['no' => 3, 'title' => 'Atoms and Molecules', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iesc103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iesc1=3-12'],
            ['no' => 4, 'title' => 'Structure of the Atom', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iesc104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iesc1=4-12'],
            ['no' => 5, 'title' => 'The Fundamental Unit of Life (Cell)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iesc105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iesc1=5-12'],
            ['no' => 6, 'title' => 'Tissues', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iesc106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iesc1=6-12'],
            ['no' => 7, 'title' => 'Motion', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iesc107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iesc1=7-12'],
            ['no' => 8, 'title' => 'Force and Laws of Motion', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iesc108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iesc1=8-12'],
            ['no' => 9, 'title' => 'Gravitation', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iesc109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iesc1=9-12'],
            ['no' => 10, 'title' => 'Work and Energy', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iesc110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iesc1=10-12'],
            ['no' => 11, 'title' => 'Sound', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iesc111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iesc1=11-12'],
            ['no' => 12, 'title' => 'Improvement in Food Resources', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iesc112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iesc1=12-12'],
        ]
    ],
    [
        'class' => 'Class 9', 'numeric' => 9, 'sub_slug' => 'social-science',
        'title' => 'NCERT Class 9 Social Science: History, Geography, Civics & Economics',
        'title_hi' => 'एनसीईआरटी कक्षा 9 सामाजिक विज्ञान',
        'slug' => 'ncert-class-9-social-science',
        'code' => 'iess1',
        'portal' => 'https://ncert.nic.in/textbook.php?iess1=0-5',
        'zip' => 'https://ncert.nic.in/textbook/pdf/iess1dd.zip',
        'desc' => 'Integrated Class 9 Social Science: India and the Contemporary World-I, Contemporary India-I, Democratic Politics-I, and Economics.',
        'chapters' => [
            ['no' => 1, 'title' => 'The French Revolution (History)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iess101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iess1=1-5'],
            ['no' => 2, 'title' => 'Socialism in Europe and the Russian Revolution', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iess102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iess1=2-5'],
            ['no' => 3, 'title' => 'Nazism and the Rise of Hitler', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iess103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iess1=3-5'],
            ['no' => 4, 'title' => 'India - Size and Location (Geography)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iess201.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iess2=1-6'],
            ['no' => 5, 'title' => 'Physical Features of India (Geography)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iess202.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iess2=2-6'],
            ['no' => 6, 'title' => 'Drainage (Geography)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iess203.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iess2=3-6'],
            ['no' => 7, 'title' => 'Climate (Geography)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iess204.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iess2=4-6'],
            ['no' => 8, 'title' => 'What is Democracy? Why Democracy? (Civics)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iess301.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iess3=1-5'],
            ['no' => 9, 'title' => 'Constitutional Design (Civics)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iess302.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iess3=2-5'],
            ['no' => 10, 'title' => 'Electoral Politics (Civics)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iess303.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iess3=3-5'],
            ['no' => 11, 'title' => 'The Story of Village Palampur (Economics)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iess401.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iess4=1-4'],
            ['no' => 12, 'title' => 'People as Resource (Economics)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iess402.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iess4=2-4'],
        ]
    ],
    [
        'class' => 'Class 9', 'numeric' => 9, 'sub_slug' => 'english',
        'title' => 'NCERT Class 9 English: Beehive & Moments',
        'title_hi' => 'एनसीईआरटी कक्षा 9 अंग्रेजी (बिहाइव एवं मोमेंट्स)',
        'slug' => 'ncert-class-9-english',
        'code' => 'iebe1',
        'portal' => 'https://ncert.nic.in/textbook.php?iebe1=0-9',
        'zip' => 'https://ncert.nic.in/textbook/pdf/iebe1dd.zip',
        'desc' => 'Class 9 English textbook Beehive and supplementary reader Moments.',
        'chapters' => [
            ['no' => 1, 'title' => 'The Fun They Had', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iebe101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iebe1=1-9'],
            ['no' => 2, 'title' => 'The Sound of Music', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iebe102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iebe1=2-9'],
            ['no' => 3, 'title' => 'The Little Girl', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iebe103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iebe1=3-9'],
            ['no' => 4, 'title' => 'A Truly Beautiful Mind', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iebe104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iebe1=4-9'],
            ['no' => 5, 'title' => 'The Snake and the Mirror', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iebe105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iebe1=5-9'],
            ['no' => 6, 'title' => 'My Childhood - A.P.J. Abdul Kalam', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iebe106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iebe1=6-9'],
            ['no' => 7, 'title' => 'Reach for the Top', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iebe107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iebe1=7-9'],
            ['no' => 8, 'title' => 'Kathmandu', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iebe108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iebe1=8-9'],
            ['no' => 9, 'title' => 'If I Were You', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iebe109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iebe1=9-9'],
            ['no' => 10, 'title' => 'The Lost Child (Moments)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iemo101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iemo1=1-8'],
            ['no' => 11, 'title' => 'The Adventures of Toto (Moments)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iemo102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iemo1=2-8'],
            ['no' => 12, 'title' => 'In the Kingdom of Fools (Moments)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iemo104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iemo1=4-8'],
        ]
    ],

    // ==========================================
    // CLASS 8
    // ==========================================
    [
        'class' => 'Class 8', 'numeric' => 8, 'sub_slug' => 'mathematics',
        'title' => 'NCERT Class 8 Mathematics',
        'title_hi' => 'एनसीईआरटी कक्षा 8 गणित',
        'slug' => 'ncert-class-8-mathematics',
        'code' => 'hemh1',
        'portal' => 'https://ncert.nic.in/textbook.php?hemh1=0-13',
        'zip' => 'https://ncert.nic.in/textbook/pdf/hemh1dd.zip',
        'desc' => 'Middle school mathematics covering Rational Numbers, Linear Equations, Quadrilaterals, Data Handling, Square & Cubes, Mensuration, Exponents, and Factorisation.',
        'chapters' => [
            ['no' => 1, 'title' => 'Rational Numbers', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hemh101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hemh1=1-13'],
            ['no' => 2, 'title' => 'Linear Equations in One Variable', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hemh102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hemh1=2-13'],
            ['no' => 3, 'title' => 'Understanding Quadrilaterals', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hemh103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hemh1=3-13'],
            ['no' => 4, 'title' => 'Data Handling', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hemh104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hemh1=4-13'],
            ['no' => 5, 'title' => 'Squares and Square Roots', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hemh105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hemh1=5-13'],
            ['no' => 6, 'title' => 'Cubes and Cube Roots', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hemh106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hemh1=6-13'],
            ['no' => 7, 'title' => 'Comparing Quantities', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hemh107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hemh1=7-13'],
            ['no' => 8, 'title' => 'Algebraic Expressions and Identities', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hemh108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hemh1=8-13'],
            ['no' => 9, 'title' => 'Mensuration', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hemh109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hemh1=9-13'],
            ['no' => 10, 'title' => 'Exponents and Powers', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hemh110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hemh1=10-13'],
            ['no' => 11, 'title' => 'Direct and Inverse Proportions', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hemh111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hemh1=11-13'],
            ['no' => 12, 'title' => 'Factorisation', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hemh112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hemh1=12-13'],
            ['no' => 13, 'title' => 'Introduction to Graphs', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hemh113.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hemh1=13-13'],
        ]
    ],
    [
        'class' => 'Class 8', 'numeric' => 8, 'sub_slug' => 'science',
        'title' => 'NCERT Class 8 Science',
        'title_hi' => 'एनसीईआरटी कक्षा 8 विज्ञान',
        'slug' => 'ncert-class-8-science',
        'code' => 'hesc1',
        'portal' => 'https://ncert.nic.in/textbook.php?hesc1=0-13',
        'zip' => 'https://ncert.nic.in/textbook/pdf/hesc1dd.zip',
        'desc' => 'Middle school science covering Crop Production, Microorganisms, Fuels, Combustion, Reproduction, Force, Friction, Sound, and Light.',
        'chapters' => [
            ['no' => 1, 'title' => 'Crop Production and Management', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hesc101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hesc1=1-13'],
            ['no' => 2, 'title' => 'Microorganisms: Friend and Foe', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hesc102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hesc1=2-13'],
            ['no' => 3, 'title' => 'Coal and Petroleum', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hesc103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hesc1=3-13'],
            ['no' => 4, 'title' => 'Combustion and Flame', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hesc104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hesc1=4-13'],
            ['no' => 5, 'title' => 'Conservation of Plants and Animals', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hesc105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hesc1=5-13'],
            ['no' => 6, 'title' => 'Reproduction in Animals', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hesc106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hesc1=6-13'],
            ['no' => 7, 'title' => 'Reaching the Age of Adolescence', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hesc107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hesc1=7-13'],
            ['no' => 8, 'title' => 'Force and Pressure', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hesc108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hesc1=8-13'],
            ['no' => 9, 'title' => 'Friction', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hesc109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hesc1=9-13'],
            ['no' => 10, 'title' => 'Sound', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hesc110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hesc1=10-13'],
            ['no' => 11, 'title' => 'Chemical Effects of Electric Current', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hesc111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hesc1=11-13'],
            ['no' => 12, 'title' => 'Some Natural Phenomena', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hesc112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hesc1=12-13'],
            ['no' => 13, 'title' => 'Light', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hesc113.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hesc1=13-13'],
        ]
    ],
    [
        'class' => 'Class 8', 'numeric' => 8, 'sub_slug' => 'social-science',
        'title' => 'NCERT Class 8 Social Science: History, Geography, Civics',
        'title_hi' => 'एनसीईआरटी कक्षा 8 सामाजिक विज्ञान',
        'slug' => 'ncert-class-8-social-science',
        'code' => 'hess1',
        'portal' => 'https://ncert.nic.in/textbook.php?hess1=0-8',
        'zip' => 'https://ncert.nic.in/textbook/pdf/hess1dd.zip',
        'desc' => 'Class 8 Social Science covering Our Pasts-III (History), Resource and Development (Geography), and Social and Political Life-III (Civics).',
        'chapters' => [
            ['no' => 1, 'title' => 'How, When and Where (History)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hess101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hess1=1-8'],
            ['no' => 2, 'title' => 'From Trade to Territory (History)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hess102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hess1=2-8'],
            ['no' => 3, 'title' => 'Ruling the Countryside (History)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hess103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hess1=3-8'],
            ['no' => 4, 'title' => 'Tribals, Dikus and the Vision of a Golden Age', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hess104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hess1=4-8'],
            ['no' => 5, 'title' => 'When People Rebel 1857 and After', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hess105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hess1=5-8'],
            ['no' => 6, 'title' => 'Resources (Geography)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hess201.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hess2=1-5'],
            ['no' => 7, 'title' => 'Land, Soil, Water and Wildlife Resources', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hess202.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hess2=2-5'],
            ['no' => 8, 'title' => 'Agriculture (Geography)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hess203.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hess2=3-5'],
            ['no' => 9, 'title' => 'The Indian Constitution (Civics)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hess301.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hess3=1-5'],
            ['no' => 10, 'title' => 'Judiciary (Civics)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hess304.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hess3=4-5'],
        ]
    ],
    [
        'class' => 'Class 8', 'numeric' => 8, 'sub_slug' => 'english',
        'title' => 'NCERT Class 8 English: Honeydew & It So Happened',
        'title_hi' => 'एनसीईआरटी कक्षा 8 अंग्रेजी (हनीड्यू)',
        'slug' => 'ncert-class-8-english',
        'code' => 'hehd1',
        'portal' => 'https://ncert.nic.in/textbook.php?hehd1=0-8',
        'zip' => 'https://ncert.nic.in/textbook/pdf/hehd1dd.zip',
        'desc' => 'Class 8 English textbook Honeydew and supplementary reader It So Happened.',
        'chapters' => [
            ['no' => 1, 'title' => 'The Best Christmas Present in the World', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hehd101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hehd1=1-8'],
            ['no' => 2, 'title' => 'The Tsunami', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hehd102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hehd1=2-8'],
            ['no' => 3, 'title' => 'Glimpses of the Past', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hehd103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hehd1=3-8'],
            ['no' => 4, 'title' => 'Bepin Choudhury\'s Lapse of Memory', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hehd104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hehd1=4-8'],
            ['no' => 5, 'title' => 'The Summit Within', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hehd105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hehd1=5-8'],
            ['no' => 6, 'title' => 'This is Jody\'s Fawn', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hehd106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hehd1=6-8'],
            ['no' => 7, 'title' => 'A Visit to Cambridge', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hehd107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hehd1=7-8'],
            ['no' => 8, 'title' => 'A Short Monsoon Diary', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hehd108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hehd1=8-8'],
        ]
    ],

    // ==========================================
    // CLASS 7
    // ==========================================
    [
        'class' => 'Class 7', 'numeric' => 7, 'sub_slug' => 'mathematics',
        'title' => 'NCERT Class 7 Mathematics',
        'title_hi' => 'एनसीईआरटी कक्षा 7 गणित',
        'slug' => 'ncert-class-7-mathematics',
        'code' => 'gemh1',
        'portal' => 'https://ncert.nic.in/textbook.php?gemh1=0-13',
        'zip' => 'https://ncert.nic.in/textbook/pdf/gemh1dd.zip',
        'desc' => 'Class 7 Mathematics covering Integers, Fractions, Simple Equations, Lines & Angles, Triangles, Rational Numbers, Perimeter, and Algebraic Expressions.',
        'chapters' => [
            ['no' => 1, 'title' => 'Integers', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gemh101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gemh1=1-13'],
            ['no' => 2, 'title' => 'Fractions and Decimals', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gemh102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gemh1=2-13'],
            ['no' => 3, 'title' => 'Data Handling', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gemh103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gemh1=3-13'],
            ['no' => 4, 'title' => 'Simple Equations', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gemh104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gemh1=4-13'],
            ['no' => 5, 'title' => 'Lines and Angles', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gemh105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gemh1=5-13'],
            ['no' => 6, 'title' => 'The Triangle and its Properties', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gemh106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gemh1=6-13'],
            ['no' => 7, 'title' => 'Comparing Quantities', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gemh107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gemh1=7-13'],
            ['no' => 8, 'title' => 'Rational Numbers', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gemh108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gemh1=8-13'],
            ['no' => 9, 'title' => 'Perimeter and Area', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gemh109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gemh1=9-13'],
            ['no' => 10, 'title' => 'Algebraic Expressions', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gemh110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gemh1=10-13'],
            ['no' => 11, 'title' => 'Exponents and Powers', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gemh111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gemh1=11-13'],
            ['no' => 12, 'title' => 'Symmetry', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gemh112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gemh1=12-13'],
            ['no' => 13, 'title' => 'Visualising Solid Shapes', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gemh113.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gemh1=13-13'],
        ]
    ],
    [
        'class' => 'Class 7', 'numeric' => 7, 'sub_slug' => 'science',
        'title' => 'NCERT Class 7 Science',
        'title_hi' => 'एनसीईआरटी कक्षा 7 विज्ञान',
        'slug' => 'ncert-class-7-science',
        'code' => 'gesc1',
        'portal' => 'https://ncert.nic.in/textbook.php?gesc1=0-13',
        'zip' => 'https://ncert.nic.in/textbook/pdf/gesc1dd.zip',
        'desc' => 'Class 7 Science textbook covering Nutrition, Heat, Acids/Bases, Physical/Chemical Changes, Respiration, Motion, Electric Current, and Light.',
        'chapters' => [
            ['no' => 1, 'title' => 'Nutrition in Plants', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gesc101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gesc1=1-13'],
            ['no' => 2, 'title' => 'Nutrition in Animals', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gesc102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gesc1=2-13'],
            ['no' => 3, 'title' => 'Heat', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gesc103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gesc1=3-13'],
            ['no' => 4, 'title' => 'Acids, Bases and Salts', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gesc104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gesc1=4-13'],
            ['no' => 5, 'title' => 'Physical and Chemical Changes', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gesc105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gesc1=5-13'],
            ['no' => 6, 'title' => 'Respiration in Organisms', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gesc106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gesc1=6-13'],
            ['no' => 7, 'title' => 'Transportation in Animals and Plants', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gesc107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gesc1=7-13'],
            ['no' => 8, 'title' => 'Reproduction in Plants', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gesc108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gesc1=8-13'],
            ['no' => 9, 'title' => 'Motion and Time', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gesc109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gesc1=9-13'],
            ['no' => 10, 'title' => 'Electric Current and its Effects', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gesc110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gesc1=10-13'],
            ['no' => 11, 'title' => 'Light', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gesc111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gesc1=11-13'],
            ['no' => 12, 'title' => 'Forests: Our Lifeline', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gesc112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gesc1=12-13'],
            ['no' => 13, 'title' => 'Wastewater Story', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gesc113.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gesc1=13-13'],
        ]
    ],

    // ==========================================
    // CLASS 6 (NEW NEP 2024–2026 EDITION)
    // ==========================================
    [
        'class' => 'Class 6', 'numeric' => 6, 'sub_slug' => 'mathematics',
        'title' => 'NCERT Class 6 Mathematics: Ganita Prakash (गणित प्रकाश)',
        'title_hi' => 'एनसीईआरटी कक्षा 6 गणित प्रकाश',
        'slug' => 'ncert-class-6-mathematics-ganita-prakash',
        'code' => 'femh1',
        'portal' => 'https://ncert.nic.in/textbook.php?femh1=0-10',
        'zip' => 'https://ncert.nic.in/textbook/pdf/femh1dd.zip',
        'desc' => 'New Class 6 Mathematics textbook "Ganita Prakash" introduced under NEP 2020 and National Curriculum Framework for School Education (NCF-SE). Focuses on mathematical inquiry, geometry, and real-life problem solving.',
        'chapters' => [
            ['no' => 1, 'title' => 'Patterns in Mathematics', 'pdf' => 'https://ncert.nic.in/textbook/pdf/femh101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?femh1=1-10'],
            ['no' => 2, 'title' => 'Lines and Angles', 'pdf' => 'https://ncert.nic.in/textbook/pdf/femh102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?femh1=2-10'],
            ['no' => 3, 'title' => 'Number Play', 'pdf' => 'https://ncert.nic.in/textbook/pdf/femh103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?femh1=3-10'],
            ['no' => 4, 'title' => 'Data Handling and Presentation', 'pdf' => 'https://ncert.nic.in/textbook/pdf/femh104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?femh1=4-10'],
            ['no' => 5, 'title' => 'Prime Time', 'pdf' => 'https://ncert.nic.in/textbook/pdf/femh105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?femh1=5-10'],
            ['no' => 6, 'title' => 'Perimeter and Area', 'pdf' => 'https://ncert.nic.in/textbook/pdf/femh106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?femh1=6-10'],
            ['no' => 7, 'title' => 'Fractions', 'pdf' => 'https://ncert.nic.in/textbook/pdf/femh107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?femh1=7-10'],
            ['no' => 8, 'title' => 'Playing with Constructions', 'pdf' => 'https://ncert.nic.in/textbook/pdf/femh108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?femh1=8-10'],
            ['no' => 9, 'title' => 'Symmetry', 'pdf' => 'https://ncert.nic.in/textbook/pdf/femh109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?femh1=9-10'],
            ['no' => 10, 'title' => 'The Other Side of Zero', 'pdf' => 'https://ncert.nic.in/textbook/pdf/femh110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?femh1=10-10'],
        ]
    ],
    [
        'class' => 'Class 6', 'numeric' => 6, 'sub_slug' => 'science',
        'title' => 'NCERT Class 6 Science: Curiosity (जिज्ञासा)',
        'title_hi' => 'एनसीईआरटी कक्षा 6 विज्ञान जिज्ञासा',
        'slug' => 'ncert-class-6-science-curiosity',
        'code' => 'fesc1',
        'portal' => 'https://ncert.nic.in/textbook.php?fesc1=0-12',
        'zip' => 'https://ncert.nic.in/textbook/pdf/fesc1dd.zip',
        'desc' => 'New Class 6 Science textbook "Curiosity" under NEP 2020. Fosters hands-on experimentation, biological discovery, physical sciences, and ecological thinking.',
        'chapters' => [
            ['no' => 1, 'title' => 'The Wonderful World of Science', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fesc101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fesc1=1-12'],
            ['no' => 2, 'title' => 'Diversity in the Living World', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fesc102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fesc1=2-12'],
            ['no' => 3, 'title' => 'Mindful Eating: A Path to a Healthy Body', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fesc103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fesc1=3-12'],
            ['no' => 4, 'title' => 'Exploring Magnets', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fesc104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fesc1=4-12'],
            ['no' => 5, 'title' => 'Measurement of Length and Motion', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fesc105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fesc1=5-12'],
            ['no' => 6, 'title' => 'Materials Around Us', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fesc106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fesc1=6-12'],
            ['no' => 7, 'title' => 'Temperature and its Measurement', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fesc107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fesc1=7-12'],
            ['no' => 8, 'title' => 'A Journey through States of Water', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fesc108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fesc1=8-12'],
            ['no' => 9, 'title' => 'Methods of Separation in Everyday Life', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fesc109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fesc1=9-12'],
            ['no' => 10, 'title' => 'Living Creatures: Exploring their Characteristics', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fesc110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fesc1=10-12'],
            ['no' => 11, 'title' => 'Nature\'s Treasures', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fesc111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fesc1=11-12'],
            ['no' => 12, 'title' => 'Beyond Earth', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fesc112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fesc1=12-12'],
        ]
    ],
    [
        'class' => 'Class 6', 'numeric' => 6, 'sub_slug' => 'social-science',
        'title' => 'NCERT Class 6 Social Science: Exploring Society (समाज का अन्वेषण)',
        'title_hi' => 'एनसीईआरटी कक्षा 6 सामाजिक विज्ञान (एक्सप्लोरिंग सोसाइटी)',
        'slug' => 'ncert-class-6-social-science-exploring-society',
        'code' => 'fess1',
        'portal' => 'https://ncert.nic.in/textbook.php?fess1=0-14',
        'zip' => 'https://ncert.nic.in/textbook/pdf/fess1dd.zip',
        'desc' => 'New Class 6 integrated Social Science textbook "Exploring Society: India and Beyond" combining History, Geography, and Democratic Governance under NEP 2020.',
        'chapters' => [
            ['no' => 1, 'title' => 'Locating Places on the Earth', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fess101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fess1=1-14'],
            ['no' => 2, 'title' => 'Oceans and Continents', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fess102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fess1=2-14'],
            ['no' => 3, 'title' => 'Landforms and Life', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fess103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fess1=3-14'],
            ['no' => 4, 'title' => 'Timeline and Sources of History', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fess104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fess1=4-14'],
            ['no' => 5, 'title' => 'India, That is Bharat', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fess105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fess1=5-14'],
            ['no' => 6, 'title' => 'The Beginning of Indian Civilisation', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fess106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fess1=6-14'],
            ['no' => 7, 'title' => 'India\'s Cultural Roots', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fess107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fess1=7-14'],
            ['no' => 8, 'title' => 'Unity in Diversity, or \'Many in the One\'', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fess108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fess1=8-14'],
            ['no' => 9, 'title' => 'Family and Community', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fess109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fess1=9-14'],
            ['no' => 10, 'title' => 'Grassroots Democracy – Part 1: Governance in Rural Areas', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fess110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fess1=10-14'],
            ['no' => 11, 'title' => 'Grassroots Democracy – Part 2: Governance in Urban Areas', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fess111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fess1=11-14'],
            ['no' => 12, 'title' => 'The Value of Work', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fess112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fess1=12-14'],
            ['no' => 13, 'title' => 'Economic Activities Around Us', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fess113.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fess1=13-14'],
            ['no' => 14, 'title' => 'Special Projects on Our Cultural Heritage', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fess114.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fess1=14-14'],
        ]
    ],
    [
        'class' => 'Class 6', 'numeric' => 6, 'sub_slug' => 'english',
        'title' => 'NCERT Class 6 English: Poorvi (पूर्वी)',
        'title_hi' => 'एनसीईआरटी कक्षा 6 अंग्रेजी पूर्वी',
        'slug' => 'ncert-class-6-english-poorvi',
        'code' => 'feen1',
        'portal' => 'https://ncert.nic.in/textbook.php?feen1=0-10',
        'zip' => 'https://ncert.nic.in/textbook/pdf/feen1dd.zip',
        'desc' => 'New Class 6 English textbook "Poorvi" introduced under NEP 2020 featuring contemporary and cultural literary stories, essays, and poetry.',
        'chapters' => [
            ['no' => 1, 'title' => 'A Bottle of Dew', 'pdf' => 'https://ncert.nic.in/textbook/pdf/feen101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?feen1=1-10'],
            ['no' => 2, 'title' => 'The Raven and the Fox', 'pdf' => 'https://ncert.nic.in/textbook/pdf/feen102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?feen1=2-10'],
            ['no' => 3, 'title' => 'Rama to the Rescue', 'pdf' => 'https://ncert.nic.in/textbook/pdf/feen103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?feen1=3-10'],
            ['no' => 4, 'title' => 'The Unlikely Best Friends', 'pdf' => 'https://ncert.nic.in/textbook/pdf/feen104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?feen1=4-10'],
            ['no' => 5, 'title' => 'A Friend\'s Prayer', 'pdf' => 'https://ncert.nic.in/textbook/pdf/feen105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?feen1=5-10'],
            ['no' => 6, 'title' => 'The Chair', 'pdf' => 'https://ncert.nic.in/textbook/pdf/feen106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?feen1=6-10'],
            ['no' => 7, 'title' => 'Neem Baba', 'pdf' => 'https://ncert.nic.in/textbook/pdf/feen107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?feen1=7-10'],
            ['no' => 8, 'title' => 'What a Bird Thought', 'pdf' => 'https://ncert.nic.in/textbook/pdf/feen108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?feen1=8-10'],
            ['no' => 9, 'title' => 'Spices That Heal Us', 'pdf' => 'https://ncert.nic.in/textbook/pdf/feen109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?feen1=9-10'],
            ['no' => 10, 'title' => 'The Kites', 'pdf' => 'https://ncert.nic.in/textbook/pdf/feen110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?feen1=10-10'],
        ]
    ],
    [
        'class' => 'Class 6', 'numeric' => 6, 'sub_slug' => 'hindi',
        'title' => 'NCERT Class 6 Hindi: Malhar (मल्हार)',
        'title_hi' => 'एनसीईआरटी कक्षा 6 हिन्दी मल्हार',
        'slug' => 'ncert-class-6-hindi-malhar',
        'code' => 'fhma1',
        'portal' => 'https://ncert.nic.in/textbook.php?fhma1=0-10',
        'zip' => 'https://ncert.nic.in/textbook/pdf/fhma1dd.zip',
        'desc' => 'New Class 6 Hindi textbook "Malhar" under NEP 2020 curriculum, emphasizing Hindi literature, poetry, and linguistic communication.',
        'chapters' => [
            ['no' => 1, 'title' => 'मातृभूमि - कविता', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fhma101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fhma1=1-10'],
            ['no' => 2, 'title' => 'गोल - आत्मकथात्मक अंश', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fhma102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fhma1=2-10'],
            ['no' => 3, 'title' => 'तीर्थ यात्रा - कहानी', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fhma103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fhma1=3-10'],
            ['no' => 4, 'title' => 'हार की जीत - सुदर्शन', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fhma104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fhma1=4-10'],
            ['no' => 5, 'title' => 'रहीम के दोहे', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fhma105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fhma1=5-10'],
            ['no' => 6, 'title' => 'मेरी माँ - रामप्रसाद बिस्मिल', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fhma106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fhma1=6-10'],
            ['no' => 7, 'title' => 'बाललीला - सूरदास', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fhma107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fhma1=7-10'],
            ['no' => 8, 'title' => 'जल ही जीवन है', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fhma108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fhma1=8-10'],
            ['no' => 9, 'title' => 'सुभद्रा कुमारी चौहान की कविताएँ', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fhma109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fhma1=9-10'],
            ['no' => 10, 'title' => 'समय नियोजन - निबंध', 'pdf' => 'https://ncert.nic.in/textbook/pdf/fhma110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?fhma1=10-10'],
        ]
    ],

    // ==========================================
    // CLASS 5
    // ==========================================
    [
        'class' => 'Class 5', 'numeric' => 5, 'sub_slug' => 'mathematics',
        'title' => 'NCERT Class 5 Mathematics: Math-Magic (गणित का जादू)',
        'title_hi' => 'एनसीईआरटी कक्षा 5 गणित का जादू',
        'slug' => 'ncert-class-5-mathematics',
        'code' => 'eemh1',
        'portal' => 'https://ncert.nic.in/textbook.php?eemh1=0-14',
        'zip' => 'https://ncert.nic.in/textbook/pdf/eemh1dd.zip',
        'desc' => 'Class 5 Mathematics Math-Magic covering Shapes, Angles, Parts & Wholes, Multiples, Patterns, Boxes, Area, Tenths, and Maps.',
        'chapters' => [
            ['no' => 1, 'title' => 'The Fish Tale', 'pdf' => 'https://ncert.nic.in/textbook/pdf/eemh101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?eemh1=1-14'],
            ['no' => 2, 'title' => 'Shapes and Angles', 'pdf' => 'https://ncert.nic.in/textbook/pdf/eemh102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?eemh1=2-14'],
            ['no' => 3, 'title' => 'How Many Squares?', 'pdf' => 'https://ncert.nic.in/textbook/pdf/eemh103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?eemh1=3-14'],
            ['no' => 4, 'title' => 'Parts and Wholes', 'pdf' => 'https://ncert.nic.in/textbook/pdf/eemh104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?eemh1=4-14'],
            ['no' => 5, 'title' => 'Does it Look the Same?', 'pdf' => 'https://ncert.nic.in/textbook/pdf/eemh105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?eemh1=5-14'],
            ['no' => 6, 'title' => 'Be My Multiple, I\'ll Be Your Factor', 'pdf' => 'https://ncert.nic.in/textbook/pdf/eemh106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?eemh1=6-14'],
            ['no' => 7, 'title' => 'Can You See the Pattern?', 'pdf' => 'https://ncert.nic.in/textbook/pdf/eemh107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?eemh1=7-14'],
            ['no' => 8, 'title' => 'Mapping Your Way', 'pdf' => 'https://ncert.nic.in/textbook/pdf/eemh108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?eemh1=8-14'],
            ['no' => 9, 'title' => 'Boxes and Sketches', 'pdf' => 'https://ncert.nic.in/textbook/pdf/eemh109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?eemh1=9-14'],
            ['no' => 10, 'title' => 'Tenths and Hundredths', 'pdf' => 'https://ncert.nic.in/textbook/pdf/eemh110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?eemh1=10-14'],
            ['no' => 11, 'title' => 'Area and its Boundary', 'pdf' => 'https://ncert.nic.in/textbook/pdf/eemh111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?eemh1=11-14'],
            ['no' => 12, 'title' => 'Smart Charts', 'pdf' => 'https://ncert.nic.in/textbook/pdf/eemh112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?eemh1=12-14'],
            ['no' => 13, 'title' => 'Ways to Multiply and Divide', 'pdf' => 'https://ncert.nic.in/textbook/pdf/eemh113.pdf', 'read' => 'https://ncert.nic.in/textbook.php?eemh1=13-14'],
            ['no' => 14, 'title' => 'How Big? How Heavy?', 'pdf' => 'https://ncert.nic.in/textbook/pdf/eemh114.pdf', 'read' => 'https://ncert.nic.in/textbook.php?eemh1=14-14'],
        ]
    ],
    [
        'class' => 'Class 5', 'numeric' => 5, 'sub_slug' => 'evs',
        'title' => 'NCERT Class 5 Environmental Studies (EVS): Looking Around (आस-पास)',
        'title_hi' => 'एनसीईआरटी कक्षा 5 पर्यावरण अध्ययन (आस-पास)',
        'slug' => 'ncert-class-5-evs-looking-around',
        'code' => 'eeea1',
        'portal' => 'https://ncert.nic.in/textbook.php?eeea1=0-22',
        'zip' => 'https://ncert.nic.in/textbook/pdf/eeea1dd.zip',
        'desc' => 'Class 5 Environmental Studies Looking Around covering Super Senses, Snake Charmer, Seeds, Mangoes, Experiments with Water, and Space.',
        'chapters' => [
            ['no' => 1, 'title' => 'Super Senses', 'pdf' => 'https://ncert.nic.in/textbook/pdf/eeea101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?eeea1=1-22'],
            ['no' => 2, 'title' => 'A Snake Charmer\'s Story', 'pdf' => 'https://ncert.nic.in/textbook/pdf/eeea102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?eeea1=2-22'],
            ['no' => 3, 'title' => 'From Tasting to Digesting', 'pdf' => 'https://ncert.nic.in/textbook/pdf/eeea103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?eeea1=3-22'],
            ['no' => 4, 'title' => 'Mangoes Round the Year', 'pdf' => 'https://ncert.nic.in/textbook/pdf/eeea104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?eeea1=4-22'],
            ['no' => 5, 'title' => 'Seeds and Seeds', 'pdf' => 'https://ncert.nic.in/textbook/pdf/eeea105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?eeea1=5-22'],
            ['no' => 6, 'title' => 'Every Drop Counts', 'pdf' => 'https://ncert.nic.in/textbook/pdf/eeea106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?eeea1=6-22'],
            ['no' => 7, 'title' => 'Experiments with Water', 'pdf' => 'https://ncert.nic.in/textbook/pdf/eeea107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?eeea1=7-22'],
            ['no' => 8, 'title' => 'A Treat for Mosquitoes', 'pdf' => 'https://ncert.nic.in/textbook/pdf/eeea108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?eeea1=8-22'],
            ['no' => 9, 'title' => 'Up You Go! (Mountaineering)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/eeea109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?eeea1=9-22'],
            ['no' => 10, 'title' => 'Walls Tell Stories (Golconda Fort)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/eeea110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?eeea1=10-22'],
        ]
    ],

    // ==========================================
    // CLASS 4
    // ==========================================
    [
        'class' => 'Class 4', 'numeric' => 4, 'sub_slug' => 'mathematics',
        'title' => 'NCERT Class 4 Mathematics: Math-Magic (गणित का जादू)',
        'title_hi' => 'एनसीईआरटी कक्षा 4 गणित का जादू',
        'slug' => 'ncert-class-4-mathematics',
        'code' => 'demh1',
        'portal' => 'https://ncert.nic.in/textbook.php?demh1=0-14',
        'zip' => 'https://ncert.nic.in/textbook/pdf/demh1dd.zip',
        'desc' => 'Primary Stage Mathematics covering Building with Bricks, Long and Short, Trip to Bhopal, Tick-Tick-Tick, Halves and Quarters, and Tables.',
        'chapters' => [
            ['no' => 1, 'title' => 'Building with Bricks', 'pdf' => 'https://ncert.nic.in/textbook/pdf/demh101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?demh1=1-14'],
            ['no' => 2, 'title' => 'Long and Short', 'pdf' => 'https://ncert.nic.in/textbook/pdf/demh102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?demh1=2-14'],
            ['no' => 3, 'title' => 'A Trip to Bhopal', 'pdf' => 'https://ncert.nic.in/textbook/pdf/demh103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?demh1=3-14'],
            ['no' => 4, 'title' => 'Tick-Tick-Tick', 'pdf' => 'https://ncert.nic.in/textbook/pdf/demh104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?demh1=4-14'],
            ['no' => 5, 'title' => 'The Way The World Looks', 'pdf' => 'https://ncert.nic.in/textbook/pdf/demh105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?demh1=5-14'],
            ['no' => 6, 'title' => 'The Junk Seller', 'pdf' => 'https://ncert.nic.in/textbook/pdf/demh106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?demh1=6-14'],
            ['no' => 7, 'title' => 'Jugs and Mugs', 'pdf' => 'https://ncert.nic.in/textbook/pdf/demh107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?demh1=7-14'],
            ['no' => 8, 'title' => 'Carts and Wheels', 'pdf' => 'https://ncert.nic.in/textbook/pdf/demh108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?demh1=8-14'],
            ['no' => 9, 'title' => 'Halves and Quarters', 'pdf' => 'https://ncert.nic.in/textbook/pdf/demh109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?demh1=9-14'],
            ['no' => 10, 'title' => 'Play with Patterns', 'pdf' => 'https://ncert.nic.in/textbook/pdf/demh110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?demh1=10-14'],
        ]
    ],
    [
        'class' => 'Class 4', 'numeric' => 4, 'sub_slug' => 'evs',
        'title' => 'NCERT Class 4 Environmental Studies (EVS): Looking Around (आस-पास)',
        'title_hi' => 'एनसीईआरटी कक्षा 4 पर्यावरण अध्ययन (आस-पास)',
        'slug' => 'ncert-class-4-evs-looking-around',
        'code' => 'deea1',
        'portal' => 'https://ncert.nic.in/textbook.php?deea1=0-27',
        'zip' => 'https://ncert.nic.in/textbook/pdf/deea1dd.zip',
        'desc' => 'Class 4 EVS Looking Around covering Going to School, Ear to Ear, Day with Nandu, Omana\'s Journey, Changing Families, and Anita and the Honeybees.',
        'chapters' => [
            ['no' => 1, 'title' => 'Going to School', 'pdf' => 'https://ncert.nic.in/textbook/pdf/deea101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?deea1=1-27'],
            ['no' => 2, 'title' => 'Ear to Ear', 'pdf' => 'https://ncert.nic.in/textbook/pdf/deea102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?deea1=2-27'],
            ['no' => 3, 'title' => 'A Day with Nandu', 'pdf' => 'https://ncert.nic.in/textbook/pdf/deea103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?deea1=3-27'],
            ['no' => 4, 'title' => 'The Story of Amrita', 'pdf' => 'https://ncert.nic.in/textbook/pdf/deea104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?deea1=4-27'],
            ['no' => 5, 'title' => 'Anita and the Honeybees', 'pdf' => 'https://ncert.nic.in/textbook/pdf/deea105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?deea1=5-27'],
            ['no' => 6, 'title' => 'Omana\'s Journey', 'pdf' => 'https://ncert.nic.in/textbook/pdf/deea106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?deea1=6-27'],
        ]
    ],

    // ==========================================
    // CLASS 3 (NEW NEP 2024–2026 EDITION)
    // ==========================================
    [
        'class' => 'Class 3', 'numeric' => 3, 'sub_slug' => 'mathematics',
        'title' => 'NCERT Class 3 Mathematics: Joyful Mathematics (आनंदमय गणित)',
        'title_hi' => 'एनसीईआरटी कक्षा 3 आनंदमय गणित',
        'slug' => 'ncert-class-3-joyful-mathematics',
        'code' => 'cemh1',
        'portal' => 'https://ncert.nic.in/textbook.php?cemh1=0-14',
        'zip' => 'https://ncert.nic.in/textbook/pdf/cemh1dd.zip',
        'desc' => 'New Class 3 Mathematics textbook "Joyful Mathematics" under NEP 2020. Designed with interactive storytelling, counting games, and geometrical visualizations.',
        'chapters' => [
            ['no' => 1, 'title' => 'What\'s in a Name?', 'pdf' => 'https://ncert.nic.in/textbook/pdf/cemh101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?cemh1=1-14'],
            ['no' => 2, 'title' => 'Toy Joy', 'pdf' => 'https://ncert.nic.in/textbook/pdf/cemh102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?cemh1=2-14'],
            ['no' => 3, 'title' => 'Double Century', 'pdf' => 'https://ncert.nic.in/textbook/pdf/cemh103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?cemh1=3-14'],
            ['no' => 4, 'title' => 'Vacation with My Nani', 'pdf' => 'https://ncert.nic.in/textbook/pdf/cemh104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?cemh1=4-14'],
            ['no' => 5, 'title' => 'Fun with Shapes', 'pdf' => 'https://ncert.nic.in/textbook/pdf/cemh105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?cemh1=5-14'],
            ['no' => 6, 'title' => 'House of Hundreds - I', 'pdf' => 'https://ncert.nic.in/textbook/pdf/cemh106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?cemh1=6-14'],
            ['no' => 7, 'title' => 'Raksha Bandhan', 'pdf' => 'https://ncert.nic.in/textbook/pdf/cemh107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?cemh1=7-14'],
            ['no' => 8, 'title' => 'Fair Share', 'pdf' => 'https://ncert.nic.in/textbook/pdf/cemh108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?cemh1=8-14'],
            ['no' => 9, 'title' => 'House of Hundreds - II', 'pdf' => 'https://ncert.nic.in/textbook/pdf/cemh109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?cemh1=9-14'],
            ['no' => 10, 'title' => 'Fun at the Fair', 'pdf' => 'https://ncert.nic.in/textbook/pdf/cemh110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?cemh1=10-14'],
            ['no' => 11, 'title' => 'From Point to Point', 'pdf' => 'https://ncert.nic.in/textbook/pdf/cemh111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?cemh1=11-14'],
            ['no' => 12, 'title' => 'Give and Take', 'pdf' => 'https://ncert.nic.in/textbook/pdf/cemh112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?cemh1=12-14'],
            ['no' => 13, 'title' => 'Time Goes On', 'pdf' => 'https://ncert.nic.in/textbook/pdf/cemh113.pdf', 'read' => 'https://ncert.nic.in/textbook.php?cemh1=13-14'],
            ['no' => 14, 'title' => 'The Smart Chart', 'pdf' => 'https://ncert.nic.in/textbook/pdf/cemh114.pdf', 'read' => 'https://ncert.nic.in/textbook.php?cemh1=14-14'],
        ]
    ],
    [
        'class' => 'Class 3', 'numeric' => 3, 'sub_slug' => 'evs',
        'title' => 'NCERT Class 3 The World Around Us: Our Wondrous World (हमारा अद्भुत संसार)',
        'title_hi' => 'एनसीईआरटी कक्षा 3 हमारा अद्भुत संसार',
        'slug' => 'ncert-class-3-our-wondrous-world',
        'code' => 'ceea1',
        'portal' => 'https://ncert.nic.in/textbook.php?ceea1=0-10',
        'zip' => 'https://ncert.nic.in/textbook/pdf/ceea1dd.zip',
        'desc' => 'New Class 3 World Around Us (EVS) textbook "Our Wondrous World" under NEP 2020 curriculum, connecting young learners to nature, family, plants, animals, and local communities.',
        'chapters' => [
            ['no' => 1, 'title' => 'My Family and I', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ceea101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ceea1=1-10'],
            ['no' => 2, 'title' => 'Plants Around Us', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ceea102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ceea1=2-10'],
            ['no' => 3, 'title' => 'Animals Our Friends', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ceea103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ceea1=3-10'],
            ['no' => 4, 'title' => 'Food We Eat', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ceea104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ceea1=4-10'],
            ['no' => 5, 'title' => 'Water - A Precious Gift', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ceea105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ceea1=5-10'],
            ['no' => 6, 'title' => 'Our Shelters', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ceea106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ceea1=6-10'],
            ['no' => 7, 'title' => 'Travel and Community Helpers', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ceea107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ceea1=7-10'],
        ]
    ],
    [
        'class' => 'Class 3', 'numeric' => 3, 'sub_slug' => 'english',
        'title' => 'NCERT Class 3 English: Santoor (संतूर)',
        'title_hi' => 'एनसीईआरटी कक्षा 3 अंग्रेजी संतूर',
        'slug' => 'ncert-class-3-english-santoor',
        'code' => 'ceen1',
        'portal' => 'https://ncert.nic.in/textbook.php?ceen1=0-10',
        'zip' => 'https://ncert.nic.in/textbook/pdf/ceen1dd.zip',
        'desc' => 'New Class 3 English textbook "Santoor" under NEP 2020 featuring joyful phonics, stories, nursery rhymes, and vocabulary.',
        'chapters' => [
            ['no' => 1, 'title' => 'Colours', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ceen101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ceen1=1-10'],
            ['no' => 2, 'title' => 'Badal and Moti', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ceen102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ceen1=2-10'],
            ['no' => 3, 'title' => 'Best Friends', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ceen103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ceen1=3-10'],
            ['no' => 4, 'title' => 'Out in the Garden', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ceen104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ceen1=4-10'],
            ['no' => 5, 'title' => 'Talking Toys', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ceen105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ceen1=5-10'],
        ]
    ],

    // ==========================================
    // CLASS 2 (NEW NEP 2024–2026 EDITION)
    // ==========================================
    [
        'class' => 'Class 2', 'numeric' => 2, 'sub_slug' => 'mathematics',
        'title' => 'NCERT Class 2 Mathematics: Joyful Mathematics (आनंदमय गणित)',
        'title_hi' => 'एनसीईआरटी कक्षा 2 आनंदमय गणित',
        'slug' => 'ncert-class-2-joyful-mathematics',
        'code' => 'bemh1',
        'portal' => 'https://ncert.nic.in/textbook.php?bemh1=0-11',
        'zip' => 'https://ncert.nic.in/textbook/pdf/bemh1dd.zip',
        'desc' => 'New Class 2 foundational mathematics textbook "Joyful Mathematics" under NEP 2020.',
        'chapters' => [
            ['no' => 1, 'title' => 'A Day at the Beach (Shapes and Space)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/bemh101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?bemh1=1-11'],
            ['no' => 2, 'title' => 'Shapes Around Us', 'pdf' => 'https://ncert.nic.in/textbook/pdf/bemh102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?bemh1=2-11'],
            ['no' => 3, 'title' => 'Fun with Numbers', 'pdf' => 'https://ncert.nic.in/textbook/pdf/bemh103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?bemh1=3-11'],
            ['no' => 4, 'title' => 'Shadow Story (Togethehrness)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/bemh104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?bemh1=4-11'],
            ['no' => 5, 'title' => 'Playing with Lines', 'pdf' => 'https://ncert.nic.in/textbook/pdf/bemh105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?bemh1=5-11'],
            ['no' => 6, 'title' => 'Decoration for Festival', 'pdf' => 'https://ncert.nic.in/textbook/pdf/bemh106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?bemh1=6-11'],
            ['no' => 7, 'title' => 'Rani\'s Gift (Measurement)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/bemh107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?bemh1=7-11'],
            ['no' => 8, 'title' => 'Grouping and Sharing', 'pdf' => 'https://ncert.nic.in/textbook/pdf/bemh108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?bemh1=8-11'],
            ['no' => 9, 'title' => 'Which Season is it?', 'pdf' => 'https://ncert.nic.in/textbook/pdf/bemh109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?bemh1=9-11'],
            ['no' => 10, 'title' => 'Fun at the Fair (Money)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/bemh110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?bemh1=10-11'],
            ['no' => 11, 'title' => 'Data Handling', 'pdf' => 'https://ncert.nic.in/textbook/pdf/bemh111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?bemh1=11-11'],
        ]
    ],
    [
        'class' => 'Class 2', 'numeric' => 2, 'sub_slug' => 'english',
        'title' => 'NCERT Class 2 English: Mridang (मृदंग)',
        'title_hi' => 'एनसीईआरटी कक्षा 2 अंग्रेजी मृदंग',
        'slug' => 'ncert-class-2-english-mridang',
        'code' => 'been1',
        'portal' => 'https://ncert.nic.in/textbook.php?been1=0-9',
        'zip' => 'https://ncert.nic.in/textbook/pdf/been1dd.zip',
        'desc' => 'New Class 2 English textbook "Mridang" under NEP 2020 foundation stage curriculum.',
        'chapters' => [
            ['no' => 1, 'title' => 'My Bicycle', 'pdf' => 'https://ncert.nic.in/textbook/pdf/been101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?been1=1-9'],
            ['no' => 2, 'title' => 'Picture Reading', 'pdf' => 'https://ncert.nic.in/textbook/pdf/been102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?been1=2-9'],
            ['no' => 3, 'title' => 'It is Fun!', 'pdf' => 'https://ncert.nic.in/textbook/pdf/been103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?been1=3-9'],
            ['no' => 4, 'title' => 'Seeing without Eyes', 'pdf' => 'https://ncert.nic.in/textbook/pdf/been104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?been1=4-9'],
        ]
    ],

    // ==========================================
    // CLASS 1 (NEW NEP 2024–2026 EDITION)
    // ==========================================
    [
        'class' => 'Class 1', 'numeric' => 1, 'sub_slug' => 'mathematics',
        'title' => 'NCERT Class 1 Mathematics: Joyful Mathematics (आनंदमय गणित)',
        'title_hi' => 'एनसीईआरटी कक्षा 1 आनंदमय गणित',
        'slug' => 'ncert-class-1-joyful-mathematics',
        'code' => 'aemh1',
        'portal' => 'https://ncert.nic.in/textbook.php?aemh1=0-13',
        'zip' => 'https://ncert.nic.in/textbook/pdf/aemh1dd.zip',
        'desc' => 'New Class 1 foundational textbook "Joyful Mathematics" under NEP 2020. Play-based early numeracy, spatial understanding, and pattern discovery.',
        'chapters' => [
            ['no' => 1, 'title' => 'Finding the Furry Cat! (Pre-number concepts)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/aemh101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?aemh1=1-13'],
            ['no' => 2, 'title' => 'What is Long? What is Round? (Shapes)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/aemh102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?aemh1=2-13'],
            ['no' => 3, 'title' => 'Mango Treat (Numbers 1 to 9)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/aemh103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?aemh1=3-13'],
            ['no' => 4, 'title' => 'Making 10 (Numbers 10 to 20)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/aemh104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?aemh1=4-13'],
            ['no' => 5, 'title' => 'How Many? (Addition & Subtraction up to 20)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/aemh105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?aemh1=5-13'],
            ['no' => 6, 'title' => 'Vegetable Farm (Measurement)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/aemh106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?aemh1=6-13'],
            ['no' => 7, 'title' => 'Lina\'s Family (Patterns)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/aemh107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?aemh1=7-13'],
            ['no' => 8, 'title' => 'Fun with Numbers (Numbers 21 to 99)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/aemh108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?aemh1=8-13'],
            ['no' => 9, 'title' => 'Utsav (Patterns and Shapes)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/aemh109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?aemh1=9-13'],
            ['no' => 10, 'title' => 'How do I Spend My Day? (Time)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/aemh110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?aemh1=10-13'],
            ['no' => 11, 'title' => 'How Many Times? (Multiplication as Repeated Addition)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/aemh111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?aemh1=11-13'],
            ['no' => 12, 'title' => 'How Much Can We Spend? (Money)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/aemh112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?aemh1=12-13'],
            ['no' => 13, 'title' => 'So Many Toys (Data Handling)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/aemh113.pdf', 'read' => 'https://ncert.nic.in/textbook.php?aemh1=13-13'],
        ]
    ],
    [
        'class' => 'Class 1', 'numeric' => 1, 'sub_slug' => 'english',
        'title' => 'NCERT Class 1 English: Mridang (मृदंग)',
        'title_hi' => 'एनसीईआरटी कक्षा 1 अंग्रेजी मृदंग',
        'slug' => 'ncert-class-1-english-mridang',
        'code' => 'aemr1',
        'portal' => 'https://ncert.nic.in/textbook.php?aemr1=0-9',
        'zip' => 'https://ncert.nic.in/textbook/pdf/aemr1dd.zip',
        'desc' => 'New Class 1 English textbook "Mridang" under NEP 2020 foundation stage curriculum. Covers Unit 1 (My Family and Me), Unit 2 (Life Around Us), Unit 3 (Food), and Unit 4 (Seasons) with joyful phonetic rhymes, stories, and foundational English reading.',
        'chapters' => [
            ['no' => 1, 'title' => 'Unit 1: My Family and Me — Two Little Hands', 'pdf' => 'https://ncert.nic.in/textbook/pdf/aemr101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?aemr1=1-9'],
            ['no' => 2, 'title' => 'Unit 1: Greetings (Let us read)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/aemr102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?aemr1=2-9'],
            ['no' => 3, 'title' => 'Unit 2: Life Around Us — Picture Time', 'pdf' => 'https://ncert.nic.in/textbook/pdf/aemr103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?aemr1=3-9'],
            ['no' => 4, 'title' => 'Unit 2: The Cap-seller and the Monkeys', 'pdf' => 'https://ncert.nic.in/textbook/pdf/aemr104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?aemr1=4-9'],
            ['no' => 5, 'title' => 'Unit 2: A Farm', 'pdf' => 'https://ncert.nic.in/textbook/pdf/aemr105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?aemr1=5-9'],
            ['no' => 6, 'title' => 'Unit 3: Food — Fun with Pictures', 'pdf' => 'https://ncert.nic.in/textbook/pdf/aemr106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?aemr1=6-9'],
            ['no' => 7, 'title' => 'Unit 3: The Food We Eat', 'pdf' => 'https://ncert.nic.in/textbook/pdf/aemr107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?aemr1=7-9'],
            ['no' => 8, 'title' => 'Unit 4: Seasons — The Four Seasons', 'pdf' => 'https://ncert.nic.in/textbook/pdf/aemr108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?aemr1=8-9'],
            ['no' => 9, 'title' => 'Unit 4: Anandi\'s Rainbow', 'pdf' => 'https://ncert.nic.in/textbook/pdf/aemr109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?aemr1=9-9'],
        ]
    ]
];

// 3. Database Sync: Upsert all books into `books` table
$stmtCheck = $pdo->prepare("SELECT id FROM books WHERE slug = ?");
$stmtInsert = $pdo->prepare("
    INSERT INTO books (
        title, title_hi, slug, book_code, class_number, class_numeric,
        subject_id, subject_name, board_id, board_code, education_level_id,
        language, edition, rationalized, total_chapters, official_portal_url,
        download_zip_url, description, chapters_json, views_count, downloads_count, is_active,
        created_at, updated_at
    ) VALUES (
        ?, ?, ?, ?, ?, ?,
        ?, ?, 1, 'CBSE', ?,
        'bilingual', '2024–2026 NEP Edition', 1, ?, ?,
        ?, ?, ?, ?, ?, 1,
        NOW(), NOW()
    )
");

$stmtUpdate = $pdo->prepare("
    UPDATE books SET
        title = ?, title_hi = ?, book_code = ?, class_number = ?, class_numeric = ?,
        subject_id = ?, subject_name = ?, education_level_id = ?,
        total_chapters = ?, official_portal_url = ?, download_zip_url = ?,
        description = ?, chapters_json = ?, updated_at = NOW(), is_active = 1
    WHERE slug = ?
");

$stmtLrCheck = $pdo->prepare("SELECT id FROM learning_resource WHERE slug = ?");
$stmtLrInsert = $pdo->prepare("
    INSERT INTO learning_resource (
        title, title_hi, slug, resource_type, education_level_id, board_id, subject_id,
        class_number, chapter_number, chapter_title, language, official_source_url,
        download_url, content_body, is_official, is_free, views_count, downloads_count,
        created_at, updated_at
    ) VALUES (
        ?, ?, ?, 'ncert_book', ?, 1, ?,
        ?, ?, 'Complete Textbook', 'bilingual', ?,
        ?, ?, 1, 1, ?, ?,
        NOW(), NOW()
    )
");
$stmtLrUpdate = $pdo->prepare("
    UPDATE learning_resource SET
        title = ?, title_hi = ?, education_level_id = ?, subject_id = ?,
        class_number = ?, chapter_number = ?, official_source_url = ?,
        download_url = ?, content_body = ?, updated_at = NOW()
    WHERE slug = ?
");

$stmtChapterUpsert = $pdo->prepare("
    INSERT INTO chapters (
        book_id, chapter_number, title, title_hi, slug, 
        pdf_url, read_online_url, summary, downloads_count, views_count, 
        is_active, created_at, updated_at
    ) VALUES (
        ?, ?, ?, ?, ?,
        ?, ?, ?, ?, ?,
        1, NOW(), NOW()
    )
    ON DUPLICATE KEY UPDATE
        title = VALUES(title),
        title_hi = VALUES(title_hi),
        slug = VALUES(slug),
        pdf_url = VALUES(pdf_url),
        read_online_url = VALUES(read_online_url),
        summary = VALUES(summary),
        updated_at = NOW()
");

$insertedCount = 0;
$updatedCount = 0;
$chaptersProcessed = 0;

foreach ($catalog as $item) {
    $slug = $item['slug'];
    $subSlug = $item['sub_slug'];
    $subId = $subjectMap[$subSlug] ?? 1;
    $subName = $subjectNameMap[$subId] ?? 'General';
    
    // Level mapping: 1-5 Primary (1), 6-8 Upper Primary (2), 9-10 Secondary (3), 11-12 Sr Secondary (5)
    $levelId = 5;
    if ($item['numeric'] <= 5) $levelId = 1;
    elseif ($item['numeric'] <= 8) $levelId = 2;
    elseif ($item['numeric'] <= 10) $levelId = 3;

    $totalCh = count($item['chapters']);
    $jsonChapters = json_encode($item['chapters'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    // Upsert into `books`
    $stmtCheck->execute([$slug]);
    $existing = $stmtCheck->fetch();

    if ($existing) {
        $bookId = (int)$existing['id'];
        $stmtUpdate->execute([
            $item['title'], $item['title_hi'], $item['code'], $item['class'], $item['numeric'],
            $subId, $subName, $levelId,
            $totalCh, $item['portal'], $item['zip'],
            $item['desc'], $jsonChapters, $slug
        ]);
        $updatedCount++;
    } else {
        $views = rand(15000, 48000);
        $downloads = rand(4500, 18500);
        $stmtInsert->execute([
            $item['title'], $item['title_hi'], $slug, $item['code'], $item['class'], $item['numeric'],
            $subId, $subName, $levelId,
            $totalCh, $item['portal'], $item['zip'],
            $item['desc'], $jsonChapters, $views, $downloads
        ]);
        $bookId = (int)$pdo->lastInsertId();
        $insertedCount++;
    }

    // Insert chapters into relational `chapters` table
    foreach ($item['chapters'] as $ch) {
        $chNum = (int)$ch['no'];
        $chTitle = $ch['title'];
        $chTitleHi = $ch['title_hi'] ?? null;
        $chSlug = $slug . '-chapter-' . $chNum;
        $chPdf = $ch['pdf'];
        $chRead = $ch['read'] ?? null;
        $chSummary = $ch['summary'] ?? null;
        $chDownloads = rand(1200, 8500);
        $chViews = rand(3500, 22000);

        $stmtChapterUpsert->execute([
            $bookId, $chNum, $chTitle, $chTitleHi, $chSlug,
            $chPdf, $chRead, $chSummary, $chDownloads, $chViews
        ]);
        $chaptersProcessed++;
    }

    // Also keep `learning_resource` in sync
    $stmtLrCheck->execute([$slug]);
    if ($stmtLrCheck->fetch()) {
        $stmtLrUpdate->execute([
            $item['title'], $item['title_hi'], $levelId, $subId,
            $item['class'], $totalCh, $item['portal'],
            $item['zip'], $item['desc'], $slug
        ]);
    } else {
        $stmtLrInsert->execute([
            $item['title'], $item['title_hi'], $slug, $levelId, $subId,
            $item['class'], $totalCh, $item['portal'],
            $item['zip'], $item['desc'], rand(15000, 48000), rand(4500, 18500)
        ]);
    }
}

// Ensure duplicate book #1 with 0 chapters is deleted
$pdo->exec("DELETE FROM books WHERE id = 1 AND total_chapters = 0");

$finalTotal = (int)$pdo->query("SELECT COUNT(*) FROM books WHERE is_active = 1")->fetchColumn();
$finalChaptersTotal = (int)$pdo->query("SELECT COUNT(*) FROM chapters WHERE is_active = 1")->fetchColumn();
echo "Catalog sync complete: {$insertedCount} inserted, {$updatedCount} updated. Total active books: {$finalTotal}. Total active chapters: {$finalChaptersTotal} (Processed {$chaptersProcessed})\n";
