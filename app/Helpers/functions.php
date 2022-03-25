<?php



$helpers=[
	'dDate',
	'crud_log',
	'cn',
	'no_img',
	'model',
	'default_avatar',
	'agent_avatar',
	'nf',
	'flag_url',
	'die_log',
	'fDate',
	'upload_media',
	'delete_media',
	'media_url',
	'months',
	'active',
	'auth_user',
	'auth_company',
	'convert_title_case',
	'sorten_string',
	'upload_aws_media',
	'delete_aws_media',
	'aws_media_url',
	'named_aws_media',
	'download_aws_media',
	'update_aws_media',
	'gen_agent_code',
	'gen_student_code',
	'gen_agent_student_list_code',
	'act_log',
	'validate_ajax',
	'name_initials',
	'get_status',
	'act_logs',
	'postmark_tsn_email',
	'get_statuses',
	'diff_in_days',
	'public_file_exists',
	'ltz_carbon',
	'local_tz',
	'utc_to_local',
	'countries_timezone',
	'get_country_from_timezone',
	'convert_tz',
	'res_msg',
	'aws_media_exists',
	'media_exists',
	'tmp_aws_media',
	'laravel_paginate_array',
	'phone_with_code',
	'get_commission',
	'has_permission',
	'parse_excel_date'
];

$helper_exists=FALSE;

foreach($helpers as $helper){

	$helper_exists=function_exists($helper);
	if($helper_exists) break;

}

