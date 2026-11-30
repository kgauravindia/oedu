<?php
// database/seed_ncert_books.php — Seeder for Official NCERT Textbooks (Classes 1 to 12)
require_once dirname(__DIR__) . '/includes/db.php';

echo "Seeding Comprehensive NCERT Textbooks Catalog...\n";

$books = [
    // ==========================================
    // CLASS 12 (Senior Secondary - Board Exam)
    // ==========================================
    [
        'title' => 'NCERT Class 12 Mathematics Part 1 & 2',
        'title_hi' => 'एनसीईआरटी कक्षा 12 गणित (भाग 1 एवं 2)',
        'slug' => 'ncert-class-12-mathematics',
        'level_id' => 5,
        'subject_id' => 1,
        'class' => 'Class 12',
        'chapters' => 13,
        'lang' => 'bilingual',
        'ncert_code' => 'lemh1',
        'source_url' => 'https://ncert.nic.in/textbook.php?lemh1=0-6',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/lemh1dd.zip',
        'body' => "Official NCERT Class 12 Mathematics textbook covering Relations and Functions, Inverse Trigonometric Functions, Matrices, Determinants, Continuity and Differentiability, Application of Derivatives, Integrals, Differential Equations, Vector Algebra, Three Dimensional Geometry, Linear Programming, and Probability. Essential for CBSE Class 12 Board examinations, JEE Main, JEE Advanced, and CUET-UG entrance tests."
    ],
    [
        'title' => 'NCERT Class 12 Physics Part 1 & 2',
        'title_hi' => 'एनसीईआरटी कक्षा 12 भौतिकी (भाग 1 एवं 2)',
        'slug' => 'ncert-class-12-physics',
        'level_id' => 5,
        'subject_id' => 3,
        'class' => 'Class 12',
        'chapters' => 14,
        'lang' => 'bilingual',
        'ncert_code' => 'leph1',
        'source_url' => 'https://ncert.nic.in/textbook.php?leph1=0-8',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/leph1dd.zip',
        'body' => "Complete NCERT Class 12 Physics textbook covering Electric Charges & Fields, Electrostatic Potential & Capacitance, Current Electricity, Moving Charges & Magnetism, Magnetism & Matter, Electromagnetic Induction, Alternating Current, Electromagnetic Waves, Ray Optics, Wave Optics, Dual Nature of Radiation & Matter, Atoms, Nuclei, and Semiconductor Electronics. Core syllabus book for CBSE Boards, NEET-UG, and JEE Main."
    ],
    [
        'title' => 'NCERT Class 12 Chemistry Part 1 & 2',
        'title_hi' => 'एनसीईआरटी कक्षा 12 रसायन विज्ञान (भाग 1 एवं 2)',
        'slug' => 'ncert-class-12-chemistry',
        'level_id' => 5,
        'subject_id' => 4,
        'class' => 'Class 12',
        'chapters' => 10,
        'lang' => 'bilingual',
        'ncert_code' => 'lech1',
        'source_url' => 'https://ncert.nic.in/textbook.php?lech1=0-5',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/lech1dd.zip',
        'body' => "Official NCERT Class 12 Chemistry textbook covering Solutions, Electrochemistry, Chemical Kinetics, d- and f-Block Elements, Coordination Compounds, Haloalkanes and Haloarenes, Alcohols Phenols and Ethers, Aldehydes Ketones and Carboxylic Acids, Amines, and Biomolecules. Rationalized syllabus edition for CBSE Boards, NEET-UG, and JEE."
    ],
    [
        'title' => 'NCERT Class 12 Biology',
        'title_hi' => 'एनसीईआरटी कक्षा 12 जीव विज्ञान',
        'slug' => 'ncert-class-12-biology',
        'level_id' => 5,
        'subject_id' => 5,
        'class' => 'Class 12',
        'chapters' => 13,
        'lang' => 'bilingual',
        'ncert_code' => 'lebo1',
        'source_url' => 'https://ncert.nic.in/textbook.php?lebo1=0-13',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/lebo1dd.zip',
        'body' => "Official NCERT Class 12 Biology textbook covering Sexual Reproduction in Flowering Plants, Human Reproduction, Reproductive Health, Principles of Inheritance & Variation, Molecular Basis of Inheritance, Evolution, Human Health & Disease, Microbes in Human Welfare, Biotechnology Principles & Processes, Biotechnology Applications, Organisms and Populations, Ecosystem, and Biodiversity & Conservation. High-yield resource for NEET-UG."
    ],
    [
        'title' => 'NCERT Class 12 English: Flamingo & Vistas',
        'title_hi' => 'एनसीईआरटी कक्षा 12 अंग्रेजी (फ्लेमिंगो एवं विस्टास)',
        'slug' => 'ncert-class-12-english',
        'level_id' => 5,
        'subject_id' => 7,
        'class' => 'Class 12',
        'chapters' => 16,
        'lang' => 'en',
        'ncert_code' => 'lefl1',
        'source_url' => 'https://ncert.nic.in/textbook.php?lefl1=0-8',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/lefl1dd.zip',
        'body' => "Complete NCERT Class 12 English Core textbooks comprising prose and poetry selections from Flamingo (The Last Lesson, Lost Spring, Deep Water, The Rattrap, Indigo, Poets and Pancakes, The Interview, Going Places, My Mother at Sixty-six, Keeping Quiet, A Thing of Beauty, A Roadside Stand, Aunt Jennifer's Tigers) and supplementary reader Vistas (The Third Level, The Tiger King, Journey to the end of the Earth, The Enemy, On the Face of It, Memories of Childhood)."
    ],
    [
        'title' => 'NCERT Class 12 Economics: Macroeconomics & Microeconomics',
        'title_hi' => 'एनसीईआरटी कक्षा 12 अर्थशास्त्र (समष्टि एवं व्यष्टि अर्थशास्त्र)',
        'slug' => 'ncert-class-12-economics',
        'level_id' => 5,
        'subject_id' => 10,
        'class' => 'Class 12',
        'chapters' => 12,
        'lang' => 'bilingual',
        'ncert_code' => 'leec1',
        'source_url' => 'https://ncert.nic.in/textbook.php?leec1=0-6',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/leec1dd.zip',
        'body' => "NCERT Class 12 Economics covering Introductory Macroeconomics (National Income Accounting, Money and Banking, Determination of Income & Employment, Government Budget, Open Economy Macroeconomics) and Introductory Microeconomics (Theory of Consumer Behaviour, Production and Costs, Perfect Competition, Market Equilibrium). Essential for CBSE Commerce and Humanities students."
    ],
    [
        'title' => 'NCERT Class 12 Business Studies Part 1 & 2',
        'title_hi' => 'एनसीईआरटी कक्षा 12 व्यवसाय अध्ययन',
        'slug' => 'ncert-class-12-business-studies',
        'level_id' => 5,
        'subject_id' => 15,
        'class' => 'Class 12',
        'chapters' => 12,
        'lang' => 'bilingual',
        'ncert_code' => 'lebs1',
        'source_url' => 'https://ncert.nic.in/textbook.php?lebs1=0-8',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/lebs1dd.zip',
        'body' => "Official NCERT Class 12 Business Studies textbook covering Principles and Functions of Management (Nature of Management, Principles, Business Environment, Planning, Organising, Staffing, Directing, Controlling) and Business Finance and Marketing (Financial Management, Financial Markets, Marketing, Consumer Protection)."
    ],
    [
        'title' => 'NCERT Class 12 Accountancy Part 1 & 2',
        'title_hi' => 'एनसीईआरटी कक्षा 12 लेखाशास्त्र',
        'slug' => 'ncert-class-12-accountancy',
        'level_id' => 5,
        'subject_id' => 16,
        'class' => 'Class 12',
        'chapters' => 11,
        'lang' => 'bilingual',
        'ncert_code' => 'leac1',
        'source_url' => 'https://ncert.nic.in/textbook.php?leac1=0-5',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/leac1dd.zip',
        'body' => "Official NCERT Class 12 Accountancy textbook covering Accounting for Partnership Firms, Admission and Retirement of a Partner, Dissolution of Partnership Firm, Accounting for Share Capital and Debentures, Financial Statements Analysis, and Cash Flow Statements."
    ],
    [
        'title' => 'NCERT Class 12 History: Themes in Indian History Part 1, 2 & 3',
        'title_hi' => 'एनसीईआरटी कक्षा 12 इतिहास: भारतीय इतिहास के कुछ विषय',
        'slug' => 'ncert-class-12-history',
        'level_id' => 5,
        'subject_id' => 11,
        'class' => 'Class 12',
        'chapters' => 12,
        'lang' => 'bilingual',
        'ncert_code' => 'lehs1',
        'source_url' => 'https://ncert.nic.in/textbook.php?lehs1=0-4',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/lehs1dd.zip',
        'body' => "Official NCERT Class 12 History textbook covering Harappan Civilization, Early States and Economies, Kinship Caste and Class, Thinkers Beliefs and Buildings, Agrarian Society and Mughal Empire, Vijayanagara Empire, Bhakti-Sufi Traditions, Colonialism and the Countryside, Rebels and the Raj (1857 Revolt), Mahatma Gandhi and Nationalist Movement, and Framing of the Indian Constitution."
    ],
    [
        'title' => 'NCERT Class 12 Political Science: Contemporary World & Indian Politics',
        'title_hi' => 'एनसीईआरटी कक्षा 12 राजनीति विज्ञान: समकालीन विश्व एवं स्वतंत्र भारत में राजनीति',
        'slug' => 'ncert-class-12-political-science',
        'level_id' => 5,
        'subject_id' => 13,
        'class' => 'Class 12',
        'chapters' => 16,
        'lang' => 'bilingual',
        'ncert_code' => 'leps1',
        'source_url' => 'https://ncert.nic.in/textbook.php?leps1=0-7',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/leps1dd.zip',
        'body' => "Comprehensive NCERT Class 12 Political Science textbook covering The End of Bipolarity, Contemporary Centres of Power, Contemporary South Asia, International Organisations, Security in Contemporary World, Environment and Natural Resources, Globalisation, Challenges of Nation Building, Era of One-Party Dominance, Politics of Planned Development, India's External Relations, Democratic Resurgence, and Recent Developments in Indian Politics."
    ],
    [
        'title' => 'NCERT Class 12 Computer Science (Python)',
        'title_hi' => 'एनसीईआरटी कक्षा 12 कंप्यूटर विज्ञान (पायथन)',
        'slug' => 'ncert-class-12-computer-science',
        'level_id' => 5,
        'subject_id' => 9,
        'class' => 'Class 12',
        'chapters' => 13,
        'lang' => 'en',
        'ncert_code' => 'lecs1',
        'source_url' => 'https://ncert.nic.in/textbook.php?lecs1=0-13',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/lecs1dd.zip',
        'body' => "Official NCERT Class 12 Computer Science textbook based on Python 3 and MySQL. Covers Python Functions, Exception Handling, File Handling (Text, Binary, CSV), Data Structures (Stack), Computer Networks, Database Concepts, SQL Queries, and Cyber Safety & Ethics."
    ],

    // ==========================================
    // CLASS 11 (Senior Secondary)
    // ==========================================
    [
        'title' => 'NCERT Class 11 Mathematics',
        'title_hi' => 'एनसीईआरटी कक्षा 11 गणित',
        'slug' => 'ncert-class-11-mathematics',
        'level_id' => 5,
        'subject_id' => 1,
        'class' => 'Class 11',
        'chapters' => 14,
        'lang' => 'bilingual',
        'ncert_code' => 'kemh1',
        'source_url' => 'https://ncert.nic.in/textbook.php?kemh1=0-14',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/kemh1dd.zip',
        'body' => "Official NCERT Class 11 Mathematics textbook covering Sets, Relations & Functions, Trigonometric Functions, Complex Numbers and Quadratic Equations, Linear Inequalities, Permutations & Combinations, Binomial Theorem, Sequences and Series, Straight Lines, Conic Sections, Introduction to Three-Dimensional Geometry, Limits & Derivatives, Statistics, and Probability."
    ],
    [
        'title' => 'NCERT Class 11 Physics Part 1 & 2',
        'title_hi' => 'एनसीईआरटी कक्षा 11 भौतिकी (भाग 1 एवं 2)',
        'slug' => 'ncert-class-11-physics',
        'level_id' => 5,
        'subject_id' => 3,
        'class' => 'Class 11',
        'chapters' => 14,
        'lang' => 'bilingual',
        'ncert_code' => 'keph1',
        'source_url' => 'https://ncert.nic.in/textbook.php?keph1=0-7',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/keph1dd.zip',
        'body' => "Official NCERT Class 11 Physics textbook covering Units and Measurements, Motion in a Straight Line, Motion in a Plane, Laws of Motion, Work Energy and Power, System of Particles & Rotational Motion, Gravitation, Mechanical Properties of Solids, Mechanical Properties of Fluids, Thermal Properties of Matter, Thermodynamics, Kinetic Theory, Oscillations, and Waves."
    ],
    [
        'title' => 'NCERT Class 11 Chemistry Part 1 & 2',
        'title_hi' => 'एनसीईआरटी कक्षा 11 रसायन विज्ञान (भाग 1 एवं 2)',
        'slug' => 'ncert-class-11-chemistry',
        'level_id' => 5,
        'subject_id' => 4,
        'class' => 'Class 11',
        'chapters' => 9,
        'lang' => 'bilingual',
        'ncert_code' => 'kech1',
        'source_url' => 'https://ncert.nic.in/textbook.php?kech1=0-5',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/kech1dd.zip',
        'body' => "Official NCERT Class 11 Chemistry textbook covering Some Basic Concepts of Chemistry, Structure of Atom, Classification of Elements and Periodicity in Properties, Chemical Bonding and Molecular Structure, Chemical Thermodynamics, Equilibrium, Redox Reactions, Organic Chemistry Some Basic Principles & Techniques, and Hydrocarbons."
    ],
    [
        'title' => 'NCERT Class 11 Biology',
        'title_hi' => 'एनसीईआरटी कक्षा 11 जीव विज्ञान',
        'slug' => 'ncert-class-11-biology',
        'level_id' => 5,
        'subject_id' => 5,
        'class' => 'Class 11',
        'chapters' => 19,
        'lang' => 'bilingual',
        'ncert_code' => 'kebo1',
        'source_url' => 'https://ncert.nic.in/textbook.php?kebo1=0-19',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/kebo1dd.zip',
        'body' => "Official NCERT Class 11 Biology textbook covering The Living World, Biological Classification, Plant Kingdom, Animal Kingdom, Morphology of Flowering Plants, Anatomy of Flowering Plants, Structural Organisation in Animals, Cell The Unit of Life, Biomolecules, Cell Cycle and Cell Division, Photosynthesis in Higher Plants, Respiration in Plants, Plant Growth and Development, Breathing and Exchange of Gases, Body Fluids and Circulation, Excretory Products, Locomotion and Movement, Neural Control and Coordination, and Chemical Coordination and Integration."
    ],
    [
        'title' => 'NCERT Class 11 English: Hornbill & Snapshots',
        'title_hi' => 'एनसीईआरटी कक्षा 11 अंग्रेजी (हॉर्नबिल एवं स्नैपशॉट्स)',
        'slug' => 'ncert-class-11-english',
        'level_id' => 5,
        'subject_id' => 7,
        'class' => 'Class 11',
        'chapters' => 14,
        'lang' => 'en',
        'ncert_code' => 'kehb1',
        'source_url' => 'https://ncert.nic.in/textbook.php?kehb1=0-8',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/kehb1dd.zip',
        'body' => "Complete NCERT Class 11 English Core textbook Hornbill (The Portrait of a Lady, We're Not Afraid to Die, Discovering Tut, The Laburnum Top, The Voice of the Rain, Childhood, The Adventure, Silk Road, Father to Son) and supplementary reader Snapshots (The Summer of the Beautiful White Horse, The Address, Mother's Day, Birth, The Tale of Melon City)."
    ],

    // ==========================================
    // CLASS 10 (Secondary - Board Exam)
    // ==========================================
    [
        'title' => 'NCERT Class 10 Mathematics',
        'title_hi' => 'एनसीईआरटी कक्षा 10 गणित',
        'slug' => 'ncert-class-10-mathematics',
        'level_id' => 4,
        'subject_id' => 1,
        'class' => 'Class 10',
        'chapters' => 14,
        'lang' => 'bilingual',
        'ncert_code' => 'jemh1',
        'source_url' => 'https://ncert.nic.in/textbook.php?jemh1=0-14',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/jemh1dd.zip',
        'body' => "Official NCERT Class 10 Mathematics textbook covering Real Numbers, Polynomials, Pair of Linear Equations in Two Variables, Quadratic Equations, Arithmetic Progressions, Triangles, Coordinate Geometry, Introduction to Trigonometry, Some Applications of Trigonometry, Circles, Areas Related to Circles, Surface Areas and Volumes, Statistics, and Probability. Essential for CBSE Class 10 Board exam preparation."
    ],
    [
        'title' => 'NCERT Class 10 Science',
        'title_hi' => 'एनसीईआरटी कक्षा 10 विज्ञान',
        'slug' => 'ncert-class-10-science',
        'level_id' => 4,
        'subject_id' => 2,
        'class' => 'Class 10',
        'chapters' => 13,
        'lang' => 'bilingual',
        'ncert_code' => 'jesc1',
        'source_url' => 'https://ncert.nic.in/textbook.php?jesc1=0-13',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/jesc1dd.zip',
        'body' => "Official NCERT Class 10 Science textbook covering Chemical Reactions and Equations, Acids Bases and Salts, Metals and Non-Metals, Carbon and Its Compounds, Life Processes, Control and Coordination, How Do Organisms Reproduce?, Heredity, Light Reflection and Refraction, The Human Eye and the Colourful World, Electricity, Magnetic Effects of Electric Current, and Our Environment."
    ],
    [
        'title' => 'NCERT Class 10 Social Science (History, Geography, Civics, Economics)',
        'title_hi' => 'एनसीईआरटी कक्षा 10 सामाजिक विज्ञान (इतिहास, भूगोल, नागरिक शास्त्र, अर्थशास्त्र)',
        'slug' => 'ncert-class-10-social-science',
        'level_id' => 4,
        'subject_id' => 6,
        'class' => 'Class 10',
        'chapters' => 20,
        'lang' => 'bilingual',
        'ncert_code' => 'jess1',
        'source_url' => 'https://ncert.nic.in/textbook.php?jess1=0-5',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/jess1dd.zip',
        'body' => "Official NCERT Class 10 Social Science 4-book set: India and the Contemporary World-II (History: Rise of Nationalism in Europe, Nationalism in India, Making of a Global World, Age of Industrialisation, Print Culture), Contemporary India-II (Geography: Resources, Forests, Water, Agriculture, Minerals, Manufacturing, Lifelines), Democratic Politics-II (Power Sharing, Federalism, Gender Religion & Caste, Political Parties, Outcomes of Democracy), and Understanding Economic Development."
    ],
    [
        'title' => 'NCERT Class 10 English: First Flight & Footprints Without Feet',
        'title_hi' => 'एनसीईआरटी कक्षा 10 अंग्रेजी (फर्स्ट फ्लाइट एवं फुटप्रिंट्स विदाउट फीट)',
        'slug' => 'ncert-class-10-english',
        'level_id' => 4,
        'subject_id' => 7,
        'class' => 'Class 10',
        'chapters' => 19,
        'lang' => 'en',
        'ncert_code' => 'jeff1',
        'source_url' => 'https://ncert.nic.in/textbook.php?jeff1=0-9',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/jeff1dd.zip',
        'body' => "Complete NCERT Class 10 English literature textbooks: First Flight (A Letter to God, Nelson Mandela: Long Walk to Freedom, Two Stories about Flying, From the Diary of Anne Frank, Glimpses of India, Mijbil the Otter, Madam Rides the Bus, The Sermon at Benares, The Proposal, Dust of Snow, Fire and Ice, A Tiger in the Zoo, How to Tell Wild Animals, The Ball Poem, Amanda, The Trees, Fog, The Tale of Custard the Dragon, For Anne Gregory) and Footprints Without Feet."
    ],
    [
        'title' => 'NCERT Class 10 Hindi: Kshitij Part-2 & Kritika Part-2',
        'title_hi' => 'एनसीईआरटी कक्षा 10 हिन्दी: क्षितिज भाग-2 एवं कृतिका भाग-2',
        'slug' => 'ncert-class-10-hindi',
        'level_id' => 4,
        'subject_id' => 8,
        'class' => 'Class 10',
        'chapters' => 16,
        'lang' => 'hi',
        'ncert_code' => 'jhks1',
        'source_url' => 'https://ncert.nic.in/textbook.php?jhks1=0-14',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/jhks1dd.zip',
        'body' => "Official NCERT Class 10 Hindi Course A textbooks: Kshitij Part-2 (सूरदास के पद, तुलसीदास: राम-लक्ष्मण-परशुराम संवाद, जयशंकर प्रसाद: आत्मकथ्य, सूर्यकांत त्रिपाठी निराला: उत्साह व अट नहीं रही है, नागार्जुन: यह दंतुरित मुस्कान व फसल, मंगलेश डबराल: संगतकार, स्वयं प्रकाश: नेताजी का चश्मा, रामवृक्ष बेनीपुरी: बालगोबिन भगत, यशपाल: लखनवी अंदाज़, सर्वेश्वर दयाल सक्सेना: मानवीय करुणा की दिव्य चमक, मन्नू भंडारी: एक कहानी यह भी) एवं कृतिका भाग-2 पूरक पाठ्यपुस्तक।"
    ],

    // ==========================================
    // CLASS 9 (Secondary)
    // ==========================================
    [
        'title' => 'NCERT Class 9 Mathematics',
        'title_hi' => 'एनसीईआरटी कक्षा 9 गणित',
        'slug' => 'ncert-class-9-mathematics',
        'level_id' => 4,
        'subject_id' => 1,
        'class' => 'Class 9',
        'chapters' => 12,
        'lang' => 'bilingual',
        'ncert_code' => 'iemh1',
        'source_url' => 'https://ncert.nic.in/textbook.php?iemh1=0-12',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/iemh1dd.zip',
        'body' => "Official NCERT Class 9 Mathematics textbook covering Number Systems, Polynomials, Coordinate Geometry, Linear Equations in Two Variables, Introduction to Euclid's Geometry, Lines and Angles, Triangles, Quadrilaterals, Circles, Heron's Formula, Surface Areas and Volumes, and Statistics. Rationalized NEP 2020 edition."
    ],
    [
        'title' => 'NCERT Class 9 Science',
        'title_hi' => 'एनसीईआरटी कक्षा 9 विज्ञान',
        'slug' => 'ncert-class-9-science',
        'level_id' => 4,
        'subject_id' => 2,
        'class' => 'Class 9',
        'chapters' => 12,
        'lang' => 'bilingual',
        'ncert_code' => 'iesc1',
        'source_url' => 'https://ncert.nic.in/textbook.php?iesc1=0-12',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/iesc1dd.zip',
        'body' => "Official NCERT Class 9 Science textbook covering Matter in Our Surroundings, Is Matter Around Us Pure?, Atoms and Molecules, Structure of the Atom, The Fundamental Unit of Life (Cell), Tissues, Motion, Force and Laws of Motion, Gravitation, Work and Energy, Sound, and Improvement in Food Resources."
    ],
    [
        'title' => 'NCERT Class 9 Social Science (History, Geography, Civics, Economics)',
        'title_hi' => 'एनसीईआरटी कक्षा 9 सामाजिक विज्ञान',
        'slug' => 'ncert-class-9-social-science',
        'level_id' => 4,
        'subject_id' => 6,
        'class' => 'Class 9',
        'chapters' => 18,
        'lang' => 'bilingual',
        'ncert_code' => 'iess1',
        'source_url' => 'https://ncert.nic.in/textbook.php?iess1=0-5',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/iess1dd.zip',
        'body' => "Official NCERT Class 9 Social Science 4-book set covering The French Revolution, Socialism in Europe and the Russian Revolution, Nazism and the Rise of Hitler, India: Size and Location, Physical Features of India, Drainage, Climate, Natural Vegetation & Wildlife, Population, What is Democracy? Why Democracy?, Constitutional Design, Electoral Politics, Working of Institutions, Democratic Rights, and The Story of Village Palampur & Poverty as a Challenge."
    ],
    [
        'title' => 'NCERT Class 9 English: Beehive & Moments',
        'title_hi' => 'एनसीईआरटी कक्षा 9 अंग्रेजी (बीहाइव एवं मोमेंट्स)',
        'slug' => 'ncert-class-9-english',
        'level_id' => 4,
        'subject_id' => 7,
        'class' => 'Class 9',
        'chapters' => 19,
        'lang' => 'en',
        'ncert_code' => 'iebe1',
        'source_url' => 'https://ncert.nic.in/textbook.php?iebe1=0-9',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/iebe1dd.zip',
        'body' => "Official NCERT Class 9 English textbooks: Beehive textbook (The Fun They Had, The Sound of Music, The Little Girl, A Truly Beautiful Mind, The Snake and the Mirror, My Childhood, Reach for the Top, Kathmandu, If I Were You, and classic poems) and Moments supplementary reader (The Lost Child, The Adventures of Toto, Iswaran the Storyteller, In the Kingdom of Fools, The Happy Prince, The Last Leaf, A House is Not a Home, The Beggar)."
    ],

    // ==========================================
    // CLASS 8 (Middle Stage)
    // ==========================================
    [
        'title' => 'NCERT Class 8 Mathematics',
        'title_hi' => 'एनसीईआरटी कक्षा 8 गणित',
        'slug' => 'ncert-class-8-mathematics',
        'level_id' => 3,
        'subject_id' => 1,
        'class' => 'Class 8',
        'chapters' => 13,
        'lang' => 'bilingual',
        'ncert_code' => 'hemh1',
        'source_url' => 'https://ncert.nic.in/textbook.php?hemh1=0-13',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/hemh1dd.zip',
        'body' => "Official NCERT Class 8 Mathematics textbook covering Rational Numbers, Linear Equations in One Variable, Understanding Quadrilaterals, Data Handling, Square and Square Roots, Cube and Cube Roots, Comparing Quantities, Algebraic Expressions and Identities, Mensuration, Exponents and Powers, Direct and Inverse Proportions, Factorisation, and Introduction to Graphs."
    ],
    [
        'title' => 'NCERT Class 8 Science',
        'title_hi' => 'एनसीईआरटी कक्षा 8 विज्ञान',
        'slug' => 'ncert-class-8-science-official',
        'level_id' => 3,
        'subject_id' => 2,
        'class' => 'Class 8',
        'chapters' => 13,
        'lang' => 'bilingual',
        'ncert_code' => 'hesc1',
        'source_url' => 'https://ncert.nic.in/textbook.php?hesc1=0-13',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/hesc1dd.zip',
        'body' => "Official NCERT Class 8 Science textbook covering Crop Production and Management, Microorganisms: Friend and Foe, Coal and Petroleum, Combustion and Flame, Conservation of Plants and Animals, Reproduction in Animals, Reaching the Age of Adolescence, Force and Pressure, Friction, Sound, Chemical Effects of Electric Current, Some Natural Phenomena, and Light."
    ],
    [
        'title' => 'NCERT Class 8 Social Science: History, Geography, Civics',
        'title_hi' => 'एनसीईआरटी कक्षा 8 सामाजिक विज्ञान',
        'slug' => 'ncert-class-8-social-science',
        'level_id' => 3,
        'subject_id' => 6,
        'class' => 'Class 8',
        'chapters' => 18,
        'lang' => 'bilingual',
        'ncert_code' => 'hess1',
        'source_url' => 'https://ncert.nic.in/textbook.php?hess1=0-8',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/hess1dd.zip',
        'body' => "Official NCERT Class 8 Social Science covering Our Pasts-III (History: From Trade to Territory, Ruling the Countryside, Tribals Dikus & Golden Age, When People Rebel 1857, Civilising the Native, Women Caste and Reform, The Making of the National Movement 1870s-1947), Resource and Development (Geography: Resources, Land Soil Water, Agriculture, Industries, Human Resources), and Social and Political Life-III (The Indian Constitution, Understanding Secularism, Parliament, Judiciary, Confronting Marginalisation, Public Facilities, Law and Social Justice)."
    ],
    [
        'title' => 'NCERT Class 8 English: Honeydew & It So Happened',
        'title_hi' => 'एनसीईआरटी कक्षा 8 अंग्रेजी (हनीड्यू एवं इट सो हैपन्ड)',
        'slug' => 'ncert-class-8-english',
        'level_id' => 3,
        'subject_id' => 7,
        'class' => 'Class 8',
        'chapters' => 16,
        'lang' => 'en',
        'ncert_code' => 'hehd1',
        'source_url' => 'https://ncert.nic.in/textbook.php?hehd1=0-8',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/hehd1dd.zip',
        'body' => "Complete NCERT Class 8 English textbook Honeydew (The Best Christmas Present in the World, The Tsunami, Glimpses of the Past, Bepin Choudhury's Lapse of Memory, The Summit Within, This is Jody's Fawn, A Visit to Cambridge, A Short Monsoon Diary, On the Grasshopper and Cricket) and supplementary reader It So Happened."
    ],

    // ==========================================
    // CLASS 7 (Middle Stage)
    // ==========================================
    [
        'title' => 'NCERT Class 7 Mathematics',
        'title_hi' => 'एनसीईआरटी कक्षा 7 गणित',
        'slug' => 'ncert-class-7-mathematics',
        'level_id' => 3,
        'subject_id' => 1,
        'class' => 'Class 7',
        'chapters' => 13,
        'lang' => 'bilingual',
        'ncert_code' => 'gemh1',
        'source_url' => 'https://ncert.nic.in/textbook.php?gemh1=0-13',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/gemh1dd.zip',
        'body' => "Official NCERT Class 7 Mathematics textbook covering Integers, Fractions and Decimals, Data Handling, Simple Equations, Lines and Angles, The Triangle and Its Properties, Comparing Quantities, Rational Numbers, Perimeter and Area, Algebraic Expressions, Exponents and Powers, Symmetry, and Visualising Solid Shapes."
    ],
    [
        'title' => 'NCERT Class 7 Science',
        'title_hi' => 'एनसीईआरटी कक्षा 7 विज्ञान',
        'slug' => 'ncert-class-7-science',
        'level_id' => 3,
        'subject_id' => 2,
        'class' => 'Class 7',
        'chapters' => 13,
        'lang' => 'bilingual',
        'ncert_code' => 'gesc1',
        'source_url' => 'https://ncert.nic.in/textbook.php?gesc1=0-13',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/gesc1dd.zip',
        'body' => "Official NCERT Class 7 Science textbook covering Nutrition in Plants, Nutrition in Animals, Heat, Acids Bases and Salts, Physical and Chemical Changes, Respiration in Organisms, Transportation in Animals and Plants, Reproduction in Plants, Motion and Time, Electric Current and Its Effects, Light, Forests: Our Lifeline, and Wastewater Story."
    ],

    // ==========================================
    // CLASS 6 (NEP 2020 New Editions)
    // ==========================================
    [
        'title' => 'NCERT Class 6 Mathematics: Ganita Prakash',
        'title_hi' => 'एनसीईआरटी कक्षा 6 गणित: गणित प्रकाश (नई राष्ट्रीय शिक्षा नीति)',
        'slug' => 'ncert-class-6-mathematics-ganita-prakash',
        'level_id' => 3,
        'subject_id' => 1,
        'class' => 'Class 6',
        'chapters' => 10,
        'lang' => 'bilingual',
        'ncert_code' => 'femh1',
        'source_url' => 'https://ncert.nic.in/textbook.php?femh1=0-10',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/femh1dd.zip',
        'body' => "Latest NEP 2020 edition NCERT Class 6 Mathematics textbook 'Ganita Prakash' covering Patterns in Mathematics, Visualising 3D Shapes, Number Play, Fractions, Prime and Composite Numbers, Measuring Angles, Symmetry, Operations with Decimals, Perimeter and Area, and Data Handling."
    ],
    [
        'title' => 'NCERT Class 6 Science: Curiosity',
        'title_hi' => 'एनसीईआरटी कक्षा 6 विज्ञान: जिज्ञासा (नई राष्ट्रीय शिक्षा नीति)',
        'slug' => 'ncert-class-6-science-curiosity',
        'level_id' => 3,
        'subject_id' => 2,
        'class' => 'Class 6',
        'chapters' => 12,
        'lang' => 'bilingual',
        'ncert_code' => 'fesc1',
        'source_url' => 'https://ncert.nic.in/textbook.php?fesc1=0-12',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/fesc1dd.zip',
        'body' => "Brand new NEP 2020 edition NCERT Class 6 Science textbook 'Curiosity / जिज्ञासा' covering The Wonderful World of Science, Diversity in the Living World, Mindful Eating, Exploring Magnets, Measurement and Motion, Materials Around Us, Temperature and Its Measurement, Water in Our Lives, Methods of Separation, and Living Creatures: Exploring their Characteristics."
    ],
    [
        'title' => 'NCERT Class 6 Social Science: Exploring Society (India and Beyond)',
        'title_hi' => 'एनसीईआरटी कक्षा 6 सामाजिक विज्ञान: समाज का अन्वेषण (भारत और उससे परे)',
        'slug' => 'ncert-class-6-social-science-exploring-society',
        'level_id' => 3,
        'subject_id' => 6,
        'class' => 'Class 6',
        'chapters' => 14,
        'lang' => 'bilingual',
        'ncert_code' => 'fess1',
        'source_url' => 'https://ncert.nic.in/textbook.php?fess1=0-14',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/fess1dd.zip',
        'body' => "Official NEP 2020 syllabus NCERT Class 6 Social Science textbook 'Exploring Society: India and Beyond' integrating Geography, History, Civics, and Indigenous Indian heritage in an interconnected multi-disciplinary format."
    ],
    [
        'title' => 'NCERT Class 6 English: Poorvi',
        'title_hi' => 'एनसीईआरटी कक्षा 6 अंग्रेजी: पूर्वी (नई शिक्षा नीति)',
        'slug' => 'ncert-class-6-english-poorvi',
        'level_id' => 3,
        'subject_id' => 7,
        'class' => 'Class 6',
        'chapters' => 10,
        'lang' => 'en',
        'ncert_code' => 'feen1',
        'source_url' => 'https://ncert.nic.in/textbook.php?feen1=0-10',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/feen1dd.zip',
        'body' => "New NEP 2020 NCERT Class 6 English textbook 'Poorvi' featuring engaging modern literature, poetry, folklore, communication skills, and creative grammar activities."
    ],

    // ==========================================
    // CLASSES 1 to 5 (Primary / Preparatory)
    // ==========================================
    [
        'title' => 'NCERT Class 5 Math-Magic & Looking Around (EVS)',
        'title_hi' => 'एनसीईआरटी कक्षा 5 गणित का जादू एवं आसपास (पर्यावरण अध्ययन)',
        'slug' => 'ncert-class-5-math-evs',
        'level_id' => 2,
        'subject_id' => 1,
        'class' => 'Class 5',
        'chapters' => 22,
        'lang' => 'bilingual',
        'ncert_code' => 'eemh1',
        'source_url' => 'https://ncert.nic.in/textbook.php?eemh1=0-14',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/eemh1dd.zip',
        'body' => "Official NCERT Class 5 textbooks Math-Magic (गणित का जादू) covering The Fish Tale, Shapes and Angles, How Many Squares?, Parts and Wholes, Does it Look the Same?, Be My Multiple, Can You See the Pattern?, Boxes and Sketches, Tenths and Hundredths, Area and its Boundary, and Looking Around / आसपास (Environmental Studies)."
    ],
    [
        'title' => 'NCERT Class 4 Math-Magic & Looking Around (EVS)',
        'title_hi' => 'एनसीईआरटी कक्षा 4 गणित का जादू एवं आसपास',
        'slug' => 'ncert-class-4-math-evs',
        'level_id' => 2,
        'subject_id' => 1,
        'class' => 'Class 4',
        'chapters' => 20,
        'lang' => 'bilingual',
        'ncert_code' => 'demh1',
        'source_url' => 'https://ncert.nic.in/textbook.php?demh1=0-14',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/demh1dd.zip',
        'body' => "Official NCERT Class 4 textbooks Math-Magic covering Building with Bricks, Long and Short, A Trip to Bhopal, Tick-Tick-Tick, The Way The World Looks, The Junk Seller, Jugs and Mugs, Carts and Wheels, Halves and Quarters, Play with Patterns, Tables and Shares, and Looking Around EVS."
    ],
    [
        'title' => 'NCERT Class 3 Joyful Mathematics & Our Wondrous World',
        'title_hi' => 'एनसीईआरटी कक्षा 3 आनंदमय गणित एवं हमारा अद्भुत संसार (पर्यावरण अध्ययन)',
        'slug' => 'ncert-class-3-joyful-mathematics-evs',
        'level_id' => 2,
        'subject_id' => 1,
        'class' => 'Class 3',
        'chapters' => 14,
        'lang' => 'bilingual',
        'ncert_code' => 'cemh1',
        'source_url' => 'https://ncert.nic.in/textbook.php?cemh1=0-14',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/cemh1dd.zip',
        'body' => "New NEP 2020 NCERT Class 3 textbooks 'Joyful Mathematics / आनंदमय गणित' and 'Our Wondrous World (हमारा अद्भुत संसार - EVS)' designed with playful storytelling, indigenous games, foundational numeracy, and environmental awareness."
    ],
    [
        'title' => 'NCERT Class 2 Joyful Mathematics, Mridang & Sarangi',
        'title_hi' => 'एनसीईआरटी कक्षा 2 आनंदमय गणित, मृदंग एवं सारंगी (एनईपी 2020)',
        'slug' => 'ncert-class-2-textbooks',
        'level_id' => 2,
        'subject_id' => 1,
        'class' => 'Class 2',
        'chapters' => 12,
        'lang' => 'bilingual',
        'ncert_code' => 'bemh1',
        'source_url' => 'https://ncert.nic.in/textbook.php?bemh1=0-11',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/bemh1dd.zip',
        'body' => "Complete NEP 2020 Class 2 NCERT set comprising Joyful Mathematics (A Day at the Beach, Shapes Around Us, Fun with Numbers), Mridang English, and Sarangi Hindi textbook for foundational literacy."
    ],
    [
        'title' => 'NCERT Class 1 Joyful Mathematics, Mridang & Sarangi',
        'title_hi' => 'एनसीईआरटी कक्षा 1 आनंदमय गणित, मृदंग एवं सारंगी (एनईपी 2020)',
        'slug' => 'ncert-class-1-textbooks',
        'level_id' => 2,
        'subject_id' => 1,
        'class' => 'Class 1',
        'chapters' => 13,
        'lang' => 'bilingual',
        'ncert_code' => 'aemh1',
        'source_url' => 'https://ncert.nic.in/textbook.php?aemh1=0-13',
        'download_url' => 'https://ncert.nic.in/textbook/pdf/aemh1dd.zip',
        'body' => "Official NEP 2020 foundational stage Class 1 NCERT set comprising Joyful Mathematics (Finding the Furry Cat, What is Long? What is Round?, Mango Treat, Making Numbers 1 to 9), Mridang English, and Sarangi Hindi."
    ]
];

