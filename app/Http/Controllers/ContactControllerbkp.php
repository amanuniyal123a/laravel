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
New Contact Enquiry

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

     public function sendLoveResponse(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'recipient' => 'required|string|max:100',
            'sender'    => 'required|string|max:100',
            'response'  => 'required|string|max:120',
            'slide'     => 'nullable|string|max:120',
            'note'      => 'required|string|min:2|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please write a short note before sending.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        try {
            $apiKey      = config('services.brevo.key');
            $senderEmail = config('mail.from.address');
            $senderName  = config('mail.from.name', 'Aman Uniyal');

            if (!$apiKey || !$senderEmail) {
                throw new \Exception('Brevo API key or sender email is missing.');
            }

            $recipient   = $data['recipient'];
            $sender      = $data['sender'];
            $action      = $data['response'];
            $slide       = $data['slide'] ?? 'finale-note';
            $note        = trim($data['note']);
            $submittedAt = now()->format('d M Y, h:i A');

            $textBody = "New Card Response\n\n"
                . "Recipient: {$recipient}\n"
                . "From: {$sender}\n"
                . "Action: {$action}\n"
                . "Slide: {$slide}\n\n"
                . "Custom Note:\n{$note}\n\n"
                . "Submitted At: {$submittedAt}";

            $escapedNote = nl2br(e($note));
            $htmlBody = '<h3>New Card Response</h3>'
                . '<p><strong>Recipient:</strong> ' . e($recipient) . '<br>'
                . '<strong>From:</strong> ' . e($sender) . '<br>'
                . '<strong>Action:</strong> ' . e($action) . '<br>'
                . '<strong>Slide:</strong> ' . e($slide) . '</p>'
                . '<p><strong>Custom Note:</strong><br>' . $escapedNote . '</p>'
                . '<p><small>Submitted At: ' . e($submittedAt) . '</small></p>';

            $response = Http::withHeaders([
                'api-key' => $apiKey,
                'accept'  => 'application/json',
            ])->timeout(20)->post(
                'https://api.brevo.com/v3/smtp/email',
                [
                    'sender' => [
                        'name'  => $senderName,
                        'email' => $senderEmail,
                    ],
                    'to' => [
                        [
                            'email' => 'amanuniyal45@gmail.com',
                            'name'  => 'Aman Uniyal',
                        ],
                    ],
                    'subject'     => 'Card Note from ' . $recipient,
                    'textContent' => $textBody,
                    'htmlContent' => $htmlBody,
                ]
            );

            $response->throw();

            return response()->json([
                'success' => true,
                'message' => 'Note sent.',
            ]);
        } catch (\Throwable $e) {
            Log::error('Brevo apology response email failed', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to send note right now.',
            ], 500);
        }
    }
}
