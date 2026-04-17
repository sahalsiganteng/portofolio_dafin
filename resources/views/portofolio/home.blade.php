@extends('portofolio.layout')

@section('content')

<!-- HERO -->
<section class="hero">
    <div class="container">
        <h5>Hello my name is</h5>
        <h1 class="fw-bold">{{ $user->name }}</h1>
        <p>{{ $user->short_bio }}</p>

        <p>Contact: {{ $contacts->first()->contact_value ?? '-' }}</p>
    </div>

    <div class="circle"></div>
</section>

<!-- SKILLS -->
<section id="skills">
    <div class="container text-center">
        <h2 class="mb-5">SKILLS</h2>

        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
            @foreach($skills as $skill)
            <div class="col">
                <div class="card h-100 p-3 text-center shadow-sm">

                    <h5 class="fw-bold">{{ $skill->skill_name }}</h5>
                    <p class="mb-1">{{ $skill->proficiency_level }}</p>
                    <small class="text-muted">{{ $skill->category }}</small>

                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- EXPERIENCE -->
<section id="experience">
    <div class="container">
        <h2>EXPERIENCE</h2>

        @foreach($experiences as $exp)
            <p>
                {{ $exp->position_title }} - {{ $exp->organization_name }} <br>
                {{ $exp->start_date }} - {{ $exp->is_current ? 'Present' : $exp->end_date }}
            </p>
        @endforeach
    </div>
</section>

<!-- PROJECT -->
<section id="projects">
    <div class="container text-center">
        <h2 class="mb-5">PROJECT</h2>

        <div class="row text-white justify-content-center">

            @foreach($projects as $project)
            <div class="col-md-4 col-sm-6 mb-4">

                <img src="{{ asset('storage/' . $project->thumbnail) }}" 
                     class="img-fluid mb-2" 
                     style="height:150px; object-fit:cover;">

                <h5>{{ $project->project_title }}</h5>
                <p>{{ $project->description }}</p>

            </div>
            @endforeach

        </div>
    </div>
</section>

<!-- ABOUT -->
<section id="about">
    <div class="container">
        <h2>ABOUT ME</h2>

        <p>{{ $about->description }}</p>
    </div>

    <div class="circle"></div>
</section>

<!-- CONTACT -->
<section id="contact">
    <div class="container">
        <h2>CONTACTS</h2>

        @foreach($contacts as $contact)
            <p>{{ $contact->contact_type }} : {{ $contact->contact_value }}</p>
        @endforeach
    </div>
</section>

@endsection