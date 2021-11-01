<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StudentListReqComment extends Notification{

    use Queueable;
    protected $request;

    public function __construct($req_comment){
        $this->req_comment=$req_comment;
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

        return [
            'subject'=>'Student List Request Comment',
            'model'=>get_class($this->req_comment),
            'model_id'=>$this->req_comment->id,
            'url'=>NULL,
            'msg'=>$this->req_comment->comment,
            'creator'=>cn($this->req_comment, 'added_by.name', 'N/A'),
            'created_at'=>$this->req_comment->created_at
        ];

    }

}
