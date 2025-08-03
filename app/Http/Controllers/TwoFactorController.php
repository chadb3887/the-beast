<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PragmaRX\Google2FA\Google2FA;
use Illuminate\Support\Facades\Auth;

class TwoFactorController extends Controller
{
    protected $google2fa;

    public function __construct()
    {
        $this->google2fa = new Google2FA();
    }

    public function show()
    {
        $user = Auth::user();
        if (!$user->google2fa_secret) {
            $user->google2fa_secret = $this->google2fa->generateSecretKey();
            $user->save();
        }

        $QR_Image = $this->google2fa->getQRCodeInline(
            config('app.name'),
            $user->email,
            $user->google2fa_secret
        );

        return view('auth.2fa', ['QR_Image' => $QR_Image, 'secret' => $user->google2fa_secret]);
    }

    public function verify(Request $request)
    {
        $request->validate(['totp' => 'required']);
        $user = Auth::user();

        if ($this->google2fa->verifyKey($user->google2fa_secret, $request->input('totp'))) {
            session(['2fa_passed' => true]);
            return redirect()->intended('dashboard');
        }

        return redirect()->back()->withErrors(['totp' => 'Invalid code']);
    }
}
