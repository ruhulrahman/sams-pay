<?php

namespace App\Http\Controllers\Api\V1\Uclan;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class AjaxController extends Controller{

	public function get(Request $req, $name){

		$auth_user = $req->user();
		// $auth_user->user_permissions = $auth_user->user_permissions;
		$auth_uni = $auth_user->university;
		$carbon = new Carbon;
		$default_per_page = 50;

		if($name=="get_email_config"){

			return res_msg('University email configurations', 200, [
				'mail_config'=>model('EmailDriverConfig')::where([
					'uni_id'=>$auth_uni->id
				])->first()
			]);

		}

		return response(['msg' => 'Name argument not specified.'], 403);

	}

	public function post(Request $req, $name){

		$auth_user = $req->user();
		$auth_uni = $auth_user->university;
		$carbon = new Carbon;

		if($name=="save_email_config"){

			$v_rules=[
				'driver_type'=>'required|in:postmark,mailgun',
				'sender_domain'=>'required',
				'api_key'=>'required',
				'mail_from_name'=>'required',
				'mail_from_email'=>'required',
			];

			$v=validate_ajax($v_rules, [
				'driver_type.required'=>'Select email config type from dropdown.',
				'mail_from_name.required'=>'Sender name can\'t be empty.',
				'mail_from_email.required'=>'Sender email address can\'t be empty.',
			]);

			if($v->error) return $v->msg;

			if(
				$req->driver_type=='postmark' &&
				empty($req->postmark_message_stream)
			){

				return res_msg('Please insert message stream information.', 422);

			}

			if($req->id){

				$email_driver_config=model('EmailDriverConfig')::where([
					'id'=>$req->id,
					'uni_id'=>$auth_uni->id
				])->first();

				if(empty($email_driver_config)){
					return res_msg('Invalid email configuration.', 422);
				}

				$email_driver_config->editor_id=$auth_user->id;
				$email_driver_config->updated_at=now()->toDateTimeString();

				$msg="Email configuration updated successfully!.";

			}else{

				$email_driver_config=new \App\Models\EmailDriverConfig([
					'uni_id'=>$auth_uni->id,
					'creator_id'=>$auth_user->id,
					'created_at'=>now()->toDateTimeString()
				]);

				$msg="Email configuration saved successfully!.";

			}

			$email_driver_config->fill([
				'driver_type'=>$req->driver_type,
				'sender_domain'=>$req->sender_domain,
				'api_key'=>$req->api_key,
				'postmark_message_stream'=>$req->postmark_message_stream,
				'mail_from_name'=>$req->mail_from_name,
				'mail_from_email'=>$req->mail_from_email,
			]);

			$email_driver_config->save();

			return res_msg($msg);

		}elseif($name=="send_invitation_emails"){

			$validator= \Validator::make($req->all(), [
				'checked_all'=>'required',
				'agent_ids'=>'required|array'
			],[
				'agent_ids.required'=>'Please select at least one agency.'
			]);
	  
			if($validator->fails()){
				
				$errors=$validator->errors()->all();
				return response(['msg'=>$errors[0]], 422);
	  
			}

			$uni=$auth_user->university;

			$mail_view=new \App\Mail\University\AgentInvitationEmailTemplate($uni, $auth_user);

			$subject= $mail_view->subject;
			$date_time=now()->toDateTimeString();

			if($req->checked_all=='true'){
				$qb=new \App\Models\AgentCompany;
			}else{
				$qb=model('AgentCompany')::whereIn('id', $req->agent_ids);
			}

			$expire_at=now()->addDays(30)->toDateTimeString();
			$added_by=$auth_user->id;

			$data_array=[];
			$mail_array=[];

			foreach($qb->cursor() as $key=>$row){

				$signup_token=(string) \Str::uuid();

				array_push($data_array, [
				  'university_id'=>$uni->id,
				  'agent_company_id'=>$row->id,
				  'signup_token'=>$signup_token,
				  'expire_at'=>$expire_at,
				  'status'=>'sent',
				  'added_by'=>$added_by,
				  'created_at'=>$date_time
				]);
	  
				$html_body=$mail_view->with([
				  'to_name'=>$row->name,
				  'signup_token'=>$signup_token,
				  'to_email'=>$row->email
				])->render();

				try{

					$mail=new \App\Helpers\SendMailViaDbConfig($auth_uni, $subject);

					$mail->setBody(
						$html_body
					)->setRecipient(
						$row->email
					)->send();

				}catch(\Exception $ex){					
					return res_msg($ex->getMessage(), 403);					
				}

				act_log([
					'code'=>'agent_invitation_batch_email',
					'model'=>$row,
					'action'=>'Add',
					'subject'=> "Invitation email sent to {$row->name} agent",
					'user'=>$auth_user,
				]);
	  
			}

			model('AgentInvitation')::insert($data_array);

			return res_msg('Invitation email sent to selected agents.');

		}

		return response(['msg' => 'Name argument not specified.'], 403);

	}
}
