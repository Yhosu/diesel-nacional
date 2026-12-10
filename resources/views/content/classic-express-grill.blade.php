<x-master-layout>
    @section('title', __('diesel.express_grill.page_title'))
    @section('description', __('diesel.express_grill.meta_description'))
    @section('keywords', 'Classic & Express Grill, Chancho a la Cruz, To Go, Takeaway, ' . __('diesel.seo.keywords'))
    @section('canonical', route('classic-express-grill'))
    @section('og_image', asset('assets/express-grill/Fotos%20para%20Banner%20Dn/IMG_8353.jpeg'))

    @push('head')
    <style>
        .grill-badge {
            display: inline-block;
            padding: 4px 12px;
            border: 1px solid #C19D60;
            color: #C19D60;
            font-size: 11px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 10px;
            font-family: 'Courier New', monospace;
            background: rgba(20, 20, 20, 0.72);
        }
        .grill-section-block {
            padding: 105px 0;
            position: relative;
        }
        /* Mosaic Grid: 1 large column + 2 equal rows */
        .grill-mosaic-grid {
            display: grid;
            grid-template-columns: 1.15fr 1fr;
            grid-template-rows: repeat(2, 315px);
            gap: 28px;
            grid-auto-flow: dense;
        }
        .grill-mosaic-grid.is-reversed {
            grid-template-columns: 1fr 1.15fr;
        }
        .grill-mosaic-featured {
            grid-column: 1;
            grid-row: 1 / span 2;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(193, 157, 96, 0.28);
            background: #1b1b1b;
        }
        .grill-mosaic-grid.is-reversed .grill-mosaic-featured {
            grid-column: 2;
            grid-row: 1 / span 2;
        }
        .grill-mosaic-grid.is-reversed .grill-mosaic-row {
            grid-column: 1;
        }
        .grill-mosaic-featured .grid-item-holder {
            height: 100%;
            width: 100%;
        }
        .grill-mosaic-featured img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .grill-featured-overlay {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            padding: 36px 28px 28px;
            background: linear-gradient(to top, rgba(14, 14, 14, 0.96) 0%, rgba(14, 14, 14, 0.78) 55%, rgba(14, 14, 14, 0) 100%);
            text-align: left;
            z-index: 3;
            pointer-events: none;
        }
        .grill-featured-overlay h3 {
            color: #ffffff;
            font-size: 23px;
            margin-bottom: 8px;
        }
        .grill-featured-overlay p {
            color: rgba(255, 255, 255, 0.84);
            font-size: 14px;
            line-height: 1.65;
            margin: 0;
            max-width: 92%;
        }
        .grill-mosaic-row {
            display: grid;
            grid-template-columns: 46% 54%;
            height: 100%;
            overflow: hidden;
            border: 1px solid rgba(193, 157, 96, 0.24);
            background: #212121;
        }
        .grill-mosaic-row .grid-item-holder {
            height: 100%;
            width: 100%;
        }
        .grill-mosaic-row img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .grill-row-body {
            padding: 22px 22px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            text-align: left;
            background: #212121;
        }
        .grill-row-body h3 {
            color: #ffffff;
            font-size: 18px;
            margin-bottom: 8px;
            line-height: 1.3;
        }
        .grill-row-body p {
            color: rgba(255, 255, 255, 0.78);
            font-size: 13px;
            line-height: 1.58;
            margin: 0;
        }

        /* Orders & Pickup Section */
        .grill-orders-section {
            padding: 105px 0 115px;
            position: relative;
        }
        .grill-orders-subtitle {
            color: rgba(255, 255, 255, 0.78);
            font-size: 14.5px;
            max-width: 620px;
            margin: 18px auto 0;
            line-height: 1.7;
        }
        .grill-order-panel {
            background: rgba(24, 24, 24, 0.94);
            border: 1px solid rgba(193, 157, 96, 0.35);
            padding: 50px 40px 44px;
            position: relative;
            margin-top: 20px;
        }
        .grill-orders-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 26px;
        }
        .grill-order-card {
            background: #212121;
            border: 1px solid rgba(193, 157, 96, 0.22);
            padding: 34px 24px;
            text-align: center;
            transition: border-color 0.3s ease, transform 0.3s ease;
        }
        .grill-order-card:hover {
            border-color: #C19D60;
            transform: translateY(-3px);
        }
        .grill-order-icon {
            width: 62px;
            height: 62px;
            border-radius: 50%;
            border: 1px solid rgba(193, 157, 96, 0.55);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            background: rgba(193, 157, 96, 0.08);
        }
        .grill-order-icon i {
            color: #C19D60;
            font-size: 24px;
        }
        .grill-order-card .order-label {
            display: block;
            color: #C19D60;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1.6px;
            margin-bottom: 8px;
        }
        .grill-order-card .order-value {
            display: block;
            color: #ffffff;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .grill-order-card a.order-value:hover {
            color: #C19D60;
        }
        .grill-order-card .order-note {
            color: rgba(255, 255, 255, 0.65);
            font-size: 12.5px;
            margin: 0;
        }
        .grill-orders-actions {
            margin-top: 42px;
            padding-top: 34px;
            border-top: 1px solid rgba(193, 157, 96, 0.2);
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 18px;
        }
        .grill-orders-actions .btn {
            margin-top: 0;
            float: none;
        }

        @media (max-width: 991px) {
            .grill-mosaic-grid,
            .grill-mosaic-grid.is-reversed {
                grid-template-columns: 1fr;
                grid-template-rows: auto;
            }
            .grill-mosaic-featured,
            .grill-mosaic-grid.is-reversed .grill-mosaic-featured,
            .grill-mosaic-grid.is-reversed .grill-mosaic-row {
                grid-column: auto;
                grid-row: auto;
            }
            .grill-mosaic-featured {
                height: 430px;
            }
            .grill-mosaic-row {
                grid-template-columns: 42% 58%;
                min-height: 250px;
            }
            .grill-orders-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            .grill-order-panel {
                padding: 32px 22px;
            }
        }
        @media (max-width: 600px) {
            .grill-mosaic-featured {
                height: 350px;
            }
            .grill-mosaic-row {
                grid-template-columns: 1fr;
                grid-template-rows: 220px auto;
            }
            .grill-section-block {
                padding: 60px 0;
            }
            .grill-orders-section {
                padding: 75px 0 85px;
            }
        }
    </style>
    @endpush

    @php
        $waUrl = 'https://api.whatsapp.com/send?phone=59170155405&text=' . rawurlencode(__('diesel.express_grill.orders.whatsapp_prefill'));
    @endphp

    <div class="content woocommerce">
        <!-- Hero Section -->
        <section class="parallax-section hero-section hidden-section" data-scrollax-parent="true">
            <div class="bg par-elem" data-bg="{{ asset('assets/express-grill/Fotos%20para%20Banner%20Dn/IMG_8353.jpeg') }}" data-scrollax="properties: { translateY: '30%' }"></div>
            <div class="overlay op7"></div>
            <div class="container_tmp">
                <div class="section-title">
                    <h4 class="font-courier_new">{{ __('diesel.express_grill.hero_eyebrow') }}</h4>
                    <h2 class="font-magneto">Diesel Nacional</h2>
                    <h3 class="titlefont__menu font-courier_new">{{ __('diesel.express_grill.hero_subtitle') }}</h3>
                    <div class="dots-separator fl-wrap"><span></span></div>
                </div>
            </div>
            <div class="brush-dec"></div>
        </section>

        <!-- Sticky Section Nav + Content -->
        <section class="small-top-padding dark-bg">
            <nav class="scroll-nav scroll-init">
                <ul>
                    <li><a class="scroll-link act-scrlink" href="#chancho-cruz"><span>{{ __('diesel.express_grill.nav.chancho') }}</span></a></li>
                    <li><a class="scroll-link" href="#classic-to-go"><span>{{ __('diesel.express_grill.nav.classic') }}</span></a></li>
                    <li><a class="scroll-link" href="#express-grill"><span>{{ __('diesel.express_grill.nav.express') }}</span></a></li>
                    <li><a class="scroll-link" href="#pedidos"><span>{{ __('diesel.express_grill.nav.orders') }}</span></a></li>
                </ul>
            </nav>
            <div class="brush-dec2 brush-dec_bottom"></div>

            <!-- 1. Chancho a la Cruz / A la Leña -->
            <div id="chancho-cruz" class="grill-section-block">
                <div class="container_tmp">
                    <div class="section-title">
                        <h4 class="font-courier_new">{{ __('diesel.express_grill.sec1.eyebrow') }}</h4>
                        <h2 class="font-magneto">{{ __('diesel.express_grill.sec1.title') }}</h2>
                        <div class="dots-separator fl-wrap"><span></span></div>
                    </div>

                    <div class="cards-wrap fl-wrap">
                        <div class="grill-mosaic-grid lightgallery">
                            <div class="grill-mosaic-featured">
                                <div class="grid-item-holder hov_zoom">
                                    <a href="{{ asset('assets/express-grill/Fotos%20para%20Banner%20Dn/IMG_8353.jpeg') }}" class="box-media-zoom popup-image"><i class="fal fa-search"></i></a>
                                    <img src="{{ asset('assets/express-grill/Fotos%20para%20Banner%20Dn/IMG_8353.jpeg') }}" alt="{{ __('diesel.express_grill.sec1.items.main.title') }}">
                                    <div class="grill-featured-overlay">
                                        <span class="grill-badge">{{ __('diesel.express_grill.sec1.items.main.badge') }}</span>
                                        <h3 class="font-courier_new">{{ __('diesel.express_grill.sec1.items.main.title') }}</h3>
                                        <p class="font-poppins">{{ __('diesel.express_grill.sec1.items.main.desc') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="grill-mosaic-row">
                                <div class="grid-item-holder hov_zoom">
                                    <a href="{{ asset('assets/express-grill/Fotos%20para%20Banner%20Dn/IMG_8272.jpeg') }}" class="box-media-zoom popup-image"><i class="fal fa-search"></i></a>
                                    <img src="{{ asset('assets/express-grill/Fotos%20para%20Banner%20Dn/IMG_8272.jpeg') }}" alt="{{ __('diesel.express_grill.sec1.items.top.title') }}">
                                </div>
                                <div class="grill-row-body">
                                    <span class="grill-badge">{{ __('diesel.express_grill.sec1.items.top.badge') }}</span>
                                    <h3 class="font-courier_new">{{ __('diesel.express_grill.sec1.items.top.title') }}</h3>
                                    <p class="font-poppins">{{ __('diesel.express_grill.sec1.items.top.desc') }}</p>
                                </div>
                            </div>

                            <div class="grill-mosaic-row">
                                <div class="grid-item-holder hov_zoom">
                                    <a href="{{ asset('assets/express-grill/Fotos%20para%20Banner%20Dn/DSC08226.jpeg') }}" class="box-media-zoom popup-image"><i class="fal fa-search"></i></a>
                                    <img src="{{ asset('assets/express-grill/Fotos%20para%20Banner%20Dn/DSC08226.jpeg') }}" alt="{{ __('diesel.express_grill.sec1.items.bottom.title') }}">
                                </div>
                                <div class="grill-row-body">
                                    <span class="grill-badge">{{ __('diesel.express_grill.sec1.items.bottom.badge') }}</span>
                                    <h3 class="font-courier_new">{{ __('diesel.express_grill.sec1.items.bottom.title') }}</h3>
                                    <p class="font-poppins">{{ __('diesel.express_grill.sec1.items.bottom.desc') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="section-dec sec-dec_top"></div>
                        <div class="section-dec sec-dec_bottom"></div>
                    </div>
                </div>
            </div>

            <div class="container_tmp"><div class="bold-separator"><span></span></div></div>

            <!-- 2. Classic To Go -->
            <div id="classic-to-go" class="grill-section-block">
                <div class="container_tmp">
                    <div class="section-title">
                        <h4 class="font-courier_new">{{ __('diesel.express_grill.sec2.eyebrow') }}</h4>
                        <h2 class="font-magneto">{{ __('diesel.express_grill.sec2.title') }}</h2>
                        <div class="dots-separator fl-wrap"><span></span></div>
                    </div>

                    <div class="cards-wrap fl-wrap">
                        <div class="grill-mosaic-grid is-reversed lightgallery">
                            <div class="grill-mosaic-featured">
                                <div class="grid-item-holder hov_zoom">
                                    <a href="{{ asset('assets/express-grill/Fotos%20para%20Banner%20Dn/IMG_5081.jpeg') }}" class="box-media-zoom popup-image"><i class="fal fa-search"></i></a>
                                    <img src="{{ asset('assets/express-grill/Fotos%20para%20Banner%20Dn/IMG_5081.jpeg') }}" alt="{{ __('diesel.express_grill.sec2.items.main.title') }}">
                                    <div class="grill-featured-overlay">
                                        <span class="grill-badge">{{ __('diesel.express_grill.sec2.items.main.badge') }}</span>
                                        <h3 class="font-courier_new">{{ __('diesel.express_grill.sec2.items.main.title') }}</h3>
                                        <p class="font-poppins">{{ __('diesel.express_grill.sec2.items.main.desc') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="grill-mosaic-row">
                                <div class="grid-item-holder hov_zoom">
                                    <a href="{{ asset('assets/express-grill/Fotos%20para%20Banner%20Dn/IMG_0608.jpeg') }}" class="box-media-zoom popup-image"><i class="fal fa-search"></i></a>
                                    <img src="{{ asset('assets/express-grill/Fotos%20para%20Banner%20Dn/IMG_0608.jpeg') }}" alt="{{ __('diesel.express_grill.sec2.items.top.title') }}">
                                </div>
                                <div class="grill-row-body">
                                    <span class="grill-badge">{{ __('diesel.express_grill.sec2.items.top.badge') }}</span>
                                    <h3 class="font-courier_new">{{ __('diesel.express_grill.sec2.items.top.title') }}</h3>
                                    <p class="font-poppins">{{ __('diesel.express_grill.sec2.items.top.desc') }}</p>
                                </div>
                            </div>

                            <div class="grill-mosaic-row">
                                <div class="grid-item-holder hov_zoom">
                                    <a href="{{ asset('assets/express-grill/Fotos%20para%20Banner%20Dn/IMG_0711.jpeg') }}" class="box-media-zoom popup-image"><i class="fal fa-search"></i></a>
                                    <img src="{{ asset('assets/express-grill/Fotos%20para%20Banner%20Dn/IMG_0711.jpeg') }}" alt="{{ __('diesel.express_grill.sec2.items.bottom.title') }}">
                                </div>
                                <div class="grill-row-body">
                                    <span class="grill-badge">{{ __('diesel.express_grill.sec2.items.bottom.badge') }}</span>
                                    <h3 class="font-courier_new">{{ __('diesel.express_grill.sec2.items.bottom.title') }}</h3>
                                    <p class="font-poppins">{{ __('diesel.express_grill.sec2.items.bottom.desc') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="section-dec sec-dec_top"></div>
                        <div class="section-dec sec-dec_bottom"></div>
                    </div>
                </div>
            </div>

            <div class="container_tmp"><div class="bold-separator"><span></span></div></div>

            <!-- 3. Express Grill -->
            <div id="express-grill" class="grill-section-block">
                <div class="container_tmp">
                    <div class="section-title">
                        <h4 class="font-courier_new">{{ __('diesel.express_grill.sec3.eyebrow') }}</h4>
                        <h2 class="font-magneto">{{ __('diesel.express_grill.sec3.title') }}</h2>
                        <div class="dots-separator fl-wrap"><span></span></div>
                    </div>

                    <div class="cards-wrap fl-wrap">
                        <div class="grill-mosaic-grid lightgallery">
                            <div class="grill-mosaic-featured">
                                <div class="grid-item-holder hov_zoom">
                                    <a href="{{ asset('assets/express-grill/Fotos%20para%20Banner%20Dn/IMG_8480.jpeg') }}" class="box-media-zoom popup-image"><i class="fal fa-search"></i></a>
                                    <img src="{{ asset('assets/express-grill/Fotos%20para%20Banner%20Dn/IMG_8480.jpeg') }}" alt="{{ __('diesel.express_grill.sec3.items.main.title') }}">
                                    <div class="grill-featured-overlay">
                                        <span class="grill-badge">{{ __('diesel.express_grill.sec3.items.main.badge') }}</span>
                                        <h3 class="font-courier_new">{{ __('diesel.express_grill.sec3.items.main.title') }}</h3>
                                        <p class="font-poppins">{{ __('diesel.express_grill.sec3.items.main.desc') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="grill-mosaic-row">
                                <div class="grid-item-holder hov_zoom">
                                    <a href="{{ asset('assets/express-grill/Fotos%20para%20Banner%20Dn/fast-food-franchise-article.jpeg') }}" class="box-media-zoom popup-image"><i class="fal fa-search"></i></a>
                                    <img src="{{ asset('assets/express-grill/Fotos%20para%20Banner%20Dn/fast-food-franchise-article.jpeg') }}" alt="{{ __('diesel.express_grill.sec3.items.top.title') }}">
                                </div>
                                <div class="grill-row-body">
                                    <span class="grill-badge">{{ __('diesel.express_grill.sec3.items.top.badge') }}</span>
                                    <h3 class="font-courier_new">{{ __('diesel.express_grill.sec3.items.top.title') }}</h3>
                                    <p class="font-poppins">{{ __('diesel.express_grill.sec3.items.top.desc') }}</p>
                                </div>
                            </div>

                            <div class="grill-mosaic-row">
                                <div class="grid-item-holder hov_zoom">
                                    <a href="{{ asset('assets/express-grill/Fotos%20para%20Banner%20Dn/IMG_7897.jpeg') }}" class="box-media-zoom popup-image"><i class="fal fa-search"></i></a>
                                    <img src="{{ asset('assets/express-grill/Fotos%20para%20Banner%20Dn/IMG_7897.jpeg') }}" alt="{{ __('diesel.express_grill.sec3.items.bottom.title') }}">
                                </div>
                                <div class="grill-row-body">
                                    <span class="grill-badge">{{ __('diesel.express_grill.sec3.items.bottom.badge') }}</span>
                                    <h3 class="font-courier_new">{{ __('diesel.express_grill.sec3.items.bottom.title') }}</h3>
                                    <p class="font-poppins">{{ __('diesel.express_grill.sec3.items.bottom.desc') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="section-dec sec-dec_top"></div>
                        <div class="section-dec sec-dec_bottom"></div>
                    </div>
                </div>
            </div>

            <div class="container_tmp"><div class="bold-separator"><span></span></div></div>

            <!-- 4. Pedidos y Entregas -->
            <div id="pedidos" class="grill-orders-section">
                <div class="container_tmp">
                    <div class="section-title">
                        <h4 class="font-courier_new">{{ __('diesel.express_grill.orders.eyebrow') }}</h4>
                        <h2 class="font-magneto">{{ __('diesel.express_grill.orders.title') }}</h2>
                        <div class="dots-separator fl-wrap"><span></span></div>
                        <p class="grill-orders-subtitle font-poppins">{{ __('diesel.express_grill.orders.subtitle') }}</p>
                    </div>

                    <div class="cards-wrap fl-wrap">
                        <div class="grill-order-panel">
                            <div class="grill-orders-grid">
                                <div class="grill-order-card">
                                    <div class="grill-order-icon">
                                        <i class="fab fa-whatsapp"></i>
                                    </div>
                                    <span class="order-label font-courier_new">{{ __('diesel.express_grill.orders.whatsapp_label') }}</span>
                                    <a href="{{ $waUrl }}" target="_blank" class="order-value font-courier_new">+591 70155405</a>
                                    <p class="order-note font-poppins">{{ __('diesel.express_grill.orders.whatsapp_note') }}</p>
                                </div>

                                <div class="grill-order-card">
                                    <div class="grill-order-icon">
                                        <i class="fal fa-phone"></i>
                                    </div>
                                    <span class="order-label font-courier_new">{{ __('diesel.express_grill.orders.phone_label') }}</span>
                                    <a href="tel:+59122423477" class="order-value font-courier_new">2-2423477</a>
                                    <p class="order-note font-poppins">{{ __('diesel.express_grill.orders.phone_note') }}</p>
                                </div>

                                <div class="grill-order-card">
                                    <div class="grill-order-icon">
                                        <i class="fal fa-map-marker-alt"></i>
                                    </div>
                                    <span class="order-label font-courier_new">{{ __('diesel.express_grill.orders.address_label') }}</span>
                                    <p class="order-value font-courier_new">{{ __('diesel.express_grill.orders.address_value') }}</p>
                                    <p class="order-note font-poppins">{{ __('diesel.express_grill.orders.address_note') }}</p>
                                </div>
                            </div>

                            <div class="grill-orders-actions">
                                <a href="{{ $waUrl }}" target="_blank" class="btn color-bg font-courier_new">
                                    {{ __('diesel.express_grill.orders.btn_whatsapp') }} <i class="fab fa-whatsapp"></i>
                                </a>
                                <a href="{{ asset('assets/express-grill/Diesel%20nacional%20banner%201.1.pdf') }}" download="Diesel-Nacional-Classic-Express-Grill-Menu.pdf" target="_blank" class="btn font-courier_new">
                                    {{ __('diesel.express_grill.orders.btn_download') }} <i class="fal fa-download"></i>
                                </a>
                            </div>
                        </div>
                        <div class="section-dec sec-dec_top"></div>
                        <div class="section-dec sec-dec_bottom"></div>
                    </div>
                </div>
            </div>

            <div class="section-bg">
                <div class="bg" data-bg="{{ asset('assets/background/section-bg.png') }}"></div>
            </div>
        </section>
    </div>

    @push('scripts')
    <script>
        $(document).ready(function(){
            $('.loader').hide();
        });
        $('a.header__menu').click(function(e) {
            e.preventDefault();
            window.location.href = $(this).attr('href');
        });
    </script>
    @endpush
</x-master-layout>
