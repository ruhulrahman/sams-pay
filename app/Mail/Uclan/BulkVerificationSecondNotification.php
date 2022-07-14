<?php

namespace App\Mail\Uclan;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

use App\Models\UniversityIntake;
use App\Models\User;

class BulkVerificationSecondNotification extends Mailable{

    use Queueable, SerializesModels;

    public $uni, $intake, $am, $redirect_url, $deadline;

    public function __construct(UniversityIntake $intake, User $am, $deadline){

        $this->intake=$intake;
        $this->uni=$intake->university;
        $this->am=$am;
        $this->deadline=$deadline;

        $hash_token=hash_ids($intake->id);

        if(empty($this->uni->samspay_url_for_university)){
            $this->redirect_url=NULL;
        }else{
            $this->redirect_url="{$this->uni->samspay_url_for_university}/#/gateway/intake-wise-agent-list/{$hash_token}";
        }
        
    }

    public function build(){

        return $this->view('emails.uclan.bulk_verification_second_notification');

    }

}


