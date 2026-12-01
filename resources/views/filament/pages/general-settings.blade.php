
<x-filament-panels::page>

    <div
        x-data="{ activeTab: 'site' }"
        class="space-y-5"
    >

        {{-- Settings Tabs --}}
        <div class="flex flex-wrap gap-2 border-b pb-3">

            @foreach([
                'site' => 'Site',
                'footer' => 'Footer',
                'social' => 'Social Links',
                'seo' => 'SEO',
                'analytics' => 'Google Analytics',
                'gtm' => 'Google Tag Manager',
                'search' => 'Search Console',
                'ads' => 'Google Ads',
                'scripts' => 'Scripts',
                'privacy' => 'Consent & Privacy',
            ] as $key => $label)

                <button
                    type="button"
                    @click="activeTab = '{{ $key }}'"
                    :class="activeTab === '{{ $key }}'
                        ? 'bg-primary-500 text-white'
                        : 'bg-gray-100 dark:bg-gray-800'"
                    class="rounded-lg px-4 py-2 text-sm font-medium"
                >
                    {{ $label }}
                </button>

            @endforeach

        </div>

        {{-- Tab Content --}}
        <x-filament::section>
            <div x-show="activeTab === 'site'">
                <h2 class="text-lg font-semibold">Site Settings</h2>
                <p class="text-sm text-gray-500">
                    Website name, tagline, logo and favicon.
                </p>
            </div>

            <div x-show="activeTab === 'footer'">
                <h2 class="text-lg font-semibold">Footer Settings</h2>
            </div>

            <div x-show="activeTab === 'social'">
                <h2 class="text-lg font-semibold">Social Links</h2>
            </div>

            <div x-show="activeTab === 'seo'">
                <h2 class="text-lg font-semibold">SEO Settings</h2>
            </div>

            <div x-show="activeTab === 'analytics'">
                <h2 class="text-lg font-semibold">Google Analytics</h2>
            </div>

            <div x-show="activeTab === 'gtm'">
                <h2 class="text-lg font-semibold">Google Tag Manager</h2>
            </div>

            <div x-show="activeTab === 'search'">
                <h2 class="text-lg font-semibold">Google Search Console</h2>
            </div>

            <div x-show="activeTab === 'ads'">
                <h2 class="text-lg font-semibold">Google Ads</h2>
            </div>

            <div x-show="activeTab === 'scripts'">
                <h2 class="text-lg font-semibold">Scripts Settings</h2>
            </div>

            <div x-show="activeTab === 'privacy'">
                <h2 class="text-lg font-semibold">Consent & Privacy</h2>
            </div>
        </x-filament::section>

    </div>

</x-filament-panels::page>
