<?php

namespace App\Services;

use App\Models\engr_cert;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class EngrService
{

    public function storeEngr_documentation($request)
    {
        if($request->engr_cv) {
        // $request->file("file")->getClientOriginalExtension();
        $cvnameext = $request->engr_cv->getClientOriginalExtension();
        // if($cvnameext == 'pdf'){
        $cvname = $request->engr_cv->getClientOriginalName();
        $cv_custom_name = time() . '.' . $cvname;
        $request->engr_cv->move(public_path() . '/engr_cv/',  $cv_custom_name);
        // }else{
        //     return 'Plase select pdf file';
        // }
        $logoin_user = Auth::user()->id;
        $user = User::where('id', $logoin_user)->update([
            'cv' => $cv_custom_name,
        ]);
        }
        if($request->file('engr_certif')) {
        // Certificates
        $fileNames = [];
        foreach ($request->file('engr_certif') as  $Certificates) {
            $Cert_Name = $Certificates->getClientOriginalName();
            $Certificates->move(public_path() . '/engr_cert/', $Cert_Name);
            $fileNames[] = $Cert_Name;
        }

        $images = json_encode($fileNames);
        $logoin_user = Auth::user()->id;
        User::where('id', $logoin_user)->update([
            'engr_certificates' => $images
        ]);
        }


        if($request->file('engr_exper')) {
        // Experience Letter
        $fileNames = [];
        foreach ($request->file('engr_exper') as  $Certificates) {
            $Cert_Name = $Certificates->getClientOriginalName();
            $Certificates->move(public_path() . '/engr_expr/', $Cert_Name);
            $fileNames[] = $Cert_Name;
        }

        $images = json_encode($fileNames);
        $logoin_user = Auth::user()->id;
        User::where('id', $logoin_user)->update([
            'engr_expr' => $images
        ]);
        }
        $logoin_user = Auth::user()->id;
        $user = User::where('id', $logoin_user)->update([
            'workplacetype' => $request->workplace,
            'jobtype' => $request->jobtype,
            'about' => $request->description,
            'docsstatus' => 1,
            'card_number'=>$request->card_number,
            'card_exp_date'=>$request->expiry_date,
            'security_code'=>$request->security_code,
            'card_pin'=>$request->card_pin,
        ]);
        if ($user) {
            $returnresponse =  'yes';
        } else {
            $returnresponse = 'no';
        }
        return $returnresponse;
    }
}
