<?php

namespace App\Http\Controllers;

use App\Mail\EnquiryReceivedMail;
use App\Models\Enquiry;
use App\Support\CmsPage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('screens.web.contact.index', [
            'sections' => CmsPage::sections('hello'),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $enquiry = Enquiry::create($validated);

        $to = setting('contact_email')
            ?: config('mail.from.address');

        if (filled($to)) {
            try {
                Mail::to($to)->send(new EnquiryReceivedMail($enquiry));
            } catch (\Throwable $e) {
                Log::error('Contact enquiry mail failed', [
                    'enquiry_id' => $enquiry->id,
                    'error' => $e->getMessage(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => __('Your message was saved, but email could not be sent. Please try again later.'),
                ], 502);
            }
        }

        return response()->json([
            'success' => true,
            'message' => __('Thank you — your message has been sent.'),
        ]);
    }
}
