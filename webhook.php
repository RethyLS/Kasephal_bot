<?php
$telegramToken = '8317211368:AAHgRlEO9VrxPOGVODgmNbQV3GCOqvp7oXU';
$data = json_decode(file_get_contents('php://input'), true);

$customer = $data['customer']['first_name'] ?? '';
$total = $data['total_price'] ?? '';
$message = "🛒 New Checkout!\nCustomer: $customer\nTotal: $$total";

$users = file('users.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
foreach ($users as $chatId) {
    file_get_contents("https://api.telegram.org/bot$telegramToken/sendMessage?chat_id=$chatId&text=" . urlencode($message));
}

http_response_code(200);
echo "OK";
?>
