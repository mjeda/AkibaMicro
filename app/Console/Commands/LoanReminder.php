<?php

namespace App\Console\Commands;

use App\Jobs\SmsJob;
use App\Models\LoanSchedule;
use Illuminate\Console\Command;

class LoanReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'loan:reminder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remind all overdue loan';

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
        $schedules = LoanSchedule::with('loan_relation', 'loan_relation.borrowers')->get();

        foreach ($schedules as $schedule){

            $balance = $schedule->payment - $schedule->payments->sum('credit');

            if($balance > 0.01){

                $days = getDays(date('Y-m-d'), $schedule->date);

                if ($days == 82 || $days == 3 || $days == 1 || $days == -2) {
                    #Add reminder to the que
                    if($schedule->loan_relation && $schedule->loan_relation->borrowers){

                    dispatch(new SmsJob('Habari, tunakukubusha kufanya marejesho ya mkopo wako kwa kipindi kinachoishia '.
                        $schedule->date->format('d-m-Y') .' kiasi ni '.number_format($balance), $schedule->loan_relation->borrowers->phone1));
                    }

                }
            }

        }

        return 0;
    }
}
