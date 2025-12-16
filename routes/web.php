<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\VotingPage;
use App\Livewire\LiveResults;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

// Public Live Results (No Login Required)
Route::get('/results', LiveResults::class)->name('results');

Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user()->load('role');
        
        // Redirect based on role
        if ($user->role) {
            if ($user->role->name === 'admin') {
                return redirect('/admin');
            } elseif ($user->role->name === 'panitia') {
                return redirect('/panitia');
            }
        }
        
        return redirect('/voting');
    }
    return redirect('/login');
});

// Simple Login Routes
Route::get('/login', function () {
    if (Auth::check()) {
        $user = Auth::user()->load('role');
        
        // Redirect based on role
        if ($user->role) {
            if ($user->role->name === 'admin') {
                return redirect('/admin');
            } elseif ($user->role->name === 'panitia') {
                return redirect('/panitia');
            }
        }
        
        return redirect('/voting');
    }
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials, $request->filled('remember'))) {
        $request->session()->regenerate();
        
        // Load role relationship
        $user = Auth::user()->load('role');
        
        // Redirect based on role
        if ($user->role) {
            if ($user->role->name === 'admin') {
                return redirect('/admin');
            } elseif ($user->role->name === 'panitia') {
                return redirect('/panitia');
            }
        }
        
        return redirect()->intended('/voting');
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ])->onlyInput('email');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/voting', VotingPage::class)->name('voting');
    
    // Download template Excel
    Route::get('/download/template', function () {
        return response()->download(storage_path('app/templates/template_siswa.xlsx'));
    })->name('download.template');
    
    // Export PDF hasil pemilihan
    Route::get('/export/election/{election}/pdf', function (App\Models\Election $election) {
        $candidates = $election->candidates()->withCount('votes')->orderBy('votes_count', 'desc')->get();
        $totalVotes = $election->votes()->count();
        $totalVoters = App\Models\User::where('role_id', 3)->count();
        
        $pdf = Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.election-results', compact('election', 'candidates', 'totalVotes', 'totalVoters'));
        return $pdf->download('hasil-pemilihan-' . $election->id . '.pdf');
    })->name('export.election.pdf');
});
