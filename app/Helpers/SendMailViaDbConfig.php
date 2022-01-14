<?php

namespace App\Helpers;

use App\Models\University;
use App\Models\EmailDriverConfig;

use App\Helpers\Postmark\PostmarkClient;
use App\Helpers\Postmark\PostmarkException;

use Mailgun\Mailgun;
use Carbon\Carbon;

use Exception;

class SendMailViaDbConfig{

  protected
    $uni,
    $email_config,
    $driver_type,
    $to, $subject, $body;

  public function __construct(University $uni, String $subject){

    $this->uni=$uni;
    
    if(empty($uni->email_driver_config)){
      throw new Exception("Found no email configuration for this university.");      
    }else{
      $this->email_config=$uni->email_driver_config;
    }

    $this->driver_type=$this->email_config->driver_type;

    $this->subject=$subject;

  }

  public function setBody(String $body){

    $this->body=$body;
    return $this;

  }

  public function setRecipient(String $recipient){

    $this->to=$recipient;
    return $this;

  }

  public function addRecipient($to_email, $html_body=NULL, $args=NULL){

    if(empty($html_body)) $html_body=$this->body;
    if(empty($html_body)) throw new Exception("Email body is missing.");
    if (empty($this->to)) $this->to = [];

    if($this->driver_type=='postmark'){

      array_push($this->to, [
        'To'=>$to_email,
        'Subject'=>$this->subject,
        'HtmlBody'=>$html_body,
        'From'=>$this->email_config->mail_from_email,
        'MessageStream'=>$this->email_config->postmark_message_stream
      ]);

    }elseif($this->driver_type=='mailgun'){

      if(empty($args)) throw new Exception("Please set recepient variables for mailgun email driver.");

      array_push($this->to, [
        'to_email'=>$to_email,
        'recipient_variables'=>[
          $to_email=>$args
        ]
      ]);

    }

  }

  public function send(){

    if($this->driver_type=='postmark'){

      $postmark_client=new PostmarkClient(
        $this->email_config->api_key
      );

      if(is_string($this->to)){
      
        try{
      
          $sendResult=$postmark_client->sendEmail(
            $this->email_config->mail_from_email, 
            $this->to, 
            $this->subject,
            $this->body
          );
      
          return (Object) [
            'status'=>true, 
            'message'=>$sendResult->MessageID, 
          ];
      
        }catch(PostmarkException $ex){
      
          return (Object) [
            'status'=>false, 
            'message'=>$ex->message, 
          ];
        }

      }elseif(is_array($this->to)){

        $collect_mail_array=collect($this->to);

        foreach($collect_mail_array->chunk(500) as $chunk){
          $postmark_client->sendEmailBatch($chunk->toArray());
        }

      }else throw new Exception("Invalid recipient value.");

    }elseif($this->driver_type=='mailgun'){

      $mailgun_client=Mailgun::create(
        $this->email_config->api_key,
        'https://api.eu.mailgun.net'
      );

      $mail_from=$this->email_config->mail_from_name.' '.$this->email_config->mail_from_email;

      if(is_string($this->to)){        

        $result=$mailgun_client->messages()->send(
          $this->email_config->sender_domain,
          [
            'from'=>$mail_from,
            'to'=>$this->to,
            'subject'=>$this->subject,
            'html'=>$this->body
          ]
        );

        return $result;

      }elseif(is_array($this->to)){

        $collect_mail_array=collect($this->to);

        foreach($collect_mail_array->chunk(500) as $chunk){

          //$postmark_client->sendEmailBatch($chunk->toArray());

          $mailgun_client->messages()->send(
            $this->email_config->sender_domain,
            [
              'from'=>$mail_from,
              'to'=>$chunk->pluck('to_email')->toArray(),
              'subject'=>$this->subject,
              'html'=>$this->body,
              'recipient-variables'=> $chunk->pluck('recipient_variables')->toJson()
            ]
          );

        }

      }else throw new Exception("Invalid recipient value.");

    }else{
      throw new Exception("Found no email configuration for this university."); 
    }

  }

}