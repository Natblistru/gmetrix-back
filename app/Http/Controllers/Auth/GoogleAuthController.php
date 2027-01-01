<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use Log;


class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')
            ->stateless()
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function callback()
    {
        $googleUser = Socialite::driver('google')
            ->stateless()
            ->user();

        $email = strtolower(trim($googleUser->getEmail()));

        $allowedEmails = [
            'bernavschin@gmail.com',
            'andreicravcenco346@gmail.com',  // 01.06.2026 - 02.09.2026
            'ciugureanualexandru16@gmail.com', // 02.06.2026 - 02.09.2026
            'isacarrur270@gmail.com',          // 03.06.2026 - 03.09.2026
            'teodorhincu@gmail.com',           // 03.06.2026 - 03.09.2026
            'tagadiucdaniil@gmail.com',        // 03.06.2026 - 03.09.2026
            'captain.danleo@gmail.com',        // 03.06.2026 - 03.09.2026
            'turcuvalerika7@gmail.com',        // 03.06.2026 - 03.04.2027
            'antontop976@gmail.com',           // 08.06.2026 - 08.09.2026
            'cutepol35@gmail.com',             // 15.06.2026 - 15.09.2026  
            'daniel.rau.1998@gmail.com',       // 22.06.2026 - 22.03.2027 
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

        if (!in_array($email, $allowedEmails, true)) {
            $frontUrl = config('app.frontend_url', 'http://localhost:3000');

            return redirect()->to($frontUrl . '/login?error=access_denied');
        }


        $nameRaw = trim((string) ($googleUser->getName()
            ?? $googleUser->getNickname()
            ?? ''));

        $nameRaw = preg_replace('/\s+/', ' ', $nameRaw); // normalizează spațiile

        $firstName = $nameRaw;
        $lastName = null;

        if ($nameRaw !== '' && str_contains($nameRaw, ' ')) {
            $parts = explode(' ', $nameRaw, 2); // 2 = primul cuvânt + restul
            $firstName = $parts[0] ?: $nameRaw;
            $lastName = $parts[1] ?: null;
        }

        if ($nameRaw === '') {
            $nameRaw = 'User';
            $firstName = 'User';
            $lastName = null;
        }

        // 1) găsești sau creezi user-ul
        $user = User::where('email', $email)->first();

        if (! $user) {
            $user = User::create([
                'name' => $nameRaw,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'password' => null,
            ]);
        } else {
            // opțional: actualizezi numele dacă vrei
            if (! $user->name) {
                $updates = [];

                if (empty($user->name)) {
                    $updates['name'] = $nameRaw;
                }
                if (empty($user->first_name)) {
                    $updates['first_name'] = $firstName;
                }
                if (empty($user->last_name) && $lastName) {
                    $updates['last_name'] = $lastName;
                }

                if (!empty($updates)) {
                    $user->update($updates);
                }
            }
        }

        // 2) determinăm rolul și roleId (cu regulile tale)
        $role = '';
        $roleId = null;

        $teacher = Teacher::where('user_id', $user->id)->first();
        $student = Student::where('user_id', $user->id)->first();

        if ((int) $user->role_as === 1) {
            $role = 'admin';
            // admin nu are roleId (sau poți păstra null)
        } elseif ($teacher) {
            $role = 'teacher';
            $roleId = $teacher->id;
        } elseif ($student) {
            $role = 'student';
            $roleId = $student->id;
        } else {
            // implicit student + creezi student nou
            $student = Student::create([
                'name' => $user->name,
                'user_id' => $user->id,
                'status' => 0,
            ]);

            $role = 'student';
            $roleId = $student->id;
        }

        // 3) token: AdminToken dacă admin, altfel Token normal
        if ($role === 'admin') {
            $token = $user->createToken(
                $user->email . '_AdminToken',
                ['server:admin']
            )->plainTextToken;
        } else {
            $token = $user->createToken(
                $user->email . '_Token',
                ['']
            )->plainTextToken;
        }

        // 4) redirect către frontend
        $frontUrl = config('app.frontend_url', 'http://localhost:3000');

        $qs = http_build_query([
            'token' => $token,
            'username' => $user->name,
            'role' => $role,
            'roleId' => $roleId ?? 0, // ca să apară mereu în URL
        ]);

        return redirect()->to($frontUrl . '/auth/google/callback?' . $qs);
    }

}
