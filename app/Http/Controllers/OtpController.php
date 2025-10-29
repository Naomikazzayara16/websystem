<?php

namespace App\Http\Controllers;

use App\Http\Requests\Otp\GenerateOtpRequest;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Http\Request;

class OtpController extends Controller
{
    public function index($guid){
        $user = User::where('guid', $guid)->first();
        $email = $user->email;

        return view('auth.otp', compact('email', 'guid'));
    }

    public static function generateOTP($email, $type, $title){
        $user = User::where('email', $email)->first();
        
        //CHECK CURRENT OTP
        $currentOTP = Otp::where('user_guid', $user->guid)->where('is_used', false)->first();

        if($currentOTP){
            $currentOTP->is_used = true;
            $currentOTP->save();
        }
        //END

        if($user != null){
            $otp = random_int(100000, 999999);

            $dataOtp = Otp::create([
                'user_guid' => $user->guid,
                'otp' => $otp,
                'expired_at' => now()->addMinute()
            ]);

            $content = "Kode OTP untuk ". $type . " anda adalah " . $otp;

            $response = MailController::sendMail(config('constant.mailjet_template_id'), config('constant.mailjet_email'), config('constant.mailjet_name'), $user->email, $user->name, $title, $title, $content);

            return $response;
        }
    }

    public static function validatedOTP($email, $otp)
    {
        $user = User::where('email', $email)->first();

        $dataOtp = Otp::where('user_guid', $user->guid)->where('otp', $otp)->first();

        if($dataOtp != null){
            if (!$dataOtp->is_used) {
                if($dataOtp->expired_at->gt(now())){
                    $dataOtp->is_used = true;
                    $dataOtp->save();

                    return ResponseController::getResponse(null, 200, 'Success');
                }
                else{
                    return ResponseController::getResponse(null, 404, 'invalid OTP');
                }
            }
            else{
                return ResponseController::getResponse(null, 404, 'invalid OTP');
            }
        }
        else{
            return ResponseController::getResponse(null, 404, 'invalid OTP');
        }
    }
    
}
