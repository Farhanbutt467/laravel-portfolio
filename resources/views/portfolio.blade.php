@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section id="hero" class="relative min-h-screen flex items-center pt-20 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <div class="absolute top-1/4 -left-20 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-1/4 -right-20 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
            <div class="text-center md:text-left max-w-3xl">
                <span class="inline-block py-1 px-3 rounded-full bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 text-sm font-semibold tracking-wide uppercase mb-6 animate-fade-in">
                    Available for Freelance
                </span>
                <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight mb-8 leading-tight">
                    Laravel Developer building <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-emerald-500">scalable web applications</span> & APIs
                </h1>
                <p class="text-lg md:text-xl text-slate-600 dark:text-slate-400 mb-10 leading-relaxed max-w-2xl">
                    Specializing in high-performance backends, custom SaaS platforms, and secure API architectures using the TALL stack and Laravel ecosystem.
                </p>
                <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4 justify-center md:justify-start">
                    <a href="#projects" class="px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold transition-all shadow-lg shadow-indigo-500/20 text-center">
                        View Projects
                    </a>
                    <a href="#contact" class="px-8 py-4 bg-white dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 hover:border-indigo-600 dark:hover:border-indigo-400 rounded-xl font-bold transition-all text-center">
                        Contact Me
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-24 bg-white dark:bg-zinc-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-16 items-center">
                <div class="relative">
                    <div class="aspect-square rounded-3xl overflow-hidden shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=800&q=80" alt="Developer at work" class="w-full h-full object-cover">
                    </div>
                    <div class="absolute -bottom-8 -right-8 bg-indigo-600 p-8 rounded-2xl shadow-xl hidden lg:block">
                        <span class="block text-4xl font-black text-white italic line-height-1">5+</span>
                        <span class="text-indigo-100 text-sm font-medium">Years Experience</span>
                    </div>
                </div>
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold mb-6">Crafting robust solutions with <span class="text-indigo-600">modern tech</span></h2>
                    <p class="text-slate-600 dark:text-slate-400 mb-6 text-lg leading-relaxed">
                        I am a senior full-stack developer with a deep passion for the Laravel ecosystem. My focus lies in building scalable backend systems that power modern web applications and mobile apps.
                    </p>
                    <p class="text-slate-600 dark:text-slate-400 mb-8 text-lg leading-relaxed">
                        From complex database architectures to real-time notification systems, I ensure every project is built with performance, security, and maintainability at its core.
                    </p>
                    
                    <div class="grid grid-cols-2 gap-6">
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-zinc-800">
                            <h4 class="font-bold text-indigo-600 mb-1">100%</h4>
                            <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold">Job Success</p>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-zinc-800">
                            <h4 class="font-bold text-indigo-600 mb-1">50+</h4>
                            <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold">Projects Completed</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-5xl font-bold mb-4">Featured Work</h2>
                <p class="text-slate-500 max-w-2xl mx-auto">Selected projects that demonstrate my technical expertise and problem-solving capabilities.</p>
            </div>
            
            <div class="space-y-24">
                @foreach($projects as $index => $project)
                <div class="grid md:grid-cols-2 gap-12 items-center {{ $index % 2 != 0 ? 'md:flex-row-reverse' : '' }}">
                    <div class="{{ $index % 2 != 0 ? 'md:order-2' : '' }}">
                        <div class="group relative overflow-hidden rounded-3xl shadow-xl transition-all hover:shadow-2xl hover:shadow-indigo-500/10">
                            <img src="{{ $project['image'] }}" alt="{{ $project['title'] }}" class="w-full h-auto transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-8">
                                <div class="flex space-x-4">
                                    <a href="{{ $project['github'] }}" class="p-3 bg-white/20 backdrop-blur-md rounded-full text-white hover:bg-white/40 transition-colors">
                                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                                    </a>
                                    <a href="{{ $project['demo'] }}" class="p-3 bg-indigo-600 rounded-full text-white hover:bg-indigo-500 transition-colors">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="{{ $index % 2 != 0 ? 'md:order-1' : '' }}">
                        <h3 class="text-2xl md:text-3xl font-bold mb-4">{{ $project['title'] }}</h3>
                        <div class="flex flex-wrap gap-2 mb-6">
                            @foreach($project['tech'] as $tech)
                            <span class="px-3 py-1 bg-indigo-50 dark:bg-indigo-900/20 text-indigo-600 dark:text-indigo-400 text-xs font-bold rounded-full border border-indigo-100 dark:border-indigo-800">{{ $tech }}</span>
                            @endforeach
                        </div>
                        <p class="text-slate-600 dark:text-slate-400 mb-6 leading-relaxed">
                            {{ $project['description'] }}
                        </p>
                        <div class="space-y-4 mb-8">
                            <div>
                                <h4 class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-1">The Problem</h4>
                                <p class="text-slate-700 dark:text-slate-300">{{ $project['problem'] }}</p>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-1">The Solution</h4>
                                <p class="text-slate-700 dark:text-slate-300">{{ $project['solution'] }}</p>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-1">The Result</h4>
                                <p class="text-indigo-600 dark:text-indigo-400 font-medium">{{ $project['result'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-24 bg-slate-50 dark:bg-zinc-900/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-5xl font-bold mb-4">Professional Services</h2>
                <p class="text-slate-500">I offer a wide range of specialized services to help your business grow.</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($services as $service)
                <div class="p-8 rounded-3xl bg-white dark:bg-zinc-800 border border-slate-100 dark:border-zinc-700 hover:shadow-xl transition-all group">
                    <div class="w-14 h-14 bg-indigo-50 dark:bg-indigo-900/20 rounded-2xl flex items-center justify-center mb-6 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                        @if($service['icon'] == 'code')
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                        @elseif($service['icon'] == 'api')
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        @elseif($service['icon'] == 'rocket')
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"></path></svg>
                        @else
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        @endif
                    </div>
                    <h3 class="text-xl font-bold mb-3">{{ $service['title'] }}</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed">
                        {{ $service['description'] }}
                    </p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-16">
                <div class="lg:w-1/3">
                    <h2 class="text-3xl md:text-4xl font-bold mb-6">Technical Arsenal</h2>
                    <p class="text-slate-600 dark:text-slate-400 mb-8 leading-relaxed">
                        I use a modern and battle-tested tech stack to build secure, high-performance applications.
                    </p>
                    <div class="flex items-center space-x-4">
                        <div class="flex -space-x-4">
                            <img class="w-12 h-12 rounded-full border-4 border-white dark:border-zinc-900" src="https://laravel.com/img/logomark.min.svg" alt="Laravel">
                            <img class="w-12 h-12 rounded-full border-4 border-white dark:border-zinc-900" src="https://raw.githubusercontent.com/tailwindcss/tailwindcss/master/.github/logo-antialiased.svg" alt="Tailwind">
                        </div>
                        <span class="text-sm font-bold text-slate-400 uppercase tracking-widest">Industry Standard</span>
                    </div>
                </div>
                <div class="lg:w-2/3 grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($skills as $skill)
                    <div class="p-6 rounded-2xl bg-white dark:bg-zinc-800 border border-slate-100 dark:border-zinc-700 text-center hover:border-indigo-500 transition-colors">
                        <p class="font-bold text-slate-800 dark:text-white mb-1">{{ $skill['name'] }}</p>
                        <p class="text-xs text-indigo-500 font-bold uppercase tracking-tighter">{{ $skill['level'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-24 bg-indigo-600 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -mr-32 -mt-32"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl -ml-32 -mb-32"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="bg-white dark:bg-zinc-900 rounded-[3rem] shadow-2xl overflow-hidden grid lg:grid-cols-2">
                <div class="p-12 lg:p-20 bg-indigo-50 dark:bg-indigo-900/20">
                    <h2 class="text-3xl md:text-5xl font-extrabold mb-8">Let's build something <span class="text-indigo-600">amazing</span> together.</h2>
                    <p class="text-slate-600 dark:text-slate-400 mb-10 text-lg">
                        Ready to start your next project or have a question? I'm always open to discussing new opportunities.
                    </p>
                    
                    <div class="space-y-6">
                        <a href="mailto:hello@example.com" class="flex items-center space-x-4 p-4 rounded-2xl bg-white dark:bg-zinc-800 shadow-sm border border-slate-100 dark:border-zinc-700 hover:shadow-md transition-all">
                            <div class="w-12 h-12 bg-indigo-100 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center text-indigo-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400 font-bold uppercase">Email Me</p>
                                <p class="font-bold">hello@laraveldev.com</p>
                            </div>
                        </a>
                        
                        <a href="https://wa.me/#" class="flex items-center space-x-4 p-4 rounded-2xl bg-white dark:bg-zinc-800 shadow-sm border border-slate-100 dark:border-zinc-700 hover:shadow-md transition-all">
                            <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center text-emerald-600">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400 font-bold uppercase">WhatsApp</p>
                                <p class="font-bold">+1 (234) 567-890</p>
                            </div>
                        </a>
                    </div>
                </div>
                
                <div class="p-12 lg:p-20">
                    <form action="#" method="POST" class="space-y-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-slate-400 uppercase mb-2">Name</label>
                                <input type="text" placeholder="John Doe" class="w-full px-6 py-4 rounded-2xl bg-slate-50 dark:bg-zinc-800 border-none focus:ring-2 focus:ring-indigo-600 transition-all">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-slate-400 uppercase mb-2">Email</label>
                                <input type="email" placeholder="john@example.com" class="w-full px-6 py-4 rounded-2xl bg-slate-50 dark:bg-zinc-800 border-none focus:ring-2 focus:ring-indigo-600 transition-all">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-400 uppercase mb-2">Project Type</label>
                            <select class="w-full px-6 py-4 rounded-2xl bg-slate-50 dark:bg-zinc-800 border-none focus:ring-2 focus:ring-indigo-600 transition-all">
                                <option>Web Application</option>
                                <option>SaaS MVP</option>
                                <option>API Development</option>
                                <option>Consultation</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-400 uppercase mb-2">Message</label>
                            <textarea rows="4" placeholder="Tell me about your project..." class="w-full px-6 py-4 rounded-2xl bg-slate-50 dark:bg-zinc-800 border-none focus:ring-2 focus:ring-indigo-600 transition-all"></textarea>
                        </div>
                        <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold transition-all shadow-xl shadow-indigo-500/30">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
