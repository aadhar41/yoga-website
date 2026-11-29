@php
    $phone = setting('contact.phone', '9717846638');
    $email = setting('contact.business_email', 'deepaajm01@gmail.com');
    $whatsappRaw = setting('contact.whatsapp', '919717846638');
    $whatsappDigits = preg_replace('/\D+/', '', (string) $whatsappRaw);

    $instagram = setting('social.instagram');
    $facebook = setting('social.facebook');
    $youtube = setting('social.youtube');
    $mapUrl = setting('venue.map_url');

    $socials = array_filter([
        'Instagram' => $instagram,
        'Facebook' => $facebook,
        'YouTube' => $youtube,
    ]);
@endphp

<div class="bg-white rounded-2xl border border-stone-200/80 p-6 sm:p-8 shadow-2xs space-y-5">
    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#82977B]">Contact Hub</p>
    <h2 class="font-serif text-2xl font-semibold text-[#29483C]">Yogacharya Deepashree Gaur</h2>
    <p class="text-sm text-stone-600 leading-relaxed">
        Reach out directly for batch timings, online sessions, or studio guidance.
    </p>

    <dl class="space-y-3 text-sm border-t border-stone-100 pt-4">
        @if ($phone)
            <div>
                <dt class="text-xs uppercase tracking-wider text-stone-500">Phone</dt>
                <dd class="font-medium text-stone-900">
                    <a href="tel:{{ preg_replace('/[^+\d]/', '', (string) $phone) }}" class="hover:text-[#29483C] transition">
                        {{ $phone }}
                    </a>
                </dd>
            </div>
        @endif

        @if ($email)
            <div>
                <dt class="text-xs uppercase tracking-wider text-stone-500">Email</dt>
                <dd class="font-medium text-stone-900">
                    <a href="mailto:{{ $email }}" class="hover:text-[#29483C] transition">
                        {{ $email }}
                    </a>
                </dd>
            </div>
        @endif
    </dl>

    <div class="space-y-2.5 pt-2">
        @if ($whatsappDigits !== '')
            <a href="https://wa.me/{{ $whatsappDigits }}?text={{ urlencode('Namaste, I would like to enquire about yoga classes and wellness programmes.') }}"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-flex items-center justify-center w-full px-5 py-3 rounded-full border border-[#29483C] text-[#29483C] text-sm font-medium hover:bg-[#82977B]/15 transition">
                Enquire via WhatsApp
            </a>
        @endif

        @if ($mapUrl)
            <a href="{{ $mapUrl }}"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-flex items-center justify-center w-full px-5 py-2.5 rounded-full bg-[#FAF8F2] border border-stone-200 text-stone-800 text-sm font-medium hover:border-[#82977B] transition">
                View Studio Map
            </a>
        @endif
    </div>

    @if ($socials !== [])
        <div class="border-t border-stone-100 pt-4">
            <p class="text-xs uppercase tracking-wider text-stone-500 mb-2.5">Follow &amp; Connect</p>
            <div class="flex flex-wrap gap-3 text-sm">
                @foreach ($socials as $label => $url)
                    <a href="{{ $url }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="px-3 py-1 rounded-full bg-[#FAF8F2] border border-stone-200 text-[#29483C] hover:border-[#29483C] transition">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
