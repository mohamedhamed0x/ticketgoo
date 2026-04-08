@extends('dashboard.master.app')
@section('title'){!! __('Stadium Map') !!}@endsection
@push('header')@endpush

@section('content')
<section id="stadium-map">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-content">
                    <div class="card-body">
                        <h5 class="mb-3">{{ $stadium->name }}</h5>
                        <div class="row">
                            <div class="col-lg-6 mb-2">

                                @if($stadium->map?->svg_url)
                                    <object id="stadiumMap" type="image/svg+xml" data="{{ asset($stadium->map->svg_url) }}" class="w-100 h-auto"></object>
                                    <form method="POST" action="{{ route('dashboard.stadiums.map.destroy', $stadium) }}" onsubmit="return confirm('{{ __('Are you sure?') }}');" class="mt-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">{{ __('Delete Map') }}</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('dashboard.stadiums.map.store', $stadium) }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-group">
                                            <label for="map-file">{{ __('Map File') }}</label>
                                            <input id="map-file" type="file" name="map" class="form-control" accept=".svg">
                                            {{ input_error($errors, 'map') }}
                                        </div>
                                        <button type="submit" class="btn btn-primary">{{ __('Upload') }}</button>
                                    </form>

                                    @if($suggestedMaps->isNotEmpty())
                                        <hr>
                                        <h5>{{ __('Suggested Maps') }}</h5>
                                        <div class="row">
                                            @foreach($suggestedMaps as $map)
                                                <div class="col-md-6 mb-1">
                                                    <object data="{{ asset($map['path']) }}" type="image/svg+xml" class="w-100 h-auto mb-1"></object>
                                                    <p class="text-center small mb-1">{{ $map['filename'] }}</p>
                                                    <form method="POST" action="{{ route('dashboard.stadiums.map.store', $stadium) }}">
                                                        @csrf
                                                        <input type="hidden" name="existing_map" value="{{ $map['path'] }}">
                                                        <button type="submit" class="btn btn-secondary btn-sm">{{ __('Assign') }}</button>
                                                    </form>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                @endif
                            </div>

                            @if($stadium->map?->svg_url)
                            <div class="col-lg-6">
                                <h5>{{ __('Add Section') }}</h5>
                                @if($errors->any())
                                    {!! implode('', $errors->all('<div class="alert alert-danger">:message</div>')) !!}
                                @endif

                                <form id="add-section-form" method="POST" action="{{ route('dashboard.stadiums.sections.store', $stadium) }}" class="mb-2">
                                    @csrf
                                    <div class="form-group">
                                        <label for="section-name">{{ __('Name') }}</label>
                                        <input id="section-name" type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                                        {{ input_error($errors, 'name') }}
                                    </div>
                                    <div class="form-group">
                                        <label for="sectionSelect">{{ __('Areas') }}</label>
                                        <select id="sectionSelect" class="form-control" name="map_section_ids[]" multiple data-placeholder="{{ __('Select Areas') }}"></select>
                                        {{ input_error($errors, 'map_section_ids') }}
                                    </div>
                                    <input id="section-path" type="hidden" name="svg_path" value="{{ old('svg_path') }}">
                                    {{ input_error($errors, 'svg_path') }}
                                    <p class="text-muted">{{ __('Select a section on the map to capture its path.') }}</p>
                                    <button type="submit" class="btn btn-primary">{{ __('Add') }}</button>
                                </form>

                                @if($sections->count())
                                    <h5>{{ __('Sections') }}</h5>
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>{{ __('Name') }}</th>
                                                    <th>{{ __('Areas') }}</th>
                                                    <th>{{ __('Actions') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($sections as $section)
                                                    <tr>
                                                        <td>{{ $section->name }}</td>
                                                        <td data-area-ids='@json($section->map_section_ids ?? [])'></td>
                                                        <td>
                                                            <button type="button" class="btn btn-primary btn-sm edit-section-btn"
                                                                data-name="{{ $section->name }}"
                                                                data-area-ids='@json($section->map_section_ids ?? [])'
                                                                data-action="{{ route('dashboard.stadiums.sections.update', [$stadium, $section]) }}">
                                                                {{ __('Edit') }}
                                                            </button>
                                                            <form method="POST" action="{{ route('dashboard.stadiums.sections.destroy', [$stadium, $section]) }}" class="d-inline" onsubmit="return confirm('{{ __('Are you sure?') }}');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger btn-sm">{{ __('Delete') }}</button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif

                                <div class="modal fade" id="editSectionModal" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <form id="edit-section-form" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">{{ __('Edit Section') }}</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label for="edit-section-name">{{ __('Name') }}</label>
                                                        <input id="edit-section-name" type="text" name="name" class="form-control" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="editSectionSelect">{{ __('Areas') }}</label>
                                                        <select id="editSectionSelect" class="form-control" name="map_section_ids[]" multiple data-placeholder="{{ __('Select Areas') }}"></select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Cancel') }}</button>
                                                    <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('footer')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const svgObject = document.getElementById('stadiumMap');
    const pathInput = document.getElementById('section-path');
    const sectionSelect = document.getElementById('sectionSelect');
    const editSectionSelect = document.getElementById('editSectionSelect');
    const editSectionForm = document.getElementById('edit-section-form');
    const editSectionName = document.getElementById('edit-section-name');
    const initialSectionIds = @json(old('map_section_ids', []));

    function applyClassToFirstElement(el, className) {
        const isGroup = node => node && node.tagName && node.tagName.toLowerCase() === 'g';

        function findTarget(group, prefix) {
            const selector = prefix ? `[id^="${prefix}-"]` : '[id]';
            const nodes = group.querySelectorAll(selector);

            for (const node of nodes) {
                if (isGroup(node)) {
                    const found = findTarget(node, node.getAttribute('id'));
                    if (found) {
                        return found;
                    }
                } else {
                    return node;
                }
            }

            if (prefix) {
                return findTarget(group, null);
            }

            return null;
        }

        let target = isGroup(el) ? findTarget(el, el.getAttribute('id')) : el;

        if (target) {
            target.classList.add(className);
        }

        return target;
    }

    function clearDropdownHighlights(svgDoc) {
        svgDoc.querySelectorAll('.dropdown-highlight')
            .forEach(el => el.classList.remove('dropdown-highlight'));
    }

    function clearTableHighlights(svgDoc) {
        svgDoc.querySelectorAll('.table-highlight')
            .forEach(el => el.classList.remove('table-highlight'));
    }

    function parseViewBoxValues(viewBox) {
        if (!viewBox) {
            return null;
        }

        const values = viewBox
            .trim()
            .split(/[\s,]+/)
            .map(Number)
            .filter(value => !Number.isNaN(value));

        return values.length === 4 ? values : null;
    }

    function ensureViewBox(svgEl, target) {
        let values = parseViewBoxValues(svgEl.getAttribute('viewBox'));

        if (!values || values[2] === 0 || values[3] === 0) {
            const bbox = (target || svgEl).getBBox();
            values = [bbox.x, bbox.y, bbox.width, bbox.height];
            svgEl.setAttribute('viewBox', values.join(' '));
        }

        return values;
    }

    if (svgObject) {
        svgObject.addEventListener('load', () => {
            const svgDoc = svgObject.contentDocument;
            if (!svgDoc) {
                return;
            }
            const svgEl = svgDoc.documentElement;
            const viewport = svgEl.querySelector('.svg-pan-zoom_viewport');
            const target = viewport || svgEl;

            if (viewport) {
                viewport.removeAttribute('transform');
            }

            const viewBoxValues = ensureViewBox(svgEl, target);
            svgEl.removeAttribute('width');
            svgEl.removeAttribute('height');

            const [, , viewBoxWidth, viewBoxHeight] = viewBoxValues;
            if (viewBoxWidth && viewBoxHeight) {
                const aspectRatio = viewBoxHeight / viewBoxWidth;
                if (Number.isFinite(aspectRatio) && aspectRatio > 0) {
                    svgObject.style.height = `${svgObject.clientWidth * aspectRatio}px`;
                }
            }

            const styleEl = svgDoc.createElementNS('http://www.w3.org/2000/svg', 'style');
            styleEl.textContent = `
.selected-section { stroke: red !important; stroke-width: 3px; }
.dropdown-highlight { fill: #ff9800 !important; stroke: #ff9800 !important; stroke-width: 2 !important; }
.table-highlight { fill: #4caf50 !important; stroke: #4caf50 !important; stroke-width: 2 !important; }
`;
            svgEl.appendChild(styleEl);

            const shapeSelector = 'path, polygon, rect, circle, ellipse, polyline';
            const usesDataId = !!svgDoc.querySelector('[data-id]');

            const applyHighlight = (el, className) => {
                if (usesDataId) {
                    const shapes = el.matches(shapeSelector)
                        ? [el]
                        : el.querySelectorAll(shapeSelector);
                    let first = null;
                    shapes.forEach((shape, idx) => {
                        if (idx === 0) {
                            first = shape;
                        }
                        shape.classList.add(className);
                    });
                    return first;
                }

                return applyClassToFirstElement(el, className);
            };

            const clickableSelector = usesDataId ? '[data-id]' : '[id]';

            svgDoc.querySelectorAll(clickableSelector).forEach(el => {

                el.style.cursor = 'pointer';
                el.addEventListener('click', (e) => {
                    e.stopPropagation();
                    svgDoc
                        .querySelectorAll('.selected-section')
                        .forEach(sel => sel.classList.remove('selected-section'));

                    const target = applyHighlight(el, 'selected-section');


                    if (pathInput) {
                        pathInput.value = target?.getAttribute('d') || '';
                    }

                    if (sectionSelect) {
                        $(sectionSelect).val(null).trigger('change');
                    }

                    clearDropdownHighlights(svgDoc);
                });
            });

            if (sectionSelect) {
                const areaLabels = {};
                const sectionGroups = svgDoc.querySelectorAll(
                    'g.section, g[id], g[data-id], g[data-name]'
                );
                sectionGroups.forEach(sec => {
                    const id =
                        sec.getAttribute('id') ||
                        sec.getAttribute('data-id') ||
                        sec.getAttribute('data-name');
                    const label = sec.querySelector('text')?.textContent?.trim() || sec.getAttribute('data-name') || sec.getAttribute('id');
                    if (id && label && !areaLabels[id]) {
                        areaLabels[id] = label;
                        const createOption = () => {
                            const option = document.createElement('option');
                            option.value = id;
                            option.textContent = label;
                            return option;
                        };
                        const addOpt = createOption();
                        if (initialSectionIds.includes(id)) {
                            addOpt.selected = true;
                        }
                        sectionSelect.appendChild(addOpt);
                        if (editSectionSelect) {
                            editSectionSelect.appendChild(createOption());
                        }
                    }
                });

                $(sectionSelect).select2();
                if (editSectionSelect) {
                    $(editSectionSelect).select2();
                }

                document.querySelectorAll('td[data-area-ids]').forEach(td => {
                    let ids = [];
                    try {
                        ids = JSON.parse(td.getAttribute('data-area-ids'));
                        const labels = ids.map(id => areaLabels[id] || id);
                        td.textContent = labels.join(', ');
                    } catch (e) {
                        td.textContent = '';
                    }

                    const tr = td.parentElement;
                    tr.addEventListener('mouseenter', () => {
                        clearTableHighlights(svgDoc);
                        ids.forEach(val => {
                            svgDoc
                                .querySelectorAll(
                                    `[id="${val}"], [data-id="${val}"]`
                                )
                                .forEach(sec => {
                                    applyHighlight(

                                        sec,
                                        'table-highlight'
                                    );
                                });

                        });
                    });

                    tr.addEventListener('mouseleave', () => {
                        clearTableHighlights(svgDoc);
                    });
                });

                $(sectionSelect).trigger('change');

                sectionSelect.addEventListener('change', () => {
                    clearDropdownHighlights(svgDoc);
                    svgDoc.querySelectorAll('.selected-section').forEach(el => el.classList.remove('selected-section'));
                    pathInput.value = '';

                    const selectedVals = Array.from(sectionSelect.selectedOptions).map(opt => opt.value);
                    if (selectedVals.length) {
                        selectedVals.forEach(val => {
                            svgDoc
                                .querySelectorAll(
                                    `[id="${val}"], [data-id="${val}"]`
                                )
                                .forEach(sec => {
                                    applyHighlight(

                                        sec,
                                        'dropdown-highlight'
                                    );
                                });

                        });
                    }
                });

                if (initialSectionIds.length) {
                    sectionSelect.dispatchEvent(new Event('change'));
                }

                document.querySelectorAll('.edit-section-btn').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const name = btn.getAttribute('data-name') || '';
                        const ids = JSON.parse(btn.getAttribute('data-area-ids') || '[]');
                        const action = btn.getAttribute('data-action');
                        if (editSectionName) {
                            editSectionName.value = name;
                        }
                        if (editSectionForm) {
                            editSectionForm.action = action;
                        }
                        if (editSectionSelect) {
                            $(editSectionSelect).val(ids).trigger('change');
                        }
                        $('#editSectionModal').modal('show');
                    });
                });

                if (editSectionSelect) {
                    editSectionSelect.addEventListener('change', () => {
                        clearDropdownHighlights(svgDoc);
                        const selectedVals = Array.from(editSectionSelect.selectedOptions).map(opt => opt.value);
                        if (selectedVals.length) {
                        selectedVals.forEach(val => {
                            svgDoc
                                .querySelectorAll(
                                    `[id="${val}"], [data-id="${val}"]`
                                )
                                .forEach(sec => {
                                    applyHighlight(

                                        sec,
                                        'dropdown-highlight'
                                    );

                                });
                        });
                        }
                    });
                }
            }

        });
    }
});
</script>
@endpush
