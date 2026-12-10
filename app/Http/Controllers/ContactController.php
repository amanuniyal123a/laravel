<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email|max:150',
            'phone' => [
                'required',
                'string',
                'max:20',
                'regex:/^[0-9+\-\s()]{7,20}$/',
            ],
            'message' => 'required|string|min:10|max:3000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please check your details.',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();

        try {
            $apiKey = config('services.brevo.key');

            $senderEmail = config('mail.from.address');
            $senderName = config('mail.from.name', 'Aman Uniyal');

            if (!$apiKey || !$senderEmail) {
                throw new \Exception('Brevo API key or sender email is missing.');
            }

            $brevo = Http::withHeaders([
                'api-key' => $apiKey,
                'accept' => 'application/json',
            ])->timeout(20);

            // 1. Admin notification
            $adminBody = "
New Portfolio Contact Enquiry

Name: {$data['name']}
Email: {$data['email']}
Phone: {$data['phone']}

Message:
{$data['message']}

Submitted At: " . now()->format('d M Y, h:i A');

            $adminResponse = $brevo->post(
                'https://api.brevo.com/v3/smtp/email',
                [
                    'sender' => [
                        'name' => $senderName,
                        'email' => $senderEmail,
                    ],
                    'to' => [
                        [
                            'email' => 'amanuniyal45@gmail.com',
                            'name' => 'Aman Uniyal',
                        ],
                    ],
                    'replyTo' => [
                        'email' => $data['email'],
                        'name' => $data['name'],
                    ],
                    'subject' => 'New Portfolio Enquiry - ' . $data['name'],
                    'textContent' => $adminBody,
                ]
            );

            $adminResponse->throw();

            // 2. Visitor confirmation email
            $visitorBody = "
Hi {$data['name']},

Thank you for reaching out through my portfolio website.

I have successfully received your message and appreciate you taking the time to contact me.

I'll review your enquiry and get back to you shortly.

Best regards,
Aman Uniyal
PHP Laravel Backend Developer
";

            $visitorResponse = $brevo->post(
                'https://api.brevo.com/v3/smtp/email',
                [
                    'sender' => [
                        'name' => $senderName,
                        'email' => $senderEmail,
                    ],
                    'to' => [
                        [
                            'email' => $data['email'],
                            'name' => $data['name'],
                        ],
                    ],
                    'subject' => 'Thank You for Contacting Me!',
                    'textContent' => $visitorBody,
                ]
            );

            $visitorResponse->throw();

            return response()->json([
                'success' => true,
                'message' => 'Thank you! Your message has been sent successfully.'
            ]);

        } catch (\Throwable $e) {

            Log::error('Brevo contact email failed', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to send your message right now. Please try again later.'
            ], 500);
        }
    }
}
