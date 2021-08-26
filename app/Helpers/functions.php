<?php

function dDate($date=NULL, $format='d M Y', $default='N/A'){

	if(empty($format)) $format='d M Y';

	if(empty($date)) return $default;
	return date($format, strtotime($date));

}

function sams_uni_territory_check($university_id, $nationality_id){ //lead nationality

    $university = \App\Models\University::find($university_id);

    $result = array();
    $warning = false;
    $type = '';

    $territory = array();
    $territory_name = array();

    if($university->valid_uni_agreement){
        if($university->valid_uni_agreement->territory == "Country Wise"){
            foreach ($university->valid_uni_agreement->territories as $key => $value) {
                array_push($territory, $value->country->id);
                array_push($territory_name, $value->country->name);
            }

            $type = $university->valid_uni_agreement->select_type;

            if($type == 'Included'){
                if(!in_array($nationality_id, $territory)){
                    $warning = true;
                }
            }else{
                if(in_array($nationality_id, $territory)){
                    $warning = true;
                }
            }
        }
    }

    $result = array(
    	'warning' => $warning,
    	'territory' => $territory_name,
    	'type' => $type,
    );

    return $result;
}

function sams_is_domicile_check($university_id){

    $university = \App\Models\University::find($university_id);

    $result = array();
    $is_domicile = false;
    $country = '';

    if($university->valid_uni_agreement){
        if($university->valid_uni_agreement->territory == "Country Wise"){
            if($university->valid_uni_agreement->domicile == 1){
                $is_domicile = true;
            }
        }
    }

    $result = array(
    	'is_domicile' => $is_domicile,
    	'country' => $university->country->name,
    	'iso_3166_2' => $university->country->iso_3166_2 != 'GB'?$university->country->iso_3166_2:'UK'
    );

    return $result;
}

function check_agent_roles($roles = [], $agent){
	return \App\Models\AgentRole::where('agent_id', $agent->id)->whereIn('role_id', $roles)->exists();
}

function applyuser_permission($name, $user){
	$permission = \App\Models\Permission::where('name',$name)->first();
	if (empty($permission)) {
		return FALSE;
	}
	$permission_id = $permission->id;
	$permissions = \App\Models\Applyuser::find($user->id)->getAllPermissions()->pluck('id')->toArray();
	return in_array($permission_id, $permissions);
}

function applyuser_role($user){
	return \App\Models\Applyuser::find($user->id)->roles->first()->name;
}

function office_manager($office_id){

	return \DB::table('agents')->join(
		'agent_roles',
		'agents.id', '=', 'agent_roles.agent_id'
	)->join(
		'agent_informations',
		'agents.id', '=', 'agent_informations.agent_id'
	)->where([
		'agent_roles.role_id'=>2,
		'agent_informations.office_id'=>$office_id
	])->select('agents.*')->first();

}

function chk_profile_completed(\App\Models\Lead $lead, $step, $set_completed=FALSE){

	$steps = json_decode($lead->step_completed, true);

	if(is_array($steps)){

	    if(in_array($step, $steps)){

	        return TRUE;

	    }else{

	        if($set_completed){
	        	array_push($steps, $step);
	        	$lead->step_completed=json_encode($steps, true);
	        	$lead->save();
	        	return TRUE;
	        }

	        return FALSE;

	    }

	    //$lead->step_completed=json_encode($step, true);

	}else{

		$steps=[];
		if($set_completed) array_push($steps, $step);
		$lead->step_completed=json_encode($steps, true);
		$lead->save();

		if($set_completed) return TRUE;
		return FALSE;

	}

}

function student_add_edit_block(){
	$user=auth()->guard('student')->user();
	$status = false;
	if($user->lead->student_portal_edit_status == 2 || $user->lead->student_portal_edit_status == 4 || $user->lead->student_portal_edit_status == 6){
		$status = true;
	}
	return $status;
}

function crud_log($module_type, $summary, $action_type, $module_id, $login_record){

	\App\Models\CrudOperation::create([
		'module_type'=>$module_type,
		'summary'=>$summary,
		'action_type'=>$action_type,
		'module_id'=>$module_id,
		'login_record'=>$login_record
	]);

}

function unique_api_token($table, $field='api_token', $length=60){

	$token=\Illuminate\Support\Str::random($length);
	$token_exists=\DB::table($table)->where($field, $token)->exists();

	if($token_exists) return unique_api_token($table, $field, $length);
	return $token;

}

function cn($object, $string, $if_false="N/A"){

    $properties=explode('.', $string);

    foreach($properties as $property){
        
        if(empty($object->$property)) return $if_false;
        else{
            $object=$object->$property;
        }

    }

    if(empty($object)) return $if_false;
    return $object;

}

function lead_document_path($args=[]){

	$attr=[
		'lead'=>NULL,
		'additional'=>FALSE,
		'document'=>FALSE
	];

	$attr=(Object) array_merge($attr, $args);
	$path=NULL;

	if(
		$attr->lead &&
		cn($attr, 'lead.query_number', FALSE) && 
		cn($attr, 'lead.given_name', FALSE)
	){

		$folder=str_slug($attr->lead->query_number.'-'.$attr->lead->given_name, '-');
		
		if($attr->additional) $path=public_path("/uploads/{$folder}/additional_doc");
		else $path=public_path("/uploads/{$folder}/all_documents");

        if(!\File::exists($path)){
            \File::makeDirectory($path, 0775, true, true);
        }

		if($attr->document){
			$path.="/{$attr->document}";
		}

	}

	return $path;

}

function no_img($url='assets/img/placeholder.png'){
	return asset($url);
}

function no_img_new($url='assets/img/placeholder_new.png'){
	return asset($url);
}

function model($name){

	return "\\App\\Models\\{$name}";

}

function default_avatar($path="assets/img/avatar-2-64.png"){

	return asset($path);

}

function agent_avatar(\App\Models\Agent $agent){

	if(cn($agent, 'agent_info.profile_picture', FALSE)){

		$file=strtolower($agent->agent_info->profile_picture);

		return public_file_exists("uploads/files/profile/{$file}", default_avatar());

	}

	return default_avatar();

}

function nf($value, $decimal=2){
    if(empty($value)) $value=0.00;
    return number_format($value, $decimal);
}

function undone($reason='Not Clear'){
	//return '';
	return "<i class='fa fa-exclamation-triangle text-danger tooltips' aria-hidden='true' title='{$reason}'></i>";
}

function flag_url($code, $size='1x1'){
	//alt size 4x3
	return asset("assets/img/flags/{$size}/".strtolower($code).".svg");
}
function logo_url2($code){
	//alt size 4x3
	return asset("uploads/universities_image/logo/".$code);
}
function logo_url_group($code){
	//alt size 4x3
	return asset("uploads/uni_groups_image/logo/".$code);
}
function fa($icon='fa-question-circle-o'){
	return "<i class='fa {$icon}' aria-hidden='true'></i>";
}

function die_log($value){
	die(\Log::info($value));
}

function fDate($date, $format='d-m-Y'){
	if(empty($date)) return '';
	return \Carbon\Carbon::parse($date)->format($format);
}

