<?php

namespace App\Mail;

use App\Models\Complaint;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminComplaintResolutionMail extends Mailable
{
    use Queueable, SerializesModels;

    public Complaint $complaint;
    public User $staff;

    public function __construct(Complaint $complaint, User $staff)
    {
        $this->complaint = $complaint;
        $this->staff = $staff;
    }

    public function build()
    {
        $ticket = $this->complaint->ticket_number ?? ('#' . $this->complaint->complaint_id);

        return $this->subject('Staff resolved complaint ' . $ticket)
            ->view('emails.admin_complaint_resolved');
    }
}
