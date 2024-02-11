<?php 
require_once '../../../../../../../vendor/autoload.php';

use Infobip\Api\SmsApi;
use Infobip\Configuration;
use Infobip\Model\SmsAdvancedTextualRequest;
use Infobip\Model\SmsDestination;
use Infobip\Model\SmsTextualMessage;

$BASE_URL = "rg4zll.api.infobip.com";
$API_KEY = "22528c478606f87462f904ed6d2b2600-148f1db2-1f92-4b23-a779-e3786e61a9f2";

$SENDER = "Everdev";
$RECIPIENT = $contact;

$MESSAGE_TEXT = "Dear $user,\n\nYour event $event_name on $original_date may be affected due to a school event.\nWe're working on a new schedule and will update you soon.\n\nQuestions? Please contact us. \n\nRegards,\nEverdevTeam";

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
