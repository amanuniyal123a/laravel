{{--
    Route (routes/web.php):
    Route::get('/love', fn () => view('love'))->name('love.show');
    Route::post('/love/access', [ContactController::class, 'sendLoveAccessLog'])
        ->middleware('throttle:10,1')
        ->name('love.access');
    Route::post('/love/event', [ContactController::class, 'logLoveEvent'])
        ->middleware('throttle:60,1')
        ->name('love.event');
    Route::post('/apology/respond', [ContactController::class, 'sendLoveResponse'])
        ->middleware('throttle:5,1')
        ->name('apology.respond');
--}}
@php
    $recipientName = 'Babbuu';
    $senderName    = 'Betuu';
    $pageTitle     = "For My Love";
    $respondUrl    = route('apology.respond');
    $accessUrl     = route('love.access');
    $eventUrl      = route('love.event');

    // Warm Torn-Paper Scrapbook Palette
    $deskColor  = '#2b241d';
    $paperColor = '#fbf7ef';
    $kraftColor = '#e6d8c3';
    $inkColor   = '#2c2018';
    $airRed     = '#b54534';
    $airBlue    = '#5a6e58';

    $typeSpeed = 52;
    $floaters  = ['💌', '🌼', '🤍', '✨', '🕊️', '🌷'];

    // Background Music Path (place your file in public/audio/let_her_go.mp3)
    $musicUrl  = asset('audio/let_her_go.mp3');

    $forgivenState = [
        'heading'         => "Love you hamesha mera, {$recipientName} 🥹❤️",
        'caption'         => 'sirf tera 🤍',
        'message'         => "Pyaare babu mera, love u mera babu. Always with You — tera {$senderName} 🫂💖",
        'gif'             => 'https://media.giphy.com/media/v1.Y2lkPWVjZjA1ZTQ3enEyNTQ3MHZzZzU1dGV0Y3dwYXltdmg3amZ6aWg3bHlrdDJ0aHp6MiZlcD12MV9naWZzX3NlYXJjaCZjdD1n/ghj8H8y7AgqEia4yLH/giphy.gif', // Jawan (Chaleya) — Happy SRK romance
        'noteLabel'       => "Add a note here ❤️❤️ ",
        'notePlaceholder' => 'Enter message here ... 🤍',
        'sendNoteLabel'   => 'Note bhejo 💌',
        'restartLabel'    => 'Phir se padho 🔁',
    ];

    $slides = [
        [
            'heading' => "Love you mera {$recipientName} 🤍",
            'gif'     => 'https://media.giphy.com/media/v1.Y2lkPTc5MGI3NjExcHZpejR6bm54MmEzbDhlenhwaWtlbWY4N2ViZ3FzcTYxc2ZmMGZudCZlcD12MV9naWZzX3NlYXJjaCZjdD1n/DS7jbVr1fvItO/giphy.gif',
            'caption' => 'note no. 01',
            'lines'   => [
                'Jab tu door hoti hai na aur tujhse baat nahi hoti, toh mera mann bahut udaas ho jata hai. 🥺😔'
            ],
            'button'  => 'Aage padho 💌',
        ],
        [
            'heading' => 'Miss you bahut zyada 🥺',
            'gif'     => 'https://media.giphy.com/media/v1.Y2lkPTc5MGI3NjExNmplNWVlbnFjeGc3amI0eTA2cTZ5bXphNDNhdmFlMTFoZWJyYjgwYSZlcD12MV9naWZzX3NlYXJjaCZjdD1n/PIIfwFGypvnlS/giphy.gif',
            'caption' => 'note no. 02',
            'lines'   => [
                'Tujhe bahut zyada miss kar raha hoon babu... Sach mein , I dont know how the world see you but i have a different vision for you 🥺, Miss U too much babuu. 🥺🤍'
            ],
            'button'  => 'Ek aur note 💌',
        ],
        [
            'heading' => 'Babu... ek baat puchun? 🥺',
            'gif'     => 'https://media.giphy.com/media/v1.Y2lkPTc5MGI3NjExMnluMnMyM2ZzamR0aGY5dDd4cnkzNHpzY2g5OXhuZ2l1MmNoYjN0cCZlcD12MV9naWZzX3NlYXJjaCZjdD1n/k1UfhN24sUnh6/giphy.gif',
            'caption' => 'note no. 03',
            'lines'   => [
                'Babu, meri baaton ka bura toh nahi lagta na 🥺? Main nahi chahta ki meri kisi bhi baat ki wajah se tujhe pareshani ho. I want to see you always happy 😅. 🤍'
            ],
            'button'  => 'Dil ki baat ❤️',
        ],
        [
            'heading' => 'Dil se sorry babuu 🙏',
            'gif'     => 'https://media.giphy.com/media/v1.Y2lkPTc5MGI3NjExMGMzNHQyd3AyNnB3b3RjdGF4dDhmOXRydndzd2NnbmkxcnZxdmllYiZlcD12MV9naWZzX3NlYXJjaCZjdD1n/9mbWF6cH4hSs8/giphy.gif',
            'caption' => 'note no. 04',
            'lines'   => [
                'Babuu, agar kabhi meri kisi baat se tera dil dukha ho toh mujhe maaf kar dena. Mera intention kabhi bhi tujhe hurt karne ka nahi hota. Dil se sorry meri pyarii babuu. 😔🥺🌷'
            ],
            'button'  => 'Ek aakhri baat 🤍',
        ],
        [
            'heading' => "{$recipientName}… 💭",
            'gif'     => 'https://media.giphy.com/media/ZVSRiOGiCOYx8WjpYs/giphy.gif',
            'caption' => 'note no. 05',
            'lines'   => [
                'Ye kahawat toh sach hai yaar — "Khali dimaag shaitaan ka ghar hota hai." Shayad isi wajah se main kabhi-kabhi zyada sochne lagta hoon aur thoda ajeeb behave karne lagta hoon. 😅😔'
            ],
            'button'  => 'Last step ❤️',
        ],
        [
            'type'     => 'finale',
            'heading'  => "{$recipientName} 🥺",
            'gif'      => 'https://media.giphy.com/media/v1.Y2lkPTc5MGI3NjExc3c4cHJxend5NXphZWhhajNkeG5rbDI0ejg3aGNlbWdlaWxsOWplaSZlcD12MV9naWZzX3NlYXJjaCZjdD1n/3QWfMsI8IaarXxtBt6/giphy.gif',
            'caption'  => 'note no. 06',
            'lines'    => [
                'Babu, kuch bhi pareshan kare toh mujhse share kar liya kar, Im always here to listen. ❤️',
                'Aur haan, mujhse naraz toh nahi hai na? 🥺🫂'
            ],
            'yesLabel' => 'Love you too 🤍🫂',
            'noLabels' => [
                'Thoda hoon 🥺',
                'Maan ja babuu… ab kya jaan logi? 🙈',
                'Ye mera style hai… sorry bolne ka 😅',
                'Control babuu, control… itna gussa? 🌷',
                'Achha… ab toh jadoo ki jhappi de do 🫂',
                'All izz well… bas tu smile kar de 💫',
                'Galti ho gayi… ab pyaar double milega 😊',
                'Seh lenge thoda… par please maan ja 🥺',
                'Kuch Kuch Hota Hai babuu, tum nahi samjhogi 🤍',
                'Ab maan bhi ja na… itni bhi kya narazgi? 💌',
                'Palat… aur hass de meri jaan 🥹',
            ],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $pageTitle }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://media.giphy.com" crossorigin>
<link rel="dns-prefetch" href="https://media.giphy.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;600;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap" media="print" onload="this.media='all'">
<noscript><link href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;600;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap" rel="stylesheet"></noscript>
<style>
:root {
    --desk: {{ $deskColor }};
    --paper: {{ $paperColor }};
    --kraft: {{ $kraftColor }};
    --ink: {{ $inkColor }};
    --red: {{ $airRed }};
    --blue: {{ $airBlue }};
    --rule: rgba(90, 110, 88, 0.2);
    --gold: #d9a441;
}

*, *::before, *::after { box-sizing: border-box; }

html, body {
    margin: 0;
    padding: 0;
    width: 100%;
    min-height: 100vh;
    min-height: 100dvh;
    overflow-x: hidden;
    -webkit-tap-highlight-color: transparent;
}

body {
    background:
        radial-gradient(circle at 20% 12%, rgba(217, 164, 65, 0.16), transparent 44%),
        radial-gradient(circle at 82% 86%, rgba(181, 69, 52, 0.14), transparent 46%),
        var(--desk);
    color: var(--ink);
    font-family: 'Fraunces', Georgia, serif;
    position: relative;
}

body.locked { overflow: hidden; }
body.locked #app { filter: blur(8px); pointer-events: none; user-select: none; will-change: filter; }

/* Strict Name Gate Popup */
.gate-backdrop {
    position: fixed;
    inset: 0;
    z-index: 100;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 18px;
    background: rgba(24, 18, 13, 0.78);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
}
.gate-card {
    position: relative;
    width: 100%;
    max-width: 390px;
    padding: 32px 24px 26px;
    background: var(--paper);
    border: 1px solid rgba(44, 32, 24, 0.12);
    border-radius: 6px;
    box-shadow: 0 28px 60px rgba(0, 0, 0, 0.5);
    text-align: center;
    animation: popGate 0.35s cubic-bezier(0.22, 1, 0.36, 1) both;
}
@keyframes popGate {
    from { opacity: 0; transform: scale(0.9) translateY(14px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
}
.gate-seal {
    width: 38px;
    height: 38px;
    margin: 0 auto 12px;
    border-radius: 50%;
    background: radial-gradient(circle at 35% 30%, #d46251, var(--red) 68%, #8f3123);
    color: var(--paper);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    box-shadow: 0 4px 10px rgba(44, 32, 24, 0.28);
}
.gate-card h2 {
    margin: 0 0 8px;
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(1.35rem, 4.8vw, 1.65rem);
    color: var(--ink);
}
.gate-input {
    width: 100%;
    margin-top: 14px;
    padding: 12px 14px;
    border-radius: 6px;
    border: 1.5px dashed rgba(44, 32, 24, 0.38);
    background: rgba(255, 255, 255, 0.85);
    color: var(--ink);
    font-family: 'Caveat', cursive;
    font-size: 1.45rem;
    font-weight: 600;
    text-align: center;
}
.gate-input:focus {
    outline: none;
    border-color: var(--red);
    box-shadow: 0 0 0 3px rgba(181, 69, 52, 0.16);
}
.gate-btn {
    width: 100%;
    margin-top: 14px;
    padding: 12px 18px;
    border-radius: 6px;
    background: var(--red);
    color: var(--paper);
    font-family: 'Fraunces', Georgia, serif;
    font-size: 1rem;
    font-weight: 600;
    box-shadow: 0 6px 16px rgba(181, 69, 52, 0.32);
    transition: transform 0.16s ease, opacity 0.16s ease;
}
.gate-btn:hover { transform: translateY(-1px); }
.gate-btn:disabled { opacity: 0.65; cursor: wait; transform: none; }
.gate-err {
    min-height: 20px;
    margin-top: 10px;
    font-size: 0.86rem;
    color: var(--red);
}

/* Countdown UI */
.countdown-wrap {
    padding: 18px 0 8px;
    text-align: center;
}
.countdown-label {
    margin: 0 0 10px;
    font-family: 'Caveat', cursive;
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--blue);
}
.countdown-num {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 4.5rem;
    font-weight: 700;
    line-height: 1;
    color: var(--red);
    animation: countPop 0.9s cubic-bezier(0.22, 1, 0.36, 1) both;
}
@keyframes countPop {
    0%   { opacity: 0; transform: scale(1.6); }
    25%  { opacity: 1; transform: scale(1); }
    80%  { opacity: 1; transform: scale(0.95); }
    100% { opacity: 0; transform: scale(0.7); }
}

#app {
    position: relative;
    width: 100%;
    min-height: 100vh;
    min-height: 100dvh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding:
        max(72px, env(safe-area-inset-top) + 60px)
        max(14px, env(safe-area-inset-right) + 14px)
        max(30px, env(safe-area-inset-bottom) + 22px)
        max(14px, env(safe-area-inset-left) + 14px);
    overflow-x: clip;
    transition: filter 0.3s ease;
}

button, textarea, input { font: inherit; touch-action: manipulation; }
button { cursor: pointer; border: 0; }
button:focus-visible, textarea:focus-visible { outline: 3px solid var(--gold); outline-offset: 3px; }
[hidden] { display: none !important; }

.drift { position: fixed; inset: 0; pointer-events: none; overflow: hidden; z-index: 1; contain: strict; }
.drift span { position: absolute; top: 0; user-select: none; animation: fall linear infinite; will-change: transform; }
@keyframes fall {
    from { transform: translate3d(0, -10vh, 0) rotate(-8deg); }
    to { transform: translate3d(var(--x), 110vh, 0) rotate(12deg); }
}

.tool {
    position: fixed;
    top: max(12px, env(safe-area-inset-top) + 8px);
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(251, 247, 239, 0.14);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border: 1px solid rgba(251, 247, 239, 0.28);
    color: var(--paper);
    font-size: 1.05rem;
    z-index: 12;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.26);
    transition: transform 0.18s ease, background 0.18s ease, opacity 0.2s ease;
}
.tool:hover { background: rgba(251, 247, 239, 0.24); transform: scale(1.06); }
.tool:active { transform: scale(0.94); }
.tool:disabled { opacity: 0.42; cursor: default; transform: none; }
#back { left: max(12px, env(safe-area-inset-left) + 8px); }
#pause { right: max(12px, env(safe-area-inset-right) + 8px); }
#musicToggle { right: max(64px, env(safe-area-inset-right) + 60px); }

.top-pill {
    position: fixed;
    top: max(18px, env(safe-area-inset-top) + 14px);
    left: 50%;
    transform: translateX(-50%);
    padding: 5px 12px;
    border-radius: 999px;
    background: rgba(251, 247, 239, 0.12);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border: 1px solid rgba(251, 247, 239, 0.2);
    color: rgba(251, 247, 239, 0.88);
    font-family: 'Caveat', cursive;
    font-size: 1.08rem;
    letter-spacing: 0.03em;
    z-index: 11;
    pointer-events: none;
    white-space: nowrap;
}

.envelope {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 480px;
    margin: 0 auto;
    transform: rotate(-0.7deg);
    transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
}

.envelope::before {
    content: '';
    position: absolute;
    inset: 4px -6px -8px 7px;
    background: var(--kraft);
    border: 1px solid rgba(44, 32, 24, 0.12);
    transform: rotate(1.8deg);
    box-shadow: 0 20px 44px rgba(0, 0, 0, 0.38);
    z-index: -1;
    pointer-events: none;
    transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
}

@media (hover: hover) {
    .envelope:hover { transform: rotate(-0.2deg) translateY(-2px); }
    .envelope:hover::before { transform: rotate(2.3deg) translateY(2px); }
}

.tape-top {
    position: absolute;
    top: -14px;
    left: 50%;
    transform: translateX(-50%) rotate(-1.6deg);
    width: clamp(88px, 28vw, 118px);
    height: 28px;
    background: linear-gradient(90deg, rgba(235, 221, 189, 0.9), rgba(246, 236, 212, 0.94), rgba(232, 216, 182, 0.88));
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.18);
    border-left: 2px dotted rgba(44, 32, 24, 0.12);
    border-right: 2px dotted rgba(44, 32, 24, 0.12);
    z-index: 6;
    pointer-events: none;
}

