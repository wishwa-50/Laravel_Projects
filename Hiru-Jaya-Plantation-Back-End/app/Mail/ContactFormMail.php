<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactFormMail extends Mailable
{
    use Queueable, SerializesModels;

    public $subjectLine;
    public $messageText;
    public $name;

    public function __construct($subjectLine, $messageText, $name)
    {
        $this->subjectLine = $subjectLine;
        $this->messageText = $messageText;
        $this->name = $name;
    }

    public function build()
    {
        return $this->subject($this->subjectLine)
                    ->view('emails.contact-form')
                    ->with([
                        'messageText' => $this->messageText,
                        'name' => $this->name,
                    ]);
    }
}