function upload_media(\Illuminate\Http\UploadedFile $file, $args=[]){

	$attr=[
		'model'=>NULL,
		'model_id'=>NULL
	];

	$attr=array_merge($attr, $args);
	$media=\App\Models\Media::create($attr);
	$media->original_name=$file->getClientOriginalName();
	$media->extension=$file->getClientOriginalExtension();
	$media->type=$file->getMimeType();
	$media->size=$file->getSize();

	do{
    	$filename=uniqid($media->id).'.'.$media->extension;
	}while(\Storage::disk('media')->exists($filename));

	$media->file=$filename;
	$media->save();

	$file->storeAs(NULL, $media->file, 'media');

	//\Storage::disk('media')->put($media->file, $file->getRealPath());

	return $media;

}

function delete_media($id_or_file){

	$media=NULL;

	if(is_int($id_or_file)){

		$media=\App\Models\Media::find($id_or_file);

	}elseif(is_string($id_or_file)){

		$media=\App\Models\Media::Where('file', $id_or_file)->first();

	}

	if(empty($media)) return FALSE;

	if(\Storage::disk('media')->exists($media->file)){

		\Storage::disk('media')->delete($media->file);

	}

	if($media->delete()) return TRUE;
	return FALSE;

}

function media_url($id_or_file){

	$media=NULL;

	if(is_int($id_or_file)){

		$media=\App\Models\Media::find($id_or_file);

	}elseif(is_string($id_or_file)){

		$media=\App\Models\Media::Where('file', $id_or_file)->first();

	}

	if(empty($media)) return FALSE;
	return asset("media/{$media->file}");

}

function lead_document_location(\App\Models\Lead $lead, $file=NULL, $additional=FALSE){

	if($additional) $postfix='additional_doc';
	else $postfix='all_documents';

	$path='';
	$old_path="{$lead->id}/{$postfix}";

	if($lead->query_number){

		$path=str_slug("{$lead->query_number}-{$lead->given_name}", '-');
		$path.="/{$postfix}";

		$old_path_exists=\Storage::disk('lead_documents')->exists($old_path);

		if($old_path_exists){

			\Storage::disk('lead_documents')->move(
				$old_path, $path
			);

			\Storage::disk(
				'lead_documents'
			)->deleteDirectory($lead->id);

		}

	}else $path=$old_path;

	if($file) $path.="/{$file}";

	return $path;

}

function update_lead_document_location(\App\Models\Lead $lead, $old_name){

	$old_directory=str_slug("{$lead->query_number}-{$old_name}", '-');
	$new_directory=str_slug("{$lead->query_number}-{$lead->given_name}", '-');

	$old_paths=[
		'all_documents'=>"{$old_directory}/all_documents",
		'additional_doc'=>"{$old_directory}/additional_doc"
	];

	$new_paths=[
		'all_documents'=>"{$new_directory}/all_documents",
		'additional_doc'=>"{$new_directory}/additional_doc"
	];

	foreach($old_paths as $key=>$old_path){

		$old_path_exists=\Storage::disk('lead_documents')->exists($old_path);

		if($old_path_exists){

			\Storage::disk('lead_documents')->move(
				$old_path, $new_paths[$key]
			);

		}

	}

	$old_directory_exists=\Storage::disk('lead_documents')->exists($old_directory);

	if($old_directory_exists){

		\Storage::disk(
			'lead_documents'
		)->deleteDirectory($old_directory);

	}

}

function add_lead_document(
	\App\Models\Lead $lead,
	$args,
	\Illuminate\Http\UploadedFile $file=NULL
){

	/*
		if $args is integer then model will be find from data base 
		else if $args is an array then it will be checked is id key is available 
		and will find associated data from that
	*/

	if(is_array($args)){

		$attr=[
			'id'=>NULL,
			'lead_id'=>$lead->id,
			'name'=>'Document Name',
			'module_type'=>NULL,
			'module_id'=>NULL,
			'comment'=>NULL,
			'added_by'=>NULL
		];

		$attr=array_merge($attr, $args);

		if(empty($attr['id'])){

			$lead_document=\App\Models\LeadDocumentFile::create(
				collect($attr)->except('id')->all()
			);

		}else{

			$lead_document=\App\Models\LeadDocumentFile::find($attr['id']);
			$lead_document->fill(collect($attr)->except('id')->all());
			$lead_document->save();

		}		

	}elseif(is_int($args) || is_string($args)){

		$lead_document=\App\Models\LeadDocumentFile::find($args);

	}else $lead_document=NULL;

	if($lead_document && $file){

		/*$extension=$file->getClientOriginalExtension();

		$uniqid=uniqid($lead_document->id);

		if($lead->query_number){

			$file_name=str_slug("{$lead->query_number}_{$lead->given_name}_{$lead->family_name}_{$lead_document->name}_{$uniqid}", '_').'.'.$extension;

		}else{

			$file_name=str_slug("{$lead->given_name}_{$lead->family_name}_{$lead_document->name}_{$uniqid}", '_').'.'.$extension;

		}

		$directory=lead_document_location($lead);

		$file->storeAs($directory, $file_name, 'lead_documents');

		$lead_document->file=$file_name;
		$lead_document->update();*/

		if($lead_document->aws_media_id){

			update_aws_media($lead_document->aws_media_id, $file);

		}else{

            /*
            $module_types=[
                'lead_educational_histories'=>1,
                'lead_work_histories'=>2,
                'lead_visa_histories'=>3,
                'lead_visa_refusals'=>4,
                'lead_previous_studies'=>6,
                'lead_passports'=>5
            ];
            */

            $document_types=[
                1=>'education',
                2=>'work_history',
                3=>'visa_history',
                4=>'visa_refusal',
                6=>'previous_study',
                5=>'passport',
                11=>'reference',
                66=>'test_score'
            ];

            if(empty($document_types[$lead_document->module_type])){
            	$document_type='not_specified';
            }else{
            	$document_type=$document_types[$lead_document->module_type];
            }

			$aws_media=upload_aws_media(
				$file, [
				'model'=>get_class($lead_document),
				'model_id'=>$lead_document->id,
				'company_id'=>$lead->company_id,
				'lead_id'=>$lead->id,
				'document_type'=>$document_type
			]);

			$lead_document->aws_media_id=$aws_media->id;
			$lead_document->update();

		}

		return $lead_document;

	}elseif($lead_document){

		return $lead_document;

	}else return FALSE;

}

function delete_lead_document($document_id){

	$lead_document=\App\Models\LeadDocumentFile::find($document_id);

	if($lead_document){

		$lead=\App\Models\Lead::find($lead_document->lead_id);

		//$file=str_slug("{$lead->query_number}-{$lead->given_name}", '-');
		//$file.="/all_documents/{$lead_document->file}";

		$file=lead_document_location($lead, $lead_document->file);

		$exists=\Storage::disk('lead_documents')->exists($file);

		if($exists){
			\Storage::disk('lead_documents')->delete($file);
		}

		$lead_document->file=NULL;
		$lead_document->comment=NULL;
		$lead_document->update();
		return $lead_document;

	}

	return FALSE;

}

function lead_document_url($document_id, $if_false='#'){

	$lead_document=\App\Models\LeadDocumentFile::find($document_id);

	if($lead_document){

		$lead=\App\Models\Lead::find($lead_document->lead_id);

		//$file=str_slug("{$lead->query_number}-{$lead->given_name}", '-');
		//$file.="/all_documents/{$lead_document->file}";

		$file=lead_document_location($lead, $lead_document->file);
		//\Log::info($file);

		$exists=\Storage::disk('lead_documents')->exists($file);

		if($exists){
			return asset("uploads/{$file}");
		}

	}

	return $if_false;


}

