<x-app-layout>
    @php
        $whatsapp = '2348064323576';   // <-- change to your customer-care line
    @endphp
    <!-- Page Header Start -->
    <div class="container-fluid page-header py-6 my-6 mt-0 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center">
            <h1 class="display-4 text-white animated slideInDown mb-4">Courses</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                    <li class="breadcrumb-item text-primary active" aria-current="page">Courses</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Courses Start -->
    <div class="container-xxl py-6">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <h6 class="text-primary text-uppercase mb-2">Tranding Courses</h6>
                <h1 class="display-6 mb-4">Our Popular Courses to Upskill You With CAC</h1>
            </div>
            <div class="row g-4 justify-content-center">
                @forelse ($courses as $course)
                    @php
                        // if you stored price in kobo, convert to Naira
                        $priceNgn = number_format($course['price'] / 100, 2);
                        // build WhatsApp link
                        $msg = rawurlencode("Hi, I am interested in the *{$course['title']}* course.");
                        $waLink = "https://wa.me/{$whatsapp}?text={$msg}";
                    @endphp

                    <div class="col-lg-4 col-md-6 wow fadeInUp">
                        <div class="courses-item d-flex flex-column bg-white overflow-hidden h-100 hvr-shrink">
                            {{-- visual placeholder (no image) --}}
                            <div class="courses-thumb position-relative">
                                <div class="d-flex align-items-center justify-content-center h-100"
                                    style="background:linear-gradient(135deg,#6f42c1 0%, #20c997 100%);">
                                    <i class="fa fa-graduation-cap text-white" style="font-size:3rem;"></i>
                                </div>
                            </div>

                            <div class="text-center p-4 pt-0">
                                <div class="d-inline-block bg-primary text-white fs-5 py-1 px-4 mb-3">
                                    NGN {{ $priceNgn }}
                                </div>
                                <h5 class="mb-3">{{ $course['title'] }}</h5>

                                <ol class="breadcrumb justify-content-center mb-0">
                                    <li class="breadcrumb-item small">
                                        <i class="fa fa-signal text-primary me-1"></i>{{ $course['level'] ?? 'Beginner' }}
                                    </li>
                                    <li class="breadcrumb-item small">
                                        <i class="fa fa-file-alt text-primary me-1"></i>{{ $course['lessons'] ?? 0 }}
                                        Lesson{{ $course['lessons'] == 1 ? '' : 's' }}
                                    </li>
                                    <li class="breadcrumb-item small">
                                        <i class="fa fa-user-alt text-primary me-1"></i>{{ $course['students'] ?? 0 }}
                                        Student{{ $course['students'] == 1 ? '' : 's' }}
                                    </li>
                                </ol>
                            </div>

                            {{-- WhatsApp CTA --}}
                            <div class="mt-auto p-3 text-center">
                                <a href="{{ $waLink }}" target="_blank" rel="noopener"
                                    class="btn btn-outline-primary border-2 btn-sm">
                                    <i class="fab fa-whatsapp me-2"></i>Enquire on WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">No courses available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    <!-- Courses End -->


</x-app-layout>