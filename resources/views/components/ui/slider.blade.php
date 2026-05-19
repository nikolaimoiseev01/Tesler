@section('styles')
{{--    <link rel="stylesheet" href="/plugins/slick/slick.css">--}}
    {{--    <link rel="stylesheet" href="/plugins/slick/slick-theme.css">--}}
    <style>
        .slick-disabled {
            opacity: 0.5;
            pointer-events: none;
        }
        .mySwiper .swiper-wrapper {
            align-items: stretch;
        }

        .mySwiper .swiper-slide {
            width: 460px;
            flex-shrink: 0;
        }

        .mySwiper.swiper-watch-progress .swiper-button-disabled,
        .mySwiper .swiper-button-disabled {
            opacity: 0.5;
            pointer-events: none;
        }

        .promo_slider .swiper-wrapper {
            box-sizing: border-box;
        }

        .promo_slider .swiper-slide {
            width: 460px;
            flex-shrink: 0;
        }
    </style>
@endsection

<div class="swiper mySwiper slider_wrap">
    <h1>{{ $title }}</h1>
    <div class="navigation">
        <button class="previous_slider">
            <svg width="21" height="18" viewBox="0 0 21 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M10.0763 1.41422L3.8284 7.66209H20.4142V9.66209H3.8284L10.0763 15.9099L8.6621 17.3241L1.90735e-06 8.66209L8.6621 0L10.0763 1.41422Z"
                    fill="#111010"/>
            </svg>
        </button>
        <div class="pagingInfo_slider"></div>
        <button class="next_slider">
            <svg width="21" height="18" viewBox="0 0 21 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M10.3379 1.41422L16.5858 7.66209H0V9.66209H16.5858L10.3379 15.9099L11.7521 17.3241L20.4142 8.66209L11.7521 0L10.3379 1.41422Z"
                    fill="#111010"/>
            </svg>
        </button>
    </div>


    <div style="padding-left: 30px; z-index: 0;" class="swiper-wrapper slider">
        @foreach($cards as $card)
            <div class="card swiper-slide">
                <div class="image">
                    <img src="{{$card->getFirstMediaUrl('promo_pics')}}" alt="">
                    <p>{{$card['type']}}</p>
                </div>
                <div class="text">
                    <div>
                        <p>{{$card['title']}}</p>

                        <p>
                           <span id="show_less_{{$card['id']}}">{{Str::limit($card['desc'], 90, '')}}</span>
                            @if (Str::length($card['desc']) > 90)
                                <span style="display: none;" id="show_more_{{$card['id']}}">{{ $card['desc'] }}</span>
                                <a class="dots" data-show="{{$card['id']}}">...</a>
                            @endif
                        </p>
                    </div>

                    <a href="{{$card['link']}}" class="link fern">{{$card['link_text']}}</a>
                </div>

            </div>
        @endforeach


    </div>
</div>

@push('scripts')
    <script>
        $( document ).ready(function() {
            $('.dots').on('click', function() {
                id = $(this).attr('data-show')
                console.log(id)
                $('#show_less_' + id).toggle();
                $('#show_more_' + id).toggle();
            })
        });

    </script>

    <script>

        const slidesCount = document.querySelectorAll('.mySwiper .swiper-slide').length;

        document.querySelectorAll('.promo_slider .mySwiper').forEach(function (slider) {
            const outer = slider.closest('.promo_slider');
            const slides = slider.querySelectorAll('.swiper-slide');
            const slidesCount = slides.length;

            const paging = slider.querySelector('.pagingInfo_slider');
            const navigation = slider.querySelector('.navigation');

            const spaceBetween = 30;

            const getVisibleSlides = () => {
                const slideWidth = slides[0].offsetWidth;
                const visibleWidth = outer.clientWidth;
                return Math.floor(visibleWidth / (slideWidth + spaceBetween));
            };

            const visibleSlides = getVisibleSlides();

            const enableSlider = slidesCount > visibleSlides;
            const enableLoop = slidesCount > visibleSlides + 2;

            if (navigation) {
                navigation.style.display = enableSlider ? 'flex' : 'none';
            }

            new Swiper(slider, {
                slidesPerView: "auto",
                slidesPerGroup: 1,
                spaceBetween: spaceBetween,

                loop: enableLoop,
                rewind: !enableLoop && enableSlider,
                watchOverflow: true,
                allowTouchMove: enableSlider,

                navigation: {
                    nextEl: slider.querySelector(".next_slider"),
                    prevEl: slider.querySelector(".previous_slider"),
                },

                on: {
                    init: function () {
                        paging.textContent = `${this.realIndex + 1}/${slidesCount}`;
                    },
                    slideChange: function () {
                        paging.textContent = `${this.realIndex + 1}/${slidesCount}`;
                    }
                }
            });
        });

    </script>

@endpush
