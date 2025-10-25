<?php
$telegramToken = '8317211368:AAHgRlEO9VrxPOGVODgmNbQV3GCOqvp7oXU';
$update = json_decode(file_get_contents("php://input"), true);
$chatId = $update['message']['chat']['id'] ?? '';
$text = $update['message']['text'] ?? '';

if ($text == '/start') {
    // save user id if not already saved
    $users = file('users.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (!in_array($chatId, $users)) {
        file_put_contents("users.txt", $chatId . PHP_EOL, FILE_APPEND);
    }
    $msg = "✅ You’re now subscribed for checkout notifications!";
    file_get_contents("https://api.telegram.org/bot$telegramToken/sendMessage?chat_id=$chatId&text=" . urlencode($msg));
}
?>
