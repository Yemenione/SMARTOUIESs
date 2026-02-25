<x-layout>
    <x-slot:title>About Us | Smartouies.fr</x-slot:title>

    <!-- Hero Section -->
    <div class="w-full max-w-[1200px] mx-auto px-6 py-16 md:py-24">
        <div class="flex flex-col md:flex-row items-center gap-12">
            <div class="flex-1 space-y-6">
                <h1 class="text-slate-900 dark:text-white text-5xl md:text-6xl font-black leading-tight tracking-tight">
                    Innovating the Future of <span class="text-primary">Software</span>
                </h1>
                <p class="text-slate-600 dark:text-slate-400 text-lg leading-relaxed max-w-xl">
                    At Smartouies.fr, we blend creativity with technical excellence to build custom digital solutions that scale. We are a team of dreamers and doers committed to your success.
                </p>
                <div class="flex gap-4">
                    <button class="bg-primary text-white px-8 py-4 rounded-lg font-bold hover:bg-blue-700 transition-colors shadow-lg shadow-blue-100 dark:shadow-none">Meet the Team</button>
                    <button class="border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white px-8 py-4 rounded-lg font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">Our Process</button>
                </div>
            </div>
            <div class="flex-1 w-full h-[400px] bg-slate-100 dark:bg-slate-800 rounded-2xl overflow-hidden relative shadow-2xl">
                <img alt="Team collaborating in a modern office" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAt4K5fXj7T_Lze_x5_uIWxghmqbdq40sUvrx8MxMjRCe0wHCHi8AnmaEE0w1F_VMV5ZWo9Bfm1UvyfSJFk66C7ufTbBQ7NU1s-oaS9p9yZOZ6WU5VMi55A6JQr2R776DFsC1vVGEcmcbynYiZ658a_Q5apohVXuGTIthTdH-2J7bI8M_EH27l6N5oDAwcXEox7gKSzJcivema9QBiVKEXuhi2wMruRGrE1AqJczmk3i41L7jza6YjLcex6nEtNzKZG5S7YOhxzyZU"/>
            </div>
        </div>
    </div>

    <!-- Values Section -->
    <section class="w-full bg-white dark:bg-slate-900/50 py-24 border-y border-slate-100 dark:border-slate-800">
        <div class="max-w-[1200px] mx-auto px-6">
            <div class="flex flex-col gap-16">
                <div class="text-center max-w-2xl mx-auto space-y-4">
                    <h2 class="text-primary font-bold tracking-widest uppercase text-sm">Our Core Values</h2>
                    <h3 class="text-slate-900 dark:text-white text-4xl font-bold">Driving Digital Transformation</h3>
                    <p class="text-slate-600 dark:text-slate-400">Our core principles guide every line of code we write and every pixel we design.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="flex flex-col p-10 rounded-2xl bg-white dark:bg-slate-800/40 border border-slate-100 dark:border-slate-700 shadow-soft hover:border-primary/30 transition-all group">
                        <div class="bg-blue-50 dark:bg-primary/10 text-primary w-14 h-14 rounded-xl flex items-center justify-center mb-8 group-hover:bg-primary group-hover:text-white transition-colors">
                            <span class="material-symbols-outlined text-2xl">lightbulb</span>
                        </div>
                        <h4 class="text-slate-900 dark:text-white text-xl font-bold mb-4">Innovation First</h4>
                        <p class="text-slate-500 dark:text-slate-400 leading-relaxed">Leveraging cutting-edge technologies to stay ahead of the digital curve and deliver future-proof solutions.</p>
                    </div>
                    <div class="flex flex-col p-10 rounded-2xl bg-white dark:bg-slate-800/40 border border-slate-100 dark:border-slate-700 shadow-soft hover:border-primary/30 transition-all group">
                        <div class="bg-blue-50 dark:bg-primary/10 text-primary w-14 h-14 rounded-xl flex items-center justify-center mb-8 group-hover:bg-primary group-hover:text-white transition-colors">
                            <span class="material-symbols-outlined text-2xl">groups</span>
                        </div>
                        <h4 class="text-slate-900 dark:text-white text-xl font-bold mb-4">Client-Centric</h4>
                        <p class="text-slate-500 dark:text-slate-400 leading-relaxed">Your business goals are our primary focus. We build partnerships, not just software products.</p>
                    </div>
                    <div class="flex flex-col p-10 rounded-2xl bg-white dark:bg-slate-800/40 border border-slate-100 dark:border-slate-700 shadow-soft hover:border-primary/30 transition-all group">
                        <div class="bg-blue-50 dark:bg-primary/10 text-primary w-14 h-14 rounded-xl flex items-center justify-center mb-8 group-hover:bg-primary group-hover:text-white transition-colors">
                            <span class="material-symbols-outlined text-2xl">verified_user</span>
                        </div>
                        <h4 class="text-slate-900 dark:text-white text-xl font-bold mb-4">Quality Assured</h4>
                        <p class="text-slate-500 dark:text-slate-400 leading-relaxed">Rigorous testing, clean architecture, and best-in-class security practices integrated into every stage.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="w-full bg-slate-50 dark:bg-background-dark py-24 border-t border-slate-200 dark:border-slate-800">
        <div class="max-w-[1200px] mx-auto px-6">
            <div class="flex justify-between items-end mb-16">
                <div>
                    <h2 class="text-slate-900 dark:text-white text-4xl font-bold">Meet the Experts</h2>
                    <p class="text-slate-600 dark:text-slate-400 mt-4 text-lg">The brilliant minds behind our digital excellence.</p>
                </div>
                <button class="hidden md:block text-primary font-bold hover:underline">Join Our Team →</button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Team Member 1 -->
                <div class="bg-white dark:bg-slate-900 rounded-xl overflow-hidden shadow-sm group border border-slate-100 dark:border-slate-800">
                    <div class="aspect-[4/5] relative overflow-hidden bg-slate-50 dark:bg-slate-800">
                        <img alt="Executive team member" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBYwX2A0VED486f9w3GEU8MUqrqrSkP3pp9NeNpIM9IJEuRN5WDLfjk1UmIvpcHpVUh84WpL7USJ9bWGFXHm1KDB7d2-Y2NYfDnUy8nv4c_dlt0FvDs2DusizLNjak1fb7ELUwa9GmhzgIRACjtDLNu2N1eAJWcUwqn0RpP2Y2frUEM_Kkub7fo5d_0JY35ldPvJIcOJR0uip8NWjhbMQIkpGDMQ4WvoWvAtmueswMI2RCbnc1DUEJFmuj-9Ja7YGPoYzKxCp0udco"/>
                    </div>
                    <div class="p-6 text-center">
                        <h4 class="text-slate-900 dark:text-white font-bold text-lg">Thomas Rousseau</h4>
                        <p class="text-primary text-sm font-semibold mb-4">Founder & CEO</p>
                    </div>
                </div>
                <!-- Team Member 2 -->
                <div class="bg-white dark:bg-slate-900 rounded-xl overflow-hidden shadow-sm group border border-slate-100 dark:border-slate-800">
                    <div class="aspect-[4/5] relative overflow-hidden bg-slate-50 dark:bg-slate-800">
                        <img alt="Creative lead" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCcINi2iWsPwDn1oAnHDgGaB51aIyPtmK-ZC2Qp8pLtuDUDaaJ8LTnZtU2OGBVfzNm-WPTFQ-YUsMMTXGC5OiTxSMGxrxw8yB3VyUPAJHHh1XUafYkXiC-i_dwnvb-8ZXpOi9qqCmJWdY1t2vXDYs1Q1jTrTEsDIUHJB8nQzpBN1fUiayoRUjbSyujBvoUzdsUD_xuqmD384m_Ks6KKycs23ltobdQ8beMluOETP6P-4YJvmrYYvvUaIjBXzgfBPg7dIXuC6GORJxQ"/>
                    </div>
                    <div class="p-6 text-center">
                        <h4 class="text-slate-900 dark:text-white font-bold text-lg">Sarah Jenkins</h4>
                        <p class="text-primary text-sm font-semibold mb-4">Lead Designer</p>
                    </div>
                </div>
                <!-- Team Member 3 -->
                <div class="bg-white dark:bg-slate-900 rounded-xl overflow-hidden shadow-sm group border border-slate-100 dark:border-slate-800">
                    <div class="aspect-[4/5] relative overflow-hidden bg-slate-50 dark:bg-slate-800">
                        <img alt="Technical director" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAMO-YIgJP67rJahQV8byOWH1gIMwDqbNNh261qhwIizMFtG03vu8nobgfR6xpLfEKNuOO5La91Vza9tRPz3sQ1yPRqSB9Q5tjje2kTyLYhMyIixQJ2s7Sf7FDMa8b_QU7Ssqfc0RIBncUY4-taLJtTD7VaSAt97nCsTWPvveIds_wznXs0yYXyAGnRhwZxwLQUJkUxA018gHlNknXIw_fzOdSDLLJU077bcrknUzMwHBS9UO4WodMOsXRSp_RpFhxCDQ2lJLpUv7g"/>
                    </div>
                    <div class="p-6 text-center">
                        <h4 class="text-slate-900 dark:text-white font-bold text-lg">Marc Dubois</h4>
                        <p class="text-primary text-sm font-semibold mb-4">CTO</p>
                    </div>
                </div>
                <!-- Team Member 4 -->
                <div class="bg-white dark:bg-slate-900 rounded-xl overflow-hidden shadow-sm group border border-slate-100 dark:border-slate-800">
                    <div class="aspect-[4/5] relative overflow-hidden bg-slate-50 dark:bg-slate-800">
                        <img alt="Development lead" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBlHnR9iVW99cMJCSIoCXGx2xizS3uTk2enOz8AIf5K-VNwMxvx5TJ7GsahPNvbr79aNgzh7uzn73gxV6hhTY2c6FOnwA2dgHsASNQQFycFa-8gfBw0TYaQcsS09wG3fxPHbCimyqpraq7clAbC5bK5xXxlYka3XGjds7gu6ekqRHhHPfsS8XwIPtWAUFurQXLKcyvboVaeRpB08asXbwjtrLOJ-v9rYP1dBvEGom5Vcbw4MR9zgZlFSb7L_DQxq3MmEHafZ7GvKYA"/>
                    </div>
                    <div class="p-6 text-center">
                        <h4 class="text-slate-900 dark:text-white font-bold text-lg">Elena Petrova</h4>
                        <p class="text-primary text-sm font-semibold mb-4">Lead Developer</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layout>
