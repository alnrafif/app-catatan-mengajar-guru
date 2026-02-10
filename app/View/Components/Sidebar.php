<?php

namespace App\View\Components;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class Sidebar extends Component
{
    public $mobile;
    
    public function __construct($mobile = false)
    {
        $this->mobile = $mobile;
    }
    
    public function render()
    {
        $user = Auth::user();
        $isAdmin = $user->role === 'admin';
        $isGuru = $user->role === 'guru';
        
        return view('components.sidebar', [
            'user' => $user,
            'isAdmin' => $isAdmin,
            'isGuru' => $isGuru,
            'mobile' => $this->mobile,
        ]);
    }
}