
<!-- BEGIN: Vendor JS-->
<script src="{{asset('dashboard-assets')}}/app-assets/vendors/js/vendors.min.js"></script>
<!-- BEGIN Vendor JS-->

<!-- BEGIN: Page Vendor JS-->

<!-- END: Page Vendor JS-->

<!-- BEGIN: Theme JS-->
<script src="{{asset('dashboard-assets')}}/app-assets/js/core/app-menu.js"></script>
<script src="{{asset('dashboard-assets')}}/app-assets/js/core/app.js"></script>
<!-- END: Theme JS-->

<!-- BEGIN: Page JS-->
<!-- END: Page JS-->
<script src="{{asset('dashboard-assets')}}/app-assets/vendors/js/forms/select/select2.full.min.js"></script>

<script>
    $(window).on('load', function() {
        if (feather) {
            feather.replace({
                width: 14,
                height: 14
            });
        }
    })


</script>

<script>
    (function() {
        const searchableThreshold = 8;
        const searchPlaceholderText = @json(__('Type to search...'));
        const searchableListTitle = @json(__('Searchable dropdown list'));

        function markNativeDropdowns(root) {
            const scope = root || document;

            scope.querySelectorAll('.app-content select').forEach(function(select) {
                if (select.classList.contains('select2-hidden-accessible')) {
                    return;
                }

                select.classList.add('tg-dropdown-field');

                const isSearchable = select.multiple || (select.options && select.options.length >= searchableThreshold);
                if (isSearchable) {
                    select.classList.add('tg-dropdown-searchable');
                    if (!select.getAttribute('title')) {
                        select.setAttribute('title', searchableListTitle);
                    }
                }
            });
        }

        function initSelect2(root) {
            if (!window.jQuery || !$.fn.select2) {
                return;
            }

            const scope = root && root.querySelectorAll ? $(root) : $(document);

            scope.find('select.select2').each(function() {
                const $select = $(this);
                const optionCount = $select.find('option').length;
                const isSearchable = $select.prop('multiple') || optionCount >= searchableThreshold;

                if (!$select.data('select2')) {
                    $select.select2({
                        width: '100%',
                        dropdownAutoWidth: false,
                        placeholder: $select.data('placeholder') || @json(__('Search or select')),
                        minimumResultsForSearch: isSearchable ? 0 : Infinity
                    });
                }

                $select.addClass('tg-dropdown-field');

                if (isSearchable) {
                    $select.addClass('tg-dropdown-searchable');
                    if (!$select.attr('title')) {
                        $select.attr('title', searchableListTitle);
                    }
                }

                const $container = $select.next('.select2-container');
                if ($container.length) {
                    $container.addClass('tg-select2-container');
                    if (isSearchable) {
                        $container.addClass('tg-select2-searchable');
                    }
                }
            });
        }

        function enhanceDashboardDropdowns(root) {
            markNativeDropdowns(root || document);
            initSelect2(root || document);
        }

        document.addEventListener('DOMContentLoaded', function() {
            enhanceDashboardDropdowns(document);
        });

        if (window.jQuery) {
            $(window).on('load', function() {
                enhanceDashboardDropdowns(document);
            });

            $(document).on('draw.dt shown.bs.modal', function() {
                enhanceDashboardDropdowns(document);
            });

            $(document).on('select2:open', function() {
                const searchInput = document.querySelector('.select2-container--open .select2-search__field');
                if (searchInput) {
                    searchInput.placeholder = searchPlaceholderText;
                }
            });
        }
    })();
</script>

<script>
    (function() {
        const actionHeaderKeywords = [
            'action',
            'actions',
            'option',
            'options',
            'manage',
            'control',
            'controls',
            'operation',
            'operations'
        ];

        function normalizeText(value) {
            return (value || '')
                .replace(/\s+/g, ' ')
                .trim()
                .toLowerCase();
        }

        function isActionHeader(text) {
            if (!text) {
                return true;
            }

            return actionHeaderKeywords.some(function(keyword) {
                return text.indexOf(keyword) !== -1;
            });
        }

        function cellLooksLikeActions(cell) {
            if (!cell) {
                return false;
            }

            return Boolean(
                cell.querySelector(
                    '.btn, button, form, [data-bs-toggle="modal"], [data-toggle="tooltip"], .dropdown, a[href]'
                )
            );
        }

        function resolveActionColumn(table) {
            const headerCells = Array.from(table.querySelectorAll('thead tr:last-child th'));
            const bodyRows = Array.from(table.querySelectorAll('tbody tr'));
            let actionColIndex = -1;

            for (let i = headerCells.length - 1; i >= 0; i--) {
                if (isActionHeader(normalizeText(headerCells[i].textContent))) {
                    actionColIndex = i;
                    break;
                }
            }

            if (actionColIndex !== -1) {
                return actionColIndex;
            }

            bodyRows.some(function(row) {
                const cells = Array.from(row.cells || []);

                for (let i = cells.length - 1; i >= 0; i--) {
                    if (cellLooksLikeActions(cells[i])) {
                        actionColIndex = i;
                        return true;
                    }
                }

                return false;
            });

            return actionColIndex;
        }

        function decorateAdminTable(table) {
            if (!table) {
                return;
            }

            const actionColIndex = resolveActionColumn(table);
            if (actionColIndex === -1) {
                return;
            }

            const headerCells = Array.from(table.querySelectorAll('thead tr:last-child th'));
            const bodyRows = Array.from(table.querySelectorAll('tbody tr'));

            table.classList.add('tg-admin-table');

            if (headerCells[actionColIndex]) {
                headerCells[actionColIndex].classList.add('table-actions-head');
            }

            bodyRows.forEach(function(row) {
                const cell = row.cells[actionColIndex];
                if (!cell || !cellLooksLikeActions(cell)) {
                    return;
                }

                cell.classList.add('table-actions-cell');

                cell.querySelectorAll('form').forEach(function(form) {
                    form.classList.add('table-actions-form');
                });

                cell.querySelectorAll('.btn').forEach(function(btn) {
                    btn.classList.add('table-row-btn');
                });

                cell.querySelectorAll('a:not(.btn)').forEach(function(link) {
                    link.classList.add('table-row-link');
                });
            });
        }

        function decorateAllAdminTables() {
            document.querySelectorAll('.app-content table.table').forEach(function(table) {
                decorateAdminTable(table);
            });
        }

        document.addEventListener('DOMContentLoaded', decorateAllAdminTables);

        if (window.jQuery) {
            $(window).on('load', decorateAllAdminTables);
            $(document).on('draw.dt', decorateAllAdminTables);
        }
    })();
</script>
