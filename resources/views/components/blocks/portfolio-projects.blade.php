@php
    use App\Models\PortfolioProject;
    $data = array_merge(
        [
            'title' => 'Selected',
            'title_secondary' => 'Projects',
            'open_in_new_tab' => false,
            'project_page_cta_url' => '#',
            'projects_page_cta_text' => 'Browse More',
            'projects' => [],
        ],
        $data,
    );
    $orderedIds = collect($data['projects'])->pluck('project_id')->filter()->toArray();

    $projectModels = PortfolioProject::whereIn('id', $orderedIds)->get()->keyBy('id');

    // dd($data, $projectModels);

@endphp

<!-- work area start  -->
<section class="work-area-2">
    <div class="container large">
        <div class="work-area-2-inner section-spacing-top">
            <div class="works-wrapper-box">
                <div class="works-wrapper-head">
                    <div class="text-wrapper">
                        <p class="text">
                            {{ $data['title'] }} <span class="d-xxl-none">{{ $data['title_secondary'] }}</span>
                        </p>
                    </div>
                    <div class="total-count">
                        <p class="text">
                            <a @smartTarget($data['open_in_new_tab'])
                                href="{{ $data['project_page_cta_url'] }}">{{ $data['projects_page_cta_text'] }}</a>
                        </p>
                    </div>
                </div>
                <div class="works-wrapper-2">
                    @foreach ($data['projects'] as $project)
                        @php
                            $project = $projectModels[$project['project_id']] ?? null;
                        @endphp
                        @if ($project)
                            <div class="work-box">
                                <div class="thumb" data-cursor-text="View Project">
                                    <a href="#">
                                        <img src="{{ asset('storage/' . $project->thumbnail) }}"
                                            alt="project-image" /></a>
                                </div>
                                <div class="content">
                                    <h3 class="title">
                                        <a href="#">{{ $project->title }}</a>
                                    </h3>
                                    {{-- <div class="meta">
                                        <span class="date">2025</span>
                                        <span class="tag">Design</span>
                                    </div> --}}
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
<!-- work area end  -->
