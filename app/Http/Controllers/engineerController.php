<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Comment;
use App\Models\oneChat;
use App\Models\chat;
use App\Models\Order;
use App\Models\OrderLog;
use App\Models\groupChat;
use App\Models\groupInfo;
use App\Models\PurchasePackage;
use Illuminate\Http\Request;
use App\Services\EngrService;
use App\Events\sendVideoevent;
use App\Models\appointmentInfo;
use App\Models\videoConsaltant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Session;
use App\Http\Requests\engrDocumentation;

class engineerController extends Controller
{
    public function showengineerpanel()
    {
        return view('engineerpanel.engineer');
    }
    public function newengineerpanel()
    {
        $date = Carbon::today();
        $app = appointmentInfo::where('engrid', Auth::user()->id)->where('meetingdate', '<=', $date)->get();
        $todayclient = appointmentInfo::where('engrid', Auth::user()->id)->where('meetingdate', $date)->get();
        $upcomclient = appointmentInfo::where('engrid', Auth::user()->id)->where('meetingdate', '>', $date)->get();
        return view('newengineerpanel.engineerviewpage')->with(['data' => $app, 'todayclient' => $todayclient, 'upcomclient' => $upcomclient]);
    }
    public function engappointment()
    {
        
        $date = Carbon::today();
        $all=Order::where('engr_id','=',Auth::id())->where('status','!=','0')->latest()->paginate(5);
        $confirm=Order::where('engr_id','=',Auth::id())->where('client_confirm','=','2')->where('engr_confirm','=','2')->where('status','!=','3')->latest()->paginate(5);
        $pending=Order::where('engr_id','=',Auth::id())->where('client_confirm','=','1')->orWhere('engr_confirm','=','1')->latest()->paginate(5);
        $complete=Order::where('engr_id','=',Auth::id())->where('status','=','3')->paginate(5);
        return view('engineerappointment.engappiontviewpage')->with(['confirm' => $confirm,'complete' => $complete,'pending' => $pending,'all'=>$all]);
    }
    public function engrorderdetail(Request $request) {
        $order=Order::find($request->order_id);
        return view('engrorderdetail.orderdetailview')->with(['order'=>$order]);
    }
    public function clientorderdetail(Request $request) {
        $order=Order::find($request->order_id);
        return view('engrorderdetail.orderdetailview')->with(['order'=>$order]);
    }
    public function engschedule()
    {
        return view('engineerschedule.engschedulepageview');
    }
    public function engclient()
    {
        $app = appointmentInfo::where('engrid', Auth::user()->id)->distinct()->get(['clientid']);

        return view('engineerclient.engclientviewpage')->with(['data' => $app]);
    }
    public function engclientprofile()
    {

        return view('engineerclientprofile.engclientprofileviewpage');
    }
    public function enginvoice()
    {
        $app = appointmentInfo::where('engrid', Auth::user()->id)->get();
        return view('engineerinvoice.enginvoiceviewpage')->with(['data' => $app]);
    }
    public function purchasepackage(Request $request)
    {
        $package_id=$request->id;
        $engr_id=Auth::id();
        PurchasePackage::create([
            'engr_id'=>$engr_id,
            'package_id'=>$package_id,
        ]);
        return response()->json('yes');
    }
    public function engprofilesetting()
    {
        return view('engineerprofilesetting.profilesettingpageview');
    }
    public function engreviews()
    {
        $res = User::find(Auth::user()->id);
        $paginateres = $res->comment()->paginate(5);
        // dd($paginateres);
        return view('engineerpage.engineerreviews.engclientreviewsviewpage')->with('engrcmt', $paginateres);
    }
    public function engrpackages()
    {
        $res = User::find(Auth::user()->id);
        $paginateres = $res->comment()->paginate(5);
        // dd($paginateres);
        return view('engineerpage.engineerpackages.engrpackagesviewpage')->with('engrcmt', $paginateres);
    }
    public function replyengrcmt(Request $res)
    {
        try {
            $date = Carbon::now();
            $ress = Comment::where('id', $res->rowid)->update([
                'replies' => $res->replymsg,
                'repliesdate' => $date,
            ]);
            if ($res) {
                return response()->json('yes');
            } else {
                return response()->json('no');
            }
        } catch (\Exception $e) {
            dd($e);
        }
    }
    public function engregister()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        } else {
            return view('registerpage.registerpageview');
        }
    }
    public function getallgroup()
    {
        $group = groupInfo::get();
        $countgroup = count($group);
        return response()->json([
            'group' => $group,
            'countgroup' => $countgroup,
        ]);
    }
    public function getallgroupengr()
    {
        $group = groupInfo::get();
        $arrayuser = [];
        foreach ($group as $groups) {
            $engrarray = changestrtoarr($groups->groupmember);
            if (in_array(Auth::user()->id, $engrarray)) {
                $arrayuser[] = $groups;
            }
        }
        $countgroup = count($arrayuser);
        return response()->json([
            'group' => $arrayuser,
            'countgroup' => $countgroup,
        ]);
    }
    public function engrfetchmessagegroup(Request $res)
    {
        $data = groupChat::where('groupid', $res->engr_id)->get();
        return response()->json($data);
    }

    public function engrlogin()
    {
        if (Auth::check()) {
            return redirect()->back();
        } else {
            return view('loginview.loginpageview');
        }
    }

    public function engehomepage()
    {
        return view('newpanel.newpanelview');
    }
    public function destroy(Request $request)
    {
        if (Cache::has('userlogin' . Auth::user()->id)) {
            Cache::pull('userlogin' . Auth::user()->id);
        }
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
    public function engeconformemailpage()
    {
        return view('conform_email.conformemailpage');
    }
    public function engerequest()
    {
        if (Auth::user()->status == 1) {
            if (Auth::user()->role == 'enge') {
                return redirect()->route("newengineerpanel");
            } else {
                return redirect()->back();
            }
        } else {
            $usestatus = Auth::user()->status;
            if ($usestatus == 0) {
                return view('engineerrequestadmin.requestpageview');
            } else {
                return redirect(RouteServiceProvider::ENGE);
            }
        }
    }
    public function getcomments()
    {
        $res = Auth::user()->comment;
        dd($res);
    }
    public function engrfetchmessage(Request $res)
    {
        $chatmess = oneChat::where('engrid', $res->engrid)->where('clientid', $res->clientid)->get();
        return response()->json(['data' => $chatmess]);
    }
    public function engrdocsmentation(EngrService $storengrDocs, engrDocumentation $res)
    {
        $msg = $storengrDocs->storeEngr_documentation($res);
        if ($msg == 'yes') {
            return redirect(RouteServiceProvider::ADMINSTATUS);
        } elseif ($msg == 'Plase select pdf file') {
            return redirect()->back();
        } else {
            return redirect()->back();
        }
    }
    public function engrvideores()
    {
        $resun = videoConsaltant::where('engr_id', Auth::user()->id)->where('engr_reply', null)->where('client_reply', null)->where('orderstatus', 0)->paginate(10);

        $engr_reply = videoConsaltant::where('engr_id', Auth::user()->id)->where('orderstatus', 0)->where('engr_reply', '<>', null)->where('client_reply', null)->paginate(10);
        $client_reply = videoConsaltant::where('engr_id', Auth::user()->id)->where('orderstatus', 0)->where('engr_reply', '<>', null)->where('client_reply', '<>', null)->paginate(10);

        $rescon = videoConsaltant::where('engr_id', Auth::user()->id)->where('orderstatus', 1)->paginate(10);

        return view('engineervideoconsul.engineervideoviewpage')->with(['res_un_c' => $resun, 'res_c' => $rescon, 'engr_reply' => $engr_reply, 'client_reply' => $client_reply]);
    }
    public function engineerreplyvideo(Request $res)
    {
        if ($res->video_response == 'done') {
            $client_info = User::find($res->client_video_id)->toArray();
            $engineer_info = Auth::user();
            $order_in = videoConsaltant::where('id', $res->db_row_id)->get()->toArray();
            $order_info = $order_in[0];

            videoConsaltant::find($res->db_row_id)->update([
                'engr_reply' => 'Done',
                'orderstatus' => 1,
            ]);

            // new sendVideoevent($client_info,$engineer_info,$order_info);
            event(new sendVideoevent($client_info, $engineer_info, $order_info));
            return redirect()->back();
        } else {
            $order_check = videoConsaltant::where('id', $res->db_row_id)->get()->toArray();
            if ($order_check[0]['client_time'] == $res->engrtime && $order_check[0]['client_date'] == $res->engrdate) {
                $client_info = User::find($res->client_video_id)->toArray();
                $engineer_info = Auth::user();
                $order_in = videoConsaltant::where('id', $res->db_row_id)->get()->toArray();
                $order_info = $order_in[0];

                videoConsaltant::find($res->db_row_id)->update([
                    'engr_reply' => 'Done',
                    'orderstatus' => 1,
                ]);

                // new sendVideoevent($client_info,$engineer_info,$order_info);
                event(new sendVideoevent($client_info, $engineer_info, $order_info));
                return redirect()->back();
            } else {
                // dd('time is  not match' . $order_check[0]['client_time']  .' : '.$res->engrtime);
                $engrreply = $res->engrdate . ',' . $res->engrtime;

                videoConsaltant::find($res->db_row_id)->update([
                    'engr_reply' => $engrreply,
                ]);
                return redirect()->back();
            }
        }
    }
    public function getchatuser()
    {
        $userid = oneChat::where('engrid', Auth::user()->id)->distinct()->get('clientid');

        $clientarray = [];

        $admin = User::where('role', 'admin')->get()->toArray();
        if (count($admin) > 0) {
            $imageuser = asset('engrphoto/' . $admin[0]['pic']);
            $admin[0]['user_img'] = $imageuser;
            $clientarray[] = $admin[0];
        }

        foreach ($userid as $result) {
            $user_d = User::where('id', $result->clientid)->get()->toArray();

            if ($user_d[0]['signupoption'] == 1) {
                $imageuser = $user_d[0]['pic'];
            } else {
                $imageuser = asset('engrphoto/' . $user_d[0]['pic']);
            }

            $user_d[0]['user_img'] = $imageuser;
            $clientarray[] = $user_d[0];
        }
        return response()->json($clientarray);
    }
    public function conformemailenge(Request $res)
    {
        if (Auth::check() && Auth::user()->role == 'enge') {
            if (Auth::user()->emailstatus == 1) {
                return redirect()->back();
            } else {
                if ($res->conformemail == Auth::user()->emailcode) {
                    User::where('id', Auth::user()->id)->update(['emailstatus' => 1]);
                    return redirect(RouteServiceProvider::DOCSSTATUS);
                } else {
                    return redirect()->back();
                }
            }
        } else {
            return redirect()->back();
        }
    }
    public function fetchorderinfo(appointmentInfo $id)
    {
        $engrinfo = getuser($id->engrid);
        $clientinfo = getuser($id->clientid);
        $engrcategory = getcategoryname($engrinfo->engrcategoryid);
        $dataarray = [$id, $engrinfo, $clientinfo, $engrcategory];
        return response()->json($dataarray);
    }
    public function acceptappointment(appointmentInfo $id)
    {
        $status = $id->update([
            'engrstatus' => 1,
        ]);
        if ($status) {
            return response()->json("Appointment Accept Successfully");
        } else {
            return response()->json("Appointment Not Accept");
        }
    }
    public function cancelappointment(appointmentInfo $id)
    {
        $status = $id->update([
            'engrstatus' => 2,
        ]);
        if ($status) {
            return response()->json("Appointment cancelSuccessfully");
        } else {
            return response()->json("Appointment Not cancel");
        }
    }
    public function engr_change_password(Request $request)
    {
        if (!Hash::check($request->old_password, Auth::user()->password)) {
            return view("engr_password.engrpasswordpage")->with(['password_msg' => 'Please enter correct old password']);
        } else {
            if ($request->new_password != $request->confirm_password) {
                return view("engr_password.engrpasswordpage")->with(['password_msg' => 'New Password and Confirm password are not same']);
            } else {
                $user = User::find(Auth::id());
                $user->password = Hash::make($request->new_password);
                $user->save();
                return view("engr_password.engrpasswordpage")->with(['password_msg' => 'Password Change Successfully']);
            }
        }
    }
    public function engrprofileupdate(Request $request, $id)
    {
        $blog = User::findOrfail($id);
        $blog->fname = $request->fname;
        $blog->lname = $request->lname;
        $blog->mobile = $request->mobile;
        $blog->about = $request->about;
        $blog->city = $request->city;
        $blog->state = $request->state;
        $blog->country = $request->country;
        if ($request->hasfile('image')) {
            $destinationPath = 'engrphoto/' . $blog->pic;

            if (File::exists($destinationPath)) {
                File::delete($destinationPath);
            }
            $image = $request->file('image');

            $destinationPath = 'engrphoto/';
            $profileImage = date('YmdHis') . "." . $image->getClientOriginalName();
            $image->move($destinationPath, $profileImage);
            $blog['pic'] = "$profileImage";
        }
        $blog->save();
        return redirect()->route("engprofilesetting");
    }
    public function engrbankdetail1(Request $request) {
        $request->validate([
            'card_number'=>['required'],
            'expiry_date'=>['required'],
            'security_code'=>['required'],
            'card_pin'=>['required'],
        ]);
        $user=User::find(Auth::id());
        $user->card_number=$request->card_number;
        $user->card_exp_date=$request->expiry_date;
        $user->security_code=$request->security_code;
        $user->card_pin=$request->card_pin;
        $user->save();
        return redirect()->route('indexpage');
    }
    public function order_engr_confirm(Request $request) {
        $order=Order::where('id','=',$request->order_id)->where('engr_id','=',$request->engr_id)->first();
        $order->engr_confirm='2';
        $order->save();
        return response()->json($order);
    }
    public function order_engr_reject(Request $request) {
        $order=Order::where('id','=',$request->order_id)->where('engr_id','=',$request->engr_id)->first();
        $order->engr_confirm='0';
        $order->status='0';
        $order->save();
        return response()->json($order);
    }
    public function engr_offer(Request $request) {
        $order=Order::find($request->order_id);
        $order->task_id=$request->order_task;
        $order->date=$request->order_date;
        $order->time=$request->order_time;
        $order->location=$request->order_location;
        $order->client_confirm=1;
        $order->engr_confirm=2;
        $order->save();
        $order_log=OrderLog::create([
            'order_id'=>$order->id,    
            'task_id'=>$order->task_id,    
            'date'=>$order->date,    
            'time'=>$order->time,    
            'location'=>$order->location,
            'offer'=>'engineer',
        ]);
        return redirect()->route('engappointment');
    }
    public function engr_chat() {
        return view("engrchat.engrchat");
    }
    public function engr_message(Request $request) {
        if ($request->hasfile('file')) {
            $image = $request->file('file');
            $destinationPath = 'chatimages/';
            $imageName = date('YmdHis') . "" . $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $ress = chat::create([
                'order_id' => $request->order_id,
                'engr_id' => Auth::id(),
                'client_id' => $request->client_id,
                'sender_id' => Auth::id(),
                'message' => $request->message,
                'file' => $imageName,
            ]);
            $ress->date=$ress->created_at->format('h:i A, l');
            return response()->json($ress);
        }
    //     $ress = chat::create([
    //         'client_id' => Auth::id(),
    //         'engr_id' => $request->engr_id,
    //         'sender_id' => Auth::id(),
    //         'message' => $res->message,
    //   ]);
        $ress = chat::create([
            'order_id' => $request->order_id,
            'engr_id' => Auth::id(),
            'client_id' => $request->client_id,
            'sender_id' => Auth::id(),
            'message' => $request->message,
       ]);
       $ress->date=$ress->created_at->format('h:i A, l');
        return response()->json($ress);
    }
    public function get_chat_messages1(Request $request) {
        $chats=chat::where([
            ['client_id','=',$request->client_id],
            ['engr_id','=',$request->engr_id],
            ['order_id','=',$request->order_id],
            ])->get();
        if(count($chats)) {
            foreach($chats as $chat) {
                $chat->date=$chat->created_at->format('h:i A, l');
                $chats1[]=$chat;
            }
        } else {
            $chats1=[];
        }
        return response()->json($chats1);
    }
    public function engr_delete_chat_message(Request $request)
    {
        $chat=chat::find($request->id);
        if($request->file=='yes') {
            $chat->f_status=2;
        } else if($request->text=='yes') {
            $chat->m_status=2;
        }
        $chat->save();
        return response()->json($chat);
    }
    public function get_edit_chat_message1(Request $request) {
        $chat=chat::find($request->id);
        return response()->json($chat);
    }
    public function edit_chat_message1(Request $request) {
        $chat=chat::find($request['edit-id']);
        $image = $request['file'];
        if ($request['message']!='') {
            $chat->message=$request['message'];
            $chat->m_status=1;
        } else {
            $path = 'chatimages/'.$chat->file;
            if(File::exists($path)) {
                File::delete($path);
            }
            $destinationPath = 'chatimages/';
            $imageName = date('YmdHis') . "" . $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $chat->file=$imageName;
            $chat->f_status=1;
        }
        $chat->save();
        return response()->json($chat);
    }
}
