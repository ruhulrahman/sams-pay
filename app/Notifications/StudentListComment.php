<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StudentListComment extends Notification{

    use Queueable;
    protected $comment;

    public function __construct($comment){
        $this->comment=$comment;
    }

    public function via($notifiable){
        return ['database'];
    }

    public function toMail($notifiable){

        return (new MailMessage)
                    ->line('The introduction to the notification.')
                    ->action('Notification Action', url('/'))
                    ->line('Thank you for using our application!');

    }

    public function toArray($notifiable){

        return $this->comment->toArray();

    }

}
