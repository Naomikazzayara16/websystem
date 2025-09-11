<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mailjet\Client;
use Mailjet\Resources;

class MailController extends Controller
{
    public static function sendMail($custom_id, $from_email, $from_name, $to_email, $to_name, $subject, $title, $content)
    {
        try {
            $firstname = strtok($to_name, " ");
            $mj = new Client(
                env('MAILJET_API_KEY'),
                env('MAILJET_SECRET_KEY'),
                true,
                ['version' => 'v3.1']
            );
            $body = [
                'Messages' => [
                    [
                        'From' => [
                            'Email' => $from_email,
                            'Name' => $from_name
                        ],
                        'To' => [
                            [
                                'Email' => $to_email,
                                'Name' => $to_name
                            ]
                        ],
                        'TemplateID' => $custom_id,
                        'TemplateLanguage' => true,
                        'Subject' => $subject,
                        'Variables' => json_decode('{
                            "title": "' . $title . '",
                            "firstname": "' . $firstname . '",
                            "content": "' . $content . '"
                        }', true)
                    ]
                ]
            ];
            $response = $mj->post(Resources::$Email, ['body' => $body]);

            if (!$response->success()) {
                return ResponseController::getResponse($response->getData(), $response->getStatus(), $response->getReasonPhrase());
            }

            return ResponseController::getResponse($response->getData(), $response->getStatus(), $response->getReasonPhrase());
        }
        catch (\Exception $e) {
            return ResponseController::getResponse(null, 500, 'Failed to sent email, please try again.');
        }
    }
}
