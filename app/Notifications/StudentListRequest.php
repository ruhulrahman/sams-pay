<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StudentListRequest extends Notification{

    use Queueable;
    protected $request;

    public function __construct($request){
        $this->request=$request;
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
            'subject'=>'Communication message',
            'model'=>get_class($this->request),
            'model_id'=>$this->request->id,
            'url'=>NULL,
            'msg'=>$this->request->message,
            'creator'=>cn($this->request, 'added_by.name', 'N/A'),
            'created_at'=>$this->request->created_at
        ];

    }

}
