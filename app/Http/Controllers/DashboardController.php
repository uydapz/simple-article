<?php

namespace App\Http\Controllers;

use App\Models\{Content, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $title = 'Home';

        $notifBelum = Content::where('confirm', false)->count(); // asumsi ada kolom 'confirm'
        $notifSudah = Content::where('confirm', true)->count();
        // $totalArtikel = Article::count();
        $kritik = Content::where('type', 1)->count();
        $saran = Content::where('type', 0)->count();

        return view('components.pages.Dashboard', compact(
            'title',
            'notifBelum',
            'notifSudah',
            // 'totalArtikel',
            'kritik',
            'saran'
        ));
    }

    public function login()
    {
        return view('components.pages.Login', [
            'title' => 'Login Please',
        ]);
    }

    public function authenticate(Request $request) // Corrected method name
    {
        $credentials = $request->validate([
            'login' => 'required',
            'password' => 'required'
        ]);

        $user = User::where('email', $credentials['login'])
            ->orWhere('name', $credentials['login'])
            ->first();

        if ($user) {
            if (
                Auth::attempt(['email' => $user->email, 'password' => $credentials['password']]) ||
                Auth::attempt(['name' => $user->name, 'password' => $credentials['password']])
            ) {
                $request->session()->regenerate();
                return redirect('dashboard/home');
            }
        }

        return redirect()->back()->withErrors('error', 'Email / Username atau Password Salah');
    }


    public function logout()
    {
        Auth::logout();
        return redirect('/login')->with('message', 'Sukses, Anda Telah Logout');
    }
}
