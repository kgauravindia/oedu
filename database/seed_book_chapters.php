<?php
// database/seed_book_chapters.php — Seed Chapter-Wise Details & Direct PDF Links for all NCERT Books
require_once dirname(__DIR__) . '/includes/db.php';

echo "Seeding Chapter-wise details & direct PDF links for NCERT books...\n";

// Remove duplicate book #1 if exists
$pdo->exec("DELETE FROM books WHERE id = 1 AND total_chapters = 0");

$chapterDatasets = [
    // ----------------------------------------------------
    // CLASS 12
    // ----------------------------------------------------
    'ncert-class-12-mathematics' => [
        'code' => 'lemh1',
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
    'ncert-class-12-physics' => [
        'code' => 'leph1',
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
            ['no' => 14, 'title' => 'Semiconductor Electronics: Materials, Devices & Simple Circuits (Part 2)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/leph206.pdf', 'read' => 'https://ncert.nic.in/textbook.php?leph2=6-6'],
        ]
    ],
    'ncert-class-12-chemistry' => [
        'code' => 'lech1',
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
    'ncert-class-12-biology' => [
        'code' => 'lebo1',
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

    // ----------------------------------------------------
    // CLASS 11
    // ----------------------------------------------------
    'ncert-class-11-mathematics' => [
        'code' => 'kemh1',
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
    'ncert-class-11-physics' => [
        'code' => 'keph1',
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
    'ncert-class-11-chemistry' => [
        'code' => 'kech1',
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
    'ncert-class-11-biology' => [
        'code' => 'kebo1',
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

    // ----------------------------------------------------
    // CLASS 10
    // ----------------------------------------------------
    'ncert-class-10-mathematics' => [
        'code' => 'jemh1',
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
    'ncert-class-10-science' => [
        'code' => 'jesc1',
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

    // ----------------------------------------------------
    // CLASS 9
    // ----------------------------------------------------
    'ncert-class-9-mathematics' => [
        'code' => 'iemh1',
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
    'ncert-class-9-science' => [
        'code' => 'iesc1',
        'chapters' => [
            ['no' => 1, 'title' => 'Matter in Our Surroundings', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iesc101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iesc1=1-12'],
            ['no' => 2, 'title' => 'Is Matter Around Us Pure?', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iesc102.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iesc1=2-12'],
            ['no' => 3, 'title' => 'Atoms and Molecules', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iesc103.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iesc1=3-12'],
            ['no' => 4, 'title' => 'Structure of the Atom', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iesc104.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iesc1=4-12'],
            ['no' => 5, 'title' => 'The Fundamental Unit of Life', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iesc105.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iesc1=5-12'],
            ['no' => 6, 'title' => 'Tissues', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iesc106.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iesc1=6-12'],
            ['no' => 7, 'title' => 'Motion', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iesc107.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iesc1=7-12'],
            ['no' => 8, 'title' => 'Force and Laws of Motion', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iesc108.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iesc1=8-12'],
            ['no' => 9, 'title' => 'Gravitation', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iesc109.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iesc1=9-12'],
            ['no' => 10, 'title' => 'Work and Energy', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iesc110.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iesc1=10-12'],
            ['no' => 11, 'title' => 'Sound', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iesc111.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iesc1=11-12'],
            ['no' => 12, 'title' => 'Improvement in Food Resources', 'pdf' => 'https://ncert.nic.in/textbook/pdf/iesc112.pdf', 'read' => 'https://ncert.nic.in/textbook.php?iesc1=12-12'],
        ]
    ],

    // ----------------------------------------------------
    // CLASS 8
    // ----------------------------------------------------
    'ncert-class-8-mathematics' => [
        'code' => 'hemh1',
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
    'ncert-class-8-science' => [
        'code' => 'hesc1',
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

    // ----------------------------------------------------
    // CLASS 7
    // ----------------------------------------------------
    'ncert-class-7-mathematics' => [
        'code' => 'gemh1',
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
    'ncert-class-7-science' => [
        'code' => 'gesc1',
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

    // ----------------------------------------------------
    // CLASS 6 (NEW NEP 2024–26)
    // ----------------------------------------------------
    'ncert-class-6-mathematics-ganita-prakash' => [
        'code' => 'femh1',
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
    'ncert-class-6-science-curiosity' => [
        'code' => 'fesc1',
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
    'ncert-class-6-social-science-exploring-society' => [
        'code' => 'fess1',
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
    'ncert-class-6-english-poorvi' => [
        'code' => 'feen1',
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

    // ----------------------------------------------------
    // CLASS 3 (NEW NEP 2024–26)
    // ----------------------------------------------------
    'ncert-class-3-joyful-mathematics-our-wondrous-world' => [
        'code' => 'cemh1',
        'chapters' => [
            ['no' => 1, 'title' => 'What\'s in a Name? (Joyful Mathematics)', 'pdf' => 'https://ncert.nic.in/textbook/pdf/cemh101.pdf', 'read' => 'https://ncert.nic.in/textbook.php?cemh1=1-14'],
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
    ]
];

require_once __DIR__ . '/create_chapters_table.php';

// Helper: Generates standard sequential chapters for any book without a custom manual map
function generateDefaultChapters(string $bookCode, int $totalChapters, string $bookTitle): array {
    $chapters = [];
    $total = max(1, $totalChapters);
    for ($i = 1; $i <= $total; $i++) {
        $pad = str_pad($i, 2, '0', STR_PAD_LEFT);
        $chapters[] = [
            'no' => $i,
            'title' => "Chapter {$i}: Complete Syllabus & Exercise Solutions",
            'pdf' => "https://ncert.nic.in/textbook/pdf/{$bookCode}{$pad}.pdf",
            'read' => "https://ncert.nic.in/textbook.php?{$bookCode}={$i}-{$total}"
        ];
    }
    return $chapters;
}

$stmtAll = $pdo->query("SELECT id, slug, book_code, total_chapters, title, chapters_json FROM books WHERE is_active = 1");
$allBooks = $stmtAll->fetchAll();

$stmtUpd = $pdo->prepare("UPDATE books SET chapters_json = ?, total_chapters = ? WHERE id = ?");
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

$updatedCount = 0;
$chaptersCount = 0;

foreach ($allBooks as $b) {
    $slug = $b['slug'];
    $code = $b['book_code'] ?: 'ncert';
    $total = (int)$b['total_chapters'];

    if (isset($chapterDatasets[$slug])) {
        $chList = $chapterDatasets[$slug]['chapters'];
        $total = count($chList);
    } elseif (!empty($b['chapters_json'])) {
        $decoded = json_decode($b['chapters_json'], true);
        if (!empty($decoded) && is_array($decoded)) {
            $chList = $decoded;
            $total = count($chList);
        } else {
            $chList = generateDefaultChapters($code, $total > 0 ? $total : 12, $b['title']);
            $total = count($chList);
        }
    } else {
        $chList = generateDefaultChapters($code, $total > 0 ? $total : 12, $b['title']);
        $total = count($chList);
    }

    $json = json_encode($chList, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    $stmtUpd->execute([$json, $total, $b['id']]);

    foreach ($chList as $ch) {
        $chNum = (int)($ch['no'] ?? 1);
        $chTitle = $ch['title'] ?? "Chapter {$chNum}";
        $chTitleHi = $ch['title_hi'] ?? null;
        $chSlug = $slug . '-chapter-' . $chNum;
        $chPdf = $ch['pdf'] ?? "https://ncert.nic.in/textbook/pdf/{$code}" . str_pad($chNum, 2, '0', STR_PAD_LEFT) . ".pdf";
        $chRead = $ch['read'] ?? "https://ncert.nic.in/textbook.php?{$code}={$chNum}-{$total}";
        $chSummary = $ch['summary'] ?? null;
        $chDownloads = rand(1200, 8500);
        $chViews = rand(3500, 22000);

        $stmtChapterUpsert->execute([
            $b['id'], $chNum, $chTitle, $chTitleHi, $chSlug,
            $chPdf, $chRead, $chSummary, $chDownloads, $chViews
        ]);
        $chaptersCount++;
    }

    $updatedCount++;
}

echo "Successfully updated and synced {$updatedCount} books and {$chaptersCount} relational chapters in `books` & `chapters` tables!\n";
