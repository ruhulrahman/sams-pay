<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\AgentStudentList;
use Hashids\Hashids;


class TaskNotification extends Notification
{
    use Queueable;

    protected $as_list, $creator, $notification_msg;

    public function __construct(AgentStudentList $as_list, $creator, $notification_msg = ''){
        $this->as_list = $as_list;
        $this->creator = $creator;
        $this->notification_msg = $notification_msg;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->line('The introduction to the notification.')
                    ->action('Notification Action', url('/'))
                    ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        $intake=cn($this->as_list, 'intake', NULL);
        $uni=cn($intake, 'university', NULL);

        $msg = $this->notification_msg ? $this->notification_msg : "New task created on Student list {$this->as_list->list_code}";

        $url="{$uni->samspay_url_for_university}/#/gateway/task-list/";

        return [
            'subject'=> $this->notification_msg ? $this->notification_msg : 'Task Created On Agent Student List',
            'model'=>get_class($this->as_list),
            'model_id'=>$this->as_list->id,
            'url'=>$url,
            'msg'=>$msg,
            'creator'=>$this->creator,
            'created_at'=>now()->toDateTimeString()
        ];
    }
}
