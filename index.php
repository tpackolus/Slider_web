<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <title>Info Panel</title>
    <style>
        body, html { 
            margin: 0; padding: 0; width: 100%; height: 100%; 
            background: #000; overflow: hidden; 
            font-family: 'Segoe UI', sans-serif; 
        }
        
        #app { 
            width: 100vw; height: 100vh; 
            display: flex; align-items: center; justify-content: center; 
        }
        
        /* Obsah */
        img, video, iframe { width: 100%; height: 100%; object-fit: cover; border: none; display: block; }
        
        /* Textový slide */
        .text-slide { 
            color: white; font-size: 4rem; text-align: center; padding: 5%; 
            background: linear-gradient(45deg, #1a1a1a, #2c3e50); 
            width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; flex-direction: column;
        }

        /* --- NOVÉ: Overlay prvky (Čas a Odpočítavanie) --- */
        .overlay-box {
            position: absolute;
            bottom: 30px;
            background-color: rgba(0, 0, 0, 0.6); /* Polopriesvitné pozadie */
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 1.5rem;
            font-weight: bold;
            z-index: 100; /* Aby boli vždy navrchu */
            backdrop-filter: blur(5px); /* Efekt rozmazania pozadia */
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
        }

        #clock-display { left: 30px; }
        #countdown-display { right: 30px; }
        
        /* Animácia prechodu */
        .fade { animation: fadeIn 1s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>
</head>
<body>

<div id="app"></div>

<div id="clock-display" class="overlay-box">--:--</div>

<div id="countdown-display" class="overlay-box">Initializing...</div>

<script>
    let slides = [];
    const app = document.getElementById('app');
    const countdownEl = document.getElementById('countdown-display');
    let countdownInterval; // Premenná pre časovač odpočítavania

    // --- 1. HODINY (Vľavo dole) ---
    function updateClock() {
        const now = new Date();
        // Formátovanie: 22.11.2025 18:45:10
        const dateStr = now.toLocaleDateString('sk-SK');
        const timeStr = now.toLocaleTimeString('sk-SK');
        document.getElementById('clock-display').innerHTML = `${dateStr} <br> ${timeStr}`;
    }
    setInterval(updateClock, 1000); // Aktualizuj každú sekundu
    updateClock();

    // --- 2. NAČÍTANIE SLIDOV ---
    async function loadSlides() {
        try {
            const req = await fetch('api.php?t=' + Date.now());
            slides = await req.json();
            if (slides.length === 0) {
                app.innerHTML = '<h1 style="color:white">Žiadny obsah</h1>';
                setTimeout(loadSlides, 5000);
            } else {
                playSlide(0);
            }
        } catch (e) {
            console.error(e);
            setTimeout(loadSlides, 5000);
        }
    }

    // --- 3. PREHRÁVANIE ---
    function playSlide(index) {
        // Reset timerov pri zmene slidu
        if (countdownInterval) clearInterval(countdownInterval);
        
        if (index >= slides.length) {
            loadSlides(); 
            return;
        }

        const s = slides[index];
        app.innerHTML = ''; 
        let el;

        // -- LOGIKA PRE VIDEO --
        if (s.type === 'video') {
            el = document.createElement('video');
            el.src = s.content;
            el.autoplay = true;
            el.muted = true;
            
            // Video countdown (reaguje na prehrávanie)
            el.ontimeupdate = function() {
                const timeLeft = Math.ceil(el.duration - el.currentTime);
                // Ošetrenie NaN na začiatku načítania
                if (!isNaN(timeLeft)) {
                    countdownEl.innerText = `Ďalší slide o: ${timeLeft}s`;
                }
            };

            el.onended = () => playSlide(index + 1);
        } 
        
        // -- LOGIKA PRE OBRÁZOK / WEB / TEXT --
        else {
            if (s.type === 'image') {
                el = document.createElement('img');
                el.src = s.content;
            } else if (s.type === 'website') {
                el = document.createElement('iframe');
                el.src = s.content;
            } else if (s.type === 'text') {
                el = document.createElement('div');
                el.className = 'text-slide';
                el.innerHTML = s.content;
            }

            // Spustenie odpočítavania pre statický obsah
            startStaticCountdown(s.duration, index);

            // Prepnutie po uplynutí času
            setTimeout(() => playSlide(index + 1), s.duration * 1000);
        }

        el.classList.add('fade');
        app.appendChild(el);
    }

    // Pomocná funkcia pre odpočítavanie (ne-video obsah)
    function startStaticCountdown(duration, currentIndex) {
        let timeLeft = duration;
        countdownEl.innerText = `Ďalší slide o: ${timeLeft}s`;

        countdownInterval = setInterval(() => {
            timeLeft--;
            if (timeLeft >= 0) {
                countdownEl.innerText = `Ďalší slide o: ${timeLeft}s`;
            }
        }, 1000);
    }

    loadSlides();
</script>
</body>
</html>