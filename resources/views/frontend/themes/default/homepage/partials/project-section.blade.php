<div class="vc_row text-align-center row_padding_top dark-section small" data-bgcolor="#202020">
    <h2 class="has-mask">Reshaping the vertical landscape of Chattogram</h2>
</div>

<div id="main-content">
    <div id="main-page-content">
        <div class="vc_row text-align-center row_padding_top row_padding_bottom">
            <div class="grid">

                @forelse($featuredProjects as $project)
                    @php
                        $featuredImg =
                            $project->featured_image && file_exists(public_path($project->featured_image))
                                ? asset($project->featured_image)
                                : asset('placeholder.jpeg');
                    @endphp
                    <a href="{{ url('/project/' . \Str::slug($project->title) . '/' . $project->id) }}">
                        <div class="grid__item">
                            <div class="grid__item-img"
                                style="background: url('{{ $featuredImg }}') 50% 50%; background-size: cover">
                            </div>
                            <div class="grid__item-details">
                                <h4>{{ $project->title }}</h4>
                                <span>{{ $project->location }}</span>
                            </div>
                        </div>
                    </a>
                @empty
                    <p style="color:#fff;text-align:center;padding:2rem;">No featured projects yet.
                    </p>
                @endforelse

            </div>
            <hr>
            <div class="button-box has-animation" data-delay="100">
                <a href="{{ url('/projects') }}" class="clapat-button-wrap parallax-wrap bigger">
                    <div class="clapat-button parallax-element">
                        <div class="button-border outline parallax-element-second">
                            <input type="submit" class="send_message" value="All Projects">
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
