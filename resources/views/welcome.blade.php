<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>HOMEPAGE</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Newsreader:wght@400;600;700&family=Space+Grotesk:wght@400;500;600&display=swap" rel="stylesheet">
        <script>
            (() => {
                const stored = localStorage.getItem('studenthub-theme');
                const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                document.documentElement.dataset.theme = stored || (prefersDark ? 'dark' : 'light');
            })();
        </script>

        <style>
            :root {
                --bg: #f2f6ff;
                --bg-deeper: #e2ebff;
                --ink: #0b1b33;
                --muted: #4b5a73;
                --accent: #1d4fbf;
                --accent-soft: rgba(29, 79, 191, 0.15);
                --warm: #2b5bd6;
                --card: #ffffff;
                --border: rgba(11, 27, 51, 0.15);
                --shadow: 0 28px 60px -40px rgba(11, 27, 51, 0.55);
                --surface: rgba(255, 255, 255, 0.85);
            }

            [data-theme="dark"] {
                --bg: #0a1224;
                --bg-deeper: #121c36;
                --ink: #eef3ff;
                --muted: #a3b2d1;
                --accent: #3f6df6;
                --accent-soft: rgba(63, 109, 246, 0.18);
                --warm: #6b8cff;
                --card: #111b34;
                --border: rgba(255, 255, 255, 0.14);
                --shadow: 0 30px 70px -45px rgba(0, 0, 0, 0.8);
                --surface: rgba(17, 27, 52, 0.9);
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                color: var(--ink);
                font-family: "Space Grotesk", "Segoe UI", sans-serif;
                background:
                    radial-gradient(900px 520px at 86% -10%, var(--accent-soft), transparent 60%),
                    radial-gradient(680px 360px at -10% 20%, rgba(31, 83, 200, 0.18), transparent 60%),
                    linear-gradient(180deg, var(--bg) 0%, var(--bg-deeper) 100%);
                min-height: 100vh;
            }

            .page {
                position: relative;
                overflow: hidden;
                padding: 32px 24px 24px;
            }

            .page::before {
                content: "";
                position: absolute;
                inset: 0;
                background-image:
                    linear-gradient(90deg, rgba(11, 27, 51, 0.08) 1px, transparent 1px),
                    linear-gradient(rgba(11, 27, 51, 0.08) 1px, transparent 1px);
                background-size: 36px 36px;
                opacity: 0.4;
                pointer-events: none;
                mask-image: radial-gradient(circle at 20% 20%, black 35%, transparent 70%);
            }

            .container {
                position: relative;
                max-width: 1100px;
                margin: 0 auto;
                z-index: 1;
            }

            header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                margin-bottom: 56px;
            }

            .brand {
                font-family: "Newsreader", "Times New Roman", serif;
                font-weight: 700;
                font-size: 24px;
                letter-spacing: 0.02em;
            }

            .nav {
                display: flex;
                align-items: center;
                gap: 18px;
                font-size: 14px;
            }

            .nav a {
                text-decoration: none;
                color: var(--muted);
            }

            .nav .cta {
                padding: 10px 18px;
                background: var(--accent);
                color: #fff;
                border-radius: 999px;
                font-weight: 600;
                box-shadow: var(--shadow);
            }

            .theme-toggle {
                padding: 10px 16px;
                border-radius: 999px;
                border: 1px solid var(--border);
                background: var(--surface);
                color: var(--muted);
                font-size: 13px;
                font-weight: 600;
                cursor: pointer;
            }

            .hero {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: 32px;
                align-items: center;
                margin-bottom: 56px;
            }

            .kicker {
                text-transform: uppercase;
                letter-spacing: 0.24em;
                font-size: 12px;
                color: var(--muted);
                margin-bottom: 16px;
            }

            h1 {
                font-family: "Newsreader", "Times New Roman", serif;
                font-size: clamp(32px, 5vw, 56px);
                margin: 0 0 20px;
                line-height: 1.05;
            }

            .hero p {
                margin: 0 0 24px;
                color: var(--muted);
                font-size: 18px;
                line-height: 1.7;
            }

            .hero-actions {
                display: flex;
                flex-wrap: wrap;
                gap: 12px;
            }

            .button {
                text-decoration: none;
                padding: 12px 22px;
                border-radius: 999px;
                font-weight: 600;
                border: 1px solid transparent;
                transition: transform 0.2s ease, box-shadow 0.2s ease;
                display: inline-flex;
                align-items: center;
                gap: 8px;
            }

            .button.primary {
                background: var(--accent);
                color: #fff;
                box-shadow: var(--shadow);
            }

            .button.secondary {
                background: transparent;
                color: var(--accent);
                border-color: var(--accent);
            }

            .hero-card {
                background: var(--card);
                border-radius: 24px;
                padding: 28px;
                border: 1px solid var(--border);
                box-shadow: var(--shadow);
            }

            .hero-card h3 {
                margin: 0 0 16px;
                font-size: 18px;
                font-weight: 600;
            }

            .pill {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 8px 14px;
                border-radius: 999px;
                border: 1px solid var(--border);
                background: #fff;
                margin-bottom: 10px;
                font-size: 14px;
                color: var(--muted);
            }

            .about {
                background: #fff;
                border-radius: 28px;
                padding: 36px;
                border: 1px solid var(--border);
                box-shadow: var(--shadow);
            }

            .about h2 {
                margin: 0 0 16px;
                font-family: "Newsreader", "Times New Roman", serif;
                font-size: 28px;
            }

            .about p {
                margin: 0 0 24px;
                color: var(--muted);
                line-height: 1.8;
                font-size: 16px;
            }

            .roles {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 16px;
            }

            .role-card {
                padding: 18px;
                border-radius: 18px;
                border: 1px solid var(--border);
                background: linear-gradient(180deg, #fff 0%, #fdf6ee 100%);
            }

            .role-card h4 {
                margin: 0 0 8px;
                font-size: 16px;
            }

            .role-card p {
                margin: 0;
                font-size: 14px;
                color: var(--muted);
            }

            footer {
                margin-top: 40px;
                display: flex;
                flex-wrap: wrap;
                justify-content: space-between;
                gap: 12px;
                font-size: 13px;
                color: var(--muted);
            }

            .fade-in {
                animation: rise 0.8s ease forwards;
                opacity: 0;
                transform: translateY(14px);
            }

            .delay-1 { animation-delay: 0.05s; }
            .delay-2 { animation-delay: 0.15s; }
            .delay-3 { animation-delay: 0.25s; }
            .delay-4 { animation-delay: 0.35s; }

            @keyframes rise {
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @media (max-width: 720px) {
                header {
                    flex-direction: column;
                    align-items: flex-start;
                }

                .nav {
                    flex-wrap: wrap;
                }

                .about,
                .about {
                    padding: 28px;
                }
            }
        </style>
    </head>
    <body>
        <div class="page">
            <div class="container">
                <header class="fade-in">
                    <div class="brand">StudentHub</div>
                    <div class="nav">
                        <a href="#about">About</a>
                        <a href="{{ route('announcements.index') }}">Announcements</a>
                        <a href="{{ route('academic-calendar.index') }}">Academic Calendar</a>
                        <a href="{{ route('courses.index') }}">Courses</a>
                        <a href="{{ route('tp-td.index') }}">TP & TD</a>
                        <a href="{{ route('ai.index') }}">AI Assistant</a>
                        <button type="button" class="theme-toggle" data-theme-toggle>
                            <span data-theme-label>Light</span> mode
                        </button>
                        <a href="{{ route('login') }}">Login</a>
                        <a class="cta" href="{{ route('register') }}">Register</a>
                    </div>
                </header>

                <main class="hero">
                    <div class="fade-in delay-1">
                        <div class="kicker">HOMEPAGE</div>
                        <h1>One pedagogical platform, three clear dashboards.</h1>
                        <p>
                            StudentHub connects administrators, professors, and students in a single
                            workspace so schedules, resources, and communication stay aligned from the
                            first login to final evaluation.
                        </p>
                        <div class="hero-actions">
                            <a class="button primary" href="{{ route('register') }}">Create an account</a>
                            <a class="button secondary" href="{{ route('login') }}">Login</a>
                        </div>
                    </div>
                    <div class="hero-card fade-in delay-2">
                        <h3>Dashboards at a glance</h3>
                        <div class="pill">Admin - Manage users, programs, and permissions</div>
                        <div class="pill">Professor - Share lessons and track progress</div>
                        <div class="pill">Student - Learn, submit, and collaborate</div>
                    </div>
                </main>

                <section id="about" class="about fade-in delay-3">
                    <h2>About the platform</h2>
                    <p>
                        This platform is built to keep academic workflows simple and transparent.
                        Each role has its own dedicated dashboard, while shared tools keep everyone
                        connected to the same objectives, deadlines, and learning materials.
                    </p>
                    <div class="roles">
                        <div class="role-card">
                            <h4>Admin Dashboard</h4>
                            <p>Control access, monitor activity, and organize the academic structure.</p>
                        </div>
                        <div class="role-card">
                            <h4>Professor Dashboard</h4>
                            <p>Publish lessons, manage assessments, and guide student progress.</p>
                        </div>
                        <div class="role-card">
                            <h4>Student Dashboard</h4>
                            <p>Stay focused with courses, tasks, and feedback in one place.</p>
                        </div>
                    </div>
                </section>

                <footer class="fade-in delay-4">
                    <span>(c) {{ date('Y') }} StudentHub. All rights reserved.</span>
                    <span>Built for modern learning teams.</span>
                </footer>
            </div>
        </div>

        <script>
            (() => {
                const themeKey = 'studenthub-theme';
                const root = document.documentElement;
                const setTheme = (theme) => {
                    root.dataset.theme = theme;
                    localStorage.setItem(themeKey, theme);
                };

                document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
                    const updateLabel = () => {
                        const isDark = root.dataset.theme === 'dark';
                        const label = button.querySelector('[data-theme-label]');
                        if (label) {
                            label.textContent = isDark ? 'Dark' : 'Light';
                        }
                    };

                    button.addEventListener('click', () => {
                        const next = root.dataset.theme === 'dark' ? 'light' : 'dark';
                        setTheme(next);
                        updateLabel();
                    });

                    updateLabel();
                });
            })();
        </script>
    </body>
</html>