.letter {
    position: relative;
    width: 100%;
    min-height: clamp(440px, 68dvh, 560px);
    padding: clamp(32px, 5vw, 40px) clamp(18px, 5vw, 30px) clamp(26px, 4vw, 34px);
    background: linear-gradient(90deg, transparent 0 18px, rgba(181, 69, 52, 0.18) 18px 19px, transparent 19px), var(--paper);
    display: flex;
    flex-direction: column;
    contain: layout style;
    box-shadow: 0 24px 52px rgba(0, 0, 0, 0.4), 0 1px 0 rgba(255, 255, 255, 0.82) inset;
    border-top: 1px solid rgba(44, 32, 24, 0.08);
    border-left: 1px solid rgba(44, 32, 24, 0.08);
    border-right: 1px solid rgba(44, 32, 24, 0.08);
    clip-path: polygon(0% 0%, 100% 0%, 100% 97.6%, 96% 99.1%, 91% 97.9%, 86% 99.5%, 80% 98.2%, 74% 99.6%, 68% 98.1%, 62% 99.3%, 55% 98%, 49% 99.5%, 42% 98.1%, 36% 99.4%, 29% 97.9%, 22% 99.2%, 15% 98%, 9% 99.4%, 4% 97.9%, 0% 99.1%);
    cursor: default;
}

