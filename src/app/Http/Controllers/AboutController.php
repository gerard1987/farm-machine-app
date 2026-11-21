<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class AboutController extends Controller
{
    /**
     * Show the about page with the team members.
     */
    public function __invoke(): View
    {
        return view('about', [
            'teamMembers' => $this->teamMembers(),
        ]);
    }

    /**
     * Get the team members shown on the about page.
     *
     * @return array<int, array{name: string, role: string}>
     */
    private function teamMembers(): array
    {
        return [
            ['name' => 'Joep', 'role' => 'Boer & eigenaar'],
            ['name' => 'Sam', 'role' => 'Melkveehouder'],
            ['name' => 'Lisa', 'role' => 'Akkerbouw'],
        ];
    }
}
