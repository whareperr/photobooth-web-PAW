<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Dawning+of+a+New+Day&display=swap" rel="stylesheet">
@php
    $frames = [
        [
            'name' => 'Chocolate',
            'number' => 'No. 01',
            'color' => '#563319',
            'note' => '#ffefd7',
            'ink' => '#9bbbc5',
            'desc' => ['Warm, familiar, and a little nostalgic.', 'Like a letter from an old friend.'],
        ],
        [
            'name' => 'Cream',
            'number' => 'No. 02',
            'color' => '#ffefd7',
            'note' => '#563319',
            'ink' => '#9bbbc5',
            'desc' => ['Soft paper tones for the quiet moments.', 'Simple, timeless, entirely yours.'],
        ],
        [
            'name' => 'Powder Blue',
            'number' => 'No. 03',
            'color' => '#9bbbc5',
            'note' => '#563319',
            'ink' => '#563319',
            'desc' => ['A little blue for your brightest days.', 'Fresh air, good company, happy memories.'],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Postal Club</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dawning+of+a+New+Day&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="lp-body">
    <main class="lp lp-shell">
        <div class="lp-paper" style="background-image: url('{{ asset('images/landing/paper-texture.jpg') }}')"
            aria-hidden="true"></div>

        <header class="lp-nav">
            <a class="lp-logo" href="#booth" aria-label="Postal Club home">
                <img class="lp-logo-stamp" src="{{ asset('images/postal/stamp.png') }}" alt="Postal Club">
                <span class="lp-logo-word">Postal Club</span>
            </a>

            <nav class="lp-menu" aria-label="Primary navigation">
                <a href="#booth">The Booth</a>

                @auth
                    <details class="lp-account">
                        <summary>
                            My Account <span class="lp-account-arrow">⌄</span>
                        </summary>

                        <div class="lp-account-dropdown">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit">Log out</button>
                            </form>
                        </div>
                    </details>
                @else
                    <a href="{{ route('login') }}" class="lp-nav-login">Log in</a>
                @endauth
            </nav>

        </header>

        <section class="lp-hero" id="booth">
            <p class="lp-eyebrow">THE INTERNET’S LITTLE CORNER OF NOSTALGIA</p>
            <h1>Some days deserve<br>a little keepsake.</h1>
            <p class="lp-script lp-hero-script">Make a memory. Send a little love.</p>
            <p class="lp-hero-copy">
                A few poses, your favourite frame, and a note from the heart.<br>
                Turn an ordinary day into something worth keeping.
            </p>
            <a class="lp-button" href="{{ route('frames.index') }}">
                Take a photo
            </a>
            <p class="lp-fine">Sign in to step inside the booth. It’s free.</p>

            <div class="lp-hero-strip lp-hero-strip--left" aria-hidden="true">
                <img
                    class="lp-hero-photostrip"
                    src="{{ asset('images/landing/photostrip-blue.png') }}"
                    alt=""
                >
                <p class="lp-script">No postage needed.</p>
            </div>

            <div class="lp-hero-strip lp-hero-strip--right" aria-hidden="true">
                <img
                    class="lp-hero-photostrip"
                    src="{{ asset('images/landing/photostrip-brown.png') }}"
                    alt=""
                >
                <img class="lp-postmark" src="{{ asset('images/landing/postmark.png') }}" alt="">
                <p class="lp-script">Just bring yourself.</p>
            </div>
        </section>

        <section class="lp-collection" id="frames">
            <div class="lp-heading">
                <div>
                    <p class="lp-eyebrow">01 / THE FRAME COLLECTION</p>
                    <h2>Pick your frame.</h2>
                </div>
                <p>
                    Three original frames, each with its own little charm.<br>
                    The same lovely moment, dressed a different way.
                </p>
            </div>
            <div class="lp-frame-grid">
                @foreach ($frames as $frame)
                    <article class="lp-frame-card">
                        <div class="lp-frame-preview">
                            <x-landing.strip :frame="$frame" class="lp-strip--compact" />
                        </div>
                        <div class="lp-frame-title">
                            <h3>{{ $frame['name'] }}</h3>
                            <span>{{ $frame['number'] }}</span>
                        </div>
                        <p>{{ $frame['desc'][0] }}<br>{{ $frame['desc'][1] }}</p>
                    </article>
                @endforeach
            </div>
            <p class="lp-script lp-collection-note">Your photos go here. Your memories stay with you.</p>
        </section>

        <section class="lp-about" id="about">
            <div class="lp-postcard-wrap">

                <div class="lp-postcard">
                    <img class="lp-postcard-image" src="{{ asset('images/postal/postcard-preview-chocolate.png') }}"
                        alt="Postal Club postcard">
                </div>

                <p class="lp-script lp-postcard-caption">
                    For you, from this very moment.
                </p>

            </div>

            <div class="lp-about-copy">
                <p class="lp-eyebrow">02 / A NOTE FROM THE CLUB</p>
                <h2>Not just a photo.<br>A little piece of today.</h2>
                <p>
                    Postal Club is a small online photo booth for the people and moments you want to
                    remember. No occasion necessary.
                </p>
                <ol>
                    <li>
                        <span>01</span>
                        <div>
                            <strong>Step into the booth</strong>
                            <p>Sign in, get comfortable, and strike a pose.</p>
                        </div>
                    </li>
                    <li>
                        <span>02</span>
                        <div>
                            <strong>Make it feel like you</strong>
                            <p>Pick a frame and leave a little handwritten note.</p>
                        </div>
                    </li>
                    <li>
                        <span>03</span>
                        <div>
                            <strong>Keep a little memory</strong>
                            <p>Save your photo strip or share it with someone special.</p>
                        </div>
                    </li>
                </ol>
            </div>
        </section>

        <footer class="lp-footer">
            <p>© 2026 Postal Club</p>
            <p class="lp-script">A little piece of today, kept with love.</p>
            <p>NO POSTAGE NEEDED.</p>
        </footer>
    </main>
</body>

</html>