.wax-seal {
    position: absolute;
    top: 14px;
    left: clamp(20px, 5vw, 28px);
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: radial-gradient(circle at 35% 30%, #d46251, var(--red) 68%, #8f3123);
    box-shadow: 0 3px 8px rgba(44, 32, 24, 0.28), inset 0 1px 2px rgba(255, 255, 255, 0.35);
    display: flex;
    align-items: center;
    justify-content: center;
    color: rgba(251, 247, 239, 0.94);
    font-size: 0.78rem;
    pointer-events: none;
    z-index: 4;
    will-change: transform;
    animation: sealPulse 3s ease-in-out infinite;
}
@keyframes sealPulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.07); }
}

.content {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    width: 100%;
    transition: opacity 0.24s ease, transform 0.24s ease;
}
.content.leaving { opacity: 0; transform: translateX(-14px); }

.stamp {
    position: relative;
    align-self: flex-end;
    width: clamp(120px, 38vw, 178px);
    background: #ffffff;
    padding: 8px 8px 28px;
    border: 1px solid rgba(44, 32, 24, 0.1);
    box-shadow: 0 12px 26px rgba(44, 32, 24, 0.18);
    transform: rotate(2.4deg);
    animation: pop 0.44s cubic-bezier(0.22, 1, 0.36, 1) both;
    transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease;
    cursor: pointer;
}
.stamp:hover, .stamp:active {
    transform: rotate(0deg) scale(1.04);
    box-shadow: 0 16px 32px rgba(44, 32, 24, 0.24);
}
.stamp::before {
    content: '';
    position: absolute;
    top: -10px;
    left: 50%;
    transform: translateX(-50%) rotate(-4deg);
    width: 48px;
    height: 16px;
    background: rgba(90, 110, 88, 0.38);
    border-left: 1px dashed rgba(255, 255, 255, 0.45);
    border-right: 1px dashed rgba(255, 255, 255, 0.45);
    pointer-events: none;
}
.stamp img {
    display: block;
    width: 100%;
    aspect-ratio: 1 / 1;
    object-fit: cover;
    object-position: center;
    background: #f6f0e6;
    border: 1px solid rgba(44, 32, 24, 0.08);
    border-radius: 2px;
}
.stamp-caption {
    position: absolute;
    left: 6px;
    right: 6px;
    bottom: 6px;
    text-align: center;
    font-family: 'Caveat', cursive;
    font-size: clamp(0.88rem, 2.8vw, 0.98rem);
    font-weight: 600;
    color: rgba(44, 32, 24, 0.72);
    line-height: 1;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

@keyframes pop {
    from { opacity: 0; transform: scale(0.86) translateY(10px) rotate(1deg); }
    to { opacity: 1; transform: scale(1) translateY(0) rotate(2.4deg); }
}

h1 {
    margin: 16px 0 10px;
    width: 100%;
    font-family: 'Fraunces', Georgia, serif;
    font-weight: 700;
    font-size: clamp(1.38rem, 5.2vw, 2.05rem);
    line-height: 1.18;
    letter-spacing: -0.02em;
    color: var(--ink);
    word-wrap: break-word;
    animation: rise 0.35s ease-out 0.1s both;
}
@keyframes rise {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.words {
    margin: 0;
    min-height: 68px;
    width: 100%;
    font-family: 'Caveat', 'Segoe Print', cursive;
    font-weight: 600;
    font-size: clamp(1.3rem, 4.8vw, 1.62rem);
    line-height: 33px;
    color: #3f2f24;
    background: repeating-linear-gradient(transparent 0 32px, var(--rule) 32px 33px);
    padding-bottom: 4px;
    word-wrap: break-word;
}
.cursor {
    color: var(--red);
    font-family: Georgia, serif;
    font-weight: 400;
    animation: blink 0.9s steps(1, end) infinite;
}
@keyframes blink { 50% { opacity: 0; } }

.skip-hint {
    margin-top: 8px;
    font-family: 'Caveat', cursive;
    font-size: 0.96rem;
    color: rgba(44, 32, 24, 0.45);
    user-select: none;
    transition: opacity 0.25s ease;
}

.note-box { width: 100%; margin-top: 14px; display: flex; flex-direction: column; gap: 8px; }
.note-label { font-family: 'Caveat', cursive; font-size: clamp(1.12rem, 3.8vw, 1.24rem); font-weight: 700; color: var(--blue); }
.note-input {
    width: 100%;
    min-height: 82px;
    padding: 10px 12px;
    border-radius: 6px;
    border: 1.5px dashed rgba(44, 32, 24, 0.32);
    background: rgba(255, 255, 255, 0.78);
    color: var(--ink);
    font-family: 'Caveat', cursive;
    font-size: 1.3rem;
    font-weight: 600;
    line-height: 1.28;
    resize: vertical;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.note-input:focus {
    border-color: var(--blue);
    box-shadow: 0 0 0 3px rgba(90, 110, 88, 0.16);
}
.note-status { min-height: 20px; font-size: 0.88rem; color: var(--blue); }

.actions {
    margin-top: 18px;
    width: 100%;
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    animation: fade 0.26s ease-out;
}
@keyframes fade { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }

.main, .no, .secondary {
    padding: 12px 20px;
    border-radius: 6px;
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(0.88rem, 3.5vw, 0.98rem);
    font-weight: 600;
    letter-spacing: -0.01em;
    transition:
        transform 0.2s cubic-bezier(0.22, 1, 0.36, 1),
        box-shadow 0.2s ease,
        background 0.2s ease,
        left 0.28s cubic-bezier(0.22, 1, 0.36, 1),
        top 0.28s cubic-bezier(0.22, 1, 0.36, 1);
}
.main {
    background: var(--ink);
    color: var(--paper);
    box-shadow: 0 6px 16px rgba(44, 32, 24, 0.22);
}
.secondary {
    background: var(--blue);
    color: var(--paper);
    box-shadow: 0 6px 14px rgba(90, 110, 88, 0.24);
}
.main:hover, .secondary:hover { transform: translateY(-2px); box-shadow: 0 9px 20px rgba(44, 32, 24, 0.28); }
.main:active, .secondary:active { transform: scale(0.96); }

.arena {
    position: relative;
    width: 100%;
    min-height: 156px;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 12px;
}
.arena .main {
    background: var(--red);
    box-shadow: 0 7px 18px rgba(181, 69, 52, 0.32);
    transform-origin: left center;
    z-index: 2;
}
.arena .main:hover { background: #a43b2b; }

.no {
    position: relative;
    max-width: min(100%, 270px);
    white-space: normal;
    text-align: center;
    line-height: 1.25;
    padding: 10px 14px;
    background: #efe6d7;
    color: var(--ink);
    border: 1.5px dashed rgba(44, 32, 24, 0.3);
    z-index: 3;
}
.no.moving {
    position: absolute;
    margin: 0;
}
.no.shake { animation: wiggle 0.28s ease; }
@keyframes wiggle {
    0%, 100% { transform: rotate(0deg); }
    25% { transform: rotate(-4deg); }
    75% { transform: rotate(4deg); }
}

.pop-heart {
    position: fixed;
    pointer-events: none;
    z-index: 30;
    font-size: 1.3rem;
    will-change: transform, opacity;
    animation: floatUp 0.9s ease-out forwards;
}
@keyframes floatUp {
    from { opacity: 1; transform: translate(-50%, -50%) scale(0.8); }
    to { opacity: 0; transform: translate(-50%, calc(-50% - 58px)) scale(1.35); }
}

.foot {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: auto;
    padding-top: 16px;
    border-top: 1px dashed rgba(44, 32, 24, 0.18);
    font-family: 'Caveat', cursive;
    font-size: clamp(1.12rem, 3.8vw, 1.26rem);
    font-weight: 600;
    color: rgba(44, 32, 24, 0.78);
}
.dots { display: flex; align-items: center; gap: 5px; }
.dots i {
    width: clamp(12px, 4vw, 22px);
    height: 4px;
    border-radius: 999px;
    background: rgba(90, 110, 88, 0.22);
    transition: background 0.24s ease, transform 0.24s ease;
}
.dots i.on { background: var(--blue); }
.dots i.current { background: var(--red); transform: scaleY(1.3); }

canvas { position: fixed; inset: 0; width: 100%; height: 100%; pointer-events: none; z-index: 20; }
.is-paused * { animation-play-state: paused !important; }

/* Extra small phones (≤ 380px) */
@media (max-width: 380px) {
    #app { padding-left: 10px; padding-right: 10px; }
    .envelope { transform: none; }
    .envelope::before { inset: 4px -3px -6px 4px; transform: rotate(1.1deg); }
    .letter { padding: 30px 14px 24px 24px; min-height: 430px; }
    .stamp { width: 112px; padding: 6px 6px 24px; }
    .words { font-size: 1.26rem; line-height: 30px; background: repeating-linear-gradient(transparent 0 29px, var(--rule) 29px 30px); }
    .no { max-width: 100%; font-size: 0.84rem; padding: 9px 12px; }
}

/* Tablets & Desktop (≥ 768px) */
@media (min-width: 768px) {
    .envelope { max-width: 540px; }
    .letter { min-height: 540px; padding: 42px 36px 34px; }
    .stamp { width: 178px; }
    .words { min-height: 84px; }
    .arena { min-height: 168px; }
}

/* Short landscape mobile screens */
@media (max-height: 600px) and (orientation: landscape) {
    #app { padding-top: 64px; padding-bottom: 20px; align-items: flex-start; }
    .letter { min-height: auto; padding-top: 26px; }
    .stamp { width: 118px; }
}

@media (prefers-reduced-motion: reduce) {
    * { animation: none !important; transition: none !important; }
    .drift { display: none; }
}
</style>
</head>
<body class="locked">

<!-- Background Music -->
<audio id="bgMusic" src="{{ $musicUrl }}" loop preload="none"></audio>

<!-- Strict Name-Only Popup (opens immediately on load) -->
<div class="gate-backdrop" id="nameGate" role="dialog" aria-modal="true" aria-labelledby="gateTitle">
    <form class="gate-card" id="gateForm" novalidate>
        <div class="gate-seal" aria-hidden="true">♥</div>
        <h2 id="gateTitle">Enter your name</h2>
        <input
            type="text"
            id="gateName"
            class="gate-input"
            placeholder="Your name..."
            minlength="2"
            maxlength="100"
            autocomplete="name"
            required
            autofocus
        >
        <button type="submit" class="gate-btn" id="gateSubmit">Confirm</button>
        <div class="gate-err" id="gateErr" role="alert"></div>
    </form>
</div>

<div id="app" aria-hidden="true">
    <div class="drift" id="drift" aria-hidden="true"></div>
    <button class="tool" id="back" aria-label="Previous note" title="Previous note">←</button>
    <div class="top-pill" id="counter" aria-live="polite">01 / 06</div>
    <button class="tool" id="musicToggle" aria-label="Toggle music" aria-pressed="true" title="Music On/Off">🔊</button>
    <button class="tool" id="pause" aria-label="Pause" aria-pressed="false" title="Pause / Play">⏸</button>

    <main class="envelope">
        <div class="tape-top" aria-hidden="true"></div>
        <article class="letter" id="letter">
            <div class="wax-seal" aria-hidden="true">♥</div>
            <div class="content" id="content"></div>
            <div class="foot">
                <span>Tumhara apna {{ $senderName }}</span>
                <span class="dots" id="dots" aria-hidden="true"></span>
            </div>
        </article>
    </main>
    <canvas id="burst" aria-hidden="true"></canvas>
</div>

<script>
const slides = {{ \Illuminate\Support\Js::from($slides) }};
const done = {{ \Illuminate\Support\Js::from($forgivenState) }};
const floaters = {{ \Illuminate\Support\Js::from($floaters) }};
const speed = {{ \Illuminate\Support\Js::from($typeSpeed) }};
const meta = {
    recipient: {{ \Illuminate\Support\Js::from($recipientName) }},
    sender: {{ \Illuminate\Support\Js::from($senderName) }},
    respondUrl: {{ \Illuminate\Support\Js::from($respondUrl) }},
    accessUrl: {{ \Illuminate\Support\Js::from($accessUrl) }},
    eventUrl: {{ \Illuminate\Support\Js::from($eventUrl) }},
    csrf: document.querySelector('meta[name="csrf-token"]')?.content || ''
};

const $ = id => document.getElementById(id);
const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
const fallback = 'data:image/svg+xml,' + encodeURIComponent(
    '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100">'
    + '<rect width="100" height="100" fill="#f6f0e6"/>'
    + '<path d="M50 92C48 70 55 60 50 42" stroke="#4f7358" stroke-width="4" fill="none" stroke-linecap="round"/>'
    + '<path d="M50 72Q28 72 24 55Q45 54 50 72" fill="#6b9170"/>'
    + '<g fill="#e4b85b"><circle cx="50" cy="20" r="13"/><circle cx="68" cy="33" r="13"/><circle cx="61" cy="53" r="13"/><circle cx="39" cy="53" r="13"/><circle cx="32" cy="33" r="13"/></g>'
    + '<circle cx="50" cy="38" r="14" fill="#b54534"/>'
    + '</svg>'
);

let index = 0, timer, paused = false, busy = false, finishTyping = null, inFinaleDone = false, activeArenaClamp = null;
let visitorName = '';
const preloaded = new Set();

function preloadGif(url) {
    if (!url || preloaded.has(url)) return;
    preloaded.add(url);
    const img = new Image();
    img.decoding = 'async';
    img.src = url;
}

// Background Music Controls
const bgMusic = $('bgMusic');
const musicBtn = $('musicToggle');
const TARGET_VOLUME = 0.35; // Soft volume under the typewriter
let musicEnabled = true;
let fadeTimer = null;

function fadeInMusic() {
    if (!bgMusic) return;
    clearInterval(fadeTimer);
    bgMusic.volume = 0.02;
    fadeTimer = setInterval(() => {
        if (bgMusic.volume < TARGET_VOLUME - 0.02) {
            bgMusic.volume = Math.min(TARGET_VOLUME, bgMusic.volume + 0.02);
        } else {
            bgMusic.volume = TARGET_VOLUME;
            clearInterval(fadeTimer);
        }
    }, 100);
}

function startMusic() {
    if (!bgMusic) return;
    bgMusic.muted = false;
    const playPromise = bgMusic.play();
    if (playPromise !== undefined) {
        playPromise.then(() => {
            musicEnabled = true;
            if (musicBtn) {
                musicBtn.textContent = '🔊';
                musicBtn.setAttribute('aria-pressed', 'true');
            }
            fadeInMusic();
        }).catch(() => {
            musicEnabled = false;
            if (musicBtn) {
                musicBtn.textContent = '🔇';
                musicBtn.setAttribute('aria-pressed', 'false');
            }
        });
    }
}

if (musicBtn) {
    musicBtn.onclick = () => {
        if (!bgMusic) return;
        if (bgMusic.paused) {
            startMusic();
        } else {
            clearInterval(fadeTimer);
            bgMusic.pause();
            musicEnabled = false;
            musicBtn.textContent = '🔇';
            musicBtn.setAttribute('aria-pressed', 'false');
        }
    };
}

function el(tag, cls, text) {
    const node = document.createElement(tag);
    if (cls) node.className = cls;
    if (text) node.textContent = text;
    return node;
}

function logEvent(eventName, details = null, slideNum = index + 1) {
    if (!meta.eventUrl) return;
    fetch(meta.eventUrl, {
        method: 'POST',
        keepalive: true,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': meta.csrf,
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            name: visitorName || 'before_gate',
            event: eventName,
            slide: slideNum,
            details: details ? String(details).slice(0, 300) : null
        })
    }).catch(() => {});
}

// Log initial page load & preload only the first slide GIF
logEvent('page_loaded', 'strict_name_popup_shown', 0);
if (slides[0]?.gif) preloadGif(slides[0].gif);

// 3 -> 2 -> 1 Countdown before revealing the letter and starting audio
function runCountdown(seconds, onComplete) {
    const card = $('gateForm');
    card.innerHTML = `
        <div class="gate-seal" aria-hidden="true">♥</div>
        <div class="countdown-wrap">
            <p class="countdown-label">Ready ${visitorName}? 💌</p>
            <div class="countdown-num" id="countdownNum">${seconds}</div>
        </div>
    `;

    let remaining = seconds;
    const numEl = $('countdownNum');

    const tick = setInterval(() => {
        remaining--;
        if (remaining > 0) {
            numEl.textContent = remaining;
            // Restart the pop animation for each number
            numEl.style.animation = 'none';
            void numEl.offsetWidth;
            numEl.style.animation = '';
        } else {
            clearInterval(tick);
            onComplete();
        }
    }, 1000);
}

// Strict Name Gate submission
$('gateForm').addEventListener('submit', async e => {
    e.preventDefault();
    const input = $('gateName');
    const err = $('gateErr');
    const btn = $('gateSubmit');
    const name = input.value.trim();

    if (name.length < 2) {
        err.textContent = 'Please enter your name (at least 2 letters).';
        input.focus();
        return;
    }

    // Unlock audio immediately inside the user gesture (critical for iOS Safari)
    if (bgMusic && bgMusic.paused) {
        bgMusic.muted = true;
        bgMusic.play().catch(() => {});
    }

    err.textContent = '';
    btn.disabled = true;
    btn.textContent = 'Please wait...';

    try {
        const res = await fetch(meta.accessUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': meta.csrf,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ name })
        });
        const data = await res.json().catch(() => ({}));

        if (res.ok && data.success) {
            visitorName = data.name || name;

            runCountdown(3, () => {
                $('nameGate').remove();
                document.body.classList.remove('locked');
                $('app').removeAttribute('aria-hidden');
                if (bgMusic) bgMusic.currentTime = 0;
                startMusic();
                render();
            });
        } else {
            if (bgMusic) bgMusic.pause();
            err.textContent = data.message || 'Could not continue. Please try again.';
            btn.disabled = false;
            btn.textContent = 'Confirm';
        }
    } catch {
        if (bgMusic) bgMusic.pause();
        err.textContent = 'Network error. Please try again.';
        btn.disabled = false;
        btn.textContent = 'Confirm';
    }
});

function popHeart(x, y, emoji = '🤍') {
    if (calm) return;
    const h = el('span', 'pop-heart', emoji);
    h.style.left = x + 'px';
    h.style.top = y + 'px';
    document.body.append(h);
    setTimeout(() => h.remove(), 920);
}

function picture(src, captionText) {
    const stamp = el('div', 'stamp');
    const img = el('img');
    img.alt = '';
    img.loading = 'eager';
    img.decoding = 'async';
    img.fetchPriority = 'high';
    img.onerror = () => { img.onerror = null; img.src = fallback; };
    img.src = src || fallback;
    stamp.append(img);
    if (captionText) stamp.append(el('span', 'stamp-caption', captionText));
    stamp.addEventListener('click', e => {
        e.stopPropagation();
        popHeart(e.clientX, e.clientY, ['🤍', '✨', '🌷', '💌'][Math.floor(Math.random() * 4)]);
        logEvent('gif_tapped', captionText || 'stamp');
    });
    return stamp;
}

function type(text, target, hint, after) {
    const chars = Array.from(text);
    let i = 0;
    finishTyping = () => {
        clearTimeout(timer);
        target.textContent = text;
        if (hint) hint.style.opacity = '0';
        finishTyping = null;
        after();
    };
    if (calm || !chars.length) return finishTyping();
    (function step() {
        if (!paused) target.textContent += chars[i++] || '';
        if (i >= chars.length) return finishTyping();
        timer = setTimeout(step, speed);
    })();
}

function updateChrome(activeIdx, isDone = false) {
    const total = slides.length;
    const num = isDone ? total : activeIdx + 1;
    $('counter').textContent = isDone
        ? '🤍 Forever'
        : `${String(num).padStart(2, '0')} / ${String(total).padStart(2, '0')}`;
    $('back').disabled = !isDone && activeIdx === 0;
    $('back').title = isDone ? 'Start over' : 'Previous note';
    [...$('dots').children].forEach((dot, i) => {
        dot.classList.toggle('on', isDone ? true : i <= activeIdx);
        dot.classList.toggle('current', !isDone && i === activeIdx);
    });
}

async function sendResponse(label, slideName, note) {
    if (!meta.respondUrl) return { ok: false, message: 'Route URL missing hai.' };
    try {
        const res = await fetch(meta.respondUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': meta.csrf,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                recipient: meta.recipient,
                sender: meta.sender,
                visitor_name: visitorName || meta.recipient,
                response: label,
                slide: slideName,
                note
            })
        });
        const data = await res.json().catch(() => ({}));
        return { ok: res.ok && data.success !== false, message: data.message || '' };
    } catch {
        return { ok: false, message: 'Network error aa gaya.' };
    }
}

