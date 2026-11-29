<x-admin-layout title="Dashboard">
    <x-slot:breadcrumbs>
        <span>/</span>
        <span class="text-stone-800 font-medium">Dashboard</span>
    </x-slot:breadcrumbs>

    <div class="space-y-8">
        {{-- Header & Quick Actions --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#82977B]">Admin Studio</p>
                <h1 class="mt-1 font-serif text-3xl font-semibold text-[#29483C]">
                    Welcome back, {{ auth()->user()->name }}
                </h1>
                <p class="mt-1 text-sm text-stone-600">
                    Plan, monitor enquiries, review studio schedule, and manage wellness content.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if (Route::has('admin.programmes.create'))
                    <a href="{{ route('admin.programmes.create') }}"
                       class="inline-flex items-center px-4 py-2 rounded-full bg-[#29483C] text-[#FAF8F2] text-xs font-semibold tracking-wide hover:bg-[#1f372e] transition">
                        + New Programme
                    </a>
                @endif
                @if (Route::has('admin.enquiries.index'))
                    <a href="{{ route('admin.enquiries.index') }}"
                       class="inline-flex items-center px-4 py-2 rounded-full bg-white border border-stone-300 text-[#303630] text-xs font-semibold tracking-wide hover:border-[#82977B] transition">
                        Open Inbox
                    </a>
                @endif
            </div>
        </div>

        {{-- Top KPI Cards (Lead Card Highlighted in Forest Green) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
            <a href="{{ Route::has('admin.enquiries.index') ? route('admin.enquiries.index', ['status' => 'new']) : '#' }}"
               class="rounded-2xl bg-[#29483C] text-[#FAF8F2] p-6 border border-[#29483C] shadow-2xs hover:opacity-95 transition flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#C5A46D]">New Enquiries</span>
                    <span class="text-xs px-2 py-0.5 rounded-full bg-white/10 text-[#FAF8F2]">Action</span>
                </div>
                <div class="mt-4">
                    <div class="font-serif text-3xl font-semibold text-white">{{ $stats['new_enquiries'] }}</div>
                    <p class="mt-1 text-xs text-stone-200">
                        {{ $stats['open_enquiries'] }} active (new + contacted)
                    </p>
                </div>
            </a>

            <a href="{{ Route::has('admin.programmes.index') ? route('admin.programmes.index') : '#' }}"
               class="rounded-2xl bg-white p-6 border border-stone-200/80 shadow-2xs hover:border-[#82977B] transition flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#82977B]">Published Programmes</span>
                    <span class="text-xs text-stone-400">&rarr;</span>
                </div>
                <div class="mt-4">
                    <div class="font-serif text-3xl font-semibold text-[#29483C]">{{ $stats['published_programmes'] }}</div>
                    <p class="mt-1 text-xs text-stone-500">of {{ $stats['total_programmes'] }} total programmes</p>
                </div>
            </a>

            <a href="{{ Route::has('admin.schedules.index') ? route('admin.schedules.index') : '#' }}"
               class="rounded-2xl bg-white p-6 border border-stone-200/80 shadow-2xs hover:border-[#82977B] transition flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#82977B]">Active Batches</span>
                    <span class="text-xs text-stone-400">&rarr;</span>
                </div>
                <div class="mt-4">
                    <div class="font-serif text-3xl font-semibold text-[#29483C]">{{ $stats['today_classes'] }}</div>
                    <p class="mt-1 text-xs text-stone-500">Scheduled online &amp; studio sessions</p>
                </div>
            </a>

            <a href="{{ Route::has('admin.blog.index') ? route('admin.blog.index') : '#' }}"
               class="rounded-2xl bg-white p-6 border border-stone-200/80 shadow-2xs hover:border-[#82977B] transition flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#82977B]">Wellness Articles</span>
                    <span class="text-xs text-stone-400">&rarr;</span>
                </div>
                <div class="mt-4">
                    <div class="font-serif text-3xl font-semibold text-[#29483C]">{{ $stats['published_posts'] }}</div>
                    <p class="mt-1 text-xs text-stone-500">
                        {{ $stats['pending_testimonials'] }} pending testimonials &bull; {{ $stats['gallery_items'] }} photos
                    </p>
                </div>
            </a>
        </div>

        {{-- Analytics & Schedule Timeline Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            {{-- 4-Week Enquiry Analytics --}}
            <div class="lg:col-span-6 bg-white rounded-2xl border border-stone-200/80 p-6 shadow-2xs flex flex-col justify-between">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="font-serif text-lg font-semibold text-[#29483C]">Enquiry Activity (Last 4 Weeks)</h2>
                        <p class="text-xs text-stone-500">Weekly incoming session &amp; programme requests</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-[#FAF8F2] border border-stone-200 text-[#29483C]">
                        Peak: {{ collect($weeklyEnquiries)->max('count') ?? 0 }}
                    </span>
                </div>

                <div class="mt-8 grid grid-cols-4 gap-4 items-end h-48 pt-4 border-b border-stone-100 pb-3">
                    @foreach ($weeklyEnquiries as $index => $week)
                        @php
                            $pct = $week['count'] > 0 ? max(18, (int) round(($week['count'] / $maxWeekly) * 100)) : 8;
                            $barColor = match ($index) {
                                0 => 'bg-[#82977B]/40',
                                1 => 'bg-[#29483C]',
                                2 => 'bg-[#82977B]',
                                default => 'bg-[#C5A46D]',
                            };
                        @endphp
                        <div class="flex flex-col items-center justify-end h-full gap-2">
                            <span class="text-xs font-semibold text-[#29483C]">{{ $week['count'] }}</span>
                            <div class="w-10 sm:w-12 rounded-t-xl {{ $barColor }} transition-all"
                                 style="height: {{ $pct }}%"
                                 title="{{ $week['range'] }}: {{ $week['count'] }} enquiries"></div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-3 grid grid-cols-4 gap-4 text-center text-xs text-stone-600">
                    @foreach ($weeklyEnquiries as $week)
                        <div>
                            <div class="font-semibold text-[#303630]">{{ $week['label'] }}</div>
                            @if ($week['range'])
                                <div class="text-[11px] text-stone-400">{{ $week['range'] }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Active Class Schedule & Recent Enquiries --}}
            <div class="lg:col-span-6 bg-white rounded-2xl border border-stone-200/80 p-6 shadow-2xs flex flex-col justify-between space-y-6">
                <div>
                    <div class="flex items-center justify-between">
                        <h2 class="font-serif text-lg font-semibold text-[#29483C]">Active Class Schedule</h2>
                        @if (Route::has('admin.schedules.index'))
                            <a href="{{ route('admin.schedules.index') }}" class="text-xs font-medium text-[#29483C] hover:underline">
                                Full Schedule &rarr;
                            </a>
                        @endif
                    </div>

                    <div class="mt-4 divide-y divide-stone-100">
                        @forelse ($todaySchedules as $slot)
                            <div class="py-2.5 flex items-center justify-between gap-3 text-sm">
                                <div class="min-w-0">
                                    <div class="font-medium text-[#303630] truncate">{{ $slot->title }}</div>
                                    <div class="text-xs text-stone-500">
                                        {{ $slot->days_of_week }} &bull; <span class="capitalize">{{ $slot->mode }}</span>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-[#FAF8F2] border border-stone-200 text-[#29483C] whitespace-nowrap">
                                    {{ $slot->start_time }}
                                </span>
                            </div>
                        @empty
                            <p class="py-4 text-xs text-stone-500">No active class schedules configured yet.</p>
                        @endforelse
                    </div>
                </div>

                <div class="pt-4 border-t border-stone-100">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-[#82977B]">Recent Enquiries</h3>
                        @if (Route::has('admin.enquiries.index'))
                            <a href="{{ route('admin.enquiries.index') }}" class="text-xs font-medium text-[#29483C] hover:underline">
                                View all
                            </a>
                        @endif
                    </div>
                    <div class="space-y-2">
                        @forelse ($recentEnquiries as $item)
                            <div class="flex items-center justify-between text-xs py-1">
                                <span class="font-medium text-[#303630] truncate">
                                    {{ $item->name }} <span class="text-stone-400 font-normal">&mdash; {{ $item->programme?->title ?? 'General' }}</span>
                                </span>
                                <span class="px-2 py-0.5 rounded-full bg-[#FAF8F2] border border-stone-200 capitalize text-stone-700 shrink-0">
                                    {{ $item->status }}
                                </span>
                            </div>
                        @empty
                            <p class="text-xs text-stone-500">No recent enquiries.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Studio Content Modules Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @if (Route::has('admin.profile.edit'))
                <a href="{{ route('admin.profile.edit') }}"
                   class="bg-white rounded-2xl border border-stone-200/80 p-6 hover:border-[#82977B] transition shadow-2xs">
                    <h2 class="font-serif text-lg font-semibold text-[#29483C]">Instructor Profile</h2>
                    <p class="mt-1 text-sm text-stone-600">Update bio, qualifications, experience, and portrait.</p>
                </a>
            @endif

            @if (Route::has('admin.programmes.index'))
                <a href="{{ route('admin.programmes.index') }}"
                   class="bg-white rounded-2xl border border-stone-200/80 p-6 hover:border-[#82977B] transition shadow-2xs">
                    <h2 class="font-serif text-lg font-semibold text-[#29483C]">Programmes</h2>
                    <p class="mt-1 text-sm text-stone-600">Create, edit, order, and publish yoga and wellness tracks.</p>
                </a>
            @endif

            @if (Route::has('admin.schedules.index'))
                <a href="{{ route('admin.schedules.index') }}"
                   class="bg-white rounded-2xl border border-stone-200/80 p-6 hover:border-[#82977B] transition shadow-2xs">
                    <h2 class="font-serif text-lg font-semibold text-[#29483C]">Classes &amp; Venues</h2>
                    <p class="mt-1 text-sm text-stone-600">Manage batch timings, online/studio modes, and venues.</p>
                </a>
            @endif

            @if (Route::has('admin.testimonials.index'))
                <a href="{{ route('admin.testimonials.index') }}"
                   class="bg-white rounded-2xl border border-stone-200/80 p-6 hover:border-[#82977B] transition shadow-2xs">
                    <h2 class="font-serif text-lg font-semibold text-[#29483C]">Testimonials</h2>
                    <p class="mt-1 text-sm text-stone-600">Approve student reflections and feature highlights.</p>
                </a>
            @endif

            @if (Route::has('admin.gallery.index'))
                <a href="{{ route('admin.gallery.index') }}"
                   class="bg-white rounded-2xl border border-stone-200/80 p-6 hover:border-[#82977B] transition shadow-2xs">
                    <h2 class="font-serif text-lg font-semibold text-[#29483C]">Gallery</h2>
                    <p class="mt-1 text-sm text-stone-600">Upload and curate studio and practice photography.</p>
                </a>
            @endif

            @if (Route::has('admin.blog.index'))
                <a href="{{ route('admin.blog.index') }}"
                   class="bg-white rounded-2xl border border-stone-200/80 p-6 hover:border-[#82977B] transition shadow-2xs">
                    <h2 class="font-serif text-lg font-semibold text-[#29483C]">Wellness Blog</h2>
                    <p class="mt-1 text-sm text-stone-600">Draft and publish articles on yoga and mindful living.</p>
                </a>
            @endif
        </div>
    </div>
</x-admin-layout>
