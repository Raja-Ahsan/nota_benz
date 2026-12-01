<?php

namespace App\Mail;

use App\Models\Enquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EnquiryReceivedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Enquiry $enquiry) {}

    public function envelope(): Envelope
    {
        $subject = filled($this->enquiry->subject)
            ? __('New enquiry: :subject', ['subject' => $this->enquiry->subject])
            : __('New contact enquiry #:id', ['id' => $this->enquiry->id]);

        return new Envelope(
            subject: $subject,
            replyTo: [
                new Address($this->enquiry->email, $this->enquiry->name),
            ],
        );
    }

    public function content(): Content
    {
        return new Content(
            html: 'emails.enquiry-received',
        );
    }
}
