<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <x-partials.head />

</head>

<body class="body-wrapper dark body-creative-agency font-heading-sequelsans-romanbody">

    <x-partials.body-components />

    <div id="smooth-wrapper">
        <div id="smooth-content">
            <div>
                <div class="body-bg">
                    <div class="container large">
                        <img src="assets/imgs/shape/shape-9.webp" alt="image">
                        <img src="assets/imgs/shape/shape-9.webp" alt="image">
                    </div>
                </div>
                <main>
                    {{ $slot }}
                </main>
            </div>
        </div>
    </div>

    <x-partials.scripts />

</body>

</html>
