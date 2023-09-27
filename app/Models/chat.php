<?php

namespace App\Models;
use Carbon\Carbon;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class chat extends Model
{
    use HasFactory;
    protected $fillable = [
        'order_id',
        'client_id',
        'engr_id',
        'sender_id',
        'file',
        'message',
        'd_status',
        'f_status',
        'm_status',
    ];

    // public function getcreatedAtAttribute($res){
    //     // return $res->diffForHumans();
    //     return Carbon::parse($res)->timezone('Asia/Karachi')->format('d-M-Y');
    // }
    // public function getupdatedAtAttribute($res){
    //     // return $res->diffForHumans();
    //     return Carbon::parse($res)->timezone('Asia/Karachi')->format('g:i A');
    // }
    
}
