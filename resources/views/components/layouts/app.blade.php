<x-layouts.base>
    <x-slot:scripts>
        @if ($showStatistics)
            <script defer src="https://cloud.umami.is/script.js" data-website-id="ac30e175-0d0d-40bb-b6bb-cb20c56b856a"></script>
        @endif
        @if ($showAds)
            <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3386885268137177" crossorigin="anonymous"></script>
        @endif
    </x-slot:scripts>
    <x-slot:sidebar>
        <x-sidebars.app-sidebar />
    </x-slot:sidebar>
</x-layouts.base>
