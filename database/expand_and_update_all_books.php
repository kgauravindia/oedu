<?php
// database/expand_and_update_all_books.php — Expand NCERT catalog with all remaining core textbooks
require_once dirname(__DIR__) . '/includes/db.php';
require_once __DIR__ . '/create_books_table.php';
require_once __DIR__ . '/create_chapters_table.php';

echo "Expanding and updating all NCERT books catalog...\n";

// Subject mapping
$subjectMap = $pdo->query("SELECT slug, id FROM subject")->fetchAll(PDO::FETCH_KEY_PAIR);
$subjectNameMap = $pdo->query("SELECT id, name FROM subject")->fetchAll(PDO::FETCH_KEY_PAIR);

$extraCatalog = [
    // ==========================================
    // CLASS 11
    // ==========================================
    [
        'class' => 'Class 11', 'numeric' => 11, 'sub_slug' => 'history',
        'title' => 'NCERT Class 11 History: Themes in World History',
        'title_hi' => 'एनसीईआरटी कक्षा 11 इतिहास: विश्व इतिहास के कुछ विषय',
        'slug' => 'ncert-class-11-history',
        'code' => 'kehs1',
        'portal' => 'https://ncert.nic.in/textbook.php?kehs1=0-7',
        'zip' => 'https://ncert.nic.in/textbook/pdf/kehs1dd.zip',
        'desc' => 'Comprehensive NCERT Class 11 History textbook covering early societies, writing and city life, empires across three continents, nomadic empires, the three orders, changing cultural traditions, and paths to modernisation.',
        'chapters' => [
            ['no' => 1, 'title' => 'Writing and City Life (Mesopotamia)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kehs101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kehs1=1-7'],
            ['no' => 2, 'title' => 'An Empire Across Three Continents (Roman Empire)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kehs102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kehs1=2-7'],
            ['no' => 3, 'title' => 'Nomadic Empires (The Mongols)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kehs103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kehs1=3-7'],
            ['no' => 4, 'title' => 'The Three Orders (Feudalism & Medieval Europe)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kehs104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kehs1=4-7'],
            ['no' => 5, 'title' => 'Changing Cultural Traditions (The Renaissance)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kehs105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kehs1=5-7'],
            ['no' => 6, 'title' => 'Displacing Indigenous Peoples (North America & Australia)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kehs106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kehs1=6-7'],
            ['no' => 7, 'title' => 'Paths to Modernisation (Japan & China)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kehs107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kehs1=7-7'],
        ]
    ],
    [
        'class' => 'Class 11', 'numeric' => 11, 'sub_slug' => 'political-science',
        'title' => 'NCERT Class 11 Political Science: Constitution at Work & Political Theory',
        'title_hi' => 'एनसीईआरटी कक्षा 11 राजनीति विज्ञान: भारत का संविधान एवं राजनीतिक सिद्धांत',
        'slug' => 'ncert-class-11-political-science',
        'code' => 'keps1',
        'portal' => 'https://ncert.nic.in/textbook.php?keps1=0-10',
        'zip' => 'https://ncert.nic.in/textbook/pdf/keps1dd.zip',
        'desc' => 'Complete NCERT Class 11 Political Science combining Indian Constitution at Work (Executive, Legislature, Judiciary, Federalism, Rights) and Political Theory (Freedom, Equality, Social Justice, Secularism, Rights). Essential for CBSE Boards and CUET.',
        'chapters' => [
            ['no' => 1, 'title' => 'Constitution: Why and How?', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keps101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keps1=1-10'],
            ['no' => 2, 'title' => 'Rights in the Indian Constitution', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keps102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keps1=2-10'],
            ['no' => 3, 'title' => 'Election and Representation', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keps103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keps1=3-10'],
            ['no' => 4, 'title' => 'Executive', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keps104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keps1=4-10'],
            ['no' => 5, 'title' => 'Legislature', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keps105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keps1=5-10'],
            ['no' => 6, 'title' => 'Judiciary', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keps106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keps1=6-10'],
            ['no' => 7, 'title' => 'Federalism', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keps107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keps1=7-10'],
            ['no' => 8, 'title' => 'Local Governments', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keps108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keps1=8-10'],
            ['no' => 9, 'title' => 'Constitution as a Living Document', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keps109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keps1=9-10'],
            ['no' => 10, 'title' => 'The Philosophy of the Constitution', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keps110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keps1=10-10'],
            ['no' => 11, 'title' => 'Political Theory: An Introduction (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keps201.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keps2=1-8'],
            ['no' => 12, 'title' => 'Freedom (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keps202.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keps2=2-8'],
            ['no' => 13, 'title' => 'Equality (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keps203.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keps2=3-8'],
            ['no' => 14, 'title' => 'Social Justice (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keps204.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keps2=4-8'],
            ['no' => 15, 'title' => 'Rights (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keps205.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keps2=5-8'],
            ['no' => 16, 'title' => 'Citizenship (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keps206.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keps2=6-8'],
            ['no' => 17, 'title' => 'Nationalism (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keps207.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keps2=7-8'],
            ['no' => 18, 'title' => 'Secularism (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keps208.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keps2=8-8'],
        ]
    ],
    [
        'class' => 'Class 11', 'numeric' => 11, 'sub_slug' => 'geography',
        'title' => 'NCERT Class 11 Geography: Fundamentals of Physical Geography & India',
        'title_hi' => 'एनसीईआरटी कक्षा 11 भूगोल: भौतिक भूगोल के मूल सिद्धांत एवं भारत',
        'slug' => 'ncert-class-11-geography',
        'code' => 'kegy1',
        'portal' => 'https://ncert.nic.in/textbook.php?kegy1=0-14',
        'zip' => 'https://ncert.nic.in/textbook/pdf/kegy1dd.zip',
        'desc' => 'Comprehensive NCERT Class 11 Geography covering Physical Geography (Earth origins, landforms, climate, atmosphere, oceans) and India Physical Environment (physiography, drainage, climate, natural vegetation).',
        'chapters' => [
            ['no' => 1, 'title' => 'Geography as a Discipline', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kegy101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kegy1=1-14'],
            ['no' => 2, 'title' => 'The Origin and Evolution of the Earth', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kegy102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kegy1=2-14'],
            ['no' => 3, 'title' => 'Interior of the Earth', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kegy103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kegy1=3-14'],
            ['no' => 4, 'title' => 'Distribution of Oceans and Continents', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kegy104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kegy1=4-14'],
            ['no' => 5, 'title' => 'Geomorphic Processes', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kegy105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kegy1=5-14'],
            ['no' => 6, 'title' => 'Landforms and their Evolution', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kegy106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kegy1=6-14'],
            ['no' => 7, 'title' => 'Composition and Structure of Atmosphere', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kegy107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kegy1=7-14'],
            ['no' => 8, 'title' => 'Solar Radiation, Heat Balance and Temperature', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kegy108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kegy1=8-14'],
            ['no' => 9, 'title' => 'Atmospheric Circulation and Weather Systems', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kegy109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kegy1=9-14'],
            ['no' => 10, 'title' => 'Water in the Atmosphere', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kegy110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kegy1=10-14'],
            ['no' => 11, 'title' => 'World Climate and Climate Change', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kegy111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kegy1=11-14'],
            ['no' => 12, 'title' => 'Water (Oceans)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kegy112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kegy1=12-14'],
            ['no' => 13, 'title' => 'Movements of Ocean Water', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kegy113.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kegy1=13-14'],
            ['no' => 14, 'title' => 'Life on the Earth & Biodiversity', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kegy114.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kegy1=14-14'],
            ['no' => 15, 'title' => 'India: Location & Physiography (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kegy201.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kegy2=1-6'],
            ['no' => 16, 'title' => 'Drainage System of India (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kegy202.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kegy2=2-6'],
        ]
    ],
    [
        'class' => 'Class 11', 'numeric' => 11, 'sub_slug' => 'accountancy',
        'title' => 'NCERT Class 11 Accountancy: Financial Accounting Part 1 & 2',
        'title_hi' => 'एनसीईआरटी कक्षा 11 लेखाशास्त्र (वित्तीय लेखांकन भाग 1 एवं 2)',
        'slug' => 'ncert-class-11-accountancy',
        'code' => 'keac1',
        'portal' => 'https://ncert.nic.in/textbook.php?keac1=0-8',
        'zip' => 'https://ncert.nic.in/textbook/pdf/keac1dd.zip',
        'desc' => 'Official Class 11 Financial Accounting covering accounting theory, recording of transactions (journal, ledger, cash book), bank reconciliation, trial balance, depreciation, provisions, and financial statements.',
        'chapters' => [
            ['no' => 1, 'title' => 'Introduction to Accounting', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keac101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keac1=1-8'],
            ['no' => 2, 'title' => 'Theory Base of Accounting', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keac102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keac1=2-8'],
            ['no' => 3, 'title' => 'Recording of Transactions - I', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keac103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keac1=3-8'],
            ['no' => 4, 'title' => 'Recording of Transactions - II', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keac104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keac1=4-8'],
            ['no' => 5, 'title' => 'Bank Reconciliation Statement', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keac105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keac1=5-8'],
            ['no' => 6, 'title' => 'Trial Balance and Rectification of Errors', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keac106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keac1=6-8'],
            ['no' => 7, 'title' => 'Depreciation, Provisions and Reserves', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keac107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keac1=7-8'],
            ['no' => 8, 'title' => 'Financial Statements - I', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keac108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keac1=8-8'],
            ['no' => 9, 'title' => 'Financial Statements - II (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keac201.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keac2=1-5'],
            ['no' => 10, 'title' => 'Accounts from Incomplete Records (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keac202.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keac2=2-5'],
            ['no' => 11, 'title' => 'Applications of Computers in Accounting (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/keac203.pdf', 'read' => 'https://ncert.nic.in/textbook.php?keac2=3-5'],
        ]
    ],
    [
        'class' => 'Class 11', 'numeric' => 11, 'sub_slug' => 'hindi',
        'title' => 'NCERT Class 11 Hindi: Aroh & Vitan (आरोह एवं वितान भाग-1)',
        'title_hi' => 'एनसीईआरटी कक्षा 11 हिंदी: आरोह एवं वितान भाग-1',
        'slug' => 'ncert-class-11-hindi',
        'code' => 'khas1',
        'portal' => 'https://ncert.nic.in/textbook.php?khas1=0-14',
        'zip' => 'https://ncert.nic.in/textbook/pdf/khas1dd.zip',
        'desc' => 'Class 11 Hindi Core textbook Aroh Part-1 (poetry and prose) and supplementary reader Vitan Part-1.',
        'chapters' => [
            ['no' => 1, 'title' => 'नमक का दारोगा (प्रेमचंद)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/khas101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?khas1=1-14'],
            ['no' => 2, 'title' => 'मियाँ नसीरुद्दीन (कृष्णा सोबती)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/khas102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?khas1=2-14'],
            ['no' => 3, 'title' => 'अपू के साथ ढाई साल (सत्यजीत राय)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/khas103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?khas1=3-14'],
            ['no' => 4, 'title' => 'विदाई-संभाषण (बालमुकुंद गुप्त)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/khas104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?khas1=4-14'],
            ['no' => 5, 'title' => 'गलता लोहा (शेखर जोशी)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/khas105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?khas1=5-14'],
            ['no' => 6, 'title' => 'स्पीति में बारिश (कृष्णनाथ)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/khas106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?khas1=6-14'],
            ['no' => 7, 'title' => 'रजनी (मन्नू भंडारी)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/khas107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?khas1=7-14'],
            ['no' => 8, 'title' => 'जामुन का पेड़ (कृष्णचंदर)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/khas108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?khas1=8-14'],
            ['no' => 9, 'title' => 'भारत माता (जवाहरलाल नेहरू)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/khas109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?khas1=9-14'],
            ['no' => 10, 'title' => 'हम तौ एक एक करि जानां (कबीर)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/khas110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?khas1=10-14'],
            ['no' => 11, 'title' => 'मेरे तो गिरधर गोपाल (मीराबाई)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/khas111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?khas1=11-14'],
            ['no' => 12, 'title' => 'घर की याद (भवानी प्रसाद मिश्र)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/khas112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?khas1=12-14'],
            ['no' => 13, 'title' => 'चंपा काले काले अच्छर नहीं चीन्हती (त्रिलोचन)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/khas113.pdf', 'read' => 'https://ncert.nic.in/textbook.php?khas1=13-14'],
            ['no' => 14, 'title' => 'गज़ल (दुष्यंत कुमार)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/khas114.pdf', 'read' => 'https://ncert.nic.in/textbook.php?khas1=14-14'],
        ]
    ],
    [
        'class' => 'Class 11', 'numeric' => 11, 'sub_slug' => 'computer-science',
        'title' => 'NCERT Class 11 Computer Science (Python)',
        'title_hi' => 'एनसीईआरटी कक्षा 11 कंप्यूटर साइंस (पायथन)',
        'slug' => 'ncert-class-11-computer-science',
        'code' => 'kecs1',
        'portal' => 'https://ncert.nic.in/textbook.php?kecs1=0-11',
        'zip' => 'https://ncert.nic.in/textbook/pdf/kecs1dd.zip',
        'desc' => 'NCERT Class 11 Computer Science textbook focusing on Python programming, algorithms, number systems, encoding schemes, data structures, and societal impacts of computing.',
        'chapters' => [
            ['no' => 1, 'title' => 'Computer System', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kecs101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kecs1=1-11'],
            ['no' => 2, 'title' => 'Encoding Schemes and Number System', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kecs102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kecs1=2-11'],
            ['no' => 3, 'title' => 'Emerging Trends', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kecs103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kecs1=3-11'],
            ['no' => 4, 'title' => 'Introduction to Problem Solving', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kecs104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kecs1=4-11'],
            ['no' => 5, 'title' => 'Getting Started with Python', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kecs105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kecs1=5-11'],
            ['no' => 6, 'title' => 'Flow of Control', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kecs106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kecs1=6-11'],
            ['no' => 7, 'title' => 'Functions in Python', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kecs107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kecs1=7-11'],
            ['no' => 8, 'title' => 'Strings in Python', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kecs108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kecs1=8-11'],
            ['no' => 9, 'title' => 'Lists in Python', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kecs109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kecs1=9-11'],
            ['no' => 10, 'title' => 'Tuples and Dictionaries', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kecs110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kecs1=10-11'],
            ['no' => 11, 'title' => 'Societal Impacts of Technology', 'pdf' => 'https://ncert.nic.in/textbook/pdf/kecs111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?kecs1=11-11'],
        ]
    ],

    // ==========================================
    // CLASS 9
    // ==========================================
    [
        'class' => 'Class 9', 'numeric' => 9, 'sub_slug' => 'hindi',
        'title' => 'NCERT Class 9 Hindi: Kshitij Part-1 & Kritika Part-1 (क्षितिज एवं कृतिका भाग-1)',
        'title_hi' => 'एनसीईआरटी कक्षा 9 हिंदी (क्षितिज एवं कृतिका भाग-1)',
        'slug' => 'ncert-class-9-hindi',
        'code' => 'ihks1',
        'portal' => 'https://ncert.nic.in/textbook.php?ihks1=0-14',
        'zip' => 'https://ncert.nic.in/textbook/pdf/ihks1dd.zip',
        'desc' => 'Class 9 Hindi Course-A textbook Kshitij Part-1 and supplementary reader Kritika Part-1 with complete poems and stories.',
        'chapters' => [
            ['no' => 1, 'title' => 'दो बैलों की कथा (प्रेमचंद)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ihks101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ihks1=1-14'],
            ['no' => 2, 'title' => 'ल्हासा की ओर (राहुल सांकृत्यायन)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ihks102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ihks1=2-14'],
            ['no' => 3, 'title' => 'उपभोक्तावाद की संस्कृति (श्यामाचरण दुबे)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ihks103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ihks1=3-14'],
            ['no' => 4, 'title' => 'साँवले सपनों की याद (जाबिर हुसैन)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ihks104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ihks1=4-14'],
            ['no' => 5, 'title' => 'नाना साहब की पुत्री देवी मैना को भस्म कर दिया गया', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ihks105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ihks1=5-14'],
            ['no' => 6, 'title' => 'प्रेमचंद के फटे जूते (हरिशंकर परसाई)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ihks106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ihks1=6-14'],
            ['no' => 7, 'title' => 'मेरे बचपन के दिन (महादेवी वर्मा)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ihks107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ihks1=7-14'],
            ['no' => 8, 'title' => 'साखियाँ एवं सबद (कबीर)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ihks108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ihks1=8-14'],
            ['no' => 9, 'title' => 'वाख (ललद्यद)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ihks109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ihks1=9-14'],
            ['no' => 10, 'title' => 'सवैये (रसखान)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ihks110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ihks1=10-14'],
            ['no' => 11, 'title' => 'कैदी और कोकिला (माखनलाल चतुर्वेदी)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ihks111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ihks1=11-14'],
            ['no' => 12, 'title' => 'ग्राम श्री (सुमित्रानंदन पंत)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ihks112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ihks1=12-14'],
            ['no' => 13, 'title' => 'मेघ आए (सर्वेश्वर दयाल सक्सेना)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ihks113.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ihks1=13-14'],
            ['no' => 14, 'title' => 'बच्चे काम पर जा रहे हैं (राजेश जोशी)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ihks114.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ihks1=14-14'],
        ]
    ],

    // ==========================================
    // CLASS 8
    // ==========================================
    [
        'class' => 'Class 8', 'numeric' => 8, 'sub_slug' => 'hindi',
        'title' => 'NCERT Class 8 Hindi: Vasant Part-3 (वसंत भाग-3)',
        'title_hi' => 'एनसीईआरटी कक्षा 8 हिंदी (वसंत भाग-3)',
        'slug' => 'ncert-class-8-hindi',
        'code' => 'hhvs1',
        'portal' => 'https://ncert.nic.in/textbook.php?hhvs1=0-13',
        'zip' => 'https://ncert.nic.in/textbook/pdf/hhvs1dd.zip',
        'desc' => 'Official Class 8 Hindi textbook Vasant Part-3 containing prose, classic essays, and poetry for CBSE schools.',
        'chapters' => [
            ['no' => 1, 'title' => 'लाख की चूड़ियाँ (कामतानाथ)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hhvs101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hhvs1=1-13'],
            ['no' => 2, 'title' => 'बस की यात्रा (हरिशंकर परसाई)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hhvs102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hhvs1=2-13'],
            ['no' => 3, 'title' => 'दीवानों की हस्ती (भगवतीचरण वर्मा)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hhvs103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hhvs1=3-13'],
            ['no' => 4, 'title' => 'भगवान के डाकिए (रामधारी सिंह दिनकर)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hhvs104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hhvs1=4-13'],
            ['no' => 5, 'title' => 'क्या निराश हुआ जाए (हजारीप्रसाद द्विवेदी)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hhvs105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hhvs1=5-13'],
            ['no' => 6, 'title' => 'यह सबसे कठिन समय नहीं (जया जादवानी)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hhvs106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hhvs1=6-13'],
            ['no' => 7, 'title' => 'कबीर की साखियाँ', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hhvs107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hhvs1=7-13'],
            ['no' => 8, 'title' => 'सुदामा चरित (नरोत्तमदास)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hhvs108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hhvs1=8-13'],
            ['no' => 9, 'title' => 'जहाँ पहिया है (पी. साईनाथ)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hhvs109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hhvs1=9-13'],
            ['no' => 10, 'title' => 'अकबरी लोटा (अन्नपूर्णानन्द वर्मा)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hhvs110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hhvs1=10-13'],
            ['no' => 11, 'title' => 'सूरदास के पद', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hhvs111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hhvs1=11-13'],
            ['no' => 12, 'title' => 'पानी की कहानी (रामचंद्र तिवारी)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hhvs112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hhvs1=12-13'],
            ['no' => 13, 'title' => 'बाज और साँप (निर्मल वर्मा)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/hhvs113.pdf', 'read' => 'https://ncert.nic.in/textbook.php?hhvs1=13-13'],
        ]
    ],

    // ==========================================
    // CLASS 7
    // ==========================================
    [
        'class' => 'Class 7', 'numeric' => 7, 'sub_slug' => 'social-science',
        'title' => 'NCERT Class 7 Social Science: History, Geography & Civics',
        'title_hi' => 'एनसीईआरटी कक्षा 7 सामाजिक विज्ञान: इतिहास, भूगोल एवं नागरिक शास्त्र',
        'slug' => 'ncert-class-7-social-science',
        'code' => 'gess1',
        'portal' => 'https://ncert.nic.in/textbook.php?gess1=0-15',
        'zip' => 'https://ncert.nic.in/textbook/pdf/gess1dd.zip',
        'desc' => 'Comprehensive NCERT Class 7 Social Science combining Our Pasts-II (History), Our Environment (Geography), and Social and Political Life-II (Civics).',
        'chapters' => [
            ['no' => 1, 'title' => 'Tracing Changes Through a Thousand Years', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gess101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gess1=1-15'],
            ['no' => 2, 'title' => 'New Kings and Kingdoms', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gess102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gess1=2-15'],
            ['no' => 3, 'title' => 'Delhi: 12th to 15th Century', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gess103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gess1=3-15'],
            ['no' => 4, 'title' => 'The Mughals (16th to 17th Century)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gess104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gess1=4-15'],
            ['no' => 5, 'title' => 'Tribes, Nomads and Settled Communities', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gess105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gess1=5-15'],
            ['no' => 6, 'title' => 'Devotional Paths to the Divine', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gess106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gess1=6-15'],
            ['no' => 7, 'title' => 'The Making of Regional Cultures', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gess107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gess1=7-15'],
            ['no' => 8, 'title' => 'Environment (Geography)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gess201.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gess2=1-7'],
            ['no' => 9, 'title' => 'Inside Our Earth (Geography)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gess202.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gess2=2-7'],
            ['no' => 10, 'title' => 'Our Changing Earth (Geography)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gess203.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gess2=3-7'],
            ['no' => 11, 'title' => 'Air & Water (Geography)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gess204.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gess2=4-7'],
            ['no' => 12, 'title' => 'On Equality (Civics)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gess301.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gess3=1-8'],
            ['no' => 13, 'title' => 'Role of the Government in Health (Civics)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gess302.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gess3=2-8'],
            ['no' => 14, 'title' => 'How the State Government Works (Civics)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gess303.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gess3=3-8'],
            ['no' => 15, 'title' => 'Growing up as Boys and Girls (Civics)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gess304.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gess3=4-8'],
        ]
    ],
    [
        'class' => 'Class 7', 'numeric' => 7, 'sub_slug' => 'english',
        'title' => 'NCERT Class 7 English: Honeycomb & An Alien Hand',
        'title_hi' => 'एनसीईआरटी कक्षा 7 अंग्रेज़ी (हनीकॉम्ब)',
        'slug' => 'ncert-class-7-english',
        'code' => 'gehc1',
        'portal' => 'https://ncert.nic.in/textbook.php?gehc1=0-12',
        'zip' => 'https://ncert.nic.in/textbook/pdf/gehc1dd.zip',
        'desc' => 'Class 7 English textbook Honeycomb and supplementary reader An Alien Hand with classic stories and poetry.',
        'chapters' => [
            ['no' => 1, 'title' => 'Three Questions & The Squirrel', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gehc101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gehc1=1-12'],
            ['no' => 2, 'title' => 'A Gift of Chappals & The Rebel', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gehc102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gehc1=2-12'],
            ['no' => 3, 'title' => 'Gopal and the Hilsa Fish & The Shed', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gehc103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gehc1=3-12'],
            ['no' => 4, 'title' => 'The Ashes That Made Trees Bloom & Chivvy', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gehc104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gehc1=4-12'],
            ['no' => 5, 'title' => 'Quality & Trees', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gehc105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gehc1=5-12'],
            ['no' => 6, 'title' => 'Expert Detectives & Mystery of the Talking Fan', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gehc106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gehc1=6-12'],
            ['no' => 7, 'title' => 'The Invention of Vita-Wonk & Dad and the Cat and the Tree', 'pdf' => 'https://ncert.nic.in/textbook/pdf/gehc107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?gehc1=7-12'],
            ['no' => 8, 'title' => 'The Tiny Teacher (An Alien Hand)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/geah101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?geah1=1-7'],
            ['no' => 9, 'title' => 'Bringing Up Kari (An Alien Hand)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/geah102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?geah1=2-7'],
            ['no' => 10, 'title' => 'Golu Grows a Nose (An Alien Hand)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/geah103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?geah1=3-7'],
            ['no' => 11, 'title' => 'Chandni (An Alien Hand)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/geah104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?geah1=4-7'],
            ['no' => 12, 'title' => 'The Bear Story (An Alien Hand)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/geah105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?geah1=5-7'],
        ]
    ],
    [
        'class' => 'Class 7', 'numeric' => 7, 'sub_slug' => 'hindi',
        'title' => 'NCERT Class 7 Hindi: Vasant Part-2 (वसंत भाग-2)',
        'title_hi' => 'एनसीईआरटी कक्षा 7 हिंदी (वसंत भाग-2)',
        'slug' => 'ncert-class-7-hindi',
        'code' => 'ghvs1',
        'portal' => 'https://ncert.nic.in/textbook.php?ghvs1=0-13',
        'zip' => 'https://ncert.nic.in/textbook/pdf/ghvs1dd.zip',
        'desc' => 'Class 7 Hindi textbook Vasant Part-2 containing poems, classic Hindi stories, essays, and character portraits.',
        'chapters' => [
            ['no' => 1, 'title' => 'हम पंछी उन्मुक्त गगन के (शिवमंगल सिंह सुमन)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ghvs101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ghvs1=1-13'],
            ['no' => 2, 'title' => 'हिमालय की बेटियां (नागार्जुन)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ghvs102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ghvs1=2-13'],
            ['no' => 3, 'title' => 'कठपुतली (भवानीप्रसाद मिश्र)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ghvs103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ghvs1=3-13'],
            ['no' => 4, 'title' => 'मिठाईवाला (भगवतीप्रसाद वाजपेयी)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ghvs104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ghvs1=4-13'],
            ['no' => 5, 'title' => 'पापा खो गए (विजय तेंदुलकर)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ghvs105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ghvs1=5-13'],
            ['no' => 6, 'title' => 'शाम एक किसान (सर्वेश्वर दयाल सक्सेना)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ghvs106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ghvs1=6-13'],
            ['no' => 7, 'title' => 'अपूर्व अनुभव (तेत्सुको कुरोयानागी)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ghvs107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ghvs1=7-13'],
            ['no' => 8, 'title' => 'रहीम के दोहे', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ghvs108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ghvs1=8-13'],
            ['no' => 9, 'title' => 'एक तिनका (अयोध्यासिंह उपाध्याय हरिऔध)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ghvs109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ghvs1=9-13'],
            ['no' => 10, 'title' => 'खानपान की बदलती तस्वीर (प्रयाग शुक्ल)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ghvs110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ghvs1=10-13'],
            ['no' => 11, 'title' => 'नीलकंठ (महादेवी वर्मा)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ghvs111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ghvs1=11-13'],
            ['no' => 12, 'title' => 'भोर और बरखा (मीराबाई)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ghvs112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ghvs1=12-13'],
            ['no' => 13, 'title' => 'वीर कुंवर सिंह', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ghvs113.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ghvs1=13-13'],
        ]
    ],

    // ==========================================
    // CLASS 5
    // ==========================================
    [
        'class' => 'Class 5', 'numeric' => 5, 'sub_slug' => 'hindi',
        'title' => 'NCERT Class 5 Hindi: Rimjhim Part-5 (रिमझिम भाग-5)',
        'title_hi' => 'एनसीईआरटी कक्षा 5 हिंदी (रिमझिम भाग-5)',
        'slug' => 'ncert-class-5-hindi',
        'code' => 'ehhd1',
        'portal' => 'https://ncert.nic.in/textbook.php?ehhd1=0-14',
        'zip' => 'https://ncert.nic.in/textbook/pdf/ehhd1dd.zip',
        'desc' => 'Primary Class 5 Hindi textbook Rimjhim Part-5 with stories, folk tales, rhymes, and creative language activities.',
        'chapters' => [
            ['no' => 1, 'title' => 'राख की रस्सी (तिब्बती लोककथा)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ehhd101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ehhd1=1-14'],
            ['no' => 2, 'title' => 'फसलों के त्योहार (लेख)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ehhd102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ehhd1=2-14'],
            ['no' => 3, 'title' => 'खिलौनेवाला (कविता - सुभद्रा कुमारी चौहान)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ehhd103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ehhd1=3-14'],
            ['no' => 4, 'title' => 'नन्हा फनकार (कहानी)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ehhd104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ehhd1=4-14'],
            ['no' => 5, 'title' => 'जहाँ चाह वहाँ राह (लेख)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ehhd105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ehhd1=5-14'],
            ['no' => 6, 'title' => 'चिट्ठी का सफर (लेख)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ehhd106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ehhd1=6-14'],
            ['no' => 7, 'title' => 'डाकिए की कहानी, कँवरसिंह की जुबानी', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ehhd107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ehhd1=7-14'],
            ['no' => 8, 'title' => 'वे दिन भी क्या दिन थे (आइजक असिमोव)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ehhd108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ehhd1=8-14'],
            ['no' => 9, 'title' => 'एक माँ की बेबसी (कविता - कुँवर नारायण)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ehhd109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ehhd1=9-14'],
            ['no' => 10, 'title' => 'एक दिन की बादशाहत (जिलानी बानो)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ehhd110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ehhd1=10-14'],
            ['no' => 11, 'title' => 'चावल की रोटियाँ (नाटक)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ehhd111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ehhd1=11-14'],
            ['no' => 12, 'title' => 'गुरु और चेला (कविता - सोहनलाल द्विवेदी)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ehhd112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ehhd1=12-14'],
            ['no' => 13, 'title' => 'स्वामी की दादी (आर. के. नारायण)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ehhd113.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ehhd1=13-14'],
            ['no' => 14, 'title' => 'बाघ आया उस रात (नागार्जुन)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ehhd114.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ehhd1=14-14'],
        ]
    ],
    [
        'class' => 'Class 5', 'numeric' => 5, 'sub_slug' => 'english',
        'title' => 'NCERT Class 5 English: Marigold Book 5',
        'title_hi' => 'एनसीईआरटी कक्षा 5 अंग्रेज़ी (मैरीगोल्ड)',
        'slug' => 'ncert-class-5-english',
        'code' => 'ehen1',
        'portal' => 'https://ncert.nic.in/textbook.php?ehen1=0-10',
        'zip' => 'https://ncert.nic.in/textbook/pdf/ehen1dd.zip',
        'desc' => 'Class 5 English textbook Marigold Book 5 featuring joyful literature, poetry, reading comprehension, and grammar.',
        'chapters' => [
            ['no' => 1, 'title' => 'Ice-cream Man & Wonderful Waste!', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ehen101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ehen1=1-10'],
            ['no' => 2, 'title' => 'Teamwork & Flying Together', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ehen102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ehen1=2-10'],
            ['no' => 3, 'title' => 'My Shadow & Robinson Crusoe', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ehen103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ehen1=3-10'],
            ['no' => 4, 'title' => 'Crying & My Elder Brother', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ehen104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ehen1=4-10'],
            ['no' => 5, 'title' => 'The Lazy Frog & Rip Van Winkle', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ehen105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ehen1=5-10'],
            ['no' => 6, 'title' => 'Class Discussion & The Talkative Barber', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ehen106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ehen1=6-10'],
            ['no' => 7, 'title' => 'Topsy-turvy Land & Gulliver\'s Travels', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ehen107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ehen1=7-10'],
            ['no' => 8, 'title' => 'Nobody\'s Friend & The Little Bully', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ehen108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ehen1=8-10'],
            ['no' => 9, 'title' => 'Sing a Song of People & Around the World', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ehen109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ehen1=9-10'],
            ['no' => 10, 'title' => 'Malu Bhalu & Who Will Be Ningthou?', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ehen110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ehen1=10-10'],
        ]
    ],

    // ==========================================
    // CLASS 4
    // ==========================================
    [
        'class' => 'Class 4', 'numeric' => 4, 'sub_slug' => 'hindi',
        'title' => 'NCERT Class 4 Hindi: Rimjhim Part-4 (रिमझिम भाग-4)',
        'title_hi' => 'एनसीईआरटी कक्षा 4 हिंदी (रिमझिम भाग-4)',
        'slug' => 'ncert-class-4-hindi',
        'code' => 'dhhd1',
        'portal' => 'https://ncert.nic.in/textbook.php?dhhd1=0-12',
        'zip' => 'https://ncert.nic.in/textbook/pdf/dhhd1dd.zip',
        'desc' => 'Primary Class 4 Hindi textbook Rimjhim Part-4 featuring poetry, drama, humor, and patriotic stories.',
        'chapters' => [
            ['no' => 1, 'title' => 'मन के भोले-भाले बादल (कल्पनाथ सिंह)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/dhhd101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?dhhd1=1-12'],
            ['no' => 2, 'title' => 'जैसा सवाल वैसा जवाब', 'pdf' => 'https://ncert.nic.in/textbook/pdf/dhhd102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?dhhd1=2-12'],
            ['no' => 3, 'title' => 'किरमिच की गेंद (शान्ता कुमारी स्पष्ट)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/dhhd103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?dhhd1=3-12'],
            ['no' => 4, 'title' => 'पापा जब बच्चे थे (अलेक्सान्द्र रस्किन)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/dhhd104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?dhhd1=4-12'],
            ['no' => 5, 'title' => 'दोस्त की पोशाक', 'pdf' => 'https://ncert.nic.in/textbook/pdf/dhhd105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?dhhd1=5-12'],
            ['no' => 6, 'title' => 'नाव बनाओ नाव बनाओ (हरिकृष्ण दास गुप्त)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/dhhd106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?dhhd1=6-12'],
            ['no' => 7, 'title' => 'दान का हिसाब (सुकुमार राय)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/dhhd107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?dhhd1=7-12'],
            ['no' => 8, 'title' => 'कौन? (सोहनलाल द्विवेदी)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/dhhd108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?dhhd1=8-12'],
            ['no' => 9, 'title' => 'स्वतंत्रता की ओर (सुभद्रा सेन गुप्ता)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/dhhd109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?dhhd1=9-12'],
            ['no' => 10, 'title' => 'थप्प रोटी थप्प दाल (रेखा जैन)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/dhhd110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?dhhd1=10-12'],
            ['no' => 11, 'title' => 'पढ़क्कू की सूझ (रामधारी सिंह दिनकर)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/dhhd111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?dhhd1=11-12'],
            ['no' => 12, 'title' => 'मुफ्त ही मुफ्त (गुजराती लोककथा)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/dhhd112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?dhhd1=12-12'],
        ]
    ],
    [
        'class' => 'Class 4', 'numeric' => 4, 'sub_slug' => 'english',
        'title' => 'NCERT Class 4 English: Marigold Book 4',
        'title_hi' => 'एनसीईआरटी कक्षा 4 अंग्रेज़ी (मैरीगोल्ड)',
        'slug' => 'ncert-class-4-english',
        'code' => 'dhen1',
        'portal' => 'https://ncert.nic.in/textbook.php?dhen1=0-9',
        'zip' => 'https://ncert.nic.in/textbook/pdf/dhen1dd.zip',
        'desc' => 'Class 4 English textbook Marigold Book 4 including delightful stories and poems for foundational English fluency.',
        'chapters' => [
            ['no' => 1, 'title' => 'Wake Up! & Neha\'s Alarm Clock', 'pdf' => 'https://ncert.nic.in/textbook/pdf/dhen101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?dhen1=1-9'],
            ['no' => 2, 'title' => 'Noses & The Little Fir Tree', 'pdf' => 'https://ncert.nic.in/textbook/pdf/dhen102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?dhen1=2-9'],
            ['no' => 3, 'title' => 'Run! & Nasruddin\'s Aim', 'pdf' => 'https://ncert.nic.in/textbook/pdf/dhen103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?dhen1=3-9'],
            ['no' => 4, 'title' => 'Why? & Alice in Wonderland', 'pdf' => 'https://ncert.nic.in/textbook/pdf/dhen104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?dhen1=4-9'],
            ['no' => 5, 'title' => 'Don\'t be Afraid of the Dark & Helen Keller', 'pdf' => 'https://ncert.nic.in/textbook/pdf/dhen105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?dhen1=5-9'],
            ['no' => 6, 'title' => 'The Donkey & I Had a Little Pony', 'pdf' => 'https://ncert.nic.in/textbook/pdf/dhen106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?dhen1=6-9'],
            ['no' => 7, 'title' => 'Hiawatha & The Scholar\'s Mother Tongue', 'pdf' => 'https://ncert.nic.in/textbook/pdf/dhen107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?dhen1=7-9'],
            ['no' => 8, 'title' => 'A Watering Rhyme & The Giving Tree', 'pdf' => 'https://ncert.nic.in/textbook/pdf/dhen108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?dhen1=8-9'],
            ['no' => 9, 'title' => 'Books & Going to Buy a Book', 'pdf' => 'https://ncert.nic.in/textbook/pdf/dhen109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?dhen1=9-9'],
        ]
    ],

    // ==========================================
    // CLASS 3
    // ==========================================
    [
        'class' => 'Class 3', 'numeric' => 3, 'sub_slug' => 'hindi',
        'title' => 'NCERT Class 3 Hindi: Veena (वीणा भाग-3)',
        'title_hi' => 'एनसीईआरटी कक्षा 3 हिंदी (वीणा भाग-3)',
        'slug' => 'ncert-class-3-hindi-veena',
        'code' => 'chhd1',
        'portal' => 'https://ncert.nic.in/textbook.php?chhd1=0-10',
        'zip' => 'https://ncert.nic.in/textbook/pdf/chhd1dd.zip',
        'desc' => 'New Class 3 Hindi textbook Veena under NEP 2020 curriculum, emphasizing Hindi phonetics, rhymes, and joyful stories.',
        'chapters' => [
            ['no' => 1, 'title' => 'सीखो (कविता)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/chhd101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?chhd1=1-10'],
            ['no' => 2, 'title' => 'चींटी और कबूतर (कहानी)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/chhd102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?chhd1=2-10'],
            ['no' => 3, 'title' => 'समझदार किसान', 'pdf' => 'https://ncert.nic.in/textbook/pdf/chhd103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?chhd1=3-10'],
            ['no' => 4, 'title' => 'गिलहरी का घर', 'pdf' => 'https://ncert.nic.in/textbook/pdf/chhd104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?chhd1=4-10'],
            ['no' => 5, 'title' => 'सच्चा मित्र', 'pdf' => 'https://ncert.nic.in/textbook/pdf/chhd105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?chhd1=5-10'],
            ['no' => 6, 'title' => 'हमारा प्यारा तिरंगा', 'pdf' => 'https://ncert.nic.in/textbook/pdf/chhd106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?chhd1=6-10'],
            ['no' => 7, 'title' => 'तितली और कली', 'pdf' => 'https://ncert.nic.in/textbook/pdf/chhd107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?chhd1=7-10'],
            ['no' => 8, 'title' => 'चंदा मामा दूर के', 'pdf' => 'https://ncert.nic.in/textbook/pdf/chhd108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?chhd1=8-10'],
            ['no' => 9, 'title' => 'पेड़ लगाओ - धरती बचाओ', 'pdf' => 'https://ncert.nic.in/textbook/pdf/chhd109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?chhd1=9-10'],
            ['no' => 10, 'title' => 'आओ मिलकर गाएँ', 'pdf' => 'https://ncert.nic.in/textbook/pdf/chhd110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?chhd1=10-10'],
        ]
    ],

    // ==========================================
    // CLASS 2
    // ==========================================
    [
        'class' => 'Class 2', 'numeric' => 2, 'sub_slug' => 'hindi',
        'title' => 'NCERT Class 2 Hindi: Sarangi (सारंगी भाग-2)',
        'title_hi' => 'एनसीईआरटी कक्षा 2 हिंदी (सारंगी भाग-2)',
        'slug' => 'ncert-class-2-hindi-sarangi',
        'code' => 'bhhd1',
        'portal' => 'https://ncert.nic.in/textbook.php?bhhd1=0-12',
        'zip' => 'https://ncert.nic.in/textbook/pdf/bhhd1dd.zip',
        'desc' => 'New Class 2 Hindi textbook Sarangi introduced under NEP 2020 foundation stage curriculum.',
        'chapters' => [
            ['no' => 1, 'title' => 'नीमा की दादी', 'pdf' => 'https://ncert.nic.in/textbook/pdf/bhhd101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?bhhd1=1-12'],
            ['no' => 2, 'title' => 'घर', 'pdf' => 'https://ncert.nic.in/textbook/pdf/bhhd102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?bhhd1=2-12'],
            ['no' => 3, 'title' => 'माला की चाँदी की पायल', 'pdf' => 'https://ncert.nic.in/textbook/pdf/bhhd103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?bhhd1=3-12'],
            ['no' => 4, 'title' => 'गेंद और बल्ला', 'pdf' => 'https://ncert.nic.in/textbook/pdf/bhhd104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?bhhd1=4-12'],
            ['no' => 5, 'title' => 'तितली और कली', 'pdf' => 'https://ncert.nic.in/textbook/pdf/bhhd105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?bhhd1=5-12'],
            ['no' => 6, 'title' => 'बहुत हुआ', 'pdf' => 'https://ncert.nic.in/textbook/pdf/bhhd106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?bhhd1=6-12'],
            ['no' => 7, 'title' => 'मेरी प्यारी किताब', 'pdf' => 'https://ncert.nic.in/textbook/pdf/bhhd107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?bhhd1=7-12'],
            ['no' => 8, 'title' => 'तितली रानी', 'pdf' => 'https://ncert.nic.in/textbook/pdf/bhhd108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?bhhd1=8-12'],
            ['no' => 9, 'title' => 'बुलबुल', 'pdf' => 'https://ncert.nic.in/textbook/pdf/bhhd109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?bhhd1=9-12'],
            ['no' => 10, 'title' => 'मीठी सारंगी', 'pdf' => 'https://ncert.nic.in/textbook/pdf/bhhd110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?bhhd1=10-12'],
            ['no' => 11, 'title' => 'टेसू राजा बीच बाज़ार', 'pdf' => 'https://ncert.nic.in/textbook/pdf/bhhd111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?bhhd1=11-12'],
            ['no' => 12, 'title' => 'बस के नीचे बाघ', 'pdf' => 'https://ncert.nic.in/textbook/pdf/bhhd112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?bhhd1=12-12'],
        ]
    ],

    // ==========================================
    // CLASS 1
    // ==========================================
    [
        'class' => 'Class 1', 'numeric' => 1, 'sub_slug' => 'hindi',
        'title' => 'NCERT Class 1 Hindi: Sarangi (सारंगी भाग-1)',
        'title_hi' => 'एनसीईआरटी कक्षा 1 हिंदी (सारंगी भाग-1)',
        'slug' => 'ncert-class-1-hindi-sarangi',
        'code' => 'ahhd1',
        'portal' => 'https://ncert.nic.in/textbook.php?ahhd1=0-12',
        'zip' => 'https://ncert.nic.in/textbook/pdf/ahhd1dd.zip',
        'desc' => 'New Class 1 Hindi textbook Sarangi under NEP 2020 foundation stage curriculum.',
        'chapters' => [
            ['no' => 1, 'title' => 'मीना का परिवार', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ahhd101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ahhd1=1-12'],
            ['no' => 2, 'title' => 'दादा-दादी', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ahhd102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ahhd1=2-12'],
            ['no' => 3, 'title' => 'रीना का बस्ता', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ahhd103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ahhd1=3-12'],
            ['no' => 4, 'title' => 'रानी भी', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ahhd104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ahhd1=4-12'],
            ['no' => 5, 'title' => 'वाह! मेरे घोड़े', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ahhd105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ahhd1=5-12'],
            ['no' => 6, 'title' => 'तीन साथी', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ahhd106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ahhd1=6-12'],
            ['no' => 7, 'title' => 'वाह, मेरे खिलौने!', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ahhd107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ahhd1=7-12'],
            ['no' => 8, 'title' => 'पतंग', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ahhd108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ahhd1=8-12'],
            ['no' => 9, 'title' => 'रसोईघर', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ahhd109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ahhd1=9-12'],
            ['no' => 10, 'title' => 'चूहे! म्याऊँ सो रही है', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ahhd110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ahhd1=10-12'],
            ['no' => 11, 'title' => 'बंदर और गिलहरी', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ahhd111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ahhd1=11-12'],
            ['no' => 12, 'title' => 'पगड़ी', 'pdf' => 'https://ncert.nic.in/textbook/pdf/ahhd112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?ahhd1=12-12'],
        ]
    ]
];

// Statements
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

$insertedCount = 0;
$updatedCount = 0;
$chaptersProcessed = 0;

foreach ($extraCatalog as $item) {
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

// Clean duplicate book #1 if exists with 0 chapters
$pdo->exec("DELETE FROM books WHERE id = 1 AND total_chapters = 0");

$finalTotal = (int)$pdo->query("SELECT COUNT(*) FROM books WHERE is_active = 1")->fetchColumn();
$finalChaptersTotal = (int)$pdo->query("SELECT COUNT(*) FROM chapters WHERE is_active = 1")->fetchColumn();
echo "Expanded sync complete: {$insertedCount} inserted, {$updatedCount} updated. Total active books: {$finalTotal}. Total active chapters: {$finalChaptersTotal} (Processed {$chaptersProcessed})\n";
