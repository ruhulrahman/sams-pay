<?php

namespace App\Console\Commands;

use App\Models\UniversityIntake;
use Carbon\Carbon;
use Illuminate\Console\Command;

class MakeIntakeClose extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:make_intake_close';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'If intake deadline is over then intake status should be close';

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
        // $universityIntake = UniversityIntake::all();
        $status_closed = get_status('intake_status_closed');
        $status_draft = get_status('intake_status_draft');
        $status_active = get_status('intake_status_published');
        
        UniversityIntake::whereDate('end_date', '<', new Carbon())
        ->whereIn('status', [$status_active->id, $status_draft->id])->update([
            'status' => $status_closed->id
        ]);
    }
}
