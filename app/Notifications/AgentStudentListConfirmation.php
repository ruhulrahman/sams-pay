<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\AgentStudentList;
use Hashids\Hashids;

class AgentStudentListConfirmation extends Notification{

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

        $intake=cn($this->as_list, 'intake', NULL);
        $uni=cn($intake, 'university', NULL);

        $msg="Student list {$this->as_list->list_code} unider intake {$intake->name} is confirmed by {$uni->short_name}";

        $hash_ids=new Hashids('hashids_for_passing_url_id', 32);
        $list_hash_id=$hash_ids->encode($this->as_list->id);
        $intake_hash_id=$hash_ids->encode($intake->id);

        $url="{$uni->samspay_url_for_agent}/#/intake-wise-student-list/{$list_hash_id}/{$intake_hash_id}";

        return [
            'subject'=>'Student List Confirmation',
            'model'=>get_class($this->as_list),
            'model_id'=>$this->as_list->id,
            'url'=>$url,
            'msg'=>$msg,
            'creator'=>$this->creator,
            'created_at'=>now()->toDateTimeString()
        ];

    }

}
