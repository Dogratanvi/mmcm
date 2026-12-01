@php
    $html = file_get_contents(public_path('mmcm-home.html'));

    if ($html !== false) {
        $html = str_replace(
            'assets/workspace/.kombai/canvas/assets/',
            '/images/mmcm/',
            $html,
        );

        echo $html;
    }
@endphp