function render() {
    clearTimeout(timer);
    finishTyping = null;
    activeArenaClamp = null;
    busy = false;
    inFinaleDone = false;

    const slide = slides[index], box = $('content');
    const words = el('p', 'words'), typed = el('span'), actions = el('div', 'actions');
    const hint = el('div', 'skip-hint', 'tap card to read instantly');
    words.setAttribute('aria-label', slide.lines.join(' '));
    words.append(typed, el('span', 'cursor', '|'));
    actions.hidden = true;
    box.className = 'content';
    box.replaceChildren(picture(slide.gif, slide.caption), el('h1', '', slide.heading));
    if (slide.lines.length) box.append(words, hint);
    box.append(actions);

    if (slide.type === 'finale') {
        finale(slide, actions);
        preloadGif(done.gif);
    } else {
        const next = el('button', 'main', slide.button);
        next.onclick = e => {
            popHeart(e.clientX, e.clientY, '💌');
            logEvent('next_clicked', slide.button, index + 1);
            go(index + 1);
        };
        actions.append(next);
        if (slides[index + 1]?.gif) preloadGif(slides[index + 1].gif);
    }

    updateChrome(index, false);
    logEvent('slide_viewed', slide.caption || slide.heading, index + 1);
    type(slide.lines.join(' '), typed, hint, () => {
        actions.hidden = false;
        if (hint) hint.remove();
    });
}