function additional_document_url($document_id, $if_false='#'){

	$lead_document=\App\Models\LeadAdditionalFile::find($document_id);

	if($lead_document){

		$lead=\App\Models\Lead::find($lead_document->lead_id);

		$file=lead_document_location($lead, $lead_document->filename, TRUE);
		//\Log::info($file);

		$exists=\Storage::disk('lead_documents')->exists($file);

		if($exists){
			return asset("uploads/{$file}");
		}

	}

	return $if_false;

}

function months($month_format='F'){

    $months=[];

    for($i=1; $i<=12; $i++){
        $months[$i] = date($month_format, mktime(0, 0, 0, $i, 1));
    }

    return $months;

}

function active($url, $active_class="active", $inactive_class = false){

	$current_url=url()->current();

	if(is_string($url) && $current_url==$url){

		return $active_class;

	}elseif(is_array($url) && in_array($current_url, $url)){

		return $active_class;

	}elseif ($inactive_class) {

		return $inactive_class;
		
	}

}

function add_agent_notification($args=[], $agent_ids=[]){

	$attr=[
		'message'=>'No message specified.'
	];

	$attr=array_merge($attr, $args);

	$agent_notification=\App\Models\AgentNotification::create($attr);
	$agent_notification->save();

	foreach($agent_ids as $agent_id){
		$agent_notification->readers()->create([
			'agent_id'=>$agent_id
		]);
	}

	return $agent_notification;

}

function check_permit($source_id, $match_id){

	if(is_array($source_id) && is_array($match_id)){

		$matched_values=array_intersect($source_id, $match_id);

		if(empty($matched_values)) abort(404);
		return TRUE;

	}elseif(is_array($source_id)){

		$value_exists=in_array($match_id, $source_id);

		if(empty($value_exists)) abort(404);
		return TRUE;

	}elseif(is_array($match_id)){

		$value_exists=in_array($source_id, $match_id);

		if(empty($value_exists)) abort(404);
		return TRUE;

	}else abort(404);

}

function auth_user($guard='agent'){
	return \Auth::guard($guard)->user();
}

function configure_check($company_id){
	$cmc = \DB::table('company_market_category')->where('company_id',$company_id)->count();
	$au = \DB::table('agent_universities')->where('company_id',$company_id)->whereNull('uni_group_id')->where('status',1)->count();
	$aup = \DB::table('agent_universities')->where('company_id',$company_id)->whereNotNull('uni_group_id')->where('status',1)->count();
	$office = \DB::table('offices')->where('company_id',$company_id)->first();
	$agents = \DB::table('agents')->where('company_id',$company_id)->count();

	if (!$cmc || !$au || !$aup || !$office->timezone==0 || !$agents >1) {
		return false;
	}else{
		return true;
	}

}

function auth_company(){

	$agent=\Auth::guard('agent')->user();

	if($agent){
		return \App\Models\Company::find($agent->company_id);
	}

	return NULL;

}

function permission_status($permission_name)
{
	return \App\Models\Permission::where([
		'status'=>1,
		'name'=>$permission_name

	])->exists();

}
 

function convert_title_case($str){
	return ucwords(str_replace(['_', '-', ','], ' ', $str));
}

function email_subject($name=NULL, $args=[]){

	$email_subjects=[
		'welcome_email'=>"Registration Confirmation Notification",
		'outstanding_information'=>"Further Information Required",
		'outstanding_document'=>"Further Documents Required",
		'outstanding_both_information_and_document'=>"Further Information and Documents Required",
		'outstanding_payment'=>"Payment Requirement Notification",
		'acknowledge_information'=>"Further Information Received",
		'acknowledge_document'=>"Further Documents Received",
		'acknowledge_both_info_and_docs'=>"Further Information and Documents Received",
		'acknowledge_partial_info_and_docs'=>"Partial Information/Documents received",
		'acknowledge_payment'=>"Payment Received Notification",
		'all_preference_summary'=>"Admission Preference Summary",
		'specific_preference_summary'=>"Admission Preference",
		'application_sent'=>"Application Sent Notification",
		'conditional_offer'=>"Conditional Offer Notification",
		'unconditional_offer'=>"Unconditional Offer Notification",
		'application_rejected'=>"Application Rejected Notification",
		'defer_request_sent'=>"Defer Request Sent",
		'cas_request_sent'=>"Visa Letter Request Sent Confirmation",
		'cas_received'=>"Visa Letter/COE/CAS  Notification",
		'enrollment_defer_invitation'=>"Offer Deferral Notification",
		'enrollment_pre_sessional_invitation'=>"Pre-Sessional Invitation",
		'application_terminated'=>"Application Declined",
		'application_withdrawn'=>"Application Withdrawn"
	];

	return isset($email_subjects[$name])?$email_subjects[$name]:"Not Specified";

}

function edit_sub_lead(\App\Models\Lead $lead){

	if($lead->sublead_status==1 || $lead->sublead_status==2){

		return FALSE;

	}

	return TRUE;

}

function sams_apply_can_submit($id){
	$lead = \App\Models\Lead::find($id);
	if(empty($lead->given_name)){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead given name is missing."
		];

	}

	if(empty($lead->family_name)){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead family name is missing."
		];

	}

	if(empty($lead->gender)){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead gender information is missing."
		];

	}

	if(empty($lead->dob)){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead date of birth information is missing."
		];

	}

	if(empty($lead->funding_status)){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead funding source information is missing."
		];

	}

	if(empty($lead->permanent_address)){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead home address information is missing."
		];

	}

	if(empty($lead->nationalities_id)){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead nationality information is missing."
		];

	}


	if($lead->leadEducationalHistory()->doesntExist()){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead educational history is missing."
		];

	}

	if($lead->have_passport===NULL){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead passport information is missing."
		];

	}elseif($lead->have_passport==1 && $lead->passports()->doesntExist()){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead passport information is missing."
		];

	}

	if($lead->have_work_history ===NULL){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead work history information is missing."
		];

	}elseif($lead->have_work_history==1 && $lead->leadWorkHistory()->doesntExist()){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead work history information is missing."
		];

	}

	if($lead->have_reference ===NULL){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead reference information is missing."
		];

	}elseif($lead->have_reference==1 && $lead->references()->doesntExist()){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead reference information is missing."
		];

	}

	return [
		'status'=>TRUE,
		'msg'=>"Lead information is completed to submit this sublead."
	];

}
function subagent_can_submit_sublead(\App\Models\Lead $lead){

	if(empty($lead->given_name)){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead given name is missing."
		];

	}

	if(empty($lead->family_name)){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead family name is missing."
		];

	}

	if(empty($lead->gender)){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead gender information is missing."
		];

	}

	if(empty($lead->dob)){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead date of birth information is missing."
		];

	}

	if(empty($lead->funding_status)){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead funding source information is missing."
		];

	}

	if(empty($lead->permanent_address)){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead home address information is missing."
		];

	}

	if(empty($lead->nationalities_id)){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead nationality information is missing."
		];

	}


	if($lead->leadEducationalHistory()->doesntExist()){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead educational history is missing."
		];

	}

	if($lead->have_passport===NULL){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead passport information is missing."
		];

	}elseif($lead->have_passport==1 && $lead->passports()->doesntExist()){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead passport information is missing."
		];

	}

	if($lead->have_work_history===NULL){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead work history information is missing."
		];

	}elseif($lead->have_work_history==1 && $lead->leadWorkHistory()->doesntExist()){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead work history information is missing."
		];

	}

	if($lead->have_reference===NULL){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead reference information is missing."
		];

	}elseif($lead->have_reference==1 && $lead->references()->doesntExist()){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Lead reference information is missing."
		];

	}

	return [
		'status'=>TRUE,
		'msg'=>"Lead information is completed to submit this sublead."
	];

}
function student_can_submit_application(\App\Models\Lead $lead){


	if($lead->leadEducationalHistory()->doesntExist()){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Educational history is missing."
		];

	}

	if($lead->have_passport===NULL){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Passport information is missing."
		];

	}elseif($lead->have_passport==1 && $lead->passports()->doesntExist()){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Passport information is missing."
		];

	}

	if($lead->have_work_history===NULL){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Work history information is missing."
		];

	}elseif($lead->have_work_history==1 && $lead->leadWorkHistory()->doesntExist()){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Work history information is missing."
		];

	}

	if($lead->have_reference===NULL){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Reference information is missing."
		];

	}elseif($lead->have_reference==1 && $lead->references()->doesntExist()){

		return [
			'status'=>false,
			'msg'=>"Sorry!, Reference information is missing."
		];

	}

	return [
		'status'=>TRUE,
		'msg'=>"Information is completed to submit this application."
	];

}

