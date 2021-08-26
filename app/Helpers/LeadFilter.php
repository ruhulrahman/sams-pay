<?php

namespace App\Helpers;

use App\Models\Lead;
use App\Models\Agent;
use App\Models\LeadContact;
use App\Models\LeadAdmission;
use App\Models\LeadOtherInformation;
use App\Models\LeadSource;
use App\Models\LeadPaymentInformation;
use App\Models\LeadEnglishTestResult;
use App\Models\StudentRequirementMap;
use App\Models\LeadInitialPayment;

use Carbon\Carbon;

class LeadFilter{

	protected $qb, $agent, $fd;

	public function __construct(Agent $agent, Array $fd=NULL){

		info($fd);

		$this->agent=$agent;

		$qb=Lead::with([
			'supervisor.agent_info',
			'leadSource.channel_data',
			'leadAdmission',
			'enrollments.level',
			'paymentStatus',
			'leadAdmissionIntake',
			'last_english_tests.results',
			'leadLastCrm',
			'requirement_maps'
		]);

		if(isset($fd['given_name']) && $fd['given_name']){
			$qb->where('given_name', 'LIKE', '%'.$fd['given_name'].'%');
		}

		if(isset($fd['family_name']) && $fd['family_name']){
			$qb->where('family_name', 'LIKE', '%'.$fd['family_name'].'%');
		}

		if(isset($fd['email']) && $fd['email']){
			
			$lead_ids=LeadContact::where('email', trim($fd['email']))->pluck('lead_id');
			//if(empty($lead_ids)) $lead_ids=[0];
			$qb->whereIn('id', $lead_ids);

		}

		if(isset($fd['phone']) && $fd['phone']){
			
			$lead_ids=LeadContact::where(
				'mobile', 'like', '%'.$fd['phone'].'%'
			)->orWhere(
				'alt_mobile', 'like', '%'.$fd['phone'].'%'
			)->orWhere(
				'emr_mobile', 'like', '%'.$fd['phone'].'%'
			)->pluck('lead_id');

			//info($lead_ids);

			//if(empty($lead_ids)) $lead_ids=[0];

			$qb->whereIn('id', $lead_ids);

		}

		if(isset($fd['date_of_birth']) && $fd['date_of_birth']){
			$qb->whereDate(
				'dob', Carbon::parse($fd['date_of_birth'])->toDateString()
			);
		}

		if(isset($fd['office']) && $fd['office']){

			if(is_array($fd['office'])){
				$qb->whereIn('office_id', $fd['office']);
			}elseif(is_string($fd['office'])){
				$qb->where('office_id', $fd['office']);
			}
			
		}

		if(empty($fd['last_month']) && isset($fd['reg_date']) && $fd['reg_date']){

			$reg_date=explode('to', $fd['reg_date']);
			$from=trim($reg_date[0]);
			$to=trim($reg_date[1]);

			$qb->whereDate(
				'created_at','>=',Carbon::parse($from)->toDateString()
			)->whereDate(
				'created_at','<=',Carbon::parse($to)->toDateString()
			);

		}

		if(isset($fd['conversion_date']) && $fd['conversion_date']){

			$conversion_date=explode('to', $fd['conversion_date']);
			$from=trim($conversion_date[0]);
			$to=trim($conversion_date[1]);

			$qb->whereDate(
				'conversion_date','>=',Carbon::parse($from)->toDateString()
			)->whereDate(
				'conversion_date','<=',Carbon::parse($to)->toDateString()
			);

		}

		if(isset($fd['last_month']) && $fd['last_month']){

			if($fd['last_month']=='last_three_months'){

				$qb->whereDate(
					'created_at', '>=', now()->subMonth(3)->toDateString()
				);

			}elseif($fd['last_month']=='last_two_months'){

				$qb->whereDate(
					'created_at', '>=', now()->subMonth(2)->toDateString()
				);

			}else{

				$qb->whereYear(
					'created_at', '=', Carbon::parse($fd['last_month'])->format('Y')
				)->whereMonth(
					'created_at', '=', Carbon::parse($fd['last_month'])->format('m')
				);

			}

		}

		if(isset($fd['start_year']) && $fd['start_year'] && isset($fd['start_month']) && $fd['start_month']){

	  	$lead_ids=LeadAdmission::whereYear(
	  		'start_date', '=', $fd['start_year']
	  	)->whereMonth(
	  		'start_date', '=', $fd['start_month']
	  	)->pluck('lead_id')->unique();

	    $qb->whereIn('id', $lead_ids);

		}

		if(isset($fd['destination']) && $fd['destination']){

			if(is_array($fd['destination'])){

		  	$lead_ids=LeadAdmission::whereIn(
		  		'country_id', $fd['destination']
		  	)->pluck('lead_id')->unique();

			}elseif(is_string($fd['destination'])){

		  	$lead_ids=LeadAdmission::where(
		  		'country_id', $fd['destination']
		  	)->pluck('lead_id')->unique();

			}

		  $qb->whereIn('id', $lead_ids);

		}

		if(isset($fd['nationality']) && is_array($fd['nationality']) && $fd['nationality']){

	  	$lead_ids=LeadAdmission::whereIn(
	  		'country_id', $fd['nationality']
	  	)->pluck('lead_id')->unique();

	    $qb->whereIn('nationalities_id', $fd['nationality']);

		}

		if(isset($fd['course_level']) && $fd['course_level']){

			$lead_ids=[];

			if(is_array($fd['course_level'])){

			  	$lead_ids=LeadAdmission::whereIn(
			  		'level_id', $fd['course_level']
			  	)->pluck('lead_id')->unique();			    

			}elseif(is_string($fd['course_level'])){

			  	$lead_ids=LeadAdmission::where(
			  		'level_id', $fd['course_level']
			  	)->pluck('lead_id')->unique();

			}

			$qb->whereIn('id', $lead_ids);

		}

		if(isset($fd['counsellor_id']) && $fd['counsellor_id']){
			$qb->where('supervisor_id', $fd['counsellor_id']);
		}

		if(isset($fd['sub_agent']) && $fd['sub_agent']){
			$qb->where('subagent', $fd['sub_agent']);
		}

		if(isset($fd['potential_status']) && is_array($fd['potential_status']) && $fd['potential_status']){

	    $qb->whereIn('potential_status', $fd['potential_status']);

		}

		if(isset($fd['rating']) && is_array($fd['rating']) && $fd['rating']){

	  	$lead_ids=LeadOtherInformation::whereIn(
	  		'interest', $fd['rating']
	  	)->pluck('lead_id')->unique();

	  	//if(empty($lead_ids)) $lead_ids=[0];

	    $qb->whereIn('id', $lead_ids);

		}

		if(isset($fd['conversion_status']) && is_array($fd['conversion_status']) && $fd['conversion_status']){

			if(in_array(1, $fd['conversion_status'])){
				$qb->whereNotNull('file_number');
			}

			if(in_array(2, $fd['conversion_status'])){
				$qb->whereNull('file_number');
			}

		}

		if(isset($fd['channel']) && is_array($fd['channel']) && $fd['channel']){

	  	$lead_ids=LeadSource::whereIn(
	  		'channel', $fd['channel']
	  	)->pluck('lead_id')->unique();

	  	//if(empty($lead_ids)) $lead_ids=[0];

	    $qb->whereIn('id', $lead_ids);

		}

		if(isset($fd['funding_status']) && is_array($fd['funding_status']) && $fd['funding_status']){

	    $qb->whereIn('funding_status', $fd['funding_status']);

		}

		if(isset($fd['payment_status']) && is_array($fd['payment_status']) && $fd['payment_status']){

	  	/*$lead_ids=LeadPaymentInformation::whereIn(
	  		'payment_status', $fd['payment_status']
	  	)->pluck('lead_id')->unique();*/

	  	$payment_statuses=[];

	  	if(in_array(3 ,$fd['payment_status'])){
	  		array_push($payment_statuses, 1);
	  	}

	  	if(in_array(2 ,$fd['payment_status'])){
	  		array_push($payment_statuses, 0);
	  	}

	  	$lead_ids=LeadInitialPayment::whereIn(
	  		'paid_status', $payment_statuses
	  	)->pluck('lead_id')->unique();

	  	//if(empty($lead_ids)) $lead_ids=[0];

	    $qb->whereIn('id', $lead_ids);

		}

		if(isset($fd['dependent']) && $fd['dependent']=='true'){
			$qb->where('main_applicant', 1);
		}

		if(isset($fd['walk_in']) && $fd['walk_in']=='true'){

	  	// $lead_ids=LeadSource::where(
	  	// 	'walk_in', 1
	  	// )->pluck('lead_id')->unique();
			$qb->where('is_walk_in', 1);

	  	//if(empty($lead_ids)) $lead_ids=[0];

	  	// $qb->whereIn('id', $lead_ids);

		}

		if(isset($fd['english_test']) && $fd['english_test']=='true'){

	  	$lead_ids=LeadEnglishTestResult::whereNotNull(
	  		'result'
	  	)->pluck('lead_id')->unique();

	  	//if(empty($lead_ids)) $lead_ids=[0];

	  	$qb->whereIn('id', $lead_ids);

		}

		if(isset($fd['visa']) && is_array($fd['visa']) && $fd['visa']){

	    $qb->whereIn('need_visa', $fd['visa']);

		}

		if(isset($fd['outstanding']) && is_array($fd['outstanding']) && $fd['outstanding']){

				$lead_ids=collect([]);

				if(in_array("information", $fd['outstanding'])){

					$information_lead_ids=StudentRequirementMap::where([
            'group_id'=>2,
            ['need_upload', '!=', 1]
          ])->where(function($query){

            $query->where('completed', 0)->orWhereNull('completed');

          })->pluck('lead_id')->toArray();

          $lead_ids=array_merge($lead_ids, $information_lead_ids);

				}

				if(in_array("document", $fd['outstanding'])){

					$document_lead_ids=StudentRequirementMap::where([
	          'group_id'=>2,
	          'need_upload'=>1
		      ])->where(function($query){

            $query->where('completed', 0)->orWhereNull('completed');

          })->pluck('lead_id')->toArray();

		       $lead_ids=array_merge($lead_ids, $document_lead_ids);

				}

				//if(empty($lead_ids)) $lead_ids=[0];

				$qb->whereIn('id', $lead_ids->unique());

		}

		if(isset($fd['converted']) && $fd['converted']=='true'){
			$qb->whereNotNull('file_number');
		}

		if(isset($fd['notperspective']) && $fd['notperspective']=='true'){
			$qb->where('potential_status', 6);
		}

		if(isset($fd['sublead_status']) && $fd['sublead_status']){
			$qb->where('sublead_status', $fd['sublead_status']);
		}

		$this->fd=$fd;
		$this->qb=$qb;

  }

  public function apply_direct_leads_default_filters(){

  	$this->qb->where([
			'approved'=>1,
			['status', '!=', 0],
		])->whereNotNull('query_number')->orderBy(
			'id', 'desc'
		);

		if(empty($this->fd['office'])){

			$this->qb->whereIn(
				'office_id', $this->agent->agent_office->pluck('office_id')
			);
			
		}

  }

  public function filter_agent_office(){

		if(empty($this->fd['office'])){

			$this->qb->whereIn(
				'office_id', $this->agent->agent_office->pluck('office_id')
			);
			
		}

  }

  public function get_qb(){
     return $this->qb;
  }

  public function get_count($name){

  	$qb=clone $this->qb;

  	if($name=='total_leads'){
  		return $qb->count();
  	}elseif($name=='converted'){
  		return $qb->whereNotNull(
  			'file_number'
  		)->count();
  	}elseif($name=="highly_prospective"){
  		return $qb->where(
  			'potential_status', 3
  		)->count();
  	}elseif($name=="not_prospective"){
  		return $qb->where(
  			'potential_status', 6
  		)->count();
  	}

  	return 0;

  }

}