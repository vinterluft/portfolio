<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Caveat:wght@400..700&family=Crafty+Girls&family=Indie+Flower&family=Lilex:ital,wght@0,100..700;1,100..700&family=Playpen+Sans:wght@100..800&family=Yarndings+12&display=swap"
        rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.15/dist/gsap.min.js"></script>
    <title>portfolio - greatname.net</title>
    <link rel="shortcut icon" href="images/coliseum.svg" type="image/x-icon">
    <link rel="stylesheet" href="resources/stylesheet.css">
    <script src="resources/landing.js" defer></script>
    <script src="resources/footer.js" defer></script>
    <script src="resources/button.js" defer></script>
</head>

<body class="min-h-screen flex flex-col items-center px-2 sm:px-4 md:px-6 lg:px-8 overflow-x-hidden">
    <header class="w-full flex justify-center">
        <nav>
            <h1
                class="mt-6 sm:mt-8 2xl:mt-12 lilex text-3xl sm:text-4xl md:text-5xl lg:text-5xl 2xl:text-6xl pr-10 sm:pr-14 lg:pr-0">
                great<span
                    class="playpen-sans relative inline-block origin-bottom-left rotate-12 primary-color">name<span
                        class="ml-0.5 sm:ml-1 light-color">.</span><span id="swinger"
                        class="light-color absolute left-full top-0 origin-bottom-left">net</span></span>
            </h1>
        </nav>
    </header>

    <main
        class="mt-10 sm:mt-14 md:mt-16 lg:mt-10 2xl:mt-24 flex-1 w-full max-w-full sm:max-w-2xl md:max-w-4xl lg:max-w-5xl 2xl:max-w-7xl flex flex-col items-center justify-center">
        <h2 class="caveat text-4xl sm:text-5xl md:text-5xl lg:text-5xl 2xl:text-6xl text-center">Hi, I'm Leon</h2>
        <h3
            class="indie-flowers text-2xl sm:text-3xl md:text-3xl lg:text-3xl 2xl:text-4xl mt-1 sm:mt-2 primary-color text-center">
            "vinterluft"
        </h3>

        <p
            class="mt-10 sm:mt-14 md:mt-16 lg:mt-20 lilex text-sm sm:text-base md:text-lg lg:text-lg 2xl:text-xl text-center w-full sm:max-w-lg md:max-w-2xl lg:max-w-3xl 2xl:max-w-4xl leading-relaxed">
            I'm 18 years old and studying. I like dinosaurs, games, and aquariums.
        </p>

        <a href="/projects" class="mt-14 sm:mt-18 md:mt-24 lg:mt-30 inline-block p-2 lilex">
            <span
                class="btn inline-block border-2 px-4 py-2.5 sm:py-3 text-sm sm:text-base lg:text-base 2xl:text-lg text-center">take
                me to
                the projects</span>
        </a>
        <p
            class="mt-2 2xl:mt-4 lilex text-xs sm:text-xs md:text-sm lg:text-sm 2xl:text-base text-center alert tracking-widest uppercase">
            Under construction
        </p>
    </main>

    <footer
        class="w-full py-6 2xl:py-10 px-2 flex flex-col items-center gap-3 sm:gap-2 2xl:gap-3 lilex text-xs sm:text-xs lg:text-sm 2xl:text-base text-center">
        <nav class="flex flex-wrap justify-center gap-4 sm:gap-6 2xl:gap-8">
            <a href="https://github.com/vinterluft" class="group" target="_blank"><span
                    class="yarndings mr-1">h</span><span class="group-hover:underline">GitHub</span></a>
            <a href="https://www.tiktok.com/@vinterluft" class="group" target="_blank"><span
                    class="yarndings mr-1">c</span><span class="group-hover:underline">TikTok</span></a>
            <a href="https://discord.com/users/635704880664805386" class="group" target="_blank"><span
                    class="yarndings mr-1">i</span><span class="group-hover:underline">Discord</span></a>
        </nav>
        <p class="leading-relaxed">&copy; <span id="year"><?= date('Y') ?></span> vinterluft. Under the
            <a href="https://www.gnu.org/licenses/gpl-3.0.html" class="group inline-block" target="_blank"><span
                    class="yarndings mr-1">y</span><span class="group-hover:underline">GPL-3.0 License</span></a>.
        </p>
    </footer>
</body>

</html>