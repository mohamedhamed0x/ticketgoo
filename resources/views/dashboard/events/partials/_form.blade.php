@if($errors->any())
    {!! implode('', $errors->all('<div>:message</div>')) !!}
@endif

@push('header')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/quill/2.0.2/quill.snow.css" integrity="sha512-ggYQiYwuFFyThzEv6Eo6g/uPLis4oUynsE88ovEde5b2swycOh9SlAI8FL/cL2AkGGNnWADPXcX2UnPIJS2ozw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/quill/2.0.2/quill.core.css" integrity="sha512-a7lWBqHHHcLWWynFie8nxZ2haAUHs34w7XiVra9AjlL+/XpDK1GOAGfzcAoLW978tD8/fym7JYxDxg8uPszyfw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
@endpush

<style>
    .kinetic-card { border: 1px solid rgba(197, 198, 205, 0.7); box-shadow: 0 4px 12px rgba(25, 28, 30, 0.04); border-radius: 16px; margin-bottom: 2rem; background: #fff; overflow: hidden; }
    .kinetic-header { padding: 1.25rem 1.5rem; background: #f8faff; border-bottom: 1px solid rgba(197, 198, 205, 0.7); }
    .kinetic-header h4 { margin: 0; font-weight: 800; color: #191c1e; font-size: 1.1rem; }
    .kinetic-body { padding: 1.5rem; }
    .quill-editor { min-height: 200px; border-radius: 0 0 8px 8px; border-color: #dce0e4; }
    .ql-toolbar.ql-snow { border-radius: 8px 8px 0 0; background: #f8faff; border-color: #dce0e4; }
</style>

<!-- Basic Info Section -->
<div class="kinetic-card w-100">
    <div class="kinetic-header">
        <h4>{{ __('Basic Information') }}</h4>
    </div>
    <div class="kinetic-body">
        <div class="row">
            <div class="form-group py-1 col-md-6">
                <label for="name-ar" class="form-label font-weight-bold">{{ __('Name in Arabic') }}</label>
                {!! html()->text('name[ar]')
                    ->value(old('name.ar', $event ? $event->getTranslation('name', 'ar') : null))
                    ->id('name-ar')->class('form-control col')->attribute(disable_on_show())
                    ->placeholder(__('Enter Arabic Name')) !!}
                {{ input_error($errors, 'name.ar') }}
            </div>

            <div class="form-group py-1 col-md-6">
                <label for="name-en" class="form-label font-weight-bold">{{ __('Name in English') }}</label>
                {!! html()->text('name[en]')
                    ->value(old('name.en', $event ? $event->getTranslation('name', 'en') : null))
                    ->id('name-en')->class('form-control col')->attribute(disable_on_show())
                    ->placeholder(__('Enter English Name')) !!}
                {{ input_error($errors, 'name.en') }}
            </div>

            <div class="form-group py-1 col-md-6">
                <label class="form-label font-weight-bold">{{ __('Date (Legacy)') }}</label>
                {!! html()->text('date')
                    ->attribute('type', 'date')
                    ->value(old('date', ($event?->date && strtotime($event->date)) ? \Illuminate\Support\Carbon::parse($event->date)->format('Y-m-d') : null))
                    ->class('form-control col')->attribute(disable_on_show()) !!}
                {{ input_error($errors, 'date') }}
            </div>

            <div class="form-group py-1 col-md-6">
                <label class="form-label font-weight-bold">{{ __('Full Date & Time') }}</label>
                {!! html()->text('full_date')
                    ->attribute('type', 'datetime-local')
                    ->value(old('full_date', ($event?->full_date && strtotime($event->full_date)) ? \Illuminate\Support\Carbon::parse($event->full_date)->format('Y-m-d\TH:i') : null))
                    ->class('form-control col')->attribute(disable_on_show()) !!}
                {{ input_error($errors, 'full_date') }}
            </div>
        </div>
    </div>
</div>

<!-- Match Setup Section -->
<div class="kinetic-card w-100">
    <div class="kinetic-header">
        <h4>{{ __('Match Setup') }}</h4>
    </div>
    <div class="kinetic-body">
        <div class="row">
            <div class="form-group py-1 col-md-6">
                <label for="league_id" class="form-label font-weight-bold">{{ __('League') }}</label>
                <select name="league_id" id="league_id" class="form-control col select2" {{ disable_on_show() }}>
                    <option value="">-- {{ __('Select League') }} --</option>
                    @foreach($leagues as $league)
                        <option value="{{ $league->id }}" data-type="{{ $league->gameType?->type }}" @selected(old('league_id', $event?->league_id) == $league->id)>
                            {{ $league->name }}
                        </option>
                    @endforeach
                </select>
                {{ input_error($errors, 'league_id') }}
            </div>

            <div class="form-group py-1 col-md-6">
                <label for="stadium_id" class="form-label font-weight-bold">{{ __('Stadium') }}</label>
                {{ html()->select('stadium_id', $stadiums, old('stadium_id', $event?->stadium_id))
                    ->id('stadium_id')->class('form-control col select2')->attribute(disable_on_show())
                    ->placeholder('-- ' . __('Select Stadium') . ' --') }}
                {{ input_error($errors, 'stadium_id') }}
            </div>

            <div class="form-group py-1 col-md-6">
                <label for="team1_id" class="form-label font-weight-bold">{{ __('Team 1 (Home)') }}</label>
                {{ html()->select('team1_id', $teams, old('team1_id', $event?->team1_id))
                    ->id('team1_id')->class('form-control col select2')->attribute(disable_on_show())
                    ->placeholder('-- ' . __('Select Team 1') . ' --') }}
                {{ input_error($errors, 'team1_id') }}
            </div>

            <div class="form-group py-1 col-md-6">
                <label for="team2_id" class="form-label font-weight-bold">{{ __('Team 2 (Away)') }}</label>
                {{ html()->select('team2_id', $teams, old('team2_id', $event?->team2_id))
                    ->id('team2_id')->class('form-control col select2')->attribute(disable_on_show())
                    ->placeholder('-- ' . __('Select Team 2') . ' --') }}
                {{ input_error($errors, 'team2_id') }}
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="kinetic-card w-100">
    <div class="kinetic-header">
        <h4>{{ __('Preferences') }}</h4>
    </div>
    <div class="kinetic-body">
        <div class="row">
            <div class="form-group py-1 col-md-6">
                <label class="form-label font-weight-bold">{{ __('Currency code') }}</label>
                {!! html()->select('currency_code', [
                        'USD' => 'USD',
                        'EUR' => 'EUR',
                        'GBP' => 'GBP',
                        'AED' => 'AED',
                        'SAR' => 'SAR',
                    ], old('currency_code', $event->currency_code ?? null))
                    ->class('form-control col select2')->attribute(disable_on_show())
                    ->placeholder('-- ' . __('Select currency code') . ' --') !!}
                {{ input_error($errors, 'currency_code') }}
            </div>

            <div class="form-group py-1 col-md-6">
                <label for="is_popular" class="form-label font-weight-bold">{{ __('Popular Event') }}</label>
                {{ html()->select('is_popular', [0 => __('No'), 1 => __('Yes')], old('is_popular', $event->is_popular ?? false))
                    ->id('is_popular')->class('form-control col select2')->attribute(disable_on_show()) }}
                {{ input_error($errors, 'is_popular') }}
            </div>

            <div class="form-group py-1 col-md-6">
                <label for="is_hot" class="form-label font-weight-bold">{{ __('Hot Event (Hero)') }}</label>
                {{ html()->select('is_hot', [0 => __('No'), 1 => __('Yes')], old('is_hot', $event->is_hot ?? false))
                    ->id('is_hot')->class('form-control col select2')->attribute(disable_on_show()) }}
                {{ input_error($errors, 'is_hot') }}
            </div>
        </div>
    </div>
</div>

<!-- Rich Content Section -->
<div class="kinetic-card w-100">
    <div class="kinetic-header">
        <h4>{{ __('Descriptive Content') }}</h4>
    </div>
    <div class="kinetic-body">
        <input type="hidden" name="about_event[ar]" id="hidden-about-event-ar">
        <input type="hidden" name="about_event[en]" id="hidden-about-event-en">
        <div class="alert alert-primary mb-2">
            <small class="fw-semibold">{{ __('This content is shown on ticket selection page under Event Information.') }}</small>
        </div>

        <div class="row">
            <div class="form-group py-1 col-md-12 mb-4">
                <label for="about-event-en" class="form-label font-weight-bold">{{ __('About Event (English)') }}</label>
                <div id="about-event-en" class="quill-editor">{!! old('about_event.en', $event ? $event->getTranslation('about_event', 'en', false) : '') !!}</div>
                {{ input_error($errors, 'about_event.en') }}
            </div>

            <div class="form-group py-1 col-md-12 mb-4">
                <label for="about-event-ar" class="form-label font-weight-bold text-right w-100 d-block">{{ __('About Event (Arabic)') }}</label>
                <div id="about-event-ar" class="quill-editor" dir="rtl">{!! old('about_event.ar', $event ? $event->getTranslation('about_event', 'ar', false) : '') !!}</div>
                {{ input_error($errors, 'about_event.ar') }}
            </div>
        </div>
        <hr>
        <div class="row mt-4">
            <div class="form-group py-1 col-md-6">
                <label for="terms_and_conditions-en" class="form-label font-weight-bold">{{ __('Terms and Conditions (English)') }}</label>
                {!! html()->textarea('terms_and_conditions[en]')
                    ->value(old('terms_and_conditions.en', $event ? $event->getTranslation('terms_and_conditions', 'en') : null))
                    ->id('terms_and_conditions-en')->class('form-control col')->attribute(disable_on_show())->rows(6)
                    ->placeholder(__('Terms and Conditions in English')) !!}
                {{ input_error($errors, 'terms_and_conditions.en') }}
            </div>

            <div class="form-group py-1 col-md-6">
                <label for="terms_and_conditions-ar" class="form-label font-weight-bold text-right w-100 d-block">{{ __('Terms and Conditions (Arabic)') }}</label>
                {!! html()->textarea('terms_and_conditions[ar]')
                    ->value(old('terms_and_conditions.ar', $event ? $event->getTranslation('terms_and_conditions', 'ar') : null))
                    ->id('terms_and_conditions-ar')->class('form-control col')->attribute(disable_on_show())->rows(6)->attribute('dir', 'rtl')
                    ->placeholder(__('Terms and Conditions in Arabic')) !!}
                {{ input_error($errors, 'terms_and_conditions.ar') }}
            </div>
        </div>
    </div>
</div>

<div class="clearfix"></div>

@push('footer')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/quill/2.0.2/quill.min.js" integrity="sha512-1nmY9t9/Iq3JU1fGf0OpNCn6uXMmwC1XYX9a6547vnfcjCY1KvU9TE5e8jHQvXBoEH7hcKLIbbOjneZ8HCeNLA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var quillOptions = {
                theme: 'snow',
                modules: {
                    toolbar: [
                        [{ header: [1, 2, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ color: [] }, { background: [] }],
                        [{ font: [] }],
                        [{ list: 'ordered' }, { list: 'bullet' }],
                        [{ align: [] }],
                        ['link', 'image'],
                        ['clean'],
                    ]
                }
            };

            var aboutEventArEl = document.getElementById('about-event-ar');
            var aboutEventEnEl = document.getElementById('about-event-en');
            var initialArContent = aboutEventArEl ? aboutEventArEl.innerHTML.trim() : '';
            var initialEnContent = aboutEventEnEl ? aboutEventEnEl.innerHTML.trim() : '';
            var hiddenArInput = document.getElementById('hidden-about-event-ar');
            var hiddenEnInput = document.getElementById('hidden-about-event-en');

            var quillAboutAr = aboutEventArEl ? new Quill(aboutEventArEl, quillOptions) : null;
            if(quillAboutAr) {
                quillAboutAr.format('direction', 'rtl');
                quillAboutAr.format('align', 'right');
            }
            var quillAboutEn = aboutEventEnEl ? new Quill(aboutEventEnEl, quillOptions) : null;

            if (quillAboutAr && initialArContent) {
                quillAboutAr.clipboard.dangerouslyPasteHTML(initialArContent);
            }

            if (quillAboutEn && initialEnContent) {
                quillAboutEn.clipboard.dangerouslyPasteHTML(initialEnContent);
            }

            document.querySelectorAll('form').forEach(function (form) {
                form.addEventListener('submit', function () {
                    if (quillAboutAr && hiddenArInput) {
                        const arRoot = quillAboutAr.root.innerHTML.trim();
                        hiddenArInput.value = (arRoot === '<p><br></p>') ? '' : arRoot;
                    }

                    if (quillAboutEn && hiddenEnInput) {
                        const enRoot = quillAboutEn.root.innerHTML.trim();
                        hiddenEnInput.value = (enRoot === '<p><br></p>') ? '' : enRoot;
                    }
                });
            });

            var leagueSelect = document.getElementById('league_id');
            if (leagueSelect) {
                leagueSelect.addEventListener('change', function (e) {
                    var type = e.target.options[e.target.selectedIndex]?.dataset.type;
                    if (type !== '1v1') {
                        var team1Field = document.getElementById('team1_id');
                        var team2Field = document.getElementById('team2_id');

                        if (team1Field) team1Field.value = '';
                        if (team2Field) team2Field.value = '';
                        
                        // Select2 trigger update if needed
                        if(window.jQuery) {
                            if(team1Field) $(team1Field).trigger('change');
                            if(team2Field) $(team2Field).trigger('change');
                        }
                    }
                });
            }
        });
    </script>
@endpush
