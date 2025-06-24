@extends('layouts.wrapper', ['title' => 'About author'])

@section('content')
    <div class="container-lg mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="p-3 p-md-3 rounded text-body-emphasis bg-body-secondary">
                    <div class="card-body p-5">
                        <!-- Author Image -->
                        <div class="text-center mb-4">
                            <i class="bi bi-person-circle fs-2 text-muted"></i>
                        </div>

                        <!-- Header -->
                        <div class="text-center mb-5">
                            <h2 style="font-family: 'Playfair Display', serif;">About the Author</h1>
                                <p class="lead text-muted">Get to know the person behind the posts</p>
                        </div>

                        <!-- Author Bio -->
                        <p class="text-muted text-center mb-4">
                            Hi! I'm a passionate web developer and tech enthusiast who loves building modern, responsive websites and exploring the latest in cybersecurity, programming, and backend development. I enjoy sharing what I learn through easy-to-understand tutorials and technical articles. Whether you're just starting out or looking to deepen your knowledge, I hope this blog helps you grow in your tech journey.
                        </p>
                    </div>
                </div>
            </div>
        </div>


@endsection
