<?php

namespace App\Mail\Uclan;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

use DB;

use App\Models\User;
use App\Models\UniversityIntake;
use App\Models\AsDuplicateEntry;
use App\Models\AgentStudent;
use App\Models\AgentCompany;

class DisputeNotificationEmail extends Mailable{

    use Queueable, SerializesModels;

    public $uni, $intake, $uni_ref_no, $acc_mgr, $disputed_students, $acc_mgrs;

    public function __construct(UniversityIntake $intake, AgentStudent $as){

        $this->uni=$intake->university;

        $this->acc_mgr=DB::table('users')->join(
            'agent_companies',
            'users.id', '=', 'agent_companies.account_manager_id'
        )->join(
            'agent_students',
            'agent_companies.id', '=', 'agent_students.agent_company_id'
        )->where([
            'agent_students.id'=>$as->id
        ])->select(
            'users.id AS id', 'users.name AS name', 'users.email AS email'
        )->first();

        if(empty($this->acc_mgr)){
            throw new \Exception('Account manager is missing.');
        }

        $this->uni_ref_no=$as->uni_ref_no;
        $this->intake=$intake;

        $duplicate_entry_qb=AsDuplicateEntry::where([
            'intake_id'=>$intake->id,
            'uni_ref_no'=>$this->uni_ref_no
        ]);

        $source_as_ids=(clone $duplicate_entry_qb)->pluck('source_as_id');
        $duplicate_as_ids=(clone $duplicate_entry_qb)->pluck('duplicate_as_id');

        $this->disputed_students=AgentStudent::whereIn(
            'id', $source_as_ids->merge($duplicate_as_ids)
        )->with('agent_company.assigned_account_manager')->get();

        //dd($this->disputed_students);

        $agent_ids=$this->disputed_students->pluck('agent_company_id');

        $this->acc_mgrs=User::whereIn(
            'id', 
            AgentCompany::whereIn('id', $agent_ids)->pluck('account_manager_id')
        )->get();
        
    }

    public function build(){

        return $this->view('emails.uclan.dispute_notification_email');

    }
}
