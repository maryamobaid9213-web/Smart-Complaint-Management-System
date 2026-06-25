<?php

namespace App\Mail;

use App\Models\Complaint;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AssignComplaintMail extends Mailable
{
    use Queueable, SerializesModels;

    public Complaint $complaint;
    public User $assignedStaff;

    public function __construct(Complaint $complaint, User $assignedStaff)
    {
        $this->complaint = $complaint;
        $this->assignedStaff = $assignedStaff;
    }

    public function build()
    {
        $ticket = $this->complaint->ticket_number ?? ('#' . $this->complaint->complaint_id);

        return $this->subject('Complaint assigned to you: ' . $ticket)
            ->view('emails.assign_complaint');
    }
}

