<x-layouts.app>
    <x-slot name="title">{{ $settings->seo_title ?? 'Contact Us - CleMwa Developers' }}</x-slot>
    <x-slot name="meta_description">{{ $settings->seo_description ?? 'Reach out to CleMwa Developers for consultations, support, or partnership opportunities. Let\'s build something amazing together.' }}</x-slot>

    <x-ui.page-header eyebrow="Contact" title="Let's talk about your project"
        subtitle="Send us a note or book a call. We usually reply within one working day." />

    {{-- ===================== FORM & MAP SECTION ===================== --}}
    <section class="pb-16 md:pb-20" x-data="{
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
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 lg:gap-10">

                {{-- Form Area --}}
                <div class="lg:col-span-3 order-2 lg:order-1">
                    <div class="inline-flex gap-1 p-1 mb-4 rounded-full border border-slate-200">
                        <button @click="formType = 'inquiry'"
                            :class="formType === 'inquiry' ? 'bg-slate-900 text-white' : 'text-slate-500 hover:text-slate-900'"
                            class="h-8 px-4 rounded-full font-medium text-xs transition-colors">
                            Project Inquiry
                        </button>
                        <button @click="formType = 'consultation'"
                            :class="formType === 'consultation' ? 'bg-slate-900 text-white' : 'text-slate-500 hover:text-slate-900'"
                            class="h-8 px-4 rounded-full font-medium text-xs transition-colors">
                            Book Consultation
                        </button>
                    </div>

                    <div class="p-6 md:p-8 rounded-2xl border border-slate-200 bg-white" data-reveal>

                        {{-- Inquiry Form --}}
                        <form x-show="formType === 'inquiry'" @submit.prevent="submitForm($event, 'inquiry')" class="space-y-4" x-transition>
                            @csrf
                            <h3 class="text-lg font-semibold text-slate-900 mb-5 tracking-tight">Tell us about your project</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="block text-xs font-medium text-slate-600">Full Name *</label>
                                    <input type="text" name="name" required class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-slate-900 focus:ring-0 transition-colors">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-xs font-medium text-slate-600">Company Name</label>
                                    <input type="text" name="company" class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-slate-900 focus:ring-0 transition-colors">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="block text-xs font-medium text-slate-600">Email Address *</label>
                                    <input type="email" name="email" required class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-slate-900 focus:ring-0 transition-colors">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-xs font-medium text-slate-600">Phone Number</label>
                                    <input type="tel" name="phone" class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-slate-900 focus:ring-0 transition-colors">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="block text-xs font-medium text-slate-600">Service Interested In</label>
                                    <select name="service" class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-slate-900 focus:ring-0 transition-colors appearance-none">
                                        <option value="">Select a service...</option>
                                        <option value="custom_software">Custom Software Development</option>
                                        <option value="web_app">Web Application</option>
                                        <option value="mobile_app">Mobile Application</option>
                                        <option value="enterprise">Enterprise Solution (ERP/POS)</option>
                                        <option value="consulting">IT Consulting</option>
                                    </select>
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-xs font-medium text-slate-600">Budget Range</label>
                                    <select name="budget" class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-slate-900 focus:ring-0 transition-colors appearance-none">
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
                                <label class="block text-xs font-medium text-slate-600">Message *</label>
                                <textarea name="message" rows="4" required class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-slate-900 focus:ring-0 transition-colors resize-none">{{ $prefillSubject ? 'Regarding: '.\Illuminate\Support\Str::title(str_replace('-', ' ', $prefillSubject)) : '' }}</textarea>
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
                                <button type="submit" :disabled="submitting" class="h-10 px-6 text-sm bg-slate-900 hover:bg-slate-700 disabled:opacity-60 disabled:cursor-not-allowed text-white font-medium rounded-full transition-colors">
                                    <span x-text="submitting ? 'Sending...' : 'Send Message'">Send Message</span>
                                </button>
                            </div>
                        </form>

                        {{-- Consultation Form --}}
                        <form x-show="formType === 'consultation'" @submit.prevent="submitForm($event, 'consultation')" class="space-y-4" x-transition style="display: none;">
                            @csrf
                            <h3 class="text-lg font-semibold text-slate-900 mb-5 tracking-tight">Schedule a Meeting</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="block text-xs font-medium text-slate-600">Full Name *</label>
                                    <input type="text" name="name" required class="w-full bg-white border border-slate-300 rounded-lg px-4 py-3 text-slate-900 focus:outline-none focus:border-slate-500 transition-colors">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-xs font-medium text-slate-600">Email Address *</label>
                                    <input type="email" name="email" required class="w-full bg-white border border-slate-300 rounded-lg px-4 py-3 text-slate-900 focus:outline-none focus:border-slate-500 transition-colors">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div class="space-y-2">
                                    <label class="block text-xs font-medium text-slate-600">Preferred Date</label>
                                    <input type="date" name="preferred_date" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-3 text-slate-900 focus:outline-none focus:border-slate-500 transition-colors">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-xs font-medium text-slate-600">Preferred Time</label>
                                    <input type="time" name="preferred_time" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-3 text-slate-900 focus:outline-none focus:border-slate-500 transition-colors">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-xs font-medium text-slate-600">Meeting Type</label>
                                    <select name="meeting_type" class="w-full bg-white border border-slate-300 rounded-lg px-4 py-3 text-slate-900 focus:outline-none focus:border-slate-500 transition-colors appearance-none">
                                        <option value="google_meet">Google Meet</option>
                                        <option value="zoom">Zoom</option>
                                        <option value="phone">Phone Call</option>
                                        <option value="in_person">In-Person (HQ)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-medium text-slate-600">What would you like to discuss? *</label>
                                <textarea name="message" rows="3" required class="w-full bg-white border border-slate-300 rounded-lg px-4 py-3 text-slate-900 focus:outline-none focus:border-slate-500 transition-colors resize-none"></textarea>
                            </div>

                            {{-- Honeypot --}}
                            <div class="hidden">
                                <input type="text" name="honeypot_field" value="">
                            </div>

                            <div class="pt-4 flex items-center justify-end">
                                <button type="submit" :disabled="submitting" class="h-10 px-6 text-sm bg-slate-900 hover:bg-slate-700 disabled:opacity-60 disabled:cursor-not-allowed text-white font-medium rounded-full transition-colors">
                                    <span x-text="submitting ? 'Sending...' : 'Request Appointment'">Request Appointment</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Locations & Socials --}}
                <div class="lg:col-span-2 order-1 lg:order-2 space-y-4" data-reveal style="--i: 1">
                    @php
                        $channels = array_filter([
                            'General' => $settings->general_email ?? null,
                            'Sales' => $settings->sales_email ?? null,
                            'Support' => $settings->support_email ?? null,
                            'Partnerships' => $settings->partnership_email ?? null,
                            'Careers' => $settings->careers_email ?? null,
                        ]);
                        $phone = $settings->general_phone ?? $settings->sales_phone ?? null;
                    @endphp
                    @if($channels || $phone)
                    <div class="rounded-2xl border border-slate-200 p-2">
                        <h3 class="px-3 pt-2 pb-1.5 text-sm text-slate-500">Reach us</h3>
                        <ul>
                            @foreach($channels as $label => $email)
                            <li><a href="mailto:{{ $email }}" class="flex items-center justify-between gap-3 rounded-xl px-3 py-2.5 text-sm transition-colors hover:bg-slate-50"><span class="text-slate-500">{{ $label }}</span><span class="truncate font-medium text-slate-900">{{ $email }}</span></a></li>
                            @endforeach
                            @if($phone)
                            <li><a href="tel:{{ str_replace(' ', '', $phone) }}" class="flex items-center justify-between gap-3 rounded-xl px-3 py-2.5 text-sm transition-colors hover:bg-slate-50"><span class="text-slate-500">Phone</span><span class="font-medium text-slate-900">{{ $phone }}</span></a></li>
                            @endif
                        </ul>
                    </div>
                    @endif

                    {{-- Offices --}}
                    <div>
                        <div class="space-y-4">
                            @foreach($offices as $office)
                            <div class="p-5 rounded-2xl border border-slate-200 relative">
                                @if($office->is_primary)
                                <div class="absolute top-4 right-4 text-[10px] font-medium text-slate-500 bg-slate-100 px-2 py-0.5 rounded-full">Head office</div>
                                @endif
                                <h4 class="text-sm font-semibold text-slate-900">{{ $office->name }}</h4>
                                <div class="text-xs text-slate-500 mb-3">{{ $office->city ? $office->city . ', ' : '' }}{{ $office->country }}</div>

                                <ul class="space-y-2 text-xs text-slate-600">
                                    <li class="flex items-start gap-3">
                                        <i class="fa-solid fa-location-dot mt-1 text-slate-400 shrink-0"></i>
                                        <span>{{ $office->address }}</span>
                                    </li>
                                    @if($office->phone)
                                    <li class="flex items-center gap-3">
                                        <i class="fa-solid fa-phone text-slate-400 shrink-0"></i>
                                        <span>{{ $office->phone }}</span>
                                    </li>
                                    @endif
                                    @if($office->working_hours || $office->office_hours)
                                    <li class="flex items-start gap-3">
                                        <i class="fa-solid fa-clock mt-1 text-slate-400 shrink-0"></i>
                                        <span class="whitespace-pre-line">{{ $office->working_hours ?? $office->office_hours }}</span>
                                    </li>
                                    @endif
                                </ul>

                                @if($office->map_embed_code)
                                <div class="mt-4 aspect-video rounded-xl overflow-hidden border border-slate-200 [&_iframe]:h-full [&_iframe]:w-full">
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
                        <h3 class="text-sm text-slate-500 mb-3">Follow us</h3>
                        <div class="flex flex-wrap gap-3">
                            @foreach($settings->social_links as $social)
                            <a href="{{ $social['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full border border-slate-200 flex items-center justify-center text-slate-500 hover:text-white hover:bg-slate-900 hover:border-slate-900 transition-colors" aria-label="CleMwa Developers on {{ $social['platform'] ?? 'social media' }}">
                                <x-ui.social-icon :platform="$social['platform'] ?? ''" :url="$social['url'] ?? ''" class="w-4 h-4" />
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </section>

</x-layouts.app>
