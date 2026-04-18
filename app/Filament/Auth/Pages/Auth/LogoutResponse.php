<?php

namespace App\Filament\Auth\Pages\Auth;

use Filament\Auth\Http\Responses\LogoutResponse as BaseLogoutResponse;
use Filament\Facades\Filament;
use Illuminate\Http\RedirectResponse;
use Livewire\Features\SupportRedirects\Redirector;

class LogoutResponse extends BaseLogoutResponse
{
    public function toResponse($request): RedirectResponse | Redirector
    {
        return redirect()->to(Filament::getPanel('auth')->getLoginUrl());
    }
}
