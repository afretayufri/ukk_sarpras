<?php

namespace App\Http\Responses;

use App\Constants\UserConst;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    /**
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function toResponse($request)
    {
        try {
            $user = auth()->user();

            \Log::info('Login successful for user: ' . $user->email . ' with access_type: ' . $user->access_type);

            if ($user->access_type === UserConst::ADMIN) {
                \Log::info('Redirecting to admin.dashboard');
                return redirect()->route('admin.dashboard');
            } elseif ($user->access_type === UserConst::STUDENT) {
                \Log::info('Redirecting to student.dashboard');
                return redirect()->route('student.dashboard');
            }

            \Log::info('Redirecting to default home');
            return redirect()->route('student.dashboard');
        } catch (\Exception $e) {
            \Log::error('Error in LoginResponse: ' . $e->getMessage());
            return redirect()->route('login');
        }
    }
}