function new_query_number($office_id){

	$monthly_upload = \DB::table('leads')->where(
		'office_id', $office_id
	)->whereYear(
		'created_at', '=', now()->format('Y')
	)->whereMonth(
		'created_at', '=', now()->format('m')
	)->count();

	do{

		$query_number=now()->format('M-y').'-'.++$monthly_upload;

    }while(\DB::table('leads')->where([
    	'office_id'=>$office_id,
    	'query_number'=>$query_number
    ])->exists());

    return $query_number;

}
function assessment_reference(){

	$monthly_upload = \DB::table('assessments')->whereYear(
		'created_at', '=', now()->format('Y')
	)->whereMonth(
		'created_at', '=', now()->format('m')
	)->count();

	do{

		$reference=now()->format('Ym').''.++$monthly_upload;

    }while(\DB::table('assessments')->where([
    	'reference'=>$reference
    ])->exists());

    return $reference;

}

function check_notification_settings($company_id, $setting_id){

	return model('NotificationSettingValue')::where([
		'company_id'=>$company_id,
		'setting_id'=>$setting_id,
		'setting_value'=>1
	])->exists();

}

function sorten_string($string, $length=20){

	if(strlen($string) > $length){

	    return substr($string, 0, $length).'...';

	}else return $string;


}

function update_student_email(\App\Models\Lead $lead, $old_email){

	$primary_email=cn($lead, 'leadContact.email', NULL);

	if(empty($primary_email)) return NULL;

	$primary_email_exists=model('Student')::where([
		'email'=>$primary_email
	])->exists();

	if($primary_email_exists) return NULL;

	model('Student')::where([
		'email'=>$old_email,
		'lead_id'=>$lead->id
	])->update([
		'email'=>$primary_email
	]);

	\DB::table('student_password_resets')->where([
		'email'=>$old_email
	])->update([
		'email'=>$primary_email
	]);

	return TRUE;

}

function lead_has_applyuser_enrollment(\App\Models\Lead $lead, $conditions=NULL){

	$query=\DB::table('apply_applications')->where([
		'lead_id'=>$lead->id
	])->whereNotNull('enrollment_id');

	if($conditions && is_array($conditions)){
		$query->where($conditions);
	}

	return $query->exists();

}

function upload_aws_media(
	\Illuminate\Http\UploadedFile $file,
	$args=[],
	string $folder_path=NULL
){

	if(empty($folder_path)) $folder_path='aws_media';
	else $folder_path=trim($folder_path, '/');

	$attr=[
		'model'=>NULL,
		'model_id'=>NULL,
		'folder_path'=>$folder_path
	];

	if($args) $attr=array_merge($attr, $args);

	$aws_media=\App\Models\AwsMedia::create($attr);
	$aws_media->original_name=$file->getClientOriginalName();
	$aws_media->extension=$file->getClientOriginalExtension();
	$aws_media->type=$file->getMimeType();
	$aws_media->size=$file->getSize();

	do{
    	$filename=uniqid($aws_media->id).'.'.$aws_media->extension;
	}while(\Storage::disk('s3')->exists($folder_path.'/'.$filename));

	$aws_media->file=$filename;
	$aws_media->save();

	$file->storeAs($folder_path, $filename, 's3');

	//\Storage::disk('media')->put($media->file, $file->getRealPath());

	return $aws_media;

}

function delete_aws_media($id_or_file){

	$aws_media=NULL;

	if(is_int($id_or_file)){

		$aws_media=\App\Models\AwsMedia::find($id_or_file);

	}elseif(is_string($id_or_file)){

		$aws_media=\App\Models\AwsMedia::Where('file', $id_or_file)->first();

	}

	if(empty($aws_media)) return FALSE;

	if(empty($aws_media->folder_path)) $folder_path='aws_media';
	else $folder_path=$aws_media->folder_path;

	if(\Storage::disk('s3')->exists($folder_path.'/'.$aws_media->file)){

		\Storage::disk('s3')->delete($folder_path.'/'.$aws_media->file);

	}

	if($aws_media->delete()) return TRUE;
	return FALSE;

}

function aws_media_url($id_or_file){

	$aws_media=NULL;

	if(is_int($id_or_file)){

		$aws_media=\App\Models\AwsMedia::find($id_or_file);

	}elseif(is_string($id_or_file)){

		$aws_media=\App\Models\AwsMedia::Where('file', $id_or_file)->first();

	}

	if(empty($aws_media)) return FALSE;

	if(empty($aws_media->folder_path)) $folder_path='aws_media';
	else $folder_path=$aws_media->folder_path;

	return \Storage::disk('s3')->url($folder_path.'/'.$aws_media->file);

}


if(!function_exists('named_aws_media')){

	function named_aws_media(\App\Models\AwsMedia $aws_media, $suffix=NULL){

		$new_filename='download_'.uniqid();
		$lead=$aws_media->lead;

		if($lead){
			$new_filename=str_slug("{$lead->given_name}_{$lead->family_name}_{$aws_media->document_type}", "_");
		}

		if($suffix){

			$new_filename.='_'.str_slug($suffix, '_').'.'.$aws_media->extension;

		}else $new_filename.='.'.$aws_media->extension;

		return $new_filename;

	}

}


function download_aws_media($aws_media_id, string $suffix=NULL){

	$aws_media=\App\Models\AwsMedia::find($aws_media_id);

	if(empty($aws_media)) return abort(404);

	$file_exists=\Storage::disk('s3')->exists($aws_media->folder_path.'/'.$aws_media->file);

	if(!$file_exists) return abort(404);

	/*$new_filename='download_'.uniqid();
	$lead=$aws_media->lead;

	if($lead){

		$new_filename=str_slug("{$lead->given_name}_{$lead->family_name}_{$aws_media->document_type}", "_");

	}

	if($suffix){

		$new_filename.='_'.str_slug($suffix, '_').'.'.$aws_media->extension;

	}else $new_filename.='.'.$aws_media->extension;*/

	$new_filename=named_aws_media($aws_media, $suffix);

    $headers=[];

    return \Storage::disk('s3')->download(
        $aws_media->folder_path.'/'.$aws_media->file,
        $new_filename,
        $headers
    );

}

