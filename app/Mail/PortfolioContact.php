<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PortfolioContact extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public string $name,
        public string $email,
        public string $body,
    ) {
    }

    public function build(): static
    {
        return $this
            ->subject('New portfolio contact message')
            ->replyTo($this->email, $this->name)
            ->view('emails.portfolio-contact');
    }
}
