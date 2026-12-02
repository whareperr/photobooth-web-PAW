{{--
    resources/views/frames.blade.php
    Postal Club : frame selection

    Needs (all optional, the page degrades gracefully):
      public/fonts/Aquifer.woff2          your Aquifer font file (falls back to a local install, then Georgia)
      public/images/frames/chocolate.png  the three frame images (paths are set in the $frames array below)
      public/images/frames/cream.png
      public/images/frames/powder-blue.png

    Posts one field: frame = chocolate | cream | powder-blue
--}}
@php
    $frames = [
        [
            'id'       => 'chocolate',
            'name'     => 'Chocolate',
            'img'      => 'images/frames/chocolate.png',
            'bg'       => '#563319', 'win' => '#CFE2E8', 'script' => '#EBD3B3', 'xo' => '#9BBBC5',
            'tilt'     => '-3.5deg', 'drop' => '40px', 'tape' => 'stripe', 'tape_rot' => '-4deg', 'stamp_rot' => '-12deg',
            'blurb'    => 'cosy, bold and a little dramatic. love that.',
        ],
        [
            'id'       => 'cream',
            'name'     => 'Cream',
            'img'      => 'images/frames/cream.png',
            'bg'       => '#FFEFD7', 'win' => '#CFE2E8', 'script' => '#563319', 'xo' => '#456C79',
            'tilt'     => '2.2deg', 'drop' => '0px', 'tape' => 'dots', 'tape_rot' => '3deg', 'stamp_rot' => '9deg',
            'blurb'    => 'soft, sunny and slightly dreamy. golden hour.',
        ],
        [
            'id'       => 'powder-blue',
            'name'     => 'Powder blue',
            'img'      => 'images/frames/powder-blue.png',
            'bg'       => '#9BBBC5', 'win' => '#CFE2E8', 'script' => '#FFF7EB', 'xo' => '#563319',
            'tilt'     => '-1.6deg', 'drop' => '64px', 'tape' => 'plain', 'tape_rot' => '-2deg', 'stamp_rot' => '-5deg',
            'blurb'    => 'cool, calm and clean. main character energy.',
        ],
    ];

    // Preselect: old input after a validation error, a $selectedFrame from the controller, or the first frame.
    $selected = old('frame', $selectedFrame ?? $frames[0]['id']);
    if (! in_array($selected, array_column($frames, 'id'), true)) {
        $selected = $frames[0]['id'];
    }

    $nextUrl = url('/booth');   // where the form posts: change to your route
    $backUrl = url('/');
    $today   = now()->format('d/m/Y');

    $vars = fn ($f) => "--bg:{$f['bg']};--win:{$f['win']};--script:{$f['script']};--xo:{$f['xo']}";
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#F0DAB8">
    <title>Choose your frame - Postal Club</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dawning+of+a+New+Day&display=swap" rel="stylesheet">

    <style>
        @font-face {
            font-family: "Aquifer";
            src: local("Aquifer"),
                 url("{{ asset('fonts/Aquifer.woff2') }}") format("woff2");
            font-display: swap;
        }

        :root {
            /* palette from the design system */
            --ink: #563319;
            --paper: #FFEFD7;
            --powder: #9BBBC5;
            --blue-ink: #456C79;
            --rose: #DB7476;
            --surface: #FFF7EB;
            /* derived */
            --board: #F0DAB8;
            --powder-soft: #CFE2E8;
            --sand: #EFD8B3;
            --sand-deep: #D3B58A;
            --line: rgba(86, 51, 25, .3);

            /* spacing scale: 4 8 12 16 24 32 48 64 */
            --s1: 4px; --s2: 8px; --s3: 12px; --s4: 16px; --s5: 24px; --s6: 32px; --s7: 48px; --s8: 64px;

            --r-btn: 20px;

            --serif: "Aquifer", Georgia, "Times New Roman", serif;
            --hand: "Dawning of a New Day", "Segoe Script", "Bradley Hand", cursive;

            /* width / height of the frame images. Change if yours differ. */
            --strip-ratio: 3.9;
            --w: clamp(96px, 22vw, 168px);
            --m: clamp(20px, 8.33vw, 120px);
        }

        *, *::before, *::after { box-sizing: border-box; }

        html { -webkit-text-size-adjust: 100%; }

        body {
            margin: 0;
            background: var(--board);
            color: var(--ink);
            font-family: var(--serif);
            font-size: 18px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        /* paper grain over the whole board */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            opacity: .38;
            mix-blend-mode: multiply;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='220'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='2' stitchTiles='stitch'/%3E%3CfeColorMatrix values='0 0 0 0 .34 0 0 0 0 .2 0 0 0 0 .1 0 0 0 .55 0'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
        }

        .sr {
            position: absolute;
            width: 1px; height: 1px;
            overflow: hidden;
            clip: rect(0 0 0 0);
            clip-path: inset(50%);
            white-space: nowrap;
        }

        .shell {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            min-height: 100dvh;
            overflow-x: clip;
        }

        .page {
            position: relative;
            z-index: 1;
            max-width: 1440px;
            margin: 0 auto;
            padding: var(--s5) var(--m) 96px;
        }

        /* a big faint postmark in the corner, like the board has been used */
        .deco-pm {
            position: absolute;
            z-index: 0;
            top: -56px;
            right: -48px;
            width: clamp(190px, 24vw, 330px);
            color: var(--rose);
            opacity: .2;
            transform: rotate(14deg);
            filter: url(#inky);
            pointer-events: none;
        }

        /* ---------- header ---------- */
        .top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: var(--s4);
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: var(--s3);
            color: inherit;
            text-decoration: none;
        }
        .brand svg {
            width: 40px; height: 48px;
            display: block;
            transition: transform .35s cubic-bezier(.2, .9, .25, 1.4);
        }
        .brand:hover svg { transform: rotate(-7deg) scale(1.06); }
        .brand-word { font-family: var(--hand); font-size: 34px; line-height: 1; white-space: nowrap; }
        .top-note {
            display: none;
            font-family: var(--hand);
            font-size: 26px;
            color: var(--blue-ink);
            transform: rotate(-3deg);
            margin-right: var(--s4);
        }

        /* ---------- stage layout ---------- */
        .stage {
            margin-top: var(--s6);
            display: flex;
            flex-direction: column;
            gap: var(--s6);
        }

        .intro h1 {
            margin: 0;
            font-weight: 400;
            font-size: clamp(48px, 13vw, 88px);
            line-height: .98;
            letter-spacing: .015em;
        }
        .intro h1 > span { display: block; }
        .intro .l2 { display: flex; align-items: baseline; flex-wrap: wrap; column-gap: var(--s5); }
        .scrawl {
            display: inline-block;
            font-family: var(--hand);
            font-size: clamp(22px, 2.4vw, 32px);
            letter-spacing: 0;
            line-height: 1.1;
            color: var(--blue-ink);
            transform: rotate(-5deg) translateY(-6px);
            text-decoration: underline wavy var(--rose) 1.5px;
            text-underline-offset: 7px;
        }
        .lede { margin: var(--s4) 0 0; max-width: 38ch; text-wrap: balance; }

        /* ---------- the desk: three strips ---------- */
        .desk { position: relative; min-width: 0; margin: 0; padding: 0; border: 0; }

        .strips {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            gap: clamp(14px, 3vw, 48px);
            padding: var(--s5) 0 var(--s2);
        }

        .pick {
            position: relative;
            display: block;
            width: var(--w);
            margin-top: var(--drop);
            cursor: pointer;
            -webkit-tap-highlight-color: transparent;
        }

        .board {
            position: relative;
            display: block;
            transform: rotate(var(--tilt));
            transform-origin: 50% 10%;
            transition: transform .5s cubic-bezier(.2, .9, .25, 1.25);
            animation: deal .85s cubic-bezier(.2, .8, .2, 1) backwards;
            animation-delay: calc(var(--i) * 110ms + 120ms);
        }
        @keyframes deal {
            from { opacity: 0; transform: translateY(-80px) rotate(calc(var(--tilt) - 9deg)); }
        }

        .strip {
            position: relative;
            display: block;
            filter: drop-shadow(0 9px 10px rgba(86, 51, 25, .2)) drop-shadow(0 2px 2px rgba(86, 51, 25, .22));
            transition: filter .4s;
        }

        /* the strip itself: your image on top, a CSS stand-in underneath */
        .strip-art {
            --sw: var(--w);
            position: relative;
            display: block;
            width: 100%;
            aspect-ratio: 1 / var(--strip-ratio);
            overflow: hidden;
            border-radius: 3px;
            background: var(--bg);
            font-size: calc(var(--sw) / 100); /* 1em = 1% of the strip width, so the stand-in scales with it */
        }
        .strip-art img {
            position: absolute;
            inset: 0;
            display: block;
            width: 100%; height: 100%;
            object-fit: cover;
            user-select: none;
            -webkit-user-drag: none;
        }
        .strip-art.has-img .sa { display: none; }
        .sa {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            gap: 3.4em;
            padding: 11em 10em 4em;
        }
        .sa-top { font-family: var(--hand); font-size: 11.5em; line-height: 1; text-align: center; color: var(--script); }
        .sa-win { flex: 1; background: var(--win); box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .4); }
        .sa-date { font-family: var(--hand); font-size: 7em; line-height: 1; text-align: center; color: var(--script); opacity: .8; }
        .sa-xo { position: absolute; left: 5%; top: 57%; font-family: var(--hand); font-size: 30em; line-height: 1; color: var(--xo); transform: rotate(-9deg); }

        /* washi tape */
        .tape {
            position: absolute;
            z-index: 2;
            top: -12px;
            left: 21%;
            width: 58%;
            height: 26px;
            transform: rotate(var(--tape-rot));
            clip-path: polygon(0 0, 100% 0, 97% 25%, 100% 50%, 97% 75%, 100% 100%, 0 100%, 3% 75%, 0 50%, 3% 25%);
            transition: transform .5s cubic-bezier(.2, .9, .25, 1.4);
        }
        .tape-stripe { background: repeating-linear-gradient(90deg, rgba(219, 116, 118, .74) 0 7px, rgba(255, 247, 235, .62) 7px 14px); }
        .tape-dots   { background: radial-gradient(circle at 50% 50%, rgba(69, 108, 121, .6) 2px, transparent 2.7px) 0 0 / 11px 11px, rgba(155, 187, 197, .78); }
        .tape-plain  { background: linear-gradient(180deg, rgba(219, 116, 118, .66), rgba(219, 116, 118, .5)); }

        /* the dashed "perforation" ring that appears around the picked strip */
        .ring {
            position: absolute;
            inset: -12px;
            border: 1.5px dashed var(--rose);
            border-radius: 8px;
            opacity: 0;
            transform: scale(.93);
            pointer-events: none;
            transition: opacity .25s, transform .4s cubic-bezier(.2, .9, .25, 1.4);
        }

        .tag { position: relative; display: flex; justify-content: center; margin: var(--s4) 0 36px; }
        .tag-pill {
            display: inline-flex;
            align-items: center;
            gap: var(--s2);
            padding: 5px 12px;
            border: 1px solid var(--line);
            border-radius: 999px;
            background: var(--surface);
            font-size: 14px;
            line-height: 1.25;
            white-space: nowrap;
            transition: background-color .2s, color .2s, border-color .2s, transform .35s cubic-bezier(.2, 1.4, .4, 1);
        }
        .tag-dot { width: 11px; height: 11px; flex: none; border-radius: 50%; background: var(--bg); box-shadow: inset 0 0 0 1px var(--line); }
        .yes {
            position: absolute;
            top: calc(100% + 2px);
            left: 50%;
            font-family: var(--hand);
            font-size: 22px;
            line-height: 1;
            color: var(--rose);
            white-space: nowrap;
            opacity: 0;
            transform: translateX(-50%) rotate(-6deg) scale(.5);
            transition: opacity .2s, transform .45s cubic-bezier(.2, 1.7, .4, 1);
        }

        /* hover (only on devices that can hover) */
        @media (hover: hover) {
            .desk .pick:hover .board { transform: translateY(-12px) rotate(calc(var(--tilt) * .3)); }
            .desk .pick:hover .strip { filter: drop-shadow(0 20px 16px rgba(86, 51, 25, .22)) drop-shadow(0 3px 3px rgba(86, 51, 25, .22)); }
            .desk .pick:hover .ring { opacity: .5; transform: scale(.97); }
            .desk .pick:hover .tag-pill { background: var(--sand); }
            .desk .pick:hover .tape { transform: rotate(calc(var(--tape-rot) * -1.6)); }
        }

        /* chosen */
        .desk input:checked + .pick .board { transform: translateY(-20px) rotate(0deg) scale(1.045); }
        .desk input:checked + .pick .strip { filter: drop-shadow(0 26px 18px rgba(86, 51, 25, .26)) drop-shadow(0 3px 3px rgba(86, 51, 25, .24)); }
        .desk input:checked + .pick .ring { opacity: 1; transform: scale(1); }
        .desk input:checked + .pick .tag-pill { background: var(--ink); color: var(--paper); border-color: var(--ink); transform: rotate(-3deg); }
        .desk input:checked + .pick .tag-dot { box-shadow: inset 0 0 0 1.5px var(--paper); }
        .desk input:checked + .pick .yes { opacity: 1; transform: translateX(-50%) rotate(-6deg) scale(1); }
        @media (hover: hover) {
            .desk input:checked + .pick:hover .board { transform: translateY(-26px) rotate(0deg) scale(1.06); }
            .desk input:checked + .pick:hover .tag-pill { background: var(--ink); }
        }
        /* pressed */
        .desk .strips input + .pick:active .board { transform: translateY(-8px) rotate(0deg) scale(.985); transition-duration: .12s; }

        .desk input:focus-visible + .pick .board {
            outline: 3px solid var(--blue-ink);
            outline-offset: 16px;
            border-radius: 6px;
        }

        /* little extras on the desk */
        .loose { display: none; }

        /* ---------- postcard preview ---------- */
        .postcard-wrap { margin-top: var(--s2); }
        .postcard {
            position: relative;
            width: 100%;
            max-width: 560px;
            aspect-ratio: 3 / 2;
            container-type: inline-size;
            overflow: hidden;
            border-radius: 4px;
            background-color: #FFF4E2;
            background-image:
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='260' height='260'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.7' numOctaves='3' stitchTiles='stitch'/%3E%3CfeColorMatrix values='0 0 0 0 .5 0 0 0 0 .33 0 0 0 0 .15 0 0 0 .5 0'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E"),
                linear-gradient(160deg, #FFF8EC, #FBEBD0);
            box-shadow: 0 1px 0 rgba(255, 255, 255, .7) inset, 0 22px 30px -16px rgba(86, 51, 25, .5), 0 3px 6px rgba(86, 51, 25, .16);
            transform: rotate(1.2deg);
        }
        .air {
            position: absolute;
            inset: 0;
            z-index: 3;
            padding: 2cqw;
            background: repeating-linear-gradient(-45deg, var(--rose) 0 11px, var(--surface) 11px 22px, var(--blue-ink) 22px 33px, var(--surface) 33px 44px);
            -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
            -webkit-mask-composite: xor;
            mask: linear-gradient(#000 0 0) content-box exclude, linear-gradient(#000 0 0);
            opacity: .92;
            pointer-events: none;
        }

        .mini {
            position: absolute;
            z-index: 1;
            left: 21%;
            top: 50%;
            height: 74.67cqw; /* 112% of the card height (3:2) */
            width: calc(74.67cqw / var(--strip-ratio));
            transform: translate(-50%, -50%) rotate(-8deg);
            filter: drop-shadow(0 6px 7px rgba(86, 51, 25, .3));
            animation: drift .5s cubic-bezier(.2, .9, .25, 1.2) both;
        }
        .mini .strip-art { --sw: calc(74.67cqw / var(--strip-ratio)); width: 100%; height: 100%; aspect-ratio: auto; }
        @keyframes drift { from { opacity: 0; transform: translate(-50%, -44%) rotate(-15deg); } }

        .pc-right { position: absolute; z-index: 2; inset: 0 0 0 42%; }
        .pc-right::before {
            content: "";
            position: absolute;
            left: 0; top: 36%; bottom: 9%;
            border-left: 1px solid var(--line);
        }
        .pc-title { position: absolute; top: 7cqw; left: 6cqw; margin: 0; font-weight: 400; font-size: 4.6cqw; letter-spacing: .06em; line-height: 1; }
        .pc-stamp { position: absolute; top: 6.5cqw; right: 6cqw; width: 11.5cqw; height: auto; display: block; filter: drop-shadow(0 1px 1px rgba(86, 51, 25, .25)); }
        .pc-note {
            position: absolute;
            left: 6cqw; right: 6cqw; bottom: 9cqw;
            height: 25.6cqw;
            background: repeating-linear-gradient(to bottom, transparent 0 calc(6.4cqw - 1px), var(--line) calc(6.4cqw - 1px) 6.4cqw);
            font-family: var(--hand);
            font-size: 4.5cqw;
            line-height: 6.4cqw;
            color: var(--blue-ink);
        }
        .pc-note .to { display: block; color: var(--ink); }
        .pc-date { position: absolute; right: 6cqw; bottom: 3.2cqw; font-family: var(--hand); font-size: 3.6cqw; line-height: 1; opacity: .65; }

        .slam {
            position: absolute;
            z-index: 4;
            top: 8cqw;
            right: 12.5cqw;
            width: 22cqw;
            color: var(--rose);
            mix-blend-mode: multiply;
            transform: rotate(var(--r));
            animation: slam .55s cubic-bezier(.2, .8, .3, 1) both;
        }
        .pm { display: block; width: 100%; height: auto; filter: url(#inky); }
        .pm-name { font-family: var(--hand); fill: currentColor; }
        @keyframes slam {
            0%   { opacity: 0; transform: scale(1.8) rotate(calc(var(--r) - 16deg)); }
            55%  { opacity: 1; transform: scale(.93) rotate(var(--r)); }
            78%  { transform: scale(1.03) rotate(var(--r)); }
            100% { opacity: .92; transform: scale(1) rotate(var(--r)); }
        }

        /* postcard variants: only the picked one is shown, and re-appears (re-animates) on change */
        .stage [data-for] { display: none; }
        @foreach ($frames as $f)
        .stage:has(#frame-{{ $f['id'] }}:checked) [data-for="{{ $f['id'] }}"] { display: block; }
        @endforeach
        .note { animation: write .4s ease-out both; }
        @keyframes write { from { opacity: 0; transform: translateY(5px); } }

        /* status chip (same pattern as the capture status chips in the design system) */
        .status { margin: var(--s5) 0 0; min-height: 34px; }
        .chip {
            display: inline-flex;
            align-items: center;
            gap: var(--s2);
            padding: 5px 16px;
            border-radius: 999px;
            background: var(--powder-soft);
            font-size: 15px;
            line-height: 1.4;
            animation: write .4s ease-out both;
        }
        .chip i { width: 8px; height: 8px; border-radius: 50%; background: var(--blue-ink); }

        /* ---------- buttons ---------- */
        .actions {
            position: sticky;
            bottom: max(16px, env(safe-area-inset-bottom));
            z-index: 5;
            display: flex;
            gap: var(--s3);
            margin-top: var(--s2);
        }
        .actions::before {
            content: "";
            position: absolute;
            z-index: -1;
            inset: -20px -20px -16px;
            background: linear-gradient(to top, var(--board) 55%, rgba(240, 218, 184, 0));
            pointer-events: none;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 56px;
            padding: 0 28px;
            border: 1px solid transparent;
            border-radius: var(--r-btn);
            font: inherit;
            font-size: 18px;
            line-height: 1;
            text-decoration: none;
            cursor: pointer;
            transition: background-color .18s, color .18s, border-color .18s, transform .12s, box-shadow .18s;
        }
        .btn:focus-visible { outline: none; box-shadow: 0 0 0 3px var(--board), 0 0 0 5px var(--blue-ink); }
        .btn-primary { flex: 1; background: var(--powder); border-color: rgba(69, 108, 121, .4); color: var(--ink); }
        .btn-primary:hover { background: var(--blue-ink); border-color: var(--blue-ink); color: var(--paper); }
        .btn-primary:active { background: var(--ink); border-color: var(--ink); color: var(--paper); transform: translateY(1px); }
        .btn-primary[aria-busy="true"] { pointer-events: none; background: var(--ink); border-color: var(--ink); color: var(--paper); }
        .btn-secondary { background: var(--surface); border-color: var(--line); color: var(--ink); }
        .btn-secondary:hover { background: var(--sand); }
        .btn-secondary:active { background: var(--sand-deep); transform: translateY(1px); }

        @media (max-width: 480px) {
            .tag-dot { display: none; }
        }

        /* ---------- wider screens: strips left, the note on the right ---------- */
        @media (min-width: 700px) {
            .top-note { display: block; font-size: 30px; }
            .tag-pill { font-size: 17px; padding: 6px 14px; }
            .yes { font-size: 28px; }
            .tag { margin-bottom: 40px; }
        }

        @media (min-width: 1100px) {
            :root { --w: clamp(120px, 11vw, 156px); }
            .page { padding-top: var(--s6); padding-bottom: var(--s8); }
            .stage {
                display: grid;
                grid-template-columns: repeat(12, minmax(0, 1fr));
                grid-template-rows: auto auto 1fr;
                column-gap: 24px;
                row-gap: 0;
                align-items: start;
                margin-top: var(--s5);
            }
            .desk          { grid-column: 1 / 8;  grid-row: 1 / span 3; }
            .intro         { grid-column: 8 / 13; grid-row: 1; padding-top: var(--s4); }
            .postcard-wrap { grid-column: 8 / 13; grid-row: 2; margin-top: var(--s5); }
            .actions       { grid-column: 8 / 13; grid-row: 3; position: static; margin-top: var(--s4); max-width: 560px; }
            .actions::before { display: none; }
            .intro h1 { font-size: clamp(60px, 5.4vw, 80px); }
            .strips { padding-top: var(--s5); }
            .status { margin-top: var(--s4); }
        }

        @media (min-width: 1320px) {
            .loose {
                position: absolute;
                left: -76px;
                top: 46%;
                display: flex;
                align-items: flex-end;
                gap: var(--s2);
                pointer-events: none;
            }
            .loose svg { width: 54px; height: auto; transform: rotate(-12deg); filter: drop-shadow(0 4px 5px rgba(86, 51, 25, .28)); }
            .loose span { font-family: var(--hand); font-size: 28px; color: var(--blue-ink); transform: rotate(-7deg); }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>

{{-- shared SVG bits: brand stamp, postmark ring, inky texture --}}
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <defs>
        <mask id="perf" maskUnits="userSpaceOnUse" x="0" y="0" width="100" height="120">
            <rect width="100" height="120" fill="#fff"/>
            @for ($i = 0; $i < 10; $i++)
                <circle cx="{{ 5 + $i * 10 }}" cy="0" r="3.6" fill="#000"/>
                <circle cx="{{ 5 + $i * 10 }}" cy="120" r="3.6" fill="#000"/>
            @endfor
            @for ($i = 0; $i < 12; $i++)
                <circle cx="0" cy="{{ 5 + $i * 10 }}" r="3.6" fill="#000"/>
                <circle cx="100" cy="{{ 5 + $i * 10 }}" r="3.6" fill="#000"/>
            @endfor
        </mask>

        <style>
            .st-t { font-family: "Dawning of a New Day", cursive; font-size: 17px; fill: #563319; stroke: #563319; stroke-width: .5px; }
            .rt   { font-family: "Aquifer", Georgia, serif; font-size: 9px; letter-spacing: 1.45px; }
        </style>

        <symbol id="stamp" viewBox="0 0 100 120">
            <g mask="url(#perf)"><rect width="100" height="120" fill="#563319"/></g>
            <rect x="11" y="11" width="78" height="98" fill="#FFEFD7"/>
            <rect x="19" y="46" width="62" height="42" rx="7" fill="#9BBBC5"/>
            <rect x="30" y="39" width="17" height="10" rx="3" fill="#9BBBC5"/>
            <circle cx="71" cy="55" r="4.5" fill="#563319"/>
            <text class="st-t" x="50" y="68" text-anchor="middle">Postal</text>
            <text class="st-t" x="50" y="85" text-anchor="middle">Club</text>
        </symbol>

        <symbol id="stamp-heart" viewBox="0 0 100 120">
            <g mask="url(#perf)"><rect width="100" height="120" fill="#DB7476"/></g>
            <rect x="11" y="11" width="78" height="98" fill="#FFF7EB"/>
            <path d="M50 88 C20 66 22 36 40 36 C46 36 50 40 50 45 C50 40 54 36 60 36 C78 36 80 66 50 88 Z" fill="#DB7476"/>
        </symbol>

        <path id="pm-path" d="M12,60 a48,48 0 1,1 96,0 a48,48 0 1,1 -96,0"/>
        <symbol id="pm-ring" viewBox="0 0 120 120">
            <g fill="none" stroke="currentColor">
                <circle cx="60" cy="60" r="57.5" stroke-width="2.4"/>
                <circle cx="60" cy="60" r="42" stroke-width="1.4"/>
            </g>
            <text class="rt" fill="currentColor"><textPath href="#pm-path">POSTAL CLUB PHOTOBOOTH • SENT WITH LOVE • </textPath></text>
        </symbol>

        {{-- rough, slightly broken ink edge for the postmarks --}}
        <filter id="inky" x="-10%" y="-10%" width="120%" height="120%">
            <feTurbulence type="fractalNoise" baseFrequency="0.9" numOctaves="2" seed="7" result="grain"/>
            <feColorMatrix in="grain" type="matrix" values="0 0 0 0 0  0 0 0 0 0  0 0 0 0 0  0 0 0 -4.5 3.5" result="holes"/>
            <feComposite in="SourceGraphic" in2="holes" operator="in" result="speckled"/>
            <feTurbulence type="turbulence" baseFrequency="0.04" numOctaves="2" seed="3" result="warp"/>
            <feDisplacementMap in="speckled" in2="warp" scale="3" xChannelSelector="R" yChannelSelector="G"/>
        </filter>
    </defs>
</svg>

<div class="shell">

    <svg class="deco-pm" viewBox="0 0 120 120" aria-hidden="true">
        <use href="#pm-ring"/>
        <text x="60" y="66" text-anchor="middle" class="pm-name" font-size="15">Postal Club</text>
    </svg>

    <div class="page">

        <header class="top">
            <a class="brand" href="{{ $backUrl }}" aria-label="Postal Club home">
                <svg viewBox="0 0 100 120" aria-hidden="true"><use href="#stamp"/></svg>
                <span class="brand-word">Postal Club</span>
            </a>
            <span class="top-note" aria-hidden="true">photobooth</span>
        </header>

        <form class="stage" id="frame-form" method="POST" action="{{ $nextUrl }}">
            @csrf

            <div class="intro">
                <h1 id="pick-title">
                    <span>Pick your</span>
                    <span class="l2">frame.<span class="scrawl" aria-hidden="true">no wrong answers</span></span>
                </h1>
                <p class="lede">Choose the frame your photos will sit in.</p>
            </div>

            {{-- the three strips --}}
            <fieldset class="desk">
                <legend class="sr">Choose one frame</legend>

                <div class="strips">
                    @foreach ($frames as $f)
                        <input class="sr" type="radio" name="frame"
                               id="frame-{{ $f['id'] }}" value="{{ $f['id'] }}"
                               data-name="{{ $f['name'] }}"
                               @checked($selected === $f['id'])>
                        <label class="pick" for="frame-{{ $f['id'] }}"
                               style="--i:{{ $loop->index }};--tilt:{{ $f['tilt'] }};--drop:{{ $f['drop'] }};--tape-rot:{{ $f['tape_rot'] }};{{ $vars($f) }}">
                            <span class="board">
                                <span class="ring" aria-hidden="true"></span>
                                <span class="strip">
                                    <span class="tape tape-{{ $f['tape'] }}" aria-hidden="true"></span>
                                    <span class="strip-art">
                                        <span class="sa" aria-hidden="true">
                                            <span class="sa-top">Postal Club</span>
                                            <span class="sa-win"></span><span class="sa-win"></span><span class="sa-win"></span>
                                            <span class="sa-date">{{ $today }}</span>
                                            <span class="sa-xo">xoxo,</span>
                                        </span>
                                        <img src="{{ asset($f['img']) }}" alt="" draggable="false" decoding="async">
                                    </span>
                                </span>
                            </span>
                            <span class="tag">
                                <span class="tag-pill"><i class="tag-dot" aria-hidden="true"></i>{{ $f['name'] }}</span>
                                <span class="yes" aria-hidden="true">this one!</span>
                            </span>
                        </label>
                    @endforeach
                </div>

                <div class="loose" aria-hidden="true">
                    <svg viewBox="0 0 100 120"><use href="#stamp-heart"/></svg>
                    <span>xoxo,</span>
                </div>
            </fieldset>

            {{-- live postcard: updates as you pick --}}
            <div class="postcard-wrap" aria-hidden="true">
                <div class="postcard">
                    <span class="air"></span>

                    @foreach ($frames as $f)
                        <span class="mini" data-for="{{ $f['id'] }}">
                            <span class="strip-art" style="{{ $vars($f) }}">
                                <span class="sa">
                                    <span class="sa-top">Postal Club</span>
                                    <span class="sa-win"></span><span class="sa-win"></span><span class="sa-win"></span>
                                    <span class="sa-date">{{ $today }}</span>
                                    <span class="sa-xo">xoxo,</span>
                                </span>
                                <img src="{{ asset($f['img']) }}" alt="" draggable="false" decoding="async">
                            </span>
                        </span>
                    @endforeach

                    <div class="pc-right">
                        <p class="pc-title">Postcard</p>
                        <svg class="pc-stamp" viewBox="0 0 100 120"><use href="#stamp"/></svg>

                        @foreach ($frames as $f)
                            <span class="slam" data-for="{{ $f['id'] }}" style="--r:{{ $f['stamp_rot'] }}">
                                <svg class="pm" viewBox="0 0 120 120">
                                    <use href="#pm-ring"/>
                                    <text x="60" y="{{ strlen($f['name']) > 9 ? 65 : 66 }}" text-anchor="middle" class="pm-name" font-size="{{ strlen($f['name']) > 9 ? 12 : 15 }}">{{ $f['name'] }}</text>
                                </svg>
                            </span>
                        @endforeach

                        <div class="pc-note">
                            <span class="to">dear you,</span>
                            @foreach ($frames as $f)
                                <span class="note" data-for="{{ $f['id'] }}">{{ $f['blurb'] }}</span>
                            @endforeach
                        </div>
                        <span class="pc-date">{{ $today }}</span>
                    </div>
                </div>

                <p class="status">
                    @foreach ($frames as $f)
                        <span data-for="{{ $f['id'] }}"><span class="chip"><i></i>{{ $f['name'] }} frame picked</span></span>
                    @endforeach
                </p>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">Open the booth</button>
                <a class="btn btn-secondary" href="{{ $backUrl }}">Back</a>
            </div>

            <p class="sr" id="frame-live" role="status" aria-live="polite"></p>
        </form>

    </div>
</div>

<script>
    (function () {
        var form = document.getElementById('frame-form');
        var live = document.getElementById('frame-live');
        var submit = form.querySelector('button[type="submit"]');

        // swap the CSS stand-in for the real image once it loads (or drop the image if it 404s)
        document.querySelectorAll('.strip-art img').forEach(function (img) {
            var art = img.closest('.strip-art');
            function ok() { if (img.naturalWidth) { art.classList.add('has-img'); } }
            if (img.complete) { if (img.naturalWidth) { ok(); } else { img.remove(); } }
            else {
                img.addEventListener('load', ok);
                img.addEventListener('error', function () { img.remove(); });
            }
        });

        form.addEventListener('change', function (e) {
            if (e.target.name !== 'frame') { return; }
            live.textContent = e.target.getAttribute('data-name') + ' frame selected';
            if (navigator.vibrate) { navigator.vibrate(10); }
        });

        form.addEventListener('submit', function () {
            submit.setAttribute('aria-busy', 'true');
        });
    })();
</script>

</body>
</html>