$inserted = 0;
$updated = 0;

$stmtChk = $pdo->prepare("SELECT id FROM learning_resource WHERE slug = ?");
$stmtIns = $pdo->prepare("
    INSERT INTO learning_resource (
        title, title_hi, slug, resource_type, education_level_id, board_id, subject_id,
        class_number, chapter_number, chapter_title, language, official_source_url,
        download_url, content_body, is_official, is_free, views_count, downloads_count,
        created_at, updated_at
    ) VALUES (
        ?, ?, ?, 'ncert_book', ?, 1, ?,
        ?, ?, 'Complete Textbook', ?, ?,
        ?, ?, 1, 1, ?, ?,
        NOW(), NOW()
    )
");

$stmtUpd = $pdo->prepare("
    UPDATE learning_resource SET
        title = ?, title_hi = ?, education_level_id = ?, subject_id = ?,
        class_number = ?, chapter_number = ?, language = ?, official_source_url = ?,
        download_url = ?, content_body = ?, updated_at = NOW()
    WHERE slug = ?
");

foreach ($books as $b) {
    $stmtChk->execute([$b['slug']]);
    $existing = $stmtChk->fetch();

    $views = rand(15000, 48000);
    $downloads = rand(4500, 18500);

    if ($existing) {
        $stmtUpd->execute([
            $b['title'], $b['title_hi'], $b['level_id'], $b['subject_id'],
            $b['class'], $b['chapters'], $b['lang'], $b['source_url'],
            $b['download_url'], $b['body'], $b['slug']
        ]);
        $updated++;
    } else {
        $stmtIns->execute([
            $b['title'], $b['title_hi'], $b['slug'], $b['level_id'], $b['subject_id'],
            $b['class'], $b['chapters'], $b['lang'], $b['source_url'],
            $b['download_url'], $b['body'], $views, $downloads
        ]);
        $inserted++;
    }
}

echo "Seeding completed: {$inserted} inserted, {$updated} updated. Total books: " . count($books) . "\n";
