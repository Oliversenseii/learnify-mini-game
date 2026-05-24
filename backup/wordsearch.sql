CREATE DATABASE wordsearch_db;
USE wordsearch_db;

-- Professors table
CREATE TABLE professors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Categories table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    strand VARCHAR(50) NOT NULL
);

-- Words table
CREATE TABLE words (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    word VARCHAR(50) NOT NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Game codes table
CREATE TABLE game_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(10) NOT NULL UNIQUE,
    category_id INT,
    professor_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (professor_id) REFERENCES professors(id)
);

-- Student progress table
CREATE TABLE student_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(50) NOT NULL,
    student_email VARCHAR(100) NOT NULL,
    game_code_id INT,
    completed_words TEXT,
    start_time TIMESTAMP NOT NULL,
    end_time TIMESTAMP NULL,
    FOREIGN KEY (game_code_id) REFERENCES game_codes(id)
);

-- Student images table
CREATE TABLE student_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(50) NOT NULL UNIQUE,
    image_path VARCHAR(255) DEFAULT 'default.jpg'
);

-- Sample data
INSERT INTO professors (username, password) VALUES 
('prof1', '$2y$10$YOUR_HASH_HERE'); -- Replace with password_hash('password123', PASSWORD_DEFAULT)

-- Categories for Senior High School strands
INSERT INTO categories (name, strand) VALUES 
('Programming', 'STEM'),
('Biology', 'STEM'),
('Literature', 'HUMSS'),
('History', 'HUMSS'),
('Accounting', 'ABM'),
('Entrepreneurship', 'ABM'),
('Cookery', 'TVL'),
('Electronics', 'TVL');

-- Words for each category (15 words each)
INSERT INTO words (category_id, word) VALUES 
-- Programming (STEM)
(1, 'Python'), (1, 'Java'), (1, 'Algorithm'), (1, 'Database'), (1, 'Variable'), 
(1, 'Function'), (1, 'Loop'), (1, 'Array'), (1, 'Syntax'), (1, 'Debugging'), 
(1, 'Compiler'), (1, 'Script'), (1, 'Code'), (1, 'Binary'), (1, 'Logic'),
-- Biology (STEM)
(2, 'Cell'), (2, 'DNA'), (2, 'Ecosystem'), (2, 'Genetics'), (2, 'Evolution'), 
(2, 'Photosynthesis'), (2, 'Mitosis'), (2, 'Enzyme'), (2, 'Organism'), (2, 'Bacteria'), 
(2, 'Virus'), (2, 'Nucleus'), (2, 'Protein'), (2, 'Species'), (2, 'Habitat'),
-- Literature (HUMSS)
(3, 'Poetry'), (3, 'Novel'), (3, 'Metaphor'), (3, 'Symbolism'), (3, 'Theme'), 
(3, 'Character'), (3, 'Plot'), (3, 'Irony'), (3, 'Prose'), (3, 'Sonnet'), 
(3, 'Drama'), (3, 'Fable'), (3, 'Epic'), (3, 'Satire'), (3, 'Allegory'),
-- History (HUMSS)
(4, 'Revolution'), (4, 'Empire'), (4, 'Colonialism'), (4, 'Monarchy'), (4, 'Democracy'), 
(4, 'War'), (4, 'Treaty'), (4, 'Culture'), (4, 'Artifact'), (4, 'Dynasty'), 
(4, 'Renaissance'), (4, 'Industrial'), (4, 'Civilization'), (4, 'Migration'), (4, 'Slavery'),
-- Accounting (ABM)
(5, 'Ledger'), (5, 'Balance'), (5, 'Profit'), (5, 'Loss'), (5, 'Asset'), 
(5, 'Liability'), (5, 'Equity'), (5, 'Journal'), (5, 'Invoice'), (5, 'Tax'), 
(5, 'Audit'), (5, 'Budget'), (5, 'Expense'), (5, 'Revenue'), (5, 'Transaction'),
-- Entrepreneurship (ABM)
(6, 'Business'), (6, 'Market'), (6, 'Startup'), (6, 'Innovation'), (6, 'Profit'), 
(6, 'Risk'), (6, 'Capital'), (6, 'Brand'), (6, 'Sales'), (6, 'Strategy'), 
(6, 'Investment'), (6, 'Product'), (6, 'Customer'), (6, 'Growth'), (6, 'Marketing'),
-- Cookery (TVL)
(7, 'Recipe'), (7, 'Baking'), (7, 'Grill'), (7, 'Fry'), (7, 'Boil'), 
(7, 'Chop'), (7, 'Seasoning'), (7, 'Sauce'), (7, 'Pastry'), (7, 'Stew'), 
(7, 'Salad'), (7, 'Dessert'), (7, 'Cuisine'), (7, 'Garnish'), (7, 'Sauté'),
-- Electronics (TVL)
(8, 'Circuit'), (8, 'Resistor'), (8, 'Capacitor'), (8, 'Transistor'), (8, 'Diode'), 
(8, 'Voltage'), (8, 'Current'), (8, 'Watt'), (8, 'Switch'), (8, 'Battery'), 
(8, 'Amplifier'), (8, 'Sensor'), (8, 'Motor'), (8, 'Fuse'), (8, 'Relay');

INSERT INTO student_images (student_name, image_path) VALUES 
('JOHN NEUMEL OLIVER', 'default.jpg');