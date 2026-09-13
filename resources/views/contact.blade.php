<x-layouts.app>
    <x-slot name="title">{{ $settings->seo_title ?? 'Contact Us - CleMwa Developers' }}</x-slot>
    <x-slot name="meta_description">{{ $settings->seo_description ?? 'Reach out to CleMwa Developers for consultations, support, or partnership opportunities. Let\'s build something amazing together.' }}</x-slot>

    {{-- ===================== HERO ===================== --}}
    <section class="pt-32 pb-20 lg:pt-40 lg:pb-28 bg-white">
        <div class="container mx-auto px-4 text-center max-w-4xl">
            {{-- Breadcrumb --}}
            <nav class="flex justify-center mb-8 text-sm text-slate-400" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="/" class="hover:text-slate-900 transition-colors">Home</a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-3 h-3 mx-1 text-slate-300" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                            </svg>
                            <span class="ml-1 md:ml-2 text-slate-900">Contact</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-accent-500/20 bg-accent-500/10 text-accent-600 text-xs font-semibold tracking-widest uppercase mb-6">
                Get In Touch
            </div>

            <h1 class="text-4xl md:text-6xl font-bold tracking-tight text-slate-900 mb-6 leading-tight">
                {!! $settings->hero_title ?? 'Let\'s Build Something <span class="text-accent-600">Amazing Together</span>' !!}
            </h1>

            <p class="text-lg md:text-xl text-slate-500 leading-relaxed mb-10 mx-auto max-w-2xl">
                {{ $settings->hero_subtitle ?? 'Have a project in mind? We\'d love to hear from you. Reach out to our team for consultations, support, or partnership opportunities.' }}
            </p>
        </div>
    </section>

    {{-- ===================== CONTACT CARDS ===================== --}}
    <section class="py-16 bg-slate-50 border-t border-slate-200">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 max-w-6xl mx-auto">

                {{-- General Inquiries --}}
                <div class="p-6 rounded-xl bg-white border border-slate-200 hover:border-slate-300 transition-colors">
                    <div class="w-12 h-12 rounded-lg bg-accent-500/10 flex items-center justify-center text-accent-600 mb-4">
                        <i class="fa-solid fa-envelope text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">General Inquiries</h3>
                    @if($settings->general_email)
                    <a href="mailto:{{ $settings->general_email }}" class="block text-sm text-slate-500 hover:text-accent-600 transition-colors mb-1">{{ $settings->general_email }}</a>
                    @endif
                    @if($settings->general_phone)
                    <a href="tel:{{ str_replace(' ', '', $settings->general_phone) }}" class="block text-sm text-slate-500 hover:text-accent-600 transition-colors">{{ $settings->general_phone }}</a>
                    @endif
                </div>

                {{-- Sales --}}
                <div class="p-6 rounded-xl bg-white border border-slate-200 hover:border-slate-300 transition-colors">
                    <div class="w-12 h-12 rounded-lg bg-accent-500/10 flex items-center justify-center text-accent-600 mb-4">
                        <i class="fa-solid fa-chart-line text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Sales</h3>
                    @if($settings->sales_email)
                    <a href="mailto:{{ $settings->sales_email }}" class="block text-sm text-slate-500 hover:text-accent-600 transition-colors mb-1">{{ $settings->sales_email }}</a>
                    @endif
                    @if($settings->sales_phone)
                    <a href="tel:{{ str_replace(' ', '', $settings->sales_phone) }}" class="block text-sm text-slate-500 hover:text-accent-600 transition-colors">{{ $settings->sales_phone }}</a>
                    @endif
                </div>

                {{-- Technical Support --}}
                <div class="p-6 rounded-xl bg-white border border-slate-200 hover:border-slate-300 transition-colors">
                    <div class="w-12 h-12 rounded-lg bg-accent-500/10 flex items-center justify-center text-accent-600 mb-4">
                        <i class="fa-solid fa-headset text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Technical Support</h3>
                    @if($settings->support_email)
                    <a href="mailto:{{ $settings->support_email }}" class="block text-sm text-slate-500 hover:text-accent-600 transition-colors mb-1">{{ $settings->support_email }}</a>
                    @endif
                    @if($settings->help_desk_url)
                    <a href="{{ $settings->help_desk_url }}" target="_blank" rel="noopener" class="block text-sm text-accent-600 font-semibold hover:underline">Visit Help Desk &rarr;</a>
                    @endif
                </div>

                {{-- Partnerships --}}
                <div class="p-6 rounded-xl bg-white border border-slate-200 hover:border-slate-300 transition-colors">
                    <div class="w-12 h-12 rounded-lg bg-accent-500/10 flex items-center justify-center text-accent-600 mb-4">
                        <i class="fa-solid fa-handshake text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Partnerships</h3>
                    @if($settings->partnership_email)
                    <a href="mailto:{{ $settings->partnership_email }}" class="block text-sm text-slate-500 hover:text-accent-600 transition-colors mb-1">{{ $settings->partnership_email }}</a>
                    @endif
                    @if($settings->careers_email)
                    <div class="mt-3 pt-3 border-t border-slate-200">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Careers</span>
                        <a href="mailto:{{ $settings->careers_email }}" class="block text-sm text-slate-500 hover:text-accent-600 transition-colors">{{ $settings->careers_email }}</a>
                    </div>
                    @endif
                </div>

            </div>
        </div>
    </section>

    {{-- ===================== FORM & MAP SECTION ===================== --}}
    <section class="py-24 bg-white" x-data="{
        formType: 'inquiry',
        submitting: false,
        async submitForm(event, type) {
            this.submitting = true;
            const form = event.target;
            const formData = new FormData(form);
            formData.set('type', type);
            try {
                const res = await fetch('/contact', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json' },
                    body: formData,
                });
                const data = await res.json();
                if (!res.ok) {
                    const firstError = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Something went wrong. Please try again.');
                    this.$dispatch('show-dialog', { title: 'Something went wrong', message: firstError, type: 'error' });
                } else {
                    this.$dispatch('show-dialog', { title: 'Message Sent', message: data.message, type: 'success' });
                    form.reset();
                }
            } catch (e) {
                this.$dispatch('show-dialog', { title: 'Something went wrong', message: 'Please check your connection and try again.', type: 'error' });
            } finally {
                this.submitting = false;
            }
        }
    }">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-16">

                {{-- Form Area --}}
                <div class="lg:col-span-3 order-2 lg:order-1">
                    <div class="flex gap-4 mb-8">
                        <button @click="formType = 'inquiry'"
                            :class="formType === 'inquiry' ? 'bg-accent-500 text-white border-accent-500' : 'bg-white text-slate-500 hover:text-slate-900 border-slate-200'"
                            class="px-6 py-3 rounded-md font-semibold text-sm transition-colors border flex-1">
                            Project Inquiry
                        </button>
                        <button @click="formType = 'consultation'"
                            :class="formType === 'consultation' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-500 hover:text-slate-900 border-slate-200'"
                            class="px-6 py-3 rounded-md font-semibold text-sm transition-colors border flex-1">
                            Book Consultation
                        </button>
                    </div>

                    <div class="p-8 md:p-10 rounded-xl bg-slate-50 border border-slate-200">

                        {{-- Inquiry Form --}}
                        <form x-show="formType === 'inquiry'" @submit.prevent="submitForm($event, 'inquiry')" class="space-y-6" x-transition>
                            @csrf
                            <h3 class="text-2xl font-bold text-slate-900 mb-6">Tell us about your project</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold tracking-wider text-slate-500 uppercase">Full Name *</label>
                                    <input type="text" name="name" required class="w-full bg-white border border-slate-300 rounded-md px-4 py-3 text-slate-900 focus:outline-none focus:border-accent-500 transition-colors">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold tracking-wider text-slate-500 uppercase">Company Name</label>
                                    <input type="text" name="company" class="w-full bg-white border border-slate-300 rounded-md px-4 py-3 text-slate-900 focus:outline-none focus:border-accent-500 transition-colors">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold tracking-wider text-slate-500 uppercase">Email Address *</label>
                                    <input type="email" name="email" required class="w-full bg-white border border-slate-300 rounded-md px-4 py-3 text-slate-900 focus:outline-none focus:border-accent-500 transition-colors">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold tracking-wider text-slate-500 uppercase">Phone Number</label>
                                    <input type="tel" name="phone" class="w-full bg-white border border-slate-300 rounded-md px-4 py-3 text-slate-900 focus:outline-none focus:border-accent-500 transition-colors">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold tracking-wider text-slate-500 uppercase">Service Interested In</label>
                                    <select name="service" class="w-full bg-white border border-slate-300 rounded-md px-4 py-3 text-slate-900 focus:outline-none focus:border-accent-500 transition-colors appearance-none">
                                        <option value="">Select a service...</option>
                                        <option value="custom_software">Custom Software Development</option>
                                        <option value="web_app">Web Application</option>
                                        <option value="mobile_app">Mobile Application</option>
                                        <option value="enterprise">Enterprise Solution (ERP/POS)</option>
                                        <option value="consulting">IT Consulting</option>
                                    </select>
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold tracking-wider text-slate-500 uppercase">Budget Range</label>
                                    <select name="budget" class="w-full bg-white border border-slate-300 rounded-md px-4 py-3 text-slate-900 focus:outline-none focus:border-accent-500 transition-colors appearance-none">
                                        <option value="">Select a range...</option>
                                        <option value="<5k">Less than $5,000</option>
                                        <option value="5k-10k">$5,000 - $10,000</option>
                                        <option value="10k-25k">$10,000 - $25,000</option>
                                        <option value="25k-50k">$25,000 - $50,000</option>
                                        <option value="50k+">$50,000+</option>
                                    </select>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-bold tracking-wider text-slate-500 uppercase">Message *</label>
                                <textarea name="message" rows="4" required class="w-full bg-white border border-slate-300 rounded-md px-4 py-3 text-slate-900 focus:outline-none focus:border-accent-500 transition-colors resize-none">{{ $prefillSubject ? 'Regarding: '.\Illuminate\Support\Str::title(str_replace('-', ' ', $prefillSubject)) : '' }}</textarea>
                            </div>

                            <div class="flex items-start gap-3">
                                <input type="checkbox" id="privacy" required class="mt-1 border-slate-300 rounded text-accent-500 focus:ring-accent-500">
                                <label for="privacy" class="text-sm text-slate-500">I agree to the <a href="/privacy-policy" class="text-accent-600 hover:underline">Privacy Policy</a> and consent to having my information processed to respond to this inquiry. *</label>
                            </div>

                            {{-- Honeypot --}}
                            <div class="hidden">
                                <input type="text" name="honeypot_field" value="">
                            </div>

                            <div class="pt-4 flex items-center justify-between">
                                <button type="reset" class="text-sm text-slate-400 hover:text-slate-600 font-semibold transition-colors">Reset Form</button>
                                <button type="submit" :disabled="submitting" class="px-8 py-4 bg-accent-500 hover:bg-accent-600 disabled:opacity-60 disabled:cursor-not-allowed text-white font-semibold rounded-md transition-colors">
                                    <span x-text="submitting ? 'Sending...' : 'Send Message'"></span>
                                </button>
                            </div>
                        </form>

                        {{-- Consultation Form --}}
                        <form x-show="formType === 'consultation'" @submit.prevent="submitForm($event, 'consultation')" class="space-y-6" x-transition style="display: none;">
                            @csrf
                            <h3 class="text-2xl font-bold text-slate-900 mb-6">Schedule a Meeting</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold tracking-wider text-slate-500 uppercase">Full Name *</label>
                                    <input type="text" name="name" required class="w-full bg-white border border-slate-300 rounded-md px-4 py-3 text-slate-900 focus:outline-none focus:border-slate-500 transition-colors">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold tracking-wider text-slate-500 uppercase">Email Address *</label>
                                    <input type="email" name="email" required class="w-full bg-white border border-slate-300 rounded-md px-4 py-3 text-slate-900 focus:outline-none focus:border-slate-500 transition-colors">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold tracking-wider text-slate-500 uppercase">Preferred Date</label>
                                    <input type="date" name="preferred_date" class="w-full bg-white border border-slate-300 rounded-md px-4 py-3 text-slate-900 focus:outline-none focus:border-slate-500 transition-colors">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold tracking-wider text-slate-500 uppercase">Preferred Time</label>
                                    <input type="time" name="preferred_time" class="w-full bg-white border border-slate-300 rounded-md px-4 py-3 text-slate-900 focus:outline-none focus:border-slate-500 transition-colors">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold tracking-wider text-slate-500 uppercase">Meeting Type</label>
                                    <select name="meeting_type" class="w-full bg-white border border-slate-300 rounded-md px-4 py-3 text-slate-900 focus:outline-none focus:border-slate-500 transition-colors appearance-none">
                                        <option value="google_meet">Google Meet</option>
                                        <option value="zoom">Zoom</option>
                                        <option value="phone">Phone Call</option>
                                        <option value="in_person">In-Person (HQ)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-bold tracking-wider text-slate-500 uppercase">What would you like to discuss? *</label>
                                <textarea name="message" rows="3" required class="w-full bg-white border border-slate-300 rounded-md px-4 py-3 text-slate-900 focus:outline-none focus:border-slate-500 transition-colors resize-none"></textarea>
                            </div>

                            {{-- Honeypot --}}
                            <div class="hidden">
                                <input type="text" name="honeypot_field" value="">
                            </div>

                            <div class="pt-4 flex items-center justify-end">
                                <button type="submit" :disabled="submitting" class="px-8 py-4 bg-slate-900 hover:bg-slate-700 disabled:opacity-60 disabled:cursor-not-allowed text-white font-semibold rounded-md transition-colors">
                                    <span x-text="submitting ? 'Sending...' : 'Request Appointment'"></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Locations & Socials --}}
                <div class="lg:col-span-2 order-1 lg:order-2 space-y-10">

                    {{-- Offices --}}
                    <div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-6">Our Offices</h3>
                        <div class="space-y-6">
                            @foreach($offices as $office)
                            <div class="p-6 rounded-xl {{ $office->is_primary ? 'bg-accent-50 border-accent-200' : 'bg-slate-50 border-slate-200' }} border relative">
                                @if($office->is_primary)
                                <div class="absolute top-4 right-4 text-[10px] font-bold tracking-widest uppercase text-accent-600 bg-accent-500/10 px-2 py-1 rounded">Headquarters</div>
                                @endif
                                <h4 class="text-xl font-bold text-slate-900 mb-1">{{ $office->name }}</h4>
                                <div class="text-sm text-slate-500 mb-4">{{ $office->city ? $office->city . ', ' : '' }}{{ $office->country }}</div>

                                <ul class="space-y-3 text-sm text-slate-600">
                                    <li class="flex items-start gap-3">
                                        <i class="fa-solid fa-location-dot mt-1 text-accent-500 shrink-0"></i>
                                        <span>{{ $office->address }}</span>
                                    </li>
                                    @if($office->phone)
                                    <li class="flex items-center gap-3">
                                        <i class="fa-solid fa-phone text-accent-500 shrink-0"></i>
                                        <span>{{ $office->phone }}</span>
                                    </li>
                                    @endif
                                    @if($office->working_hours || $office->office_hours)
                                    <li class="flex items-start gap-3">
                                        <i class="fa-solid fa-clock mt-1 text-accent-500 shrink-0"></i>
                                        <span class="whitespace-pre-line">{{ $office->working_hours ?? $office->office_hours }}</span>
                                    </li>
                                    @endif
                                </ul>

                                @if($office->map_embed_code)
                                <div class="mt-6 aspect-video rounded-lg overflow-hidden border border-slate-200">
                                    {!! $office->map_embed_code !!}
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Social Media --}}
                    @if($settings->social_links && count($settings->social_links) > 0)
                    <div>
                        <h3 class="text-xl font-bold text-slate-900 mb-4">Connect With Us</h3>
                        <div class="flex flex-wrap gap-3">
                            @foreach($settings->social_links as $social)
                            <a href="{{ $social['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="w-12 h-12 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-500 hover:text-accent-600 hover:border-accent-300 hover:bg-accent-50 transition-colors" aria-label="{{ $social['platform'] ?? '' }}">
                                @if(!empty($social['icon']))
                                <i class="{{ $social['icon'] }} text-xl"></i>
                                @else
                                <span class="text-xs font-bold">{{ substr($social['platform'] ?? 'S', 0, 1) }}</span>
                                @endif
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </section>

    {{-- ===================== FAQS ===================== --}}
    @if($faqs->count() > 0)
    <section class="py-24 bg-slate-50 border-t border-slate-200">
        <div class="container mx-auto px-4 max-w-4xl">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-5xl font-bold text-slate-900 mb-4">Frequently Asked Questions</h2>
                <p class="text-lg text-slate-500">Find quick answers to common questions about working with us.</p>
            </div>

            <div class="space-y-4" x-data="{ openFaq: null }">
                @foreach($faqs as $i => $faq)
                <div class="rounded-xl bg-white border border-slate-200 overflow-hidden transition-colors hover:border-slate-300">
                    <button @click="openFaq = openFaq === {{ $i }} ? null : {{ $i }}" class="w-full flex items-center justify-between p-6 text-left">
                        <span class="font-bold text-slate-900 pr-8 text-lg">{{ $faq->question }}</span>
                        <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center shrink-0 transition-transform duration-300" :class="openFaq === {{ $i }} ? 'rotate-180 bg-accent-500/10 text-accent-600' : 'text-slate-400'">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </button>
                    <div x-show="openFaq === {{ $i }}" x-collapse>
                        <div class="px-6 pb-6 pt-0 text-slate-500 leading-relaxed border-t border-slate-200 mt-2 pt-4">
                            {!! nl2br(e($faq->answer)) !!}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

</x-layouts.app>
