<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendGridEmailService
{
    private $apiKey;
    private $baseUrl = 'https://api.sendgrid.com/v3/mail/send';

    public function __construct()
    {
        $this->apiKey = config('services.sendgrid.api_key', env('SENDGRID_API_KEY'));
    }

    public function sendEmail($to, $subject, $content, $fromEmail = null, $fromName = null)
    {
        $fromEmail = $fromEmail ?: config('mail.from.address');
        $fromName = $fromName ?: config('mail.from.name');

        $data = [
            'personalizations' => [
                [
                    'to' => [
                        [
                            'email' => $to,
                        ]
                    ],
                    'subject' => $subject
                ]
            ],
            'from' => [
                'email' => $fromEmail,
                'name' => $fromName
            ],
            'content' => [
                [
                    'type' => 'text/html',
                    'value' => $content
                ]
            ]
        ];

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json'
            ])->post($this->baseUrl, $data);

            if ($response->successful()) {
                Log::info('Email sent successfully via SendGrid', [
                    'to' => $to,
                    'subject' => $subject,
                    'status_code' => $response->status()
                ]);
                
                return [
                    'success' => true,
                    'message' => 'Email sent successfully',
                    'response' => $response->json()
                ];
            } else {
                Log::error('SendGrid email failed', [
                    'to' => $to,
                    'subject' => $subject,
                    'status_code' => $response->status(),
                    'response' => $response->body()
                ]);
                
                return [
                    'success' => false,
                    'message' => 'Failed to send email',
                    'error' => $response->body()
                ];
            }
        } catch (\Exception $e) {
            Log::error('SendGrid email exception', [
                'to' => $to,
                'subject' => $subject,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'Email service error',
                'error' => $e->getMessage()
            ];
        }
    }
}