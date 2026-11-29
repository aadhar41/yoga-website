<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\ClassSchedule;
use App\Models\Enquiry;
use App\Models\GalleryItem;
use App\Models\Programme;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $now = Carbon::now();

        $stats = [
            'published_programmes' => Schema::hasTable('programmes')
                ? Programme::published()->count()
                : 0,
            'total_programmes' => Schema::hasTable('programmes')
                ? Programme::count()
                : 0,
            'open_enquiries' => Schema::hasTable('enquiries')
                ? Enquiry::whereIn('status', ['new', 'contacted'])->count()
                : 0,
            'new_enquiries' => Schema::hasTable('enquiries')
                ? Enquiry::where('status', 'new')->count()
                : 0,
            'today_classes' => Schema::hasTable('class_schedules')
                ? ClassSchedule::where('is_active', true)->count()
                : 0,
            'published_posts' => Schema::hasTable('blog_posts')
                ? BlogPost::where('is_published', true)->count()
                : 0,
            'pending_testimonials' => Schema::hasTable('testimonials')
                ? Testimonial::where('is_approved', false)->count()
                : 0,
            'gallery_items' => Schema::hasTable('gallery_items')
                ? GalleryItem::count()
                : 0,
        ];

        $weeklyEnquiries = [];
        if (Schema::hasTable('enquiries')) {
            for ($i = 3; $i >= 0; $i--) {
                $start = $now->copy()->subWeeks($i)->startOfWeek();
                $end = $now->copy()->subWeeks($i)->endOfWeek();
                $weeklyEnquiries[] = [
                    'label' => 'W'.(4 - $i),
                    'range' => $start->format('d M').'–'.$end->format('d M'),
                    'count' => Enquiry::whereBetween('created_at', [$start, $end])->count(),
                ];
            }
        } else {
            $weeklyEnquiries = [
                ['label' => 'W1', 'range' => '', 'count' => 0],
                ['label' => 'W2', 'range' => '', 'count' => 0],
                ['label' => 'W3', 'range' => '', 'count' => 0],
                ['label' => 'W4', 'range' => '', 'count' => 0],
            ];
        }

        $maxWeekly = max(1, collect($weeklyEnquiries)->max('count') ?? 1);

        $todaySchedules = Schema::hasTable('class_schedules')
            ? ClassSchedule::with('programme')
                ->where('is_active', true)
                ->orderBy('start_time')
                ->limit(5)
                ->get()
            : collect();

        $recentEnquiries = Schema::hasTable('enquiries')
            ? Enquiry::with('programme')
                ->latest('id')
                ->limit(5)
                ->get()
            : collect();

        return view('admin.dashboard', compact(
            'stats',
            'weeklyEnquiries',
            'maxWeekly',
            'todaySchedules',
            'recentEnquiries'
        ));
    }
}