function go(to) {
    if (busy || to < 0 || to >= slides.length) return;
    busy = true;
    clearTimeout(timer);
    $('content').classList.add('leaving');
    setTimeout(() => { index = to; render(); }, calm ? 0 : 220);
}

function finale(slide, actions) {
    const arena = el('div', 'arena');
    const yes = el('button', 'main', slide.yesLabel);
    const no = el('button', 'no', slide.noLabels[0]);
    let count = 0;

    const placeNoRandom = () => {
        no.classList.add('moving');
        const arenaW = arena.clientWidth;
        const noW = no.offsetWidth;
        const noH = no.offsetHeight;
        const yesBottom = yes.offsetTop + yes.offsetHeight;
        const minTop = yesBottom + 14;
        const neededH = minTop + noH + 16;
        if (arena.clientHeight < neededH) {
            arena.style.minHeight = neededH + 'px';
        }
        const maxLeft = Math.max(0, arenaW - noW);
        const maxTop = Math.max(minTop, arena.clientHeight - noH);
        no.style.left = (Math.random() * maxLeft) + 'px';
        no.style.top = (minTop + Math.random() * (maxTop - minTop)) + 'px';
    };

    const dodge = e => {
        count++;
        const label = slide.noLabels[count % slide.noLabels.length];
        no.textContent = label;
        no.classList.remove('shake');
        void no.offsetWidth;
        no.classList.add('shake');

        const scale = Math.min(1.16, 1 + count * 0.025);
        yes.style.transform = `scale(${scale})`;

        if (e && typeof e.clientX === 'number' && e.clientX > 0) {
            popHeart(e.clientX, e.clientY, ['🥺', '🙈', '🌷', '🤍'][count % 4]);
        }

        logEvent('no_button_dodged', `#${count}: ${label}`, index + 1);
        requestAnimationFrame(placeNoRandom);
    };

    activeArenaClamp = () => {
        if (!no.classList.contains('moving')) return;
        const yesBottom = yes.offsetTop + yes.offsetHeight;
        const minTop = yesBottom + 14;
        const maxLeft = Math.max(0, arena.clientWidth - no.offsetWidth);
        const neededH = minTop + no.offsetHeight + 16;
        if (arena.clientHeight < neededH) arena.style.minHeight = neededH + 'px';
        const curLeft = parseFloat(no.style.left) || 0;
        const curTop = parseFloat(no.style.top) || minTop;
        no.style.left = Math.min(Math.max(0, curLeft), maxLeft) + 'px';
        no.style.top = Math.max(minTop, curTop) + 'px';
    };

    no.onpointerenter = e => { if (e.pointerType === 'mouse') dodge(e); };
    no.onclick = e => dodge(e);
    yes.onclick = () => {
        logEvent('yes_clicked', slide.yesLabel, index + 1);
        forgive(slide.yesLabel);
    };
    arena.append(yes, no);
    actions.append(arena);
}

