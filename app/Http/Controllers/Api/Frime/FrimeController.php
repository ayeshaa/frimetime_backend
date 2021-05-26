<?php

namespace App\Http\Controllers\Api\Frime;

use App\FriendsList;
use App\Frime;
use App\Http\Controllers\Controller;
use App\Invite;
use App\Comment;
use App\User;
use App\Notification;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\In;
use Carbon\Carbon;

class FrimeController extends Controller
{
//create frime
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'description' => 'required',
            'startTime' => 'required',
            'startDate' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'code' => 400,
                'error' => $validator->errors()
            ]);
        }

        $start_at = explode('T', $request['startDate'])[0]
            . ' ' . explode('.', explode('T', $request['startTime'])[1])[0];

            
            
        $user = Auth::user();
        try {

            Frime::create([
                'user_id' => $user['id'],
                'title' => $request['title'],
                'description' => $request['description'],
                'start_at' => $start_at,
                'max' => $request['max'],
                'created_at' => $request['startDate'],
            ]);
            $start_at = explode(' ', $start_at);
            $frime = Frime::where([
                'user_id' => $user['id'],
                'title' => $request['title'],
                'description' => $request['description'],
                'start_at' => $start_at[1],
                'max' => $request['max'],
            ])->get()->first();
            $friends = $this->get_friends_list($user['id']);
            foreach ($friends as $friend){
                $to = User::where(['id' => $friend['id']])->get()->first()->deviceKey;
                
                $touserID =  User::where(['id' => $friend['id']])->get()->first()->id;
                
                // "{'frime_title':'" . $frime->title . "', 'frime_id':'".$frime->id."'}",
                //$NewFrimebodyData=['frime_title' => $frime->title, 'frime_id' => $frime->id, 'frime_postedby' => $user['username']];
                $NewFrimebodyData=['frime_title' => $frime->title, 'frime_id' => $frime->id, 'frime_postedby' => $user['username']];
                 //return  $NewFrimebodyData;
                $data = [
                    'title' => "new_frimes",
                    'body' =>  $NewFrimebodyData, 
                    'icon' => asset($user['image'])
                ];
                
                $pushdata = [
                    'title' => "New frime is posted by " . $user['username'],
                    'body' =>  $frime->title, 
                    'icon' => asset($user['image']),
                    "click_action" => 'https://app.frimetime.com/app/groups',
                ];
                
                //$pdata =  json_encode($pushdata);
                $this->send_push($to, $pushdata, $frime->title);
                $dataString = json_encode($data);
                 Notification::create([
                    'todeviceKey' =>  $to,
                    'toUserID' => $touserID,
                    'message' => $dataString  
                ]);
            }
            return response()->json([
                'code' => 200,
                'success' => [
                    'msg' => 'Success'
                ],
                'data' => $frime,
            ]);
        } catch (QueryException $e) {
            return response()->json([
                'code' => 500,
                'error' => [
                    'msg' => $e
                ],
            ]);
        }
    }

//update frime
    public function update(Request $request)
    {
        if (empty($request->frime_id)) {
            return response()->json([
                'code' => 400,
                'error' => [
                    'msg' => 'frime_id is required field.'
                ]
            ]);
        }

        $user = Auth::user();
        $user_id = $user['id'];

        $frime = Frime::where(['id' => $request['frime_id'], 'user_id' => $user_id])->get()->first();

        if (empty($frime)) {
            return response()->json([
                'code' => 422,
                'error' => [
                    'msg' => 'request is wrong.'
                ],
            ]);
        }

        if (!empty($request->title)) {
            $frime->title = $request->title;
        }
        if (!empty($request->description)) {
            $frime->description = $request->description;
        }
        if (!empty($request->startDate && $request->startTime)) {
            $start_at = explode('T', $request['startDate'])[0]
                . ' ' . explode('.', explode('T', $request['startTime'])[1])[0];
            $frime->start_at = $start_at;
        }
        if (!empty($request->max)) {
            $frime->max = $request->max;
        }

        try {
            $frime->save();
            return response()->json([
                'code' => 200,
                'success' => [
                    'msg' => 'Success'
                ],
                'data' => $frime
            ]);
        } catch (QueryException $e) {
            return response()->json([
                'code' => 500,
                'error' => [
                    'msg' => 'Server error.'
                ]
            ]);
        }
    }

