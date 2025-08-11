<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DemandePretMail extends Mailable
{
    use Queueable, SerializesModels;

    public $details; // données reçues

    /**
     * Create a new message instance.
     */
    public function __construct($details)
    {
        $this->details = $details;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Nouvelle demande de prêt')
                    ->markdown('emails.demandePret')
                    ->with('details', $this->details);
    }
}
