<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\PasswordReset;
use App\Models\Student;
use App\Models\Teacher;
use App\Mail\ForgotPasswordMail;
use Mail;
use Str;
use App\Models\User;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator =  Validator::make($request->all(), [
            'first_name' => 'required|string|max:191',
            'last_name' => 'required|string|max:191',
            'email' => 'required|email|max:191|unique:users,email',
            'role' => 'required|string|in:student,teacher',
            'password' => 'required|min:8',
        ]);

        if($validator->fails())
        {
            return response()->json([
                'validation_errors'=>$validator->messages(),
            ]);
        }
        else
        {
            $allowedEmails = [
                'bernavschin@gmail.com',
                'andreicravcenco346@gmail.com',  // 01.06.2026 - 02.09.2026
                'ciugureanualexandru16@gmail.com', // 02.06.2026 - 02.09.2026
                'isacarrur270@gmail.com',          // 03.06.2026 - 03.09.2026
                'teodorhincu@gmail.com',           // 03.06.2026 - 03.09.2026
                'tagadiucdaniil@gmail.com',        // 03.06.2026 - 03.09.2026
                'captain.danleo@gmail.com',        // 03.06.2026 - 03.09.2026
                'turcuvalerika7@gmail.com',        // 03.06.2026 - 03.04.2027
                'antontop976@gmail.com',          // 08.06.2026 - 08.09.2026
                'cutepol35@gmail.com',            // 15.06.2026 - 15.09.2026
                'daniel.rau.1998@gmail.com',      // 22.06.2026 - 22.03.2027
                'huliubas@gmail.com',             // 06.07.2026 - 06.07.9999
                'simona24m@gmail.com',             // 08.09.2026 - 31.12.2026
                'xeniaturcan27@gmail.com',         // 08.09.2026 - 31.12.2026
                'morozanbogdan9090@gmail.com',     // 08.09.2026 - 31.12.2026
                'sticiteodor@gmail.com',           // 08.09.2026 - 31.12.2026
                'turcuvalerika7@gmail.com',        // 08.09.2026 - 31.12.2026
                'antocidinum@gmail.com',           // 08.09.2026 - 31.12.2026
                'parfenelaura07@gmail.com',        // 08.09.2026 - 31.12.2026
                'ekatyjere@gmail.com',             // 08.09.2026 - 31.12.2026     
                'bogdan.cojocaru.2020@gmail.com',  // 10.09.2026 - 31.12.2026    
                'nurofensecundar@gmail.com',       // 10.09.2026 - 31.12.2026 
                'pavlinapostoronca204@gmail.com',  // 13.09.2026 - 31.12.2026  
                'arixicy@gmail.com',               // 01.10.2026 - 31.12.2026

                'guibandaniel@gmail.com',          // 07.10.2026 - 30.04.2026
                'frunze.dumitru888@gmail.com',     // 07.10.2026 - 30.04.2026
                'gamurarvlad9@gmail.com',          // 07.10.2026 - 30.04.2026
                'vireb26@gmail.com',               // 07.10.2026 - 30.04.2026
                'andreaturkanu@gmail.com',         // 07.10.2026 - 30.04.2026
                'ciobanuteodor09@gmail.com',      // 07.10.2026 - 30.04.2026 
                'bocanbogdan1@gmail.com',          // 07.10.2026 - 30.04.2026
                'cristinabotnaru83@gmail.com',     // 07.10.2026 - 30.04.2026
                'lora.hachi@gmail.com',            // 07.10.2026 - 30.04.2026
                'davidbelitei@gmail.com',          // 13.10.2026 - 30.04.2026                
                'evelinacatan.9@gmail.com',        // 16.10.2026 - 30.04.2026
                'gladcoveugen88@gmail.com',        // 16.10.2026 - 30.04.2026
                'bodrugbeatrice2@gmail.com',        // 16.10.2026 - 30.04.2026
                'friscu.anastasia@gmail.com',       // 16.10.2026 - 30.04.2026
                'caminschilaurentiu22@gmail.com',     // 21.10.2026 - 30.04.2026  
                'evelinacastravet9@gmail.com',       // 28.10.2026 - 30.04.2026 
                'maxim.surchiceanu@gmail.com',       // 03.11.2026 - 30.04.2026 
                'davidbulat1177@gmail.com',          // 03.11.2026 - 30.04.2026 
                'liviubrinzila2@gmail.com',          // 03.11.2026 - 30.04.2026   
                'anastasiarata11@gmail.com',         // 09.11.2026 - 30.04.2026
                'mariusmacovei2907@gmail.com',       // 09.11.2026 - 30.04.2026
                'pisarenconicoleta@gmail.com',       // 23.11.2026 - 30.04.2026
                'cebanuoctavian500@gmail.com',       // 23.11.2026 - 30.04.2026
                'simacristina116@gmail.com',         // 05.12.2026 - 30.04.2026  
                'teteleasofia@gmail.com',            // 12.12.2026 - 30.04.2026  
                'lavinia.popovici2010@gmail.com',    // 28.12.2026 - 30.04.2026    
                'jalalamiruddin797@gmail.com',       // 28.12.2026 - 30.04.2026
                'Jalalamiruddin797@gmail.com',       // 28.12.2026 - 30.04.2026
                'constandoglo.den@gmail.com',        // 28.12.2026 - 30.04.2026
                'ameliaoberst@gmail.com',            // 01.01.2027 - 30.04.2027   
                'cernavca.margarita1@gmail.com',     // 01.01.2027 - 30.04.2027  
                'ungureanu.ana.studii2020@gmail.com', // 01.01.2027 - 30.04.2027               

                'student1@gmail.com',
                'teacher1@gmail.com',
            ];

            $email = strtolower(trim($request->email));

            if (!in_array($email, $allowedEmails, true)) {
                return response()->json([
                    'status' => 403,
                    'message' => 'Access denied.',
                ], 403);
            }

            $user = User::create([
                'name' => "{$request->first_name} {$request->last_name}",
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email'=>$request->email,
                'password'=>Hash::make($request->password),
            ]);

            if ($request->role === 'student') {
                Student::create([
                    'name' => "{$request->first_name} {$request->last_name}",
                    'user_id' => $user->id,
                    'status' => 0,
                ]);
            } elseif ($request->role === 'teacher') {
                Teacher::create([
                    'name' => "{$request->first_name} {$request->last_name}",
                    'user_id' => $user->id,
                    'status' => 0,
                ]);
            }

            $token = $user->createToken($user->email.'_Token')->plainTextToken;

            return response()->json([
                'status'=>201,
                'username'=>$user->name,
                'token'=>$token,
                'message'=>'Registered Successfully',
            ]);
        }
    }



    public function login(Request $request) {
        $validator =  Validator::make($request->all(), [
            'email' => 'required|max:191',
            'password' => 'required',
        ]);
        
        if($validator->fails())
        {
            return response()->json([
                'validation_errors'=>$validator->messages(),
            ]);
        }
        else
        {

            $allowedEmails = [
                'bernavschin@gmail.com',
                'andreicravcenco346@gmail.com',  // 01.06.2026 - 02.09.2026
                'ciugureanualexandru16@gmail.com', // 02.06.2026 - 02.09.2026
                'isacarrur270@gmail.com',          // 03.06.2026 - 03.09.2026
                'teodorhincu@gmail.com',           // 03.06.2026 - 03.09.2026
                'tagadiucdaniil@gmail.com',        // 03.06.2026 - 03.09.2026
                'captain.danleo@gmail.com',        // 03.06.2026 - 03.09.2026
                'turcuvalerika7@gmail.com',        // 03.06.2026 - 03.04.2027
                'antontop976@gmail.com',          // 08.06.2026 - 08.09.2026
                'cutepol35@gmail.com',            // 15.06.2026 - 15.09.2026                
                'daniel.rau.1998@gmail.com',      // 22.06.2026 - 22.03.2027
                'huliubas@gmail.com',             // 06.07.2026 - 06.07.9999
                'simona24m@gmail.com',             // 08.09.2026 - 31.12.2026
                'xeniaturcan27@gmail.com',         // 08.09.2026 - 31.12.2026
                'morozanbogdan9090@gmail.com',     // 08.09.2026 - 31.12.2026
                'sticiteodor@gmail.com',           // 08.09.2026 - 31.12.2026
                'turcuvalerika7@gmail.com',        // 08.09.2026 - 31.12.2026
                'antocidinum@gmail.com',           // 08.09.2026 - 31.12.2026
                'parfenelaura07@gmail.com',        // 08.09.2026 - 31.12.2026
                'ekatyjere@gmail.com',             // 08.09.2026 - 31.12.2026  
                'bogdan.cojocaru.2020@gmail.com',  // 10.09.2026 - 31.12.2026                                 
                'nurofensecundar@gmail.com',       // 10.09.2026 - 31.12.2026 
                'pavlinapostoronca204@gmail.com',  // 13.09.2026 - 31.12.2026
                'arixicy@gmail.com',               // 01.10.2026 - 31.12.2026    
                
                'guibandaniel@gmail.com',          // 07.10.2026 - 30.04.2026
                'frunze.dumitru888@gmail.com',     // 07.10.2026 - 30.04.2026
                'gamurarvlad9@gmail.com',          // 07.10.2026 - 30.04.2026
                'vireb26@gmail.com',               // 07.10.2026 - 30.04.2026
                'andreaturkanu@gmail.com',         // 07.10.2026 - 30.04.2026
                'ciobanuteodor09@gmail.com',      // 07.10.2026 - 30.04.2026 
                'bocanbogdan1@gmail.com',          // 07.10.2026 - 30.04.2026
                'cristinabotnaru83@gmail.com',     // 07.10.2026 - 30.04.2026
                'lora.hachi@gmail.com',            // 07.10.2026 - 30.04.2026                
                'davidbelitei@gmail.com',          // 13.10.2026 - 30.04.2026
                'evelinacatan.9@gmail.com',        // 16.10.2026 - 30.04.2026
                'gladcoveugen88@gmail.com',        // 16.10.2026 - 30.04.2026
                'bodrugbeatrice2@gmail.com',        // 16.10.2026 - 30.04.2026
                'friscu.anastasia@gmail.com',       // 16.10.2026 - 30.04.2026
                'caminschilaurentiu22@gmail.com',     // 21.10.2026 - 30.04.2026 
                'evelinacastravet9@gmail.com',       // 28.10.2026 - 30.04.2026  
                'maxim.surchiceanu@gmail.com',       // 03.11.2026 - 30.04.2026 
                'davidbulat1177@gmail.com',          // 03.11.2026 - 30.04.2026 
                'liviubrinzila2@gmail.com',          // 03.11.2026 - 30.04.2026 
                'anastasiarata11@gmail.com',         // 09.11.2026 - 30.04.2026
                'mariusmacovei2907@gmail.com',       // 09.11.2026 - 30.04.2026  
                'pisarenconicoleta@gmail.com',       // 23.11.2026 - 30.04.2026
                'cebanuoctavian500@gmail.com',       // 23.11.2026 - 30.04.2026   
                'simacristina116@gmail.com',         // 05.12.2026 - 30.04.2026
                'teteleasofia@gmail.com',            // 12.12.2026 - 30.04.2026    
                'lavinia.popovici2010@gmail.com',    // 28.12.2026 - 30.04.2026   
                'jalalamiruddin797@gmail.com',       // 28.12.2026 - 30.04.2026
                'Jalalamiruddin797@gmail.com',       // 28.12.2026 - 30.04.2026
                'constandoglo.den@gmail.com',        // 28.12.2026 - 30.04.2026                
                'ameliaoberst@gmail.com',            // 01.01.2027 - 30.04.2027 
                'cernavca.margarita1@gmail.com',     // 01.01.2027 - 30.04.2027  
                'ungureanu.ana.studii2020@gmail.com', // 01.01.2027 - 30.04.2027   

                'student1@gmail.com',
                'teacher1@gmail.com',
            ];

            $email = strtolower(trim($request->email));

            if (!in_array($email, $allowedEmails, true)) {
                return response()->json([
                    'status' => 403,
                    'message' => 'Access denied.',
                ], 403);
            }
            $user = User::where('email', $request->email)->first();
 
            if (! $user || ! Hash::check($request->password, $user->password)) {
                return response()->json([
                    'status'=>401,
                    'message'=>'Invalid Credentials',
                ]);
            }
            else
            {
                if($user->role_as == 1) //1=Admin
                {
                    $role = 'admin';
                    $token = $user->createToken($user->email.'_AdminToken', ['server:admin'])->plainTextToken;
                }
                else
                {
                    $role = '';
                    $token = $user->createToken($user->email.'_Token', [''])->plainTextToken;
                }

                $roleId = null;

                $teacher = Teacher::where('user_id', $user->id)->first();
                if ($teacher) {
                    $roleId = $teacher->id;
                    $role = 'teacher';
                }
    
                if (!$roleId) {
                    $student = Student::where('user_id', $user->id)->first();
                    if ($student) {
                        $roleId = $student->id;
                        $role = 'student';
                    }
                }

                return response()->json([
                    'status'=>200,
                    'username'=>$user->name,
                    'roleId'=>$roleId,
                    'token'=>$token,
                    'message'=>'Login Successfully',
                    'role'=>$role,
                ]);
            }
        }
    }

    public function logout()
    {
        // auth()->user()->tokens()->delete();
        return response()->json([
            'status'=>200,
            'message'=>'Logged Out Successfully',
        ]);
    }

    public function forgot(Request $request)
    {
        $validator =  Validator::make($request->all(), [
            'email' => 'required|email',
        ]);
        if($validator->fails())
        {
            return response()->json([
                'validation_errors'=>$validator->messages(),
            ]);
        }
        else
        {
            $user = User::where('email', $request->input('email'))->first();

            if(!$user || !$user->email) {
                return response()->json([
                    'status'=>404,
                    'message'=>'Incorect Email Address Provided',
                ]);
            }

            $user->remember_token = Str::random(30);
            $user->save();

            Mail::to($user->email)->send(new ForgotPasswordMail($user));

            return response()->json([
                'status'=>200,
                'message'=>'A code has been sent to your email address.',
            ]);
        }
    }

    public function reset($token, Request $request): JsonResponse
    {
        $validator =  Validator::make($request->all(), [
            'password' => 'required|min:8',
        ]);
        if($validator->fails())
        {
            return response()->json([
                'validation_errors'=>$validator->messages(),
            ]);
        }
        else
        {
        
            $user = User::where('remember_token',$token)->first();

            if(!$user ) {
                return response()->json(['message' => 'The token is not valid'], 404);
            }

            $user->password = Hash::make($request->password);
            $user->save();

            $user->tokens()->delete();

            return response()->json([
                'status'=>200,
                // 'username'=>$user->name,
                // 'token'=>$token,
                'message'=>'Password reset successfully',
                // 'role'=>$role,
            ]);
        }

    }
}
