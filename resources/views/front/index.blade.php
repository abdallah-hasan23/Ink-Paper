<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Source+Serif+4:wght@400;600;700&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-error-container": "#93000a",
                        "on-primary": "#ffffff",
                        "inverse-on-surface": "#f1f1f1",
                        "tertiary-container": "#a15100",
                        "outline": "#7b7487",
                        "tertiary-fixed-dim": "#ffb784",
                        "on-secondary-fixed-variant": "#474746",
                        "on-primary-fixed": "#25005a",
                        "inverse-primary": "#d2bbff",
                        "surface-variant": "#e2e2e2",
                        "on-tertiary-fixed-variant": "#713700",
                        "outline-variant": "#ccc3d8",
                        "secondary-fixed": "#e5e2e1",
                        "on-secondary": "#ffffff",
                        "on-surface-variant": "#4a4455",
                        "primary": "#630ed4",
                        "secondary": "#5f5e5e",
                        "on-secondary-fixed": "#1c1b1b",
                        "on-primary-fixed-variant": "#5a00c6",
                        "surface-container-lowest": "#ffffff",
                        "surface-tint": "#732ee4",
                        "surface-container-low": "#f3f3f3",
                        "on-primary-container": "#ede0ff",
                        "secondary-fixed-dim": "#c8c6c5",
                        "surface": "#f9f9f9",
                        "error": "#ba1a1a",
                        "inverse-surface": "#2f3131",
                        "tertiary": "#7d3d00",
                        "surface-container": "#eeeeee",
                        "surface-bright": "#f9f9f9",
                        "on-tertiary-container": "#ffe0cd",
                        "secondary-container": "#e2dfde",
                        "surface-container-high": "#e8e8e8",
                        "on-background": "#1a1c1c",
                        "on-surface": "#1a1c1c",
                        "primary-fixed-dim": "#d2bbff",
                        "primary-fixed": "#eaddff",
                        "surface-container-highest": "#e2e2e2",
                        "surface-dim": "#dadada",
                        "error-container": "#ffdad6",
                        "on-tertiary": "#ffffff",
                        "on-error": "#ffffff",
                        "tertiary-fixed": "#ffdcc6",
                        "on-secondary-container": "#636262",
                        "background": "#f9f9f9",
                        "primary-container": "#7c3aed",
                        "on-tertiary-fixed": "#301400"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "margin-mobile": "1rem",
                        "container-max": "1200px",
                        "gutter": "1.5rem",
                        "article-max": "720px",
                        "section-gap": "4rem"
                    },
                    "fontFamily": {
                        "body-lg": ["Source Serif 4"],
                        "ui-button": ["Inter"],
                        "display-lg": ["Source Serif 4"],
                        "headline-md": ["Source Serif 4"],
                        "body-md": ["Source Serif 4"],
                        "display-lg-mobile": ["Source Serif 4"],
                        "metadata": ["Inter"],
                        "ui-label": ["Inter"]
                    },
                    "fontSize": {
                        "body-lg": ["20px", {
                            "lineHeight": "1.6",
                            "fontWeight": "400"
                        }],
                        "ui-button": ["16px", {
                            "lineHeight": "1",
                            "letterSpacing": "0.02em",
                            "fontWeight": "600"
                        }],
                        "display-lg": ["48px", {
                            "lineHeight": "1.2",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "headline-md": ["32px", {
                            "lineHeight": "1.3",
                            "fontWeight": "600"
                        }],
                        "body-md": ["18px", {
                            "lineHeight": "1.6",
                            "fontWeight": "400"
                        }],
                        "display-lg-mobile": ["32px", {
                            "lineHeight": "1.2",
                            "fontWeight": "700"
                        }],
                        "metadata": ["12px", {
                            "lineHeight": "1.4",
                            "fontWeight": "400"
                        }],
                        "ui-label": ["14px", {
                            "lineHeight": "1.4",
                            "letterSpacing": "0.01em",
                            "fontWeight": "500"
                        }]
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        body {
            background-color: #f9f9f9;
            color: #1a1c1c;
        }
    </style>
</head>

<body class="font-body-md text-body-md selection:bg-primary-fixed selection:text-on-primary-fixed">
    <!-- TopNavBar -->
    <header class="fixed top-0 z-50 w-full bg-surface border-b border-outline-variant">
        <div class="flex justify-between items-center w-full px-gutter max-w-container-max mx-auto h-16">
            <div class="flex items-center gap-8">
                <a class="font-display-lg-mobile text-display-lg-mobile font-bold text-on-surface" href="#">Ink
                    &amp; Paper</a>
                <nav class="hidden md:flex items-center gap-6">
                    <a class="text-primary font-bold border-b-2 border-primary pb-1 font-ui-label text-ui-label hover:text-primary transition-colors duration-200"
                        href="#">Feed</a>
                    <a class="text-on-surface-variant font-medium font-ui-label text-ui-label hover:text-primary transition-colors duration-200"
                        href="#">Authors</a>
                    <a class="text-on-surface-variant font-medium font-ui-label text-ui-label hover:text-primary transition-colors duration-200"
                        href="#">Dashboard</a>
                </nav>
            </div>
            <div class="flex items-center gap-4">
                <div
                    class="hidden lg:flex items-center bg-surface-container border border-outline-variant rounded-full px-4 py-1.5 gap-2">
                    <span class="material-symbols-outlined text-secondary" data-icon="search">search</span>
                    <input class="bg-transparent border-none focus:ring-0 text-ui-label font-ui-label w-48"
                        placeholder="Search..." type="text" />
                </div>
                <div class="flex items-center gap-2">
                    <button
                        class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full transition-all">
                        <span class="material-symbols-outlined" data-icon="notifications">notifications</span>
                    </button>
                    <button
                        class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full transition-all">
                        <span class="material-symbols-outlined" data-icon="bookmark">bookmark</span>
                    </button>
                    <button
                        class="ml-2 bg-primary-container text-on-primary px-6 py-2 rounded-lg font-ui-button text-ui-button hover:opacity-90 active:scale-95 transition-all">
                        Create Post
                    </button>
                    <div class="ml-2 w-8 h-8 rounded-full overflow-hidden border border-outline-variant">
                        <img alt="User Avatar" class="w-full h-full object-cover"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAzK4lqFrJCFdA1EXa9IV2QY0yicoPsRMbYZIPeIFI4M3WjDJS_GawbISHmPBNBITs0BpleutqRjcbI8Iq_C2F2--xVX98EdGYQn9ZPi9WLFmuYXf2uUjQ0qHj2nDd8GoiJ5EvAaTf2zzUF6P-WiP3SK4ql18K5Kz2-CU9Q4GUQiH_P9zh_Cx6FTp9rONYvavs0wKg7oMitLHuhrwEKoFveTvBm3cdWAhZSIboecNWEJGy49lHJOBy3XdxSV2kDVEQVw1p_WhBC5xrS" />
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- Main Content Layout -->
    <main class="pt-24 pb-section-gap max-w-container-max mx-auto px-gutter grid grid-cols-1 md:grid-cols-12 gap-8">
        <!-- Left Sidebar: Navigation & Tags -->
        <aside class="hidden md:block md:col-span-2 space-y-8">
            <div class="space-y-4">
                <h3 class="font-ui-label text-ui-label uppercase tracking-widest text-secondary font-bold">Discover</h3>
                <ul class="space-y-2">
                    <li><a class="flex items-center gap-3 text-primary font-bold font-ui-label text-ui-label py-1"
                            href="#"><span class="material-symbols-outlined" data-weight="fill"
                                style="font-variation-settings: 'FILL' 1;">explore</span>Explore</a></li>
                    <li><a class="flex items-center gap-3 text-on-surface-variant hover:text-primary transition-colors font-ui-label text-ui-label py-1"
                            href="#"><span class="material-symbols-outlined">trending_up</span>Popular</a></li>
                    <li><a class="flex items-center gap-3 text-on-surface-variant hover:text-primary transition-colors font-ui-label text-ui-label py-1"
                            href="#"><span class="material-symbols-outlined">history</span>Recent</a></li>
                </ul>
            </div>
            <div class="space-y-4">
                <h3 class="font-ui-label text-ui-label uppercase tracking-widest text-secondary font-bold">Your Tags
                </h3>
                <div class="flex flex-wrap gap-2">
                    <a class="px-3 py-1 bg-surface-container border border-outline-variant rounded-full font-metadata text-metadata hover:bg-outline-variant transition-colors"
                        href="#">#Development</a>
                    <a class="px-3 py-1 bg-surface-container border border-outline-variant rounded-full font-metadata text-metadata hover:bg-outline-variant transition-colors"
                        href="#">#DesignSystems</a>
                    <a class="px-3 py-1 bg-surface-container border border-outline-variant rounded-full font-metadata text-metadata hover:bg-outline-variant transition-colors"
                        href="#">#Minimalism</a>
                    <a class="px-3 py-1 bg-surface-container border border-outline-variant rounded-full font-metadata text-metadata hover:bg-outline-variant transition-colors"
                        href="#">#Typography</a>
                    <a class="px-3 py-1 bg-surface-container border border-outline-variant rounded-full font-metadata text-metadata hover:bg-outline-variant transition-colors"
                        href="#">#Future</a>
                </div>
            </div>
        </aside>
        <!-- Center Feed -->
        <section class="col-span-1 md:col-span-7 space-y-12">
            <!-- Featured Article (Bento Style) -->
            <article
                class="group border border-outline-variant rounded-xl overflow-hidden bg-white hover:border-primary transition-colors duration-300">
                <div class="aspect-[16/9] overflow-hidden">
                    <img alt=""
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                        data-alt="A macro photograph of high-quality cream-colored paper with deep black ink strokes, showcasing fine texture and professional calligraphy. The lighting is soft and cinematic, casting gentle shadows that emphasize the physical depth of the ink on the page. The overall aesthetic is minimalist and sophisticated, representing a premium editorial experience with high contrast and clarity."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBBFBSyj6CkyvBOD_SRQ5A-cSY1Cdw5WCfpcpMbK6wt1gNKpKVEBIHZC_rRMCEvC8iTE1zTEYRtsP81jrHP0bo9ffojhdYOzgAhgs1Cz0q8QFqa0nSD_IfSMhW9ztTCe15twvtGHZkIn0PtjzGAqIbQpqDXsAI-wV5oooi_CA4cwuHj96Y1K7UbHK1q_5sWUMDjows8tWRxj4iMYvIBUd-ops3T519EOJ6RlLxzk1jn0Wtk_8HWTjpj__S_xDppqNI1tnhqIX3QSUad" />
                </div>
                <div class="p-8 space-y-4">
                    <div class="flex items-center gap-3 font-metadata text-metadata text-secondary">
                        <span
                            class="bg-primary-container text-on-primary px-2 py-0.5 rounded font-bold uppercase tracking-wider">Featured</span>
                        <span>•</span>
                        <span>May 12, 2024</span>
                        <span>•</span>
                        <span>8 min read</span>
                    </div>
                    <h2
                        class="font-headline-md text-headline-md text-on-surface leading-tight group-hover:text-primary transition-colors">
                        The Architecture of Quiet: Why Minimalist Design Wins the Long Game</h2>
                    <p class="text-on-surface-variant font-body-md text-body-md line-clamp-3">In an era of digital
                        noise, the most powerful statement a brand can make is silence. We explore the structural
                        psychology behind 'Paper &amp; Ink' aesthetics and how whitespace drives user focus in SaaS
                        environments.</p>
                    <div class="flex items-center justify-between pt-4 border-t border-outline-variant">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-full bg-surface-container border border-outline-variant overflow-hidden">
                                <img alt="Author" class="w-full h-full object-cover"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDlYHQ2yPKl-Weyq3JRVjhy936Wd9AaAVvFRAHsIQrKrnCv4i5A-cQ6YF0zqrKz1Ma7N9cW9R6NimpSIUyDmkSyzdN0Sf4wwyS7Jf5Iq_UrWBpwB9MPN5QGbUNdxa82Mz2YU2I0GnXGjM6DDPi-mIODcm-LUOTsZb-C7V1GgUyP3AvuztsY0A5OKbR2TsqCVVxpF70-TiHMB2Jsyd2ojVnbA0gj9jJ03QY9BqD7puDZnBBYI5PyKBtwtQiGWMcknmNIjCWUWokSAMSR" />
                            </div>
                            <div>
                                <p class="font-ui-label text-ui-label font-bold text-on-surface">Julian Thorne</p>
                                <p class="font-metadata text-metadata text-secondary">Design Principal</p>
                            </div>
                        </div>
                        <button class="text-primary p-2 rounded-full hover:bg-primary-container/10 transition-colors">
                            <span class="material-symbols-outlined" data-icon="bookmark_add">bookmark_add</span>
                        </button>
                    </div>
                </div>
            </article>
            <!-- Grid of Regular Articles -->
            <div class="grid grid-cols-1 gap-12">
                <!-- Article 2 -->
                <article class="flex flex-col md:flex-row gap-8 group">
                    <div
                        class="w-full md:w-1/3 aspect-video md:aspect-square overflow-hidden rounded-lg border border-outline-variant">
                        <img alt=""
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                            data-alt="A close-up shot of a classic fountain pen resting on an open notebook filled with elegant handwriting. The scene is lit by warm, natural afternoon sunlight coming through a nearby window, creating long, soft shadows. The paper has a subtle grain, and the ink appears rich and saturated, embodying an atmosphere of intellectual focus and traditional craftsmanship."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAtSx0MXlyyHL9GDHEXpmVuFjybH99-q36c7QJTv0fLQwy0bb3eBj178Az7BSSJoknhXuC_7o1TO5kPZgkPkWw6yJq4AsDaf1guCajS-XLG4CGZQdWf_DqrRyYz2887catDIoVg0ESyyurHoHI12XjIlwQkmpdearKFbgD7sR0iEuiBjHsf9_eLT9hloE9e0ZMvny6jI2TH7fAujx5JzCyOoevEgM56_cZpD7VBzsm-j99FpzfXdYfrGKV6LuXD0wvmX0mRJnCkKLyF" />
                    </div>
                    <div class="w-full md:w-2/3 space-y-3">
                        <div class="flex items-center gap-2 font-metadata text-metadata text-secondary">
                            <span class="text-primary font-bold">Typography</span>
                            <span>•</span>
                            <span>May 10, 2024</span>
                        </div>
                        <h3
                            class="font-headline-md text-[24px] leading-snug text-on-surface group-hover:text-primary transition-colors">
                            The Resurgence of Serif Fonts in High-Contrast Digital Interfaces</h3>
                        <p class="text-on-surface-variant font-body-md text-body-md line-clamp-2">How modern
                            high-resolution displays are bringing back the elegance of the serif, and why readability is
                            the new luxury.</p>
                        <div class="flex items-center gap-3 pt-2">
                            <p class="font-ui-label text-ui-label text-on-surface font-medium">Elena Vance</p>
                            <span class="text-secondary text-metadata">•</span>
                            <span class="text-secondary font-metadata text-metadata">5 min read</span>
                        </div>
                    </div>
                </article>
                <!-- Article 3 -->
                <article class="flex flex-col md:flex-row gap-8 group">
                    <div
                        class="w-full md:w-1/3 aspect-video md:aspect-square overflow-hidden rounded-lg border border-outline-variant">
                        <img alt=""
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                            data-alt="A modern office workspace with a clean, white desk featuring a sleek laptop and a single architectural plant. The wall behind is a neutral grey with a single minimalist poster framed in black. The lighting is bright and even, creating a crisp and professional environment that feels organized and serene. The overall style is modern minimalist with a focus on functional clarity."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAYOfwZva0F3aWqjVIFQtGgNkCRYq1JRNEMXBD0AkUlEEjMZc6s0G8_FIOJqlR7yUPsMAgaN5Mdk12msCp-vZTcDx14FpUnXYFZzVv1Fq6wMmIlqAAKNp2s-nOvKHpc67EHg38exnymuQfAi1za4cPulsSu4YQPqnlXKqR-6_4BuLfVgV-Z0U_Bn-6UOhyvzHxMcXiLf5MAHC1XglUgOp2FIPbALir4i9sBSPPX2gTLdVe1K42tVpGIA3mG6VHeWCvjOQoBYKgFVIAu" />
                    </div>
                    <div class="w-full md:w-2/3 space-y-3">
                        <div class="flex items-center gap-2 font-metadata text-metadata text-secondary">
                            <span class="text-primary font-bold">Productivity</span>
                            <span>•</span>
                            <span>May 08, 2024</span>
                        </div>
                        <h3
                            class="font-headline-md text-[24px] leading-snug text-on-surface group-hover:text-primary transition-colors">
                            Curating Your Digital Canvas: A Guide to Focused Workspaces</h3>
                        <p class="text-on-surface-variant font-body-md text-body-md line-clamp-2">Reducing cognitive
                            load through environmental design. Learn how to strip away the non-essential from your
                            workflow.</p>
                        <div class="flex items-center gap-3 pt-2">
                            <p class="font-ui-label text-ui-label text-on-surface font-medium">Marcus Chen</p>
                            <span class="text-secondary text-metadata">•</span>
                            <span class="text-secondary font-metadata text-metadata">12 min read</span>
                        </div>
                    </div>
                </article>
            </div>
            <div class="pt-8 flex justify-center">
                <button
                    class="px-8 py-3 border border-primary text-primary font-ui-button text-ui-button rounded-lg hover:bg-primary-container/5 transition-all">
                    Load More Stories
                </button>
            </div>
        </section>
        <!-- Right Sidebar: Trending & Who to Follow -->
        <aside class="hidden lg:block lg:col-span-3 space-y-12">
            <!-- Trending Section -->
            <div class="bg-white border border-outline-variant rounded-xl p-6 space-y-6">
                <h3 class="font-headline-md text-[20px] text-on-surface">Trending on Ink</h3>
                <div class="space-y-6">
                    <div class="flex gap-4">
                        <span class="font-display-lg text-secondary opacity-30 leading-none">01</span>
                        <div class="space-y-1">
                            <h4
                                class="font-ui-label text-ui-label font-bold text-on-surface leading-tight hover:text-primary cursor-pointer">
                                The Carbon Cost of AI Writing</h4>
                            <p class="font-metadata text-metadata text-secondary">Tech • 4 min read</p>
                        </div>
                    </div>
                    <div class="flex gap-4 ">
                        <span class="font-display-lg text-secondary opacity-30 leading-none">02</span>
                        <div class="space-y-1">
                            <h4
                                class="font-ui-label text-ui-label font-bold text-on-surface leading-tight hover:text-primary cursor-pointer">
                                Interview: The Poet in the Machine</h4>
                            <p class="font-metadata text-metadata text-secondary">Culture • 15 min read</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <span class="font-display-lg text-secondary opacity-30 leading-none">03</span>
                        <div class="space-y-1">
                            <h4
                                class="font-ui-label text-ui-label font-bold text-on-surface leading-tight hover:text-primary cursor-pointer">
                                Reclaiming Your Time from Algorithms</h4>
                            <p class="font-metadata text-metadata text-secondary">Life • 6 min read</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Who to Follow -->
            <div class="space-y-6">
                <h3 class="font-ui-label text-ui-label uppercase tracking-widest text-secondary font-bold">Recommended
                    Authors</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <img alt="User" class="w-10 h-10 rounded-full object-cover"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuB_bDNza0_XsizBBXy317LgL0ZlmEMBGHRNKyKJQEHUTZshyhzuRibQZzQeQZzBZYYQiReJ2d-IiJwtoIjp6M6rGrrwY37laL6K4BthiktNmgwhd0qebRtgpHmf8yFhbk-tHrPmUa7BNZsDbuhL6IgYwEAUf_kGkv_NiAdgkdMoXonaLJXpkAtuWiOU1uM4o9ZxZjLoB4P657GWFnuaJ4zwrnfXzPwxL1DmQ-hiP1T0i5Tr4yNY1JUGm0wgGbbwqoDe_zItDbBhPO9s" />
                            <div>
                                <p class="font-ui-label text-ui-label font-bold text-on-surface">Sarah Drasner</p>
                                <p class="font-metadata text-metadata text-secondary">Software Engineer</p>
                            </div>
                        </div>
                        <button
                            class="px-3 py-1 border border-on-surface text-on-surface rounded-full font-metadata text-metadata font-bold hover:bg-on-surface hover:text-white transition-all">Follow</button>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <img alt="User" class="w-10 h-10 rounded-full object-cover"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDEbvciYQ2X_kcFKWWe0O2L03yycemd88WyF_ooBIPwvG-WUezMyveSVstWiBM3XBuBVeVDzlceL-_gL4AgUIr6BEBpg3Euz2S2UzZN3b7J0xsam1LeGO1NhpU_0esyYJLMpFBq04g-yrbxML5Mh9hqxz5h5TIJ9P7mJfg6g-cWjvM7qDXLTdmFZBp2k_85lHK2C98M3j3TVo-8bN-Fxw0iZjBGwnUEnXJTIzcuZiKkPQIYxNt5ft8vlUeIg_jxv3WpCbfdLVr_BibE" />
                            <div>
                                <p class="font-ui-label text-ui-label font-bold text-on-surface">David Perell</p>
                                <p class="font-metadata text-metadata text-secondary">Writer &amp; Educator</p>
                            </div>
                        </div>
                        <button
                            class="px-3 py-1 border border-on-surface text-on-surface rounded-full font-metadata text-metadata font-bold hover:bg-on-surface hover:text-white transition-all">Follow</button>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <img alt="User" class="w-10 h-10 rounded-full object-cover"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBn451ZfbDr0Yg1IXraoXumBVLm-GRjvj1ID8YSBo0NiOHTR4h-nTwkze6WtbjRnNOOMDcBV7PVYIEX2ErQLZ5CS0pjQHCWUfvRmnxBdvz8-Vx2EBwEKvXbfHCqrNa1VTMg8U0jzBuUI677uzcLVYBXfX-MGBuqjb8F88PuUlDth4sZu3gUuA2PIYmrVS-QFLFolBrLmvCbiZ1MixmBXlkAL8-XnIM-WJuv7SMkmfwFvY9i6LBBcJEWfjZDfTG8AOPKgzwjZMRCMCdJ" />
                            <div>
                                <p class="font-ui-label text-ui-label font-bold text-on-surface">Alice Wong</p>
                                <p class="font-metadata text-metadata text-secondary">Ethics in Tech</p>
                            </div>
                        </div>
                        <button
                            class="px-3 py-1 border border-on-surface text-on-surface rounded-full font-metadata text-metadata font-bold hover:bg-on-surface hover:text-white transition-all">Follow</button>
                    </div>
                </div>
                <a class="block font-ui-label text-ui-label text-primary font-bold hover:underline"
                    href="#">View all recommendations</a>
            </div>
            <!-- Newsletter Sign Up -->
            <div class="p-6 bg-primary-container rounded-xl text-on-primary space-y-4">
                <h3 class="font-headline-md text-[20px]">The Sunday Edition</h3>
                <p class="font-metadata text-metadata text-on-primary-container">Join 40,000+ creators receiving our
                    weekly digest on design, code, and intentional living.</p>
                <div class="space-y-2">
                    <input
                        class="w-full px-4 py-2 rounded bg-white/10 border border-white/20 text-white placeholder:text-white/60 focus:ring-1 focus:ring-white focus:outline-none"
                        placeholder="email@example.com" type="email" />
                    <button
                        class="w-full py-2 bg-white text-primary font-ui-button text-ui-button rounded hover:bg-opacity-90 transition-all">Subscribe</button>
                </div>
            </div>
        </aside>
    </main>
    <!-- Footer -->
    <footer class="bg-surface border-t border-outline-variant">
        <div
            class="w-full py-section-gap px-gutter max-w-container-max mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex flex-col gap-2 items-center md:items-start">
                <span class="font-headline-md text-headline-md text-on-surface">Ink &amp; Paper</span>
                <p class="font-metadata text-metadata text-secondary">© 2024 Ink &amp; Paper Platform. All rights
                    reserved.</p>
            </div>
            <nav class="flex flex-wrap justify-center gap-8">
                <a class="text-secondary font-metadata text-metadata hover:text-on-surface underline transition-all"
                    href="#">About</a>
                <a class="text-secondary font-metadata text-metadata hover:text-on-surface underline transition-all"
                    href="#">Privacy</a>
                <a class="text-secondary font-metadata text-metadata hover:text-on-surface underline transition-all"
                    href="#">Terms</a>
                <a class="text-secondary font-metadata text-metadata hover:text-on-surface underline transition-all"
                    href="#">API</a>
                <a class="text-secondary font-metadata text-metadata hover:text-on-surface underline transition-all"
                    href="#">Help</a>
            </nav>
            <div class="flex gap-4">
                <button
                    class="p-2 text-secondary hover:text-primary transition-colors focus:outline-none ring-primary"><span
                        class="material-symbols-outlined">alternate_email</span></button>
                <button
                    class="p-2 text-secondary hover:text-primary transition-colors focus:outline-none ring-primary"><span
                        class="material-symbols-outlined">rss_feed</span></button>
            </div>
        </div>
    </footer>
</body>

</html>
