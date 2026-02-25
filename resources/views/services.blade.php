<x-layout>
    <x-slot:title>Our Services | Smartouies.fr</x-slot:title>

    <!-- Hero Section -->
    <section class="py-16 md:py-24 px-6 md:px-20 lg:px-40">
        <div class="flex flex-col lg:flex-row gap-12 items-center">
            <div class="flex-1 space-y-8">
                <div class="space-y-4">
                    <span class="inline-block px-3 py-1 text-xs font-bold tracking-widest uppercase text-primary bg-primary/10 rounded-full">Our Expertise</span>
                    <h1 class="text-4xl md:text-6xl font-black leading-tight tracking-tight text-slate-900 dark:text-white">
                        Smart Solutions for <br/>Modern Businesses
                    </h1>
                    <p class="text-lg md:text-xl text-slate-600 dark:text-slate-400 max-w-2xl">
                        We transform your ideas into scalable software. From SaaS to mobile apps, we build the future of your digital presence with cutting-edge technologies.
                    </p>
                </div>
                <div class="flex flex-wrap gap-4">
                    <a href="/contact" class="px-8 py-4 bg-primary text-white font-bold rounded-lg shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all">
                        Start Your Project
                    </a>
                    <a href="/portfolio" class="px-8 py-4 bg-slate-200 dark:bg-slate-800 text-slate-900 dark:text-white font-bold rounded-lg hover:bg-slate-300 dark:hover:bg-slate-700 transition-all">
                        View Portfolio
                    </a>
                </div>
            </div>
            <div class="flex-1 w-full">
                <div class="relative aspect-video lg:aspect-square w-full bg-primary/5 rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-800">
                    <img alt="Software development visualization" class="w-full h-full object-cover opacity-80" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCSdPHLxpp--7vKfvMdpo21ZynbBRyPKMms0JWTPEz9lFx_r0ifUr4bzp48dvNngNqWJZu27rN8h9m7YysqmvaWRGN9KJW3M63ZeW1v04yTUsSio015bK7KNaLjpzc9wEZvel4MsssALIIL2rt0b9T9XSeXrt543nnRCeCJdfCE02D-U9z3vfe9cAU-TuUsZjdK_S_Yl-cqfe4MVrMKfEjwWiqBImdjiw9OnszrOB2QgZGdD_n-0HzI2F_eN1_Br-2E0wZ5-dwM2XA"/>
                    <div class="absolute inset-0 bg-gradient-to-tr from-primary/20 to-transparent"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Specific Offerings -->
    <section class="py-20 border-t border-slate-200 dark:border-slate-800 px-6 md:px-20 lg:px-40">
        <div class="mb-12">
            <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Specialized Services</h2>
            <p class="text-slate-600 dark:text-slate-400 mt-2">Expert development tailored to your platform of choice.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- SaaS -->
            <div class="flex flex-col gap-4 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/50 p-8 hover:border-primary/50 transition-colors group">
                <div class="text-primary p-3 bg-primary/10 rounded-lg w-fit group-hover:bg-primary group-hover:text-white transition-colors">
                    <span class="material-symbols-outlined text-3xl">cloud_done</span>
                </div>
                <div class="space-y-2">
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white">SaaS Development</h3>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed">
                        Scalable multi-tenant architectures built for the modern web using React, Node.js, and cloud-native services.
                    </p>
                </div>
            </div>
            <!-- Mobile -->
            <div class="flex flex-col gap-4 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/50 p-8 hover:border-primary/50 transition-colors group">
                <div class="text-primary p-3 bg-primary/10 rounded-lg w-fit group-hover:bg-primary group-hover:text-white transition-colors">
                    <span class="material-symbols-outlined text-3xl">smartphone</span>
                </div>
                <div class="space-y-2">
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white">iOS & Android Apps</h3>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed">
                        Native and cross-platform (Flutter/React Native) mobile experiences designed with performance and UX in mind.
                    </p>
                </div>
            </div>
            <!-- Cloud -->
            <div class="flex flex-col gap-4 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/50 p-8 hover:border-primary/50 transition-colors group">
                <div class="text-primary p-3 bg-primary/10 rounded-lg w-fit group-hover:bg-primary group-hover:text-white transition-colors">
                    <span class="material-symbols-outlined text-3xl">dns</span>
                </div>
                <div class="space-y-2">
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white">Cloud Solutions</h3>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed">
                        Secure and reliable AWS/Azure infrastructure to power your digital ecosystem with 99.9% uptime.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Development Process -->
    <section class="py-20 border-t border-slate-200 dark:border-slate-800 px-6 md:px-20 lg:px-40">
        <div class="text-center mb-16 space-y-4">
            <h2 class="text-3xl md:text-4xl font-bold text-slate-900 dark:text-white">Our Development Process</h2>
            <p class="text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                A streamlined approach from initial idea to market success.
            </p>
        </div>
        <div class="relative grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Connector Line (Desktop Only) -->
            <div class="hidden md:block absolute top-12 left-0 w-full h-0.5 bg-slate-200 dark:bg-slate-800 -z-10"></div>
            <!-- Step 1 -->
            <div class="flex flex-col items-center text-center space-y-4">
                <div class="size-16 rounded-full bg-white dark:bg-slate-900 border-4 border-primary flex items-center justify-center text-primary font-bold text-xl shadow-lg">01</div>
                <div class="space-y-2">
                    <h4 class="font-bold text-lg text-slate-900 dark:text-white">Discovery</h4>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Deep dive into your business goals, target audience, and project requirements.</p>
                </div>
            </div>
            <!-- Step 2 -->
            <div class="flex flex-col items-center text-center space-y-4">
                <div class="size-16 rounded-full bg-white dark:bg-slate-900 border-4 border-slate-200 dark:border-slate-800 flex items-center justify-center text-slate-400 font-bold text-xl">02</div>
                <div class="space-y-2">
                    <h4 class="font-bold text-lg text-slate-900 dark:text-white">Design</h4>
                    <p class="text-sm text-slate-600 dark:text-slate-400">UI/UX prototyping where we visualize the user journey and finalize the look and feel.</p>
                </div>
            </div>
            <!-- Step 3 -->
            <div class="flex flex-col items-center text-center space-y-4">
                <div class="size-16 rounded-full bg-white dark:bg-slate-900 border-4 border-slate-200 dark:border-slate-800 flex items-center justify-center text-slate-400 font-bold text-xl">03</div>
                <div class="space-y-2">
                    <h4 class="font-bold text-lg text-slate-900 dark:text-white">Development</h4>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Agile sprints building robust code, with regular updates and quality assurance.</p>
                </div>
            </div>
            <!-- Step 4 -->
            <div class="flex flex-col items-center text-center space-y-4">
                <div class="size-16 rounded-full bg-white dark:bg-slate-900 border-4 border-slate-200 dark:border-slate-800 flex items-center justify-center text-slate-400 font-bold text-xl">04</div>
                <div class="space-y-2">
                    <h4 class="font-bold text-lg text-slate-900 dark:text-white">Launch</h4>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Deployment and post-launch support to ensure your product performs perfectly.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section class="py-20 px-6 md:px-20 lg:px-40">
        <div class="bg-primary rounded-2xl p-8 md:p-16 text-center text-white space-y-8 relative overflow-hidden">
            <!-- Abstract Pattern Background -->
            <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 24px 24px;"></div>
            <h2 class="text-3xl md:text-5xl font-black relative z-10">Ready to build your next big thing?</h2>
            <p class="text-lg md:text-xl text-primary-100/90 max-w-2xl mx-auto relative z-10">
                Join 50+ companies that trusted Smartouies to deliver their digital transformation.
            </p>
            <div class="relative z-10">
                <a href="/contact" class="inline-block bg-white text-primary px-10 py-4 rounded-lg font-black text-lg shadow-xl hover:bg-slate-50 transition-colors">
                    Get a Free Consultation
                </a>
            </div>
        </div>
    </section>
</x-layout>
