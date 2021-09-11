<?php

namespace App\Mail\University;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

use App\Models\University;

class AgentInvitationEmail extends Mailable{

    use Queueable, SerializesModels;
    public $uni, $info;

    public function __construct(University $uni, Array $info=[]){
        $this->uni=$uni;
        $this->info=$info;
    }

    public function build(){

        return $this->view('emails.university.agent_invitation_email');

    }

}
