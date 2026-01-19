@extends('backend.layout.main')
@section('content')
<x-success-message key="message" />
<x-error-message key="not_permitted" />

<section class="apps-launcher">
    <div class="container-fluid">
        <div class="apps-header">
            <div class="apps-header-info">
                <h4 class="mb-0">{{ __('db.apps') !== 'db.apps' ? __('db.apps') : 'Apps' }}</h4>
                <small>{{ __('db.Search') !== 'db.Search' ? __('db.Search') : 'Search' }} & {{ __('db.apps') !== 'db.apps' ? __('db.apps') : 'explore' }}</small>
            </div>
            <div class="app-search">
                <div class="search-wrapper">
                    <i class="fa fa-search search-icon"></i>
                    <input id="app-search-input" class="form-control" type="text" placeholder="{{ __('db.Search') !== 'db.Search' ? __('db.Search') : 'Search' }} apps..." />
                </div>
            </div>
        </div>

        <div id="apps-drawer" class="apps-drawer">
            <div id="apps-groups" class="apps-groups app-grid"></div>
            <div id="apps-group-view" class="apps-group-view d-none">
                <div class="apps-group-toolbar">
                    <button id="apps-back-btn" class="btn btn-light apps-back-btn" type="button">
                        <i class="dripicons-arrow-thin-left"></i>
                        <span>{{ __('db.Back') ?? 'Back' }}</span>
                    </button>
                    <div>
                        <h5 id="apps-group-title" class="mb-0"></h5>
                        <small class="text-muted">{{ __('db.Tap_app') ?? 'Tap an app to open' }}</small>
                    </div>
                </div>
                <div id="apps-group-grid" class="app-grid app-group-grid"></div>
            </div>
        </div>
        <div id="apps-empty" class="apps-empty d-none">{{ __('db.No_data_available') !== 'db.No_data_available' ? __('db.No_data_available') : 'No apps match your search.' }}</div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Apps page initialization - works with both DOMContentLoaded and Turbo
    function initAppsPage() {
        const sidebar = document.getElementById('side-main-menu');
        const appsDrawer = document.getElementById('apps-drawer');
        const groupsContainer = document.getElementById('apps-groups');
        const groupView = document.getElementById('apps-group-view');
        const groupGrid = document.getElementById('apps-group-grid');
        const groupTitle = document.getElementById('apps-group-title');
        const backButton = document.getElementById('apps-back-btn');
        const searchInput = document.getElementById('app-search-input');
        const emptyState = document.getElementById('apps-empty');

        if (!sidebar || !appsDrawer || !groupsContainer || !groupView || !groupGrid) {
            return;
        }
        
        // Prevent re-initialization
        if (groupsContainer.dataset.initialized === 'true') return;
        groupsContainer.dataset.initialized = 'true';

        const groups = [];
        const seen = new Set();
        let activeGroupIndex = null;

        const normalizeLabel = (text) => (text || '').replace(/\s+/g, ' ').trim();

        const iconPalette = [
            'dripicons-briefcase',
            'dripicons-document',
            'dripicons-cart',
            'dripicons-graph-line',
            'dripicons-store',
            'dripicons-user',
            'dripicons-archive',
            'dripicons-wallet',
            'dripicons-gear',
            'dripicons-calendar',
            'dripicons-clock',
            'dripicons-network-3',
            'dripicons-message',
            'dripicons-view-apps',
            'dripicons-suitcase',
            'dripicons-home',
            'dripicons-tag',
            'dripicons-basket',
            'dripicons-pulse',
            'dripicons-pin',
            'fa fa-chart-line',
            'fa fa-cube',
            'fa fa-credit-card',
            'fa fa-users',
            'fa fa-flag'
        ];

        const pickIcon = (label) => {
            const text = (label || '').toLowerCase();
            let hash = 0;
            for (let i = 0; i < text.length; i++) {
                hash = (hash << 5) - hash + text.charCodeAt(i);
                hash |= 0;
            }
            const index = Math.abs(hash) % iconPalette.length;
            return iconPalette[index];
        };

        const getIconClass = (link) => {
            const icon = link.querySelector('i');
            return icon ? icon.className : null;
        };

        const isValidHref = (href) => {
            if (!href) return false;
            const trimmed = href.trim();
            if (!trimmed || trimmed === '#' || trimmed.startsWith('#')) return false;
            if (trimmed.toLowerCase().startsWith('javascript:')) return false;
            return true;
        };

        const addItem = (items, item) => {
            const key = [item.label, item.href || '', item.linkId || '', item.group || ''].join('|');
            if (seen.has(key)) return;
            seen.add(key);
            items.push(item);
        };

        sidebar.querySelectorAll(':scope > li').forEach((listItem) => {
            const topLink = listItem.querySelector(':scope > a');
            if (!topLink) return;

            const title = normalizeLabel(topLink.textContent);
            if (!title) return;

            const icon = getIconClass(topLink);
            const submenu = listItem.querySelector(':scope > ul');
            const hasSubmenu = submenu && submenu.querySelectorAll('a').length > 0;

            if (hasSubmenu) {
                const groupItems = [];
                submenu.querySelectorAll('a').forEach((link) => {
                    const label = normalizeLabel(link.textContent);
                    const href = link.getAttribute('href') || '';
                    const linkId = link.getAttribute('id') || '';
                    const hasHref = isValidHref(href);

                    if (!label) return;
                    if (!hasHref && !linkId) return;

                    addItem(groupItems, {
                        label,
                        href: hasHref ? href : null,
                        linkId: hasHref ? null : linkId,
                        icon: getIconClass(link),
                        group: title
                    });
                });

                if (groupItems.length) {
                    let iconIndex = 0;
                    groupItems.forEach((item) => {
                        if (!item.icon) {
                            item.icon = iconPalette[iconIndex % iconPalette.length];
                            iconIndex += 1;
                        }
                    });
                    groups.push({
                        title,
                        icon,
                        items: groupItems.sort((a, b) => a.label.localeCompare(b.label))
                    });
                }
            } else {
                const href = topLink.getAttribute('href') || '';
                const linkId = topLink.getAttribute('id') || '';
                const hasHref = isValidHref(href);

                if (!hasHref && !linkId) return;
                if (href.includes('/apps')) return;

                const singleItem = [];
                addItem(singleItem, {
                    label: title,
                    href: hasHref ? href : null,
                    linkId: hasHref ? null : linkId,
                    icon: icon || pickIcon(title),
                    group: title
                });
                if (singleItem.length) {
                    groups.push({
                        title,
                        icon,
                        items: singleItem
                    });
                }
            }
        });

        const createTile = (item) => {
            const tile = document.createElement('a');
            tile.className = 'app-tile';
            tile.dataset.label = item.label.toLowerCase();

            if (item.href) {
                tile.href = item.href;
            } else {
                tile.href = 'javascript:void(0)';
                tile.dataset.linkId = item.linkId;
            }

            const iconEl = document.createElement('i');
            iconEl.className = item.icon || 'dripicons-link';

            const labelEl = document.createElement('span');
            labelEl.textContent = item.label;

            tile.appendChild(iconEl);
            tile.appendChild(labelEl);
            return tile;
        };

        const renderGroups = () => {
            groups.forEach((group, index) => {
                const card = document.createElement('button');
                card.type = 'button';
                card.className = 'app-tile app-group-card';
                card.dataset.groupIndex = index;
                if (group.items.length === 1 && group.items[0].href) {
                    card.dataset.directHref = group.items[0].href;
                }
                card.innerHTML = `
                    <i class="${group.icon || 'dripicons-link'}"></i>
                    <span>${group.title}</span>
                `;
                groupsContainer.appendChild(card);
            });
        };

        const showGroup = (group, card, index) => {
            groupsContainer.querySelectorAll('.app-group-card').forEach((btn) => {
                btn.classList.remove('is-active');
                btn.setAttribute('aria-pressed', 'false');
            });
            groupGrid.innerHTML = '';
            group.items.forEach((item) => groupGrid.appendChild(createTile(item)));
            groupTitle.textContent = group.title;
            groupView.classList.remove('d-none');
            groupView.classList.add('is-open');
            if (card) {
                card.classList.add('is-active');
                card.setAttribute('aria-pressed', 'true');
                card.insertAdjacentElement('afterend', groupView);
                groupView.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
            }
            appsDrawer.classList.add('has-active');
            activeGroupIndex = Number.isFinite(index) ? index : groups.indexOf(group);
        };

        const showDrawer = () => {
            groupView.classList.add('d-none');
            groupView.classList.remove('is-open');
            groupGrid.innerHTML = '';
            groupTitle.textContent = '';
            activeGroupIndex = null;
            appsDrawer.classList.remove('has-active');
            groupsContainer.querySelectorAll('.app-group-card').forEach((btn) => {
                btn.classList.remove('is-active');
                btn.setAttribute('aria-pressed', 'false');
            });
        };

        const applyFilter = (value) => {
            const term = (value || '').trim().toLowerCase();
            let visibleGroups = 0;

            if (term) {
                showDrawer();
            }

            groupsContainer.querySelectorAll('.app-group-card').forEach((card) => {
                const index = Number(card.dataset.groupIndex || 0);
                const group = groups[index];
                const matches = !term || group.items.some((item) => item.label.toLowerCase().includes(term));
                card.style.display = matches ? '' : 'none';
                if (matches) visibleGroups++;
            });

            if (emptyState) {
                emptyState.classList.toggle('d-none', visibleGroups !== 0);
            }
        };

        groupsContainer.addEventListener('click', (event) => {
            const card = event.target.closest('.app-group-card');
            if (!card) return;
            const directHref = card.dataset.directHref;
            if (directHref) {
                window.location.href = directHref;
                return;
            }
            const index = Number(card.dataset.groupIndex || 0);
            const group = groups[index];
            if (group) {
                if (activeGroupIndex === index && !groupView.classList.contains('d-none')) {
                    showDrawer();
                } else {
                    showGroup(group, card, index);
                }
            }
        });

        groupView.addEventListener('click', (event) => {
            const tile = event.target.closest('.app-tile');
            if (!tile) return;
            const linkId = tile.dataset.linkId;
            if (linkId) {
                event.preventDefault();
                const original = document.getElementById(linkId);
                if (original) {
                    original.click();
                }
            }
        });

        renderGroups();
        applyFilter('');

        if (searchInput) {
            searchInput.addEventListener('input', (event) => applyFilter(event.target.value));
        }

        if (backButton) {
            backButton.addEventListener('click', showDrawer);
        }

    }
    
    // Run on initial load
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAppsPage);
    } else {
        initAppsPage();
    }
</script>
@endpush
