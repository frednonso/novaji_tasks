<?php

define('GEMINI_API_KEY', 'YOUR_API_KEY');


define('GEMINI_API_URL', 'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent');


function callGeminiAPI($question) {
    $url = GEMINI_API_URL . '?key=' . GEMINI_API_KEY;
    
    
    $data = [
        'contents' => [
            [
                'parts' => [
                    [
                        'text' => $question
                    ]
                ]
            ]
        ]
    ];
    
    
    $ch = curl_init($url);
    
    
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    
    
    $response = curl_exec($ch);
    
    
    if (curl_errno($ch)) {
        $error = curl_error($ch);
        curl_close($ch);
        return ['error' => $error];
    }
    
    
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    
    $responseData = json_decode($response, true);
    
    if ($httpCode !== 200) {
        return [
            'error' => 'API request failed',
            'http_code' => $httpCode,
            'response' => $responseData
        ];
    }
    
    return $responseData;
}


function extractAnswer($response) {
    if (isset($response['error'])) {
        return "Error: " . json_encode($response['error']);
    }
    
    if (isset($response['candidates'][0]['content']['parts'][0]['text'])) {
        return $response['candidates'][0]['content']['parts'][0]['text'];
    }
    
    return "Unable to extract answer from response.";
}


echo "<!DOCTYPE html>\n";
echo "<html lang='en'>\n";
echo "<head>\n";
echo "    <meta charset='UTF-8'>\n";
echo "    <meta name='viewport' content='width=device-width, initial-scale=1.0'>\n";
echo "    <title>Gemini API - Question & Answer</title>\n";
echo "    <style>\n";
echo "        body {\n";
echo "            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;\n";
echo "            max-width: 900px;\n";
echo "            margin: 50px auto;\n";
echo "            padding: 20px;\n";
echo "            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);\n";
echo "            min-height: 100vh;\n";
echo "        }\n";
echo "        .container {\n";
echo "            background: white;\n";
echo "            border-radius: 15px;\n";
echo "            padding: 40px;\n";
echo "            box-shadow: 0 10px 40px rgba(0,0,0,0.2);\n";
echo "        }\n";
echo "        h1 {\n";
echo "            color: #667eea;\n";
echo "            text-align: center;\n";
echo "            margin-bottom: 30px;\n";
echo "            font-size: 2.5em;\n";
echo "        }\n";
echo "        .question-box {\n";
echo "            background: #f8f9fa;\n";
echo "            border-left: 5px solid #667eea;\n";
echo "            padding: 20px;\n";
echo "            margin: 20px 0;\n";
echo "            border-radius: 5px;\n";
echo "        }\n";
echo "        .question-label {\n";
echo "            font-weight: bold;\n";
echo "            color: #667eea;\n";
echo "            font-size: 1.2em;\n";
echo "            margin-bottom: 10px;\n";
echo "        }\n";
echo "        .question-text {\n";
echo "            font-size: 1.1em;\n";
echo "            color: #333;\n";
echo "        }\n";
echo "        .answer-box {\n";
echo "            background: #e8f4f8;\n";
echo "            border-left: 5px solid #28a745;\n";
echo "            padding: 20px;\n";
echo "            margin: 20px 0;\n";
echo "            border-radius: 5px;\n";
echo "            line-height: 1.8;\n";
echo "        }\n";
echo "        .answer-label {\n";
echo "            font-weight: bold;\n";
echo "            color: #28a745;\n";
echo "            font-size: 1.2em;\n";
echo "            margin-bottom: 10px;\n";
echo "        }\n";
echo "        .answer-text {\n";
echo "            color: #333;\n";
echo "            white-space: pre-wrap;\n";
echo "        }\n";
echo "        .error {\n";
echo "            background: #f8d7da;\n";
echo "            border-left: 5px solid #dc3545;\n";
echo "            color: #721c24;\n";
echo "            padding: 20px;\n";
echo "            margin: 20px 0;\n";
echo "            border-radius: 5px;\n";
echo "        }\n";
echo "        .loading {\n";
echo "            text-align: center;\n";
echo "            color: #667eea;\n";
echo "            font-size: 1.2em;\n";
echo "            margin: 20px 0;\n";
echo "        }\n";
echo "        .footer {\n";
echo "            text-align: center;\n";
echo "            margin-top: 30px;\n";
echo "            color: #666;\n";
echo "            font-size: 0.9em;\n";
echo "        }\n";
echo "    </style>\n";
echo "</head>\n";
echo "<body>\n";
echo "    <div class='container'>\n";
echo "        <h1>🤖 Google Gemini API Integration</h1>\n";


$question = "Who is Donald Trump?";

echo "        <div class='question-box'>\n";
echo "            <div class='question-label'>📝 Question:</div>\n";
echo "            <div class='question-text'>" . htmlspecialchars($question) . "</div>\n";
echo "        </div>\n";


if (GEMINI_API_KEY === 'YOUR_API_KEY') {
    echo "        <div class='error'>\n";
    echo "            <strong>⚠️ Error:</strong> Please replace 'YOUR_API_KEY' with your actual Gemini API key in the PHP file.\n";
    echo "            <br><br>\n";
    echo "            <strong>How to get your API key:</strong>\n";
    echo "            <ol>\n";
    echo "                <li>Visit <a href='https://makersuite.google.com/app/apikey' target='_blank'>Google AI Studio</a></li>\n";
    echo "                <li>Sign in with your Google account</li>\n";
    echo "                <li>Click 'Get API Key' or 'Create API Key'</li>\n";
    echo "                <li>Copy the generated API key</li>\n";
    echo "                <li>Replace 'YOUR_API_KEY' in this file with your actual key</li>\n";
    echo "            </ol>\n";
    echo "        </div>\n";
} else {
    echo "        <div class='loading'>⏳ Calling Gemini API...</div>\n";
    
    
    $response = callGeminiAPI($question);
    
    
    $answer = extractAnswer($response);
    
    echo "        <div class='answer-box'>\n";
    echo "            <div class='answer-label'>💡 Answer from Gemini:</div>\n";
    echo "            <div class='answer-text'>" . nl2br(htmlspecialchars($answer)) . "</div>\n";
    echo "        </div>\n";
    
    
}

echo "        <div class='footer'>\n";
echo "            Powered by Google Gemini API | " . date('Y-m-d H:i:s') . "\n";
echo "        </div>\n";
echo "    </div>\n";
echo "</body>\n";
echo "</html>\n";
?>
