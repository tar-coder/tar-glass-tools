<?php
$output = "";
$qr_url = "";
$count_info = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $text = $_POST["text"] ?? "";
    $action = $_POST["action"] ?? "";

    if ($action == "url_enc") {
        $output = urlencode($text);
    } elseif ($action == "url_dec") {
        $output = urldecode($text);
    } elseif ($action == "count") {
        $chars = mb_strlen($text, 'UTF-8');
        $words = count(preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY));
        $count_info = "စာလုံးအရေအတွက်: $chars လုံး | စကားလုံး: $words လုံး";
    } elseif ($action == "qr" && trim($text) !== "") {
        $qr_url = "https://qrserver.com" . urlencode($text);
    }
}
?>
<!DOCTYPE html>
<html lang="my">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TAR-CODER Glass Web Tools</title>
    <style>
        * { box-sizing: border-box; font-family: sans-serif; }
        body {
            margin: 0; min-height: 100vh; padding: 20px;
            display: flex; justify-content: center; align-items: center;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            color: #fff; overflow-x: hidden;
        }
        /* နောက်ခံ ရောင်စုံအဝိုင်းလေးများ (Transparent Effect ပိုပေါ်စေရန်) */
        .circle1, .circle2 {
            position: fixed; border-radius: 50%; z-index: 0; filter: blur(60px);
        }
        .circle1 { width: 250px; height: 250px; background: #00d2ff; top: 10%; left: -50px; opacity: 0.5; }
        .circle2 { width: 280px; height: 280px; background: #ff007f; bottom: 10%; right: -50px; opacity: 0.45; }

        /* မှန်သားအကြည် Glass Card ဒီဇိုင်း */
        .glass-card {
            position: relative; z-index: 1; width: 100%; max-width: 480px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 20px; padding: 24px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.37);
        }
        h2 { text-align: center; margin: 0 0 5px; letter-spacing: 1px; text-shadow: 0 2px 4px rgba(0,0,0,0.3); }
        .clock { text-align: center; font-size: 13px; color: #a8edea; margin-bottom: 18px; }
        textarea {
            width: 100%; height: 90px; padding: 12px; border-radius: 12px;
            background: rgba(0, 0, 0, 0.25); color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.2); outline: none; resize: none;
        }
        textarea::placeholder { color: rgba(255, 255, 255, 0.6); }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 14px; }
        button {
            padding: 12px; border-radius: 12px; border: 1px solid rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.15); color: #fff;
            font-weight: bold; cursor: pointer; transition: 0.2s;
        }
        button:hover { background: rgba(255, 255, 255, 0.3); transform: translateY(-2px); }
        .result-box {
            margin-top: 18px; padding: 14px; border-radius: 12px;
            background: rgba(0, 0, 0, 0.3); border: 1px solid rgba(255, 255, 255, 0.15);
            word-break: break-all; text-align: center;
        }
        .qr-img { margin-top: 10px; border-radius: 10px; border: 4px solid rgba(255,255,255,0.8); }
    </style>
</head>
<body>
    <div class="circle1"></div>
    <div class="circle2"></div>

    <div class="glass-card">
        <h2>💎 TAR-CODER Glass Tools</h2>
        <div class="clock" id="liveClock">Loading time...</div>

        <form method="POST">
            <textarea name="text" placeholder="စာသား သို့မဟုတ် Website Link ရိုက်ထည့်ပါ..."></textarea>
            <div class="grid">
                <button type="submit" name="action" value="qr">📱 QR Code ထုတ်မည်</button>
                <button type="submit" name="action" value="count">🔢 စာလုံးရေတွက်မည်</button>
                <button type="submit" name="action" value="url_enc">🔗 URL Encode</button>
                <button type="submit" name="action" value="url_dec">🔓 URL Decode</button>
            </div>
        </form>

        <?php if ($output !== "" || $count_info !== "" || $qr_url !== ""): ?>
        <div class="result-box">
            <?php if ($count_info): ?>
                <div><?= htmlspecialchars($count_info) ?></div>
            <?php endif; ?>
            <?php if ($output): ?>
                <code><?= htmlspecialchars($output) ?></code>
            <?php endif; ?>
            <?php if ($qr_url): ?>
                <div>QR Code အဆင်သင့်ဖြစ်ပါပြီ 👇</div>
                <img src="<?= htmlspecialchars($qr_url) ?>" class="qr-img" alt="QR Code">
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>

    <script>
        setInterval(() => {
            document.getElementById('liveClock').innerText = new Date().toLocaleString();
        }, 1000);
    </script>
</body>
</html>
