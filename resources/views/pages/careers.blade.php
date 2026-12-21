<x-guest-layout brand="click-n-grow">
    @php
        $openingRows = [];
        foreach (preg_split('/\r\n|\r|\n/', app(\App\Support\CmsPageContent::class)->value('careers.opening_rows')) as $openingRow) {
            $parts = array_map('trim', explode('|', $openingRow, 2));
            if (count($parts) === 2 && $parts[0] !== '' && $parts[1] !== '') {
                $openingRows[] = $parts;
            }
        }
        $positionOptions = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', app(\App\Support\CmsPageContent::class)->value('careers.position_options'))));
    @endphp
    @cmsVisible('careers.show_hero')
    <section class="bg-emerald-950 px-5 py-16 text-white sm:py-20">
        <div class="mx-auto max-w-6xl">
            <p class="mb-3 font-bold uppercase tracking-[.18em] text-lime-300">@cmsText('careers.hero_eyebrow')</p>
            <h1 class="max-w-4xl text-4xl font-extrabold leading-tight sm:text-6xl">@cmsText('careers.hero_title')</h1>
            <p class="mt-6 max-w-3xl text-lg leading-relaxed text-emerald-50">@cmsText('careers.hero_description')</p>
            <a href="#current-openings" class="mt-8 inline-flex rounded-lg bg-lime-400 px-6 py-3 font-bold text-emerald-950 hover:bg-lime-300">@cmsText('careers.hero_button')</a>
        </div>
    </section>
    @endcmsVisible
    @cmsVisible('careers.show_mission')
    <section class="px-5 py-12 sm:py-16">
        <div class="mx-auto grid max-w-6xl gap-8 md:grid-cols-[1.1fr_.9fr]">
            <div>
                <p class="text-sm font-bold uppercase tracking-widest text-emerald-700">@cmsText('careers.mission_eyebrow')</p>
                <h2 class="mt-2 text-3xl font-extrabold text-emerald-950">@cmsText('careers.mission_title')</h2>
                <p class="mt-4 leading-relaxed text-slate-700">@cmsText('careers.mission_description')</p>
                <p class="mt-4 leading-relaxed text-slate-700">@cmsText('careers.culture_description')</p>
            </div>
            <div class="rounded-2xl bg-emerald-50 p-6 sm:p-8"><h2 class="text-2xl font-bold text-emerald-950">@cmsText('careers.team_title')</h2><p class="mt-3 leading-relaxed text-slate-700">@cmsText('careers.team_description')</p><a href="#apply" class="mt-5 inline-flex font-bold text-emerald-800 hover:underline">@cmsText('careers.team_button') <span class="ml-2" aria-hidden="true">→</span></a></div>
        </div>
    </section>
    @endcmsVisible
    @cmsVisible('careers.show_openings')
    <section id="current-openings" class="bg-stone-50 px-5 py-12 sm:py-16">
        <div class="mx-auto max-w-6xl">
            <p class="text-sm font-bold uppercase tracking-widest text-emerald-700">@cmsText('careers.openings_eyebrow')</p><h2 class="mt-2 text-3xl font-extrabold text-emerald-950">@cmsText('careers.openings_title')</h2>
            <div class="mt-6 overflow-x-auto rounded-xl border border-emerald-100 bg-white shadow-sm"><table class="w-full min-w-[640px] border-collapse text-left">
                <thead class="bg-emerald-900 text-white"><tr><th class="px-5 py-4">@cmsText('careers.department_heading')</th><th class="px-5 py-4">@cmsText('careers.roles_heading')</th></tr></thead>
                <tbody class="divide-y divide-emerald-100 text-slate-700">
                    @foreach ($openingRows as [$department, $roles])
                        <tr><th scope="row" class="px-5 py-4 font-semibold text-emerald-950">{{ $department }}</th><td class="px-5 py-4">{{ $roles }}</td></tr>
                    @endforeach
                </tbody>
            </table></div>
        </div>
    </section>
    @endcmsVisible
    @cmsVisible('careers.show_application')
    <section id="apply" class="px-5 py-12 sm:py-16">
        <div class="mx-auto grid max-w-6xl gap-8 lg:grid-cols-[.7fr_1.3fr]">
            <div><p class="text-sm font-bold uppercase tracking-widest text-emerald-700">@cmsText('careers.apply_eyebrow')</p><h2 class="mt-2 text-3xl font-extrabold text-emerald-950">@cmsText('careers.apply_title')</h2><p class="mt-4 leading-relaxed text-slate-700">@cmsText('careers.apply_description')</p><p class="mt-5 rounded-xl bg-emerald-50 p-4 text-sm leading-relaxed text-emerald-950">@cmsText('careers.privacy_notice') <a class="font-semibold underline" href="{{ route('privacy-policy') }}">@cmsText('careers.privacy_link_label')</a>.</p></div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
                @if (session('status'))<div role="status" class="mb-5 rounded-lg bg-green-50 p-4 font-semibold text-green-800">{{ session('status') }}</div>@endif
                @if ($errors->any())<div role="alert" class="mb-5 rounded-lg bg-red-50 p-4 text-sm text-red-800">Please review the required fields and your resume file.</div>@endif
                <form method="POST" action="{{ route('careers.store') }}" enctype="multipart/form-data" class="grid gap-5 sm:grid-cols-2">
                    @csrf
                    <label class="text-sm font-semibold text-slate-700">Full name *<input name="full_name" value="{{ old('full_name') }}" required autocomplete="name" class="mt-1 block w-full rounded-lg border-slate-300" /></label>
                    <label class="text-sm font-semibold text-slate-700">Mobile number *<input name="mobile_number" value="{{ old('mobile_number') }}" required type="tel" autocomplete="tel" class="mt-1 block w-full rounded-lg border-slate-300" /></label>
                    <label class="text-sm font-semibold text-slate-700">Email address *<input name="email" value="{{ old('email') }}" required type="email" autocomplete="email" class="mt-1 block w-full rounded-lg border-slate-300" /></label>
                    <label class="text-sm font-semibold text-slate-700">Current city and state *<input name="city_state" value="{{ old('city_state') }}" required autocomplete="address-level2" class="mt-1 block w-full rounded-lg border-slate-300" /></label>
                    <label class="text-sm font-semibold text-slate-700 sm:col-span-2">Position applied for *<select name="position" required class="mt-1 block w-full rounded-lg border-slate-300"><option value="">@cmsText('careers.position_placeholder')</option>@foreach ($positionOptions as $position)<option value="{{ $position }}" @selected(old('position') === $position)>{{ $position }}</option>@endforeach</select></label>
                    <label class="text-sm font-semibold text-slate-700">Highest qualification *<input name="highest_qualification" value="{{ old('highest_qualification') }}" required class="mt-1 block w-full rounded-lg border-slate-300" /></label>
                    <label class="text-sm font-semibold text-slate-700">Specialization / degree *<input name="specialization" value="{{ old('specialization') }}" required class="mt-1 block w-full rounded-lg border-slate-300" /></label>
                    <label class="text-sm font-semibold text-slate-700">Total work experience<input name="work_experience" value="{{ old('work_experience') }}" placeholder="For example, 2 years" class="mt-1 block w-full rounded-lg border-slate-300" /></label>
                    <label class="text-sm font-semibold text-slate-700">Resume / CV *<input name="resume" required type="file" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" class="mt-1 block w-full rounded-lg border border-slate-300 p-2 text-sm" /><span class="mt-1 block text-xs font-normal text-slate-500">PDF, DOC, or DOCX; maximum 5 MB.</span></label>
                    <label class="flex items-start gap-3 text-sm text-slate-700 sm:col-span-2"><input name="privacy_consent" value="1" required type="checkbox" @checked(old('privacy_consent')) class="mt-1 rounded border-slate-300 text-emerald-700" /><span>I have read the Privacy Policy and consent to the use of my information for recruitment and related communication. *</span></label>
                    <button type="submit" class="rounded-lg bg-emerald-800 px-6 py-3 font-bold text-white hover:bg-emerald-900 sm:col-span-2 sm:justify-self-start">Submit Application</button>
                </form>
            </div>
        </div>
    </section>
    @endcmsVisible
</x-guest-layout>