if($helper_exists) die("Defined helper function {$helper} already exists.");
else{

	function dDate($date=NULL, $format='d M Y', $default='N/A'){

		if(empty($format)) $format='d M Y';
	
		if(empty($date)) return $default;
		return date($format, strtotime($date));
	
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

	function no_img($url='static/img/no_img-1.jpg'){
		return asset($url);
	}

	function model($name){

		return "\\App\\Models\\{$name}";
	
	}

	function default_avatar($path="static/img/default_avatar.png"){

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
	
	function flag_url($code, $size='1x1'){
		//alt size 4x3
		return asset("static/flags/{$size}/".strtolower($code).".svg");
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
	
	function auth_user($guard='agent'){
		return \Auth::guard($guard)->user();
	}
	
	function auth_company(){
	
		$agent=\Auth::guard('agent')->user();
	
		if($agent){
			return \App\Models\Company::find($agent->company_id);
		}
	
		return NULL;
	
	} 
	
	function convert_title_case($str){
		return ucwords(str_replace(['_', '-', ','], ' ', $str));
	}
	
	function sorten_string($string, $length=20){
	
		if(strlen($string) > $length){
	
				return substr($string, 0, $length).'...';
	
		}else return $string;
	
	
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

	function gen_agent_code($uni_id, $agent_company_id){

		$count_agent=\App\Models\AgentCompany::count();
			return 'A'.$uni_id.$agent_company_id.str_pad(++$count_agent, 6, '0', STR_PAD_LEFT);
			 
	}

	function gen_student_code($agent_student_id){
	
			return 'S'.str_pad($agent_student_id, 6, '0', STR_PAD_LEFT);
			 
	}
	
	function gen_agent_student_list_code($agent_id, $intake_id){
		$agent = model('AgentCompany')::find($agent_id);
		$intake = model('UniversityIntake')::find($intake_id);
		$intake_year_month = \Carbon\Carbon::parse($intake->month)->format('Ym');
	
		return strtoupper($intake_year_month.$agent->agent_code);
	}
	
	function act_log(Array $args, Bool $return_data=FALSE){
	
		$log_code=\App\Models\Status::where([
			'active'=>1,
			'code'=>empty($args['code'])?NULL:$args['code']
		])->first();

		$data=[
			'model'=>empty($args['model'])?NULL:get_class($args['model']),
			'model_id'=>empty($args['model'])?NULL:$args['model']->id,
			'log_type_id'=>$log_code?$log_code->id:NULL,
			'action'=>empty($args['action'])? 'General' : $args['action'],
			'data'=>empty($args['data'])? NULL : json_encode($args['data']),
			'subject'=>empty($args['subject'])?'Not Specified':$args['subject'],
			'description'=>empty($args['desc'])?NULL:$args['desc'],
			'creator_id'=>empty($args['user'])?NULL:$args['user']->id,
			'value'=>empty($args['value'])?NULL:$args['value']
		];

		if(!$return_data){

			return \App\Models\ActivityLog::create($data);

		}else return $data;
	
	}
	
	function validate_ajax(array $rules, array $msg=[]){
	
		$validator=\Validator::make(request()->all(), $rules, $msg);
	
		if($validator->fails()){
	
			$errors=$validator->errors()->all();
	
			$result=[
				'error'=>TRUE,
				'msg'=>response(['msg'=>$errors[0]], 422)
			];            
	
		}else{
	
			$result=[
				'error'=>FALSE,
				'msg'=>NULL
			];
	
		}
	
		return (Object) $result;
		
	
	}
	
	function name_initials($name){
	
			$nameParts=explode(' ', trim($name));
			$firstName=array_shift($nameParts);
			$lastName=array_pop($nameParts);
		return strtoupper(mb_substr($firstName, 0, 1) . mb_substr($lastName, 0, 1));
	
	}
	
	function get_status($args){
	
		$qb=\App\Models\Status::where('active', 1);
	
		if(is_string($args)) $qb->where('code', $args);
		elseif(is_int($args)) $qb->where('id', $args);
		else return new \App\Models\Status;
	
		return $qb->first();
	
	}
	
	function act_logs(Object $model, $log_code=NULL){
	
		$qb=\App\Models\ActivityLog::where([
			'model'=>get_class($model),
			'model_id'=>$model->id
		]);
	
		if($log_code){
			$qb->where('log_type_id', get_status('act_log_bulk_as_verified')->id);
		}
	
		return $qb;
	
	}
	
	function postmark_tsn_email($from, $to, $subject, $body){
	
		$postmark_api_token=config('postmark.api_token');

		$test_email=config('postmark.batch_test_email', FALSE);

		if($test_email===FALSE) $to_email=$to;
		else $to_email=$test_email;
	
		if(empty($postmark_api_token)){	
			throw new \Exception('Postmark api credential is missing.');
		}else{
			$postmark_client=new \App\Helpers\Postmark\PostmarkClient($postmark_api_token);
		}
	
		try{
	
			$sendResult = $postmark_client->sendEmail(
				$from, 
				$to_email, 
				$subject,
				$body
			);
	
			return (Object) [
				'status'=>true, 
				'message'=>$sendResult->MessageID, 
			];
	
		}catch(\App\Helpers\Postmark\PostmarkException $ex){
	
			return (Object) [
				'status'=>false, 
				'message'=>$ex->message, 
			];
		}
	}
	
	function get_statuses($group_code){
	
		return \App\Models\Status::where([
			'active'=>1
		])->whereHas('group', function($q)use($group_code){
			$q->where('code', $group_code);
		})->orderBy('serial')->get();
	
	}

	function diff_in_days($sd, $ed){

		//$sd=Start Date, $ed=End Date
		$c=new \Carbon\Carbon;

		if(is_string($sd)) $sd=$c->parse($sd);

		if(is_string($ed)) $ed=$c->parse($ed);

		return $sd->diffInDays($ed, FALSE);

	}

	function public_file_exists($path, $default_file="assets/img/placeholder_new.png"){

		$path=ltrim($path, '/');

	    if(file_exists(public_path($path))) return asset($path);

	    if($default_file) return asset($default_file);

	    return NULL;

	}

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

	function local_tz(\App\Models\Agent $agent=NULL, $default='UTC'){

		if(empty($agent)) $agent=\Auth::guard('agent')->user();		

		if($agent && $agent->last_logged_timezone){
			return $agent->last_logged_timezone;
		}

		return $default;

	}

	function utc_to_local($tz, $time_str, $format='d M Y g:i A'){

		return \Carbon\Carbon::parse(
			$time_str
		)->setTimezone($tz)->format($format);

	}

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

	function convert_tz(
		$from_tz='UTC', $to_tz, $time_str
	){

		return \Carbon\Carbon::parse(
			$time_str, $from_tz
		)->setTimezone($to_tz);

	}

	function res_msg(String $msg, Int $code=200, Array $data=NULL){

		return response(['msg'=>$msg, 'data'=>$data], $code);
	}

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

	function media_exists($media_id){

		$media=\App\Models\Media::find($media_id);

		if(empty($media)) return FALSE;

		if(\Storage::disk('media')->exists($media->file)){

			return TRUE;

		}else return FALSE;

	}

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

	function phone_with_code($country, $pn){

		if(is_int($country)) $country=\App\Models\Country::find($country);
		elseif(is_object($country)){
			
		}else return $pn;

		return empty($country->calling_code)?$pn:"+{$country->calling_code} $pn";

	}

	function get_commission(
		\App\Models\UniversityIntake $intake,
		\App\Models\AgentCompany $agent,
		\App\Models\AgentStudent $agent_stu=NULL
	){

		$uni_comm=\App\Helpers\ProcessCommission::init($intake, $agent);
		if($agent_stu) $uni_comm->setAgentStudent($agent_stu);
		return $uni_comm->getCommission();

	}

	function has_permission(\App\Models\User $user, $permit){

		$permit_disabled=config('permission.disable_role_permission');

		if($permit_disabled) return TRUE;

		$permit_exists=\DB::table('users')->join(
			'user_roles', 'users.id', '=', 'user_roles.user_id'
		)->join(
			'role_permits', 'user_roles.role_id', '=', 'role_permits.role_id'
		)->join(
			'permits', 'role_permits.permit_id', '=', 'permits.id'
		)->where([
			'permits.permit_code'=>$permit,
			'permits.active'=>1,
			'users.id'=>$user->id
		])->exists();

		/* if(empty($permit_exists)){

			$permit_exists=\DB::table('users')->join(
				'user_permissions', 'users.id', '=', 'user_permissions.user_id'
			)->join(
				'permits', 'user_permissions.permission_id', '=', 'permits.id'
			)->where([
				'permits.permit_code'=>$permit,
				'permits.active'=>1,
				'users.id'=>$user->id
			])->exists();

		} */

		return $permit_exists;
		
	}

	function hash_ids ($value, $encode = TRUE) {
		$hash_ids=new Hashids\Hashids('hashids_for_passing_url_id', 32);
		if ($encode) {
			return $hash_ids->encode($value);
		} else {
			return $hash_ids->decode($value);
		}
	}

	function parse_excel_date($dt){

		try{

			if(empty($dt)){
				return NULL;
			}elseif(is_string($dt)){

					return \Carbon\Carbon::createFromFormat('d/m/Y', $dt);
	
			}elseif(is_int($dt)){
	
				$excel_dt=\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($dt);
				return \Carbon\Carbon::parse($excel_dt);
	
			}else return NULL;

		}catch(\Exception $ex){
			return NULL;
		}

	}

}

