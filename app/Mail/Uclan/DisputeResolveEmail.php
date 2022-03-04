<?php

namespace App\Mail\Uclan;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

use App\Models\StudentListRequest;

class DisputeResolveEmail extends Mailable{

    use Queueable, SerializesModels;

    public $auth_uni, $resolvedStudent, $rejectedStudent;
    
    public function __construct($auth_uni, $resolvedStudent, $rejectedStudent)
    {
        $this->uni = $auth_uni;
        $this->resolvedStudent = $resolvedStudent;
        $this->rejectedStudent = $rejectedStudent;
        // $this->url = $url;
    }

    public function build()
    {
        return $this->view('emails.uclan.dispute_resolved_email');
    }

}
