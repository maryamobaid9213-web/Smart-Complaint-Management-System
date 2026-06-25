<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Student;
use App\Models\Admin;
use App\Models\ValidRegistration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    // Show login form (guest UX: landing page modal)
    public function showLoginForm()
    {
        return redirect()->to(url('/').'#login');
    }

    // Handle login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            }

            if ($user->isStaff()) {
                return redirect()->intended(route('staff.dashboard'));
            }

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email or password is incorrect.',
        ])->onlyInput('email');
    }

    // Show registration form (guest UX: landing page modal)
    public function showRegisterForm()
    {
        return redirect()->to(url('/').'#register');
    }

    // Handle registration
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'registration_number' => [
                'required',
                'string',
                'max:255',
                'regex:/^\d{4}-[A-Za-z]{2,10}-\d{3,12}$/i',
                'unique:users,registration_number',
                'unique:students,student_id',
            ],
            'password' => 'required|string|min:8|confirmed',
            'course' => 'required|string|max:255',
            'year_level' => 'required|integer|min:1|max:8',
        ], [
            'registration_number.regex' => 'Use the format YYYY-AG-1234 (e.g. 2022-AG-1234).',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $validated = $validator->validated();
            $validRegistration = ValidRegistration::where('registration_number', $validated['registration_number'])->first();
            if (! $validRegistration) {
                return back()->withErrors([
                    'registration_number' => 'This registration number is not valid.',
                ])->withInput();
            }

            if ($validRegistration->is_used) {
                return back()->withErrors([
                    'registration_number' => 'This registration number is already in use.',
                ])->withInput();
            }

            // Create user account first
            $user = User::create([
                'email' => $validated['email'],
                'registration_number' => $validated['registration_number'],
                'password' => Hash::make($validated['password']),
                'user_type' => 'student',
            ]);

            // Strategy pattern for registration
            $context = new RegistrationContext();
            $context->setStrategy(new StudentRegistrationStrategy());
            $context->register($validated);
            $validRegistration->update(['is_used' => true]);

            DB::commit();

            return redirect('/')
                ->with('success', 'You registered. Please sign in.')
                ->with('open_modal', 'login');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Something went wrong. Please try again.'])->withInput();
        }
    }

    // Show reset password form
    public function showResetPasswordForm()
    {
        return view('auth.reset-password');
    }

    // Handle reset password
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && $user->isStaff()) {
            return back()->withErrors([
                'email' => 'Staff cannot reset a password here. Contact your administrator.',
            ])->withInput($request->only('email'));
        }

        if ($user) {
            // Check if new password is the same as the old password
            if (Hash::check($request->password, $user->password)) {
                return back()->withErrors(['password' => 'Choose a password that is different from your current one.'])->withInput();
            }
            $user->password = \Hash::make($request->password);
            $user->save();
            return redirect()->route('login')->with('success', 'Your password was reset. Please sign in.');
        }

        return back()->withErrors(['email' => 'We could not find that email.'])->withInput();
    }

    // Handle logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    // Generate API token automatically
    public function generateToken(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Revoke existing tokens to ensure only one active token
            $user->tokens()->delete();
            
            // Create new token
            $token = $user->createToken('auto-generated-token')->plainTextToken;
            
            return response()->json([
                'success' => true,
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'email' => $user->email,
                    'user_type' => $user->user_type,
                    'name' => $user->name
                ]
            ]);
        }

        return response()->json([
             'success' => false,
             'message' => 'Email or password is incorrect.'
         ], 401);
     }

     // Generate API token using current session (no password required)
     public function generateSessionToken(Request $request)
     {
         $user = Auth::user();
         
         if (!$user) {
             return response()->json([
                 'success' => false,
                 'message' => 'You need to be signed in.'
             ], 401);
         }
         
         // Revoke existing tokens to ensure only one active token
         $user->tokens()->delete();
         
         // Create new token
         $token = $user->createToken('session-generated-token')->plainTextToken;
         
         return response()->json([
             'success' => true,
             'token' => $token,
             'user' => [
                 'id' => $user->id,
                 'email' => $user->email,
                 'user_type' => $user->user_type,
                 'name' => $user->name
             ]
         ]);
     }
 }

// Strategy interface
interface RegistrationStrategy {
    public function register(array $data);
}

// Concrete strategy for Student
class StudentRegistrationStrategy implements RegistrationStrategy {
    public function register(array $data) {
        Student::create([
            'student_id' => $data['registration_number'],
            'name' => $data['name'],
            'email' => $data['email'],
            'course' => $data['course'],
            'year_level' => $data['year_level'],
            'department' => null,
        ]);
    }
}

// Concrete strategy for Admin
class AdminRegistrationStrategy implements RegistrationStrategy {
    public function register(array $data) {
        Admin::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'department' => $data['department'],
            'position' => $data['position'],
        ]);
    }
}

// Context class
class RegistrationContext {
    protected $strategy;

    public function setStrategy(RegistrationStrategy $strategy) {
        $this->strategy = $strategy;
    }

    public function register(array $data) {
        $this->strategy->register($data);
    }
}
