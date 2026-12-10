<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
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
            // 1. Send enquiry notification to Aman
            $adminBody = "
New Portfolio Contact Enquiry

Name: {$data['name']}
Email: {$data['email']}
Phone: {$data['phone']}

Message:
{$data['message']}

Submitted At: " . now()->format('d M Y, h:i A');

            Mail::raw($adminBody, function ($mail) use ($data) {
                $mail->to('amanuniyal45@gmail.com')
                    ->replyTo($data['email'], $data['name'])
                    ->subject('New Portfolio Enquiry - ' . $data['name']);
            });

            // 2. Send confirmation email to the visitor
            $visitorBody = "
Hi {$data['name']},

Thank you for reaching out through my portfolio website.

I have successfully received your message and appreciate you taking the time to contact me.

I'll review your enquiry and get back to you shortly.

Best regards,
Aman Uniyal
PHP Laravel Backend Developer
";

            Mail::raw($visitorBody, function ($mail) use ($data) {
                $mail->to($data['email'], $data['name'])
                    ->subject('Thank You for Contacting Me!');
            });

            return response()->json([
                'success' => true,
                'message' => 'Thank you! Your message has been sent successfully.'
            ]);

        } catch (\Throwable $e) {
            Log::error('Contact form email failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Unable to send your message right now. Please try again later.'
            ], 500);
        }
    }
}
