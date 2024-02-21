<?php 
require_once '../../../../../../../vendor/autoload.php';

use Infobip\Api\SmsApi;
use Infobip\Configuration;
use Infobip\Model\SmsAdvancedTextualRequest;
use Infobip\Model\SmsDestination;
use Infobip\Model\SmsTextualMessage;

$BASE_URL = "rg4zll.api.infobip.com";
$API_KEY = "22528c478606f87462f904ed6d2b2600-148f1db2-1f92-4b23-a779-e3786e61a9f2";

$SENDER = "InfoSMS";
$RECIPIENT = $contact;
$MESSAGE_TEXT = "Dear $user,\n\nWe regret to inform you that your booking payment for the event '$event_name' has failed.\nWe understand that this inconvenience may cause disruption, and we apologize for any inconvenience.\nPlease review the payment details and ensure that there are sufficient funds or use an alternative payment method to complete the booking.\nQuestions? Please contact us.\n\nRegards,\nEverdev Team";

$configuration = new Configuration(host: $BASE_URL, apiKey: $API_KEY);
$sendSmsApi = new SmsApi(config: $configuration);
$destination = new SmsDestination(
    to: $RECIPIENT
);

$message = new SmsTextualMessage(destinations: [$destination], from: $SENDER, text: $MESSAGE_TEXT);
$request = new SmsAdvancedTextualRequest(messages: [$message]);
try {
    $smsResponse = $sendSmsApi->sendSmsMessage($request);

    echo $smsResponse->getBulkId() . PHP_EOL;

    foreach ($smsResponse->getMessages() ?? [] as $message) {
        echo sprintf('Message ID: %s, status: %s', $message->getMessageId(), $message->getStatus()?->getName()) . PHP_EOL;
    }
} catch (Throwable $apiException) {
    echo("HTTP Code: " . $apiException->getCode() . "\n");
}
