<footer class="bg-white pt-20 pb-10 border-t border-slate-100">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Top Section: Newsletter & Call to Action -->
        <div class="pb-14 mb-14 border-b border-slate-100 flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="md:w-1/2">
                <h3 class="text-xl font-semibold text-slate-900 mb-2 tracking-tight">Stay in the loop</h3>
                <p class="text-slate-500">Occasional notes on software, product and engineering. No spam.</p>
            </div>
            <div class="w-full md:w-1/2 max-w-md">
                <form class="flex gap-2" x-data="{
                        submitting: false,
                        async submitNewsletter(event) {
                            this.submitting = true;
                            const form = event.target;
                            const formData = new FormData(form);
                            try {
                                const res = await fetch('/newsletter/subscribe', {
                                    method: 'POST',
                                    headers: { 'Accept': 'application/json' },
                                    body: formData,
                                });
                                const data = await res.json();
                                if (!res.ok) {
                                    const firstError = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Something went wrong. Please try again.');
                                    this.$dispatch('show-dialog', { title: 'Something went wrong', message: firstError, type: 'error' });
                                } else {
                                    this.$dispatch('show-dialog', { title: 'Subscribed', message: data.message, type: 'success' });
                                    form.reset();
                                }
                            } catch (e) {
                                this.$dispatch('show-dialog', { title: 'Something went wrong', message: 'Please check your connection and try again.', type: 'error' });
                            } finally {
                                this.submitting = false;
                            }
                        }
                    }" @submit.prevent="submitNewsletter($event)">
                    @csrf
                    <input type="email" name="email" placeholder="Enter your email address" class="w-full h-12 bg-white border border-slate-200 rounded-full px-5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-slate-900 focus:ring-0 transition-colors" required>
                    <button type="submit" :disabled="submitting" class="px-6 h-12 bg-slate-900 hover:bg-slate-700 disabled:opacity-60 disabled:cursor-not-allowed text-white text-sm font-medium rounded-full transition-colors whitespace-nowrap" x-text="submitting ? 'Subscribing...' : 'Subscribe'">Subscribe</button>
                </form>
                <p class="text-[11px] text-slate-400 mt-2">By subscribing, you agree to our Privacy Policy and consent to receive updates from our company.</p>
            </div>
        </div>

        <!-- Main Footer Links -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-12 mb-14">

            <!-- Brand & Contact -->
            <div class="lg:col-span-4">
                <div class="mb-6">
                    <img src="/images/brand/clemwa-logo.png" alt="CleMwa Developers" class="h-9 w-auto" width="720" height="163" loading="lazy">
                    @if(!empty($foundedEvent?->date))
                    <p class="mt-2 text-[11px] text-slate-400 tracking-wide">Est. {{ $foundedEvent->date }} &middot; Nairobi, Kenya</p>
                    @endif
                </div>
                <p class="text-slate-500 mb-8 leading-relaxed">{{ \Illuminate\Support\Str::limit($footerAbout?->overview, 160) ?: 'Premium software engineering for innovative enterprises. We build scalable, secure, and beautiful digital products.' }}</p>

                <!-- Contact Details -->
                @if(isset($footerContact) || isset($footerOffice))
                <div class="mb-8 space-y-3 text-sm">
                    @if(!empty($footerOffice?->address))
                    <div class="flex items-start gap-3 text-slate-500">
                        <i class="fa-solid fa-location-dot mt-1 text-slate-400 shrink-0"></i>
                        <span>{{ $footerOffice->address }}@if($footerOffice->city), {{ $footerOffice->city }}@endif@if($footerOffice->country), {{ $footerOffice->country }}@endif</span>
                    </div>
                    @endif
                    @if(!empty($footerContact?->general_phone))
                    <a href="tel:{{ str_replace(' ', '', $footerContact->general_phone) }}" class="flex items-center gap-3 text-slate-500 hover:text-slate-900 transition-colors">
                        <i class="fa-solid fa-phone text-slate-400 shrink-0"></i>
                        <span>{{ $footerContact->general_phone }}</span>
                    </a>
                    @endif
                    @if(!empty($footerContact?->general_email))
                    <a href="mailto:{{ $footerContact->general_email }}" class="flex items-center gap-3 text-slate-500 hover:text-slate-900 transition-colors">
                        <i class="fa-solid fa-envelope text-slate-400 shrink-0"></i>
                        <span>{{ $footerContact->general_email }}</span>
                    </a>
                    @endif
                    @if(!empty($footerOffice?->office_hours))
                    <div class="flex items-start gap-3 text-slate-500">
                        <i class="fa-solid fa-clock mt-1 text-slate-400 shrink-0"></i>
                        <span>{{ $footerOffice->office_hours }}</span>
                    </div>
                    @endif
                </div>
                @endif

                <!-- Social Links -->
                <div class="flex flex-wrap gap-3">
                    @if(isset($footerContact) && $footerContact->social_links)
                        @foreach($footerContact->social_links as $social)
                        <a href="{{ $social['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-full bg-white border border-slate-200 hover:border-slate-300 flex items-center justify-center text-slate-500 hover:text-slate-900 transition-colors" aria-label="CleMwa Developers on {{ $social['platform'] ?? 'social media' }}">
                            <x-ui.social-icon :platform="$social['platform'] ?? ''" :url="$social['url'] ?? ''" class="w-4 h-4" />
                        </a>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- Services -->
            <div class="lg:col-span-3">
                <h4 class="text-sm text-slate-900 font-medium mb-5">Services</h4>
                <ul class="space-y-3 text-sm">
                    @foreach($footerServices as $service)
                    <li><a href="/services/{{ $service->slug }}" wire:navigate class="text-slate-500 hover:text-slate-900 transition-colors">
                        {{ $service->title }}
                    </a></li>
                    @endforeach
                    <li><a href="/services" wire:navigate class="text-slate-900 font-medium hover:text-slate-600 transition-colors inline-flex items-center group mt-2">
                        View All Services <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a></li>
                </ul>
            </div>

            <!-- Products -->
            <div class="lg:col-span-3">
                <h4 class="text-sm text-slate-900 font-medium mb-5">Apps &amp; Solutions</h4>
                <ul class="space-y-3 text-sm">
                    @foreach($footerProducts as $product)
                    <li><a href="{{ $product->details_link ?: '/apps-solutions' }}" class="text-slate-500 hover:text-slate-900 transition-colors">
                        {{ $product->title }}
                    </a></li>
                    @endforeach
                    <li><a href="/apps-solutions" class="text-slate-900 font-medium hover:text-slate-600 transition-colors inline-flex items-center group mt-2">
                        Explore solutions <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a></li>
                </ul>
            </div>

            <!-- Company -->
            <div class="lg:col-span-2">
                <h4 class="text-sm text-slate-900 font-medium mb-5">Company</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="/about" wire:navigate class="text-slate-500 hover:text-slate-900 transition-colors">About Us</a></li>
                    <li><a href="/portfolio" wire:navigate class="text-slate-500 hover:text-slate-900 transition-colors">Portfolio</a></li>
                    <li><a href="/careers" wire:navigate class="text-slate-500 hover:text-slate-900 transition-colors">Careers @if($isHiring)<span class="ml-2 px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 text-[10px] uppercase font-medium tracking-wider">Hiring</span>@endif</a></li>
                    <li><a href="/blog" wire:navigate class="text-slate-500 hover:text-slate-900 transition-colors">Blog</a></li>
                    <li><a href="/contact" wire:navigate class="text-slate-500 hover:text-slate-900 transition-colors">Contact</a></li>
                </ul>
            </div>

        </div>

        <!-- Bottom Bar: Copyright & Legal -->
        <div class="border-t border-slate-200 pt-8 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-2 text-slate-400 text-sm">
                <p>&copy; {{ date('Y') }} CleMwa Developers. All rights reserved.</p>
            </div>

            <div class="flex flex-wrap justify-center gap-6 text-sm">
                <a href="/privacy-policy" class="text-slate-400 hover:text-slate-700 transition-colors">Privacy Policy</a>
                <a href="/terms-of-service" class="text-slate-400 hover:text-slate-700 transition-colors">Terms of Service</a>
                <a href="/cookie-policy" class="text-slate-400 hover:text-slate-700 transition-colors">Cookie Policy</a>
                <button @click.prevent="$dispatch('open-cookie-preferences')" class="text-slate-400 hover:text-slate-700 transition-colors cursor-pointer">Cookie Preferences</button>
                <a href="/security" class="text-slate-400 hover:text-slate-700 transition-colors flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Security
                </a>
            </div>
        </div>
    </div>
</footer>
