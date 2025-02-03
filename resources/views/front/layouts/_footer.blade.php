<!-- Start of Footer -->
<footer class="footer">
    <div class="footer-newsletter pt-6 pb-6" style="background-color: darkgrey">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-xl-5 col-lg-6">
                    <div class="icon-box icon-box-side text-white">
                        <div class="icon-box-icon d-inline-flex">
                            <i class="w-icon-envelop3"></i>
                        </div>
                        <div class="icon-box-content">
                            <h4 class="icon-box-title text-white text-uppercase mb-0">Subscribe To  Our Newsletter</h4>
                            <p class="text-white">Get all the latest information on Events, Sales and Offers.</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-7 col-lg-6 col-md-9 mt-4 mt-lg-0 ">
                    <form id="subscriber" action="#" method="get" class="input-wrapper input-wrapper-inline input-wrapper-rounded">
                        <input type="email" class="form-control mr-2 bg-white" name="email" id="subscribe_email"
                               placeholder="Your E-mail Address"/>
                        <button class="btn btn-dark btn-rounded" type="submit">Subscribe<i
                                class="w-icon-long-arrow-right"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php
                $header_contents = DB::table('header_contents')->first();
            ?>
    <div class="container">
        <div class="footer-top">
            <div class="row">
                <div class="col-lg-4 col-sm-6">
                    <div class="widget widget-about">
                        <?php
                            $header_contents = DB::table('header_contents')->first();
                            ?>
                            @if (isset($header_contents->logo))
                            <a href="{{ route('Home') }}" class="logo-footer">
                                <img src="{{asset('front/assets/images/logo.png')}}" alt="logo" style="width: 100px !important; height: 70px !important;" />
                            </a>
                        @endif
                        <div class="widget-body">
                            @if (isset($header_contents->address))
                            <p class="widget-about-title">{{ $header_contents->address }}</p>
                            @endif
                            @if (isset($header_contents->phone))
                            <a href="tel:{{ $header_contents->phone }}" class="widget-about-call">{{ $header_contents->phone }}</a>
                            @endif
                            @if (isset($header_contents->email))
                            <p class="widget-about-desc"><strong class="font-md-bold">E-mail:</strong> {{ $header_contents->email }}
                            </p>
                            @endif
                            <div class="social-icons social-icons-colored">
                                <a href="https://www.facebook.com/Kraftyee" class="social-icon social-facebook w-icon-facebook"></a>
                                <a href="https://www.instagram.com/kraftyeeofficial" class="social-icon social-instagram w-icon-instagram"></a>
                            </div>
                        </div>
                        <div class="widget-body">
                            <div><a href="{{ route('contact') }}">Contact Us</a></div>
                        </div>
                    </div>
                </div>
                <?php
                    $parentCategories = DB::table('parent_footers')->limit(3)->get();
                ?>
                @if (!empty($parentCategories))
                    @foreach ($parentCategories as $parentCategory)
                        <div class="col-lg-3 col-sm-6">
                            <div class="widget">
                                <h3 class="widget-title">{{ $parentCategory->parent_footer_name }}</h3>
                                <?php
                                    $childCategories = DB::table('child_footers')->where('parent_footer_id',$parentCategory->id)->get();
                                ?>
                                <ul class="widget-body">
                                    @if (!empty($childCategories))
                                        @foreach ($childCategories as $childCategory)
                                            <li><a href="{{ route('information', encrypt($childCategory->id)) }}">{{ $childCategory->child_footer_name }}</a></li>
                                        @endforeach
                                    @endif
                                </ul>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
        <div class="footer-bottom">
            <div class="footer-left">
                <p class="copyright">Copyright © <script>document.write(new Date().getFullYear());</script> Kraftyee Marketplace. All Rights Reserved.</p>
            </div>
            {{-- <div class="footer-right">
                <span class="payment-label mr-lg-8">We're using safe payment for</span>
                <figure class="payment">
                    <img src="{{asset('front/assets/images/ssl-mobile.png')}}" alt="payment" width="350" height="50" />
                </figure>
            </div> --}}
        </div>
    </div>
</footer>
<!-- End of Footer -->
