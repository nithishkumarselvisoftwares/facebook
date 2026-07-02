<?php

namespace App\Http\Controllers;
use App\Models\Post;
use App\Models\Comments;
use App\Jobs\WelcomeUserJob;
use App\Mail\forgetmail;
use App\Mail\WelcomeMail;
use App\Models\User;
use App\Mail\ForgetPasswordMail;
use Illuminate\Support\Facades\Mail;
use GuzzleHttp\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use PHPUnit\Logging\OpenTestReporting\Status;
use function Laravel\Prompts\table;
class UsersController extends Controller
{

    public function showSignupForm()
    {
        return view('signup');
    }
    public function signup(Request $request)
    {
        $request->validate(
            [
                'name' => 'string|required|max:255',
                'email' => 'required|string|email|unique:users,email',
                'password' => 'required|string|min:8|confirmed'
            ]

        );

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = hash::make($request->password);
        $user->save();

        Auth::login($user);
        Mail::to($user->email)->queue(new WelcomeMail($user->name));
        return redirect('dashboard')->with('name', Auth::user()->name);
    }
    public function showSigninForm()
    {
        return view('signin');
    }
    public function signin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/dashboard')->with('name', Auth::user()->name);
        }
        $user = User::where('email', $request->email)->first();
        if(request()->email==""){
            return redirect()->route('login')->withErrors(['email' => 'Enter Email'])
            ->withInput();;
        }
        if (!$user) {
            return redirect()->route('login')->withErrors(['email' => 'Email does not exist'])
            ->withInput();
        }
        if(request()->password==""){
            return redirect('/')->withErrors(['email' => 'Enter Password'])
            ->withInput();
        }
        $password= User::where('password',$request->password)->first();
        if($request->password != $password){
            return redirect('/')->withErrors(['password' => 'Password Does Not Matched'])
            ->withInput();
        }
        return redirect()->route('/');
    }

    public function verifyotp()
    {
        if (!session('forgot_email')) {
            return redirect('/forget-password');
        }
        return view('/verifyotp');
    }
    public function verifyotpchange(Request $request)
    {
        if (!session('forgot_email')) {
            return redirect('/forget-password')->with('error', 'Please enter your email first');
        }

        if ($request->otp != session('forgot_otp')) {
            return redirect('/verifyotp')->with('error', 'Invalid OTP');
        }

        session([
            'otp_verified' => true,
        ]);

        return view('/changepassword');
    }
    public function checkotp(Request $request)
    {
        if ($request->otp != session('forgot_otp')) {
            return redirect('/verifyotp')->with('error', 'Invalid OTP');
        }

        session([
            'otp_verified' => true,
        ]);

        return redirect('/change-password');
    }
    public function forgetemail()
    {
        Mail::to(session('email'))->queue(new forgetmail());
    }
    public function showchangepasswordform()
    {
        if (!session('otp_verified') || !session('forgot_email')) {
            return redirect('/forget-password');
        }

        return view('/changepassword');
    }

    public function changepassword(Request $request)
    {
        if (!session('otp_verified') || $request || !session('forgot_email')) {
            return redirect('/forget-password');
        }

        // if ($request->password != $request->confirm_password) {
        //     return redirect('/change-password')->with('error', 'Password and confirm password do not match');
        // }
        DB::table('users')
            ->where('email', session('forgot_email'))
            ->update([
                'password' => Hash::make($request->password),
                'updated_at' => now(),
            ]);

        session()->forget([
            'forgot_email',
            'forgot_otp',
            'otp_verified',
        ]);

        return redirect('dashboard')->with('success', 'Password changed successfully. Please login.');
    }
    public function verifyEmail(Request $request)
    {
        $email_exists = User::where('email', $request->email)->exists();

        if ($email_exists) {
            return response()->json([
                'status' => false,
                'message' => 'Email already exists!',

            ]);
        } else {
            return response()->json([
                'status' => true,
                'message' => 'Email not exists.'
            ]);
        }
    }
    public function validate(Request $request)
    {
        $password = $request->password;
        $email = $request->email;
        $user = User::where('email', $email)->first();

        if (!$user) {
            return response()->json([
                "status" => false,
                "message" => "We Couldn't find an account with Those Credentials"
            ]);
        }

        if (!Hash::check($password, $user->password)) {
            return response()->json([
                "status" => false,
                "message" => "Password is incorrect!"
            ]);
        }

        return response()->json([
            "status" => true,
            "message" => "User logged successfully.",
            "data" => $user
        ]);
    }
        public function showforgetpage()
    {
        return view('forget');
    }
    public function logout(Request $request){
        Auth::logout();
        return redirect('/');
    }
    public function forgetpass(Request $request)
    {
        $user = DB::table('users')
            ->where('email', $request->email)
            ->first();

        if (!$user) {
            return redirect('/forget-password')->with('email','Email Not Found');
        }

        $otp = rand(100000, 999999);

        session([
            'forgot_email' => $request->email,
            'forgot_otp' => $otp,
        ]);

        // Mail::send('emails.forgetpassword', [
        //     'name' => $user->name,
        //     'otp' => $otp,
        // ], function ($message) use ($request) {
        //     $message->to($request->email)
        //         ->subject('Password Reset OTP');
        // });
         Mail::to($user->email)->queue(new ForgetPasswordMail($user->name, $otp));
        return redirect('/verifyotp');
    }
public function showdashboard()
{
    $posts = Post::with([
            'user',
            'images',
            'comments' => function ($query) {
                $query->with('user')
                    ->withCount('likes')
                    ->withExists([
                        'likes as liked_by_me' => function ($likeQuery) {
                            $likeQuery->where('user_id', Auth::id());
                        }
                    ])
                    ->latest();
            }
        ])
        ->withCount(['likes', 'comments','shares'])
        ->withExists([
            'likes as liked_by_me' => function ($query) {
                $query->where('user_id', Auth::id());
            }
        ])
        ->latest()
        ->get();

    $people = User::where('id', '!=', Auth::id())
        ->latest()
        ->paginate(15, ['*'], 'people_page');

    return view('dashboard', [
        'posts' => $posts,
        'people' => $people,
    ]);
}
}



// .................
// $user = DB::table('users')
//             ->where('email', $request->email)
//             ->first();

//         if (!$user) {
//             return redirect()->route('login');
//         }

//         if (!Hash::check($request->password, $user->password)) {
//             return redirect()->route('login');
//         }

//         session([
//             'user_id' => $user->id,
//             'name' => $user->name,
//             'email' => $user->email,
//         ]);

//         return redirect('/dashboard');
//     }




// Sign up 
// $user = DB::table('users')->insert([
//             'name' => $request->name,
//             'email' => $request->email,
//             'password' => hash::make($request->password),
//         ]);
//         return redirect('dashboard')->with('name', $request->name);