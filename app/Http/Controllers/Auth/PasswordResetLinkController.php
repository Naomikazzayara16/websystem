<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\OtpController;
use App\Http\Requests\Otp\GenerateOtpRequest;
use App\Http\Requests\Otp\VerifyOtpRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status == Password::RESET_LINK_SENT
                    ? back()->with('status', __($status))
                    : back()->withInput($request->only('email'))
                        ->withErrors(['email' => __($status)]);
    }

    public function storeOTP(GenerateOtpRequest $request)
    {
        $email = $request->input('email');
        $user = User::where('email', $email)->first();
        $send_email = OtpController::generateOTP($email, "reset password", "OTP Reset Password");
        
        if($send_email != null){
            $data = $send_email->getData(true);

            if (isset($data['code']) && $data['code'] == 200) {
                return redirect()->route('otp-view-page', ['guid' => $user->guid]);
            } else {
                return redirect()->back()->withErrors([
                    'email' => $data['message'] ?? 'OTP failed to send'
                ]);
            }
        }else{
            return view('auth.forgot-password')->with('errors', '');
        }
    }

    public function verifyOTP(VerifyOtpRequest $request)
    {
        $email = $request->input('email_otp');
        $user = User::where('email', $email)->first();
        $otp = implode('', $request->input('otp'));

        $verify = OtpController::validatedOTP($email, $otp);
        $data = $verify->getData(true);

        if (isset($data['code']) && $data['code'] === 200) {
            session()->put('otp_data', [
                     'email' => $email,
                     'otp'   => $otp,
            ]);

            return redirect()->route('reset-password-view-page');
        } else {
            return redirect()->route('otp-view-page', ['guid' => $user->guid])->withErrors("Invalid OTP");
        }
    }
}
