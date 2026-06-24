@extends($role === 'creator' ? 'layouts.faculty' : 'layouts.taker')

@section('title', 'About Us')

@push('styles')
<style>
    /* Styling specifically for the about content in portal */
    .about-hero-card {
        background: var(--bg-card);
        border-radius: var(--radius-lg);
        border: 1px solid var(--line-soft);
        box-shadow: var(--shadow-card);
        padding: 32px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }
    .about-hero-card h2 {
        font-size: 24px;
        color: var(--ink-900);
        margin-bottom: 12px;
    }
    .about-hero-card p {
        color: var(--ink-500);
        font-size: 14.5px;
        line-height: 1.6;
        max-width: 600px;
    }
    
    .about-section-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 32px;
        margin-top: 24px;
    }
    @media (max-width: 800px) {
        .about-section-grid {
            grid-template-columns: 1fr;
        }
    }

    .story-img-card {
        position: relative;
        border-radius: var(--radius-md);
        overflow: hidden;
        aspect-ratio: 16/10;
        background: var(--line-soft);
    }
    .story-img-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .story-img-card-caption {
        position: absolute;
        left: 0; right: 0; bottom: 0;
        background: linear-gradient(0deg, rgba(11, 58, 68, 0.9), transparent);
        color: #fff;
        padding: 16px;
    }
    .story-img-card-caption strong {
        font-size: 14px;
        display: block;
    }
    .story-img-card-caption span {
        font-size: 12px;
        opacity: 0.85;
    }

    .pillar-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-top: 24px;
    }
    @media (max-width: 850px) {
        .pillar-grid {
            grid-template-columns: 1fr;
        }
    }
    .pillar-item {
        background: var(--bg-card);
        border: 1px solid var(--line-soft);
        border-radius: var(--radius-md);
        padding: 20px;
        box-shadow: var(--shadow-card);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .pillar-item .p-icon {
        font-size: 24px;
        color: var(--teal-600);
        margin-bottom: 12px;
        display: block;
        transition: color 0.3s ease;
    }
    .pillar-item h3 {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 8px;
        transition: color 0.3s ease;
    }
    .pillar-item p {
        font-size: 13px;
        color: var(--ink-500);
        line-height: 1.5;
        transition: color 0.3s ease;
    }
    .pillar-item:hover {
        background: var(--teal-700);
        color: #fff;
        border-color: var(--teal-700);
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(15, 92, 107, 0.2);
    }
    .pillar-item:hover .p-icon {
        color: var(--teal-100);
    }
    .pillar-item:hover h3 {
        color: #fff;
    }
    .pillar-item:hover p {
        color: var(--teal-100);
    }

    .team-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-top: 24px;
    }
    @media (max-width: 768px) {
        .team-grid {
            grid-template-columns: 1fr 1fr;
        }
    }
    .team-card {
        background: var(--bg-card);
        border-radius: var(--radius-md);
        border: 1px solid var(--line-soft);
        padding: 16px;
        box-shadow: var(--shadow-card);
        text-align: center;
    }
    .team-card img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        margin: 0 auto 12px;
        display: block;
        border: 2px solid var(--teal-100);
    }
    .team-card h4 {
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 4px;
        color: var(--ink-900);
    }
    .team-card p {
        font-size: 11px;
        color: var(--teal-600);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .mb-32 { margin-bottom: 32px; }
    .mb-16 { margin-bottom: 16px; }
</style>
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1>About Us</h1>
            <p class="page-head__subtitle">Learn more about Examora, our mission, and the development team.</p>
        </div>
    </div>

    <!-- Hero Card -->
    <div class="about-hero-card mb-32">
        <div>
            <h2>Simplifying Online Assessments</h2>
            <p>Examora is a web-based Online Examination System developed as part of our Web Development course project. It allows educators to create subjects, build examinations, and monitor student performance, while enabling students to enroll and take assessments in a simple and organized environment.</p>
        </div>
    </div>

    <!-- Story Grid -->
    <div class="card card-pad mb-32">
        <h3 class="mb-16">Our Story</h3>
        <div class="about-section-grid">
            <div class="story-img-card">
                <img src="{{ asset('images/group3.JPG') }}" alt="Group 3 planning session">
                <div class="story-img-card-caption">
                    <strong>Created in June 2026</strong>
                    <span>A final project requirement for Web Development</span>
                </div>
            </div>
            <div>
                <p class="mb-16" style="color: var(--ink-500); line-height: 1.6; font-size: 14px;">Examora was developed by Group 3 as a Web Development course project to create a centralized, user-friendly online examination platform.</p>
                <p style="color: var(--ink-500); line-height: 1.6; font-size: 14px;">Designed to simplify assessments, the platform allows educators to manage subjects, build question banks, and monitor performance in one place, while enabling students to easily join classes, take examinations, and track their progress in a personalized dashboard.</p>
            </div>
        </div>
    </div>

    <!-- Pillars -->
    <div class="mb-32">
        <h3 class="mb-16">Foundational Pillars</h3>
        <div class="pillar-grid">
            <div class="pillar-item">
                <span class="p-icon">☕</span>
                <h3>Coffee Consumption</h3>
                <p>67 cups consumed throughout planning, debugging, and late-night coding sessions.</p>
            </div>
            <div class="pillar-item">
                <span class="p-icon">👀</span>
                <h3>Stress Fun Level</h3>
                <p>Frequently reached critical levels whenever merge conflicts and unexpected bugs appeared. It was fun!</p>
            </div>
            <div class="pillar-item">
                <span class="p-icon">🛡️</span>
                <h3>Bugs Defeated</h3>
                <p>Countless errors identified, fixed, and replaced with new ones again. Consider farming, it has worms too and cuter.</p>
            </div>
        </div>
    </div>

    <!-- Team -->
    <div class="mb-32">
        <h3 class="mb-16">Group Three Developers</h3>
        <div class="team-grid">
            @php
                $team = [
                    ['Andrea Mhar De Leon', 'Project Lead & Quality Assurance', 'images/andrea.jpg'],
                    ['Angelica Mae Ferriol', 'Frontend & UI/UX Designer', 'images/angelica.jpg'],
                    ['Kim Audrey Magan', 'Backend Development', 'images/kim.jpg'],
                    ['Denmar Valdez', 'Database & Backend', 'images/denmar.jpeg'],
                ];
            @endphp
            @foreach($team as $member)
                <div class="team-card">
                    <img src="{{ asset($member[2]) }}" alt="{{ $member[0] }}">
                    <h4>{{ $member[0] }}</h4>
                    <p>{{ $member[1] }}</p>
                </div>
            @endforeach
        </div>
    </div>
@endsection