//get frimes
    public function frimes(Request $request)
    {
        $user = Auth::user();
        $user_id = $user['id'];
        if (!empty($request['friend_id'])) {
            $frimes = Frime::where(['user_id' => $request['friend_id']])->orderBy('updated_at', 'desc')->get();
            foreach ($frimes as $frime){
                $members = Invite::where(['frime_id'=>$frime->id])->get();
                $frime->member = $members;
                 $start_dateTime= $frime->created_at->toDateString().' '.$frime->start_at;
                $frime->start_at = $start_dateTime;
            }
            return \response()->json([
                'code' => 200,
                'success' => [
                    'msg' => 'Success',
                ],
                'data' => $frimes
            ]);
        }
        if ($request['friends'] == 'true') {
            $friends = $this->get_friends_list($user_id);
            foreach ($friends as $friend) {
                $frimes = Frime::where(['user_id' => $friend['id']])->orderBy('updated_at', 'desc')->get();
                foreach ($frimes as $frime){
                    $members = Invite::where(['frime_id'=>$frime->id])->get();
                    $frime->member = $members;
                    $start_dateTime= $frime->created_at->toDateString().' '.$frime->start_at;
                    $frime->start_at = $start_dateTime;
                    $frime->is_requested = false;
                    $frime->is_accepted = false;
                    if($members != null)
                    {
                        $IsrequestedorAccepted = Invite::where(['guest_id' => $user_id, 'frime_id'=> $frime->id])->get()->first();
                        if($IsrequestedorAccepted != null && $IsrequestedorAccepted->isaccepted == 1 && $IsrequestedorAccepted->status ==1)
                        {
                             $frime->is_accepted = true;
                        }
                        else if($IsrequestedorAccepted != null && $IsrequestedorAccepted->isaccepted == 0 && $IsrequestedorAccepted->status ==0)
                        {
                            $frime->is_requested = true;
                        }

                        
                    }
                }
                $friend->frimes = $frimes;
            }

            return \response()->json([
                'code' => 200,
                'success' => [
                    'msg' => 'Success'
                ],
                'data' => $friends
            ]);
        }

        if (!empty($request['all'])) {
            $user = Auth::user();
            $all = [];
            $invites = Invite::where(['guest_id' => $user['id']])->get();

            if (count($invites) > 0) {
                foreach ($invites as $invite) {
                    $frime = Frime::where(['id' => $invite->frime_id])->get()->first();
                    if($frime!=null){
                        $members = Invite::where(['frime_id' => $frime->id])->get();
                        $frime->member = $members;
                      $start_dateTime= $frime->created_at->toDateString().' '.$frime->start_at;
                        $frime->start_at = $start_dateTime;
                        array_push($all, $frime);
                    }
                    
                }
                
            }
           

            return \response()->json([
                'code' => 200,
                'success' => [
                    'msg' => 'Success'
                ],
                'data' => $all
            ]);
        }
           if (!empty($request['ownfrimes']))
           {
            $user = Auth::user();
            $ownfrimes = [];
            $invites = Invite::where(['guest_id' => $user['id'], 'status'=> "1", 'isaccepted' => true])->get();
            $frimes = Frime::where(['user_id' => $user['id']])->get();
            if (count($invites) > 0)
            {
                foreach ($invites as $invite)
                {
                    $frime = Frime::where(['id' => $invite->frime_id])->get()->first();
                    if($frime!=null){
                        $members = Invite::where(['frime_id' => $frime->id])->get();
                        $currentFrimeowner = User::where(['id' => $frime->user_id])->get()->first();
                        $frime->member = $members;
                         $frime->owner = $currentFrimeowner;
                        $start_dateTime= $frime->created_at->toDateString().' '.$frime->start_at;
                        $frime->start_at = $start_dateTime;
                        array_push($ownfrimes, $frime);
                        $currentFrimeowner=null;
                    }
                }
            }
             if (count($frimes) > 0)
             {
                foreach ($frimes as $frime) {
                    if($frime!=null){
                        $members = Invite::where(['frime_id' => $frime->id])->get();
                        $currentFrimeowner = User::where(['id' => $frime->user_id])->get()->first();
                        $frime->member = $members;
                         $frime->owner = $currentFrimeowner;
                        $start_dateTime= $frime->created_at->toDateString().' '.$frime->start_at;
                       $frime->start_at = $start_dateTime;
                        array_push($ownfrimes, $frime);
                    }
                }
            }
           
            return \response()->json([
                'code' => 200,
                'success' => [
                    'msg' => 'Success'
                ],
                'data' => $ownfrimes
            ]);
        }

        $frimes = Frime::where(['user_id' => $user_id])->orderBy('updated_at', 'desc');
        if (!empty($request->keyword)) {
            $frimes = $frimes->where('title', 'like', '%' . $request->keyword . '%');
        }
        if (!empty($request->status)) {
            $frimes = $frimes->where(['status' => $request->status]);
        }
        if (!empty($request->frime_id)) {
            $frimes = $frimes->where(['id' => $request->frime_id]);
        }
        $frimes = $frimes->get();
        foreach ($frimes as $frime){
        
            $members = Invite::where(['frime_id'=>$frime->id])->get();
             $currentFrimeowner = User::where(['id' => $frime->user_id])->get()->first();
            $frime->member = $members;
              $frime->owner = $currentFrimeowner;
              //$newDateFormat = $frime->created_at->format('yy/m/d');
           // $start_dateTime= $newDateFormat.' '.$frime->start_at;
            //$frime->start_at = $start_dateTime;
             

             $start_dateTime= $frime->created_at->toDateString().' '.$frime->start_at;
             $frime->start_at = $start_dateTime;
           
           if($frime->starting_notification == false)
           {
            $date = Carbon::now();
            
               if($frime->start_at > $date)
                {
                    $minutes = $date->diffInMinutes($frime->start_at); // 226
                    $hursToStart = $this->convertMinuteToHours($minutes);
                    $frime->TimeToStartinHours = $hursToStart;
                    if($hursToStart <=1 )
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
                           $frime->starting_notification = true;
                           $frime->save();
                    }
                }
            }
        }
        return response()->json([
            'code' => 200,
            'success' => [
                'msg' => 'Success'
            ],
            'data' => $frimes
        ]);
    }
    //Converting minutes to hours
    public function convertMinuteToHours($minutes)
    {
        return $minutes / 60;
    }
