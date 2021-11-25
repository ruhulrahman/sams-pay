<?php

namespace App\Mail\University;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use App\Models\MarketingSuiteEmail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class MarketingSuiteReceiver extends Mailable
{
    use Queueable, SerializesModels;
    public $suite_email, $email_sections, $intake, $receiver, $agent_company, $uni, $redirect_url;

    public function __construct(MarketingSuiteEmail $suite_email, $email_sections){

        $this->suite_email = $suite_email;
        $this->email_sections = $email_sections;
        $this->intake = $suite_email->intake;
        $this->receiver = $suite_email->receiver;
        $this->uni = cn($suite_email, 'intake.university', NULL);

        $this->redirect_url="{$this->uni->samspay_url_for_university}/#/gateway/task-list/";
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.university.marketing_suite_receiver');
    }
}
