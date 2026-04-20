<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mindful Time | Find Your Peace</title>
    <style>
        /* Базовые настройки и iOS шрифты */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        body, html {
            height: 100%;
            overflow: hidden; /* Запрещаем скролл для эффекта приложения */
            background: #e0c3fc;
            background: linear-gradient(135deg, #e0c3fc 0%, #8ec5fc 100%);
        }

        /* --- ЭКРАН ХАОСА (Задачи) --- */
        #chaos-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 100;
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            transition: opacity 1.2s ease, visibility 1.2s;
        }

        .task-bubble {
            position: absolute;
            background: rgba(255, 255, 255, 0.8);
            padding: 12px 24px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 500;
            color: #333;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: transform 1.5s cubic-bezier(0.16, 1, 0.3, 1), opacity 1.5s;
        }

        /* Анимация рассеивания */
        .scattered {
            opacity: 0;
            transform: scale(2) translate(var(--tx), var(--ty)) !important;
        }

        .breathe-btn {
            padding: 18px 40px;
            font-size: 18px;
            font-weight: 600;
            color: #fff;
            background: rgba(0, 0, 0, 0.7);
            border: none;
            border-radius: 50px;
            cursor: pointer;
            z-index: 101;
            backdrop-filter: blur(10px);
            transition: transform 0.3s, background 0.3s;
        }

        .breathe-btn:hover {
            transform: scale(1.05);
            background: rgba(0, 0, 0, 0.8);
        }

        /* --- ГЛАВНЫЙ ЭКРАН (Glassmorphism) --- */
        #main-app {
            position: relative;
            height: 100%;
            padding: 60px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            opacity: 0;
            transform: scale(0.95);
            transition: opacity 1.5s ease 0.5s, transform 1.5s ease 0.5s;
            overflow-y: auto;
        }

        .hero {
            text-align: center;
            margin-bottom: 50px;
            color: #fff;
            text-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            letter-spacing: -1px;
            margin-bottom: 10px;
        }

        .hero p {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
            width: 100%;
            max-width: 900px;
        }

        /* Карточки Glassmorphism */
        .glass-card {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 30px;
            padding: 30px;
            text-align: left;
            cursor: pointer;
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.1);
            position: relative;
            overflow: hidden;
        }

        .glass-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 40px 0 rgba(31, 38, 135, 0.2);
            background: rgba(255, 255, 255, 0.35);
        }

        /* Блик на стекле */
        .glass-card::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 50%; height: 100%;
            background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.3) 50%, rgba(255,255,255,0) 100%);
            transform: skewX(-25deg);
            transition: left 0.7s;
        }

        .glass-card:hover::before {
            left: 200%;
        }

        .icon-wrapper {
            width: 50px;
            height: 50px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 20px;
            background: rgba(255, 255, 255, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.6);
        }

        .glass-card h3 {
            color: #2c3e50;
            font-size: 1.4rem;
            margin-bottom: 8px;
        }

        .glass-card p {
            color: #576574;
            font-size: 0.95rem;
            line-height: 1.5;
        }
    </style>
</head>
<body>

    <div id="chaos-screen">
        <button class="breathe-btn" onclick="startMeditation()">Clear my mind</button>
        </div>

    <div id="main-app">
        <section class="hero">
            <h1>Mindful Time</h1>
            <p>Select your state of mind</p>
        </section>

        <div class="grid">
            <div class="glass-card">
                <div class="icon-wrapper">🌙</div>
                <h3>Sleep</h3>
                <p>Deep rest, recovery, and preparation for a peaceful night.</p>
            </div>

            <div class="glass-card">
                <div class="icon-wrapper">🍃</div>
                <h3>Calm</h3>
                <p>Release anxiety and stress. Return to your natural balance.</p>
            </div>

            <div class="glass-card">
                <div class="icon-wrapper">🧘‍♀️</div>
                <h3>Focus</h3>
                <p>Ground yourself in the present moment. Scan your body.</p>
            </div>

            <div class="glass-card">
                <div class="icon-wrapper">✨</div>
                <h3>Emotion</h3>
                <p>Cultivate confidence, joy, and let go of negative feelings.</p>
            </div>
        </div>
    </div>

    <script>
        // Список рутинных задач для анимации
        const tasks = ["Unread Emails (42)", "Project Deadline", "Call Mom", "Pay Bills", "Client Meeting", "Buy Groceries", "Fix Bugs", "Workout", "Slack Messages"];
        const chaosScreen = document.getElementById('chaos-screen');

        // Рандомно раскидываем задачи по экрану
        tasks.forEach(taskText => {
            const bubble = document.createElement('div');
            bubble.className = 'task-bubble';
            bubble.innerText = taskText;
            
            // Случайная позиция (избегаем центра, где кнопка)
            bubble.style.left = Math.random() * 80 + 10 + '%';
            bubble.style.top = Math.random() * 80 + 10 + '%';
            
            // Задаем случайное направление разлета (переменные для CSS)
            const tx = (Math.random() - 0.5) * 1000 + 'px';
            const ty = (Math.random() - 0.5) * 1000 + 'px';
            bubble.style.setProperty('--tx', tx);
            bubble.style.setProperty('--ty', ty);

            // Небольшая случайная анимация пока они висят
            bubble.style.transform = `translate(${Math.random()*20-10}px, ${Math.random()*20-10}px)`;

            chaosScreen.appendChild(bubble);
        });

        // Функция запуска анимации
        function startMeditation() {
            // 1. Рассеиваем задачи
            const bubbles = document.querySelectorAll('.task-bubble');
            bubbles.forEach(b => b.classList.add('scattered'));

            // 2. Скрываем кнопку
            document.querySelector('.breathe-btn').style.opacity = '0';

            // 3. Плавно убираем экран хаоса и показываем интерфейс
            setTimeout(() => {
                chaosScreen.style.opacity = '0';
                chaosScreen.style.visibility = 'hidden';
                
                const app = document.getElementById('main-app');
                app.style.opacity = '1';
                app.style.transform = 'scale(1)';
            }, 600);
        }
    </script>

</body>
</html>