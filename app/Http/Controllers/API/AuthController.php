<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
class AuthController extends Controller
{
     // public function login(Request $request)
    // {
//         $request->validate([
//             'email' => 'required|email',
//             'password' => 'required',
//         ]);
//         if (!auth()->attempt($request->only('email', 'password'))) {
//             return response()->json([
//             'message' => 'Invalid credentials provided',
            
//             ], 401);
//         }
//         $token = auth()->user()->createToken('auth_token')->plainTextToken;

//         return response()->json([
//             'status' => true,
//             'message' => 'Login successful',
//             'errors' => null,
//             'data' => [
//             ],
//         ],200);
//     }
//     public function register(Request $request){
//         $validator= validator($request->all(),[
//             'name'=>'required',
//             'email'=>'required|email',
//             'password'=>'required',
//             'confirm_password'=>'required|same:password'
//         ]);
//         if($validator->fails()){
//             return response()->json([
//             'status'=>false,
//             'message'=>'Validation Error',
//             'errors' => [
//                 'error' => $validator->errors()->all()
//             ],
//             'data' => [],],404);
//         }
//         $data=$request->all();
//         $data['password']=Hash::make($data['password']);
//         $user=User::create($data);
//         $Response['token']=$user->createToken('MyApp')->plainTextToken;
//         $Response['name']=$user->name;
//         return response()->
//         json([
//             'name'=>$Response['name'],
//             'status'=>True,
//             'message'=>'User Registered Successfully',
//             'errors' => null,
//             'data' => [
//             'token'=>$Response['token']
//             ],],200);
        
// }
    public function register(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|unique:users,email',
        'password' => 'required|string|min:8',
        'confirm_password' => 'required|string|same:password',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => 'Validation failed',
            'errors' => $validator->errors(),
        ], 422);
    }

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    $response['token'] = $user->createToken('auth_token')->accessToken;
    
    return response()->json([
        'status' => true,
        'message' => 'User registered successfully',
        'errors' => null,
        'data' => [
                'token' => $response['token'],
        ],  

    ], 201);
}
   public function login(Request $request){
    if(auth()->attempt(['email'=>$request->email,'password'=>$request->password]))
        {
        $user=auth()->user();
        $response['token']=$user->createToken('auth_token')->accessToken;
        return response()->json([
            'status'=>true,
            'message'=>'User Logged In Successfully',
            'errors' => null,
            'data' => [
                'token'=>$response['token'],
            ],
        ],200);
   }
   else{
    return response()->json([
        'status'=>false,
        'message'=>'Invalid Credentials',
        'errors' => [
            'error' => 'Invalid email or password'
        ],
        'data' => [],
    ],401);
   }
   }
   }