function forgive(label) {
    inFinaleDone = true;
    activeArenaClamp = null;

    const noteBox = el('div', 'note-box');
    const noteLabel = el('label', 'note-label', done.noteLabel || 'Ek chhota sa note likho (zaroori hai)');
    const noteInput = el('textarea', 'note-input');
    noteInput.required = true;
    noteInput.minLength = 2;
    noteInput.maxLength = 1000;
    noteInput.placeholder = done.notePlaceholder || 'Apna message yahan likho...';
    const noteStatus = el('div', 'note-status');

    const again = el('button', 'main', done.restartLabel);
    again.disabled = true;
    again.style.opacity = '0.55';
    again.onclick = () => {
        logEvent('restart_clicked', 'read_again', slides.length);
        go(0);
    };

    const sendBtn = el('button', 'secondary', done.sendNoteLabel || 'Note bhejo');
    sendBtn.onclick = async () => {
        const text = noteInput.value.trim();
        if (text.length < 2) {
            noteStatus.textContent = 'Pehle kam se kam 2 letters ka note likh lo.';
            noteInput.focus();
            return;
        }
        sendBtn.disabled = true;
        noteStatus.textContent = 'Bhej rahe hain...';
        const result = await sendResponse(label || 'Love you too', 'finale-note', text);
        if (result.ok) {
            noteStatus.textContent = `${meta.sender} tak pahunch gaya.`;
            noteInput.disabled = true;
            sendBtn.textContent = 'Bhej diya ✓';
            again.disabled = false;
            again.style.opacity = '1';
            if (!calm) confetti();
        } else {
            sendBtn.disabled = false;
            noteStatus.textContent = result.message || 'Abhi bhej nahi paye, ek baar phir try karo.';
        }
    };

    noteBox.append(noteLabel, noteInput, sendBtn, noteStatus);

    const actions = el('div', 'actions');
    actions.append(again);

    $('content').replaceChildren(
        picture(done.gif, done.caption),
        el('h1', '', done.heading),
        el('p', 'words', done.message),
        noteBox,
        actions
    );
    updateChrome(slides.length - 1, true);
    if (!calm) confetti();
}

