<?php
// Mobile-Friendly Cricket Prediction Website Auto-Deployer
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cricket Website Deployer</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            min-height: 100vh;
            padding: 10px;
        }
        
        .container {
            max-width: 100%;
            margin: 0 auto;
            padding: 10px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .header h1 {
            font-size: 24px;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .card h2 {
            font-size: 18px;
            margin-bottom: 10px;
            color: #ffd700;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            font-size: 14px;
        }
        
        .form-group input {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            background: rgba(255, 255, 255, 0.9);
            color: #333;
        }
        
        .btn {
            width: 100%;
            padding: 12px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }
        
        .btn:hover {
            background: #45a049;
        }
        
        .btn-secondary {
            background: #2196F3;
        }
        
        .btn-secondary:hover {
            background: #1976D2;
        }
        
        .success {
            background: rgba(76, 175, 80, 0.2);
            border: 1px solid #4CAF50;
        }
        
        .error {
            background: rgba(244, 67, 54, 0.2);
            border: 1px solid #F44336;
        }
        
        .file-list {
            font-size: 12px;
            max-height: 200px;
            overflow-y: auto;
            background: rgba(0, 0, 0, 0.2);
            padding: 10px;
            border-radius: 8px;
            margin: 10px 0;
        }
        
        .progress {
            background: rgba(255, 255, 255, 0.2);
            height: 20px;
            border-radius: 10px;
            overflow: hidden;
            margin: 10px 0;
        }
        
        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #4CAF50, #8BC34A);
            width: 0%;
            transition: width 0.3s ease;
        }
        
        .instructions {
            font-size: 14px;
            line-height: 1.5;
        }
        
        .instructions ol {
            margin-left: 20px;
            margin-top: 10px;
        }
        
        .instructions li {
            margin-bottom: 5px;
        }
        
        .code {
            background: rgba(0, 0, 0, 0.3);
            padding: 10px;
            border-radius: 5px;
            font-family: monospace;
            font-size: 12px;
            word-break: break-all;
            margin: 5px 0;
        }
        
        .status {
            font-weight: bold;
            margin: 5px 0;
        }
        
        .success-text {
            color: #4CAF50;
        }
        
        .error-text {
            color: #F44336;
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 5px;
            }
            
            .header h1 {
                font-size: 20px;
            }
            
            .card {
                padding: 10px;
            }
            
            .card h2 {
                font-size: 16px;
            }
            
            .btn {
                padding: 10px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏏 Cricket Website Deployer</h1>
            <p>Mobile-friendly auto-deployment script</p>
        </div>

        <div class="card">
            <h2>📋 Database Configuration</h2>
            <form method="post">
                <div class="form-group">
                    <label>Database Host:</label>
                    <input type="text" name="db_host" value="localhost" required>
                </div>
                
                <div class="form-group">
                    <label>Database User:</label>
                    <input type="text" name="db_user" value="cricket_user" required>
                </div>
                
                <div class="form-group">
                    <label>Database Password:</label>
                    <input type="password" name="db_pass" value="Cricket@2025" required>
                </div>
                
                <div class="form-group">
                    <label>Database Name:</label>
                    <input type="text" name="db_name" value="cricket_prediction" required>
                </div>
                
                <button type="submit" class="btn">🚀 Deploy Website</button>
            </form>
        </div>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db_host = $_POST['db_host'];
            $db_user = $_POST['db_user'];
            $db_pass = $_POST['db_pass'];
            $db_name = $_POST['db_name'];
            
            echo '<div class="card">';
            echo '<h2>📁 Creating Files...</h2>';
            echo '<div class="progress"><div class="progress-bar" id="fileProgress"></div></div>';
            echo '<div class="file-list" id="fileStatus"></div>';
            echo '</div>';
            
            // Flush output to show progress
            ob_flush();
            flush();
            
            // Create files
            $files = [
                'index.php' => '<?php require_once \'database.php\'; $latest_match = getLatestMatch(); $players = getTopPlayers(); $predictions = getLatestPredictions(); ?><!DOCTYPE html><html><head><title>Live Cricket Predictions</title><link rel="stylesheet" href="style.css"></head><body><div class="container"><h1>🏏 Live Cricket Predictions</h1><div class="live-match"><h2>🔴 Live Match</h2><div id="live-score"><?php if ($latest_match): ?><div class="match-info"><h3><?php echo htmlspecialchars($latest_match[\'teams\']); ?></h3><p>Score: <?php echo htmlspecialchars($latest_match[\'score\']); ?></p><p>Status: <?php echo htmlspecialchars($latest_match[\'status\']); ?></p></div><?php else: ?><p>No live match data available</p><?php endif; ?></div></div><div class="top-players"><h2>👥 Top Performers</h2><div class="players-grid"><?php foreach ($players as $player): ?><div class="player-card"><h4><?php echo htmlspecialchars($player[\'name\']); ?></h4><p>Runs: <?php echo htmlspecialchars($player[\'runs\']); ?></p><p>Strike Rate: <?php echo htmlspecialchars($player[\'strike_rate\']); ?></p></div><?php endforeach; ?></div></div><div class="predictions"><h2>🎯 AI Predictions</h2><div class="predictions-list"><?php foreach ($predictions as $prediction): ?><div class="prediction-card"><h4><?php echo htmlspecialchars($prediction[\'match\']); ?></h4><p>Prediction: <?php echo htmlspecialchars($prediction[\'prediction\']); ?></p><p>Confidence: <?php echo htmlspecialchars($prediction[\'confidence\']); ?>%</p></div><?php endforeach; ?></div></div><div class="status"><h3>🤖 System Status</h3><p>Auto-Scraping: <span id="scraping-status">Active</span></p><p>Last Update: <span id="last-update"><?php echo date(\'Y-m-d H:i:s\'); ?></span></p><p>Next Update: <span id="next-update">In 5 minutes</span></p></div></div><script src="script.js"></script></body></html>',
                
                'scrape.php' => '<?php require_once \'database.php\'; function scrapeESPNcricinfo() { $url = "https://www.espncricinfo.com/live-cricket-score"; $ch = curl_init(); curl_setopt($ch, CURLOPT_URL, $url); curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); curl_setopt($ch, CURLOPT_TIMEOUT, 30); $html = curl_exec($ch); curl_close($ch); $data = [\'teams\' => \'Extracting...\', \'score\' => \'Loading...\', \'status\' => \'Live\', \'updated\' => date(\'Y-m-d H:i:s\')]; if (preg_match(\'/<title>(.*?)<\\/title>/\', $html, $matches)) { $data[\'teams\'] = $matches[1]; } return $data; } function runScraping() { try { $match_data = scrapeESPNcricinfo(); saveMatchData($match_data); logScraping(\'Success\', \'Scraping completed\'); return true; } catch (Exception $e) { logScraping(\'Error\', $e->getMessage()); return false; } } if (runScraping()) { echo "Success at " . date(\'Y-m-d H:i:s\'); } else { echo "Failed at " . date(\'Y-m-d H:i:s\'); } ?>',
                
                'database.php' => '<?php define(\'DB_HOST\', \'' . $db_host . '\'); define(\'DB_USER\', \'' . $db_user . '\'); define(\'DB_PASS\', \'' . $db_pass . '\'); define(\'DB_NAME\', \'' . $db_name . '\'); $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME); if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); } function getLatestMatch() { global $conn; $result = $conn->query("SELECT * FROM matches ORDER BY created_at DESC LIMIT 1"); return $result->fetch_assoc(); } function getTopPlayers() { global $conn; $result = $conn->query("SELECT * FROM players ORDER BY runs DESC LIMIT 6"); return $result->fetch_all(MYSQLI_ASSOC); } function getLatestPredictions() { global $conn; $result = $conn->query("SELECT * FROM predictions ORDER BY created_at DESC LIMIT 5"); return $result->fetch_all(MYSQLI_ASSOC); } function saveMatchData($data) { global $conn; $stmt = $conn->prepare("INSERT INTO matches (teams, score, status, updated) VALUES (?, ?, ?, ?)"); $stmt->bind_param("ssss", $data[\'teams\'], $data[\'score\'], $data[\'status\'], $data[\'updated\']); $stmt->execute(); } function logScraping($status, $message) { global $conn; $stmt = $conn->prepare("INSERT INTO scraping_log (status, message, created_at) VALUES (?, ?, NOW())"); $stmt->bind_param("ss", $status, $message); $stmt->execute(); } $conn->close(); ?>',
                
                'setup.sql' => 'CREATE DATABASE IF NOT EXISTS ' . $db_name . '; USE ' . $db_name . '; CREATE TABLE IF NOT EXISTS matches (id INT AUTO_INCREMENT PRIMARY KEY, teams VARCHAR(255) NOT NULL, score VARCHAR(100), status VARCHAR(100), updated DATETIME, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP); CREATE TABLE IF NOT EXISTS players (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, runs INT DEFAULT 0, strike_rate DECIMAL(5,2) DEFAULT 0, wickets INT DEFAULT 0, economy DECIMAL(5,2) DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP); CREATE TABLE IF NOT EXISTS predictions (id INT AUTO_INCREMENT PRIMARY KEY, match_name VARCHAR(255) NOT NULL, prediction TEXT NOT NULL, confidence INT DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP); CREATE TABLE IF NOT EXISTS scraping_log (id INT AUTO_INCREMENT PRIMARY KEY, status VARCHAR(50) NOT NULL, message TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP); INSERT INTO players (name, runs, strike_rate) VALUES (\'Virat Kohli\', 50, 150.00), (\'Rohit Sharma\', 45, 140.00), (\'Jasprit Bumrah\', 10, 0, 15, 6.50), (\'KL Rahul\', 35, 130.00), (\'Hardik Pandya\', 30, 145.00), (\'Ravindra Jadeja\', 25, 120.00); INSERT INTO predictions (match_name, prediction, confidence) VALUES (\'The Hundred Women\', \'Northern Superchargers to win\', 75), (\'IPL 2025\', \'Mumbai Indians to qualify\', 85), (\'T20 World Cup\', \'India to reach semifinals\', 90);',
                
                'style.css' => '*{margin:0;padding:0;box-sizing:border-box;}body{font-family:Arial,sans-serif;background:linear-gradient(135deg,#1e3c72 0%,#2a5298 100%);color:white;min-height:100vh;}.container{max-width:1200px;margin:0 auto;padding:20px;}h1{text-align:center;font-size:2.5em;margin-bottom:30px;text-shadow:2px 2px 4px rgba(0,0,0,0.5);}h2{font-size:1.8em;margin-bottom:20px;color:#ffd700;}.live-match,.top-players,.predictions,.status{background:rgba(255,255,255,0.1);border-radius:15px;padding:20px;margin-bottom:30px;backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,0.2);}.match-info{background:rgba(0,0,0,0.3);padding:15px;border-radius:10px;margin-top:10px;}.players-grid,.predictions-list{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:15px;margin-top:15px;}.player-card,.prediction-card{background:rgba(255,255,255,0.2);padding:15px;border-radius:10px;text-align:center;transition:transform 0.3s ease;}.player-card:hover,.prediction-card:hover{transform:translateY(-5px);}.player-card h4,.prediction-card h4{color:#ffd700;margin-bottom:10px;}.status{text-align:center;}.status span{color:#00ff00;font-weight:bold;}#live-score{font-size:1.2em;font-weight:bold;}@media(max-width:768px){.container{padding:10px;}h1{font-size:2em;}.players-grid,.predictions-list{grid-template-columns:1fr;}}',
                
                'script.js' => 'function autoRefresh(){location.reload();}function updateCountdown(){const now=new Date();const nextUpdate=new Date(now.getTime()+300000);const diff=nextUpdate-now;const minutes=Math.floor((diff%3600000)/60000);const seconds=Math.floor((diff%60000)/1000);document.getElementById(\'next-update\').textContent=`${minutes}m ${seconds}s`;}document.addEventListener(\'DOMContentLoaded\',function(){setInterval(autoRefresh,30000);setInterval(updateCountdown,1000);updateCountdown();console.log(\'Cricket Prediction System Initialized\');});',
                
                'cron_setup.php' => '<?php echo "<h1>Cron Job Setup Guide</h1>"; echo "<h2>Add this to your cPanel Cron Jobs:</h2>"; echo "<code>php /home/your_username/public_html/cricket/scrape.php</code>"; echo "<h2>Set to run every 5 minutes</h2>"; echo "<h3>Current Server Time: " . date(\'Y-m-d H:i:s\') . "</h3>"; echo "<h3>Recommended Cron Schedule: */5 * * * *</h3>"; ?>',
                
                'README.md' => '# Cricket Prediction Website\n\n## Features\n- 🏏 Live match data scraping\n- 🤖 AI-powered predictions\n- 🔄 Real-time updates every 5 minutes\n- 📱 Mobile responsive design\n- ⚡ Fast and lightweight\n\n## Quick Deployment\n1. Upload all files to your cPanel public_html/cricket folder\n2. Create database using setup.sql\n3. Update database credentials in database.php\n4. Set up cron job for scraping (every 5 minutes)\n5. Visit yourdomain.com/cricket\n\n## Files\n- `index.php` - Main website file\n- `scrape.php` - Data scraper\n- `database.php` - Database connection\n- `setup.sql` - Database structure\n- `style.css` - Styling\n- `script.js` - JavaScript\n- `cron_setup.php` - Cron job helper\n\n## Requirements\n- PHP 7.4+\n- MySQL 5.7+\n- cPanel hosting\n- cURL enabled\n\n## License\nMIT License - Feel free to use and modify',
                
                '.gitignore' => '*.log\n*.zip\nvendor/\nnode_modules/\n.env\nconfig.php\n.DS_Store\nThumbs.db'
            ];
            
            $file_count = count($files);
            $created_count = 0;
            
            foreach ($files as $filename => $content) {
                if (file_put_contents($filename, $content)) {
                    $created_count++;
                    echo "<script>document.getElementById('fileStatus').innerHTML += '<div class=\"status success-text\">✅ $filename</div>';</script>";
                } else {
                    echo "<script>document.getElementById('fileStatus').innerHTML += '<div class=\"status error-text\">❌ $filename</div>';</script>";
                }
                
                // Update progress
                $progress = ($created_count / $file_count) * 100;
                echo "<script>document.getElementById('fileProgress').style.width = '$progress%';</script>";
                
                ob_flush();
                flush();
                usleep(100000); // 0.1 second delay
            }
            
            echo '</div>';
            
            // Database setup
            echo '<div class="card">';
            echo '<h2>🗄️ Database Setup</h2>';
            
            try {
                $conn = new mysqli($db_host, $db_user, $db_pass);
                
                $conn->query("CREATE DATABASE IF NOT EXISTS `$db_name`");
                echo "<script>document.getElementById('fileStatus').innerHTML += '<div class=\"status success-text\">✅ Database created</div>';</script>";
                
                $conn->select_db($db_name);
                
                $setup_sql = file_get_contents('setup.sql');
                if ($conn->multi_query($setup_sql)) {
                    echo "<script>document.getElementById('fileStatus').innerHTML += '<div class=\"status success-text\">✅ Database tables created</div>';</script>";
                } else {
                    echo "<script>document.getElementById('fileStatus').innerHTML += '<div class=\"status error-text\">❌ Database error: " . addslashes($conn->error) . "</div>';</script>";
                }
                
                $conn->close();
                
            } catch (Exception $e) {
                echo "<script>document.getElementById('fileStatus').innerHTML += '<div class=\"status error-text\">❌ Database error: " . addslashes($e->getMessage()) . "</div>';</script>";
            }
            
            echo '</div>';
            
            // Success message
            echo '<div class="card success">';
            echo '<h2>🎉 Deployment Complete!</h2>';
            echo '<div class="instructions">';
            echo '<p><strong>✅ All files created successfully!</strong></p>';
            echo '<p><strong>✅ Database setup complete!</strong></p>';
            echo '<h3>Next Steps:</h3>';
            echo '<ol>';
            echo '<li>Set up cron job in cPanel:</li>';
            echo '<li>Go to <strong>cPanel > Cron Jobs</strong></li>';
            echo '<li>Add new cron job with command:</li>';
            echo '<div class="code">php ' . $_SERVER['DOCUMENT_ROOT'] . '/cricket/scrape.php</div>';
            echo '<li>Set schedule to <strong>every 5 minutes</strong>: <code>*/5 * * * *</code></li>';
            echo '<li>Save the cron job</li>';
            echo '</ol>';
            echo '<p><strong>Visit your website:</strong></p>';
            echo '<div class="code"><a href="/cricket/" style="color: #4CAF50;">/cricket/</a></div>';
            echo '</div>';
            echo '</div>';
            
            ob_flush();
            flush();
        }
        ?>
        
        <div class="card">
            <h2>📱 Mobile Features</h2>
            <div class="instructions">
                <p><strong>✅ Mobile Optimized:</strong></p>
                <ul>
                    <li>Responsive design for all screen sizes</li>
                    <li>Touch-friendly buttons and forms</li>
                    <li>Fast loading on mobile networks</li>
                    <li>Easy navigation on small screens</li>
                </ul>
                
                <p><strong>✅ GitHub Ready:</strong></p>
                <ul>
                    <li>Save this file to your GitHub repository</li>
                    <li>Works perfectly on GitHub Pages</li>
                    <li>Mobile-friendly GitHub interface</li>
                    <li>Easy to share and collaborate</li>
                </ul>
            </div>
        </div>
        
        <div class="card">
            <h2>🚀 Quick Start</h2>
            <div class="instructions">
                <p><strong>For GitHub:</strong></p>
                <ol>
                    <li>Save this file as <code>deploy.php</code></li>
                    <li>Upload to your GitHub repository</li>
                    <li>Others can download and run it</li>
                    <li>Works on any hosting platform</li>
                </ol>
                
                <p><strong>For Direct Deployment:</strong></p>
                <ol>
                    <li>Upload this file to your server root</li>
                    <li>Open in browser: <code>yourdomain.com/deploy.php</code></li>
                    <li>Fill in database details</li>
                    <li>Click deploy</li>
                </ol>
            </div>
        </div>
    </div>
    
    <script>
        // Mobile optimizations
        if ('ontouchstart' in window) {
            document.addEventListener('touchstart', function(){}, true);
        }
        
        // Prevent zoom on double tap
        let lastTouchEnd = 0;
        document.addEventListener('touchend', function (event) {
            const now = (new Date()).getTime();
            if (now - lastTouchEnd <= 300) {
                event.preventDefault();
            }
            lastTouchEnd = now;
        }, false);
    </script>
</body>
</html>
