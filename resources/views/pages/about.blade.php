<x-guest-layout brand="click-n-grow">
    @cmsVisible('about.show_hero')
    <section class="about-hero" aria-labelledby="about-hero-title">
        <img class="about-hero__image" src="@cmsAsset('about.hero_image')"
            alt="Farmer tending herbal crops in a green field" fetchpriority="high">
        <div class="about-hero__content">
            <p class="about-hero__eyebrow"><span aria-hidden="true"></span>@cmsText('about.hero_eyebrow')</p>
            <h1 class="about-hero__title" id="about-hero-title">@cmsText('about.hero_title')</h1>
            <p class="about-hero__tagline">@cmsText('about.hero_tagline')</p>
            <p class="about-hero__description">
                @cmsText('about.hero_description')
            </p>
            <a class="about-hero__button" href="@cmsText('about.hero_button_url')">@cmsText('about.hero_button_label') <span aria-hidden="true">→</span></a>
        </div>
    </section>
    @endcmsVisible

    @cmsVisible('about.show_bigger_picture')
    <section class="about-bigger-picture" id="about-bigger-picture" aria-labelledby="about-bigger-picture-title">
        <div class="about-bigger-picture__inner">
            <div class="about-bigger-picture__content">
                <p class="about-bigger-picture__eyebrow"><span aria-hidden="true"></span> @cmsText('about.bigger_picture_eyebrow')</p>
                <h2 class="about-bigger-picture__title" id="about-bigger-picture-title">
                    @cmsText('about.bigger_picture_title')
                </h2>
                <p class="about-bigger-picture__description">
                    @cmsText('about.bigger_picture_description')
                </p>
            </div>

            <div class="about-bigger-picture__visual" aria-hidden="true">
                <img src="@cmsAsset('about.bigger_picture_image')" alt="">
            </div>
        </div>
    </section>
    @endcmsVisible

    @cmsVisible('about.show_farmers')
    <section class="about-farmers" aria-labelledby="about-farmers-title">
        <div class="about-farmers__inner">
            <p class="about-farmers__eyebrow"><span aria-hidden="true"></span> @cmsText('about.farmers_eyebrow')</p>
            <h2 class="about-farmers__title" id="about-farmers-title">@cmsText('about.farmers_title')</h2>
            <p class="about-farmers__lede">
                @cmsText('about.farmers_lede')
            </p>

            <div class="about-farmers__grid">
                <article class="about-farmers__card">
                    <div class="about-farmers__image about-farmers__image--soil" role="img" aria-label="@cmsText('about.farmer_question_1')" style="background-image: url('{{ app(\App\Support\CmsPageContent::class)->asset('about.farmer_image_1') }}')"></div>
                    <div class="about-farmers__meta">
                        <span class="about-farmers__number">01</span>
                        <span class="about-farmers__icon" aria-hidden="true">✦</span>
                    </div>
                    <h3 class="about-farmers__question">@cmsText('about.farmer_question_1')</h3>
                    <div class="about-farmers__panel about-farmers__panel--challenge">
                        <h4>@cmsText('about.farmer_challenge_label')</h4>
                        <p>@cmsText('about.farmer_challenge_1')</p>
                    </div>
                    <div class="about-farmers__panel about-farmers__panel--solution">
                        <h4>@cmsText('about.farmer_solution_label')</h4>
                        <p>@cmsText('about.farmer_solution_1')</p>
                    </div>
                </article>

                <article class="about-farmers__card">
                    <div class="about-farmers__image about-farmers__image--seeds" role="img" aria-label="@cmsText('about.farmer_question_2')" style="background-image: url('{{ app(\App\Support\CmsPageContent::class)->asset('about.farmer_image_2') }}')"></div>
                    <div class="about-farmers__meta">
                        <span class="about-farmers__number">02</span>
                        <span class="about-farmers__icon" aria-hidden="true">✦</span>
                    </div>
                    <h3 class="about-farmers__question">@cmsText('about.farmer_question_2')</h3>
                    <div class="about-farmers__panel about-farmers__panel--challenge">
                        <h4>@cmsText('about.farmer_challenge_label')</h4>
                        <p>@cmsText('about.farmer_challenge_2')</p>
                    </div>
                    <div class="about-farmers__panel about-farmers__panel--solution">
                        <h4>@cmsText('about.farmer_solution_label')</h4>
                        <p>@cmsText('about.farmer_solution_2')</p>
                    </div>
                </article>

                <article class="about-farmers__card">
                    <div class="about-farmers__image about-farmers__image--crop" role="img" aria-label="@cmsText('about.farmer_question_3')" style="background-image: url('{{ app(\App\Support\CmsPageContent::class)->asset('about.farmer_image_3') }}')"></div>
                    <div class="about-farmers__meta">
                        <span class="about-farmers__number">03</span>
                        <span class="about-farmers__icon" aria-hidden="true">✦</span>
                    </div>
                    <h3 class="about-farmers__question">@cmsText('about.farmer_question_3')</h3>
                    <div class="about-farmers__panel about-farmers__panel--challenge">
                        <h4>@cmsText('about.farmer_challenge_label')</h4>
                        <p>@cmsText('about.farmer_challenge_3')</p>
                    </div>
                    <div class="about-farmers__panel about-farmers__panel--solution">
                        <h4>@cmsText('about.farmer_solution_label')</h4>
                        <p>@cmsText('about.farmer_solution_3')</p>
                    </div>
                </article>

                <article class="about-farmers__card">
                    <div class="about-farmers__image about-farmers__image--harvest" role="img" aria-label="@cmsText('about.farmer_question_4')" style="background-image: url('{{ app(\App\Support\CmsPageContent::class)->asset('about.farmer_image_4') }}')"></div>
                    <div class="about-farmers__meta">
                        <span class="about-farmers__number">04</span>
                        <span class="about-farmers__icon" aria-hidden="true">✦</span>
                    </div>
                    <h3 class="about-farmers__question">@cmsText('about.farmer_question_4')</h3>
                    <div class="about-farmers__panel about-farmers__panel--challenge">
                        <h4>@cmsText('about.farmer_challenge_label')</h4>
                        <p>@cmsText('about.farmer_challenge_4')</p>
                    </div>
                    <div class="about-farmers__panel about-farmers__panel--solution">
                        <h4>@cmsText('about.farmer_solution_label')</h4>
                        <p>@cmsText('about.farmer_solution_4')</p>
                    </div>
                </article>

                <article class="about-farmers__card">
                    <div class="about-farmers__image about-farmers__image--market" role="img" aria-label="@cmsText('about.farmer_question_5')" style="background-image: url('{{ app(\App\Support\CmsPageContent::class)->asset('about.farmer_image_5') }}')"></div>
                    <div class="about-farmers__meta">
                        <span class="about-farmers__number">05</span>
                        <span class="about-farmers__icon" aria-hidden="true">✦</span>
                    </div>
                    <h3 class="about-farmers__question">@cmsText('about.farmer_question_5')</h3>
                    <div class="about-farmers__panel about-farmers__panel--challenge">
                        <h4>@cmsText('about.farmer_challenge_label')</h4>
                        <p>@cmsText('about.farmer_challenge_5')</p>
                    </div>
                    <div class="about-farmers__panel about-farmers__panel--solution">
                        <h4>@cmsText('about.farmer_solution_label')</h4>
                        <p>@cmsText('about.farmer_solution_5')</p>
                    </div>
                </article>
            </div>
        </div>
    </section>
    @endcmsVisible

    @cmsVisible('about.show_cta')
    <section class="about-cta" aria-labelledby="about-cta-title">
        <div class="about-cta__inner">
            <h2 class="about-cta__title" id="about-cta-title">@cmsText('about.cta_title')</h2>
            <p class="about-cta__description">@cmsText('about.cta_description')</p>
            <div class="about-cta__actions">
                <a href="@cmsText('about.cta_primary_url')" class="about-cta__button about-cta__button--primary">@cmsText('about.cta_primary_label') <span aria-hidden="true">→</span></a>
                <a href="@cmsText('about.cta_partner_url')" class="about-cta__button about-cta__button--secondary">@cmsText('about.cta_partner_label') <span aria-hidden="true">→</span></a>
                <a href="@cmsText('about.cta_team_url')" class="about-cta__button about-cta__button--secondary">@cmsText('about.cta_team_label') <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>
    @endcmsVisible

    @cmsVisible('about.show_directors')
    <section class="about-directors" aria-labelledby="about-directors-title">
        <div class="about-directors__inner">
            <div class="about-directors__heading">
                <div>
                    <p class="about-directors__eyebrow"><span aria-hidden="true"></span> @cmsText('about.directors_eyebrow')</p>
                    <h2 class="about-directors__title" id="about-directors-title">@cmsText('about.directors_title')</h2>
                </div>
                <p class="about-directors__intro">@cmsText('about.directors_intro')</p>
            </div>

            <div class="about-directors__grid">
                <article class="about-director">
                    <img class="about-director__portrait" src="@cmsAsset('about.director_1_image')" alt="@cmsText('about.director_1_name')" loading="lazy">
                    <div class="about-director__content">
                        <h3 class="about-director__name">@cmsText('about.director_1_name')</h3>
                        <p class="about-director__role">@cmsText('about.director_1_role')</p>
                        <p class="about-director__department">@cmsText('about.director_1_department')</p>
                        <p class="about-director__bio">@cmsText('about.director_1_bio')</p>
                        <blockquote class="about-director__quote">@cmsText('about.director_1_quote')</blockquote>
                    </div>
                </article>

                <article class="about-director">
                    <img class="about-director__portrait" src="@cmsAsset('about.director_2_image')" alt="@cmsText('about.director_2_name')" loading="lazy">
                    <div class="about-director__content">
                        <h3 class="about-director__name">@cmsText('about.director_2_name')</h3>
                        <p class="about-director__role">@cmsText('about.director_2_role')</p>
                        <p class="about-director__department">@cmsText('about.director_2_department')</p>
                        <p class="about-director__bio">@cmsText('about.director_2_bio')</p>
                        <blockquote class="about-director__quote">@cmsText('about.director_2_quote')</blockquote>
                    </div>
                </article>
            </div>
        </div>
    </section>
    @endcmsVisible

    @cmsVisible('about.show_herbal')
    <section class="about-herbal" aria-labelledby="about-herbal-title">
        <div class="about-herbal__inner">
            <p class="about-herbal__eyebrow"><span aria-hidden="true"></span> @cmsText('about.herbal_eyebrow')</p>
            <h2 class="about-herbal__title" id="about-herbal-title">@cmsText('about.herbal_title')</h2>
            <p class="about-herbal__description">
                @cmsText('about.herbal_description')
            </p>

            <figure class="about-herbal__visual">
                <img src="@cmsAsset('about.herbal_image')" alt="Organized supply of medicinal plant raw materials" loading="lazy">
                <figcaption>@cmsText('about.herbal_image_caption')</figcaption>
            </figure>

            <div class="about-herbal__grid">
                <article class="about-herbal__item">
                    <div class="about-herbal__icon about-herbal__icon--organized"><i class="fas fa-users" aria-hidden="true"></i></div>
                    <h3>@cmsText('about.herbal_item_1_title')</h3>
                    <p>@cmsText('about.herbal_item_1_description')</p>
                </article>
                <article class="about-herbal__item">
                    <div class="about-herbal__icon about-herbal__icon--quality"><i class="fas fa-certificate" aria-hidden="true"></i></div>
                    <h3>@cmsText('about.herbal_item_2_title')</h3>
                    <p>@cmsText('about.herbal_item_2_description')</p>
                </article>
                <article class="about-herbal__item">
                    <div class="about-herbal__icon about-herbal__icon--aggregation"><i class="fas fa-cubes" aria-hidden="true"></i></div>
                    <h3>@cmsText('about.herbal_item_3_title')</h3>
                    <p>@cmsText('about.herbal_item_3_description')</p>
                </article>
                <article class="about-herbal__item">
                    <div class="about-herbal__icon about-herbal__icon--partnership"><i class="fas fa-handshake" aria-hidden="true"></i></div>
                    <h3>@cmsText('about.herbal_item_4_title')</h3>
                    <p>@cmsText('about.herbal_item_4_description')</p>
                </article>
            </div>
        </div>
    </section>
    @endcmsVisible

    @cmsVisible('about.show_investors')
    <section class="about-investors" aria-labelledby="about-investors-title">
        <div class="about-investors__inner">
            <div class="about-investors__content">
                <p class="about-investors__eyebrow"><span aria-hidden="true"></span> @cmsText('about.investors_eyebrow')</p>
                <h2 class="about-investors__title" id="about-investors-title">@cmsText('about.investors_title')</h2>
                <p class="about-investors__description">
                    @cmsText('about.investors_description')
                </p>

            </div>

            <div class="about-investors__visual" aria-hidden="true">
                <img class="about-investors__photo" src="@cmsAsset('about.investors_image')" alt="" loading="lazy">
                <div class="about-investors__visual-bg"></div>
                <div class="about-investors__chart">
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                <div class="about-investors__plant-wrap">
                    <div class="about-investors__plant">
                        <span class="about-investors__leaf about-investors__leaf--one"></span>
                        <span class="about-investors__leaf about-investors__leaf--two"></span>
                        <span class="about-investors__leaf about-investors__leaf--three"></span>
                        <span class="about-investors__leaf about-investors__leaf--four"></span>
                    </div>
                </div>
            </div>

            <div class="about-investors__stats" aria-label="Business value pillars">
                <div class="about-investors__stat">
                    <span class="about-investors__icon" aria-hidden="true">
                        <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 48.5V20.5M22 48.5V14.5M34 48.5V26.5M46 48.5V18.5M54 48.5V10.5" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path d="M8 52H56" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                    </span>
                    <span class="about-investors__label">@cmsText('about.investor_pillar_1')</span>
                </div>
                <div class="about-investors__stat">
                    <span class="about-investors__icon" aria-hidden="true">
                        <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M32 12v40M18 21h28M18 43h28" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path d="M24 12h16v8H24zm0 22h16v8H24z" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M10 18l7-7m30 0 7 7M10 46l7 7m30-7 7 7" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                    </span>
                    <span class="about-investors__label">@cmsText('about.investor_pillar_2')</span>
                </div>
                <div class="about-investors__stat">
                    <span class="about-investors__icon" aria-hidden="true">
                        <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="22" cy="24" r="8" stroke="currentColor" stroke-width="3"/><circle cx="42" cy="24" r="8" stroke="currentColor" stroke-width="3"/><path d="M12 48c2-8 8-12 18-12s16 4 18 12" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path d="M32 48V36" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                    </span>
                    <span class="about-investors__label">@cmsText('about.investor_pillar_3')</span>
                </div>
                <div class="about-investors__stat">
                    <span class="about-investors__icon" aria-hidden="true">
                        <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M24 18c0-4 4-7 8-7s8 3 8 7-4 7-8 7-8-3-8-7Zm0 28c0-4 4-7 8-7s8 3 8 7-4 7-8 7-8-3-8-7ZM16 28c0-4 4-7 8-7s8 3 8 7-4 7-8 7-8-3-8-7Zm24 0c0-4 4-7 8-7s8 3 8 7-4 7-8 7-8-3-8-7Z" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M10 22v20c0 4 4 8 8 8h3" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path d="M54 22v20c0 4-4 8-8 8h-3" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                    </span>
                    <span class="about-investors__label">@cmsText('about.investor_pillar_4')</span>
                </div>
            </div>
        </div>
    </section>
    @endcmsVisible

    @cmsVisible('about.show_approach')
    <section class="about-approach" aria-labelledby="about-approach-title">
        <div class="about-approach__inner">
            <p class="about-approach__eyebrow"><span aria-hidden="true"></span> @cmsText('about.approach_eyebrow')</p>
            <h2 class="about-approach__title" id="about-approach-title">@cmsText('about.approach_title')</h2>
            <p class="about-approach__description">@cmsText('about.approach_description')</p>

            <div class="about-approach__steps">
                <div class="about-approach__step">
                    <div class="about-approach__icon"><i class="fas fa-users" aria-hidden="true"></i></div>
                    <div class="about-approach__meta">
                        <strong>01</strong>
                        <span class="about-approach__arrow">→</span>
                    </div>
                    <h3>@cmsText('about.approach_step_1')</h3>
                </div>
                <div class="about-approach__step">
                    <div class="about-approach__icon"><i class="fas fa-seedling" aria-hidden="true"></i></div>
                    <div class="about-approach__meta">
                        <strong>02</strong>
                        <span class="about-approach__arrow">→</span>
                    </div>
                    <h3>@cmsText('about.approach_step_2')</h3>
                </div>
                <div class="about-approach__step">
                    <div class="about-approach__icon"><i class="fas fa-cubes" aria-hidden="true"></i></div>
                    <div class="about-approach__meta">
                        <strong>03</strong>
                        <span class="about-approach__arrow">→</span>
                    </div>
                    <h3>@cmsText('about.approach_step_3')</h3>
                </div>
                <div class="about-approach__step">
                    <div class="about-approach__icon"><i class="fas fa-user-check" aria-hidden="true"></i></div>
                    <div class="about-approach__meta">
                        <strong>04</strong>
                        <span class="about-approach__arrow">→</span>
                    </div>
                    <h3>@cmsText('about.approach_step_4')</h3>
                </div>
                <div class="about-approach__step">
                    <div class="about-approach__icon"><i class="fas fa-warehouse" aria-hidden="true"></i></div>
                    <div class="about-approach__meta">
                        <strong>05</strong>
                        <span class="about-approach__arrow">→</span>
                    </div>
                    <h3>@cmsText('about.approach_step_5')</h3>
                </div>
                <div class="about-approach__step">
                    <div class="about-approach__icon"><i class="fas fa-globe" aria-hidden="true"></i></div>
                    <div class="about-approach__meta">
                        <strong>06</strong>
                    </div>
                    <h3>@cmsText('about.approach_step_6')</h3>
                </div>
            </div>

            <div class="about-approach__bottom">
                <article class="about-approach__panel">
                    <div class="about-approach__panel-icon"><i class="fas fa-compass" aria-hidden="true"></i></div>
                    <h3>@cmsText('about.vision_title')</h3>
                    <p>@cmsText('about.vision_text')</p>
                </article>
                <article class="about-approach__panel about-approach__panel--alt">
                    <div class="about-approach__panel-icon"><i class="fas fa-compass" aria-hidden="true"></i></div>
                    <h3>@cmsText('about.mission_title')</h3>
                    <p>@cmsText('about.mission_text')</p>
                </article>
            </div>
        </div>
    </section>
    @endcmsVisible

    @cmsVisible('about.show_story')
    <section class="about-story-final" aria-labelledby="about-story-final-title">
        <div class="about-story-final__inner">
            <div class="about-story-final__content">
                <p class="about-story-final__eyebrow">@cmsText('about.story_eyebrow')</p>
                <h2 class="about-story-final__title" id="about-story-final-title">@cmsText('about.story_title')</h2>
                <p class="about-story-final__lead">@cmsText('about.story_lead')</p>
                <p class="about-story-final__description">@cmsText('about.story_description')</p>
                <a href="@cmsText('about.story_button_url')" class="about-story-final__button">@cmsText('about.story_button_label') <span aria-hidden="true">→</span></a>
            </div>

            <div class="about-story-final__visual">
                <img src="@cmsAsset('about.story_image')" alt="Farmers harvesting medicinal crops together" class="about-story-final__image" loading="lazy">
                <div class="about-story-final__badge">
                    <span>@cmsText('about.story_badge_1')</span>
                    <span>@cmsText('about.story_badge_2')</span>
                    <span>@cmsText('about.story_badge_3')</span>
                    <span>@cmsText('about.story_badge_4')</span>
                </div>
            </div>
        </div>
    </section>
    @endcmsVisible

</x-guest-layout>