function confetti() {
    const canvas = $('burst'), ctx = canvas.getContext('2d');
    canvas.width = innerWidth;
    canvas.height = innerHeight;
    const colors = ['#b54534', '#5a6e58', '#d9a441', '#fbf7ef', '#e07a5f'];
    const bits = Array.from({ length: 110 }, (_, i) => ({
        x: innerWidth / 2,
        y: innerHeight * 0.58,
        vx: (Math.random() - 0.5) * Math.min(720, innerWidth * 1.1),
        vy: -220 - Math.random() * 580,
        color: colors[i % colors.length],
        heart: i % 3 === 0
    }));
    let last = performance.now(), age = 0;
    requestAnimationFrame(function frame(now) {
        const dt = paused ? 0 : Math.min((now - last) / 1000, 0.05);
        last = now;
        age += dt;
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        if (age >= 1.8) return;
        ctx.globalAlpha = 1 - age / 1.8;
        for (const b of bits) {
            b.vy += 900 * dt;
            b.x += b.vx * dt;
            b.y += b.vy * dt;
            ctx.fillStyle = b.color;
            if (b.heart) {
                ctx.font = '18px Georgia, serif';
                ctx.fillText('♥', b.x, b.y);
            } else {
                ctx.fillRect(b.x, b.y, 7, 10);
            }
        }
        requestAnimationFrame(frame);
    });
}

