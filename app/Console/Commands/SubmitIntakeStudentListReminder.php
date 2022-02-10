<?php

namespace App\Console\Commands;

use App\Models\University;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SubmitIntakeStudentListReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    // protected $signature = 'submit_intake_student:reminder';
    protected $signature = 'command:submit_intake_student_reminder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command for submit agent company student list reminder';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // $today = Carbon::today()->toDateString();
        // $dArray = explode("-", $today);
        
        // info($universityIntake->name);
        // info((int) $dArray[1]);
        // $universityIntake = model('UniversityIntake')::whereYear('intake_month', (int) $dArray[0])
        //                                             ->whereMonth('intake_month', (int) $dArray[1])
        //                                             ->first();
        $status_active = get_status('intake_status_published');

        $universityIntakesBefore7Days = model('UniversityIntake')::with('university.agent_companies')
        ->whereDate('end_date', '<', Carbon::now()->addDays(7))
        ->where('status', $status_active->id)->get();

        $universityIntakesBefore3Days = model('UniversityIntake')::with('university.agent_companies')
        ->whereDate('end_date', '<', Carbon::now()->addDays(3))
        ->where('status', $status_active->id)->get();

        if ($universityIntakesBefore7Days) {
            $universityIntakes = $universityIntakesBefore7Days;
        } else {
            $universityIntakes = $universityIntakesBefore3Days;
        }

        
        
        $subject = 'Student List Submission Reminder';
        $html_body = 'Dear agent, please submit student list';
        // $emails = [
        //     [
        //         'id' => 1,
        //         'email' => 'asraful3161@gmail.com',
        //     ],
        //     [
        //         'id' => 2,
        //         'email' => 'ruhulrahman2233@gmail.com',
        //     ]
        // ];

        if ($universityIntakes) {
            foreach ($universityIntakes as $intake) {

                $uni = $intake->university;

                $marketingSuiteEmail = model('MarketingSuiteEmail')::with('email_sections')->where([
                    'uni_id' => $uni->id,
                    'email_code' => 'submit_student_list',
                    'type' => 'university',
                    'email_type' => 'template',
                ])->first();
    
                // info($marketingSuiteEmail);

                if (!$uni->agent_companies) {
                    return 0;
                }
    
                foreach ($uni->agent_companies as $row) {
                    $agentStudentList = model('AgentStudentList')::where([
                        'agent_company_id' => $row->id,
                        'intake_id' => $intake->id,
                    ])->first();

                    if (!$agentStudentList) {
                        if ($marketingSuiteEmail) {
                            $mail_view = new \App\Mail\University\SubmitStudentListReminderMail($marketingSuiteEmail, $marketingSuiteEmail->email_sections, $uni);
            
                            $html_body = $mail_view->with([
                                'mail_to'=> $row['email']
                            ])->render();
        
                                try{
        
                                    $mail=new \App\Helpers\SendMailViaDbConfig($uni, $marketingSuiteEmail->subject);
            
                                    $mail->setBody(
                                        $html_body
                                    );
                                    
                                    $mail->setRecipient($row['email']);
            
                                    $mail->send();
            
                                }catch(\Exception $ex){					
                                    info($ex->getMessage());					
                                }
                        } else {
                            
                            try{
        
                                $mail=new \App\Helpers\SendMailViaDbConfig($uni, $subject);
        
                                $mail->setBody(
                                    $html_body
                                );
                                
                                $mail->setRecipient($row['email']);
        
                                $mail->send();
        
                            }catch(\Exception $ex){					
                                info($ex->getMessage());					
                            }
                        }
                    }
                    
                }
            }
        }
    }
}
