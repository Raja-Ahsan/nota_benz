<?php

namespace App\Http\Controllers;

use App\Mail\NewsletterSubscribedAdminMail;
use App\Mail\NewsletterWelcomeMail;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NewsletterController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $email = strtolower(trim($validated['email']));

        $existing = NewsletterSubscriber::query()->where('email', $email)->first();

        if ($existing) {
            if ($existing->status !== 'active') {
                $existing->update(['status' => 'active']);
            }

            return response()->json([
                'success' => true,
                'message' => __('You\'re already on the list — welcome back.'),
            ]);
        }

        $subscriber = NewsletterSubscriber::create([
            'email' => $email,
            'status' => 'active',
        ]);

        try {
            Mail::to($subscriber->email)->send(new NewsletterWelcomeMail($subscriber));

            $adminTo = setting('contact_email') ?: config('mail.from.address');
            if (filled($adminTo)) {
                Mail::to($adminTo)->send(new NewsletterSubscribedAdminMail($subscriber));
            }
        } catch (\Throwable $e) {
            Log::error('Newsletter subscribe mail failed', [
                'subscriber_id' => $subscriber->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => __('You\'re saved on the list, but confirmation email could not be sent. Please try again later.'),
            ], 502);
        }

        return response()->json([
            'success' => true,
            'message' => __('You\'re in — welcome to the Inner Circle.'),
        ]);
    }
}