//invite friend to frime
    public function invite(Request $request)
    {
        $user = Auth::user();
        $user_id = $user['id'];
        $validator = Validator::make($request->all(), [
            'frime_id' => 'required',
            'friend_id' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                "code" => 400,
                "error" => $validator->errors()
            ]);
        }
        $frime = Frime::where(['id' => $request->frime_id, 'user_id' => $user_id])->get()->first();
        $guest = User::where(['id' => $request->friend_id])->get()->first();
        $friend = FriendsList::where(['user_1' => $user_id, 'user_2' => $request->friend_id])
            ->orWhere(['user_2' => $user_id, 'user_1' => $request->friend_id])->get()->first();
        $invites = Invite::where([
            'frime_id' => $request->frime_id,
        ])->get()->first();
        foreach ($invites as $invite) {
            if (!empty($invite)) {
                return response()->json([
                    'code' => 422,
                    'error' => [
                        'msg' => 'This invite is already in here.'
                    ]
                ]);
            }
        }
        if (empty($frime)) {
            return response()->json([
                'code' => 422,
                'error' => [
                    'msg' => 'frime_id is wrong.'
                ]
            ]);
        }
        if ($request->friend_id == $user_id) {
            return \response()->json([
                'code' => 422,
                'error' => [
                    'msg' => 'You can\'t invite you.'
                ]
            ]);
        }
        if (empty($guest)) {
            return response()->json([
                'code' => 422,
                'error' => [
                    'msg' => 'friend_id is wrong.'
                ]
            ]);
        }
        if (empty($friend)) {
            return response()->json([
                'code' => 422,
                'error' => [
                    'msg' => 'this friend_id is not correct.'
                ],
            ]);
        }

        try {
            Invite::create([
                'frime_id' => $request->frime_id,
                'guest_id' => $request->friend_id,
                'status' => '1',
            ]);
            return response()->json([
                'code' => 200,
                'success' => [
                    'msg' => 'Success'
                ],
            ]);
        } catch (QueryException $e) {
            return response()->json([
                'code' => 500,
                'error' => [
                    'error' => 'Server error.'
                ],
                'data' => $e
            ]);
        }
    }

//invited guest block
    public function block(Request $request)
    {
        $user = Auth::user();
        $user_id = $user['id'];
        $validator = Validator::make($request->all(), [
            'frime_id' => 'required',
            'friend_id' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                "code" => 400,
                "error" => $validator->errors()
            ]);
        }
        $invite = Invite::where([
            'frime_id' => $request->frime_id,
            'guest_id' => $request->friend_id,
        ])->get()->first();

        $frime = Frime::where(['id' => $request->frime_id])->get()->first();
        if ($frime->user_id != $user_id) {
            return \response()->json([
                'code' => 422,
                'error' => [
                    'msg' => 'You are not allowed.'
                ],
            ]);
        }
        try {
            $invite->status = '2';
            $invite->save();
            return \response()->json([
                'code' => 200,
                'success' => [
                    'msg' => 'Success.'
                ],
            ]);
        } catch (QueryException $e) {
            return \response()->json([
                'code' => 500,
                'error' => [
                    'msg' => 'Server error.'
                ],
            ]);
        }
    }

