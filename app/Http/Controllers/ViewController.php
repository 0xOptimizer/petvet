<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;

class ViewController extends Controller
{
    public function index()
    {
        return view('login', ['title' => 'Login']);
    }
    public function login()
    {
        return view('login', ['title' => 'Login']);
    }
    public function portal()
    {
        $user = Auth::user();
        $view = 'portal';
        if ($user && isset($user->user_type)) {
            if ($user->user_type === 'user') {
                $view = 'portal_user';
            } elseif ($user->user_type === 'veterinary') {
                $view = 'portal_vet';
            }
        }
        return view($view, [
            'title' => 'Portal',
            'user'  => $user,
        ]);
    }
    public function schedule()
    {
        $user = Auth::user();
        return view('schedule',[
            'title' => 'Schedule a Visit',
            'user'  => $user,
        ]);
    }
}