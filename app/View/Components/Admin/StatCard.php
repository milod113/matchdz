<?php

namespace App\View\Components\Admin;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class StatCard extends Component
{
    public function __construct(
        public string $title,
        public string|int $value,
        public string $icon = 'heroicon-o-chart-bar',
        public string $color = 'blue',
        public ?string $trend = null,
        public ?string $trendDirection = null
    ) {}

    public function render(): View|Closure|string
    {
        return view('components.admin.stat-card');
    }
}