function update_aws_media(
	$aws_media_id,
	\Illuminate\Http\UploadedFile $new_file
){

	$aws_media=\App\Models\AwsMedia::find($aws_media_id);

	if(empty($aws_media)) return FALSE;

	if(empty($aws_media->folder_path)) $folder_path='aws_media';
	else $folder_path=$aws_media->folder_path;

	$old_file=$folder_path.'/'.$aws_media->file;

	$aws_media->original_name=$new_file->getClientOriginalName();
	$aws_media->extension=$new_file->getClientOriginalExtension();
	$aws_media->type=$new_file->getMimeType();
	$aws_media->size=$new_file->getSize();

	do{
    	$filename=uniqid($aws_media->id).'.'.$aws_media->extension;
	}while(\Storage::disk('s3')->exists($folder_path.'/'.$filename));

	$aws_media->file=$filename;
	$aws_media->save();

	$new_file->storeAs($folder_path, $filename, 's3');

	if(\Storage::disk('s3')->exists($old_file)){

		\Storage::disk('s3')->delete($old_file);

	}

	return $aws_media;

}


function enroll_app_method_processing_time(\App\Models\Enrollment $enroll){

	$carbon=new \Carbon\Carbon;

	if(empty($enroll->sams_apply)) return FALSE;

	if($enroll->application_status!=3) return FALSE;

	$enroll_status_history=\DB::table('enrollment_status_history')->where([
		'enrollment_id'=>$enroll->id,
		'status_type'=>1,
		'cur_status'=>3
	])->first();

	if(empty($enroll_status_history)) return FALSE;

	$status_update_date=$carbon->parse($enroll_status_history->created_at);

	$uni_course_level_application=\DB::table('uni_course_level_applications')->where([
		'university_id'=>$enroll->university_id,
		'level_id'=>$enroll->level_id,
		'company_id'=>1000
	])->first();

	if($uni_course_level_application && $uni_course_level_application->processing_time){

		$processing_time=$uni_course_level_application->processing_time;

		$target_date=$status_update_date->addDays($processing_time+1);

		return $carbon->now()->diffInDays($target_date, FALSE);

	}else return FALSE;

}
function sams_apply_mode(){

	$data = model('ApplySatting')::find(1);
	if($data && $data->sams_apply_mode){
		return true;
	}else{
		return false;
	}

}

if(!function_exists('diff_in_days')){

	function diff_in_days($sd, $ed){

		//$sd=Start Date, $ed=End Date
		$c=new \Carbon\Carbon;

		if(is_string($sd)) $sd=$c->parse($sd);

		if(is_string($ed)) $ed=$c->parse($ed);

		return $sd->diffInDays($ed, FALSE);

	}

}

if(!function_exists('public_file_exists')){

	function public_file_exists($path, $default_file="assets/img/placeholder_new.png"){

		$path=ltrim($path, '/');

	    if(file_exists(public_path($path))) return asset($path);

	    if($default_file) return asset($default_file);

	    return NULL;

	}

}

if(!function_exists('agent_not_permitted')){

	function agent_not_permitted($permission_name){

		$agent=auth_user();
		$permission = \DB::table('permissions')->where([
			'name'=>$permission_name,
			'status'=>1
		])->first();
		if(empty($permission)) return TRUE;

		$agent_permission_exists = \DB::table('model_has_permissions')
		         ->where(['permission_id'=> $permission->id,
			      'model_id'=>$agent->id,
			     'model_type'=>'App\Models\Agent'
			])->exists();
		
		if($agent_permission_exists){

		   return FALSE;

		}else return TRUE;

	}

}

if(!function_exists('agent_has_permission')){

	function agent_has_permission($permission_name){

		$agent=auth_user();

		$permission=\DB::table('permissions')->where([
			'name'=>$permission_name,
			'status'=>1,
			'guard_name'=>'agent'
		])->first();

		if(empty($permission)) return FALSE;

		$agent_permission_exists=\DB::table('model_has_permissions')->where([
			'permission_id'=> $permission->id,
			'model_id'=>$agent->id,
			'model_type'=>'App\Models\Agent'
		])->exists();
		
		if($agent_permission_exists) return TRUE;
		else return FALSE;

	}

}
if(!function_exists('task_notification')){

	function task_notification($task_id,$action,$text){

		$agent=auth_user();
		$task = model('Task')::find($task_id);
		$agentIds = model('AgentTask')::where('task_id',$task->id)->get()->pluck('agent_id')->toArray();
        $userToNotify = model('Agent')::whereIn('id',$agentIds)->get();
        
        if (count($userToNotify)>0) {
	        foreach ($userToNotify as $key => $user) {
	            \Notification::send($user, new \App\Notifications\TaskNotification($task, $agent,$action,$text));
	        }
        }

		return TRUE;
	}

}

if(!function_exists('ext_flag_url')){

	function ext_flag_url($code, $size=64, $style='flat'){

		$code=strtolower($code);
		return "https://www.countryflags.io/{$code}/{$style}/{$size}.png";

	}

}

if(!function_exists('verified_email_settings')){

	function verified_email_setting(\App\Models\Office $office){

		return \DB::table('office_email_settings')->where([
			'office_id'=>$office->id,
			'is_primary'=>1
		])->whereNotNull(
			'verified_as_sender'
		)->first();

	}

}

if(!function_exists('mail_counter')){

	function mail_counter(
		\App\Models\Office $office, $email_sent=1, $args=[]
	){

		try{

			$email_setting=verified_email_setting($office);

			model('MailCounter')::create([
				'company_id'=>$office->company_id,
				'office_id'=>$office->id,
				'email_setting_id'=>empty($email_setting->id)?NULL:$email_setting->id,
				'email_sent'=>$email_sent,
				'creator_id'=>empty($args['creator_id'])?NULL:$args['creator_id']
			]);

		}catch(\Exception $ex){

		}

	}

}

