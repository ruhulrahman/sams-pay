<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\AgentStudentList;

class AgentIntakeStudentSubmitted extends Notification{

    use Queueable;
    protected $as_list, $creator;

    public function __construct(AgentStudentList $as_list, $creator){
        $this->as_list=$as_list;
        $this->creator=$creator;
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

        $intake=$this->as_list->intake;
        $uni=$intake->university;
        $agent=$this->as_list->agent_company;

        $msg="Student list {$this->as_list->list_code} under intake {$intake->name} is submitted by {$agent->name}";
        $url="{$uni->samspay_url_for_university}/#/gateway/agent-wise-student-list/".hash_ids($this->as_list->id)."/".hash_ids($intake->id);
        
        return [
            'subject'=>'Student List Submitted',
            'model'=>get_class($this->as_list),
            'model_id'=>$this->as_list->id,
            'url'=> $url,
            'msg'=> $msg,
            'creator'=> $this->creator,
            'created_at'=>now()->toDateTimeString()
        ];

    }

}
