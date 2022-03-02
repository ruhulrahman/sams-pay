<?php

namespace App\Mail\Uclan;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

use App\Models\StudentListRequest;

class AsListCommunicationEmail extends Mailable{

    use Queueable, SerializesModels;

    public $comm, $uni, $agent_company, $url;
    
    public function __construct(StudentListRequest $comm, $uni, $agent_company, $url)
    {
        $this->comm = $comm;
        $this->uni = $uni;
        $this->agent_company = $agent_company;
        $this->url = $url;
    }

    public function build()
    {
        return $this->view('emails.uclan.list_request_comment_uclan');
    }

}
