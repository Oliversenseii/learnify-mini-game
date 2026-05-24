<?php
// Assume these are set by your controller (e.g., GameController.php)
$studentName = isset($studentName) ? htmlspecialchars($studentName) : 'Student Name';
$totalLevels = 105; // From level_map.php context; adjust if needed
$certificateDate = date('F j, Y'); // e.g., April 15, 2025

// Sanitize studentName for filename
$safeStudentName = preg_replace('/[^A-Za-z0-9_-]/', '_', $studentName);

// Badge logic (from level_map.php)
$badges = ['🔰', '⚜️', '💠', '🏅', '💎', '💎ᴠɪᴘ', '👑'];
$badgeNames = ['Beginner', 'Intermediate Master', 'Advanced Master', 'Expert Master', 'Diamond Master', 'VIP Diamond Master', 'King Master'];
$badgeRanges = [
    ['start' => 1, 'end' => 21], ['start' => 22, 'end' => 42], ['start' => 43, 'end' => 63],
    ['start' => 64, 'end' => 84], ['start' => 85, 'end' => 105], ['start' => 106, 'end' => 126],
    ['start' => 127, 'end' => 147]
];
$currentLevel = $totalLevels; // Assume completion of all levels
$currentBadgeIndex = 0;
foreach ($badgeRanges as $index => $range) {
    if ($currentLevel >= $range['start'] && $currentLevel <= $range['end']) {
        $currentBadgeIndex = $index;
        break;
    }
}
$currentBadgeIndex = max(0, min($currentBadgeIndex, count($badges) - 1));
$badgeStart = $badgeRanges[$currentBadgeIndex]['start'];
$levelsInBadge = $currentLevel - $badgeStart + 1;
$starCount = $levelsInBadge >= 15 ? 3 : ($levelsInBadge >= 8 ? 2 : 1);
$rankSuffix = $starCount === 3 ? 'Ⅲ' : ($starCount === 2 ? 'Ⅱ' : 'Ⅰ');
$badgeTitle = $badgeNames[$currentBadgeIndex] . ' ' . $rankSuffix;
$badgeEmoji = $badges[$currentBadgeIndex];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate of Completion</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&family=Great+Vibes&family=Cedarville+Cursive&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #ece9e6, #ffffff);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .certificate-wrapper {
            width: 100%;
            max-width: 297mm; /* A4 landscape width */
            margin: 0 auto;
            text-align: center;
            box-sizing: border-box;
        }
        .certificate-container {
            width: 270mm; /* ~90% of A4 landscape */
            min-height: 190mm; /* Fits A4 height with padding */
            background: linear-gradient(to bottom, #f8f1e9, #f5f5f5);
            border: 4mm solid #2c3e50;
            border-radius: 5mm;
            box-shadow: 0 0 10mm rgba(0, 0, 0, 0.2);
            padding: 10mm;
            margin: 0 auto;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }
        .certificate-border {
            border: 1mm double #3498db;
            padding: 8mm;
            height: calc(100% - 16mm);
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-sizing: border-box;
        }
        .certificate-header h1 {
            font-family: 'Great Vibes', cursive;
            font-size: 14mm;
            color: #2c3e50;
            margin: 0;
            text-shadow: 0.3mm 0.3mm 0.5mm rgba(0, 0, 0, 0.1);
        }
        .certificate-content h2 {
            font-family: 'Great Vibes', cursive;
            font-size: 10mm;
            color: #3498db;
            margin: 4mm 0;
        }
        .certificate-content h3 {
            font-size: 8mm;
            color: #2c3e50;
            margin: 3mm 0;
            text-decoration: underline;
        }
        .certificate-content p {
            font-size: 4.5mm;
            color: #34495e;
            margin: 3mm 0;
        }
        .badge-emoji {
            font-size: 15mm;
            margin: 4mm 0;
        }
        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 8mm;
            width: 100%;
            max-width: 120mm;
            margin-left: auto;
            margin-right: auto;
        }
        .signature-line {
            text-align: center;
            flex: 1;
        }
        .signature-line div {
            width: 50mm;
            margin: 0 auto;
            padding-top: 1mm;
            font-size: 4mm;
            color: #34495e;
        }
        .signature-graphic {
            border-bottom: 0.3mm solid #2c3e50;
            font-family: 'Cedarville Cursive', cursive;
            font-size: 6mm;
            color: #2c3e50;
            margin-bottom: 1mm;
        }
        .signature-graphic .name {
            text-transform: uppercase;
            font-family: 'Poppins';
        }
        .certificate-footer {
            position: absolute;
            bottom: 3mm;
            width: 100%;
            text-align: center;
            font-size: 3mm;
            color: #7f8c8d;
        }
        .btn-container {
            margin-top: 5mm;
        }
        .btn {
            display: inline-block;
            padding: 3mm 6mm;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 1.5mm;
            font-size: 4.5mm;
            margin: 1.5mm;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .btn:hover {
            background: #2980b9;
        }
        @media print {
            body {
                background: none;
            }
            .certificate-wrapper {
                padding: 0;
                margin: 0;
            }
            .certificate-container {
                box-shadow: none;
            }
            .btn-container {
                display: none;
            }
        }
        @media (max-width: 768px) {
            .certificate-wrapper {
                padding: 4mm;
            }
            .certificate-container {
                width: 100%;
                padding: 6mm;
                min-height: 150mm;
            }
            .certificate-border {
                padding: 5mm;
            }
            .certificate-header h1 {
                font-size: 10mm;
            }
            .certificate-content h2 {
                font-size: 8mm;
            }
            .certificate-content h3 {
                font-size: 6mm;
            }
            .certificate-content p {
                font-size: 4mm;
            }
            .badge-emoji {
                font-size: 12mm;
            }
            .signature-section {
                flex-direction: column;
                align-items: center;
                gap: 4mm;
                max-width: 100%;
            }
            .signature-line div {
                width: 40mm;
            }
        }
        @media (max-width: 480px) {
            .certificate-container {
                padding: 4mm;
                min-height: 120mm;
            }
            .certificate-border {
                padding: 3mm;
            }
            .btn {
                padding: 2mm 4mm;
                font-size: 4mm;
            }
        }
    </style>
</head>
<body>
    <div class="certificate-wrapper">
        <div class="certificate-container" id="certificate">
            <div class="certificate-border">
                <div class="certificate-header">
                    <h1>Certificate of Completion</h1>
                </div>
                <div class="certificate-content">
                    <h2>Congratulations!</h2>
                    <p>This certificate is proudly awarded to:</p>
                    <h3><?php echo $studentName; ?></h3>
                    <p>For successfully completing all <?php echo $totalLevels; ?> levels of the Word Search Challenge.</p>
                    <p>Achieved Rank: <?php echo $badgeTitle; ?></p>
                    <div class="badge-emoji"><?php echo $badgeEmoji; ?></div>
                    <p>Date: <?php echo $certificateDate; ?></p>
                    <div class="signature-section">
                        <div class="signature-line">
                            <div class="signature-graphic">Samson <br><span class="name">BENCH SAMSON</span></div>
                            <div>Game Administrator</div>
                        </div>
                        <div class="signature-line">
                            <div class="signature-graphic">Oliversenseii <br><span class="name">JOHN NEMUEL MATILLOS</span></div>
                            <div>Game Ambassador</div>
                        </div>
                    </div>
                </div>
                <!-- <div class="certificate-footer">
                    <p>© 2025 Word Search Game. All rights reserved.</p>
                </div> -->
            </div>
        </div>
        <div class="btn-container">
            <button class="btn" onclick="downloadPDF()">Download PDF</button>
            <a href="index.php?action=student" class="btn">Back to Main Menu</a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof html2pdf === 'undefined') {
                console.error('html2pdf.js failed to load. Check CDN or network.');
                alert('Error: PDF generation library not loaded. Please try again later.');
                return;
            }

            window.downloadPDF = function() {
                const element = document.getElementById('certificate');
                if (!element) {
                    console.error('Certificate element not found.');
                    alert('Error: Certificate content not found.');
                    return;
                }

                try {
                    html2pdf()
                        .set({
                            margin: [5, 5, 5, 5],
                            filename: 'WordSearch_Certificate_<?php echo $safeStudentName; ?>.pdf',
                            image: { type: 'jpeg', quality: 0.98 },
                            html2canvas: { scale: 2, dpi: 300, logging: true },
                            jsPDF: { unit: 'mm', format: 'a4', orientation: 'landscape' },
                            pagebreak: { mode: ['avoid-all', 'css', 'legacy'] }
                        })
                        .from(element)
                        .toPdf()
                        .save()
                        .catch(function(error) {
                            console.error('PDF generation failed:', error);
                            alert('Error generating PDF: ' + error.message);
                        });
                } catch (error) {
                    console.error('Error initiating PDF generation:', error);
                    alert('Error initiating PDF generation: ' + error.message);
                }
            };
        });
    </script>
</body>
</html>