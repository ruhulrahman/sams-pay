<?php

namespace App\Helpers;

use App\Models\Enrollment;
use App\Models\Agent;

Class OfferHolderEnrollFilter{

	protected $qb, $fl, $agent;

	public function __construct(Agent $agent, $fl=[]){

		$office_ids=$agent->agent_office->pluck('office_id');

		$this->agent=$agent;
		$this->fl=(Object) $fl;

  	if($this->fl->enroll_status){
  		$application_status=[(int) $req->enroll_status];
  	}else{
  		$application_status=[11, 12];
  	}

  	$qb=model('Enrollment')::whereIn(
        'office_id', $office_ids
    )->whereIn(
        'application_status', $application_status
    )->where(
    	'child', 0
    );

	}

	public function get(){

	}

}