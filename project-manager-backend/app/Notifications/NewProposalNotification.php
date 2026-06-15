<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewProposalNotification extends Notification
{
    use Queueable;

    public $proposal;

    
    public function __construct($proposal)
    {
        $this->proposal = $proposal;
    }

    
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Proposal on Your Project')
            ->line('You have received a new proposal on your project "' . $this->proposal->project->title . '".')
            ->line('From: ' . $this->proposal->freelancer->name)
            ->line('Price: $' . $this->proposal->price)
            ->action('View Proposal', url('/projects/' . $this->proposal->project_id))
            ->line('Thank you for using Jobsy!');
    }

    
    public function toArray(object $notifiable): array
    {
        return [
            
        ];
    }
}
