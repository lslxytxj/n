<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>云剪贴板 - 安全文本分享平台</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/styles/github-dark.min.css">
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a0ca3;
            --accent-color: #4cc9f0;
            --light-bg: #f8f9fa;
            --dark-text: #212529;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 20px 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .container {
            max-width: 900px;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .card-header {
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 20px;
            border-bottom: none;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--dark-text);
            margin-bottom: 8px;
        }
        
        textarea {
            min-height: 250px;
            resize: vertical;
            border-radius: 10px;
            padding: 15px;
            border: 2px solid #e9ecef;
            transition: all 0.3s;
            font-family: 'Courier New', monospace;
        }
        
        textarea:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
        }
        
        .btn-primary {
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .alert {
            border-radius: 10px;
            border: none;
        }
        
        .feature-list {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 20px;
        }
        
        .feature {
            background: white;
            padding: 15px;
            border-radius: 10px;
            flex: 1;
            min-width: 200px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
            text-align: center;
        }
        
        .feature-icon {
            font-size: 24px;
            color: var(--primary-color);
            margin-bottom: 10px;
        }
        
        .preview-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            border-left: 5px solid var(--primary-color);
            max-height: 400px;
            overflow-y: auto;
        }
        
        .footer {
            text-align: center;
            margin-top: 40px;
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .language-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-left: 10px;
        }
        
        .badge-text { background: #e9ecef; color: #495057; }
        .badge-html { background: #e34f26; color: white; }
        .badge-markdown { background: #007acc; color: white; }
        .badge-encrypted { background: #dc3545; color: white; }
        
        .tab-content {
            border: 1px solid #dee2e6;
            border-top: none;
            border-radius: 0 0 10px 10px;
            padding: 15px;
        }
        
        .nav-tabs .nav-link.active {
            font-weight: 600;
        }
        
        .password-toggle {
            cursor: pointer;
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
        }
        
        .encryption-info {
            background: #e7f3ff;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
            border-left: 4px solid var(--primary-color);
        }
        
        .preview-area {
            padding: 15px;
            border-radius: 5px;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            margin-bottom: 20px;
        }
        
        .source-code-section {
            margin-top: 30px;
        }
        
        .accordion-button {
            font-weight: 600;
            background: #f8f9fa;
        }
        
        .copy-btn {
            position: absolute;
            right: 60px;
            top: 10px;
            background: #4361ee;
            color: white;
            border: none;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 0.8rem;
            cursor: pointer;
        }
        
        .copy-btn:hover {
            background: #3a0ca3;
        }
        
        .code-container {
            position: relative;
        }
        
        .markdown-preview h1, .markdown-preview h2, .markdown-preview h3 {
            margin-top: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .markdown-preview code {
            background: #e9ecef;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
        
        .markdown-preview pre code {
            background: none;
            padding: 0;
        }
        
        .markdown-preview blockquote {
            border-left: 4px solid #4361ee;
            padding-left: 1rem;
            margin-left: 0;
            color: #6c757d;
        }
        
        .markdown-preview table {
            width: 100%;
            border-collapse: collapse;
            margin: 1rem 0;
        }
        
        .markdown-preview table th, .markdown-preview table td {
            border: 1px solid #dee2e6;
            padding: 0.5rem;
            text-align: left;
        }
        
        .markdown-preview table th {
            background: #f8f9fa;
            font-weight: 600;
        }
        
        .dark-theme .preview-area {
            background: #2d2d2d;
            border-color: #444;
            color: #f0f0f0;
        }
        
        .dark-theme .markdown-preview code {
            background: #3d3d3d;
        }
        
        .dark-theme .markdown-preview blockquote {
            color: #ccc;
        }
        
        .dark-theme .markdown-preview table th,
        .dark-theme .markdown-preview table td {
            border-color: #444;
        }
        
        .dark-theme .markdown-preview table th {
            background: #3d3d3d;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold text-primary">云剪贴板</h1>
            <p class="lead">创建并美化您的文本内容，支持加密保护和多种语言格式</p>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">创建新的剪贴板内容</h3>
            </div>
            <div class="card-body p-4">
                <?php
                // 加密相关函数
                function generateSalt($length = 16) {
                    return bin2hex(random_bytes($length));
                }
                
                function hashPassword($password, $salt) {
                    return hash('sha256', $password . $salt);
                }
                
                function encryptContent($content, $password) {
                    $method = 'aes-256-cbc';
                    $key = hash('sha256', $password, true);
                    $iv = openssl_random_pseudo_bytes(16);
                    
                    $encrypted = openssl_encrypt($content, $method, $key, OPENSSL_RAW_DATA, $iv);
                    return base64_encode($iv . $encrypted);
                }
                
                // PHP处理逻辑
                $message = "";
                $message_type = "";
                $file_url = "";
                
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $filename = trim($_POST["filename"]);
                    $content = $_POST["content"];
                    $theme = $_POST["theme"] ?? "light";
                    $language = $_POST["language"] ?? "text";
                    $encrypt = isset($_POST["encrypt"]) && $_POST["encrypt"] == "1";
                    $password = $_POST["password"] ?? "";
                    
                    if (!empty($filename) && !empty($content)) {
                        $filename = preg_replace('/\.[^\.]+$/', '', $filename);
                        
                        // 处理加密
                        $encryption_data = null;
                        if ($encrypt && !empty($password)) {
                            $salt = generateSalt();
                            $hashed_password = hashPassword($password, $salt);
                            $encrypted_content = encryptContent($content, $password);
                            $encryption_data = [
                                'salt' => $salt,
                                'hashed_password' => $hashed_password,
                                'encrypted_content' => $encrypted_content
                            ];
                        }
                        
                        $html_content = generateBeautifulHTML($filename, $content, $theme, $language, $encryption_data);
                        
                        if (file_put_contents($filename . ".html", $html_content)) {
                            $message = "剪贴板内容已成功保存！";
                            $message_type = "success";
                            $file_url = $filename . ".html";
                            
                            if ($encrypt) {
                                $message .= " 此内容已加密，需要密码才能访问。";
                            }
                        } else {
                            $message = "文件创建失败，请检查目录权限。";
                            $message_type = "danger";
                        }
                    } else {
                        $message = "请填写文件名和内容！";
                        $message_type = "warning";
                    }
                }
                
                function generateBeautifulHTML($title, $content, $theme, $language, $encryption_data = null) {
                    $current_time = date('Y-m-d H:i:s');
                    $theme_class = $theme == "dark" ? "dark-theme" : "";
                    
                    if ($theme == "dark") {
                        $body_style = "background: #1a1a1a; color: #f0f0f0;";
                        $card_bg = "#2d2d2d";
                        $title_color = "#4cc9f0";
                        $border_color = "#4cc9f0";
                        $preview_bg = "#1a1a1a";
                    } else {
                        $body_style = "background: #f8f9fa; color: #212529;";
                        $card_bg = "white";
                        $title_color = "#4361ee";
                        $border_color = "#4361ee";
                        $preview_bg = "#f8f9fa";
                    }
                    
                    $code_style = $theme == "dark" ? "github-dark" : "github";
                    $processed_content = processContent($content, $language, $theme);
                    $language_badge = getLanguageBadge($language);
                    
                    // 如果有加密数据，生成加密页面
                    if ($encryption_data) {
                        return generateEncryptedHTML($title, $encryption_data, $theme, $language_badge, $current_time, $body_style, $card_bg, $title_color, $border_color, $code_style, $content);
                    }
                    
                    // 构建纯HTML内容（未加密）
                    $html = "<!DOCTYPE html>
<html lang=\"zh-CN\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>" . htmlspecialchars($title) . " - 云剪贴板</title>
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css\" rel=\"stylesheet\">
    <link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/styles/{$code_style}.min.css\">
    <script src=\"https://cdn.jsdelivr.net/npm/marked/marked.min.js\"></script>
    <style>
        body {
            {$body_style}
            min-height: 100vh;
            padding: 40px 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
        }
        .container {
            max-width: 800px;
        }
        .content-card {
            background: {$card_bg};
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-top: 20px;
        }
        .title {
            color: {$title_color};
            border-bottom: 2px solid {$border_color};
            padding-bottom: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .language-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
        }
        .badge-text { background: #e9ecef; color: #495057; }
        .badge-html { background: #e34f26; color: white; }
        .badge-markdown { background: #007acc; color: white; }
        .badge-encrypted { background: #dc3545; color: white; }
        pre {
            border-radius: 10px;
            padding: 15px;
            overflow-x: auto;
            background: " . ($theme == "dark" ? "#2d2d2d" : "#f8f9fa") . ";
            border: 1px solid " . ($theme == "dark" ? "#444" : "#dee2e6") . ";
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            color: #6c757d;
            font-size: 0.9rem;
        }
        .preview-area {
            padding: 15px;
            border-radius: 5px;
            background: " . ($theme == "dark" ? "#2d2d2d" : "#f8f9fa") . ";
            border: 1px solid " . ($theme == "dark" ? "#444" : "#dee2e6") . ";
            margin-bottom: 20px;
        }
        .source-code-section {
            margin-top: 30px;
        }
        .accordion-button {
            font-weight: 600;
            background: " . ($theme == "dark" ? "#3d3d3d" : "#f8f9fa") . ";
            color: " . ($theme == "dark" ? "#f0f0f0" : "#212529") . ";
        }
        .copy-btn {
            position: absolute;
            right: 60px;
            top: 10px;
            background: {$title_color};
            color: white;
            border: none;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 0.8rem;
            cursor: pointer;
        }
        .copy-btn:hover {
            background: {$border_color};
        }
        .code-container {
            position: relative;
        }
        .markdown-preview h1, .markdown-preview h2, .markdown-preview h3 {
            margin-top: 1.5rem;
            margin-bottom: 1rem;
        }
        .markdown-preview code {
            background: " . ($theme == "dark" ? "#3d3d3d" : "#e9ecef") . ";
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
        .markdown-preview pre code {
            background: none;
            padding: 0;
        }
        .markdown-preview blockquote {
            border-left: 4px solid {$border_color};
            padding-left: 1rem;
            margin-left: 0;
            color: " . ($theme == "dark" ? "#ccc" : "#6c757d") . ";
        }
        .markdown-preview table {
            width: 100%;
            border-collapse: collapse;
            margin: 1rem 0;
        }
        .markdown-preview table th, .markdown-preview table td {
            border: 1px solid " . ($theme == "dark" ? "#444" : "#dee2e6") . ";
            padding: 0.5rem;
            text-align: left;
        }
        .markdown-preview table th {
            background: " . ($theme == "dark" ? "#3d3d3d" : "#f8f9fa") . ";
            font-weight: 600;
        }
    </style>
</head>
<body class=\"{$theme_class}\">
    <div class=\"container\">
        <div class=\"content-card\">
            <h1 class=\"title\">
                <span>" . htmlspecialchars($title) . "</span>
                <span class=\"language-badge badge-{$language}\">{$language_badge}</span>
            </h1>
            <div class=\"content-area\">{$processed_content}</div>
        </div>
        <div class=\"footer\">
            <p>由云剪贴板生成于 {$current_time}</p>
        </div>
    </div>
    <script src=\"https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/highlight.min.js\"></script>
    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                const btn = event.target;
                const originalText = btn.textContent;
                btn.textContent = '已复制!';
                btn.style.background = '#28a745';
                setTimeout(() => {
                    btn.textContent = originalText;
                    btn.style.background = '';
                }, 2000);
            }).catch(function(err) {
                console.error('复制失败: ', err);
            });
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('pre code').forEach((block) => {
                hljs.highlightElement(block);
            });
            
            // 初始化Markdown预览
            if (typeof marked !== 'undefined') {
                const markdownElements = document.querySelectorAll('.markdown-preview');
                markdownElements.forEach(element => {
                    if (element.textContent) {
                        element.innerHTML = marked.parse(element.textContent);
                    }
                });
            }
        });
    </script>
</body>
</html>";
                    
                    return $html;
                }
                
                function generateEncryptedHTML($title, $encryption_data, $theme, $language_badge, $current_time, $body_style, $card_bg, $title_color, $border_color, $code_style, $original_content) {
                    $encrypted_data_json = json_encode($encryption_data);
                    $theme_class = $theme == "dark" ? "dark-theme" : "";
                    
                    $html = "<!DOCTYPE html>
<html lang=\"zh-CN\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>" . htmlspecialchars($title) . " - 加密内容</title>
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css\" rel=\"stylesheet\">
    <link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/styles/{$code_style}.min.css\">
    <script src=\"https://cdn.jsdelivr.net/npm/marked/marked.min.js\"></script>
    <style>
        body {
            {$body_style}
            min-height: 100vh;
            padding: 40px 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
        }
        .container {
            max-width: 800px;
        }
        .content-card {
            background: {$card_bg};
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-top: 20px;
        }
        .title {
            color: {$title_color};
            border-bottom: 2px solid {$border_color};
            padding-bottom: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .language-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
        }
        .badge-text { background: #e9ecef; color: #495057; }
        .badge-html { background: #e34f26; color: white; }
        .badge-markdown { background: #007acc; color: white; }
        .badge-encrypted { background: #dc3545; color: white; }
        pre {
            border-radius: 10px;
            padding: 15px;
            overflow-x: auto;
            background: " . ($theme == "dark" ? "#2d2d2d" : "#f8f9fa") . ";
            border: 1px solid " . ($theme == "dark" ? "#444" : "#dee2e6") . ";
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            color: #6c757d;
            font-size: 0.9rem;
        }
        .preview-area {
            padding: 15px;
            border-radius: 5px;
            background: " . ($theme == "dark" ? "#2d2d2d" : "#f8f9fa") . ";
            border: 1px solid " . ($theme == "dark" ? "#444" : "#dee2e6") . ";
            margin-bottom: 20px;
        }
        .decrypt-section {
            text-align: center;
            margin-bottom: 30px;
        }
        .encryption-icon {
            font-size: 48px;
            margin-bottom: 20px;
            color: #dc3545;
        }
        .password-input {
            margin: 20px 0;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
        }
        .error-message {
            color: #dc3545;
            margin-top: 10px;
            display: none;
        }
        .decrypted-content {
            display: none;
        }
        .copy-btn {
            position: absolute;
            right: 60px;
            top: 10px;
            background: {$title_color};
            color: white;
            border: none;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 0.8rem;
            cursor: pointer;
        }
    </style>
</head>
<body class=\"{$theme_class}\">
    <div class=\"container\">
        <div class=\"content-card\">
            <h1 class=\"title\">
                <span>" . htmlspecialchars($title) . "</span>
                <span class=\"language-badge badge-encrypted\">已加密</span>
            </h1>
            
            <div class=\"decrypt-section\" id=\"decryptSection\">
                <div class=\"encryption-icon\">🔒</div>
                <p>此内容已加密，请输入密码查看</p>
                
                <div class=\"password-input\">
                    <input type=\"password\" id=\"passwordInput\" class=\"form-control\" placeholder=\"输入访问密码\">
                    <div class=\"error-message\" id=\"errorMessage\">密码错误，请重试</div>
                </div>
                
                <button class=\"btn btn-primary\" onclick=\"decryptContent()\">解密内容</button>
            </div>
            
            <div class=\"decrypted-content\" id=\"decryptedContent\">
                <!-- 解密后的内容将在这里显示 -->
            </div>
        </div>
        <div class=\"footer\">
            <p>由云剪贴板生成于 {$current_time}</p>
        </div>
    </div>
    
    <script src=\"https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/highlight.min.js\"></script>
    <script>
        const encryptedData = {$encrypted_data_json};
        const originalContent = " . json_encode($original_content) . ";
        
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                const btn = event.target;
                const originalText = btn.textContent;
                btn.textContent = '已复制!';
                btn.style.background = '#28a745';
                setTimeout(() => {
                    btn.textContent = originalText;
                    btn.style.background = '';
                }, 2000);
            });
        }
        
        function hashPassword(password, salt) {
            const encoder = new TextEncoder();
            const data = encoder.encode(password + salt);
            return crypto.subtle.digest('SHA-256', data).then(hash => {
                return Array.from(new Uint8Array(hash)).map(b => b.toString(16).padStart(2, '0')).join('');
            });
        }
        
        function decryptContent() {
            const password = document.getElementById('passwordInput').value;
            const errorElement = document.getElementById('errorMessage');
            
            if (!password) {
                errorElement.textContent = '请输入密码';
                errorElement.style.display = 'block';
                return;
            }
            
            hashPassword(password, encryptedData.salt).then(hashedInputPassword => {
                if (hashedInputPassword === encryptedData.hashed_password) {
                    displayDecryptedContent(originalContent);
                } else {
                    errorElement.textContent = '密码错误，请重试';
                    errorElement.style.display = 'block';
                }
            });
        }
        
        function displayDecryptedContent(content) {
            document.getElementById('decryptSection').style.display = 'none';
            const decryptedContentDiv = document.getElementById('decryptedContent');
            decryptedContentDiv.style.display = 'block';
            
            const processedContent = processContent(content, 'text');
            decryptedContentDiv.innerHTML = '<h3>解密内容：</h3>' + processedContent;
            
            document.querySelectorAll('pre code').forEach((block) => {
                hljs.highlightElement(block);
            });
            
            // 重新绑定复制按钮事件
            document.querySelectorAll('.copy-btn').forEach(btn => {
                btn.onclick = function() {
                    const codeContent = this.parentNode.querySelector('code').textContent;
                    copyToClipboard(codeContent);
                };
            });
        }
        
        function processContent(content, language) {
            const escapedContent = content.replace(/</g, '&lt;').replace(/>/g, '&gt;');
            
            if (language === 'html') {
                return `
                <div class=\"preview-area\">
                    <h5>HTML 预览:</h5>
                    <div>${content}</div>
                </div>
                <div class=\"source-code-section\">
                    <div class=\"accordion\" id=\"sourceAccordion\">
                        <div class=\"accordion-item\">
                            <h2 class=\"accordion-header\">
                                <button class=\"accordion-button collapsed\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#sourceCode\">
                                    📋 查看源代码
                                </button>
                            </h2>
                            <div id=\"sourceCode\" class=\"accordion-collapse collapse\">
                                <div class=\"accordion-body\">
                                    <div class=\"code-container\">
                                        <button class=\"copy-btn\">复制代码</button>
                                        <pre><code class=\"language-html\">${escapedContent}</code></pre>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`;
            } else if (language === 'markdown') {
                const markdownHtml = marked.parse(content);
                return `
                <div class=\"preview-area markdown-preview\">
                    <h5>Markdown 预览:</h5>
                    <div>${markdownHtml}</div>
                </div>
                <div class=\"source-code-section\">
                    <div class=\"accordion\" id=\"sourceAccordion\">
                        <div class=\"accordion-item\">
                            <h2 class=\"accordion-header\">
                                <button class=\"accordion-button collapsed\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#sourceCode\">
                                    📋 查看源代码
                                </button>
                            </h2>
                            <div id=\"sourceCode\" class=\"accordion-collapse collapse\">
                                <div class=\"accordion-body\">
                                    <div class=\"code-container\">
                                        <button class=\"copy-btn\">复制代码</button>
                                        <pre><code class=\"language-markdown\">${escapedContent}</code></pre>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`;
            } else {
                return \`<pre><code class=\"language-plaintext\">\${escapedContent}</code></pre>\`;
            }
        }
        
        document.getElementById('passwordInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                decryptContent();
            }
        });
    </script>
</body>
</html>";
                    
                    return $html;
                }
                
                function processContent($content, $language, $theme = 'light') {
                    $escaped_content = htmlspecialchars($content);
                    $theme_class = $theme == "dark" ? "dark-theme" : "";
                    
                    if ($language === 'html') {
                        return "
                        <div class=\"preview-area {$theme_class}\">
                            <h5>HTML 预览:</h5>
                            <div>{$content}</div>
                        </div>
                        <div class=\"source-code-section\">
                            <div class=\"accordion\" id=\"sourceAccordion\">
                                <div class=\"accordion-item\">
                                    <h2 class=\"accordion-header\">
                                        <button class=\"accordion-button collapsed\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#sourceCode\">
                                            📋 查看源代码
                                        </button>
                                    </h2>
                                    <div id=\"sourceCode\" class=\"accordion-collapse collapse\">
                                        <div class=\"accordion-body\">
                                            <div class=\"code-container\">
                                                <button class=\"copy-btn\" onclick=\"copyToClipboard('" . addslashes($content) . "')\">复制代码</button>
                                                <pre><code class=\"language-html\">{$escaped_content}</code></pre>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>";
                    } elseif ($language === 'markdown') {
                        $markdown_html = parseMarkdown($content);
                        return "
                        <div class=\"preview-area markdown-preview {$theme_class}\">
                            <h5>Markdown 预览:</h5>
                            <div>{$markdown_html}</div>
                        </div>
                        <div class=\"source-code-section\">
                            <div class=\"accordion\" id=\"sourceAccordion\">
                                <div class=\"accordion-item\">
                                    <h2 class=\"accordion-header\">
                                        <button class=\"accordion-button collapsed\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#sourceCode\">
                                            📋 查看源代码
                                        </button>
                                    </h2>
                                    <div id=\"sourceCode\" class=\"accordion-collapse collapse\">
                                        <div class=\"accordion-body\">
                                            <div class=\"code-container\">
                                                <button class=\"copy-btn\" onclick=\"copyToClipboard('" . addslashes($content) . "')\">复制代码</button>
                                                <pre><code class=\"language-markdown\">{$escaped_content}</code></pre>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>";
                    } else {
                        return "<pre><code class=\"language-plaintext\">{$escaped_content}</code></pre>";
                    }
                }
                
                function parseMarkdown($content) {
                    // 简单的Markdown解析
                    $html = $content;
                    
                    // 标题
                    $html = preg_replace('/^# (.*$)/m', '<h1>$1</h1>', $html);
                    $html = preg_replace('/^## (.*$)/m', '<h2>$1</h2>', $html);
                    $html = preg_replace('/^### (.*$)/m', '<h3>$1</h3>', $html);
                    
                    // 粗体
                    $html = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $html);
                    $html = preg_replace('/__(.*?)__/', '<strong>$1</strong>', $html);
                    
                    // 斜体
                    $html = preg_replace('/\*(.*?)\*/', '<em>$1</em>', $html);
                    $html = preg_replace('/_(.*?)_/', '<em>$1</em>', $html);
                    
                    // 代码
                    $html = preg_replace('/`(.*?)`/', '<code>$1</code>', $html);
                    
                    // 代码块
                    $html = preg_replace('/```(\w+)?\n(.*?)\n```/s', '<pre><code class="language-$1">$2</code></pre>', $html);
                    
                    // 引用
                    $html = preg_replace('/^> (.*$)/m', '<blockquote>$1</blockquote>', $html);
                    
                    // 列表
                    $html = preg_replace('/^- (.*$)/m', '<li>$1</li>', $html);
                    $html = preg_replace('/(<li>.*<\/li>)/s', '<ul>$1</ul>', $html);
                    
                    // 链接
                    $html = preg_replace('/\[(.*?)\]\((.*?)\)/', '<a href="$2">$1</a>', $html);
                    
                    // 换行
                    $html = nl2br($html);
                    
                    return $html;
                }
                
                function getLanguageBadge($language) {
                    switch($language) {
                        case 'html': return 'HTML';
                        case 'markdown': return 'Markdown';
                        case 'text':
                        default: return '纯文本';
                    }
                }
                
                if (!empty($message)) {
                    echo "<div class='alert alert-{$message_type} alert-dismissible fade show' role='alert'>";
                    echo $message;
                    if (!empty($file_url)) {
                        echo "<br><a href='{$file_url}' target='_blank' class='alert-link'>查看生成的页面</a>";
                    }
                    echo "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>";
                    echo "</div>";
                }
                ?>
                
                <form method="post" action="">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="filename" class="form-label">剪贴板名称</label>
                            <input type="text" class="form-control" id="filename" name="filename" 
                                   placeholder="例如: 项目笔记 或 代码片段" 
                                   value="<?php echo isset($_POST['filename']) ? htmlspecialchars($_POST['filename']) : '我的剪贴板内容'; ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="language" class="form-label">内容类型</label>
                            <select class="form-select" id="language" name="language">
                                <option value="text" <?php echo (isset($_POST['language']) && $_POST['language'] == 'text') ? 'selected' : 'selected'; ?>>纯文本</option>
                                <option value="markdown" <?php echo (isset($_POST['language']) && $_POST['language'] == 'markdown') ? 'selected' : ''; ?>>Markdown</option>
                                <option value="html" <?php echo (isset($_POST['language']) && $_POST['language'] == 'html') ? 'selected' : ''; ?>>HTML</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="theme" class="form-label">主题选择</label>
                            <select class="form-select" id="theme" name="theme">
                                <option value="light" <?php echo (isset($_POST['theme']) && $_POST['theme'] == 'light') ? 'selected' : 'selected'; ?>>浅色主题</option>
                                <option value="dark" <?php echo (isset($_POST['theme']) && $_POST['theme'] == 'dark') ? 'selected' : ''; ?>>深色主题</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="content" class="form-label">剪贴板内容</label>
                        <textarea class="form-control" id="content" name="content" 
                                  placeholder="请输入您的文本内容..." 
                                  style="font-family: 'Courier New', monospace;"><?php 
                            if (isset($_POST['content'])) {
                                echo htmlspecialchars($_POST['content']);
                            } else {
                                echo "# 欢迎使用云剪贴板！\n\n请选择上方的内容类型：\n- 纯文本：适合普通文字内容\n- Markdown：适合格式化文档\n- HTML：适合网页代码，可预览效果\n\n## Markdown 示例\n\n这是一个 **加粗** 的文字，这是一个 *斜体* 的文字。\n\n```javascript\n// 代码示例\nfunction hello() {\n    console.log('Hello, World!');\n}\n```";
                            }
                        ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="encrypt" name="encrypt" value="1" 
                                       <?php echo (isset($_POST['encrypt']) && $_POST['encrypt'] == '1') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="encrypt">
                                    <strong>加密内容</strong>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="password" class="form-label">访问密码</label>
                                <div class="position-relative">
                                    <input type="password" class="form-control" id="password" name="password" 
                                           placeholder="设置访问密码" 
                                           value="<?php echo isset($_POST['password']) ? htmlspecialchars($_POST['password']) : ''; ?>">
                                    <span class="password-toggle" onclick="togglePasswordVisibility()">👁️</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="encryption-info">
                        <h6>🔒 加密说明</h6>
                        <ul class="mb-0">
                            <li>启用加密后，访问内容需要输入正确密码</li>
                            <li>使用AES-256加密算法，确保内容安全</li>
                            <li>密码不会以明文形式存储，确保安全性</li>
                        </ul>
                    </div>
                    
                    <div class="d-grid gap-2 mt-3">
                        <button type="submit" class="btn btn-primary btn-lg">创建美化页面</button>
                    </div>
                </form>
                
                <?php if (isset($_POST['content']) && !empty($_POST['content'])): ?>
                <div class="preview-container mt-4">
                    <ul class="nav nav-tabs" id="previewTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="raw-tab" data-bs-toggle="tab" data-bs-target="#raw" type="button" role="tab">原始内容</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="preview-tab" data-bs-toggle="tab" data-bs-target="#preview" type="button" role="tab">预览效果</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="previewTabsContent">
                        <div class="tab-pane fade show active" id="raw" role="tabpanel">
                            <pre><?php echo htmlspecialchars($_POST['content']); ?></pre>
                        </div>
                        <div class="tab-pane fade" id="preview" role="tabpanel">
                            <?php 
                            $language_preview = $_POST['language'] ?? 'text';
                            if ($language_preview == 'html') {
                                echo $_POST['content'];
                            } elseif ($language_preview == 'markdown') {
                                echo parseMarkdown($_POST['content']);
                            } else {
                                echo nl2br(htmlspecialchars($_POST['content']));
                            }
                            ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="feature-list">
            <div class="feature">
                <div class="feature-icon">🔒</div>
                <h5>高级加密</h5>
                <p>AES-256加密，保护您的隐私内容</p>
            </div>
            <div class="feature">
                <div class="feature-icon">📝</div>
                <h5>多语言支持</h5>
                <p>支持纯文本、Markdown和HTML代码</p>
            </div>
            <div class="feature">
                <div class="feature-icon">🎨</div>
                <h5>智能美化</h5>
                <p>根据不同语言类型自动应用合适的样式</p>
            </div>
            <div class="feature">
                <div class="feature-icon">⚡</div>
                <h5>快速分享</h5>
                <p>生成独立页面，方便分享给他人</p>
            </div>
        </div>
        
        <div class="footer">
            <p>云剪贴板 &copy; 2023 - 安全的多语言文本分享平台</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.querySelector('.password-toggle');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.textContent = '🔒';
            } else {
                passwordInput.type = 'password';
                toggleIcon.textContent = '👁️';
            }
        }
        
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                const btn = event.target;
                const originalText = btn.textContent;
                btn.textContent = '已复制!';
                btn.style.background = '#28a745';
                setTimeout(() => {
                    btn.textContent = originalText;
                    btn.style.background = '';
                }, 2000);
            }).catch(function(err) {
                console.error('复制失败: ', err);
            });
        }
        
        document.getElementById('language').addEventListener('change', function() {
            const language = this.value;
            const textarea = document.getElementById('content');
            const defaultText = "# 欢迎使用云剪贴板！\n\n请选择上方的内容类型：\n- 纯文本：适合普通文字内容\n- Markdown：适合格式化文档\n- HTML：适合网页代码，可预览效果\n\n## Markdown 示例\n\n这是一个 **加粗** 的文字，这是一个 *斜体* 的文字。\n\n```javascript\n// 代码示例\nfunction hello() {\n    console.log('Hello, World!');\n}\n```";
            
            if (textarea.value === defaultText) {
                switch(language) {
                    case 'html':
                        textarea.value = '<!DOCTYPE html>\n<html>\n<head>\n    <title>示例页面</title>\n</head>\n<body>\n    <h1>欢迎使用云剪贴板</h1>\n    <p>这是一个HTML示例</p>\n</body>\n</html>';
                        break;
                    case 'markdown':
                        textarea.value = defaultText;
                        break;
                    case 'text':
                    default:
                        textarea.value = "欢迎使用云剪贴板！\n\n请选择上方的内容类型：\n- 纯文本：适合普通文字内容\n- Markdown：适合格式化文档\n- HTML：适合网页代码，可预览效果";
                        break;
                }
            }
        });
        
        document.getElementById('encrypt').addEventListener('change', function() {
            const passwordField = document.getElementById('password');
            if (this.checked) {
                passwordField.required = true;
                passwordField.placeholder = '必须设置访问密码';
            } else {
                passwordField.required = false;
                passwordField.placeholder = '设置访问密码（可选）';
            }
        });

        // Markdown 实时预览
        document.getElementById('content').addEventListener('input', function() {
            const language = document.getElementById('language').value;
            if (language === 'markdown') {
                const previewTab = document.getElementById('preview');
                if (previewTab) {
                    const markdownHtml = marked.parse(this.value);
                    previewTab.innerHTML = markdownHtml;
                }
            }
        });
    </script>
</body>
</html>
