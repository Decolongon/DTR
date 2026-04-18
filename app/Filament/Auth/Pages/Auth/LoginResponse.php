<?php

namespace App\Filament\Auth\Pages\Auth;

use Filament\Auth\Http\Responses\LoginResponse as BaseLoginResponse;
use Filament\Facades\Filament;
use Filament\Pages\Dashboard;
use Illuminate\Http\RedirectResponse;
use Livewire\Features\SupportRedirects\Redirector;

class LoginResponse extends BaseLoginResponse
{
    public function toResponse($request): RedirectResponse | Redirector
    {

        return redirect()->intended()->to(Dashboard::getUrl(panel: 'admin'));
     
    }
}
