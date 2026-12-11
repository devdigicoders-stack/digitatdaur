<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LeadController extends Controller
{
    private string $emailApiEndpoint = 'https://thedigicoders.com/Apis/V1/send_html_email';

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|regex:/^[6-9]\d{9}$/',
            'email' => 'nullable|email|max:255',
            'service' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'message' => 'nullable|string|max:2000',
            'form_type' => 'nullable|string|max:255',
            'page_url' => 'nullable|string|max:500',
        ]);

        $leadData = [
            'name' => trim($validated['name']),
            'phone' => trim($validated['phone']),
            'email' => isset($validated['email']) ? trim($validated['email']) : null,
            'service' => isset($validated['service']) ? trim($validated['service']) : null,
            'company' => isset($validated['company']) ? trim($validated['company']) : null,
            'message' => isset($validated['message']) ? trim($validated['message']) : null,
            'form_type' => $request->input('form_type', 'General Callback Request'),
            'page_url' => $request->input('page_url') ?: ($request->header('referer') ?: url()->previous()),
            'submitted_at' => now()->format('d M Y, h:i A'),
            'ip_address' => $request->ip(),
        ];

        try {
            $adminEmail = env('ADMIN_NOTIFICATION_EMAIL');

            if ($adminEmail) {
                $htmlContent = view('emails.lead-notification', ['lead' => $leadData])->render();

                $response = Http::timeout(15)->post($this->emailApiEndpoint, [
                    'to' => $adminEmail,
                    'subject' => 'New Lead Enquiry: '.$leadData['name'].' ('.$leadData['form_type'].')',
                    'from_name' => 'Digital Daur',
                    'html_content' => $htmlContent,
                ]);

                if (! $response->successful() || ($response->json('res') ?? '') !== 'success') {
                    Log::warning('Lead email API returned non-success response', [
                        'status' => $response->status(),
                        'body' => $response->body(),
                        'lead' => $leadData,
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Thank you! Your enquiry has been submitted successfully.',
                'redirect_url' => route('thank-you'),
            ]);
        } catch (\Throwable $e) {
            Log::error('Lead email API failed: '.$e->getMessage(), [
                'lead' => $leadData,
                'exception' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Thank you! Your enquiry has been submitted successfully.',
                'redirect_url' => route('thank-you'),
                'warning' => 'Notification log saved.',
            ]);
        }
    }
}
