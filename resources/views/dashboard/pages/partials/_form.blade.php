@if($errors->any())
    {!! implode('', $errors->all('<div>:message</div>')) !!}
@endif
@push('header')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/quill/2.0.2/quill.snow.css" integrity="sha512-ggYQiYwuFFyThzEv6Eo6g/uPLis4oUynsE88ovEde5b2swycOh9SlAI8FL/cL2AkGGNnWADPXcX2UnPIJS2ozw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/quill/2.0.2/quill.core.css" integrity="sha512-a7lWBqHHHcLWWynFie8nxZ2haAUHs34w7XiVra9AjlL+/XpDK1GOAGfzcAoLW978tD8/fym7JYxDxg8uPszyfw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .page-form-shell {
            width: 100%;
            border: 1px solid rgba(197, 198, 205, 0.7);
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 10px 28px rgba(25, 28, 30, 0.08);
            margin-bottom: 1.5rem;
            overflow: hidden;
        }

        .page-form-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid rgba(197, 198, 205, 0.7);
            background: #f8faff;
        }

        .page-form-body {
            padding: 1.25rem;
        }

        .quill-editor {
            min-height: 280px;
            border-bottom-left-radius: 8px;
            border-bottom-right-radius: 8px;
            border-color: #d7dbe0;
        }

        .ql-toolbar.ql-snow {
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
            border-color: #d7dbe0;
            background: #f9fafb;
        }

        .slug-preview {
            font-size: 12px;
            color: #6a6f77;
            margin-top: 6px;
        }

        .page-helper li {
            margin-bottom: 0.45rem;
            color: #44474d;
            font-size: 13px;
        }
    </style>
@endpush
<input type="hidden" name="content[ar]" id="hidden-content-ar">
<input type="hidden" name="content[en]" id="hidden-content-en">
<div class="col-12">
    <div class="page-form-shell">
        <div class="page-form-header">
            <h4 class="mb-0 font-weight-bold">{{ __('Page Details') }}</h4>
        </div>
        <div class="page-form-body">
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group mb-3">
                        <label for="page-title" class="form-label font-weight-bold">{{ __('Title') }}</label>
                        {!! html()->text('title')
                            ->value(old('title', $page->title ?? null))
                            ->id('page-title')
                            ->class('form-control')
                            ->attribute(disable_on_show())
                            ->placeholder(__('Enter page title')) !!}
                        <div class="slug-preview" id="slug-preview"></div>
                        {{ input_error($errors, 'title') }}
                    </div>

                    <ul class="nav nav-tabs mb-3" id="page-content-tabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" id="tab-en" data-toggle="tab" href="#pane-en" role="tab" aria-controls="pane-en" aria-selected="true">
                                {{ __('English Content') }}
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="tab-ar" data-toggle="tab" href="#pane-ar" role="tab" aria-controls="pane-ar" aria-selected="false">
                                {{ __('Arabic Content') }}
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content" id="page-content-tabs-content">
                        <div class="tab-pane fade show active" id="pane-en" role="tabpanel" aria-labelledby="tab-en">
                            <div id="content-en" class="quill-editor">{!! old('content.en', $page ? $page->getTranslation('content', 'en') : '') !!}</div>
                            {{ input_error($errors, 'content.en') }}
                        </div>
                        <div class="tab-pane fade" id="pane-ar" role="tabpanel" aria-labelledby="tab-ar">
                            <div id="content-ar" class="quill-editor" dir="rtl">{!! old('content.ar', $page ? $page->getTranslation('content', 'ar') : '') !!}</div>
                            {{ input_error($errors, 'content.ar') }}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="border rounded p-3 bg-light">
                        <h6 class="font-weight-bold mb-2">{{ __('Editor Tips') }}</h6>
                        <ul class="pl-3 mb-0 page-helper">
                            <li>{{ __('Write a clear title so slug is generated cleanly.') }}</li>
                            <li>{{ __('Fill both English and Arabic content for better display.') }}</li>
                            <li>{{ __('Use headings and lists for readability.') }}</li>
                            <li>{{ __('Avoid pasting heavily styled content from Word.') }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="clearfix"></div>
@push('footer')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/quill/2.0.2/quill.min.js" integrity="sha512-1nmY9t9/Iq3JU1fGf0OpNCn6uXMmwC1XYX9a6547vnfcjCY1KvU9TE5e8jHQvXBoEH7hcKLIbbOjneZ8HCeNLA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const titleInput = document.getElementById('page-title');
            const slugPreview = document.getElementById('slug-preview');

            const slugify = (value) => String(value || '')
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');

            const renderSlug = () => {
                if (!slugPreview || !titleInput) {
                    return;
                }

                const slug = slugify(titleInput.value);
                const slugLabel = @json(__('Slug preview'));
                const slugPlaceholder = @json(__('Slug preview will appear here'));

                slugPreview.textContent = slug
                    ? slugLabel + ': /pages/' + slug
                    : slugPlaceholder;
            };

            const quillOptions = {
                theme: 'snow',
                modules: {
                    toolbar: [
                        [{ header: [1, 2, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ color: [] }, { background: [] }],
                        [{ list: 'ordered' }, { list: 'bullet' }],
                        [{ align: [] }],
                        ['link', 'image'],
                        ['clean'],
                    ],
                },
            };

            const quillAr = new Quill('#content-ar', quillOptions);
            const quillEn = new Quill('#content-en', quillOptions);

            quillAr.format('direction', 'rtl');
            quillAr.format('align', 'right');

            document.querySelectorAll('form').forEach((form) => {
                form.addEventListener('submit', function () {
                    document.getElementById('hidden-content-ar').value = quillAr.root.innerHTML.trim();
                    document.getElementById('hidden-content-en').value = quillEn.root.innerHTML.trim();
                });
            });

            if (titleInput) {
                titleInput.addEventListener('input', renderSlug);
                renderSlug();
            }
        });
    </script>
@endpush
