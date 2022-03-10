<?php

namespace App\Mail\Uclan;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

use App\Models\UniversityIntake;
use App\Models\User;
use App\Models\AgentCompany;
use App\Models\AgentStudent;

class BulkVerificationResultEmail extends Mailable{

    use Queueable, SerializesModels;

    public $uni, $intake, $am, $as_verified, $as_unverified;

    public function __construct(UniversityIntake $intake, User $am){

        $this->intake=$intake;
        $this->uni=$intake->university;
        $this->am=$am;

        $as_submitted_status=get_status('as_submission_submitted');

        $agent_company_ids=AgentCompany::where([
            'account_manager_id'=>$am->id
        ])->pluck('id');

        $as_qb=AgentStudent::where([
            'intake_id' => $intake->id,
            'submission_status_id'=>$as_submitted_status->id
        ])->whereIn('agent_company_id', $agent_company_ids);

        $this->as_verified=(clone $as_qb)->whereNotNull(
            'verified_at'
        )->count();

        $this->as_unverified=(clone $as_qb)->whereNull(
            'verified_at'
        )->count();
        
    }

    public function build(){

        return $this->view('emails.uclan.bulk_verification_result_email');

    }

}
