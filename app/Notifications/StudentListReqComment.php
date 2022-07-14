<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StudentListReqComment extends Notification{

    use Queueable;
    protected $req_comment, $url;

    public function __construct($req_comment, $url = NULL){
        $this->req_comment=$req_comment;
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

        $list_ref = cn($this->req_comment, 'student_list_request.agent_student_list.list_code','Communication Reply');

        $subject = "COMM. Reply (List Ref {$list_ref})";

        return [
            'subject'=> $subject,
            'model'=>get_class($this->req_comment),
            'model_id'=>$this->req_comment->id,
            'url'=> $this->url,
            'msg'=>$this->req_comment->comment,
            'creator'=>cn($this->req_comment, 'added_by.name', 'N/A'),
            'created_at'=>$this->req_comment->created_at
        ];

    }

}
