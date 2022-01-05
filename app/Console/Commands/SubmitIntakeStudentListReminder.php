<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;

class SubmitIntakeStudentListReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    // protected $signature = 'submit_intake_student:reminder';
    protected $signature = 'command:submit_intake_student';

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
        $today = Carbon::today()->toDateString();
        $dArray = explode("-", $today);
        $universityIntake = model('UniversityIntake')::whereYear('intake_month', (int) $dArray[0])
                                                    ->whereMonth('intake_month', (int) $dArray[1])
                                                    ->first();
        // info($universityIntake->name);
        // info((int) $dArray[1]);
    }
}