//request enter to frime
    public function enter(Request $request)
    {
        $user = Auth::user();
        $user_id = $user['id'];
        $validator = Validator::make($request->all(), [
            'frime_id' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json([
                "code" => 400,
                "error" => $validator->errors()
            ]);
        }
        $frime_id = $request['frime_id'];
        $frime = Frime::where(['id' => $frime_id])->get()->first();
        $invite = Invite::where([
                'frime_id' => $request->frime_id,
            ])->get()->count();
        if ($frime->max == $invite)
        {
            return \response()->json([
                'code' => 422,
                'error' => [
                    'msg' => 'Maximum counter'
                ]
            ]);
        }
        if ($frime->user_id == $user_id)
        {
            return \response()->json([
                'code' => 422,
                'error' => [
                    'msg' => 'You are manager of this frime. frime manager can enter without request.'
                ]
            ]);
        }
        try
        {
            $invite = Invite::where([
                'frime_id' => $request->frime_id,
                'guest_id' => $user_id,
            ])->get()->first();

            if (!empty($invite)) {
                return \response()->json([
                    'code' => 422,
                    'error' => [
                        'msg' => 'You requested already.'
                    ]
                ]);
            }

            Invite::create([
                'guest_id' => $user_id,
                'frime_id' => $frime_id,
               // 'status' => '1'
            ]);

            $invite = Invite::where(['guest_id' => $user_id, 'frime_id' => $frime_id])->get()->first();
            $frime = Frime::where(['id' => $frime_id])->get()->first();
            $to = User::where(['id' => $frime->user_id])->get()->first()->deviceKey;
            $touserID =  User::where(['id' => $frime->user_id])->get()->first()->id;

$bodyData= [ "request_id"=>  $invite->id , "from" =>  $user['username'] , "frime_title" => $frime->title];

            $data =
            [
                "title" => "join_request",
                "body" => $bodyData,
                "icon" => asset($user['image'])
            ];
            $pushDataBody= $user['username']." wants to join to your frime ".$frime->title;
             $pushdata =
             [
                "title" => "Join Request",
                "body" => $pushDataBody,
                "icon" => asset($user['image']),
                 "click_action" => 'https://app.frimetime.com/app/groups',
            ];
            $pdata = json_encode($data);
            $response = $this->send_push($to, $pushdata, "Join Request");

            $dataString = json_encode($data);
                 Notification::create(
                 [
                    'todeviceKey' =>  $to,
                    'toUserID' => $touserID,
                    'message' => $dataString,
                     'type' => "Request"
                ]);

            return \response()->json([
                'code' => 200,
                'success' => [
                    'msg' => 'Success'
                ]
            ]);
        } catch (QueryException $e) {
            return \response()->json([
                'code' => 500,
                'error' => [
                    'msg' => 'Server error.'
                ]
            ]);
        }
    }

//request accept
    public function accept(Request $request)
    {
        $user = Auth::user();
        $user_id = $user['id'];
        $frime_id = $request['frime_id'];
        $agree = $request['agree'];
         $request_id = $request['request_id'];
        //return $request;
        $validator = Validator::make($request->all(), [
            'request_id' => 'required',
            'agree' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                "code" => 400,
                "error" => $validator->errors()
            ]);
        }
        $guest = Invite::where(['id' => $request->request_id])->get()->first();
        try {
            if ($agree == 'no' ) {
                 $guest = Invite::find($request->request_id);
                    $guest->status = "2";
                     $guest->save();
                    return \response()->json([
                    'code' => 200,
                    'success' =>
                    [
                        'msg' => 'Success'
                    ]
                    ]);
            }
            else if ($agree == 'yes')
            {
             $guest = Invite::find($request->request_id);
             $guest->status = "1";
             $guest->isaccepted = true;
             $guest->save();
             $userinFrime =  User::where(['id' => $guest->guest_id])->get()->first();
             $content = $userinFrime["username"].' just joined the FRIME';
                     Comment::create([
                        'frime_id' => $guest['frime_id'],
                        'guest_id' => $guest->guest_id,
                        'parent_id' => 0,
                        'content' => $content,
                         'likes' => 0,
                         'status'=>0,
                         'isleft' => 1,
                        ]);
                 
            $to = User::where(['id' => $guest->guest_id])->get()->first()->deviceKey;
            $frime = Frime::where(['id'=>$guest->frime_id])->get()->first();
            if( $guest != null)
            {

                    $bodyData=['result' => $guest->status, 'from' => $user['username'], 'frime_title'  => $frime['title']];
                    $data = [
                   
                        'title' => "accepted_join_request",
                        'body' => $bodyData, //"{'result':'" . $guest->status . "', 'from':'".$frime['title']."'}",
                        'icon' => asset($user['image'])
                    ];
                    $pushdata = [
                        'title' => "Request accepted",
                        'body' => $user['username']." accepted your friend request", //"{'result':'" . $guest->status . "', 'from':'".$frime['title']."'}",
                        'icon' => asset($user['image']),
                         "click_action" => 'https://app.frimetime.com/app/groups',
                    ];
                    //return $data;
                    $this->send_push($to, $pushdata, "Request accepted");
                    $touserID =  User::where(['id' => $guest->guest_id])->get()->first()->id;
                    $dataString = json_encode($data);
                         Notification::create([
                            'todeviceKey' =>  $to,
                            'toUserID' => $touserID,
                            'message' => $dataString  
                        ]);
        
                    $invites = Invite::where(['guest_id' => $frime->id])->get();
                        foreach ($invites as $invite)
                        {
                            $to = User::where(['id' => $invite->guest_id])->get()->first()->deviceKey;
                            $bodyData=['new_user_id' => $user['id'], 'new_user' => $user['username'], 'from' => $frime->title ];
                            $data = [
                                'title' => "new_guest",
                                'body' => $bodyData, // "{'new_user_id':'".$user['id']."','new_user':'".$user['username']."','from':'".$frime->title."'}",
                                'icon' => asset($user['image'])
                            ];
                            $pushdata = [
                                'title' => "New guest",
                                'body' => $bodyData, // "{'new_user_id':'".$user['id']."','new_user':'".$user['username']."','from':'".$frime->title."'}",
                                'icon' => asset($user['image']),
                                 "click_action" => 'https://app.frimetime.com/app/groups',
                            ];
                            $pdata = json_encode($data);
                            $this->send_push($to, $pushdata, "New guest");
                            $touserID =  User::where(['id' => $invite->guest_id])->get()->first()->id;
                             $dataString = json_encode($data);
                             Notification::create([
                                'todeviceKey' =>  $to,
                                'toUserID' => $touserID,
                                'message' => $dataString  
                            ]);
                        }
            }
        }
            return \response()->json([
                'code' => 200,
                'success' => [
                    'msg' => 'Success'
                ]
            ]);
        } catch (Exception $e) {
            return \response()->json([
                'code' => 500,
                'error' => [
                    'msg' => 'Server error.'
                ]
            ]);
        }
    }

