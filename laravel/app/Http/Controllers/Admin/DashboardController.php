<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Media;
use App\Models\Neighbourhood;
use App\Models\Page;
use App\Models\Residence;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            ['n' => Residence::where('is_published', true)->count(), 'label' => 'Published residences', 'url' => route('admin.residences.index'), 'tone' => 'ember'],
            ['n' => Residence::where('is_published', false)->count(), 'label' => 'Draft residences', 'url' => route('admin.residences.index'), 'tone' => 'umber'],
            ['n' => Neighbourhood::count(), 'label' => 'Neighbourhoods', 'url' => route('admin.neighbourhoods.index'), 'tone' => 'bronze'],
            ['n' => Page::count(), 'label' => 'Pages', 'url' => route('admin.pages.index'), 'tone' => 'umber'],
            ['n' => Media::count(), 'label' => 'Media files', 'url' => route('admin.media.index'), 'tone' => 'bronze'],
            ['n' => Lead::where('status', 'new')->count(), 'label' => 'New leads', 'url' => route('admin.leads.index', ['status' => 'new']), 'tone' => 'ember'],
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
            'leads' => Lead::latest()->limit(8)->get(),
            'recentPages' => Page::with('editor')->latest('updated_at')->limit(5)->get(),
            'week' => Lead::where('created_at', '>=', now()->subDays(7))->count(),
        ]);
    }
}
