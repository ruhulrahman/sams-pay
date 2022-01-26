<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StudentListRequest extends Notification{

    use Queueable;
    protected $list_req, $url;

    public function __construct($list_req, $url = NULL){
        $this->list_req=$list_req;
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

        $uni_ref_no=cn($this->list_req, 'agent_student.uni_ref_no', NULL);

        if(empty($uni_ref_no)){
            $uni_ref_no=cn($this->list_req, 'agent_student_list.list_code', 'Communication');
        }

        return [
            'subject'=>$uni_ref_no,
            'model'=>get_class($this->list_req),
            'model_id'=>$this->list_req->id,
            'url'=> $this->url,
            'msg'=>$this->list_req->message,
            'creator'=>cn($this->list_req, 'added_by.name', 'N/A'),
            'created_at'=>$this->list_req->created_at
        ];

    }

}
