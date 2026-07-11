@extends('frontend.themes.default.layouts.master')

@section('title', 'About Us - ' . config('cms.company_name'))

@section('content')

    {{-- ==================== HERO ==================== --}}
    <div id="hero">
        <div id="hero-styles">
            <div id="hero-caption" class="parallax-onscroll text-align-center"
                 style="background-image: url('{{ asset('frontend/images/bg/1650952498.jpg') }}'); background-size: cover;">
                <div class="inner">
                    <h1 class="hero-title">About Us</h1>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== MAIN CONTENT ==================== --}}
    <div id="main-content">
        <div id="main-page-content">

            {{-- ==================== VISION & MISSION ==================== --}}
            <div class="white-section-wrapper">
                <div class="white-section-container">
                    <div class="vc_row white-section row_padding_top row_padding_bottom change-header-color"
                         data-bgcolor="#fff">

                        <div class="one_half">
                            <h5 class="has-mask"><span><span>Vision</span></span></h5>
                            <hr class="white-line has-animation">
                            <br><br>
                            <p class="has-animation" data-delay="200">
                                "Creating Lifestyles" for those who aspire to own the best in the Real Estate sector in Chittagong and beyond.
                            </p>
                        </div>

                        <div class="one_half last">
                            <h5 class="has-mask"><span><span>Mission</span></span></h5>
                            <hr class="white-line has-animation">
                            <br><br>
                            <p class="has-animation" data-delay="200">
                                All members at {{ config('cms.company_name') }} should believe in our vision and strive towards it. We should incorporate and continuously devise an efficient management structure with a view to empowering and motivating people, developing team spirit &amp; work, and leadership qualities. We should constantly focus on our customers and other stakeholders with Trust &amp; Satisfaction. We should be open to changes &amp; challenges and be ready to adapt new technologies &amp; innovation in the global context to facilitate efficiency &amp; cost-effectiveness in all spheres of activities. We would regularly conduct Training, Seminars, Workshops &amp; Counseling Sessions to make our people Self-motivated, Responsible, Disciplined, and Result-Oriented. Our work environment would be Healthy, Secure, Rewarding, and free from Prejudice to make {{ config('cms.company_name') }} the "Employer of Choice".
                            </p>
                        </div>

                    </div>
                </div>
            </div>

            {{-- ==================== LEADERSHIP ACCORDION ==================== --}}
            <div class="vc_row row_padding_top row_padding_bottom">

                {{-- Leader 1 --}}
                <dl class="accordion has-animation">
                    <dt>
                        <span class="link one_third">
                            <img src="{{ asset('frontend/images/leadership/romo-rouf-chowdhury.jpg') }}" alt="Romo Rouf Chowdhury">
                        </span>
                        <div class="two_third last">
                            <h3 class="project-name text-white row_padding_top">Romo Rouf Chowdhury</h3>
                            <h5>Chairman &amp; Group Managing Director - Rancon</h5>
                            <hr><hr><hr>
                            <div class="acc-icon-wrap parallax-wrap">
                                <div class="acc-button-icon parallax-element">
                                    <i class="fa fa-angle-down"></i>
                                </div>
                            </div>
                        </div>
                    </dt>
                    <dd class="accordion-content hide">
                        <p>Mr. Romo Rouf Chowdhury is a prominent industrialist and has been the catalyst, driving the changes in RANCON Holdings Ltd. In recent times while serving as the Chairman &amp; Group Managing Director, he has brought to the table a non-traditional and exemplary model in real estate developments. By doing so, he has not only established a company culture that sets the standard of not only a rewarding work environment but a purely result-driven company. With an appetite for growth and drive for success, Mr. Chowdhury has been involved in many projects and ventures with a vision to make RANCON the leading conglomerate in Bangladesh. His sound knowledge in the real estate sector, coupled with his entrepreneurial skills, has steered his projects to offer exclusive designs, involve renowned architects, and yield consistent ROI, which has helped him gain public recognition. Romo Rouf Chowdhury holds a Bachelor of Civil Engineering from Durham University, England.</p>
                    </dd>
                </dl>

                {{-- Leader 2 --}}
                <dl class="accordion has-animation">
                    <dt>
                        <span class="link one_third">
                            <img src="{{ asset('frontend/images/leadership/fahim-ahmed-faruk-chowdhury.jpg') }}" alt="Fahim Ahmed Faruk Chowdhury">
                        </span>
                        <div class="two_third last">
                            <h3 class="project-name text-white row_padding_top">Fahim Ahmed Faruk Chowdhury</h3>
                            <h5>Managing Director</h5>
                            <hr><hr><hr>
                            <div class="acc-icon-wrap parallax-wrap">
                                <div class="acc-button-icon parallax-element">
                                    <i class="fa fa-angle-down"></i>
                                </div>
                            </div>
                        </div>
                    </dt>
                    <dd class="accordion-content hide">
                        <p>Mr. Fahim Ahmed Faruk Chowdhury is an eminent business personality of the country with over 20 years of experience in the field across various industry verticals. He is the Managing Director of {{ config('cms.company_name') }} which is a strategic business unit of RANCON Holdings. As a Managing Director, he is also running FAC Eastern Enterprise Limited. Mr. Chowdhury is supporting the organizations to continuously improve operations and the performance of management. He has been carrying out his responsibility as Managing Director of FC Holdings Limited and the emerging CEM Group.</p>
                        <p>Given his unrivaled passion in diverse fields currently, Mr. Chowdhury serves as a Director of Pubali Bank Limited, the largest private-sector commercial bank in the country, and also the Director of Euro Petro Product Limited.</p>
                        <p>Mr. Chowdhury has significant contribution to the advancement of the industrial as well as the health sectors of the country. His unique business strategy and various backward and forward linkage made this at a peak position. He is the Director of Globex Pharmaceuticals Limited and Delta Hospital Limited, a leading cancer-specialized medical service provider in the country, and Surgiscope Hospital Limited which is to be considered a Multi Specialized Hospital.</p>
                        <p>Mr. Chowdhury is a man of versatile qualities who thinks not only about his own business organization but also about the prospect and problems of the overall business and industry of the country and is involved in different well-known organizations holding significant positions. He is the Vice-president of the Latin America Chamber Of Commerce and Industry (LACCI). He possesses the Director position of the International Business Forum of Bangladesh (IBFB), the Former Director of the Chittagong Chamber of Commerce and Industry (CCCI). He is a Management Committee Member of Chittagong Boat Club, Former General Committee Member of Chittagong Club Limited, and Bhatiary Golf &amp; Country Club.</p>
                        <p>With a distinctive academic record, Mr. Chowdhury obtained his master's in Business Economics from the University of Buckingham, United Kingdom.</p>
                    </dd>
                </dl>

                {{-- Leader 3 --}}
                <dl class="accordion has-animation">
                    <dt>
                        <span class="link one_third">
                            <img src="{{ asset('frontend/images/leadership/mashid-rahman.jpg') }}" alt="Mashid Rahman">
                        </span>
                        <div class="two_third last">
                            <h3 class="project-name text-white row_padding_top">Mashid Rahman</h3>
                            <h5>Divisional Director</h5>
                            <hr><hr><hr>
                            <div class="acc-icon-wrap parallax-wrap">
                                <div class="acc-button-icon parallax-element">
                                    <i class="fa fa-angle-down"></i>
                                </div>
                            </div>
                        </div>
                    </dt>
                    <dd class="accordion-content hide">
                        <p>Mr. Mashid Rahman is currently serving as the Managing Director of Rangs Properties Limited and Divisional Director (Real Estate) of RANCON Holdings Ltd. In this role, he is responsible for spearheading the strategic advancement of Rangs Properties Ltd, {{ config('cms.company_name') }}, Inspace Architects Ltd., Rancon Developments Limited., Rancon Real Estate Limited, RANCON Infrastructure &amp; Engineering Limited, RANCON Oceana, Rancon Sea Fishing and Rancon Marine Fish Preserver, overseeing the business performance and providing strategic direction to the respective CEOs. Previously, Mashid worked as the Advisor to the Government of Myanmar in the Ministry of Transport and Communication. During a progressive career span of two decades, Mashid has had multi-disciplinary experience across North America, Africa, and Asia in the area of Business Development, Strategy Formulation, and high-value project implementation. A pioneer certified Project Management Professional (PMP) in Bangladesh, Mashid Rahman has completed his BSC and MBA from Indiana University.</p>
                    </dd>
                </dl>

                {{-- Leader 4 --}}
                <dl class="accordion has-animation">
                    <dt>
                        <span class="link one_third">
                            <img src="{{ asset('frontend/images/leadership/tanvir-shahriar-rimon.jpg') }}" alt="Tanvir Shahriar Rimon">
                        </span>
                        <div class="two_third last">
                            <h3 class="project-name text-white row_padding_top">Tanvir Shahriar Rimon</h3>
                            <h5>Chief Executive Officer</h5>
                            <hr><hr><hr>
                            <div class="acc-icon-wrap parallax-wrap">
                                <div class="acc-button-icon parallax-element">
                                    <i class="fa fa-angle-down"></i>
                                </div>
                            </div>
                        </div>
                    </dt>
                    <dd class="accordion-content hide">
                        <p>Tanvir Shahriar Rimon is one of the prominent figures in the corporate sector of Bangladesh. His career spans over 2 decades in different corporate groups.</p>
                        <p>He is an experienced C-suite Executive. Currently working in RANCON as a CEO. His portfolio in this group is tied with four companies — {{ config('cms.company_name') }} Properties Ltd, Rancon Oceana Ltd., Rancon Sea Fishing Ltd &amp; Rancon Marine Fish Preserver.</p>
                        <p>He's a very Dynamic, dedicated, and well-grounded person. He dares to dream and make it into being. Possesses a high level of integrity, and passion for what he does.</p>
                        <p>His critical problem-solving skills, cognitive compassion for the team members, die-hard attitude to face challenges from the forefront, ability to face a crisis, growth challenges, and charisma to turn around the business made him one of the role models for the youth.</p>
                        <p>Apart from his professional recognition, he's also admired as an author &amp; his six books have been published &amp; became best sellers. His most popular books are 'Aami Ekjon Salesman', Leadership Intelligence, Stress Management, Luxury Trap, etc.</p>
                        <p>He gets his flow to inspire the youth &amp; spoken in more than hundreds of knowledge initiatives at different public &amp; private universities in Bangladesh.</p>
                    </dd>
                </dl>

            </div>
            {{-- End leadership --}}

        </div>
    </div>

@endsection
