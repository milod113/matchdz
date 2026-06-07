<?php

namespace App\View\Components\Admin;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AdminLayout extends Component
{
    public function __construct(
        public string $title = 'Admin Dashboard'
    ) {}

    public function render(): View|Closure|string
    {
        return view('components.admin.layout');
    }
}
