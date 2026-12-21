<x-guest-layout brand="click-n-grow">
    @cmsVisible('trading.show_hero')
    <section class="trading-export-hero" aria-labelledby="trading-export-title">
        <img class="trading-export-hero__image" src="@cmsAsset('trading.hero_image')"
            alt="" fetchpriority="high">
        <div class="trading-export-hero__wash" aria-hidden="true"></div>
        <div class="trading-export-hero__content">
            <p class="trading-export-hero__eyebrow">@cmsText('trading.hero_eyebrow')</p>
            <h1 class="trading-export-hero__title" id="trading-export-title">
                @cmsText('trading.hero_title')
            </h1>
            <p class="trading-export-hero__description">
                @cmsText('trading.hero_description')
            </p>
            <div class="trading-export-hero__actions">
                <a class="trading-export-hero__button trading-export-hero__button--primary"
                    href="@cmsText('trading.hero_primary_url')">
                    @cmsText('trading.hero_primary_label') <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
                <a class="trading-export-hero__button trading-export-hero__button--secondary"
                    href="@cmsText('trading.hero_secondary_url')">
                    @cmsText('trading.hero_secondary_label') <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </section>
    @endcmsVisible

    @cmsVisible('trading.show_highlights')
    <section class="trading-export-highlights" aria-label="Trading and export advantages">
        <div class="trading-export-highlights__grid">
            <article class="trading-export-highlight">
                <span class="trading-export-highlight__icon" aria-hidden="true">
                    <i class="fas fa-leaf"></i>
                </span>
                <h2 class="trading-export-highlight__title">@cmsText('trading.highlight_1_title')</h2>
                <p class="trading-export-highlight__description">
                    @cmsText('trading.highlight_1_description')
                </p>
            </article>

            <article class="trading-export-highlight">
                <span class="trading-export-highlight__icon" aria-hidden="true">
                    <i class="fas fa-certificate"></i>
                </span>
                <h2 class="trading-export-highlight__title">@cmsText('trading.highlight_2_title')</h2>
                <p class="trading-export-highlight__description">
                    @cmsText('trading.highlight_2_description')
                </p>
            </article>

            <article class="trading-export-highlight">
                <span class="trading-export-highlight__icon" aria-hidden="true">
                    <i class="fas fa-truck"></i>
                </span>
                <h2 class="trading-export-highlight__title">@cmsText('trading.highlight_3_title')</h2>
                <p class="trading-export-highlight__description">
                    @cmsText('trading.highlight_3_description')
                </p>
            </article>

            <article class="trading-export-highlight">
                <span class="trading-export-highlight__icon" aria-hidden="true">
                    <i class="fas fa-globe"></i>
                </span>
                <h2 class="trading-export-highlight__title">@cmsText('trading.highlight_4_title')</h2>
                <p class="trading-export-highlight__description">
                    @cmsText('trading.highlight_4_description')
                </p>
            </article>
        </div>
    </section>
    @endcmsVisible

    @cmsVisible('trading.show_products')
    <section class="trading-export-products" aria-labelledby="trading-export-products-title">
        <header class="trading-export-products__header">
            <div>
                <p class="trading-export-products__eyebrow">@cmsText('trading.products_eyebrow')</p>
                <h2 class="trading-export-products__title" id="trading-export-products-title">
                    @cmsText('trading.products_title')
                </h2>
                <p class="trading-export-products__intro">
                    @cmsText('trading.products_intro')
                </p>
            </div>
            <a class="trading-export-products__all" href="@cmsText('trading.products_button_url')">
                @cmsText('trading.products_button') <i class="fas fa-arrow-right" aria-hidden="true"></i>
            </a>
        </header>

        @php
            $productImageByName = [
                'ashwagandha' => app(\App\Support\CmsPageContent::class)->value('trading.sample_product_1_image'),
                'tulsi' => app(\App\Support\CmsPageContent::class)->value('trading.sample_product_2_image'),
                'aloe vera' => app(\App\Support\CmsPageContent::class)->value('trading.sample_product_3_image'),
                'shatavari' => app(\App\Support\CmsPageContent::class)->value('trading.sample_product_4_image'),
                'moringa' => app(\App\Support\CmsPageContent::class)->value('trading.sample_product_5_image'),
                'amla' => app(\App\Support\CmsPageContent::class)->value('trading.sample_product_6_image'),
            ];
        @endphp

        @if ($crops->isNotEmpty())
            <div class="trading-export-products__grid">
                @foreach ($crops->take(6) as $crop)
                    <article class="trading-export-product">
                        @php
                            $managedImage = is_array($crop->images) && !empty($crop->images[0])
                                ? 'storage/' . $crop->images[0]
                                : null;
                            $productImage = $managedImage
                                ?? ($productImageByName[strtolower(trim($crop->name))] ?? null);
                        @endphp
                        @if ($productImage)
                            <img class="trading-export-product__image"
                                src="{{ asset($productImage) }}"
                                alt="{{ $crop->name }}" loading="lazy">
                        @else
                            <div class="trading-export-product__placeholder" aria-hidden="true">
                                <i class="fas fa-leaf"></i>
                            </div>
                        @endif
                        <div class="trading-export-product__body">
                            <h3 class="trading-export-product__name">{{ $crop->name }}</h3>
                            <p class="trading-export-product__description">
                                @cmsText('trading.product_card_description')
                            </p>
                            <a class="trading-export-product__link"
                                href="@cmsText('trading.hero_primary_url')"
                                aria-label="@cmsText('trading.product_inquiry_label') {{ $crop->name }}">
                                <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @elseif (!$hasManagedCrops)
            @php
                $sampleProducts = [
                    ['name' => app(\App\Support\CmsPageContent::class)->value('trading.sample_product_1_name'), 'parts' => app(\App\Support\CmsPageContent::class)->value('trading.sample_product_1_parts'), 'image' => $productImageByName['ashwagandha']],
                    ['name' => app(\App\Support\CmsPageContent::class)->value('trading.sample_product_2_name'), 'parts' => app(\App\Support\CmsPageContent::class)->value('trading.sample_product_2_parts'), 'image' => $productImageByName['tulsi']],
                    ['name' => app(\App\Support\CmsPageContent::class)->value('trading.sample_product_3_name'), 'parts' => app(\App\Support\CmsPageContent::class)->value('trading.sample_product_3_parts'), 'image' => $productImageByName['aloe vera']],
                    ['name' => app(\App\Support\CmsPageContent::class)->value('trading.sample_product_4_name'), 'parts' => app(\App\Support\CmsPageContent::class)->value('trading.sample_product_4_parts'), 'image' => $productImageByName['shatavari']],
                    ['name' => app(\App\Support\CmsPageContent::class)->value('trading.sample_product_5_name'), 'parts' => app(\App\Support\CmsPageContent::class)->value('trading.sample_product_5_parts'), 'image' => $productImageByName['moringa']],
                    ['name' => app(\App\Support\CmsPageContent::class)->value('trading.sample_product_6_name'), 'parts' => app(\App\Support\CmsPageContent::class)->value('trading.sample_product_6_parts'), 'image' => $productImageByName['amla']],
                ];
            @endphp

            <div class="trading-export-products__grid">
                @foreach ($sampleProducts as $product)
                    <article class="trading-export-product">
                        <img class="trading-export-product__image"
                            src="{{ asset($product['image']) }}"
                            alt="{{ $product['name'] }}" loading="lazy">
                        <div class="trading-export-product__body">
                            <h3 class="trading-export-product__name">{{ $product['name'] }}</h3>
                            <p class="trading-export-product__description">{{ $product['parts'] }}</p>
                            <a class="trading-export-product__link"
                                href="@cmsText('trading.hero_primary_url')"
                                aria-label="@cmsText('trading.product_inquiry_label') {{ $product['name'] }}">
                                <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <p class="text-center text-gray-600">@cmsText('trading.no_crops_message')</p>
        @endif
    </section>
    @endcmsVisible

    @cmsVisible('trading.show_process')
    <section class="trading-export-process" aria-labelledby="trading-export-process-title">
        <div class="trading-export-process__inner">
            <header class="trading-export-process__header">
                <p class="trading-export-process__eyebrow">@cmsText('trading.process_eyebrow')</p>
                <h2 class="trading-export-process__title" id="trading-export-process-title">
                    @cmsText('trading.process_title')
                </h2>
                <p class="trading-export-process__intro">
                    @cmsText('trading.process_intro')
                </p>
            </header>

            <ol class="trading-export-process__steps">
                <li class="trading-export-process__step">
                    <span class="trading-export-process__icon" aria-hidden="true">
                        <i class="fas fa-users"></i>
                    </span>
                    <span class="trading-export-process__label">@cmsText('trading.process_step_1')</span>
                </li>
                <li class="trading-export-process__step">
                    <span class="trading-export-process__icon" aria-hidden="true">
                        <i class="fas fa-seedling"></i>
                    </span>
                    <span class="trading-export-process__label">@cmsText('trading.process_step_2')</span>
                </li>
                <li class="trading-export-process__step">
                    <span class="trading-export-process__icon" aria-hidden="true">
                        <i class="fas fa-certificate"></i>
                    </span>
                    <span class="trading-export-process__label">@cmsText('trading.process_step_3')</span>
                </li>
                <li class="trading-export-process__step">
                    <span class="trading-export-process__icon" aria-hidden="true">
                        <i class="fas fa-gears"></i>
                    </span>
                    <span class="trading-export-process__label">@cmsText('trading.process_step_4')</span>
                </li>
                <li class="trading-export-process__step">
                    <span class="trading-export-process__icon" aria-hidden="true">
                        <i class="fas fa-box-open"></i>
                    </span>
                    <span class="trading-export-process__label">@cmsText('trading.process_step_5')</span>
                </li>
                <li class="trading-export-process__step">
                    <span class="trading-export-process__icon" aria-hidden="true">
                        <i class="fas fa-ship"></i>
                    </span>
                    <span class="trading-export-process__label">@cmsText('trading.process_step_6')</span>
                </li>
            </ol>
        </div>
    </section>
    @endcmsVisible

    @cmsVisible('trading.show_commitment')
    <section class="trading-export-commitment" aria-labelledby="trading-export-commitment-title">
        <div class="trading-export-commitment__inner">
            <div class="trading-export-commitment__content">
                <header class="trading-export-commitment__header">
                    <p class="trading-export-commitment__eyebrow">@cmsText('trading.commitment_eyebrow')</p>
                    <h2 class="trading-export-commitment__title" id="trading-export-commitment-title">
                        @cmsText('trading.commitment_title')
                    </h2>
                    <p class="trading-export-commitment__intro">
                        @cmsText('trading.commitment_intro')
                    </p>
                </header>

                <div class="trading-export-commitment__grid">
                    <article class="trading-export-commitment__item">
                        <span class="trading-export-commitment__icon" aria-hidden="true">
                            <i class="fas fa-flask"></i>
                        </span>
                        <div>
                            <h3>@cmsText('trading.commitment_item_1_title')</h3>
                            <p>@cmsText('trading.commitment_item_1_description')</p>
                        </div>
                    </article>
                    <article class="trading-export-commitment__item">
                        <span class="trading-export-commitment__icon" aria-hidden="true">
                            <i class="fas fa-certificate"></i>
                        </span>
                        <div>
                            <h3>@cmsText('trading.commitment_item_2_title')</h3>
                            <p>@cmsText('trading.commitment_item_2_description')</p>
                        </div>
                    </article>
                    <article class="trading-export-commitment__item">
                        <span class="trading-export-commitment__icon" aria-hidden="true">
                            <i class="fas fa-file-lines"></i>
                        </span>
                        <div>
                            <h3>@cmsText('trading.commitment_item_3_title')</h3>
                            <p>@cmsText('trading.commitment_item_3_description')</p>
                        </div>
                    </article>
                    <article class="trading-export-commitment__item">
                        <span class="trading-export-commitment__icon" aria-hidden="true">
                            <i class="fas fa-leaf"></i>
                        </span>
                        <div>
                            <h3>@cmsText('trading.commitment_item_4_title')</h3>
                            <p>@cmsText('trading.commitment_item_4_description')</p>
                        </div>
                    </article>
                </div>
            </div>

            <img class="trading-export-commitment__image" src="@cmsAsset('trading.commitment_image')"
                alt="Herbal products prepared for bulk shipping and export" loading="lazy">
        </div>
    </section>
    @endcmsVisible

    @cmsVisible('trading.show_markets')
    <section class="trading-export-markets" aria-labelledby="trading-export-markets-title">
        <div class="trading-export-markets__inner">
            <p class="trading-export-markets__eyebrow">@cmsText('trading.markets_eyebrow')</p>
            <h2 class="trading-export-markets__title" id="trading-export-markets-title">
                @cmsText('trading.markets_title')
            </h2>
            <p class="trading-export-markets__intro">
                @cmsText('trading.markets_intro')
            </p>

            <div class="trading-export-markets__grid">
                <article class="trading-export-market">
                    <span class="trading-export-market__icon" aria-hidden="true">
                        <i class="fas fa-leaf"></i>
                    </span>
                    <div>
                        <h3>@cmsText('trading.market_item_1_title')</h3>
                        <p>@cmsText('trading.market_item_1_description')</p>
                    </div>
                </article>

                <article class="trading-export-market">
                    <span class="trading-export-market__icon" aria-hidden="true">
                        <i class="fas fa-capsules"></i>
                    </span>
                    <div>
                        <h3>@cmsText('trading.market_item_2_title')</h3>
                        <p>@cmsText('trading.market_item_2_description')</p>
                    </div>
                </article>

                <article class="trading-export-market">
                    <span class="trading-export-market__icon" aria-hidden="true">
                        <i class="fas fa-pump-soap"></i>
                    </span>
                    <div>
                        <h3>@cmsText('trading.market_item_3_title')</h3>
                        <p>@cmsText('trading.market_item_3_description')</p>
                    </div>
                </article>

                <article class="trading-export-market">
                    <span class="trading-export-market__icon" aria-hidden="true">
                        <i class="fas fa-mug-hot"></i>
                    </span>
                    <div>
                        <h3>@cmsText('trading.market_item_4_title')</h3>
                        <p>@cmsText('trading.market_item_4_description')</p>
                    </div>
                </article>
            </div>
        </div>
    </section>
    @endcmsVisible
</x-guest-layout>
