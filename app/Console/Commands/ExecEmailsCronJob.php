<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\EmailsCronJob;

use App\Helpers\SendMailViaDbConfig;

class ExecEmailsCronJob extends Command{

    protected $signature = 'emails:cron_job';


    protected $description = 'This command to execute emails_cron_jobs table data to send automated emails.';

    public function __construct(){

        parent::__construct();

    }

    public function handle(){

        $emails_cron_jobs=EmailsCronJob::where([
            'active'=>1
        ])->where(function($q){
            $q->whereDate('due_date', now()->toDateString())->orWhere('send_now', 1);
        })->whereNull('sent_at')->get();

        foreach($emails_cron_jobs as $row){

            $email_args=json_decode($row->email_arguments);

            foreach($email_args as $email_arg){

                $email_data=unserialize($email_arg->email_data);
                $html_body=$email_data->render();
  
                try{
          
                  $mail=new SendMailViaDbConfig(
                    $row->uni,
                    $email_arg->subject
                  );
          
                  $mail->setBody(
                    $html_body
                  )->setRecipient(
                    $email_arg->recipient
                  )->send();
          
                }catch(\Exception $ex){					
                  info($ex->getMessage());			
                }

            }

            $row->update([
                'sent_at'=>now()->toDateTimeString(),
                'send_now'=>0
            ]);

        }

        info('Emails cron job executed successfully!.');

    }

}
