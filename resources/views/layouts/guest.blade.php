@props(['contract_var' => null, 'brand' => 'kisansat', 'title' => null, 'description' => null, 'seoImage' => null])

@php
	$routeName = request()->route()?->getName() ?? '';
	$seo = config("seo.routes.{$routeName}", config('seo.default'));
	$cmsContent = app(\App\Support\CmsPageContent::class);
	if ($routeName === 'services.show') {
		$seo = config('seo.services.' . request()->route('service'), config('seo.routes.services.show', config('seo.default')));
	}
	$seoTitle = $title ?: ($cmsContent->meta('meta_title') ?: ($post->title ?? $seo['title']));
	$seoDescription = $description ?: ($cmsContent->meta('meta_description') ?: (isset($post)
		? ($post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 155))
		: $seo['description']));
	$seoCanonical = url()->current();
	$seoRobots = $seo['robots'] ?? 'index, follow';
	$seoImageUrl = $seoImage ?: (isset($post) && $post->thumbnail_path ? asset('storage/' . $post->thumbnail_path) : asset('images/click-n-grow-logo.png'));
@endphp

<!DOCTYPE html>
<html data-theme="emerald" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
	<link href="{{ asset('images/hero_placeholder_img2.webp') }}" rel="preload" as="image">
	<link href="{{ asset('images/hero_placeholder_img2_mobile_version.webp') }}" rel="preload" as="image"
		media="(max-width: 768px)">


	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<title>{{ $seoTitle }}</title>
	<meta name="description" content="{{ $seoDescription }}">
	<meta name="robots" content="{{ $seoRobots }}">
	<meta name="author" content="Click-N-Grow Agroventures">
	<link rel="canonical" href="{{ $seoCanonical }}">
	<meta property="og:type" content="{{ $routeName === 'blogs.show' ? 'article' : 'website' }}">
	<meta property="og:site_name" content="Click-N-Grow Agroventures">
	<meta property="og:title" content="{{ $seoTitle }}">
	<meta property="og:description" content="{{ $seoDescription }}">
	<meta property="og:url" content="{{ $seoCanonical }}">
	<meta property="og:image" content="{{ $seoImageUrl }}">
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="{{ $seoTitle }}">
	<meta name="twitter:description" content="{{ $seoDescription }}">
	<meta name="twitter:image" content="{{ $seoImageUrl }}">
	<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => $routeName === 'blogs.show' ? 'Article' : 'WebPage', 'name' => $seoTitle, 'description' => $seoDescription, 'url' => $seoCanonical, 'publisher' => ['@type' => 'Organization', 'name' => 'Click-N-Grow Agroventures', 'url' => request()->root()]], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

	<link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/click-n-grow-favicon.png') }}">

	{{-- Fonts-  Headinng font is downloaded and imported in style.css file, this body font is imported via cdn --}}
	<link href="https://fonts.googleapis.com" rel="preconnect">
	<link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
	<link
		href="https://fonts.googleapis.com/css2?family=Cantora+One&family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&display=swap"
		rel="stylesheet">
	<!-- Check if the local Font Awesome file exists -->
	@if (file_exists(public_path('css/font-awesome.min.css')))
		<link href="{{ asset('css/font-awesome.min.css') }}" rel="stylesheet">
	@else
		<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
	@endif

	{{-- STYLES --}}
	<!-- Link Swiper's CSS -->
	<link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet" />

	<!-- Scripts -->
	<!-- jQuery must be on top of all scripts-->
	<script src="https://code.jquery.com/jquery-3.7.1.slim.min.js"
		integrity="sha256-kmHvs0B+OpCW5GVHUNjv9rOmY0IvSIRcf7zGUDTDQM8=" crossorigin="anonymous"></script>

	<!-- Swiper JS -->
	<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

	<!-- CounterUp JS -->
	<script src="https://unpkg.com/counterup2@2.0.2/dist/index.js"></script>

	@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="overflow-x-hidden">
	<!-- typography plugin applies its default styling to the text only inside prose container -->
	<!-- Navbar -->
	<div class="drawer">
		<input class="drawer-toggle" id="custom-mobile-menu-drawer" type="checkbox" />
		<div class="drawer-content flex flex-col">
			<div class="container navbar">
				<div class="navbar-start">
					<div class="flex-none lg:hidden">
						<label class="btn btn-square btn-ghost" for="custom-mobile-menu-drawer" aria-label="open sidebar">
							<i class="fas fa-bars"></i>
						</label>
					</div>

					@php
						$isContract = ($contract_var ?? null) === 'contract_page';
						$usesClickNGrowBrand = $isContract || $brand === 'click-n-grow';
					@endphp

					<a class="text-xl font-bold" href="{{ route('home') }}">
						@if ($usesClickNGrowBrand)
										<img class="h-auto max-h-14 w-36 object-contain" src="@cmsAsset('global.header_logo')" alt="Click-N-Grow Agroventures">
						@elseif (!empty($setting->application_logo) && file_exists(public_path('storage/' . $setting->application_logo)))
										<img class="h-auto max-h-14 w-36 object-contain" src="{{ asset('storage/' . $setting->application_logo) }}" alt="KisanSAT Logo">
						@else
										<img class="h-auto max-h-14 w-36 object-contain" src="{{ asset('images/kisansat-logo.png') }}" alt="KisanSAT Logo">
						@endif
					</a>

				</div>
				<div class="navbar-center hidden lg:flex">
					<!-- Centered Menu -->
					<ul class="menu menu-horizontal space-x-4 px-4">
						@if ($headerMenuConfigured)
							<x-cms-menu :items="$headerMenuItems" />
						@else
							<li><a href="{{ route('about') }}">{{ __('messages.about_us') }}</a></li>
							<li><a href="{{ route('contract') }}">{{ __('messages.contract') }}</a></li>
							<li><a href="{{ route('trading-export') }}">Trading and Export</a></li>
							<li><a href="{{ route('expert-visit-registration') }}">Expert Visit Registration</a></li>
							<li><a href="{{ route('blogs.index') }}">Blogs</a></li>
							<li><a href="{{ route('careers') }}">Careers</a></li>
						@endif

						{{--
						<li><a href="#">{{ __('messages.home') }}</a></li>

						<li class="group dropdown dropdown-hover">
							<label class="flex cursor-pointer items-center space-x-2" tabindex="0">
								<span>{{ __('messages.important_links') }}</span>
								<i class="fas fa-chevron-down transition-transform duration-500 group-hover:text-emerald-600"></i>
							</label>
							<ul class="menu dropdown-content z-50 w-max rounded-[2px] bg-base-100 shadow-md">
								<li><a class="btn-primary" href="#">{{ __('messages.about_us') }}</a></li>
								<li><a href="#">{{ __('messages.grievance_redressal') }}</a></li>
								<li><a href="#">{{ __('messages.privacy_policy') }}</a></li>
								<li><a href="#">{{ __('messages.refund_policy') }}</a></li>
								<li><a href="#">{{ __('messages.terms_conditions') }}</a></li>
							</ul>
						</li>

						<li class="group dropdown dropdown-hover">
							<label class="flex cursor-pointer items-center space-x-2" tabindex="0">
								<span>{{ __('messages.services') }}</span>
								<i class="fas fa-chevron-down transition-transform duration-500 group-hover:text-emerald-600"></i>
							</label>
							<ul class="menu dropdown-content z-50 w-max rounded-[2px] bg-base-100 shadow-md">
								@php
									$services = [
									    'crop-calendar' => __('messages.crop_calendar'),
									    'crop-health-analysis' => __('messages.crop_health_analysis'),
									    'image-based-diagnosis' => __('messages.image_diagnosis'),
									    'land-area-mapping' => __('messages.land_mapping'),
									    'mandi-rates' => __('messages.mandi_rates'),
									    'optimal-irrigation' => __('messages.optimal_irrigation'),
									    'pest-and-disease-forewarning' => __('messages.pest_forewarning'),
									    'soil-moisture-estimation' => __('messages.soil_moisture'),
									    'soil-nutrient-analysis' => __('messages.soil_nutrient'),
									    'weather-forecasting' => __('messages.weather_forecasting'),
									];
								@endphp

								@foreach ($services as $slug => $name)
									<li>
										<a class="block px-4 py-2 hover:bg-gray-200" href="#">
											{{ $name }}
										</a>
									</li>
								@endforeach
							</ul>
						</li>

						<li><a href="#">{{ __('messages.faq') }}</a></li>
						--}}
						<li class="group dropdown dropdown-hover">
							<label class="flex cursor-pointer items-center space-x-2" tabindex="0">
								<span>{{ __('messages.language') }}</span>
								<i class="fas fa-chevron-down transition-transform duration-500 group-hover:text-emerald-600"></i>
							</label>
							<ul class="menu dropdown-content z-50 w-max rounded-[2px] bg-base-100 shadow-md">
								<li class="px-3">
									<a class="{{ session('applocale') == 'en' ? 'font-bold text-emerald-600' : '' }}"
										href="{{ route('change.language', 'en') }}">
										English
									</a>
								</li>
								<li class="px-3">
									<a class="{{ session('applocale') == 'hi' ? 'font-bold text-emerald-600' : '' }}"
										href="{{ route('change.language', 'hi') }}">
										हिन्दी
									</a>
								</li>
								<li class="px-3">
									<a class="{{ session('applocale') == 'mr' ? 'font-bold text-emerald-600' : '' }}"
										href="{{ route('change.language', 'mr') }}">
										मराठी
									</a>
								</li>
							</ul>
						</li>
					</ul>

				</div>
				<div class="navbar-end">
					<!-- Login/Register on the Right -->
					{{-- <ul class="menu menu-horizontal space-x-4 px-4">
							@if (Route::has('login'))
								@auth
									<li> <a href="{{ url('/dashboard') }}">Dashboard</a></li>
								@else
									<li><a href="{{ route('login') }}">Log in</a></li>
									@if (Route::has('register'))
										<li><a href="{{ route('register') }}">Register</a></li>
									@endif
								@endauth
							@endif
						</ul> --}}
				</div>
			</div>
			{{-- /* -------------------------------------------------------------------- Content ------------------------------------------------------------------- */ --}}
			<main>
				{{ $slot }}
			</main>
            <footer class="click-grow-footer relative isolate flex flex-col overflow-hidden text-[#173a27]" style="--footer-bg: url('{{ app(\App\Support\CmsPageContent::class)->asset('global.footer_background_image') }}');">
                <div class="click-grow-footer__container relative z-10 flex flex-1 flex-col">
                    <section class="click-grow-footer__cta">
                        <h2>@cmsText('global.footer_cta_title')</h2>
                        <p>@cmsText('global.footer_cta_description')</p>
                        <a class="click-grow-footer__whatsapp" href="https://wa.me/{{ preg_replace('/[^0-9]/', '', app(\App\Support\CmsPageContent::class)->value('global.footer_phone_1')) }}?text={{ rawurlencode(app(\App\Support\CmsPageContent::class)->value('global.footer_whatsapp_message')) }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp" aria-hidden="true"></i> @cmsText('global.footer_whatsapp_label')</a>
                        <div class="click-grow-footer__socials" aria-label="Click-N-Grow social media">
                            <a href="{{ app(\App\Support\CmsPageContent::class)->value('global.footer_facebook_url') }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                            <a href="{{ app(\App\Support\CmsPageContent::class)->value('global.footer_linkedin_url') }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fab fa-linkedin"></i></a>
                            <a href="{{ app(\App\Support\CmsPageContent::class)->value('global.footer_instagram_url') }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="{{ app(\App\Support\CmsPageContent::class)->value('global.footer_youtube_url') }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                        </div>
                    </section>
                    <div class="click-grow-footer__divider" aria-hidden="true"></div>
                    <div class="click-grow-footer__columns">
                        <section class="click-grow-footer__col click-grow-footer__col--card">
                            <h3>@cmsText('global.footer_contact_title')</h3>
                            <ul>
                                <li class="click-grow-footer__contact-item"><i class="fas fa-location-dot" aria-hidden="true"></i><span>@cmsText('global.footer_address')</span></li>
                                <li class="click-grow-footer__contact-item"><i class="fas fa-phone" aria-hidden="true"></i><a href="tel:{{ preg_replace('/[^0-9+]/', '', app(\App\Support\CmsPageContent::class)->value('global.footer_phone_1')) }}">@cmsText('global.footer_phone_1')</a></li>
                                <li class="click-grow-footer__contact-item"><i class="fas fa-phone" aria-hidden="true"></i><a href="tel:{{ preg_replace('/[^0-9+]/', '', app(\App\Support\CmsPageContent::class)->value('global.footer_phone_2')) }}">@cmsText('global.footer_phone_2')</a></li>
                                <li class="click-grow-footer__contact-item"><i class="fas fa-phone" aria-hidden="true"></i><a href="tel:{{ preg_replace('/[^0-9+]/', '', app(\App\Support\CmsPageContent::class)->value('global.footer_phone_3')) }}">@cmsText('global.footer_phone_3')</a></li>
                                <li class="click-grow-footer__contact-item"><i class="fas fa-envelope" aria-hidden="true"></i><a class="break-all" href="mailto:{{ app(\App\Support\CmsPageContent::class)->value('global.footer_email_1') }}">@cmsText('global.footer_email_1')</a></li>
                                <li class="click-grow-footer__contact-item"><i class="fas fa-envelope" aria-hidden="true"></i><a class="break-all" href="mailto:{{ app(\App\Support\CmsPageContent::class)->value('global.footer_email_2') }}">@cmsText('global.footer_email_2')</a></li>
                            </ul>
                        </section>
                        @if (!$footerMenuConfigured || $footerMenuItems->isNotEmpty())
                            <section class="click-grow-footer__col click-grow-footer__col--card">
                                <h3>@cmsText('global.footer_quick_links_title')</h3>
                                <ul>
                                    @if ($footerMenuConfigured)
                                        <x-cms-menu :items="$footerMenuItems" variant="footer" />
                                    @else
                                    <li><a href="{{ route('home') }}">Home</a></li>
                                    <li><a href="{{ route('about') }}">About Us</a></li>
                                    <li><a href="{{ route('contract') }}">Contract Farming</a></li>
                                    <li><a href="{{ route('trading-export') }}">Trading &amp; Export</a></li>
                                    <li><a href="{{ route('expert-visit-registration') }}">Expert Visit Registration</a></li>
                                    <li><a href="{{ route('blogs.index') }}">Blogs</a></li>
                                    <li><a href="{{ route('contact-us') }}">Contact Us</a></li>
                                    <li><a href="{{ route('careers') }}">Careers</a></li>
                                    @endif
                                </ul>
                            </section>
                        @endif
                        @if (!$footerServicesMenuConfigured || $footerServicesMenuItems->isNotEmpty())
                            <section class="click-grow-footer__col click-grow-footer__col--card">
                                <h3>@cmsText('global.footer_services_title')</h3>
                                <ul>
                                    @if ($footerServicesMenuConfigured)
                                        <x-cms-menu :items="$footerServicesMenuItems" variant="footer" />
                                    @else
                                        <li><a href="@cmsText('global.footer_service_1_url')">@cmsText('global.footer_service_1_label')</a></li>
                                        <li><a href="@cmsText('global.footer_service_2_url')">@cmsText('global.footer_service_2_label')</a></li>
                                        <li><a href="@cmsText('global.footer_service_3_url')">@cmsText('global.footer_service_3_label')</a></li>
                                        <li><a href="@cmsText('global.footer_service_4_url')">@cmsText('global.footer_service_4_label')</a></li>
                                        <li><a href="@cmsText('global.footer_service_5_url')" class="font-semibold"><i class="fas fa-magnifying-glass mr-1.5" aria-hidden="true"></i>@cmsText('global.footer_service_5_label')</a></li>
                                        <li><a href="@cmsText('global.footer_service_6_url')">@cmsText('global.footer_service_6_label')</a></li>
                                    @endif
                                </ul>
                            </section>
                        @endif
                    </div>
                    <div class="click-grow-footer__brands">
                        <img src="@cmsAsset('global.footer_brand_image')" alt="Click-N-Grow, KisanZone, KisanSAT" loading="lazy">
                        <a class="click-grow-footer__brand-link click-grow-footer__brand-link--ekisanzone"
                            href="@cmsText('global.footer_ekisanzone_url')" target="_blank" rel="noopener noreferrer"
                            aria-label="Visit eKisanZone"></a>
                        <a class="click-grow-footer__brand-link click-grow-footer__brand-link--kisansat"
                            href="@cmsText('global.footer_kisansat_url')" target="_blank" rel="noopener noreferrer"
                            aria-label="Visit KisanSAT"></a>
                    </div>
                </div>
                <div class="click-grow-footer__copyright relative z-10">
                    &copy; {{ date('Y') }} @cmsText('global.footer_copyright')
                    @if ($footerLegalMenuConfigured)
                        <x-cms-menu :items="$footerLegalMenuItems" variant="footer-inline" />
                    @else
                        <span aria-hidden="true">|</span> <a href="{{ route('privacy-policy') }}">Privacy Policy</a>
                        <span aria-hidden="true">|</span> <a href="{{ route('terms-and-conditions') }}">Terms &amp; Conditions</a>
                    @endif
                </div>
            </footer>



		</div>
		<x-whats-app-button
			:phoneNumber="preg_replace('/[^0-9]/', '', app(\App\Support\CmsPageContent::class)->value('global.footer_phone_1'))"
			:message="app(\App\Support\CmsPageContent::class)->value('global.footer_whatsapp_message')" />

		<div class="drawer-side z-50">
			<label class="drawer-overlay" for="custom-mobile-menu-drawer" aria-label="close sidebar"></label>
			<ul class="menu min-h-full w-80 bg-base-100 p-4">
				@if ($headerMenuConfigured)
					<x-cms-menu :items="$headerMenuItems" variant="mobile" />
				@else
					<li><a href="{{ route('about') }}"><b>{{ __('messages.about_us') }}</b></a></li>
					<li><a href="{{ route('contract') }}"><b>{{ __('messages.contract') }}</b></a></li>
					<li><a href="{{ route('trading-export') }}"><b>Trading and Export</b></a></li>
					<li><a href="{{ route('expert-visit-registration') }}"><b>Expert Visit Registration</b></a></li>
					<li><a href="{{ route('blogs.index') }}"><b>Blogs</b></a></li>
					<li><a href="{{ route('careers') }}"><b>Careers</b></a></li>
				@endif
				{{--
				<li><a href="#"><b>{{ __('messages.footer.home') }}</b></a></li>

				<details class="collapse">
					<summary class="collapse-title flex items-center space-x-2">
						<b>{{ __('messages.footer.important_links') }}</b>
						<i class="fas fa-chevron-down"></i>
					</summary>
					<div class="collapse-content text-sm">
						<ul>
							<li><a href="#">{{ __('messages.footer.about') }}</a></li>
							<li><a href="#">{{ __('messages.footer.grievance_redressal') }}</a></li>
							<li><a href="#">{{ __('messages.footer.privacy') }}</a></li>
							<li><a href="#">{{ __('messages.footer.refund_policy') }}</a></li>
							<li><a href="#">{{ __('messages.footer.terms') }}</a></li>
						</ul>
					</div>
				</details>

				<details class="collapse">
					<summary class="collapse-title flex items-center space-x-2">
						<b>{{ __('messages.footer.services') }}</b>
						<i class="fas fa-chevron-down"></i>
					</summary>
					<div class="collapse-content text-sm">
						<ul>
							@foreach (__('messages.footer.service_list') as $slug => $name)
								<li>
									<a class="block px-4 py-2 hover:bg-gray-200" href="#">
										{{ $name }}
									</a>
								</li>
							@endforeach
						</ul>
					</div>
				</details>

				<li><a href="#"><b>{{ __('messages.footer.faq') }}</b></a></li>
				--}}
			</ul>
		</div>
	</div>





	<script>
		document.addEventListener("DOMContentLoaded", () => {
			const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
			if (prefersReducedMotion || !("IntersectionObserver" in window)) return;

			const sections = document.querySelectorAll("main > section, main > div > section");
			const observer = new IntersectionObserver((entries) => {
				entries.forEach((entry) => {
					if (entry.isIntersecting) {
						entry.target.classList.add("is-visible");
						observer.unobserve(entry.target);
					}
				});
			}, { threshold: 0.01, rootMargin: "0px 0px -24px 0px" });

			sections.forEach((section) => {
				section.classList.add("site-reveal");
				observer.observe(section);
			});
		});
	</script>
	<script>
		// CounterUp2 initialization
		document.addEventListener("DOMContentLoaded", () => {
			// Get CounterUp2 from window object
			const counterUp = window.counterUp.default;

			// Select all counters
			const counters = document.querySelectorAll(".counter");

			counters.forEach(counter => {
				const observer = new IntersectionObserver(entries => {
					entries.forEach(entry => {
						if (entry.isIntersecting) {
							counterUp(counter, {
								duration: 1000, // Animation speed
								delay: 16
							});
							observer.unobserve(
								counter); // Stop observing after animation runs
						}
					});
				}, {
					threshold: 0.5
				});

				observer.observe(counter);
			});
		});
	</script>
</body>

</html>