if(!function_exists('adjustment_commission_addition_deduction')){

	function adjustment_commission_addition_deduction($account_id){

		$account_confirm = model('AccountConfirm')::find($account_id);
		if (!empty($account_confirm)) {
			$account_addition = model('AccountAdditionDeduction')::where('account_confirm_id',$account_confirm->id)->where('type','addition')->sum('amount');
			$account_deduction = model('AccountAdditionDeduction')::where('account_confirm_id',$account_confirm->id)->where('type','deduction')->sum('amount');
			
			if ($account_addition>$account_deduction) {
				$account_confirm->adjustment_type ='addition';
				$account_confirm->adjustment_amount =$account_addition-$account_deduction;
			}elseif ($account_addition<$account_deduction) {
				$account_confirm->adjustment_type ='deduction';
				$account_confirm->adjustment_amount =$account_deduction-$account_addition;
			}else{
				$account_confirm->adjustment_amount =0;
			}
			$account_confirm->update();
		}
		return true;

	}

}
if(!function_exists('billing_transaction_success')){

	function billing_transaction_success($invoice_id, $transaction){
		$agent = Auth::guard('agent')->user();
		$invoice = model('SamsInvoice')::find($invoice_id);
		$invoice->payment_status = 'Paid';
        $invoice->payment_method = 'Credit Card';
        $invoice->transaction_id = $transaction->id;
        $invoice->transaction_by = $agent->id;
        $invoice->start_date = now();
        $invoice->end_date = now()->addMonths($invoice->pricing_period);
        $invoice->payment_date = now();
        $invoice->update();
        if ($invoice->invoice_type =='Addon') {
            $company_package = model('CompanyPackage')::where('company_id',$agent->company_id)->where('billing_year',now()->format('Y'))->where('billing_month',now()->format('m'))->orderBy('id','DESC')->first();
            if (!empty($company_package)) {
                $cp = \App\Models\CompanyPackage::find($company_package->id);
                $cp->num_of_user =  $cp->num_of_user + $invoice->invoice_details->sum('num_of_user');
                $cp->num_of_email = $cp->num_of_email + $invoice->invoice_details->sum('num_of_email');
                $cp->num_of_storage = $cp->num_of_storage + $invoice->invoice_details->sum('num_of_storage');
                $cp->update();
            }else{
                $cp = new \App\Models\CompanyPackage;
                $cp->name = $invoice->package->name;
                $cp->package_id = $invoice->package_id;
                $cp->price = $invoice->net_total / $invoice->pricing_period;
                $cp->billing_month = now()->format('m');
                $cp->billing_year = now()->format('Y');
                
                $cp->billing_start_datetime=now()->toDateTimeString();
                $cp->billing_end_datetime=now()->addDays(30)->toDateTimeString();

                $cp->num_of_office = $invoice->invoice_details->sum('num_of_office');
                $cp->num_of_user = $invoice->invoice_details->sum('num_of_user');
                $cp->num_of_leads = $invoice->invoice_details->sum('num_of_leads');
                $cp->num_of_email = $invoice->invoice_details->sum('num_of_email');
                $cp->num_of_storage = $invoice->invoice_details->sum('num_of_storage');
                $cp->company_id = $agent->company_id;
                $cp->added_by = $agent->id;
                $cp->save();
            }
            
        }else{
            $agent_company = model('Company')::find($agent->company_id);
            if ($agent_company->expired_date > now()->format('Y-m-d') && $agent_company->is_trial=='0') {
                
                $agent_company->expired_date = now()->parse($agent_company->expired_date)->addMonths($invoice->pricing_period)->format('Y-m-d');
            }else{
                $agent_company->expired_date = now()->addMonths($invoice->pricing_period)->format('Y-m-d');
            }
            $auto_invoice_date = new \Carbon\Carbon($agent_company->expired_date);
            $agent_company->is_trial=0;
            $agent_company->auto_invoice_date= $auto_invoice_date->subDays(7)->format('Y-m-d');
            $agent_company->is_invoice=0;
            $agent_company->membership=$invoice->package_id;
            $agent_company->update();

            $company_package = model('CompanyPackage')::where('company_id',$agent->company_id)->orderBy('id','DESC')->first();
            if (!empty($company_package)) {
                $last_invoice_date = $company_package->billing_year.'-'.$company_package->billing_month;
                if ($last_invoice_date >= now()->format('Y-m')) {
                    $single_price = $invoice->net_total / $invoice->pricing_period;
                    $now = new \Carbon\Carbon($last_invoice_date);
                    for ($i=1; $i <= $invoice->pricing_period; $i++) {
                        $now = $now->addMonths(1); 
                        $cp = new \App\Models\CompanyPackage;
                        $cp->name = $invoice->package->name;
                        $cp->package_id = $invoice->package_id;
                        $cp->price = $single_price;
                        $cp->billing_month = $now->format('m');
                        $cp->billing_year = $now->format('Y');

                        $bill_start_dt=clone $now;

                		$cp->billing_start_datetime=$bill_start_dt->toDateTimeString();
                		$cp->billing_end_datetime=$bill_start_dt->addDays(30)->toDateTimeString();

                        $cp->num_of_office = $invoice->invoice_details->sum('num_of_office');
                        $cp->num_of_user = $invoice->invoice_details->sum('num_of_user');
                        $cp->num_of_leads = $invoice->invoice_details->sum('num_of_leads');
                        $cp->num_of_email = $invoice->invoice_details->sum('num_of_email');
                        $cp->num_of_storage = $invoice->invoice_details->sum('num_of_storage');
                        $cp->company_id = $agent->company_id;
                        $cp->added_by = $agent->id;
                        $cp->save();  
                    }
                }else{
                    $single_price = $invoice->net_total / $invoice->pricing_period;
                    $now = now();
                    for ($i=1; $i <= $invoice->pricing_period; $i++) { 
                        
                        $cp = new \App\Models\CompanyPackage;
                        $cp->name = $invoice->package->name;
                        $cp->package_id = $invoice->package_id;
                        $cp->price = $single_price;
                        $cp->billing_month = $now->format('m');
                        $cp->billing_year = $now->format('Y');

                        $bill_start_dt=clone $now;

                		$cp->billing_start_datetime=$bill_start_dt->toDateTimeString();
                		$cp->billing_end_datetime=$bill_start_dt->addDays(30)->toDateTimeString();

                        $cp->num_of_office = $invoice->invoice_details->sum('num_of_office');
                        $cp->num_of_user = $invoice->invoice_details->sum('num_of_user');
                        $cp->num_of_leads = $invoice->invoice_details->sum('num_of_leads');
                        $cp->num_of_email = $invoice->invoice_details->sum('num_of_email');
                        $cp->num_of_storage = $invoice->invoice_details->sum('num_of_storage');
                        $cp->company_id = $agent->company_id;
                        $cp->added_by = $agent->id;
                        $cp->save();
                        $now = $now->addMonths(1);
                    }
                }
            }else{
                $single_price = $invoice->net_total / $invoice->pricing_period;
                $now = now();
                for ($i=1; $i <= $invoice->pricing_period; $i++) {
                    $cp = new \App\Models\CompanyPackage;
                    $cp->name = $invoice->package->name;
                    $cp->package_id = $invoice->package_id;
                    $cp->price = $single_price;
                    $cp->billing_month = $now->format('m');
                    $cp->billing_year = $now->format('Y');

                    $bill_start_dt=clone $now;

                	$cp->billing_start_datetime=$bill_start_dt->toDateTimeString();
                	$cp->billing_end_datetime=$bill_start_dt->addDays(30)->toDateTimeString();

                    $cp->num_of_office = $invoice->invoice_details->sum('num_of_office');
                    $cp->num_of_user = $invoice->invoice_details->sum('num_of_user');
                    $cp->num_of_leads = $invoice->invoice_details->sum('num_of_leads');
                    $cp->num_of_email = $invoice->invoice_details->sum('num_of_email');
                    $cp->num_of_storage = $invoice->invoice_details->sum('num_of_storage');
                    $cp->company_id = $agent->company_id;
                    $cp->added_by = $agent->id;
                    $cp->save();
                    $now = $now->addMonths(1);
                }
                
            }
            if($agent->company->company_package_current->num_of_user < count($agent->company->active_user)){
            	model('Agent')::where('company_id',$agent->company_id)->where('primary',0)->update(array('status' => 0));
            }
        }
		return true;

	}

}
if(!function_exists('billing_adjustment_conformation_success')){

	function billing_adjustment_conformation_success($invoice_id,$transaction){
		$agent = Auth::guard('agent')->user();
		$invoice = model('SamsInvoice')::find($invoice_id);
		$invoice->payment_status = 'Paid';
		if(!empty($transaction)){
	        $invoice->payment_method = 'Credit Card';
	        $invoice->transaction_id = $transaction->id;
	    }
        $invoice->transaction_by = $agent->id;
        $invoice->start_date = now();
        $invoice->end_date = now()->addMonths($invoice->pricing_period);
        $invoice->payment_date = now();
        $invoice->comments = 'Payment adjustment from previous package';
        $invoice->update();
        
        $agent_company = model('Company')::find($agent->company_id);
        
        $agent_company->expired_date = now()->addMonths($invoice->pricing_period)->format('Y-m-d');

        $auto_invoice_date = new \Carbon\Carbon($agent_company->expired_date);
        $agent_company->is_trial=0;
        $agent_company->auto_invoice_date= $auto_invoice_date->subDays(7)->format('Y-m-d');
        $agent_company->is_invoice=0;
        $agent_company->membership=$invoice->package_id;
        $agent_company->update();

        model('CompanyPackage')::whereRaw("DATE(CONCAT(billing_year,'-',billing_month,'-01')) >= '".now()->startOfMonth()->toDateString()."'")->where('company_id',$agent->company_id)->delete();
            
        $single_price = $invoice->net_total / $invoice->pricing_period;
        $now = now();
        for ($i=1; $i <= $invoice->pricing_period; $i++) {
            $cp = new \App\Models\CompanyPackage;
            $cp->name = $invoice->package->name;
            $cp->package_id = $invoice->package_id;
            $cp->price = $single_price;
            $cp->billing_month = $now->format('m');
            $cp->billing_year = $now->format('Y');

            $bill_start_dt=clone $now;

        	$cp->billing_start_datetime=$bill_start_dt->toDateTimeString();
        	$cp->billing_end_datetime=$bill_start_dt->addDays(30)->toDateTimeString();

            $cp->num_of_office = $invoice->invoice_details->sum('num_of_office');
            $cp->num_of_user = $invoice->invoice_details->sum('num_of_user');
            $cp->num_of_leads = $invoice->invoice_details->sum('num_of_leads');
            $cp->num_of_email = $invoice->invoice_details->sum('num_of_email');
            $cp->num_of_storage = $invoice->invoice_details->sum('num_of_storage');
            $cp->company_id = $agent->company_id;
            $cp->added_by = $agent->id;
            $cp->save();
            $now = $now->addMonths(1);
        }
                
       if($agent->company->company_package_current->num_of_user < count($agent->company->active_user)){
        	model('Agent')::where('company_id',$agent->company_id)->where('primary',0)->update(array('status' => 0));
        } 
        
		return true;

	}

}

