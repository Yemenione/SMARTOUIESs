<x-layout>
    <x-slot:title>Home | Smartouies.fr</x-slot:title>

    <!-- Hero Section -->
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-24 px-6 md:px-20 lg:px-40 py-12 lg:py-20">
        <div class="flex flex-col gap-8">
            <div class="flex flex-col gap-4">
                <span class="inline-block px-3 py-1 rounded-full bg-primary/10 text-primary text-xs font-bold uppercase tracking-wider w-fit">Software Excellence</span>
                <h1 class="text-slate-900 dark:text-white text-4xl lg:text-6xl font-black leading-tight tracking-tight">
                    Accelerating Your <span class="text-primary">Digital</span> Transformation
                </h1>
                <p class="text-slate-600 dark:text-slate-400 text-lg leading-relaxed max-w-[540px]">
                    Smartouies crafts high-performance apps and custom software solutions tailored to your business needs. We turn complex ideas into seamless digital experiences.
                </p>
            </div>
            <div class="flex flex-wrap gap-4">
                <a href="/services" class="flex min-w-[160px] cursor-pointer items-center justify-center rounded-lg h-12 px-6 bg-primary text-white text-base font-bold transition-all hover:-translate-y-0.5 hover:shadow-lg hover:shadow-primary/20">
                    Our Services
                </a>
                <a href="/portfolio" class="flex min-w-[160px] cursor-pointer items-center justify-center rounded-lg h-12 px-6 bg-slate-200 dark:bg-slate-800 text-slate-900 dark:text-white text-base font-bold transition-all hover:bg-slate-300 dark:hover:bg-slate-700">
                    View Portfolio
                </a>
            </div>
        </div>
        <div class="relative group">
            <div class="absolute -inset-1 bg-gradient-to-r from-primary to-blue-400 rounded-xl blur opacity-25 group-hover:opacity-40 transition duration-1000 group-hover:duration-200"></div>
            <div class="relative w-full aspect-video bg-slate-200 dark:bg-slate-800 rounded-xl overflow-hidden shadow-2xl">
                <div class="w-full h-full bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDjhRPZBIfn836wv6ADzwhmKaYdRlae6m8_EfKzSIj2fMm3otF0XOENzOJ552Mt65S2XLIa2G8o_WLFgXNaORhcbhUyQt3IEA279CWegRpeBDLFpHIMkld0LclVNDDwOpzrlwoR5TI3uzMXro-q3Z8Kt60RbZN02s9PtBK76tfzRG68bNqwYbSrIWWQvPnFP9-jG6CL1eKXi9Q03_XvkwMCtVY6G0CQ6SYh26VHNuP_0CYHaEpVf2zEyqw2_l3RIQNRTWT9O_S5KhQ');"></div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="mb-24 px-6 md:px-20 lg:px-40">
        <div class="flex flex-col gap-4 mb-12 text-center md:text-left">
            <h2 class="text-primary text-sm font-bold uppercase tracking-[0.2em]">Our Expertise</h2>
            <h3 class="text-slate-900 dark:text-white text-3xl lg:text-4xl font-bold">Premium Software Services</h3>
            <p class="text-slate-600 dark:text-slate-400 text-lg max-w-[720px]">We deliver cutting-edge technology solutions across multiple domains with a focus on quality and scalability.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- App Development -->
            <div class="group flex flex-col gap-6 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/50 p-8 transition-all hover:border-primary/50 hover:shadow-xl">
                <div class="flex h-14 w-14 items-center justify-center rounded-lg bg-primary/10 text-primary transition-colors group-hover:bg-primary group-hover:text-white">
                    <span class="material-symbols-outlined text-3xl">smartphone</span>
                </div>
                <div class="flex flex-col gap-2">
                    <h4 class="text-slate-900 dark:text-white text-xl font-bold">App Development</h4>
                    <p class="text-slate-600 dark:text-slate-400 leading-normal">Native and cross-platform mobile solutions built with React Native, Swift, and Kotlin for superior performance.</p>
                </div>
                <a href="/services" class="mt-auto flex items-center gap-2 text-primary font-semibold text-sm group-hover:gap-3 transition-all">
                    Learn more <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
            </div>
            <!-- UI/UX Design -->
            <div class="group flex flex-col gap-6 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/50 p-8 transition-all hover:border-primary/50 hover:shadow-xl">
                <div class="flex h-14 w-14 items-center justify-center rounded-lg bg-primary/10 text-primary transition-colors group-hover:bg-primary group-hover:text-white">
                    <span class="material-symbols-outlined text-3xl">architecture</span>
                </div>
                <div class="flex flex-col gap-2">
                    <h4 class="text-slate-900 dark:text-white text-xl font-bold">UI/UX Design</h4>
                    <p class="text-slate-600 dark:text-slate-400 leading-normal">User-centric interfaces that drive engagement and convert visitors into loyal customers through intuitive flows.</p>
                </div>
                <a href="/services" class="mt-auto flex items-center gap-2 text-primary font-semibold text-sm group-hover:gap-3 transition-all">
                    Learn more <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
            </div>
            <!-- Custom Software -->
            <div class="group flex flex-col gap-6 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/50 p-8 transition-all hover:border-primary/50 hover:shadow-xl">
                <div class="flex h-14 w-14 items-center justify-center rounded-lg bg-primary/10 text-primary transition-colors group-hover:bg-primary group-hover:text-white">
                    <span class="material-symbols-outlined text-3xl">terminal</span>
                </div>
                <div class="flex flex-col gap-2">
                    <h4 class="text-slate-900 dark:text-white text-xl font-bold">Custom Software</h4>
                    <p class="text-slate-600 dark:text-slate-400 leading-normal">Tailor-made enterprise software for complex workflows, cloud integrations, and automation systems.</p>
                </div>
                <a href="/services" class="mt-auto flex items-center gap-2 text-primary font-semibold text-sm group-hover:gap-3 transition-all">
                    Learn more <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Featured Projects -->
    <section class="mb-24 px-6 md:px-20 lg:px-40">
        <div class="flex items-end justify-between mb-12 gap-6">
            <div class="flex flex-col gap-4">
                <h2 class="text-primary text-sm font-bold uppercase tracking-[0.2em]">Our Work</h2>
                <h3 class="text-slate-900 dark:text-white text-3xl lg:text-4xl font-bold">Featured Projects</h3>
            </div>
            <a href="/portfolio" class="hidden sm:flex items-center gap-2 text-primary font-bold hover:underline">
                View All Projects <span class="material-symbols-outlined">trending_flat</span>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="group cursor-pointer">
                <div class="relative overflow-hidden rounded-xl bg-slate-200 dark:bg-slate-800 aspect-[16/10] mb-4">
                    <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-105" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuD4vs7tUYRWNHD7lbd4lXCXokDiQjD7a-nFBfNXtj38QNnzb5EeKiqHIrJYSkDBpO3u8XN7aeTKnianChE6Vb866OGjPFKWfzgBdqcjlkQXrspwjfU-GqJX40RqKwk2f5dkuRaTZdqh98jSRv4SoCTGdxg8HPH98F5LFCYhmx1k28OBNEGvKw2LnAXXtLprkztV1pa9E550gGPYRhi7018OekBaS5aeFe3Sx80YDDRwIKecwD3WlfzdT_blnv96qQI0kjdq41FBDmQ');"></div>
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="bg-white text-black px-6 py-2 rounded-full font-bold">View Case Study</span>
                    </div>
                </div>
                <h5 class="text-slate-900 dark:text-white text-xl font-bold mb-1">Fintech Dash Pro</h5>
                <p class="text-slate-600 dark:text-slate-400 text-sm">Enterprise Data Visualization & Management</p>
            </div>
            <div class="group cursor-pointer">
                <div class="relative overflow-hidden rounded-xl bg-slate-200 dark:bg-slate-800 aspect-[16/10] mb-4">
                    <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-105" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAh2Hge4iG4p3zx-L8uKGzpH9McAj1yMnPxV4r0YhjRIzz0_tO4cMlYO2UJslUmI8XP44DDcNVFZrKE8Ww9L0AHDJpoL9GZr_NLf8dDQtYKsp46lBjxCRHD1Wd5gMtb8GDWnpyN3QvllvU7v2nZ10kkEb8c74aeR7OQLa40KE747LObBGRe5PaCWU-dJl-TgWZLZ9mZBZMZ4bGZtggUC2XS_vSUGtBLf-PPbV1wlbcj_z2vFw6QOE5Ctq1a-N8QUlTUGwETtkGhAKo');"></div>
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="bg-white text-black px-6 py-2 rounded-full font-bold">View Case Study</span>
                    </div>
                </div>
                <h5 class="text-slate-900 dark:text-white text-xl font-bold mb-1">EcoConnect Platform</h5>
                <p class="text-slate-600 dark:text-slate-400 text-sm">IoT Solution for Sustainable Energy</p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="px-6 md:px-20 lg:px-40 pb-24">
        <div class="relative rounded-2xl bg-primary px-8 py-16 lg:py-24 text-center overflow-hidden shadow-2xl shadow-primary/20">
            <div class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/2 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 translate-y-1/2 -translate-x-1/2 w-96 h-96 bg-blue-400/20 rounded-full blur-3xl"></div>
            <div class="relative z-10 flex flex-col items-center gap-8">
                <h2 class="text-white text-3xl lg:text-5xl font-black max-w-[800px] leading-tight">
                    Ready to build something extraordinary?
                </h2>
                <p class="text-blue-100 text-lg max-w-[600px]">
                    Let's discuss your project and see how our expertise can help you scale your business and innovate faster.
                </p>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="/contact" class="bg-white text-primary px-10 py-4 rounded-lg font-bold text-lg shadow-xl hover:bg-blue-50 transition-colors">
                        Start a Project
                    </a>
                    <a href="/contact" class="bg-transparent border-2 border-white/30 text-white px-10 py-4 rounded-lg font-bold text-lg hover:bg-white/10 transition-colors">
                        Contact Sales
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layout>
