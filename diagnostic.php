<?php
// Diagnostic Test Script for Hostcreed Server
echo "<!DOCTYPE html><html><head><title>Hostcreed SMTP Diagnostic</title>";
echo "<style>body{font-family:Arial;margin:20px;background:#f5f5f5}";
echo ".box{background:white;padding:20px;margin:10px 0;border-radius:5px;box-shadow:0 2px 5px rgba(0,0,0,0.1)}";
echo ".success{border-left:4px solid green;color:green}.error{border-left:4px solid red;color:red}";
echo ".warning{border-left:4px solid orange;color:orange}pre{background:#f0f0f0;padding:10px;overflow-x:auto}";
echo "</style></head><body>";

echo "<h1>Hostcreed Server Diagnostic Report</h1>";

// 1. Server Info
echo "<div class='box'><h2>1. Server Environment</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Server: " . $_SERVER['SERVER_SOFTWARE'] . "<br>";
echo "OS: " . php_uname() . "<br>";
echo "</div>";

// 2. Network Test
echo "<div class='box'><h2>2. Network Connectivity Test</h2>";
echo "<strong>Testing connection to smtp.gmail.com:587...</strong><br>";

$fp = @fsockopen('smtp.gmail.com', 587, $errno, $errstr, 5);
if ($fp) {
    echo "<p class='success'>✓ Port 587 is OPEN - Connection successful</p>";
    fclose($fp);
} else {
    echo "<p class='error'>✗ Port 587 BLOCKED - Connection failed<br>";
    echo "Error: $errstr ($errno)</p>";
}

// 3. OpenSSL Check
echo "<div class='box'><h2>3. SSL/TLS Support</h2>";
if (extension_loaded('openssl')) {
    echo "<p class='success'>✓ OpenSSL extension is loaded</p>";
} else {
    echo "<p class='error'>✗ OpenSSL extension NOT loaded</p>";
}
echo "</div>";

// 4. Check Mail Configuration
echo "<div class='box'><h2>4. Server Mail Configuration</h2>";
echo "SMTP Setting: " . ini_get('SMTP') . "<br>";
echo "SMTP Port: " . ini_get('smtp_port') . "<br>";
echo "Sendmail Path: " . ini_get('sendmail_path') . "<br>";
echo "</div>";

// 5. Test PHPMailer
echo "<div class='box'><h2>5. PHPMailer Test</h2>";

if (file_exists("PHPMailer/PHPMailer/PHPMailer.php")) {
    require_once "PHPMailer/PHPMailer/PHPMailer.php";
    require_once "PHPMailer/PHPMailer/Exception.php";
    require_once "PHPMailer/PHPMailer/SMTP.php";
    
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'dd2321155@gmail.com';
        $mail->Password = 'kgyzhrffhbsvauig';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        $mail->setFrom('dd2321155@gmail.com', 'Test');
        $mail->addAddress('allenvon974@gmail.com');
        $mail->isHTML(true);
        $mail->Subject = 'Hostcreed Server Test - ' . date('Y-m-d H:i:s');
        $mail->Body = '<h2>Email Configuration Test</h2><p>This is a test email from your Hostcreed server.</p>';
        
        if ($mail->send()) {
            echo "<p class='success'>✓ TEST EMAIL SENT SUCCESSFULLY!<br>";
            echo "To: allenvon974@gmail.com<br>";
            echo "Time: " . date('Y-m-d H:i:s') . "</p>";
        } else {
            echo "<p class='error'>✗ Email sending failed<br>";
            echo "Error: " . $mail->ErrorInfo . "</p>";
        }
    } catch (Exception $e) {
        echo "<p class='error'>✗ PHPMailer Error: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p class='error'>✗ PHPMailer library not found in expected location</p>";
}
echo "</div>";

// 6. Recommendations
echo "<div class='box'><h2>6. Possible Solutions</h2>";
echo "<h3>If Port 587 is BLOCKED:</h3>";
echo "<ol>";
echo "<li><strong>Contact Hostcreed Support</strong> - Ask them to enable SMTP port 587 or 465</li>";
echo "<li><strong>Use Hostcreed's Mail Server</strong> - They may provide their own SMTP server</li>";
echo "<li><strong>Ask for Specific Settings</strong>:<br>";
echo "   - SMTP Host<br>";
echo "   - SMTP Port<br>";
echo "   - SMTP Username<br>";
echo "   - SMTP Password (if different from cPanel credentials)</li>";
echo "</ol>";
echo "</div>";

// 7. Alternative - Use Local Mail Function
echo "<div class='box'><h2>7. Alternative: Use PHP's mail() Function</h2>";
echo "<p>If SMTP is blocked, Hostcreed may support the local <code>mail()</code> function.<br>";
echo "Contact support to ask if this is available.</p>";
echo "</div>";

// 8. Hostcreed-Specific Info
echo "<div class='box'><h2>8. Action Items</h2>";
echo "<ol>";
echo "<li>Run this diagnostic on your server: Visit <code>hostcreed.com/syncwalletnew/diagnostic.php</code></li>";
echo "<li>Check the results above</li>";
echo "<li>If port 587 is blocked, contact Hostcreed support with this information</li>";
echo "<li>Get their specific SMTP configuration</li>";
echo "<li>Update sync.php with their settings</li>";
echo "</ol>";
echo "</div>";

echo "</body></html>";
?>