const driftFrag = document.createDocumentFragment();
for (let i = 0; i < 18 && !calm; i++) {
    const s = el('span', '', floaters[i % floaters.length]);
    const duration = 9 + Math.random() * 9;
    s.style.cssText = `left:${4 + Math.random() * 90}%;font-size:${13 + Math.random() * 9}px;opacity:${0.22 + Math.random() * 0.43};animation-duration:${duration}s;animation-delay:-${Math.random() * duration}s;--x:${Math.random() * 60 - 30}px`;
    driftFrag.append(s);
}
$('drift').append(driftFrag);

const dotsFrag = document.createDocumentFragment();
slides.forEach(() => dotsFrag.append(el('i')));
$('dots').append(dotsFrag);

$('letter').addEventListener('click', e => {
    if (!e.target.closest('button, textarea, label, .stamp') && finishTyping) finishTyping();
});

$('back').onclick = () => {
    logEvent('back_clicked', inFinaleDone ? 'from_done' : `from_slide_${index + 1}`, index + 1);
    if (inFinaleDone) return go(0);
    if (index > 0) go(index - 1);
};

$('pause').onclick = e => {
    paused = !paused;
    $('app').classList.toggle('is-paused', paused);
    e.currentTarget.textContent = paused ? '▶' : '⏸';
    e.currentTarget.setAttribute('aria-label', paused ? 'Play' : 'Pause');
    e.currentTarget.setAttribute('aria-pressed', paused);
    if (bgMusic) {
        if (paused) {
            bgMusic.pause();
        } else if (musicEnabled) {
            bgMusic.play().catch(() => {});
        }
    }
    logEvent(paused ? 'paused' : 'resumed', null, index + 1);
};

window.addEventListener('resize', () => {
    const canvas = $('burst');
    if (canvas) { canvas.width = innerWidth; canvas.height = innerHeight; }
    if (activeArenaClamp) activeArenaClamp();
}, { passive: true });

window.addEventListener('keydown', e => {
    if (!visitorName || document.activeElement?.tagName === 'TEXTAREA') return;
    if (e.key === 'ArrowLeft' && index > 0 && !inFinaleDone) go(index - 1);
    if (e.key === 'ArrowRight' && !inFinaleDone && slides[index].type !== 'finale') {
        if (finishTyping) finishTyping();
        else go(index + 1);
    }
});
</script>
</body>
</html>