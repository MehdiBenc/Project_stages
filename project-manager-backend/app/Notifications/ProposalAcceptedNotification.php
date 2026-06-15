<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProposalAcceptedNotification extends Notification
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
            ->subject('Your Proposal Has Been Accepted!')
            ->line('Congratulations! Your proposal on "' . $this->proposal->project->title . '" has been accepted.')
            ->line('Client: ' . $this->proposal->project->client->name)
            ->action('View Project', url('/projects/' . $this->proposal->project_id))
            ->line('Thank you for using Jobsy!');
    }

    
    public function toArray(object $notifiable): array
    {
        return [
            
        ];
    }
}