//cancel frime
    public function cancel(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'frime_id' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'code' => 400,
                'error' => $validator->errors()
            ]);
        }
        $user = Auth::user();
        $user_id = $user['id'];
        $frime = Frime::where(['id' => $request['frime_id']])->get()->first();
        if (empty($frime)) {
            return \response()->json([
                'code' => 422,
                'error' => 'This frime_id is not correct.'
            ]);
        } else {
            if ($frime->user_id != $user_id) {
                return \response()->json([
                    'code' => 422,
                    'error' => 'You are not allowed for deleting this frime.'
                ]);
            } else {
                try {
                    $frime->delete();
                    //notification
                    $invites = Invite::where(['guest_id' => $frime->id])->get();
                    foreach ($invites as $invite){
                        $to = User::where(['id' => $invite->guest_id])->get()->first()->deviceKey;
                        $bodyData =['from' => $frime->title];
                        $data = [
                            'title' => "cancel_frime",
                            'body' => $bodyData, // "{'from':'".$frime->title."'}",
                            'icon' => asset($user['image'])
                        ];
                        $pushdata = [
                            'title' => "Frime Cancelled",
                            'body' => $bodyData, // "{'from':'".$frime->title."'}",
                            'icon' => asset($user['image']),
                             "click_action" => 'https://app.frimetime.com/app/groups',
                        ];
                        $pdata = json_encode($data);
                        $this->send_push($to, $pushdata, "Frime Cancelled");
                        $touserID =  User::where(['id' => $invite->guest_id])->get()->first()->id;
                        $dataString = json_encode($data);
                             Notification::create([
                                'todeviceKey' =>  $to,
                                'toUserID' => $touserID,
                                'message' => $dataString  
                            ]);
                    }

                    return \response()->json([
                        'code' => 200,
                        'success' => [
                            'msg' => 'Successfully deleted.'
                        ]
                    ]);
                } catch (QueryException $e) {
                    return \response()->json([
                        'code' => 500,
                        'error' => 'Server error.'
                    ]);
                }

            }
        }
    }

    //leave Friends Frime
    public function leave(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'frime_id' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'code' => 400,
                'error' => $validator->errors()
            ]);
        }
        $user = Auth::user();
        $user_id = $user['id'];
        $frime = Frime::where(['id' => $request['frime_id']])->get()->first();
        if (empty($frime)) {
            return \response()->json([
                'code' => 422,
                'error' => 'This frime_id is not correct.'
            ]);
        }
        else {
                try {
                     $invites = Invite::where(['frime_id' => $frime->id, 'guest_id' => $user_id])->get()->first();
                     //return $invites;
                     $invites->delete();
                     $content = $user["username"].' has left the FRIME';
                     Comment::create([
                        'frime_id' => $request['frime_id'],
                        'guest_id' => $user_id,
                        'parent_id' => 0,
                        'content' => $content,
                         'likes' => 0,
                         'status'=>0,
                         'isleft' => 1,
                        ]);

                    return \response()->json([
                        'code' => 200,
                        'success' => [
                            'msg' => 'Successfully left.'
                        ]
                    ]);
                }
                catch (QueryException $e) {
                    return \response()->json([
                        'code' => 500,
                        'error' => 'Server error.'.$e
                    ]);
                }

            }
 
    }


