<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Level <?php echo $levelData['level_number']; ?> Lesson - Word Search</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: url('https://www.transparenttextures.com/patterns/cubes.png'), linear-gradient(135deg, #f0e4ff, #d9e7ff);
            background-size: cover;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .lesson-wrapper {
            width: 100%;
            max-width: 1200px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            opacity: 0;
        }

        .lesson-header {
            background: #2c3e50;
            color: white;
            padding: 20px;
            text-align: center;
            border-bottom: 4px solid #3498db;
            position: relative; /* For button positioning */
        }

        .lesson-header h1 {
            font-size: clamp(24px, 5vw, 32px);
            font-weight: 700;
            margin: 0 0 10px 0; /* Space for button */
        }

        .back-btn-container {
            text-align: center;
            padding: 0; /* Adjusted for header */
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: clamp(14px, 3.5vw, 16px);
            font-weight: 500;
            transition: background 0.3s ease, transform 0.3s ease;
        }

        .btn:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        .lesson-content {
            display: grid;
            grid-template-columns: 1fr 2fr; /* Left: 1/3, Right: 2/3 */
            gap: 30px;
            padding: 30px;
        }

        .left-column {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .lesson-image {
            width: 100%;
            height: auto;
            max-height: 250px; /* Reasonable size, not too large */
            object-fit: contain; /* Full image visible */
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            opacity: 0;
        }

        .words-section h3 {
            font-size: clamp(18px, 3.5vw, 20px);
            color: #2c3e50;
            margin-bottom: 15px;
            border-bottom: 2px solid #3498db;
            padding-bottom: 5px;
        }

        .words-list {
            list-style: none;
            padding: 0;
        }

        .words-list li {
            background: #ecf0f1;
            padding: 10px;
            margin-bottom: 8px;
            border-radius: 8px;
            font-size: clamp(14px, 3vw, 16px);
            color: #2c3e50;
            font-weight: 500;
            text-align: center;
            opacity: 0;
            transform: scale(0.9);
        }

        

        .lesson-section h2 {
            font-size: clamp(20px, 4vw, 26px);
            color: #2c3e50;
            margin-bottom: 20px;
            border-bottom: 2px solid #3498db;
            padding-bottom: 5px;
        }

        .facts-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .fact-card {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            opacity: 0;
            transform: translateX(20px);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .fact-card:hover {
            transform: translateX(0);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        .fact-card strong {
            color: #3498db;
            font-weight: 600;
            font-size: clamp(16px, 3.5vw, 18px);
        }

        .fact-card p {
            color: #7f8c8d;
            font-size: clamp(14px, 3vw, 16px);
            line-height: 1.6;
            margin-top: 5px;
        }

        .game-footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 10px;
            font-size: clamp(12px, 3vw, 14px);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .lesson-wrapper { max-width: 100%; padding: 15px; }
            .lesson-content { grid-template-columns: 1fr; /* Stack columns */
                            gap: 20px; }
            .lesson-header { padding: 15px; }
            .lesson-image { max-height: 200px; }
        }

        @media (max-width: 480px) {
            .lesson-wrapper { padding: 10px; }
            .lesson-header { padding: 10px; }
            .lesson-content { padding: 15px; }
            .lesson-image { max-height: 150px; }
            .lesson-section h2 { font-size: 20px; }
            .fact-card { padding: 10px; }
            .fact-card strong { font-size: 16px; }
            .fact-card p { font-size: 14px; }
            .words-section h3 { font-size: 18px; }
            .words-list li { font-size: 14px; }
            .btn { padding: 8px 16px; }
        }
    </style>
</head>
<body>
    <div class="lesson-wrapper">
        <header class="lesson-header">
            <h1>Level <?php echo $levelData['level_number']; ?> - <?php echo htmlspecialchars($levelData['Category']); ?></h1>
            <div class="back-btn-container">
                <a href="index.php?action=level_game&page=<?php echo ceil($levelData['level_number'] / 21); ?>" class="btn">Back to Level Map</a>
            </div>
        </header>

        <div class="lesson-content">
            <div class="left-column">
                <img src="<?php echo htmlspecialchars($levelData['image']); ?>" alt="Level <?php echo $levelData['level_number']; ?>" class="lesson-image">
                
                <div class="words-section">
                    <h3>Words in this Level</h3>
                    <ul class="words-list">
                        <?php if (!empty($levelData['words'])): ?>
                            <?php foreach ($levelData['words'] as $word): ?>
                                <li><?php echo htmlspecialchars($word); ?></li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li>No words available</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>

            <div class="right-column">
                <div class="lesson-section">
                    <h2>Lesson Overview</h2>
                    <div class="facts-container">
                        <?php
                        if (!empty($levelData['lesson'])) {
                            $facts = explode("\n\n", $levelData['lesson']);
                            foreach ($facts as $fact) {
                                if (trim($fact)) {
                                    [$word, $description] = explode(' – ', $fact, 2);
                                    echo '<div class="fact-card">';
                                    echo '<strong>' . htmlspecialchars($word) . '</strong>';
                                    echo '<p>' . htmlspecialchars($description) . '</p>';
                                    echo '</div>';
                                }
                            }
                        } else {
                            echo '<p>No lesson content available.</p>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <footer class="game-footer">
            <p>© 2025 Word Search Game. All rights reserved.</p>
        </footer>
    </div>

    <script>
        // GSAP Animations
        gsap.to(".lesson-wrapper", {
            opacity: 1,
            duration: 1,
            ease: "power2.out"
        });

        gsap.to(".lesson-image", {
            opacity: 1,
            y: 0,
            duration: 0.8,
            delay: 0.2,
            ease: "power2.out"
        });

        gsap.to(".words-list li", {
            opacity: 1,
            scale: 1,
            duration: 0.5,
            stagger: 0.1,
            ease: "back.out(1.7)",
            delay: 0.4
        });

        gsap.to(".fact-card", {
            opacity: 1,
            x: 0,
            duration: 0.6,
            stagger: 0.2,
            ease: "power2.out",
            delay: 0.6
        });

        gsap.to(".btn", {
            opacity: 1,
            y: 0,
            duration: 0.6,
            ease: "power2.out",
            delay: 0.8
        });
    </script>
</body>
</html>