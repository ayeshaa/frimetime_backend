<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Carbon\Carbon;
use App\FriendsList;
use App\Frime;
use App\Invite;
use App\Comment;
use App\User;
use App\Notification;
use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\In;

use Illuminate\Console\Command;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();

        $schedule->call(function ()
        {
            //DB::table('recent_users')->delete();

               Frime::create([
                'user_id' => 8,
                'title' => "Schedualar",
                'description' => "test of schedular",
                'start_at' => "20:00",
                'max' => 2,
                'created_at' => Carbon::now(),
            ]);


            $frimes = $frimes->get();


             foreach ($frimes as $frime){
        
            $members = Invite::where(['frime_id'=>$frime->id])->get();
             $currentFrimeowner = User::where(['id' => $frime->user_id])->get()->first();
            $frime->member = $members;
              $frime->owner = $currentFrimeowner;
              
             $start_dateTime= $frime->created_at->toDateString().' '.$frime->start_at;
             $frime->start_at = $start_dateTime;
           
            $date = Carbon::now();
            
           if($frime->start_at > $date)
            {
                $minutes = $date->diffInMinutes($frime->start_at); // 226
                $hursToStart = $this->convertMinuteToHours($minutes);
                $frime->TimeToStartinHours = $hursToStart;
                if($hursToStart ==1)
                {
                      $friends = $this->get_friends_list($user['id']);
                       foreach ($friends as $friend)
                       {
                           $to = User::where(['id' => $friend['id']])->get()->first()->deviceKey;
                           $touserID =  User::where(['id' => $friend['id']])->get()->first()->id;
                            $NewFrimebodyData= $user['username'] . " Frime is about to start in less than an hour!";
                            $data = [
                                'title' => "frime_start1",
                                'body' =>  $NewFrimebodyData, 
                                'icon' => asset($user['image'])
                            ];
                
                            $pushdata = [
                                'title' => "FRIMETIME!",
                                'body' =>  $NewFrimebodyData, 
                                'icon' => asset($user['image']),
                                "click_action" => 'https://app.frimetime.com/app/groups',
                            ];
                
                            $this->send_push($to, $pushdata, $frime->title);
                            $dataString = json_encode($data);
                             Notification::create([
                                'todeviceKey' =>  $to,
                                'toUserID' => $touserID,
                                'message' => $dataString  
                            ]);
                       }
                }
            }
        }

        })->everyMinute();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
    //send push notification
    public function send_push($to, $notification, $title)
    {
        $user = auth()->user();
        $data = [
            "to" => $to,
             "data" =>  [
             "click_action" => 'https://app.frimetime.com/app/groups',
            
                ],
        "notification" => $notification,
         "webpush"=> [
              "fcm_options" => [
                "link" =>"https://app.frimetime.com/app/groups"
              ],
        ],
        ];
        $dataString = json_encode($data);

        $header = [
            'Authorization: key=' . env("FIREBASE_SERVERKEY"),
            'Content-Type: application/json',
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
        $response = curl_exec($ch);

        return $response;
    }
}


class ScheduleWorkCommand extends Command
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'schedule:work';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Start the schedule worker';

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        $this->info('Schedule worker started successfully.');

        while (true) {
            if (now()->second === 0) {
                $this->call('schedule:run');
            }

            sleep(1);
        }
    }
}
