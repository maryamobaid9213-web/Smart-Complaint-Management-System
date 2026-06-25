<?php

namespace App\Mail;

use App\Models\Complaint;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewComplaintMail extends Mailable
{
    use Queueable, SerializesModels;

    public Complaint $complaint;

    public function __construct(Complaint $complaint)
    {
        $this->complaint = $complaint;
    }

    public function build()
    {
        $ticket = $this->complaint->ticket_number ?? ('#' . $this->complaint->complaint_id);

        return $this->subject('New complaint submitted: ' . $ticket)
            ->view('emails.new_complaint');
    }
}