if(!function_exists('ticketNoGenerate')){

	function ticketNoGenerate(){
	    $currentId = \DB::table('manage_tickets')->count();

	    do{
	    	++$currentId;
	    	$currentIdExist =\DB::table('manage_tickets')->where('id',$currentId)->exists();
	    }while($currentIdExist); 
	     
	    return $currentId;
	}

}

if(!function_exists('ltz_carbon')){

	function ltz_carbon(\App\Models\Agent $agent=NULL){

		if(empty($agent)){
			$agent=\Auth::guard('agent')->user();
		}

		$c=new \Carbon\Carbon;

		if($agent && $agent->last_logged_timezone){
			$c->setTimezone($agent->last_logged_timezone);
			return $c;
		}

		return NULL;

	}

}

if(!function_exists('local_tz')){

	function local_tz(\App\Models\Agent $agent=NULL, $default='UTC'){

		if(empty($agent)) $agent=\Auth::guard('agent')->user();		

		if($agent && $agent->last_logged_timezone){
			return $agent->last_logged_timezone;
		}

		return $default;

	}

}


if(!function_exists('admin_local_tz')){

	function admin_local_tz(\App\Models\Admin $admin=NULL, $default='UTC'){

		if(empty($admin)) $admin=\Auth::guard('admin')->user();		

		if($admin && $admin->last_logged_timezone){
			return $admin->last_logged_timezone;
		}

		return $default;

	}

}

if(!function_exists('franchise_local_tz')){

	function franchise_local_tz(\App\Models\Applyuser $franchise=NULL, $default='UTC'){

		if(empty($franchise)) $franchise=\Auth::guard('franchise')->user();		

		if($franchise && $franchise->last_logged_timezone){
			return $franchise->last_logged_timezone;
		}

		return $default;

	}

}

if(!function_exists('utc_to_local')){

	function utc_to_local($tz, $time_str, $format='d M Y g:i A'){

		return \Carbon\Carbon::parse(
			$time_str
		)->setTimezone($tz)->format($format);

	}

}

if(!function_exists('total_login_user')){

	function total_login_user($company_id){

		$active_user = model('LoginRecords')::where('company_id',$company_id)->where('auth_type','agents')->get()->unique('auth_id')->count();
		return $active_user;

	}

}

if(!function_exists('use_storage')){
	function use_storage($company_id){
		$company_data = model('Company')::find($company_id);
		if (!empty($company_data)) {
			$bytes = $company_data->company_storage_uses->sum('size');
			if ($bytes>0) {
				$precision = 2;
			    $base = log($bytes, 1024);
			    $suffixes = array('B', 'KB', 'MB', 'GB', 'TB');
			    return number_format(round(pow(1024, $base - floor($base)), $precision)) .' '. $suffixes[floor($base)];
			}else{
				return 0;
			}
			
		}else{
			return 0;
		}
	}

}

if(!function_exists('demo_booking_time_slots')){

	function demo_booking_time_slots($key=NULL, $value=NULL){

		/*$time_slots=[
			1=>'09:00 AM', 2=>'10:00 AM', 3=>'11:00 AM',
			4=>'12:00 PM', 5=>'01:00 PM', 6=>'02:00 PM',
			7=>'03:00 PM', 8=>'04:00 PM', 9=>'05:00 PM',
			10=>'06:00 PM',	11=>'07:00 PM', 12=>'08:00 PM'
		];*/

		$time_slots=[
			1=>'09:00 AM', 2=>'10:00 AM', 3=>'11:00 AM',
			4=>'12:00 PM', 5=>'01:00 PM', 6=>'02:00 PM',
			7=>'03:00 PM', 8=>'04:00 PM'
		];

		if($key && $value){

			if(array_key_exists($key, $time_slots)){

				if($time_slots[$key]==$value){
					return [$key=>$value];
				}

			}else return NULL;

		}elseif($key){

			if(array_key_exists($key, $time_slots)){

				return $time_slots[$key];

			}else return NULL;

		}elseif($value){

			return array_search($value, $time_slots);

		}

		return $time_slots;

	}

}

if(!function_exists('lead_mail_reply_to')){

	function lead_mail_reply_to(\App\Models\Lead $lead){

		$counselor=$lead->supervisor;
		$office=$lead->office;

		$result=NULL;

		if($office && $office->email_reply_to_primary_email){

			$email_setting=verified_email_setting($office);
			$reply_name=cn($email_setting, 'sender_name', NULL);
			$reply_email=cn($email_setting, 'sender_email', NULL);

			if($reply_name && $reply_email){

				$result=new \stdClass;
				$result->reply_name=$reply_name;
				$result->reply_email=$reply_email;

			}

		}elseif($counselor){

			$result=new \stdClass;
			$result->reply_name=$counselor->name;
			$result->reply_email=$counselor->email;

		}

		return $result;		

	}

}