//get Invite list
    public function get_invites(Request $request)
    {
        $user = Auth::user();
        $user_id = $user['id'];
        if (!empty($request['frime_id'])) {
            $frime = Frime::where(['id' => $request['frime_id']])->get()->first();
            if (empty($frime)) {
                return response()->json([
                    'code' => 422,
                    'error' => 'Frime Id is not correct. Maybe not created or deleted.',
                ]);
            }
            if ($frime->user_id = $user_id) {
                $invites = Invite::where(['frime_id' => $frime['id']])->orderBy('updated_at', 'desc')->get();
                $requests = Invite::where(['frime_id' => $frime['id']])->orderBy('updated_at', 'desc')->get();
                return response()->json([
                    'code' => 200,
                    'success' => [
                        'msg' => "Success"
                    ],
                    'data' => [
                        'invites' => $invites,
                        'requests' => $requests,
                    ]
                ]);
            } else {
                return response()->json([
                    'code' => 422,
                    'error' => 'You can\'t manage this frime.',
                ]);
            }

        }

        $invites = Invite::where(['guest_id' => $user_id])->orderBy('updated_at', 'desc')->get();
        $requests = Invite::where(['user_id' => $user_id])->orderBy('updated_at', 'desc')->get();
        return response()->json([
            'code' => 200,
            'success' => [
                'msg' => "Success"
            ],
            'data' => [
                'invites' => $invites,
                'requests' => $requests,
            ]
        ]);
    }

//get friends list
    public function get_friends_list($user_id)
    {
        $friends = FriendsList::where(['user_1' => $user_id]);
        $friends = $friends->where('status', '1')->get();
        $friends2 =  FriendsList::where(['user_2' => $user_id]);
        $friends2 = $friends2->where('status', '1')->get();
        $friend_list = [];
        foreach ($friends as $friend) {
            if ($friend->user_1 == $user_id) {
                $friend = User::where(['id' => $friend->user_2])->select('id', 'image', 'username')->get()->first();
                array_push($friend_list, $friend);
            } else {
                $friend = User::where(['id' => $friend->user_1])->select('id', 'image', 'username')->get()->first();
                array_push($friend_list, $friend);
            }
        }
         foreach ($friends2 as $friend) {
            if ($friend->user_2 == $user_id) {
                $friend = User::where(['id' => $friend->user_1])->select('id', 'image', 'username')->get()->first();
                array_push($friend_list, $friend);
            } else {
                $friend = User::where(['id' => $friend->user_1])->select('id', 'image', 'username')->get()->first();
                array_push($friend_list, $friend);
            }
        }
        return $friend_list;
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
