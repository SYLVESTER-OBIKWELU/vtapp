<?php

namespace App\Livewire\Concerns;

use App\Mail\Confirmed;
use App\Mail\ThankYou;
use App\Models\Contact;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Throwable;

/**
 * Shared contact form behaviour: validate, save the enquiry, then send the admin
 * notification and the visitor's auto-reply after the response has been sent, so
 * the visitor gets instant feedback instead of waiting on SMTP.
 */
trait SubmitsEnquiry
{
    public $email;

    public $name;

    public $subject;

    public $body;

    /** Inbox that receives new enquiry notifications. */
    protected function enquiryRecipient(): string
    {
        return 'theopensly@gmail.com';
    }

    public function sendMessage(): void
    {
        $data = $this->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:190',
            'subject' => 'required|string|max:190',
            'body' => 'required|string|max:5000',
        ], [], ['body' => 'message']);

        // Basic flood protection: 5 enquiries per 10 minutes per IP.
        $key = 'enquiry:' . request()->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->dispatch('alert', title: 'Please wait', text: 'Too many messages in a short time. Please try again in a few minutes.', icon: 'warning');

            return;
        }
        RateLimiter::hit($key, 600);

        Contact::create($data + ['ip' => request()->ip()]);

        $to = $this->enquiryRecipient();
        dispatch(function () use ($data, $to) {
            try {
                Mail::to($to)->send((new Confirmed($data))->replyTo($data['email'], $data['name']));
                Mail::to($data['email'])->send(new ThankYou($data));
            } catch (Throwable $e) {
                Log::error('Enquiry email failed: ' . $e->getMessage(), ['email' => $data['email']]);
            }
        })->afterResponse();

        $this->reset(['name', 'email', 'subject', 'body']);
        $this->dispatch('alert', title: 'Message sent', text: 'Thank you. Your message has been sent and we will reply within one business day.', icon: 'success');
    }
}
