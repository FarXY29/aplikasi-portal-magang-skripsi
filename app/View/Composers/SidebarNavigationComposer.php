<?php

declare(strict_types=1);

namespace App\View\Composers;

use App\Services\SidebarNavigationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SidebarNavigationComposer
{
    public function __construct(
        private readonly SidebarNavigationService $sidebarNavigation,
    ) {}

    public function compose(View $view): void
    {
        $navigation = $this->sidebarNavigation->forUser(Auth::user());

        $view->with([
            'sidebarGroups' => $navigation['groups'],
            'mobileBottomItems' => $navigation['mobileBottomItems'],
            'sidebarRoleLabel' => $navigation['roleLabel'],
        ]);
    }
}