if(!function_exists('countries_timezone')){

	function countries_timezone($country_code, $first=TRUE){

		$timezones=\DateTimeZone::listIdentifiers(
			\DateTimeZone::PER_COUNTRY,
			$country_code
		);

		if($first){

			if(isset($timezones[0])){
				return $timezones[0];
			}else return NULL;

		}else return $timezones;

	}

}

if(!function_exists('get_country_from_timezone')){

	function get_country_from_timezone($timezone, $args=NULL){

		$tz=new \DateTimeZone($timezone);
		$country_info=$tz->getLocation();

		if($args && isset($country_info[$args])){

			return $country_info[$args];

		}elseif($country_info){

			return $country_info;
			
		}

		return NULL;

	}

}

if(!function_exists('make_api_token')){

	function make_api_token($table, $field='api_token'){

		$api_token=NULL;

		do{

			$api_token=\Illuminate\Support\Str::random(60);

			$api_token_exists=\DB::table($table)->where(
				$field, $api_token
			)->exists();

		}while($api_token_exists);
		
		return $api_token;

	}

}

if(!function_exists('convert_tz')){

	function convert_tz(
		$from_tz='UTC', $to_tz, $time_str
	){

		return \Carbon\Carbon::parse(
			$time_str, $from_tz
		)->setTimezone($to_tz);

	}

}

if(!function_exists('res_msg')){

	function res_msg(String $msg, Int $code=200, Array $data=NULL){

		return response(['msg'=>$msg, 'data'=>$data], $code);
	}
}

if(!function_exists('aws_media_exists')){

	function aws_media_exists($media_id){

		$aws_media=\App\Models\AwsMedia::find($media_id);

		if(empty($aws_media)) return FALSE;

		if(empty($aws_media->folder_path)) $folder_path='aws_media';
		else $folder_path=$aws_media->folder_path;

		$old_file=$folder_path.'/'.$aws_media->file;

		if(\Storage::disk('s3')->exists($old_file)){

			return TRUE;

		}else return FALSE;

	}

}

if(!function_exists('media_exists')){

	function media_exists($media_id){

		$media=\App\Models\Media::find($media_id);

		if(empty($media)) return FALSE;

		if(\Storage::disk('media')->exists($media->file)){

			return TRUE;

		}else return FALSE;

	}

}

if(!function_exists('tmp_aws_media')){

   function tmp_aws_media($aws_media){

   		if(is_int($aws_media)){
   			$aws_media=\App\Models\AwsMedia::find($aws_media);
   		}

   		if(!$aws_media instanceof \App\Models\AwsMedia){
   			return NULL;
   		}

		$file_exists = \Storage::disk('tmp_aws_media')->exists($aws_media->file);

        if(empty($file_exists)){ 
            $content = \Storage::disk('s3')->get($aws_media->folder_path.'/'.$aws_media->file);  
            \Storage::disk('tmp_aws_media')->put($aws_media->file, $content); 
        } 

        $url = \Storage::disk('tmp_aws_media')->url(
            $aws_media->file
        );
 
        return $url; 

   }

}

if(!function_exists('upper_case_token_status')){
	
	function upper_case_token_status($str){
		return strtoupper($str);
	}
}


if(!function_exists('pkg_email_quota')){

	function pkg_email_quota(
		\App\Models\Company $company,
		Int $email_to_send
	){

		/*To overwrite restriction from .env file*/
		$env=env('RESTRICTED_EMAIL_QUOTA', TRUE); //set default true
		if($env===FALSE) return TRUE;

		$carbon=new \Carbon\Carbon;

		$pkg=\App\Models\CompanyPackage::where([
			'status'=>1,
			'company_id'=>$company->id,
			'billing_year'=>$carbon->year,
			'billing_month'=>$carbon->month,
		])->orderBy(
			'id', 'DESC'
		)->first();

		if(empty($pkg)) return FALSE;

		$start_dt=$carbon->parse($pkg->billing_start_datetime);
		$end_dt=$carbon->parse($pkg->billing_end_datetime);

		$email_sent=\App\Models\MailCounter::where([
			'company_id'=>$company->id
		])->whereBetween('created_at', [
			$start_dt->toDateTimeString(),
			$end_dt->toDateTimeString()
		])->sum('email_sent');

		if($pkg->num_of_email >= ($email_sent + $email_to_send)){

			return (Object) [
				'email_quota'=>$pkg->num_of_email,
				'email_sent'=>(Int) $email_sent,
				'available_quota'=>($pkg->num_of_email - $email_sent)
			];

		}else return FALSE;

	}

}

if(!function_exists('laravel_paginate_array')){

	function laravel_paginate_array($total, $per_page, $current_page=NULL, $array_data){

	    if(empty($current_page)) $current_page=1;

	    $current_url=url()->current();
	    $query_string=request()->getQueryString();

	    if($query_string){

	        $query_string=str_replace([
	            "&page={$current_page}&",
	            "&page={$current_page}",
	            "page={$current_page}&",
	            "page={$current_page}"
	        ], '', $query_string);

	    }

	    if($total > 0) $last_page=ceil($total / $per_page);
	    else $last_page=$current_page;

	    if($current_page==$last_page) $next_page=NULL;
	    else $next_page=$current_page+1;

	    if($next_page && $query_string){
	        $next_page_url="{$current_url}?{$query_string}&page={$next_page}";
	    }elseif($next_page){
	        $next_page_url="{$current_url}?page={$next_page}";
	    }else $next_page_url=NULL;

	    if($current_page > 1 && $query_string){
	        $prev_page_url="{$current_url}?{$query_string}&page=".($current_page-1);
	    }if($current_page > 1){
	        $prev_page_url="{$current_url}?page=".($current_page-1);
	    }else $prev_page_url=NULL;

	    if($current_page==$last_page){

	        $from=($per_page*($current_page-1))+1;
	        $to=($per_page*($current_page-1))+($total%$per_page);

	    }elseif($current_page > 1){

	        $from=($per_page*($current_page-1))+1;
	        $to=($per_page*($current_page-1))+$per_page;

	    }else{

	        $from=1;
	        $to=$per_page;

	    }

	    if($query_string){
	        $first_page_url="{$current_url}?{$query_string}&page=1";
	        $last_page_url="{$current_url}?{$query_string}&page={$last_page}";
	    }else{
	        $first_page_url="{$current_url}?page=1";
	        $last_page_url="{$current_url}?page={$last_page}";
	    }

	    return [
	        'total'=>$total,
	        'per_page'=>$per_page,
	        'current_page'=>$current_page,
	        'last_page'=>$last_page,
	        'first_page_url'=>$first_page_url,
	        'last_page_url'=>$last_page_url,
	        'next_page_url'=>$next_page_url,
	        'prev_page_url'=>$prev_page_url,
	        'path'=>$current_url,
	        'from'=>$from,
	        'to'=>$to,
	        'data'=>$array_data
	    ];

	}
}

if(!function_exists('phone_code')){

	function phone_with_code($country, $pn){

		if(is_int($country)) $country=\App\Models\Country::find($country);
		elseif(is_object($country)){
			
		}else return $pn;

		return empty($country->calling_code)?$pn:"+{$country->calling_code} $pn";

	}

}