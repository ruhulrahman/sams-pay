<?php

namespace App\Mail\Uclan;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

use App\Models\StudentListRequest;

class AsListCommunicationEmail extends Mailable{

    use Queueable, SerializesModels;

    public $comms;

    public function __construct(StudentListRequest $comms){

        
        
    }

    public function build(){

        return $this->view('emails.uclan.as_list_communication_email');

    }

}
