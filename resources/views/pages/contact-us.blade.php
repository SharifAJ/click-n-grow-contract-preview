<x-guest-layout brand="click-n-grow">
    <div class="container mb-20 mt-3 max-w-5xl px-4 sm:px-6 lg:px-8">
        <x-page-header :title="app(\App\Support\CmsPageContent::class)->value('contact.page_title', __('messages.getin_touch_title'))"
            :subTitle="app(\App\Support\CmsPageContent::class)->value('contact.page_intro', __('messages.getin_touch_subtitle'))" />
        <!-- Contact Grid -->
        @cmsVisible('contact.show_contact_cards')
        <div class="mt-14 grid gap-6 sm:gap-6 md:grid-cols-2 lg:grid-cols-3">
            <!-- Address Card -->
            <div class="rounded-xl bg-white p-6 shadow-md sm:py-8 sm:ps-8 sm:pe-4">
                <div
                    class="mb-4 inline-flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 sm:mb-6 sm:h-16 sm:w-16">
                    <i class="fas fa-map-marker-alt text-xl text-emerald-600 sm:text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 sm:text-2xl">{{ app(\App\Support\CmsPageContent::class)->value('contact.office_title', __('messages.getin_Office')) }}</h3>
                <address class="mt-3 text-base not-italic text-gray-600 sm:mt-4">
                    @cmsText('contact.office_address')
                </address>
            </div>

            <!-- Contact Card -->
            <div class="rounded-xl bg-white p-6 shadow-md sm:p-8">
                <div
                    class="mb-4 inline-flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 sm:mb-6 sm:h-16 sm:w-16">
                    <i class="fas fa-phone-alt fa-flip-horizontal text-xl text-emerald-600 sm:text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 sm:text-2xl">{{ app(\App\Support\CmsPageContent::class)->value('contact.phone_title', __('messages.getin_PhoneNumbers')) }}</h3>
                <div class="mt-4 space-y-2 sm:mt-6 sm:space-y-3">
                    <p class="text-base text-gray-600 hover:text-emerald-600 sm:text-lg">
                        <a class="flex items-center gap-2 sm:gap-3" href="tel:{{ preg_replace('/[^0-9+]/', '', app(\App\Support\CmsPageContent::class)->value('contact.phone_1')) }}">
                            <i class="fas fa-phone-alt fa-flip-horizontal"></i>
                            @cmsText('contact.phone_1')
                        </a>
                    </p>
                    <p class="text-base text-gray-600 hover:text-emerald-600 sm:text-lg">
                        <a class="flex items-center gap-2 sm:gap-3" href="tel:{{ preg_replace('/[^0-9+]/', '', app(\App\Support\CmsPageContent::class)->value('contact.phone_2')) }}">
                            <i class="fas fa-phone-alt fa-flip-horizontal"></i>
                            @cmsText('contact.phone_2')
                        </a>
                    </p>
                    <p class="text-base text-gray-600 hover:text-emerald-600 sm:text-lg">
                        <a class="flex items-center gap-2 sm:gap-3" href="tel:{{ preg_replace('/[^0-9+]/', '', app(\App\Support\CmsPageContent::class)->value('contact.phone_3')) }}">
                            <i class="fas fa-phone-alt fa-flip-horizontal"></i>
                            @cmsText('contact.phone_3')
                        </a>
                    </p>
                </div>
            </div>

            <!-- Email & Social Card -->
            <div class="rounded-xl bg-white p-6 shadow-md sm:p-8">
                <div
                    class="mb-4 inline-flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 sm:mb-6 sm:h-16 sm:w-16">
                    <i class="fas fa-globe text-xl text-emerald-600 sm:text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 sm:text-2xl">{{ app(\App\Support\CmsPageContent::class)->value('contact.channels_title', __('messages.getin_DigitalChannels')) }}
                </h3>
                <div class="mt-4 space-y-3 sm:mt-6">
                    <p class="text-base text-gray-600 hover:text-emerald-600 sm:text-lg">
                        <a class="flex items-center gap-2 text-lg sm:gap-3" href="mailto:{{ app(\App\Support\CmsPageContent::class)->value('contact.email_1') }}">
                            <i class="fas fa-envelope"></i>
                            @cmsText('contact.email_1')
                        </a>
                    </p>
                    <p class="text-base text-gray-600 hover:text-emerald-600 sm:text-lg">
                        <a class="flex items-center gap-2 text-lg sm:gap-3" href="mailto:{{ app(\App\Support\CmsPageContent::class)->value('contact.email_2') }}">
                            <i class="fas fa-envelope"></i>
                            @cmsText('contact.email_2')
                        </a>
                    </p>
                    <!-- Social Media Links -->
                    <div class="mt-4 flex justify-center space-x-4 md:justify-start">
                        <a class="hover:text-emerald-600" href="@cmsText('contact.facebook_url')"
                            target="_blank" rel="noopener noreferrer">
                            <i class="fa-brands fa-facebook text-2xl"></i>
                        </a>
                        <a class="hover:text-emerald-600" href="@cmsText('contact.instagram_url')"
                            target="_blank" rel="noopener noreferrer">
                            <i class="fa-brands fa-instagram text-2xl"></i>
                        </a>
                        <a class="hover:text-emerald-600"
                            href="@cmsText('contact.youtube_url')"
                            target="_blank" rel="noopener noreferrer">
                            <i class="fa-brands fa-youtube text-2xl"></i>
                        </a>
                        <a class="hover:text-emerald-600" href="@cmsText('contact.linkedin_url')"
                            target="_blank" rel="noopener noreferrer">
                            <i class="fa-brands fa-linkedin text-2xl"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endcmsVisible

        <!-- Contact Form -->
        @cmsVisible('contact.show_contact_form')
        <div class="mt-12 rounded-2xl bg-white p-6 shadow-xl sm:mt-16 sm:p-8 md:p-12">
            <h2 class="mb-6 text-center text-2xl font-bold text-gray-800 sm:mb-8 sm:text-3xl">
                {{ app(\App\Support\CmsPageContent::class)->value('contact.form_title', __('messages.getin_ContactUs')) }}</h2>
            <form class="mx-auto max-w-xl space-y-4 sm:space-y-6" method="POST"
                action="{{ route('contact-us.submit') }}">
                @csrf
                <div class="grid gap-4 sm:gap-6 md:grid-cols-2">
                    <div>
                        <label
                            class="mb-1 block text-base font-medium text-gray-700 sm:mb-2 sm:text-lg">@cmsText('contact.name_label')<span
                                class="text-red-500">*</span></label>
                        <input
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-transparent focus:ring-2 focus:ring-emerald-500"
                            name="name" type="text" value="{{ old('name') }}"
                            placeholder="@cmsText('contact.name_placeholder')" required>

                        @error('name')
                            <span class="text-sm text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label
                            class="mb-1 block text-base font-medium text-gray-700 sm:mb-2 sm:text-lg">@cmsText('contact.form_email_label')
                            <span class="text-red-500">*</span>
                        </label>
                        <input
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-transparent focus:ring-2 focus:ring-emerald-500"
                            name="email" type="email" value="{{ old('email') }}" placeholder="@cmsText('contact.form_email_placeholder')"
                            required>

                        @error('email')
                            <span class="text-sm text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="grid gap-4 sm:gap-6 md:grid-cols-2">
                    <div>
                        <label
                            class="mb-1 block text-base font-medium text-gray-700 sm:mb-2 sm:text-lg">@cmsText('contact.mobile_label')<span
                                class="text-red-500">*</span></label>

                        <input class="input input-bordered w-full" name="mobile" type="tel"
                            value="{{ old('mobile') }}" pattern="[0-9]{10}" oninput="validateMobile(this)"
                            maxlength="10" placeholder="@cmsText('contact.mobile_placeholder')" required>
                        @error('mobile')
                            <span class="text-sm text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="mb-1 block text-base font-medium text-gray-700 sm:mb-2 sm:text-lg">
                            @cmsText('contact.address_label')</label>
                        <input
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-transparent focus:ring-2 focus:ring-emerald-500"
                            name="address" type="text" value="{{ old('address') }}"
                            placeholder="@cmsText('contact.address_placeholder')">
                        @error('address')
                            <span class="text-sm text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div>
                    <label
                        class="mb-1 block text-base font-medium text-gray-700 sm:mb-2 sm:text-lg">@cmsText('contact.message_label')</label>
                    <textarea
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-transparent focus:ring-2 focus:ring-emerald-500"
                        name="message" rows="5" placeholder="@cmsText('contact.message_placeholder')">{{ old('message') }}</textarea>

                    @error('message')
                        <span class="text-sm text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex">
                    <button
                        class="m-auto rounded-lg bg-emerald-600 px-6 py-3 text-base font-semibold text-white shadow-md transition-colors duration-300 hover:bg-emerald-700 sm:px-8 sm:py-4 sm:text-lg"
                        type="submit">
                        @cmsText('contact.send_button')
                    </button>
                </div>
            </form>
        </div>
        @endcmsVisible

        <!-- Map Section -->
        @cmsVisible('contact.show_map')
        <div class="mt-12 overflow-hidden rounded-2xl shadow-xl sm:mt-16">
            <iframe class="rounded-2xl"
                src="@cmsText('contact.map_embed_url')"
                style="border:0;" width="100%" height="450" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        @endcmsVisible

        <!-- CTA Section -->
        @cmsVisible('contact.show_app_promotion')
        <div class="mt-12 text-center sm:mt-16">
            <h3 class="mb-4 text-xl font-bold text-gray-800 sm:mb-6 sm:text-2xl">
                {{ app(\App\Support\CmsPageContent::class)->value('contact.app_title', __('messages.getin_JoinThousands')) }}</h3>
            @if (filled(config('services.android_app_link')))
                <a class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-6 py-3 text-base font-semibold text-white shadow-lg transition-all duration-300 hover:bg-emerald-700 hover:shadow-xl sm:px-8 sm:py-4 sm:text-lg"
                    href="{{ config('services.android_app_link') }}" target="_blank" rel="noopener noreferrer">
                    <i class="fas fa-download mr-2 sm:mr-3"></i>
                    @cmsText('contact.download_button')
                </a>
            @else
                <p class="text-gray-600">{{ app(\App\Support\CmsPageContent::class)->value('contact.app_description', 'The app download link is not available yet.') }}</p>
            @endif
            <p class="mt-3 text-sm text-gray-600 sm:mt-4 sm:text-base"> @cmsText('contact.app_store_note')
            </p>
        </div>
        @endcmsVisible
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function validateMobile(input) {
            input.value = input.value.replace(/\D/g, '').slice(0, 10);
        }



        document.addEventListener('DOMContentLoaded', function() {
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: "{{ session('success') }}",
                    timer: 7000, // Auto close after 3 seconds
                    showConfirmButton: false
                });
            @endif

            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: "{{ session('error') }}",
                    timer: 7000,
                    showConfirmButton: false
                });
            @endif
        });
    </script>

</x-guest-layout>
