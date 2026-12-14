<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Group;
use App\Models\School;
use Illuminate\Support\Facades\DB;


class RegisterController extends Controller
{
    public function create()
    {
        $schools = School::all();
        $groups = Group::all();
        return view('auth.register', compact('groups', 'schools'));
    }

    public function store(Request $request)
    {
        $isStudent = $request->boolean('is_student');
        $fields = $request->validate([
            'is_student' => ['boolean', 'required'],
            'first_name' => ['required', 'max:50'],
            'last_name'  => ['required', 'max:50'],
            'email'      => ['email', 'required', Rule::unique('users', 'email')],
            'password'   => ['required', Password::min(6)->numbers()->letters(), 'confirmed'],
            'school_id' => ['required', 'integer', Rule::exists('schools', 'id')],
            'group_id'  => ['nullable', 'integer',
                Rule::requiredIf($isStudent),
                Rule::exists('groups', 'id')->where('school_id', $request->input('school_id')),
            ],
        ]);
        $user = DB::transaction(function () use ($fields) {
            $user = User::create([
                'is_student' => $fields['is_student'],
                'first_name' => $fields['first_name'],
                'last_name' => $fields['last_name'],
                'email' => $fields['email'],
                'password' => $fields['password'],
            ]);
            if($fields['is_student']){
                $user->student()->create([
                    'school_id' => $fields['school_id'],
                    'group_id' => $fields['group_id'],
                ]);
            }else{
                $user->teacher()->create([
                    'school_id' => $fields['school_id'],
                ]);
            }
            return $user;
        });
        Auth::login($user);
        return redirect('/');
    }
}