<x-layout>
    <x-slot:title>Portfolio Gallery | Smartouies.fr</x-slot:title>

    <!-- Hero Section -->
    <div class="px-6 md:px-20 lg:px-40 py-12 lg:py-16">
        <div class="mb-12">
            <h1 class="text-slate-900 dark:text-white text-4xl md:text-5xl font-black tracking-tight mb-4">Our Portfolio</h1>
            <p class="text-slate-600 dark:text-slate-400 text-lg max-w-2xl leading-relaxed">
                Explore our latest digital creations. From complex fintech ecosystems to elegant mobile experiences, we turn ideas into production-ready software.
            </p>
        </div>

        <!-- Filters -->
        <div class="flex gap-3 mb-10 overflow-x-auto pb-2 scrollbar-hide">
            <button class="flex h-10 items-center justify-center rounded-full bg-primary text-white px-6 text-sm font-semibold transition-colors shadow-md">
                All Projects
            </button>
            <button class="flex h-10 items-center justify-center rounded-full bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-300 dark:hover:bg-slate-700 px-6 text-sm font-medium transition-colors">
                Mobile Apps
            </button>
            <button class="flex h-10 items-center justify-center rounded-full bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-300 dark:hover:bg-slate-700 px-6 text-sm font-medium transition-colors">
                Web Platforms
            </button>
            <button class="flex h-10 items-center justify-center rounded-full bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-300 dark:hover:bg-slate-700 px-6 text-sm font-medium transition-colors">
                UI/UX Design
            </button>
            <button class="flex h-10 items-center justify-center rounded-full bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-300 dark:hover:bg-slate-700 px-6 text-sm font-medium transition-colors">
                E-commerce
            </button>
        </div>

        <!-- Projects Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Card 1 -->
            <div class="group flex flex-col gap-4">
                <div class="relative overflow-hidden rounded-xl aspect-[16/10] bg-slate-200 dark:bg-slate-800 transition-transform duration-300 group-hover:-translate-y-1">
                    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBA7v235A4Cpc1lmjEB2CXZv6TBF0yutfcp6nG4zYKrvFfKei_HkHYQn1f_mgGejC06w6YIx7auQvsWaCz9FH8ZMGXq2z-JrhgsOvOrXXKIHmBnWEcBRx7QiSNGAiauVYe4Cd0kPSd1HAFNLQDUmUg5-_CgA-CquXactOcR9kJm95MZg70CZcLlOWsgbKnkGW68sKiI1_kO5z76ZNlGUo6Yy8pXi47WPGmvJP0rwJtYKcCsyRhNcw097h96PGByZQ6kx41_hQWYlgI')"></div>
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-all duration-300"></div>
                </div>
                <div class="flex flex-col gap-1">
                    <div class="flex justify-between items-start">
                        <h3 class="text-slate-900 dark:text-white text-xl font-bold group-hover:text-primary transition-colors">Fintech Nexus Dashboard</h3>
                        <span class="bg-primary/10 text-primary text-[10px] uppercase font-bold tracking-widest px-2 py-1 rounded">Web</span>
                    </div>
                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">React, D3.js, Node.js, AWS</p>
                </div>
            </div>
            <!-- Card 2 -->
            <div class="group flex flex-col gap-4">
                <div class="relative overflow-hidden rounded-xl aspect-[16/10] bg-slate-200 dark:bg-slate-800 transition-transform duration-300 group-hover:-translate-y-1">
                    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuC6vIhbzTWUYiX9UaVwkMvQ36cxCX61Vs2FUTsyqaMr2EeQzJ4v_jajSiSb3Uf1QQdhQYrgt5u05i7q5G3Pe1xMZsnOTVsiFtKR-jLB8H6qyIX1eSqaqI7gpLgkVOLNBuTv_-S8MYyzypDt2sNFfqftEWLnUzKXm-Ymkas0XkbQ0vZ7c7H8Sf06Sf6UttoqB0QC_ws7vk3dttn5dT5ZMTw231A3gsGWk7js4gz8NH_Ymdw5Kvm00cLk4HYqsTMK98MEtX4wIx1K0nY')"></div>
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-all duration-300"></div>
                </div>
                <div class="flex flex-col gap-1">
                    <div class="flex justify-between items-start">
                        <h3 class="text-slate-900 dark:text-white text-xl font-bold group-hover:text-primary transition-colors">GourmetGo Mobile</h3>
                        <span class="bg-emerald-500/10 text-emerald-500 text-[10px] uppercase font-bold tracking-widest px-2 py-1 rounded">Mobile</span>
                    </div>
                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">Flutter, Firebase, Google Maps API</p>
                </div>
            </div>
            <!-- Card 3 -->
            <div class="group flex flex-col gap-4">
                <div class="relative overflow-hidden rounded-xl aspect-[16/10] bg-slate-200 dark:bg-slate-800 transition-transform duration-300 group-hover:-translate-y-1">
                    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuA_v_hH-YB9uYDFMhTH-x6__6E0PbywacR-vyPZJEFJ2vIes767C0T-MK2nI-h-pLYSwA3spE2icoHO6qC5_caGVetD32cmaMVSz9Fwj3PUonQeCj4LJuMqDrqT-EgyzeWu_FwB91UIy0OFWjsVd2z5L3ebTtcHxfQALWbdMyJeOq0trDFzxeSxVu4aF8EYTaaMFpsvRQpKmJg-uJo47VgDaiPHpLhhWf3cCgldFCIVto_LHm1U7t56gKQ3zb0BSATJ-vIvFp5P4nM')"></div>
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-all duration-300"></div>
                </div>
                <div class="flex flex-col gap-1">
                    <div class="flex justify-between items-start">
                        <h3 class="text-slate-900 dark:text-white text-xl font-bold group-hover:text-primary transition-colors">Aura Fashion Store</h3>
                        <span class="bg-purple-500/10 text-purple-500 text-[10px] uppercase font-bold tracking-widest px-2 py-1 rounded">Design</span>
                    </div>
                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">Figma, Next.js, Shopify SDK</p>
                </div>
            </div>
            <!-- Card 4 -->
            <div class="group flex flex-col gap-4">
                <div class="relative overflow-hidden rounded-xl aspect-[16/10] bg-slate-200 dark:bg-slate-800 transition-transform duration-300 group-hover:-translate-y-1">
                    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAho0VRwLvmvJY-d2aFMrqlgm24mrbWArEziTcQjwM3VfdaQ0v84JrUIwTyWxQEdmZ3-Ymu3kl8c-CfOnu3wHj-QwvAAUjALF7bgq0ntbjvYV_A_tWx0-5y4PUzjgcOlvAFNw5618JoJzNmSjE1HL1VjZURv9Td6KBeHdb53qGrGMI9kRs10SsqEbwLnfJob6e1kbo8qbSQL2A-S3qpWaX5jtPpfVGLaL2kM-eoqkIGf4arQe2DA60k6c83bkaWYdWIkVw7PonJyR0')"></div>
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-all duration-300"></div>
                </div>
                <div class="flex flex-col gap-1">
                    <div class="flex justify-between items-start">
                        <h3 class="text-slate-900 dark:text-white text-xl font-bold group-hover:text-primary transition-colors">Vitality Health Platform</h3>
                        <span class="bg-primary/10 text-primary text-[10px] uppercase font-bold tracking-widest px-2 py-1 rounded">Web</span>
                    </div>
                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">Vue.js, GraphQL, PostgreSQL</p>
                </div>
            </div>
            <!-- Card 5 -->
            <div class="group flex flex-col gap-4">
                <div class="relative overflow-hidden rounded-xl aspect-[16/10] bg-slate-200 dark:bg-slate-800 transition-transform duration-300 group-hover:-translate-y-1">
                    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCKtNcmBnKbdNg3oYq00bysEWon2PEpOHQbcgnUodFE99FkvDYEiRSgTuxpUBNE_Dzhhr22xiL1VsfbSaRUvIexCi2INEhVcnM9gKffvRoC43_PQYtmejFzHve98rcKDP7K440Yi7Uz-pwfT7Wgw46L3wrOl1un3ufZBEJUK2US-hce13MpQ-X_HtB8_TfJg_SOrY9JLlqr9yq_GivnKfJDj-xbjvr7-ejatt9r9pIgeJr7cy3oeBgJhXyJ0xBMnmvzQZbK3KYz4z4')"></div>
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-all duration-300"></div>
                </div>
                <div class="flex flex-col gap-1">
                    <div class="flex justify-between items-start">
                        <h3 class="text-slate-900 dark:text-white text-xl font-bold group-hover:text-primary transition-colors">SafeVault Crypto Wallet</h3>
                        <span class="bg-emerald-500/10 text-emerald-500 text-[10px] uppercase font-bold tracking-widest px-2 py-1 rounded">Mobile</span>
                    </div>
                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">React Native, Solidity, Web3.js</p>
                </div>
            </div>
            <!-- Card 6 -->
            <div class="group flex flex-col gap-4">
                <div class="relative overflow-hidden rounded-xl aspect-[16/10] bg-slate-200 dark:bg-slate-800 transition-transform duration-300 group-hover:-translate-y-1">
                    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDcLxEHvdVfTYz3qIr3Lsl3KbRbuDXLV6AWQ3BULovf-WXpr_xuySTl9DkIUgMVpNh7RlYeXf78_TwBjCThLZeemRxQYrGdtdSYkfJBobIJc08F5yDoLfHOLbwmOR7dAwZuhpEjxjxHSpd-XABKdOa9ibxGekVGK0AYSxU5brIv-6gEiTYrBisCowNjnrmzLg9DbPihgEeRpR4n_TFmIhTYFA8TdWX0aUbS0FTERhEPKFMKOaPDCweYYaLRL__pLHrWsM1hWBGn5fY')"></div>
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-all duration-300"></div>
                </div>
                <div class="flex flex-col gap-1">
                    <div class="flex justify-between items-start">
                        <h3 class="text-slate-900 dark:text-white text-xl font-bold group-hover:text-primary transition-colors">Lumina Smart Home</h3>
                        <span class="bg-primary/10 text-primary text-[10px] uppercase font-bold tracking-widest px-2 py-1 rounded">Web</span>
                    </div>
                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">Next.js, Tailwind, MQTT Protocol</p>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="mt-24 rounded-2xl bg-slate-100 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-800 p-8 md:p-16 text-center">
            <div class="max-w-3xl mx-auto flex flex-col items-center gap-6">
                <h2 class="text-slate-900 dark:text-white text-3xl md:text-4xl font-black tracking-tight leading-tight">
                    Ready to build your next breakthrough product?
                </h2>
                <p class="text-slate-600 dark:text-slate-400 text-base md:text-lg leading-relaxed">
                    We help visionaries build high-impact software solutions. From initial concept to market launch, we are your strategic technology partner.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 mt-4 w-full sm:w-auto">
                    <a href="/contact" class="bg-primary hover:bg-primary/90 text-white rounded-lg h-14 px-8 text-base font-bold transition-all shadow-xl shadow-primary/25 flex items-center justify-center gap-2">
                        Start Your Project <span class="material-symbols-outlined">arrow_forward</span>
                    </a>
                    <a href="/portfolio" class="bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-900 dark:text-white border border-slate-200 dark:border-slate-700 rounded-lg h-14 px-8 text-base font-bold transition-all flex items-center justify-center">
                        View Case Studies
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layout>
