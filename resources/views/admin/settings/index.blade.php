<x-admin-layout title="Website Settings">
    <x-slot:breadcrumbs>
        <span>/</span>
        <span class="text-stone-800 font-medium">Website Settings &amp; Contact Hub</span>
    </x-slot:breadcrumbs>

    <div class="max-w-4xl space-y-6">
        <div>
            <h1 class="font-serif text-2xl text-[#29483C] font-semibold">Website Settings &amp; Contact Hub</h1>
            <p class="text-sm text-stone-600">Manage studio contact channels, social links, and venue map embed/URL.</p>
        </div>

        <form method="POST" action="{{ route('admin.settings.update') }}" class="bg-white rounded-xl border border-stone-200 p-6 sm:p-8 space-y-8">
            @csrf
            @method('PUT')

            {{-- Contact Channels --}}
            <div class="space-y-4">
                <h2 class="font-serif text-lg font-semibold text-[#29483C] border-b border-stone-100 pb-2">
                    Contact Channels
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="contact_phone" class="block text-sm font-medium text-stone-700 mb-1">Phone</label>
                        <input id="contact_phone"
                               type="text"
                               name="settings[contact][phone]"
                               value="{{ old('settings.contact.phone', $settings->get('contact.phone')?->value) }}"
                               class="w-full rounded-lg border-stone-300 text-sm">
                    </div>

                    <div>
                        <label for="contact_email" class="block text-sm font-medium text-stone-700 mb-1">Business Email</label>
                        <input id="contact_email"
                               type="email"
                               name="settings[contact][business_email]"
                               value="{{ old('settings.contact.business_email', $settings->get('contact.business_email')?->value) }}"
                               class="w-full rounded-lg border-stone-300 text-sm">
                    </div>

                    <div>
                        <label for="contact_whatsapp" class="block text-sm font-medium text-stone-700 mb-1">WhatsApp Number</label>
                        <input id="contact_whatsapp"
                               type="text"
                               name="settings[contact][whatsapp]"
                               value="{{ old('settings.contact.whatsapp', $settings->get('contact.whatsapp')?->value) }}"
                               placeholder="919717846638"
                               class="w-full rounded-lg border-stone-300 text-sm">
                    </div>
                </div>
            </div>

            {{-- Social Links --}}
            <div class="space-y-4">
                <h2 class="font-serif text-lg font-semibold text-[#29483C] border-b border-stone-100 pb-2">
                    Social Profiles
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="social_instagram" class="block text-sm font-medium text-stone-700 mb-1">Instagram URL</label>
                        <input id="social_instagram"
                               type="url"
                               name="settings[social][instagram]"
                               value="{{ old('settings.social.instagram', $settings->get('social.instagram')?->value) }}"
                               class="w-full rounded-lg border-stone-300 text-sm">
                    </div>

                    <div>
                        <label for="social_facebook" class="block text-sm font-medium text-stone-700 mb-1">Facebook URL</label>
                        <input id="social_facebook"
                               type="url"
                               name="settings[social][facebook]"
                               value="{{ old('settings.social.facebook', $settings->get('social.facebook')?->value) }}"
                               class="w-full rounded-lg border-stone-300 text-sm">
                    </div>

                    <div>
                        <label for="social_youtube" class="block text-sm font-medium text-stone-700 mb-1">YouTube URL</label>
                        <input id="social_youtube"
                               type="url"
                               name="settings[social][youtube]"
                               value="{{ old('settings.social.youtube', $settings->get('social.youtube')?->value) }}"
                               class="w-full rounded-lg border-stone-300 text-sm">
                    </div>
                </div>
            </div>

            {{-- Venue Map --}}
            <div class="space-y-4">
                <h2 class="font-serif text-lg font-semibold text-[#29483C] border-b border-stone-100 pb-2">
                    Venue &amp; Location
                </h2>
                <div>
                    <label for="venue_map_url" class="block text-sm font-medium text-stone-700 mb-1">Google Maps URL</label>
                    <input id="venue_map_url"
                           type="url"
                           name="settings[venue][map_url]"
                           value="{{ old('settings.venue.map_url', $settings->get('venue.map_url')?->value) }}"
                           class="w-full rounded-lg border-stone-300 text-sm">
                </div>
            </div>

            <div class="pt-2">
                <button type="submit"
                        class="px-6 py-2.5 rounded-lg bg-[#29483C] text-white text-sm font-medium hover:bg-[#1f372e]">
                    Save Settings
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
