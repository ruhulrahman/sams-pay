<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AsReqNotification extends Notification{

    use Queueable;
    protected $stu_req, $url;

    public function __construct($stu_req, $url = NULL){
        $this->stu_req=$stu_req;
        $this->url=$url;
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
            'subject'=>'Student Requirement',
            'model'=>get_class($this->stu_req),
            'model_id'=>$this->stu_req->id,
            'url'=> $this->url,
            'msg'=>$this->stu_req->description,
            'creator'=>cn($this->stu_req, 'added_by.name', 'N/A'),
            'created_at'=>$this->stu_req->created_at
        ];

    }

}
