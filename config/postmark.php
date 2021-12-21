<?php

return [

    'postmark_api_token' => env('POSTMARK_API_TOKEN', NULL),
    'api_token' => env('POSTMARK_SERVER_API_TOKEN', NULL),
    'server_api_token' => env('POSTMARK_SERVER_API_TOKEN', NULL),
	'message_stream' => env('BATCH_MESSAGE_STREAM', NULL),
	'batch_test_email' => env('BATCH_TEST_EMAIL', 'asraful3161@gmail.com'),

];