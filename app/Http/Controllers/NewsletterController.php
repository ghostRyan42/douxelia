<?php

namespace App\Http\Controllers;

use App\Mail\NewsletterVerificationMail;
use App\Models\Newsletter;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class NewsletterController extends Controller
{
    // 1. Soumettre une adresse e-mail pour inscription
    public function subscribe(Request $request){

        if(Auth::check()){

            $user = Auth::user();
            $user->isNewsLetter = true;
            $user->update();
          

            return back()->with('success', 'Inscription réussie');

        }else{
            $request->validate(['email' => 'required|email|unique:newsletters,email'],
            [
                'email.required' => 'L\'adresse e-mail est requise.',
                'email.email' => 'L\'adresse e-mail doit être valide.',
                'email.unique' => 'Cette adresse e-mail est déjà inscrite.',
            ]);

            $newsletter = Newsletter::where('email', $request->email)->first();
            if ($newsletter) {
                return back()->with('success', 'Vous êtes déjà inscrit à la newsletter.');
            }

            $newsletter = Newsletter::create([
                'email' => $request->email,
            ]);

            Mail::to($newsletter->email)->send(new NewsletterVerificationMail($newsletter));
            return back()->with('success', 'Inscription réussie. Vérifiez votre email en cliquant sur le lien incorporé.');
        }


        // Vous pouvez ici envoyer le code OTP par email
        // Mail::to($request->email)->send(new NewsletterOtpMail($otp));
    }

    public function verifyByLink($token)
    {
        $newsletter = Newsletter::where('verification_token', $token)->first();

        if (!$newsletter) {
            return response()->json(['success' => false, 'message' => 'Lien invalide.'], 404);
        }

        $newsletter->isVerified = true;
        $newsletter->save();

        return response()->json(['success' => true, 'message' => 'Inscription confirmée.']);
    }

    // 2. Vérifier le code OTP
    public function verify(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:newsletters,email',
            'codeOtp' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $newsletter = Newsletter::where('email', $request->email)->first();

        if ($newsletter->codeOtp == $request->codeOtp) {

            $newsletter->isVerified = true;
            $newsletter->save();

            return response()->json(['success' => true, 'message' => 'Inscription confirmée.']);
        }

        return response()->json(['success' => false, 'message' => 'Code OTP incorrect.'], 403);
    }

    public function unsubscribe($token){

        $newsletter = Newsletter::where('verification_token', $token)->first();
        if ($newsletter) {
            $newsletter->delete();
            return response()->json([
                'success' => true,
                'message' => 'Vous avez été retiré de notre liste de diffusion.'
            ]);
        }

        // 3. Token invalide
        return response()->json([
            'success' => false,
            'message' => 'Lien invalide ou déjà utilisé.'
        ], 404);
    }
    public function unsubscribe_user(Request $request){
        $user = $request-> user();
        $user->isNewsLetter = false;
        $user->update();
        return back()->with('success', 'Désouscription réussie');
    }

}
