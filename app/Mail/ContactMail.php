<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment; // Import korte hobe
use Illuminate\Queue\SerializesModels;

class ContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public $details;

    public function __construct($details)
    {
        $this->details = $details;
    }

    public function build()
    {
        $email = $this->subject(config('cms.company_name') . ' - Contact query: ' . $this->details['subject'])
                      ->view('emails.contact');

        // Jodi controller theke file ashe, tobe attach koro
        if ($this->details['file']) {
            $email->attach($this->details['file'], [
                'as' => $this->details['file_name'],
                'mime' => $this->details['file_mime'],
            ]);
        }

        return $email;
    }
}
